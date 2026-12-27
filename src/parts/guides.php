<?php $useful = array_filter($guides, fn($g) => in_array($slug, $g['for'], true)); if ($useful): ?>
<h2>Useful guides</h2>
<ul>
<?php foreach ($useful as $g): ?>
  <li><a href="/guides/<?= $g['slug'] ?>/"><?= e($g['title']) ?></a></li>
<?php endforeach ?>
</ul>
<?php endif ?>
