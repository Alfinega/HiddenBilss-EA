<?php
/**
 * Adds photos to the website.
 * 1. List each one in tools/photos.json:  "name-for-the-web": {"file": "original.jpg", "alt": "What it shows", "place": "Bwindi"}
 * 2. Run:  php tools/images.php <folder-with-the-originals>     (add --all to redo photos already exported)
 * 3. Run:  php src/build.php
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__); $folder = rtrim($argv[1] ?? '', '/');
if (!is_dir($folder)) exit("Usage: php tools/images.php <folder-with-the-originals> [--all]\n");
$list = json_decode((string)file_get_contents(__DIR__ . '/photos.json'), true, 16, JSON_THROW_ON_ERROR);
$index = "$root/src/content/images.json"; $done = json_decode((string)@file_get_contents($index), true) ?: [];
$result = []; $made = 0;
foreach ($list as $name => $p) {
    if (!preg_match('/^[a-z0-9-]+$/', (string)$name)) exit("Use only small letters, numbers and dashes in names: $name\n");
    if (isset($done[$name]) && $done[$name]['source'] === $p['file'] && !in_array('--all', $argv, true)) {
        $result[$name] = ['alt' => $p['alt'], 'place' => $p['place']] + $done[$name];
    } else {
        $from = "$folder/{$p['file']}"; $im = is_file($from) ? imagecreatefromstring((string)file_get_contents($from)) : false;
        if (!$im) exit("Could not open $from\n");
        $turn = function_exists('exif_read_data') ? ([3 => 180, 6 => -90, 8 => 90][@exif_read_data($from)['Orientation'] ?? 1] ?? 0) : 0;
        if ($turn) $im = imagerotate($im, $turn, 0);
        $w = imagesx($im); $h = imagesy($im); $full = min($w, 1600);
        $sizes = [...array_filter([400, 720], fn($s) => $s < $full), $full];
        foreach ($sizes as $s) {
            $small = $s === $w ? $im : imagescale($im, $s, (int)round($h * $s / $w), IMG_BICUBIC_FIXED);
            imagepalettetotruecolor($small);
            if (!imagewebp($small, "$root/public/img/$name-$s.webp", 80)) exit("Could not save $name\n");
        }
        $result[$name] = ['w' => $full, 'h' => (int)round($h * $full / $w), 'sizes' => $sizes, 'alt' => $p['alt'], 'place' => $p['place'], 'source' => $p['file']];
        @unlink("$root/public/og/$name.jpg"); // rebuilt by src/build.php
        $made++;
    }
    $result[$name] = array_replace(array_flip(['w', 'h', 'sizes', 'alt', 'place', 'source']), $result[$name]);
}
file_put_contents($index, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");
echo count($result) . " photos listed, $made exported.\n";
