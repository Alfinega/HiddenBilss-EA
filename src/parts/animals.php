<ul class="beasts">
<?php foreach ($animals as $a): ?>
  <li data-park="<?= e(implode('|', $a['places'])) ?>">
    <?= img($a['img'], '(max-width:700px) 50vw, 260px') ?>

    <h3><?= e($a['name']) ?></h3>
    <p><?= e(implode(', ', $a['places']) ?: 'Common near water and gardens') ?></p>
  </li>
<?php endforeach ?>
</ul>
