<section class="wrap intro">
  <?= part('trail', ['trail' => $trail]) ?>
  <h1>Uganda travel guides</h1>
  <p class="answer">Short answers to the questions that decide a trip: what permits cost, when to come, what you need to enter the country and what to put in your bag.</p>
</section>
<section class="wrap">
  <?= part('tiles', ['tiles' => array_map(fn($g) => ['link' => "/guides/{$g['slug']}/", 'name' => $g['short'], 'note' => '', 'img' => $g['img']], $guides)]) ?>
</section>
<?= part('call') ?>
