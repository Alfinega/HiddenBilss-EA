<?php foreach ($body as $b): ?>
<h2><?= e($b['heading']) ?></h2>
<p><?= e($b['text']) ?></p>
<?php endforeach ?>
