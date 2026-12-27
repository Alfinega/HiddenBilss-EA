<?php
// The dashboard: sign in, read and manage requests, change settings.
declare(strict_types=1);
require dirname(__DIR__) . '/app/core.php';
header('Cache-Control: no-store'); header('X-Robots-Tag: noindex, nofollow'); header('X-Frame-Options: DENY'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'none'; style-src 'self'; font-src 'self'; img-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");

/* ---------- page helpers ---------- */
function view(string $name, array $vars = [], int $code = 200): never {
    http_response_code($code); extract($vars); $notice = $_SESSION['notice'] ?? null; unset($_SESSION['notice']);
    ob_start(); require dirname(__DIR__) . "/app/views/$name.php"; $body = ob_get_clean();
    require dirname(__DIR__) . '/app/views/frame.php'; exit;
}
function go(string $to = '', string $notice = '', bool $bad = false): never {
    if ($notice !== '') $_SESSION['notice'] = [$notice, $bad];
    header('Location: /admin/' . $to, true, 303); exit;
}
function token(): string { return '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">'; }
function when(string $t, bool $time = true): string { return (new DateTimeImmutable($t))->setTimezone(new DateTimeZone('Africa/Kampala'))->format($time ? 'j M Y, H:i' : 'j M Y'); }
function label(array $r): string { return $r['ref'] ?? "Enquiry {$r['id']}"; }
/** WhatsApp link for a phone number, when we can tell the country. */
function whatsapp(string $phone): string {
    $d = (string)preg_replace('/\D/', '', $phone); $t = ltrim($phone);
    if (str_starts_with($t, '+')) $n = $d; elseif (str_starts_with($d, '00')) $n = substr($d, 2); elseif (preg_match('/^0[37]\d{8}$/', $d)) $n = '256' . substr($d, 1); else return '';
    return strlen($n) >= 8 && strlen($n) <= 15 ? "https://wa.me/$n" : '';
}
function sign_in(array $c): void { session_regenerate_id(true); $_SESSION = ['token' => bin2hex(random_bytes(20)), 'user' => hash('sha256', $c['pass']), 'seen' => time()]; }
function setup_code(): string {
    $file = private_dir() . '/setup-code.txt';
    if (!is_file($file)) { $s = strtoupper(bin2hex(random_bytes(6))); file_put_contents($file, implode('-', str_split($s, 4)) . "\n", LOCK_EX); chmod($file, 0600); }
    return trim((string)file_get_contents($file));
}

/* ---------- start ---------- */
$https = ($_SERVER['HTTPS'] ?? 'off') !== 'off' && !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
if (!$https && !preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $host)) { $_SESSION = []; view('stop', ['title' => 'A secure connection is needed', 'text' => 'The dashboard only opens over https, so that passwords stay private.', 'link' => ["https://$host/admin/", 'Open the secure page']], 403); }
try {
    $dir = private_dir() . '/sessions'; if (!is_dir($dir)) mkdir($dir, 0700);
    ini_set('session.gc_probability', '1'); ini_set('session.gc_divisor', '100'); ini_set('session.gc_maxlifetime', '7200'); ini_set('session.use_strict_mode', '1');
    session_save_path($dir); session_name('hb_admin');
    session_set_cookie_params(['path' => '/admin/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    if (!session_start()) throw new RuntimeException('Could not start a session.');
    $c = config();
} catch (Throwable $x) { error_log('hidden bliss: ' . $x->getMessage()); $_SESSION = []; view('stop', ['title' => 'The dashboard cannot save files', 'text' => $x->getMessage() . '. Ask the hosting company to let PHP write in the folder above the website.'], 500); }
$_SESSION['token'] ??= bin2hex(random_bytes(20));
$post = $_SERVER['REQUEST_METHOD'] === 'POST'; $do = $post ? clean($_POST['do'] ?? '', 20) : ''; $page = clean($_GET['page'] ?? '', 20); $id = max(0, (int)(is_string($_GET['id'] ?? null) ? $_GET['id'] : 0));
if ($post && !hash_equals($_SESSION['token'], clean($_POST['token'] ?? '', 80))) go($id ? "?id=$id" : '', 'That page was open too long. Please try again.', true);
$in = fn(string $k, int $max = 200) => clean($_POST[$k] ?? '', $max);
$secret = fn(string $k) => is_string($_POST[$k] ?? null) ? substr($_POST[$k], 0, 200) : ''; // passwords are kept exactly as typed

/* ---------- first visit, and forgotten password ---------- */
if (empty($c['pass']) || $page === 'reset') {
    $first = empty($c['pass']); $code = setup_code(); $error = ''; $email = $in('email', 150) ?: ($first ? '' : $c['login']);
    if ($do === 'claim') {
        if (!allow('code' . visitor(), 10, 900)) $error = 'Too many tries. Please wait 15 minutes.';
        elseif (!hash_equals(str_replace('-', '', $code), strtoupper((string)preg_replace('/[^a-z0-9]/i', '', $in('code', 40))))) $error = 'That setup code is not right.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Please check the email address.';
        elseif (strlen($secret('password')) < 12) $error = 'Please use a password of at least 12 characters.';
        else {
            $c = ['login' => strtolower($email), 'pass' => password_hash(hash('sha256', $secret('password')), PASSWORD_DEFAULT), 'url' => ($https ? 'https://' : 'http://') . (preg_match('/^[a-z0-9.-]+(:\d+)?$/', $host) ? $host : '')] + $c;
            config($c); unlink(private_dir() . '/setup-code.txt'); sign_in($c); go('', $first ? 'Your login is ready.' : 'Your password has been changed.');
        }
    }
    view('claim', compact('first', 'error', 'email'), $error ? 422 : 200);
}

/* ---------- sign in ---------- */
$signed = isset($_SESSION['user']) && hash_equals($_SESSION['user'], hash('sha256', $c['pass'])) && time() - ($_SESSION['seen'] ?? 0) < 7200;
if (!$signed) {
    $error = '';
    if ($do === 'login') {
        if (!allow('login' . visitor(), 8, 900) || !allow('login-all', 60, 900)) $error = 'Too many tries. Please wait 15 minutes.';
        elseif (password_verify(hash('sha256', $secret('password')), $c['pass']) && hash_equals($c['login'], strtolower($in('email', 150)))) { sign_in($c); go($id ? "?id=$id" : ''); }
        else $error = 'The email or password is not right.';
    }
    view('login', ['error' => $error, 'email' => $in('email', 150), 'next' => $id ? "?id=$id" : ''], $error ? 422 : 200);
}
$_SESSION['seen'] = time();
if ($do === 'logout') { $_SESSION = []; session_regenerate_id(true); go('', 'You are signed out.'); }

/* ---------- settings ---------- */
$domain = (string)preg_replace('/^www\.|:\d+$/', '', $host); $error = '';
if ($do === 'database') {
    $d = ['host' => $in('host') ?: 'localhost', 'port' => (int)$in('port', 5) ?: 5432, 'name' => $in('name'), 'user' => $in('user'), 'pass' => $secret('password') !== '' ? $secret('password') : ($c['db']['pass'] ?? '')];
    try { create_tables(connect($d)); $c['db'] = $d; config($c); go('', 'The database is connected.'); }
    catch (Throwable $x) { $error = 'The database did not accept these details: ' . clean($x->getMessage(), 300); $c['db'] = ['pass' => ''] + $d; }
    view('settings', ['c' => $c, 'domain' => $domain, 'error' => $error, 'part' => 'database', 'setup' => empty(config()['db'])], 422);
}
if (empty($c['db'])) view('settings', ['c' => $c, 'domain' => $domain, 'error' => '', 'part' => 'database', 'setup' => true]);
if ($do === 'mail') {
    $m = ['user' => $in('user', 150), 'pass' => $secret('password') !== '' ? $secret('password') : ($c['mail']['pass'] ?? ''), 'admin' => $in('admin', 150), 'host' => $in('host') ?: "mail.$domain", 'port' => (int)$in('port', 5) ?: 465, 'secure' => $in('secure', 3) === 'tls' ? 'tls' : 'ssl'];
    if (!filter_var($m['user'], FILTER_VALIDATE_EMAIL) || !filter_var($m['admin'], FILTER_VALIDATE_EMAIL)) $error = 'Please check the two email addresses.';
    elseif (preg_match('/[^a-z0-9.-]/i', $m['host'])) $error = 'Please check the mail server name.';
    else {
        require_once dirname(__DIR__) . '/app/mail.php';
        try { // prove it works before saving
            $p = mailer($m); $p->addAddress($m['admin']); $p->Subject = 'Website email is working';
            letter($p, ['This is a test from your website dashboard.', 'New enquiries and booking requests will arrive at this address.'], [], []); $p->send();
            $c['mail'] = $m; config($c); go('?page=settings', "Email works. A test message was sent to {$m['admin']}. Check that it arrived, and look in spam too.");
        } catch (Throwable $x) { error_log('hidden bliss: mail settings: ' . $x->getMessage()); $error = 'The email account did not accept these details, so nothing was saved. The mail server said: ' . clean(strip_tags($x->getMessage()), 300); }
    }
    $c['mail'] = ['pass' => ''] + $m; view('settings', ['c' => $c, 'domain' => $domain, 'error' => $error, 'part' => 'mail', 'setup' => false], 422);
}
if ($do === 'login-details') {
    if (!allow('login' . visitor(), 8, 900) || !password_verify(hash('sha256', $secret('password')), $c['pass'])) $error = 'Your current password is not right.';
    elseif (!filter_var($in('email', 150), FILTER_VALIDATE_EMAIL)) $error = 'Please check the email address.';
    elseif ($secret('new') !== '' && strlen($secret('new')) < 12) $error = 'Please use a new password of at least 12 characters.';
    else { $c['login'] = strtolower($in('email', 150)); if ($secret('new') !== '') $c['pass'] = password_hash(hash('sha256', $secret('new')), PASSWORD_DEFAULT); config($c); sign_in($c); go('?page=settings', 'Your login has been updated.'); }
    view('settings', ['c' => $c, 'domain' => $domain, 'error' => $error, 'part' => 'login', 'setup' => false], 422);
}
if ($page === 'settings') view('settings', ['c' => $c, 'domain' => $domain, 'error' => '', 'part' => '', 'setup' => false]);

/* ---------- requests ---------- */
try {
    db(); $moved = import_waiting();
    if ($id) {
        $r = query('SELECT * FROM hb_requests WHERE id = ?', [$id])->fetch(); if (!$r) go('', 'That request no longer exists.', true);
        $r['details'] = json_decode($r['details'], true) ?: [];
        if ($do === 'status' && isset(STATUSES[$in('status', 20)])) {
            $s = $in('status', 20); if ($s !== $r['status']) { query('UPDATE hb_requests SET status = ? WHERE id = ?', [$s, $id]); add_event($id, 'log', 'Status changed from ' . STATUSES[$r['status']] . ' to ' . STATUSES[$s]); }
            go("?id=$id", 'Status saved: ' . STATUSES[$s] . '.');
        }
        if ($do === 'note') { $n = clean($_POST['note'] ?? '', 4000, true); if ($n !== '') add_event($id, 'note', $n); go("?id=$id", $n !== '' ? 'Note added.' : 'The note was empty.', $n === ''); }
        if ($do === 'send' && in_array($in('which', 10), ['alert', 'thanks'], true)) { require_once dirname(__DIR__) . '/app/mail.php'; $bad = deliver($in('which', 10), $r, $id, true); go("?id=$id", $bad ? "Not sent. $bad" : 'Email sent.', $bad !== ''); }
        if ($do === 'delete') { if ($in('sure', 3) !== 'yes') go("?id=$id", 'Tick the box to confirm before deleting.', true); query('DELETE FROM hb_requests WHERE id = ?', [$id]); go('', label($r) . ' was deleted.'); }
        view('request', ['r' => $r, 'events' => query('SELECT * FROM hb_events WHERE request_id = ? ORDER BY id DESC', [$id])->fetchAll(), 'mail' => !empty($c['mail'])]);
    }
    $kind = in_array($_GET['kind'] ?? '', ['booking', 'enquiry'], true) ? $_GET['kind'] : ''; $status = is_string($_GET['status'] ?? null) && isset(STATUSES[$_GET['status']]) ? $_GET['status'] : ''; $find = clean($_GET['find'] ?? '', 100);
    $where = [$status ? 'status = ?' : "status <> 'spam'"]; $args = $status ? [$status] : [];
    if ($kind) { $where[] = 'kind = ?'; $args[] = $kind; }
    if ($find !== '') { $like = '%' . addcslashes($find, '%_\\') . '%'; $where[] = '(name ILIKE ? OR email ILIKE ? OR phone ILIKE ? OR ref ILIKE ? OR message ILIKE ? OR details::text ILIKE ?)'; array_push($args, ...array_fill(0, 6, $like)); }
    $where = implode(' AND ', $where);
    if ($page === 'export') {
        $rows = query("SELECT * FROM hb_requests WHERE $where ORDER BY id DESC", $args)->fetchAll(); $keys = [];
        foreach ($rows as &$x) { $x['details'] = json_decode($x['details'], true) ?: []; $keys += $x['details']; } unset($x); $keys = array_keys($keys);
        header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="hidden-bliss-requests-' . date('Y-m-d') . '.csv"');
        $safe = fn($v) => preg_match('/^[=+\-@\t\r]/', (string)$v) ? "'$v" : (string)$v; // stop spreadsheets running typed-in formulas
        $o = fopen('php://output', 'w'); fwrite($o, "\u{FEFF}"); $put = fn($l) => fputcsv($o, array_map($safe, $l), ',', '"', '');
        $put(['Number', 'Type', 'Status', 'Received', 'Name', 'Email', 'Phone', ...$keys, 'Message']);
        foreach ($rows as $x) $put([label($x), ucfirst($x['kind']), STATUSES[$x['status']], when($x['created_at']), $x['name'], $x['email'], $x['phone'], ...array_map(fn($k) => $x['details'][$k] ?? '', $keys), $x['message']]);
        exit;
    }
    $total = (int)query("SELECT count(*) FROM hb_requests WHERE $where", $args)->fetchColumn(); $pages = max(1, (int)ceil($total / 25)); $at = min($pages, max(1, (int)(is_string($_GET['p'] ?? null) ? $_GET['p'] : 1)));
    view('list', ['rows' => query("SELECT * FROM hb_requests WHERE $where ORDER BY id DESC LIMIT 25 OFFSET " . ($at - 1) * 25, $args)->fetchAll(), 'total' => $total, 'pages' => $pages, 'at' => $at, 'kind' => $kind, 'status' => $status, 'find' => $find, 'moved' => $moved, 'mail' => !empty($c['mail']),
        'new' => query("SELECT kind, count(*) FROM hb_requests WHERE status = 'new' GROUP BY kind")->fetchAll(PDO::FETCH_KEY_PAIR), 'failed' => (int)query("SELECT count(*) FROM hb_requests WHERE status <> 'spam' AND 'failed' IN (alert, thanks)")->fetchColumn()]);
} catch (PDOException $x) { error_log('hidden bliss: ' . $x->getMessage()); view('stop', ['title' => 'The database is not answering', 'text' => 'New requests are still being kept safely in a file and will appear here once the database is back. Try again in a few minutes, or check the database details in Settings.', 'link' => ['/admin/?page=settings', 'Open settings']], 503); }
