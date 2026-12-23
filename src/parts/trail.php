<?php $last = array_key_last($trail); ?>
<nav class="crumbs" aria-label="Breadcrumb"><ol>
<li><a href="/">Home</a></li>
<?php foreach ($trail as $name => $link): ?>
<?php if ($name === $last): ?>
<li aria-current="page"><?= e($name) ?></li>
<?php else: ?>
<li><a href="<?= $link ?>"><?= e($name) ?></a></li>
<?php endif; endforeach ?>
</ol></nav>
