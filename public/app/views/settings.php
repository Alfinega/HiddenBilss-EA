<?php
global $heading; $heading = $setup ? 'Connect the database' : 'Settings';
$d = $c['db'] ?? []; $m = $c['mail'] ?? [];
$oops = fn(string $p) => $part === $p && $error ? '<p class="notice bad" role="alert">' . e($error) . '</p>' : '';
?>
<div class="narrow">
  <h1><?= $heading ?></h1>
<?php if (!$setup): ?>
  <section>
    <h2>Email</h2>
    <p><?= empty($c['mail']) || $part === 'mail' ? 'Emails leave from the system address. Saving sends a test message first.' : 'Emails are switched on. Saving sends a test message first.' ?></p>
    <?= $oops('mail') ?>

    <form method="post" action="/admin/?page=settings"><?= token() ?>
      <p><label for="m-user">System email address</label><input id="m-user" name="user" type="email" required value="<?= e($m['user'] ?? "system@$domain") ?>" aria-describedby="m-user-hint"><span class="hint" id="m-user-hint">All website emails are sent from here.</span></p>
      <p><label for="m-pass">Password of the system address</label><input id="m-pass" name="password" type="password" autocomplete="off" aria-describedby="m-pass-hint"><span class="hint" id="m-pass-hint"><?= empty($m['pass']) ? 'Leave empty to let the hosting send the emails without a password.' : 'Leave empty to keep the saved one.' ?></span></p>
      <p><label for="m-admin">Admin email address</label><input id="m-admin" name="admin" type="email" required value="<?= e($m['admin'] ?? "admin@$domain") ?>" aria-describedby="m-admin-hint"><span class="hint" id="m-admin-hint">Receives a copy of every request. Travellers' replies come here too.</span></p>
      <details<?= $part === 'mail' ? ' open' : '' ?>><summary>Mail server</summary>
        <p><label for="m-host">Server</label><input id="m-host" name="host" value="<?= e($m['host'] ?? MAIL_HOST) ?>"></p>
        <div class="row"><p><label for="m-sec">Security</label><select id="m-sec" name="secure"><option value="ssl">SSL/TLS (port 465)</option><option value="tls"<?= ($m['secure'] ?? '') === 'tls' ? ' selected' : '' ?>>STARTTLS (port 587)</option></select></p>
        <p><label for="m-port">Port</label><input id="m-port" name="port" inputmode="numeric" value="<?= e($m['port'] ?? 465) ?>"></p></div>
      </details>
      <p><button class="btn" name="do" value="mail">Save and send a test</button></p>
    </form>
  </section>
  <section>
    <h2>Your login</h2>
    <?= $oops('login') ?>

    <form method="post" action="/admin/?page=settings"><?= token() ?>
      <p><label for="l-email">Email</label><input id="l-email" name="email" type="email" required autocomplete="username" value="<?= e($c['login']) ?>"></p>
      <p><label for="l-now">Current password</label><input id="l-now" name="password" type="password" required autocomplete="current-password"></p>
      <p><label for="l-new">New password, if you want to change it</label><input id="l-new" name="new" type="password" minlength="12" autocomplete="new-password"></p>
      <p><button class="btn" name="do" value="login-details">Save login</button></p>
    </form>
  </section>
<?php endif ?>
  <section>
<?php if (!$setup): ?>
    <h2>Database</h2>
<?php endif ?>
    <p>These details come from <strong>PostgreSQL Databases</strong> in cPanel.</p>
    <?= $oops('database') ?>

    <form method="post" action="/admin/<?= $setup ? '' : '?page=settings' ?>"><?= token() ?>
      <p><label for="d-name">Database name</label><input id="d-name" name="name" required autocomplete="off" value="<?= e($d['name'] ?? '') ?>"></p>
      <p><label for="d-user">Database user</label><input id="d-user" name="user" required autocomplete="off" value="<?= e($d['user'] ?? '') ?>"></p>
      <p><label for="d-pass">Password of the database user</label><input id="d-pass" name="password" type="password" autocomplete="off"<?= empty($d['pass']) ? ' required' : ' aria-describedby="d-pass-hint"' ?>><?php if (!empty($d['pass'])): ?><span class="hint" id="d-pass-hint">Leave empty to keep the saved one.</span><?php endif ?></p>
      <details<?= $part === 'database' && $error ? ' open' : '' ?>><summary>Database server</summary>
        <div class="row"><p><label for="d-host">Server</label><input id="d-host" name="host" value="<?= e($d['host'] ?? 'localhost') ?>"></p>
        <p><label for="d-port">Port</label><input id="d-port" name="port" inputmode="numeric" value="<?= e($d['port'] ?? 5432) ?>"></p></div>
      </details>
      <p><button class="btn" name="do" value="database">Connect</button></p>
    </form>
  </section>
</div>
