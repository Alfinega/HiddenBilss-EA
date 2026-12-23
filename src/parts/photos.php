<div class="wrap pair">
<?php foreach ($photos as $name): $i = $images[$name]; ?>
  <figure><?= img($name, '(max-width:700px) 100vw, 560px') ?><figcaption><?= e($i['alt'] . ($i['place'] ? ", {$i['place']}" : '')) ?>.</figcaption></figure>
<?php endforeach ?>
</div>
