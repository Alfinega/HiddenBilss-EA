<?= part('intro', ['trail' => $trail, 'heading' => 'Our team', 'answer' => 'An itinerary depends on the people behind it. This page introduces the people at ' . $site['name'] . ' who plan your trip and travel with you.', 'picture' => 'ranger-guide-in-forest']) ?>
<section class="wrap">
<?php if ($team): ?>
  <h2 class="mid">Meet the team</h2>
  <ul class="team<?= count($team) < 4 ? ' few' : '' ?>">
<?php foreach ($team as $m): ?>
    <li<?= empty($m['lead']) ? '' : ' class="lead"' ?>><?php if (!empty($m['photo'])): ?><img src="/img/team/<?= e($m['photo']) ?>?v=<?= substr(md5_file(__DIR__ . '/../../public/img/team/' . $m['photo']), 0, 8) ?>" alt="<?= e($m['name']) ?>" width="360" height="360"><?php endif ?><strong><?= e($m['name']) ?></strong><?php if (!empty($m['role'])): ?><span><?= e($m['role']) ?></span><?php endif ?><?php if (!empty($m['about'])): ?><p><?= e($m['about']) ?></p><?php endif ?></li>
<?php endforeach ?>
  </ul>
<?php else: ?>
  <div class="soon">
    <h2>Team profiles are coming soon</h2>
    <p>We are preparing names, photos and short introductions. Until then, write or call and you will speak to us directly.</p>
  </div>
<?php endif ?>
</section>
<section class="wrap two">
  <div class="main">
    <h2>Who you meet on your itinerary</h2>
    <ol class="steps">
      <li><h3>Your planner</h3><p>Answers your first message, drafts the route and changes it with you until it fits.</p></li>
      <li><h3>Your driver-guide</h3><p>Drives you and travels with you from the first day to the last.</p></li>
      <li><h3>Park rangers</h3><p>Uganda Wildlife Authority rangers lead gorilla treks and other guided walks in the parks.</p></li>
    </ol>
  </div>
  <aside><?= part('contact') ?></aside>
</section>
<?= part('call') ?>
