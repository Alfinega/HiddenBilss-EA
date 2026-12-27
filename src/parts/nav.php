<?php foreach (['/safaris/' => 'Safaris', '/places/' => 'Places', '/things-to-do/' => 'Things to do', '/guides/' => 'Guides', '/about/' => 'About', '/team/' => 'Team'] as $link => $name): ?>
<a href="<?= $link ?>"<?= str_starts_with($path, $link) ? ' aria-current="page"' : '' ?>><?= $name ?></a>
<?php endforeach ?>
<a class="btn" href="/plan/">Plan a trip</a>
