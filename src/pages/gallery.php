<section class="wrap intro">
  <?= part('trail', ['trail' => $trail]) ?>
  <h1>Photos of Uganda</h1>
  <p class="answer">Every picture here was taken in Uganda and comes from the Uganda Wildlife Authority photo bank.</p>
</section>
<section class="wrap">
  <ul class="wall">
<?php foreach ($images as $name => $i): ?>
    <li><?= img($name, '(max-width:700px) 50vw, 380px') ?><span><?= e($i['alt'] . ($i['place'] ? ", {$i['place']}" : '')) ?></span></li>
<?php endforeach ?>
  </ul>
</section>
<?= part('call') ?>
