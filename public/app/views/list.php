<?php
global $heading; $heading = 'Requests';
$now = compact('kind', 'status', 'find');
$link = fn(array $x) => '/admin/' . (($q = http_build_query(array_filter($x + $now))) ? "?$q" : '');
?>
<div class="head">
  <h1>Requests</h1>
  <p><?php $b = (int)($new['booking'] ?? 0); $q = (int)($new['enquiry'] ?? 0) ?><?= $b || $q ? "Waiting for you: $b new booking" . ($b === 1 ? '' : 's') . " and $q new enquir" . ($q === 1 ? 'y' : 'ies') . '.' : 'Nothing new is waiting.' ?></p>
</div>
<?php if ($moved): ?>
<p class="notice" role="status"><?= $moved ?> saved request<?= $moved === 1 ? ' was' : 's were' ?> added from the waiting file.</p>
<?php endif; if (!$mail): ?>
<p class="notice bad">Emails are off, so nobody is being thanked or told about new requests. <a href="/admin/?page=settings">Set up email</a></p>
<?php endif; if ($failed): ?>
<p class="notice bad"><?= $failed ?> request<?= $failed === 1 ? ' has an email that was' : 's have emails that were' ?> not sent. Look for "Email failed" in the list and open it to send again.</p>
<?php endif ?>
<nav class="tabs" aria-label="Type">
<?php foreach (['' => 'All', 'booking' => 'Bookings', 'enquiry' => 'Enquiries'] as $k => $n): ?>
  <a href="<?= e($link(['kind' => $k])) ?>"<?= $k === $kind ? ' aria-current="true"' : '' ?>><?= $n ?></a>
<?php endforeach ?>
</nav>
<form class="tools" method="get" action="/admin/">
<?php if ($kind): ?>
  <input type="hidden" name="kind" value="<?= $kind ?>">
<?php endif ?>
  <p><label for="find">Search</label><input id="find" name="find" type="search" value="<?= e($find) ?>" placeholder="Name, email or reference"></p>
  <p><label for="status">Status</label><select id="status" name="status"><option value="">All except spam</option>
<?php foreach (STATUSES as $k => $n): ?>
    <option value="<?= $k ?>"<?= $k === $status ? ' selected' : '' ?>><?= $n ?></option>
<?php endforeach ?>
  </select></p>
  <p><button class="btn alt">Show</button></p>
</form>
<?php if (!$rows): ?>
<p class="empty"><?= $find !== '' || $status || $kind ? 'No requests match. <a href="/admin/">Show all</a>' : 'No requests yet. When someone fills in a form on the website, it appears here.' ?></p>
<?php else: ?>
<table class="list">
  <thead><tr><th scope="col">Request</th><th scope="col">Traveller</th><th scope="col">Trip</th><th scope="col">Received</th><th scope="col">Status</th></tr></thead>
  <tbody>
<?php foreach ($rows as $r): $d = json_decode($r['details'], true) ?: [] ?>
    <tr<?= $r['status'] === 'new' ? ' class="new"' : '' ?>>
      <td><a href="/admin/?id=<?= $r['id'] ?>"><?= e(label($r)) ?></a><span><?= $r['kind'] === 'booking' ? 'Booking' : 'Enquiry' ?></span></td>
      <td><?= e($r['name']) ?><span><?= e($r['email']) ?></span></td>
      <td><?= e($d['Trip'] ?? 'Not chosen') ?><span><?= e($d['Start date'] ?? $d['When'] ?? '') ?></span></td>
      <td><?= when($r['created_at']) ?></td>
      <td><b class="status s-<?= e($r['status']) ?>"><?= STATUSES[$r['status']] ?></b><?php if ($r['alert'] === 'failed' || $r['thanks'] === 'failed'): ?><span class="warn">Email failed</span><?php endif ?></td>
    </tr>
<?php endforeach ?>
  </tbody>
</table>
<div class="under">
  <p><?= $total ?> request<?= $total === 1 ? '' : 's' ?><?= $pages > 1 ? ", page $at of $pages" : '' ?></p>
  <p>
<?php if ($at > 1): ?>
    <a href="<?= e($link(['p' => $at - 1])) ?>">Newer</a>
<?php endif; if ($at < $pages): ?>
    <a href="<?= e($link(['p' => $at + 1])) ?>">Older</a>
<?php endif ?>
    <a href="<?= e($link(['page' => 'export'])) ?>">Download for Excel</a>
  </p>
</div>
<?php endif ?>
