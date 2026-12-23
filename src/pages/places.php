<section class="wrap intro">
  <?= part('trail', ['trail' => $trail]) ?>
  <h1>Places to visit in Uganda</h1>
  <p class="answer">Uganda packs waterfalls, volcanoes, boiling springs, rainforest and savanna into one small country. This page covers <?= count($places) ?> destinations, <?= count($all_sites) ?> photographed sites and natural features, <?= count($all_more) ?> more places to add to a route, and <?= count($wildlife) ?> kinds of wildlife.</p>
</section>

<section class="where">
  <div class="wrap">
    <div>
      <h2>Parks, reserves and towns</h2>
      <ul class="plist">
<?php foreach ($places as $p): ?>
        <li><a href="/places/<?= $p['slug'] ?>/"><?= e($p['name']) ?></a><span><?= e($p['known']) ?></span></li>
<?php endforeach ?>
      </ul>
    </div>
    <?= part('map') ?>
  </div>
</section>

<div class="wrap catalogue">
  <h2 class="big">Sites and natural features</h2>
  <div class="filter" hidden>
    <span id="fp">Show sites in</span>
    <div role="group" aria-labelledby="fp">
      <button aria-pressed="true" data-p="">All of Uganda</button>
<?php foreach ($places as $p): if (isset($p['img'])): ?>
      <button aria-pressed="false" data-p="<?= e($p['short']) ?>"><?= e($p['short']) ?></button>
<?php endif; endforeach ?>
    </div>
  </div>
<?php foreach ($sites as $g): ?>
  <section>
    <h2><?= e($g['group']) ?></h2>
    <?= part('sites', ['sites_list' => $g['items']]) ?>
  </section>
<?php endforeach ?>

  <section id="more" class="dir">
    <h2><?= count($all_more) ?> more places to add to a route</h2>
<?php foreach ($more_places as $g): ?>
    <div>
      <h3><?= e($g['group']) ?></h3>
      <dl>
<?php foreach ($g['items'] as $x): ?>
        <div><dt><?= e($x['name']) ?> <span><?= e($x['kind']) ?></span></dt><dd><?= e($x['text']) ?></dd></div>
<?php endforeach ?>
      </dl>
    </div>
<?php endforeach ?>
  </section>

  <section id="wildlife">
    <h2>Wildlife, and where to look for it</h2>
    <?= part('animals', ['animals' => $wildlife]) ?>
    <p>These are wild animals in open country. We tell you where the odds are good, and never promise a sighting.</p>
  </section>
</div>
<?= part('call') ?>
