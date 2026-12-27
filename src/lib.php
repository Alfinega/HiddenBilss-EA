<?php
// Small helpers shared by every template. Nothing here runs on the live website.
declare(strict_types=1);

function load(string $file): array {
    return json_decode((string)file_get_contents($file), true, 64, JSON_THROW_ON_ERROR);
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/** Find one item by its slug. */
function find(array $list, string $slug): array {
    foreach ($list as $x) if ($x['slug'] === $slug) return $x;
    throw new RuntimeException("Nothing called \"$slug\" in the content files.");
}
/** Short names of places, from their slugs: "Bwindi, Mgahinga" */
function place_names(array $slugs): string {
    global $places;
    return implode(', ', array_map(fn($s) => find($places, $s)['short'], $slugs));
}
/** Run a template and hand back its HTML. */
function render(string $template, array $vars = []): string {
    extract($GLOBALS['shared'], EXTR_SKIP); extract($vars, EXTR_OVERWRITE);
    ob_start();
    require __DIR__ . "/$template.php";
    return (string)ob_get_clean();
}
function part(string $name, array $vars = []): string { return render("parts/$name", $vars); }

/** A responsive picture. $sizes tells the browser how wide it is shown. */
function img(string $name, string $sizes = '100vw', bool $first = false): string {
    global $images;
    $i = $images[$name] ?? throw new RuntimeException("No picture called \"$name\".");
    $set = implode(', ', array_map(fn($w) => "/img/$name-$w.webp {$w}w", $i['sizes']));
    return '<img src="/img/' . $name . '-' . max($i['sizes']) . '.webp" srcset="' . $set . '" sizes="' . $sizes . '" width="' . $i['w'] . '" height="' . $i['h'] . '" alt="' . e($i['alt']) . '" '
        . ($first ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"') . '>';
}
/** The 1200x630 picture shown when a page is shared. Made once, then reused. */
function share_image(string $name): string {
    global $images, $out, $base;
    $file = "$out/og/$name.jpg";
    if (!is_file($file)) {
        if (!is_dir("$out/og")) mkdir("$out/og", 0755, true);
        $i = $images[$name];
        $src = imagecreatefromwebp(dirname(__DIR__) . "/public/img/$name-" . max($i['sizes']) . '.webp');
        [$w, $h] = [imagesx($src), imagesy($src)];
        $cw = min($w, (int)round($h * 1200 / 630)); $ch = min($h, (int)round($w * 630 / 1200));
        $dst = imagecreatetruecolor(1200, 630);
        imagecopyresampled($dst, $src, 0, 0, (int)(($w - $cw) * .5), (int)(($h - $ch) * .35), 1200, 630, $cw, $ch);
        imagejpeg($dst, $file, 80);
    }
    return "$base/og/$name.jpg";
}
/** First sentences of a text, short enough for a search result. */
function short(string $s, int $max = 158): string {
    $o = '';
    foreach (preg_split('/(?<=[.!?]) /', $s) as $x) {
        if (mb_strlen($o) + mb_strlen($x) + 1 > $max) break;
        $o = trim("$o $x");
    }
    if (mb_strlen($o) >= 70) return $o;
    if (mb_strlen($s) <= $max) return $s;
    $cut = mb_substr($s, 0, $max - 1);
    return rtrim(mb_substr($cut, 0, (int)mb_strrpos($cut, ' ')), ',;') . '…';
}
/** Add a closing sentence to a short description when there is room for it. */
function fuller(string $s, string $more, int $max = 158): string {
    return mb_strlen($s) < 115 && mb_strlen("$s $more") <= $max && !str_ends_with($s, '…') ? "$s $more" : $s;
}
/** Largest version of every photo in a page, for the image part of the sitemap. */
function page_images(string $html): array {
    preg_match_all('~<img src="(/img/[^"]+\\.webp)"~', $html, $m);
    return array_values(array_unique($m[1]));
}
/** When each page's words last changed, remembered in src/changed.json, so search engines get true dates. */
function change_dates(array $list): array {
    $file = __DIR__ . '/changed.json'; $old = is_file($file) ? load($file) : []; $new = []; $today = date('Y-m-d');
    foreach ($list as $p) {
        $mark = substr(hash('sha256', $p['title'] . $p['description'] . preg_replace('/\s+/', ' ', strip_tags($p['body']))), 0, 16);
        $new[$p['path']] = ($old[$p['path']]['mark'] ?? '') === $mark ? $old[$p['path']] : ['mark' => $mark, 'date' => $today];
    }
    if (!getenv('OUT') && $new !== $old) file_put_contents($file, json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    return $new;
}
/** Numbered list for search engines. */
function item_list(array $items, array $extra = []): array {
    return ['@type' => 'ItemList'] + $extra + ['itemListElement' => array_map(fn($i, $x) => ['@type' => 'ListItem', 'position' => $i + 1] + $x, array_keys($items), $items)];
}
/** Questions and answers for search engines. They must match what the page shows. */
function faq_data(string $url, array $faqs): array {
    return ['@type' => 'FAQPage', '@id' => "$url#faq", 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faqs)];
}
/**
 * Put a page inside the layout and save it.
 * $p: path, title, description, picture, and optionally trail, data, type, robots, class, preload
 */
function save_page(array $p, string $body): void {
    global $out, $pages, $site, $base, $ready;
    $p += ['trail' => [], 'data' => [], 'type' => 'WebPage', 'robots' => '', 'class' => '', 'preload' => ''];
    $url = $base . $p['path'];
    $org = ['@type' => 'TravelAgency', '@id' => "$base/#business", 'name' => $site['name'], 'alternateName' => 'Hidden Bliss Adventure', 'slogan' => $site['tagline'], 'url' => "$base/", 'logo' => "$base/img/logo-512.png", 'image' => "$base/img/logo-512.png",
        'description' => 'Safaris in Uganda: gorilla trekking, boat safaris, wildlife and culture.', 'areaServed' => ['@type' => 'Country', 'name' => 'Uganda'],
        'knowsAbout' => ['Gorilla trekking in Uganda', 'Uganda national parks', 'Boat safaris', 'Birding in Uganda', 'Batwa Trail'],
        'potentialAction' => ['@type' => 'ReserveAction', 'name' => 'Request a booking', 'target' => "$base/book/"]];
    if ($site['email']) $org['email'] = $site['email'];
    if ($site['phone']) $org['telephone'] = $site['phone'];
    if ($site['address']['city']) $org['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $site['address']['street'], 'addressLocality' => $site['address']['city'], 'addressCountry' => $site['address']['country']];
    if ($site['social']) $org['sameAs'] = $site['social'];
    $graph = [$org,
        ['@type' => 'WebSite', '@id' => "$base/#website", 'url' => "$base/", 'name' => $site['name'], 'publisher' => ['@id' => "$base/#business"], 'inLanguage' => 'en'],
        ['@type' => $p['type'], '@id' => "$url#page", 'url' => $url, 'name' => $p['title'], 'description' => $p['description'], 'isPartOf' => ['@id' => "$base/#website"], 'inLanguage' => 'en', 'dateModified' => $site['checked'],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => share_image($p['picture']), 'creditText' => 'Uganda Wildlife Authority photo bank']]];
    if ($p['trail']) {
        $trail = [['name' => 'Home', 'item' => "$base/"]];
        foreach ($p['trail'] as $name => $path) $trail[] = ['name' => $name, 'item' => $base . $path];
        $graph[] = ['@type' => 'BreadcrumbList'] + item_list($trail);
    }
    $p['jsonld'] = str_replace('</', '<\/', json_encode(['@context' => 'https://schema.org', '@graph' => array_merge($graph, $p['data'])], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    $p['url'] = $url; $p['body'] = $body;
    $p['full_title'] = str_contains($p['title'], $site['name']) || mb_strlen($p['title']) > 52 ? $p['title'] : "{$p['title']} | {$site['name']}";
    $p['index'] = $p['robots'] ?: ($ready ? 'index, follow, max-image-preview:large, max-snippet:-1' : 'noindex, nofollow');
    $file = $out . $p['path'] . (str_ends_with($p['path'], '/') ? 'index.html' : '');
    if (!is_dir(dirname($file))) mkdir(dirname($file), 0755, true);
    $html = preg_replace(['/[ \t]+$/m', '/\n{2,}/'], ['', "\n"], render('layout', $p));
    if (file_put_contents($file, $html) === false) throw new RuntimeException("Could not write $file");
    $pages[] = $p;
}
