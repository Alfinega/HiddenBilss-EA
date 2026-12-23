<?php $show_place ??= true; ?>
<ul class="sites">
<?php foreach ($sites_list as $s): ?>
  <li id="<?= $s['id'] ?>" data-park="<?= e($s['place']) ?>">
    <?= img($s['img'], '(max-width:700px) 100vw, 400px') ?>

    <h3><?= e($s['name']) ?></h3>
<?php if ($show_place): $slug = array_column($places, 'slug', 'short')[$s['place']]; ?>
    <p class="at"><a href="/places/<?= $slug ?>/"><?= e($s['place']) ?></a></p>
<?php endif ?>
    <p><?= e($s['text']) ?></p>
  </li>
<?php endforeach ?>
</ul>
