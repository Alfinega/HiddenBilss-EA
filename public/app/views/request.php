<?php
global $heading; $heading = label($r); $booking = $r['kind'] === 'booking'; $wa = whatsapp($r['phone']);
$subject = $booking ? "Your booking request {$r['ref']}" : 'Your enquiry to ' . site()['name'];
$mails = ['alert' => 'Copy to the admin address', 'thanks' => 'Thank-you to the traveller']; $said = ['sent' => 'Sent', 'failed' => 'Failed', 'waiting' => 'Not sent', 'held' => 'Held back'];
?>
<p><a href="/admin/">All requests</a></p>
<div class="head">
  <h1><?= e($r['name']) ?></h1>
  <p><?= $booking ? 'Booking request' : 'Enquiry' ?> <strong><?= $booking ? e($r['ref']) : $r['id'] ?></strong>, received <?= when($r['created_at']) ?></p>
</div>
<div class="two">
  <div>
    <p class="acts"><a class="btn" href="mailto:<?= e(rawurlencode($r['email'])) ?>?subject=<?= e(rawurlencode($subject)) ?>">Reply by email</a>
<?php if ($wa): ?>
      <a class="btn alt" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
<?php endif; if ($r['phone'] !== ''): ?>
      <a class="btn alt" href="tel:<?= e(preg_replace('/[^\d+]/', '', $r['phone'])) ?>">Call</a>
<?php endif ?></p>
    <dl>
      <div><dt>Email</dt><dd><?= e($r['email']) ?></dd></div>
<?php if ($r['phone'] !== ''): ?>
      <div><dt>Phone</dt><dd><?= e($r['phone']) ?></dd></div>
<?php endif; foreach ($r['details'] as $k => $v): ?>
      <div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div>
<?php endforeach; if ($r['message'] !== ''): ?>
      <div><dt>Message</dt><dd><?= nl2br(e($r['message'])) ?></dd></div>
<?php endif ?>
    </dl>
    <section>
      <h2>Notes and history</h2>
      <form method="post" action="/admin/?id=<?= $r['id'] ?>"><?= token() ?>
        <p><label for="note">Private note</label><textarea id="note" name="note" rows="3" maxlength="4000" required></textarea></p>
        <p><button class="btn alt" name="do" value="note">Add note</button></p>
      </form>
      <ol class="log">
<?php foreach ($events as $x): ?>
        <li class="<?= $x['kind'] === 'note' ? 'note' : 'auto' ?>"><time><?= when($x['at']) ?></time> <?= nl2br(e($x['body'])) ?></li>
<?php endforeach ?>
      </ol>
    </section>
  </div>
  <aside>
    <section>
      <h2>Status</h2>
      <form method="post" action="/admin/?id=<?= $r['id'] ?>"><?= token() ?>
        <p><label for="status">This request is</label><select id="status" name="status">
<?php foreach (STATUSES as $k => $n): ?>
          <option value="<?= $k ?>"<?= $k === $r['status'] ? ' selected' : '' ?>><?= $n ?></option>
<?php endforeach ?>
        </select><span class="hint">The traveller is not told about this.</span></p>
        <p><button class="btn" name="do" value="status">Save status</button></p>
      </form>
    </section>
    <section>
      <h2>Emails</h2>
<?php foreach ($mails as $k => $n): ?>
      <form class="mail" method="post" action="/admin/?id=<?= $r['id'] ?>"><?= token() ?><input type="hidden" name="which" value="<?= $k ?>">
        <p><?= $n ?>: <strong<?= $r[$k] === 'sent' ? '' : ' class="warn"' ?>><?= $said[$r[$k]] ?? 'Unknown' ?></strong></p>
<?php if ($mail): ?>
        <button class="link" name="do" value="send" aria-label="<?= $r[$k] === 'sent' ? 'Send again' : 'Send now' ?>: <?= $n ?>"><?= $r[$k] === 'sent' ? 'Send again' : 'Send now' ?></button>
<?php endif ?>
      </form>
<?php endforeach ?>
    </section>
    <details>
      <summary>Delete this request</summary>
      <form method="post" action="/admin/?id=<?= $r['id'] ?>"><?= token() ?>
        <p>This removes the traveller's details, notes and history for good.</p>
        <p><label class="tick"><input type="checkbox" name="sure" value="yes" required> Yes, delete it</label></p>
        <p><button class="btn danger" name="do" value="delete">Delete</button></p>
      </form>
    </details>
  </aside>
</div>
