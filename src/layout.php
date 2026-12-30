<?php $contact_place = implode(', ', array_filter([$site['address']['street'], $site['address']['city']])); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full_title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta name="robots" content="<?= $index ?>">
<?php if ($base && !$robots): ?>
<link rel="canonical" href="<?= e($url) ?>">
<?php endif ?>
<meta property="og:type" content="<?= $type === 'Article' ? 'article' : 'website' ?>">
<meta property="og:site_name" content="<?= e($site['name']) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e(share_image($picture)) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($images[$picture]['alt']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#000000">
<link rel="icon" href="/icon-192.png" type="image/png">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="preload" href="/fonts/montserrat.woff2" as="font" type="font/woff2" crossorigin>
<?= $preload ?>

<link rel="stylesheet" href="/css/site.css?v=<?= substr(md5_file(__DIR__ . '/../public/css/site.css'), 0, 8) ?>">
<script src="/js/site.js?v=<?= substr(md5_file(__DIR__ . '/../public/js/site.js'), 0, 8) ?>" defer></script>
<script type="application/ld+json"><?= $jsonld ?></script>
</head>
<body<?= $class ? " class=\"$class\"" : '' ?>>
<a class="skip" href="#main">Skip to content</a>

<header class="top">
  <div class="wrap">
    <a class="brand" href="/"><img src="/img/logo-160.webp" srcset="/img/logo-160.webp 1x, /img/logo-320.webp 2x" width="70" height="71" alt=""><?= e($site['name']) ?></a>
    <details class="menu">
      <summary>Menu</summary>
      <nav aria-label="Main"><?= part('nav', ['path' => $path]) ?></nav>
    </details>
    <nav class="bar" aria-label="Main"><?= part('nav', ['path' => $path]) ?></nav>
  </div>
</header>

<main id="main">
<?= $body ?>

</main>

<footer class="foot">
  <div class="wrap">
    <div class="foot-brand">
      <img src="/img/logo-white-320.webp" width="150" height="152" alt="<?= e($site['name'] . ', ' . mb_strtolower($site['tagline'])) ?>" loading="lazy">
      <p>Itineraries in Uganda, planned around what you need from the time away.</p>
    </div>
    <div>
      <h2>Itineraries</h2>
      <ul>
<?php foreach (array_slice($safaris, 0, 6) as $t): ?>
        <li><a href="/itineraries/<?= $t['slug'] ?>/"><?= e($t['title']) ?></a></li>
<?php endforeach ?>
        <li><a href="/itineraries/">All itineraries</a></li>
      </ul>
    </div>
    <div>
      <h2>Places</h2>
      <ul>
<?php foreach ($places as $p): if (isset($p['img'])): ?>
        <li><a href="/places/<?= $p['slug'] ?>/"><?= e($p['short']) ?></a></li>
<?php endif; endforeach ?>
      </ul>
    </div>
    <div>
      <h2>Contact</h2>
      <ul>
<?php if ($site['phone']): ?>
        <li><a href="tel:<?= e(str_replace(' ', '', $site['phone'])) ?>"><?= e($site['phone']) ?></a></li>
<?php endif; if ($whatsapp): ?>
        <li><a href="<?= $whatsapp ?>">WhatsApp</a></li>
<?php endif; if ($site['email']): ?>
        <li><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
<?php endif; if ($site['address']['city']): ?>
        <li><?= e($contact_place) ?></li>
<?php endif ?>
        <li><a href="/plan/">Plan a trip</a></li>
        <li><a href="/book/">Request a booking</a></li>
      </ul>
      <h2>More</h2>
      <ul>
        <li><a href="/team/">Our team</a></li>
        <li><a href="/questions/">Questions</a></li>
        <li><a href="/gallery/">Photos</a></li>
        <li><a href="/privacy/">Privacy</a></li>
      </ul>
    </div>
  </div>
  <div class="wrap small">
    <p>© <?= substr($site['checked'], 0, 4) ?> <?= e($site['name']) ?>.<?= $site['licence'] ? ' ' . e($site['licence']) . '.' : '' ?> Photographs: Uganda Wildlife Authority photo bank.</p>
  </div>
</footer>
</body>
</html>
