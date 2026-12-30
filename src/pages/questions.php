<section class="wrap intro">
  <?= part('trail', ['trail' => $trail]) ?>
  <h1>Questions about a Uganda itinerary</h1>
  <p class="answer">Quick answers on cost, length, wildlife and booking. If yours is not here, <a href="/plan/">ask us</a>.</p>
</section>
<?php foreach ($questions as $i => $g): ?>
<?= part('faq', ['faqs' => $g['items'], 'heading' => $g['group'], 'id' => "q$i"]) ?>
<?php endforeach ?>
<?= part('call') ?>
