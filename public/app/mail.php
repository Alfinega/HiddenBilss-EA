<?php
// Emails: one to the admin address, one thank-you to the visitor. Both leave through the system address.
declare(strict_types=1);
require_once __DIR__ . '/core.php';
foreach (['Exception', 'SMTP', 'PHPMailer'] as $f) require_once __DIR__ . "/phpmailer/$f.php";
use PHPMailer\PHPMailer\PHPMailer;

function mailer(array $m): PHPMailer {
    $p = new PHPMailer(true);
    if ($m['pass'] === '') $p->isMail(); // no password saved: the hosting's own mail service sends it
    else {
        $p->isSMTP(); $p->Host = $m['host']; $p->Port = (int)$m['port']; $p->SMTPAuth = true;
        $p->Username = $m['user']; $p->Password = $m['pass'];
        $p->SMTPSecure = $m['secure'] === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
        $p->Timeout = 12; $p->getSMTPInstance()->Timelimit = 20; // give up on a mail server that stops answering
    }
    $p->CharSet = 'UTF-8'; $p->XMailer = ' ';
    $p->setFrom($m['user'], site()['name']);
    return $p;
}
/** Wrap paragraphs and rows in a plain, sturdy email layout. Everything is escaped here. */
function letter(PHPMailer $p, array $before, array $rows, array $after, ?array $button = null): void {
    $s = site(); $para = fn($t) => '<p style="margin:0 0 16px">' . nl2br(e($t)) . '</p>';
    $table = ''; $text = '';
    foreach ($rows as $k => $v) { $table .= '<tr><th align="left" valign="top" style="padding:8px 16px 8px 0;border-top:1px solid #c5d8cf;color:#0b3d2e;width:140px">' . e($k) . '</th><td valign="top" style="padding:8px 0;border-top:1px solid #c5d8cf">' . nl2br(e($v)) . '</td></tr>'; $text .= "$k: $v\n"; }
    $p->isHTML(true);
    $p->Body = '<!doctype html><html lang="en"><body style="margin:0;background:#edf5f1"><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px 12px"><table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fff;font:16px/1.6 Georgia,serif;color:#111">'
        . '<tr><td style="background:#0b3d2e;color:#fff;padding:20px 28px;font:bold 20px Arial,sans-serif">' . e($s['name']) . '</td></tr><tr><td style="padding:28px">' . implode('', array_map($para, $before))
        . ($rows ? '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 20px;font-size:15px;border-bottom:1px solid #c5d8cf">' . $table . '</table>' : '')
        . ($button ? '<p style="margin:0 0 20px"><a href="' . e($button[1]) . '" style="display:inline-block;background:#0b3d2e;color:#fff;padding:12px 20px;font:bold 15px Arial,sans-serif;text-decoration:none">' . e($button[0]) . '</a></p>' : '')
        . implode('', array_map($para, $after)) . '</td></tr></table></td></tr></table></body></html>';
    $p->AltBody = implode("\n\n", array_filter([...$before, trim($text), $button ? "$button[0]: $button[1]" : '', ...$after]));
}
/** Use the name only if it looks like one, so the form cannot be used to send adverts to strangers. */
function greeting(string $name): string { return preg_match("/^[\p{L}\p{M}][\p{L}\p{M} '’-]{0,59}$/u", $name) ? "Dear $name," : 'Hello,'; }

function send_alert(array $r, ?int $id): void {
    $c = config(); $p = mailer($c['mail']); $booking = $r['kind'] === 'booking';
    $p->addAddress($c['mail']['admin']); $p->addReplyTo($r['email'], $r['name']);
    $p->Subject = $booking ? "New booking request {$r['ref']}: {$r['name']}" : "New enquiry: {$r['name']}";
    letter($p, [$booking ? 'A new booking request came in from the website.' : 'A new enquiry came in from the website.'],
        array_filter(['Reference' => $r['ref'], 'Name' => $r['name'], 'Email' => $r['email'], 'Phone' => $r['phone']] + $r['details'] + ['Message' => $r['message']], fn($v) => (string)$v !== ''),
        ['Reply to this email to answer the traveller directly.'], $id ? ['Open in the dashboard', $c['url'] . "/admin/?id=$id"] : null);
    $p->send();
}
function send_thanks(array $r): void {
    $c = config(); $p = mailer($c['mail']); $n = site()['name'];
    $p->addAddress($r['email']); $p->addReplyTo($c['mail']['admin'], $n); $p->addCustomHeader('Auto-Submitted', 'auto-replied');
    if ($r['kind'] === 'booking') {
        $p->Subject = "Your booking request, reference {$r['ref']}";
        $safe = array_intersect_key($r['details'], array_flip(['Trip', 'Start date', 'Adults', 'Children'])); // only values we checked, never free text
        letter($p, [greeting($r['name']), "Thank you for your booking request. Your reference is {$r['ref']}. Please mention it whenever you contact us."], ['Reference' => $r['ref']] + $safe,
            ['Your trip is not confirmed yet. We will check permits and places to stay for your dates, then reply with the details and the price.', 'If anything above is wrong, reply to this email and tell us.', "$n\n" . site()['tagline']]);
    } else {
        $p->Subject = "Thank you for your enquiry";
        letter($p, [greeting($r['name']), "Thank you for writing to $n. We have your message and will reply by email.", 'If you want to add something, just reply to this email.', "$n\n" . site()['tagline']], [], []);
    }
    $p->send();
}
/** Send one of the two emails and write down what happened. Returns an error in words, or an empty string. */
function deliver(string $which, array $r, ?int $id, bool $by_hand = false): string {
    $state = 'sent'; $error = '';
    try {
        if (empty(config()['mail'])) return 'Email is not set up yet.';
        if ($which === 'thanks' && !$by_hand && !(allow('thanks' . strtolower($r['email']), 3, 86400) && allow('thanks-all', 60, 3600))) { $state = 'held'; $error = 'Held back, because too many were sent.'; }
        else $which === 'alert' ? send_alert($r, $id) : send_thanks($r);
    } catch (Throwable $x) { $state = 'failed'; $error = clean($x->getMessage(), 300); error_log("hidden bliss: $which email failed: $error"); }
    if ($id) try {
        query('UPDATE hb_requests SET ' . ($which === 'alert' ? 'alert' : 'thanks') . ' = ? WHERE id = ?', [$state, $id]);
        add_event($id, 'log', ($which === 'alert' ? 'Email to the admin address' : 'Thank-you email') . ($state === 'sent' ? ' sent' : ": $error"));
    } catch (Throwable $x) { error_log('hidden bliss: could not record email result: ' . $x->getMessage()); }
    return $error;
}
