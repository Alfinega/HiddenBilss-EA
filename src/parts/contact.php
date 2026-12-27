<?php if ($whatsapp || $site['phone'] || $site['email']): ?>
    <h2>Rather talk?</h2>
    <ul>
<?php if ($whatsapp): ?>
      <li><a href="<?= $whatsapp ?>">WhatsApp us</a></li>
<?php endif; if ($site['phone']): ?>
      <li><a href="tel:<?= e(str_replace(' ', '', $site['phone'])) ?>">Call <?= e($site['phone']) ?></a></li>
<?php endif; if ($site['email']): ?>
      <li><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
<?php endif; if ($site['address']['city']): ?>
      <li><?= e(implode(', ', array_filter([$site['address']['street'], $site['address']['city']]))) ?></li>
<?php endif ?>
    </ul>
<?php endif ?>
