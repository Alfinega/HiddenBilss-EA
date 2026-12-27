<?php $in_use = !empty($_SESSION['user']) && !in_array($name, ['login', 'claim'], true) ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($heading ?? $title ?? 'Dashboard') ?> | <?= e(site()['name']) ?></title>
<link rel="icon" href="/icon-192.png" type="image/png">
<link rel="stylesheet" href="/css/admin.css">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header>
  <div class="wrap">
    <a class="brand" href="/admin/"><img src="/img/logo-white-320.webp" width="46" height="47" alt=""><?= e(site()['name']) ?></a>
<?php if ($in_use): ?>
    <nav aria-label="Dashboard">
      <a href="/admin/"<?= in_array($name, ['list', 'request'], true) ? ' aria-current="page"' : '' ?>>Requests</a>
      <a href="/admin/?page=settings"<?= $name === 'settings' ? ' aria-current="page"' : '' ?>>Settings</a>
      <a href="/">View website</a>
      <form method="post" action="/admin/"><?= token() ?><button class="link" name="do" value="logout">Sign out</button></form>
    </nav>
<?php endif ?>
  </div>
</header>
<main id="main" class="wrap">
<?php if ($notice): ?>
  <p class="notice<?= $notice[1] ? ' bad' : '' ?>" role="status"><?= e($notice[0]) ?></p>
<?php endif ?>
<?= $body ?>
</main>
</body>
</html>
