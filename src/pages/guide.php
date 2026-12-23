<?= part('intro', ['trail' => $trail, 'heading' => $g['title'], 'answer' => $g['answer'], 'picture' => $g['img']]) ?>
<section class="wrap two">
  <div class="main">
<?php if (isset($g['table'])): ?>
    <div class="scroll" tabindex="0" role="region" aria-label="Table">
      <table>
        <caption><?= e($g['table']['caption']) ?></caption>
        <thead><tr>
<?php foreach ($g['table']['head'] as $h): ?>
          <th scope="col"><?= e($h) ?></th>
<?php endforeach ?>
        </tr></thead>
        <tbody>
<?php foreach ($g['table']['rows'] as $r): ?>
          <tr><th scope="row"><?= e($r[0]) ?></th><?php foreach (array_slice($r, 1) as $c): ?><td><?= e($c) ?></td><?php endforeach ?></tr>
<?php endforeach ?>
        </tbody>
      </table>
    </div>
<?php endif; if (!empty($g['calendar'])):
    // weather: 0 rainy, 1 mixed, 2 mostly dry
    $months = ['January' => 2, 'February' => 2, 'March' => 1, 'April' => 0, 'May' => 0, 'June' => 2, 'July' => 2, 'August' => 2, 'September' => 1, 'October' => 0, 'November' => 0, 'December' => 2]; ?>
    <div class="scroll" tabindex="0" role="region" aria-label="Table">
      <table class="cal">
        <caption>Western Uganda month by month</caption>
        <thead><tr><th scope="col">Month</th><th scope="col">Weather</th><th scope="col">Gorilla permit</th></tr></thead>
        <tbody>
<?php foreach ($months as $m => $w): ?>
          <tr class="d<?= $w ?>"><th scope="row"><?= $m ?></th><td><?= ['Rainy', 'Mixed', 'Mostly dry'][$w] ?></td><td><?= in_array($m, ['April', 'May', 'November'], true) ? 'US$600' : 'US$800' ?></td></tr>
<?php endforeach ?>
        </tbody>
      </table>
    </div>
<?php endif; if (isset($g['lists'])): ?>
    <div class="lists">
<?php foreach ($g['lists'] as $l): ?>
      <div>
        <h2><?= e($l['heading']) ?></h2>
        <ul>
<?php foreach ($l['items'] as $x): ?>
          <li><?= e($x) ?></li>
<?php endforeach ?>
        </ul>
      </div>
<?php endforeach ?>
    </div>
<?php endif ?>
    <?= part('text', ['body' => $g['body']]) ?>
    <?= part('sources', ['sources' => $g['sources']]) ?>
  </div>
  <aside>
    <h2>More guides</h2>
    <ul>
<?php foreach ($guides as $o): if ($o['slug'] !== $g['slug']): ?>
      <li><a href="/guides/<?= $o['slug'] ?>/"><?= e($o['short']) ?></a></li>
<?php endif; endforeach ?>
    </ul>
    <h2>Ready to go?</h2>
    <p>Tell us your dates and we will build the plan around them.</p>
    <p><a class="btn" href="/plan/">Plan a trip</a></p>
  </aside>
</section>
<?= part('faq', ['faqs' => $g['faqs']]) ?>
<?= part('call') ?>
