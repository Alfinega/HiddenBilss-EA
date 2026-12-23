<section class="wrap intro">
  <?= part('trail', ['trail' => $trail]) ?>
  <h1>Things to do in Uganda</h1>
  <p class="answer">Trek mountain gorillas, watch elephants from a boat, track golden monkeys through bamboo, look for shoebill, or walk with Batwa guides. Each page covers where to go, what it costs and what it is really like.</p>
</section>
<section class="wrap">
  <?= part('tiles', ['tiles' => array_map(fn($x) => ['link' => "/things-to-do/{$x['slug']}/", 'name' => $x['short'], 'note' => place_names($x['parks']), 'img' => $x['img']], $activities)]) ?>
</section>
<?= part('call') ?>
