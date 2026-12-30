<?php
$now = $needs[0];
// Each need leads to an itinerary, or to a place or activity when no set itinerary fits it
$goal = function (array $n) use ($safaris, $places, $activities): array {
    if (isset($n['trip'])) return ["/itineraries/{$n['trip']}/", find($safaris, $n['trip'])['title']];
    if (isset($n['place'])) return ["/places/{$n['place']}/", find($places, $n['place'])['name']];
    return ["/things-to-do/{$n['activity']}/", find($activities, $n['activity'])['title']];
};
?>
<section class="hero">
  <div class="wrap">
    <div class="say">
      <h1>Uganda itineraries for whatever you need most</h1>
      <p class="lead" id="need-label">Right now I could use some</p>
      <div class="needs" role="group" aria-labelledby="need-label">
<?php foreach ($needs as $n): [$link, $label] = $goal($n); ?>
        <a href="<?= $link ?>" data-img="<?= $n['img'] ?>" data-w="<?= $images[$n['img']]['w'] ?>" data-line="<?= e($n['line']) ?>" data-trip="<?= e($label) ?>" data-alt="<?= e($images[$n['img']]['alt']) ?>"<?= $n === $now ? ' aria-current="true"' : '' ?>><?= e($n['label']) ?></a>
<?php endforeach ?>
      </div>
      <p class="line" aria-live="polite"><?= e($now['line']) ?></p>
    </div>
    <div class="roundel">
      <div class="lens"><?= img($now['img'], '(max-width:900px) 84vw, 520px', true) ?></div>
      <svg class="rings" viewBox="0 0 600 600" aria-hidden="true"><circle cx="300" cy="300" r="290" pathLength="100" stroke-dasharray="33 17" stroke-dashoffset="-8.5"/><circle cx="300" cy="300" r="270"/></svg>
      <a class="ribbon" href="<?= $goal($now)[0] ?>"><?= e($goal($now)[1]) ?></a>
    </div>
  </div>
  <svg class="ridge" viewBox="0 0 1440 170" preserveAspectRatio="none" aria-hidden="true">
    <path class="far" d="M0 120 180 60 300 96 470 18 640 92 800 50 960 104 1130 30 1290 88 1440 56V170H0Z"/>
    <path d="M0 150 140 112 330 146 520 84 700 140 900 104 1080 148 1260 96 1440 134V170H0Z"/>
  </svg>
</section>

<section class="where">
  <div class="wrap">
    <div>
      <h2><?= count($places) ?> places, one country</h2>
      <p>Uganda is about the size of the United Kingdom. In a week you can go from mountain rainforest to open savanna to the banks of the Nile. Pick a place on the map to see what lives there.</p>
      <ul class="plist">
<?php foreach ($places as $p): if (isset($p['img'])): ?>
        <li><a href="/places/<?= $p['slug'] ?>/"><?= e($p['short']) ?></a><span><?= e($p['known']) ?></span></li>
<?php endif; endforeach ?>
      </ul>
      <p>Also on the map: <?= implode(', ', array_map(fn($p) => '<a href="/places/' . $p['slug'] . '/">' . e($p['short']) . '</a>', array_filter($places, fn($p) => !isset($p['img'])))) ?>.</p>
      <p><a class="more" href="/places/">See every place, site and animal</a></p>
    </div>
    <?= part('map') ?>
  </div>
</section>

<section class="wrap">
  <div class="head">
    <h2>Itineraries to start from</h2>
    <p>Every plan can be stretched, shortened or slowed down.</p>
  </div>
  <?= part('trips', ['trips' => array_slice($safaris, 0, 6)]) ?>
  <p><a class="more" href="/itineraries/">All <?= count($safaris) ?> itineraries</a></p>
</section>

<section class="permit">
  <div class="wrap">
    <figure><?= img('silverback-gorilla-in-forest', '(max-width:900px) 100vw, 560px') ?></figure>
    <div>
      <h2>Gorilla permits are US$200 cheaper in three months of the year</h2>
      <p>The Uganda Wildlife Authority charges visitors living outside Uganda US$800 for a gorilla permit. In April, May and November it is US$600. You trade some rain for a quieter forest.</p>
      <p><a class="btn" href="/guides/gorilla-permit-prices/">See all permit prices</a></p>
    </div>
  </div>
</section>

<section class="wrap">
  <div class="head"><h2>Things to do</h2></div>
  <?= part('tiles', ['tiles' => array_map(fn($x) => ['link' => "/things-to-do/{$x['slug']}/", 'name' => $x['short'], 'note' => place_names(array_slice($x['parks'], 0, 2)), 'img' => $x['img']], $activities)]) ?>
</section>

<?= part('faq', ['faqs' => $faqs]) ?>
<?= part('call') ?>
