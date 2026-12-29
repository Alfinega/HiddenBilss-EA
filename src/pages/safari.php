<?php ob_start() ?>
<dl class="facts">
  <div><dt>Length</dt><dd><?= $t['days'] === 1 ? '1 day' : "{$t['days']} days, " . ($t['days'] - 1) . ($t['days'] === 2 ? ' night' : ' nights') ?></dd></div>
  <div><dt>Route</dt><dd><?= e($t['route']) ?></dd></div>
  <div><dt>Good for</dt><dd><?= e($t['best']) ?></dd></div>
</dl>
<p class="acts"><a class="btn" href="/book/?trip=<?= $t['slug'] ?>">Book now</a> <a class="btn alt" href="/plan/?trip=<?= $t['slug'] ?>">Ask a question</a></p>
<?php $more = ob_get_clean() ?>
<?= part('intro', ['trail' => $trail, 'heading' => $t['title'], 'answer' => $t['answer'], 'picture' => $t['img'], 'more' => $more]) ?>

<section class="wrap two">
  <div class="main">
    <h2><?= $t['days'] === 1 ? 'The day' : 'Day by day' ?></h2>
    <ol class="plan">
<?php foreach ($t['plan'] as $i => $d): ?>
      <li>
        <h3><span>Day <?= $i + 1 ?></span> <?= e($d['title']) ?></h3>
        <p><?= e($d['text']) ?></p>
<?php if ($d['night']): ?>
        <p class="night">Overnight: <?= e($d['night']) ?></p>
<?php endif ?>
      </li>
<?php endforeach ?>
    </ol>
<?php if ($t['permits']): ?>
    <div class="scroll" tabindex="0" role="region" aria-label="Table">
      <table>
        <caption>Official fees on this trip, for adults living outside Uganda</caption>
        <tbody>
<?php foreach ($t['permits'] as $f): ?>
          <tr><th scope="row"><?= e($f['item']) ?></th><td><?= e($f['price']) ?></td></tr>
<?php endforeach ?>
        </tbody>
      </table>
    </div>
    <?= part('sources', ['sources' => [$common['tariff']]]) ?>

<?php endif ?>
    <div class="inc">
      <div>
        <h2><?= isset($t['included']) ? 'Included' : 'Usually included' ?></h2>
        <ul>
<?php foreach ($t['included'] ?? $common['included'] as $x): ?>
          <li><?= e($x) ?></li>
<?php endforeach ?>
        </ul>
      </div>
      <div>
        <h2><?= isset($t['extra']) ? 'Not included' : 'Usually extra' ?></h2>
        <ul>
<?php foreach ($t['extra'] ?? $common['extra'] as $x): ?>
          <li><?= e($x) ?></li>
<?php endforeach ?>
        </ul>
      </div>
    </div>
    <p>We quote each trip for your dates, group size and choice of lodge, so there is no list price here.</p>
  </div>
  <aside>
    <?= part('map', ['only' => $t['parks']]) ?>
    <h2>On the route</h2>
    <ul>
<?php foreach ($t['parks'] as $s): ?>
      <li><a href="/places/<?= $s ?>/"><?= e(find($places, $s)['name']) ?></a></li>
<?php endforeach ?>
    </ul>
  </aside>
</section>

<?= part('photos', ['photos' => $t['gallery']]) ?>
<?= part('faq', ['faqs' => $t['faqs'], 'heading' => 'Good to know']) ?>
<section class="wrap">
  <h2>You might also like</h2>
  <?= part('trips', ['trips' => $related]) ?>
</section>
<?= part('call', ['trip' => $t['slug']]) ?>
