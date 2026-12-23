<?php
// Receives the plan-a-trip form. Saves each enquiry outside the public folder, then emails it.
declare(strict_types=1);
ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff'); header('Cache-Control: no-store');
$json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
function done(int $code, bool $ok, string $msg = ''): never {
    global $json; http_response_code($code);
    if ($json) { header('Content-Type: application/json'); echo json_encode($ok ? ['ok' => true] : ['ok' => false] + ($msg !== '' ? ['error' => $msg] : [])); exit; }
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Enquiry</title><link rel="stylesheet" href="/css/site.css"><main class="wrap" style="padding:4rem 0"><h1>' . ($ok ? 'Enquiry sent' : 'Enquiry not sent') . '</h1><p>' . htmlspecialchars($ok ? 'We will reply by email.' : ($msg ?: 'Something went wrong on our side. Please go back and try again.')) . '</p><p><a href="/">Back to the website</a></p></main>'; exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Allow: POST'); done(405, false); }
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) done(403, false);
if (!empty($_POST['website'])) done(200, true); // only robots fill in the hidden field
$cut = fn(string $s, int $n) => function_exists('mb_substr') ? mb_substr($s, 0, $n, 'UTF-8') : substr($s, 0, $n);
$get = function (string $k, int $max, bool $multi = false) use ($cut): string {
    $v = $_POST[$k] ?? ''; if (!is_string($v)) return '';
    return $cut(trim((string)preg_replace($multi ? '/[^\P{C}\n]+/u' : '/[\p{C}\s]+/u', $multi ? '' : ' ', str_replace("\r", '', $v))), $max);
};
$d = ['name' => $get('name', 100), 'email' => $get('email', 150), 'phone' => $get('phone', 40), 'when' => $get('when', 100), 'who' => $get('who', 150), 'trip' => $get('trip', 100), 'message' => $get('message', 4000, true)];
// PHP keeps only the last of several same-named boxes, so read the raw list when it is there
$d['need'] = $get('need_all', 200) ?: $get('need', 60);
if ($d['name'] === '' || $d['message'] === '') done(422, false, 'Please add your name and a message.');
if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) done(422, false, 'That email address does not look right. Please check it.');
$dir = dirname(__DIR__) . '/private';
if (!is_dir($dir) && !@mkdir($dir, 0700, true)) { error_log('enquiry: cannot create ' . $dir); done(500, false); }
// Keep the folder closed to visitors, even if the host placed it inside the public folder
if (!is_file("$dir/.htaccess") && @file_put_contents("$dir/.htaccess", "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n") === false) { error_log('enquiry: cannot protect the private folder'); done(500, false); }
$ip = substr(hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . date('Y-m-d')), 0, 16);
$fh = @fopen("$dir/limits.json", 'c+');
if (!$fh || !flock($fh, LOCK_EX)) { error_log('enquiry: private folder not writable'); done(500, false); }
$now = time(); $lim = json_decode((string)stream_get_contents($fh), true) ?: [];
foreach ($lim as $k => $t) { $lim[$k] = array_values(array_filter($t, fn($x) => $x > $now - 900)); if (!$lim[$k]) unset($lim[$k]); }
$full = count($lim[$ip] ?? []) >= 5; if (!$full) $lim[$ip][] = $now;
ftruncate($fh, 0); rewind($fh); fwrite($fh, json_encode($lim)); fclose($fh);
if ($full) done(429, false, 'You have sent several enquiries already. Please wait 15 minutes and try again.');
$line = json_encode(['at' => date('c')] + $d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
if (@file_put_contents("$dir/enquiries.jsonl", $line, FILE_APPEND | LOCK_EX) !== strlen($line)) { error_log('enquiry: could not save'); done(500, false); }
$to = (string)((require __DIR__ . '/enquiry-config.php')['to'] ?? '');
if ($to !== '' && function_exists('mail')) {
    $host = preg_replace('/[^a-z0-9.-]/i', '', preg_replace('/^www\./', '', explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0]));
    $body = ''; foreach ($d as $k => $v) if ($v !== '') $body .= ucfirst($k) . ": $v\n";
    if (!@mail($to, 'New safari enquiry', $body, "From: website@$host\r\nReply-To: {$d['email']}\r\nContent-Type: text/plain; charset=utf-8")) error_log('enquiry: saved but email failed');
}
done(200, true);
