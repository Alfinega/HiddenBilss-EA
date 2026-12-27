<?= part('intro', ['trail' => $trail, 'heading' => $x['title'], 'answer' => $x['answer'], 'picture' => $x['img']]) ?>
<section class="wrap two">
  <div class="main">
    <?= part('text', ['body' => $x['body']]) ?>
    <?= part('sources', ['sources' => [$common['tariff']]]) ?>
  </div>
  <aside>
    <?= part('map', ['only' => $x['parks']]) ?>
    <h2>Where to go</h2>
    <ul>
<?php foreach ($x['parks'] as $s): ?>
      <li><a href="/places/<?= $s ?>/"><?= e(find($places, $s)['name']) ?></a></li>
<?php endforeach ?>
    </ul>
    <?= part('guides', ['slug' => $x['slug']]) ?>
  </aside>
</section>
<?= part('faq', ['faqs' => $x['faqs']]) ?>
<section class="wrap">
  <h2>Safaris that include this</h2>
  <?= part('trips', ['trips' => array_map(fn($s) => find($safaris, $s), $x['trips'])]) ?>
</section>
<?= part('call') ?>
