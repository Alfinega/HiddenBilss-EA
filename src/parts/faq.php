<?php $heading ??= 'Questions people ask'; $id ??= 'questions'; ?>
<section class="wrap faq" aria-labelledby="<?= $id ?>">
  <h2 id="<?= $id ?>"><?= e($heading) ?></h2>
  <div>
<?php foreach ($faqs as $f): ?>
    <details>
      <summary><h3><?= e($f['q']) ?></h3></summary>
      <p><?= e($f['a']) ?></p>
    </details>
<?php endforeach ?>
  </div>
</section>
