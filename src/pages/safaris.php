<section class="wrap intro">
  <?= part('trail', ['trail' => $trail]) ?>
  <h1>Uganda itineraries, from 1 to 15 days</h1>
  <p class="answer">These <?= count($safaris) ?> private trips cover the parks, lakes and towns we visit in Uganda. Use one as it is or treat it as a first draft. Each page lists the route, the overnight stops and any official permit and park fees.</p>
</section>
<section class="wrap">
  <div class="filter" hidden>
    <span id="fl">Show trips for</span>
    <div role="group" aria-labelledby="fl">
      <button aria-pressed="true" data-f="">Everything</button>
<?php foreach ($needs as $n): if (in_array($n['label'], array_column($safaris, 'need'), true)): ?>
      <button aria-pressed="false" data-f="<?= e($n['label']) ?>"><?= e($n['label']) ?></button>
<?php endif; endforeach ?>
    </div>
  </div>
  <?= part('trips', ['trips' => $safaris]) ?>
  <div class="soon">
    <h2>More itineraries coming soon</h2>
    <p>We are adding new routes. If you already have one in mind, <a href="/plan/">tell us about it</a> and we will plan it with you.</p>
  </div>
</section>
<?= part('call') ?>
