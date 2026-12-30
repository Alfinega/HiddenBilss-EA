<ul class="trips">
<?php foreach ($trips as $t): ?>
  <li data-need="<?= e($t['need']) ?>" data-days="<?= $t['days'] ?>">
    <a href="/itineraries/<?= $t['slug'] ?>/">
      <?= img($t['img'], '(max-width:700px) 88px, 150px') ?>

      <span class="t"><strong><?= e($t['title']) ?></strong><span><?= e($t['line']) ?></span></span>
      <span class="m"><b><?= $t['days'] ?> <?= $t['days'] === 1 ? 'day' : 'days' ?></b><span><?= e(place_names($t['parks'])) ?></span></span>
    </a>
  </li>
<?php endforeach ?>
</ul>
