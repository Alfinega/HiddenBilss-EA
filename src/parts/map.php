<?php
// Map of Uganda. $only: slugs to highlight, or leave out to show every place.
$only ??= null;
$labels = [ // slug => [across, down, side the text sits on]
    'bwindi-impenetrable' => [-14, 4, 'end'], 'mgahinga-gorilla' => [-6, 34, 'start'], 'murchison-falls' => [18, 6, 'start'], 'semuliki' => [-15, 4, 'end'], 'toro-semliki' => [18, 2, 'start'],
    'pian-upe' => [-18, 6, 'end'], 'rwenzori-mountains' => [-13, 10, 'end'], 'kidepo-valley' => [-14, 6, 'end'], 'mount-elgon-sipi-falls' => [-14, 8, 'end'], 'kampala' => [0, 30, 'middle'],
];
$shown = array_filter($places, fn($p) => $only === null || in_array($p['slug'], $only, true));
?>
<svg class="map" viewBox="-105 0 700 612" role="group" aria-label="Map of Uganda showing <?= e(implode(', ', array_column($shown, 'short'))) ?>">
  <path d="<?= $outline ?>"/>
  <line x1="16" x2="450" y1="435" y2="435"/>
  <text class="eq" x="452" y="455">Equator</text>
<?php foreach ($places as $p):
    $x = round(($p['pos']['lon'] - 29.4) * 100, 1); $y = round((4.35 - $p['pos']['lat']) * 100, 1);
    $on = $only === null || in_array($p['slug'], $only, true);
    if (!$on && $p['slug'] !== 'kampala'): ?>
  <circle class="off" cx="<?= $x ?>" cy="<?= $y ?>" r="5"/>
<?php continue; endif;
    [$dx, $dy, $side] = $labels[$p['slug']] ?? [17, 6, 'start'];
    $solid = isset($p['img']) || ($only !== null && $on); ?>
  <a href="/places/<?= $p['slug'] ?>/"><circle cx="<?= $x ?>" cy="<?= $y ?>" r="<?= isset($p['img']) || $only !== null ? 9 : 7 ?>"<?= $solid ? '' : ' class="plain"' ?>/><text x="<?= round($x + $dx, 1) ?>" y="<?= round($y + $dy, 1) ?>" text-anchor="<?= $side ?>"<?= $on ? '' : ' class="city"' ?>><?= e($p['short']) ?></text></a>
<?php endforeach ?>
</svg>
