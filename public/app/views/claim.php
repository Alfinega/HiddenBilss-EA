<?php global $heading; $heading = $first ? 'Set up the dashboard' : 'Choose a new password' ?>
<div class="narrow">
  <h1><?= $heading ?></h1>
  <p>To prove that this website is yours, open <strong>File Manager</strong> in your hosting account, then the <strong>private</strong> folder beside the website folder. Copy the code from <strong>setup-code.txt</strong>.</p>
<?php if ($error): ?>
  <p class="notice bad" role="alert"><?= e($error) ?></p>
<?php endif ?>
  <form method="post" action="/admin/?page=reset"><?= token() ?>
    <p><label for="code">Setup code</label><input id="code" name="code" required autocomplete="off" autocapitalize="characters" spellcheck="false" value="<?= e(clean($_POST['code'] ?? '', 40)) ?>"></p>
    <p><label for="email">Email to sign in with</label><input id="email" name="email" type="email" required autocomplete="username" value="<?= e($email) ?>"></p>
    <p><label for="password"><?= $first ? 'Password' : 'New password' ?></label><input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" aria-describedby="hint"><span class="hint" id="hint">At least 12 characters. Do not reuse one from another website.</span></p>
    <p><button class="btn" name="do" value="claim"><?= $first ? 'Create my login' : 'Save new password' ?></button></p>
  </form>
</div>
