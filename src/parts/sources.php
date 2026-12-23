<?php $links = array_map(fn($s) => '<a href="' . e($s['url']) . '" rel="noopener">' . e($s['name']) . '</a>', $sources); ?>
<p class="sources">Prices and rules checked <?= $checked ?>. <?= count($links) === 1 ? 'Source' : 'Sources' ?>: <?= implode('; ', $links) ?>. They can change, so we confirm them when we quote.</p>
