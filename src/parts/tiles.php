<?php /* $tiles: list of link, name, note, img */ ?>
<ul class="tiles">
<?php foreach ($tiles as $x): ?>
  <li><a href="<?= $x['link'] ?>"><?= img($x['img'], '(max-width:700px) 50vw, 300px') ?><strong><?= e($x['name']) ?></strong><?= $x['note'] !== '' ? '<span>' . e($x['note']) . '</span>' : '' ?></a></li>
<?php endforeach ?>
</ul>
