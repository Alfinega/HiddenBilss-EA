<?php global $heading; $heading = 'Sign in' ?>
<div class="narrow">
  <h1>Sign in</h1>
<?php if ($error): ?>
  <p class="notice bad" role="alert"><?= e($error) ?></p>
<?php endif ?>
  <form method="post" action="/admin/<?= e($next) ?>"><?= token() ?>
    <p><label for="email">Email</label><input id="email" name="email" type="email" required autocomplete="username" value="<?= e($email) ?>"></p>
    <p><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></p>
    <p><button class="btn" name="do" value="login">Sign in</button></p>
  </form>
  <p><a href="/admin/?page=reset">I forgot my password</a></p>
</div>
