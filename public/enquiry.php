<?php
// Receives both website forms: enquiries (plan a trip) and booking requests.
// Order: check, save, answer the visitor, then send the emails.
declare(strict_types=1);
require __DIR__ . '/app/core.php';
header('X-Content-Type-Options: nosniff'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
$json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

/** Show the result, but do not stop: emails may still have to go out. */
function answer(int $code, string $msg, array $extra = []): void {
    global $json; $ok = $code === 200; http_response_code($code);
    header('Content-Type: ' . ($json ? 'application/json' : 'text/html; charset=utf-8'));
    if ($json) echo json_encode(['ok' => $ok, $ok ? 'message' : 'error' => $msg] + $extra, JSON_UNESCAPED_UNICODE);
    else echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>', $ok ? 'Sent' : 'Not sent', '</title><link rel="stylesheet" href="/css/site.css"><main class="wrap" style="padding:4rem 0"><h1>', $ok ? 'Sent' : 'Not sent', '</h1><p>', e($msg ?: 'Something went wrong on our side. Please go back and try again.'), '</p><p><a href="/">Back to the website</a></p></main></html>';
}
function stop(int $code, string $msg): never { answer($code, $msg); exit; }

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Allow: POST'); stop(405, 'Please use the form on the website.'); }
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) stop(403, 'Please use the form on the website.');
if (!empty($_POST['website'])) stop(200, 'Thank you.'); // only robots fill in the hidden field

$f = fn(string $k, int $max, bool $lines = false) => clean($_POST[$k] ?? '', $max, $lines);
$booking = $f('kind', 10) === 'booking'; $trips = site()['trips']; $trip = $f('trip', 100);
$r = ['uid' => bin2hex(random_bytes(16)), 'kind' => $booking ? 'booking' : 'enquiry', 'ref' => $booking ? new_ref() : null, 'at' => date('c'),
    'name' => $f('name', 100), 'email' => $f('email', 150), 'phone' => $f('phone', 40), 'message' => $f('message', 4000, true)];
if ($r['name'] === '') stop(422, 'Please add your name.');
if (!filter_var($r['email'], FILTER_VALIDATE_EMAIL)) stop(422, 'That email address does not look right. Please check it.');
if ($booking) {
    $day = DateTimeImmutable::createFromFormat('!Y-m-d', $f('start', 10)); $adults = (int)$f('adults', 3); $children = (int)$f('children', 3);
    if ($trip !== 'custom' && !isset($trips[$trip])) stop(422, 'Please choose a trip.');
    if (!$day || $day->format('Y-m-d') !== $f('start', 10)) stop(422, 'Please choose a start date.');
    if ($day < new DateTimeImmutable('today')) stop(422, 'The start date has already passed. Please choose a later one.');
    if ($day > new DateTimeImmutable('+3 years')) stop(422, 'Please choose a start date within the next three years.');
    if ($adults < 1 || $adults > 50 || $children < 0 || $children > 50) stop(422, 'Please check the number of travellers. For groups over 50, send us an enquiry.');
    if (!isset(LIVES[$f('lives', 10)])) stop(422, 'Please tell us where the travellers live, because permit prices depend on it.');
    $r['details'] = ['Trip' => $trips[$trip] ?? 'A trip made for me', 'Start date' => $day->format('j F Y'), 'Dates can move' => $f('flexible', 3) === 'yes' ? 'Yes' : 'No', 'Adults' => (string)$adults, 'Children' => (string)$children, 'Travellers live' => LIVES[$f('lives', 10)], 'Country' => $f('country', 60)];
} else {
    if ($r['message'] === '') stop(422, 'Please add a message.');
    // PHP keeps only the last of several same-named boxes, so the page also sends them as one list
    $r['details'] = ['Trip' => $trips[$trip] ?? '', 'When' => $f('when', 100), 'Who' => $f('who', 150), 'Needs' => $f('need_all', 200) ?: $f('need', 60)];
}
$r['details'] = array_filter($r['details'], fn($v) => $v !== '');

try {
    if (!allow('form' . visitor(), 5, 900)) stop(429, 'You have sent several messages already. Please wait 15 minutes and try again.');
    $id = store($r);
} catch (Throwable $x) { error_log('hidden bliss: form not saved: ' . $x->getMessage()); stop(500, ''); }

ignore_user_abort(true); set_time_limit(90);
$mail = false; try { $mail = !empty(config()['mail']); } catch (Throwable) {}
$copy = $mail ? " We are also sending a thank-you email to {$r['email']}." : '';
answer(200, $booking ? "Your booking request has been sent. Your reference is {$r['ref']}. Please keep it. The trip is not confirmed until we reply.$copy" : "Thank you. Your enquiry has been sent and we will reply by email.$copy", $booking ? ['ref' => $r['ref']] : []);
if (!$mail) exit;
if (function_exists('fastcgi_finish_request')) fastcgi_finish_request(); elseif (function_exists('litespeed_finish_request')) litespeed_finish_request();
require __DIR__ . '/app/mail.php';
deliver('alert', $r, $id); deliver('thanks', $r, $id);
