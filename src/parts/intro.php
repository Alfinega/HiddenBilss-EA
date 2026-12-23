<?php /* Page opening with a photo: $trail, $heading, $answer, $picture, optional $more */ ?>
<section class="split">
  <div class="txt">
    <?= part('trail', ['trail' => $trail]) ?>
    <h1><?= e($heading) ?></h1>
    <p class="answer"><?= e($answer) ?></p>
    <?= $more ?? '' ?>
  </div>
  <figure><?= img($picture, '(max-width:900px) 100vw, 50vw', true) ?></figure>
</section>
