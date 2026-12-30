<?php $photo = isset($p['img']); ?>
<?php if ($photo): ?>
<?= part('intro', ['trail' => $trail, 'heading' => $p['name'], 'answer' => $p['answer'], 'picture' => $p['img']]) ?>
<?php else: /* no photo yet, so the map leads */ ?>
<section class="split mapped">
  <div class="txt">
    <?= part('trail', ['trail' => $trail]) ?>
    <h1><?= e($p['name']) ?></h1>
    <p class="answer"><?= e($p['answer']) ?></p>
  </div>
  <div class="mapside"><?= part('map', ['only' => [$p['slug']]]) ?></div>
</section>
<?php endif ?>

<section class="wrap two">
  <div class="main"><?= part('text', ['body' => $p['body']]) ?></div>
  <aside>
    <?= $photo ? part('map', ['only' => [$p['slug']]]) : '' ?>
    <dl class="facts">
      <div><dt>Known for</dt><dd><?= e($p['known']) ?></dd></div>
      <div><dt>Size</dt><dd><?= e($p['size']) ?></dd></div>
      <div><dt>Entry, adult living outside Uganda</dt><dd><?= e($p['fee']) ?><?= preg_match('/^US\$\d+$/', $p['fee']) ? ' for 24 hours' : '' ?></dd></div>
      <div><dt>From Kampala by road</dt><dd><?= e($p['road']) ?></dd></div>
      <div><dt>By air</dt><dd><?= e($p['air']) ?></dd></div>
      <div><dt>How long to stay</dt><dd><?= e($p['stay']) ?></dd></div>
    </dl>
    <?= part('guides', ['slug' => $p['slug']]) ?>
  </aside>
</section>

<?php if ($here): ?>
<div class="wrap catalogue">
  <section>
    <h2>What to see in <?= e($p['short']) ?></h2>
    <?= part('sites', ['sites_list' => $here, 'show_place' => false]) ?>
  </section>
<?php if ($animals): ?>
  <section>
    <h2>Wildlife here</h2>
    <?= part('animals', ['animals' => $animals]) ?>
  </section>
<?php endif ?>
</div>
<?php endif ?>

<section class="wrap">
  <h2><?= $direct ? 'Itineraries that go to ' . e($p['short']) : 'Trips we can build this into' ?></h2>
  <?= part('trips', ['trips' => $trips]) ?>
</section>
<?php if ($todo): ?>
<p class="wrap also">Things to do here: <?= implode(', ', array_map(fn($x) => '<a href="/things-to-do/' . $x['slug'] . '/">' . e(mb_strtolower($x['short'])) . '</a>', $todo)) ?>.</p>
<?php endif ?>
<?= part('faq', ['faqs' => $p['faqs']]) ?>
<div class="wrap"><?= part('sources', ['sources' => $p['sources'] ?? [$common['tariff']]]) ?></div>
<?= part('call') ?>
