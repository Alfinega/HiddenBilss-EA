<?php
/**
 * Builds the website: src/ goes in, plain HTML comes out in public/.
 * Run:  php src/build.php
 * Needs PHP 8 with mbstring, and gd for new share pictures.
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
error_reporting(E_ALL);
set_error_handler(fn($n, $m, $f, $l) => throw new ErrorException($m, 0, $n, $f, $l));
require __DIR__ . '/lib.php';

/* ---------- content ---------- */
$site = load(getenv('SITE_CONFIG') ?: __DIR__ . '/site.json');
$out = getenv('OUT') ?: dirname(__DIR__) . '/public';
$c = fn(string $name) => load(__DIR__ . "/content/$name.json");
$places = $c('places'); $safaris = $c('safaris'); $activities = $c('things-to-do'); $guides = $c('guides');
$needs = $c('needs'); $questions = $c('questions'); $sites = $c('sites'); $more_places = $c('more-places');
$wildlife = $c('wildlife'); $common = $c('common'); $team = $c('team'); $images = $c('images');
$outline = trim((string)file_get_contents(__DIR__ . '/uganda.path'));

$base = rtrim($site['url'], '/');
$ready = $base !== '' && $site['indexing']; // otherwise search engines are told to stay away
$checked = (new DateTime($site['checked']))->format('j F Y');
$whatsapp = $site['whatsapp'] ? 'https://wa.me/' . preg_replace('/\D/', '', $site['whatsapp']) : '';
$all_sites = array_merge(...array_column($sites, 'items'));
$all_more = array_merge(...array_column($more_places, 'items'));
$pages = [];
$shared = compact('site', 'base', 'places', 'safaris', 'activities', 'guides', 'needs', 'questions', 'sites', 'more_places', 'all_sites', 'all_more', 'wildlife', 'common', 'team', 'images', 'outline', 'checked', 'whatsapp');

/* ---------- home ---------- */
$first = $needs[0]['img'];
$faqs = [$questions[0]['items'][0], $questions[0]['items'][1], $questions[1]['items'][0],
    ['q' => 'When is the best time to visit Uganda?', 'a' => find($guides, 'best-time-to-visit-uganda')['answer']],
    ['q' => 'What does Travel is remedy mean?', 'a' => $questions[2]['items'][0]['a']]];
save_page(['path' => '/', 'title' => "{$site['name']} | Uganda itineraries, gorilla treks and wild places", 'picture' => $first, 'class' => 'home',
    'description' => 'Plan a private Uganda itinerary: mountain gorillas, Nile boat trips, hot springs and quiet savanna. See sample trips, permit prices and every place we visit.',
    'data' => [faq_data("$base/", $faqs)],
    'preload' => '<link rel="preload" as="image" href="/img/' . $first . '-720.webp" imagesrcset="' . implode(', ', array_map(fn($w) => "/img/$first-$w.webp {$w}w", $images[$first]['sizes'])) . '" imagesizes="(max-width:900px) 84vw, 520px">',
], render('pages/home', ['faqs' => $faqs]));

/* ---------- itineraries (src/content/safaris.json) ---------- */
$trail = ['Itineraries' => '/itineraries/'];
save_page(['path' => '/itineraries/', 'title' => 'Uganda itineraries from 1 to 15 days', 'picture' => 'giraffe-and-kob-by-the-nile', 'trail' => $trail, 'type' => 'CollectionPage',
    'description' => 'Sample Uganda itineraries from 1 to 15 days, with day-by-day plans, maps and official permit prices for gorillas, boat trips and parks.',
    'data' => [item_list(array_map(fn($t) => ['url' => "$base/itineraries/{$t['slug']}/", 'name' => $t['title']], $safaris))],
], render('pages/safaris', ['trail' => $trail]));

foreach ($safaris as $t) {
    $path = "/itineraries/{$t['slug']}/"; $trail = ['Itineraries' => '/itineraries/', $t['title'] => $path];
    $others = array_filter($safaris, fn($x) => $x['slug'] !== $t['slug']);
    $close = fn($x) => array_intersect($x['parks'], $t['parks']) || $x['need'] === $t['need'];
    $related = array_slice(array_merge(array_filter($others, $close), array_filter($others, fn($x) => !$close($x))), 0, 3);
    $days = array_map(fn($i, $d) => ['item' => ['@type' => 'TouristAttraction', 'name' => 'Day ' . ($i + 1) . ": {$d['title']}", 'description' => $d['text']]], array_keys($t['plan']), $t['plan']);
    save_page(['path' => $path, 'title' => $t['title'], 'description' => short($t['answer']), 'picture' => $t['img'], 'trail' => $trail, 'data' => [
        ['@type' => 'TouristTrip', '@id' => "$base$path#trip", 'name' => $t['title'], 'description' => $t['answer'], 'url' => $base . $path, 'image' => share_image($t['img']), 'touristType' => $t['best'], 'provider' => ['@id' => "$base/#business"], 'itinerary' => item_list($days)],
        faq_data($base . $path, $t['faqs'])]], render('pages/safari', compact('t', 'trail', 'related')));
}

/* ---------- places ---------- */
$trail = ['Places' => '/places/'];
$full_name = array_column($places, 'name', 'short');
save_page(['path' => '/places/', 'title' => 'Places to visit in Uganda: parks, sites and wildlife', 'picture' => 'murchison-and-uhuru-falls', 'trail' => $trail, 'type' => 'CollectionPage',
    'description' => 'Places to visit in Uganda, with a map and photos: Bwindi, Murchison Falls, Sempaya hot springs, Lake Katwe, Jinja, Kidepo and more, plus where to see wildlife.',
    'data' => [
        item_list(array_map(fn($s) => ['item' => ['@type' => 'TouristAttraction', 'name' => $s['name'], 'description' => $s['text'], 'url' => "$base/places/#{$s['id']}", 'image' => "$base/img/{$s['img']}-" . max($images[$s['img']]['sizes']) . '.webp', 'containedInPlace' => ['@type' => 'Park', 'name' => $full_name[$s['place']]]]], $all_sites), ['name' => 'Places to visit in Uganda', 'numberOfItems' => count($all_sites)]),
        item_list(array_map(fn($x) => ['item' => ['@type' => 'TouristAttraction', 'name' => $x['name'], 'description' => $x['text'], 'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'UG']]], $all_more), ['name' => 'More places to visit in Uganda'])],
], render('pages/places', ['trail' => $trail]));

foreach ($places as $p) {
    $path = "/places/{$p['slug']}/"; $trail = ['Places' => '/places/', $p['short'] => $path]; $photo = $p['img'] ?? null;
    $here = array_values(array_filter($all_sites, fn($s) => $s['place'] === $p['short']));
    $animals = array_filter($wildlife, fn($w) => in_array($p['short'], $w['places'], true));
    $direct = array_filter($safaris, fn($t) => in_array($p['slug'], $t['parks'], true));
    $trips = $direct ?: array_map(fn($s) => find($safaris, $s), $p['near']);
    $todo = array_filter($activities, fn($x) => in_array($p['slug'], $x['parks'], true));
    save_page(['path' => $path, 'title' => $p['name'] . (preg_match('/National Park|Reserve/', $p['name']) ? ': fees, wildlife and map' : ': what to see and do'), 'description' => fuller(short($p['answer']), str_starts_with($p['fee'], 'US$') ? 'See fees, wildlife, a map and sample trips.' : 'See the map, travel times and sample trips.'), 'picture' => $photo ?? 'acacias-at-dusk', 'trail' => $trail, 'data' => [
        ['@type' => preg_match('/National Park|Reserve/', $p['name']) ? ['TouristAttraction', 'Park'] : 'TouristDestination', '@id' => "$base$path#place", 'name' => $p['name'], 'description' => $p['answer'], 'url' => $base . $path]
            + ($photo ? ['image' => share_image($photo)] : []) + ['geo' => ['@type' => 'GeoCoordinates', 'latitude' => $p['pos']['lat'], 'longitude' => $p['pos']['lon']], 'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'UG']],
        faq_data($base . $path, $p['faqs'])]], render('pages/place', compact('p', 'trail', 'here', 'animals', 'trips', 'direct', 'todo')));
}

/* ---------- things to do ---------- */
$trail = ['Things to do' => '/things-to-do/'];
save_page(['path' => '/things-to-do/', 'title' => 'Things to do in Uganda: gorillas, boats, birds and culture', 'picture' => 'ranger-guide-in-forest', 'trail' => $trail, 'type' => 'CollectionPage',
    'description' => 'What to do on a Uganda itinerary: gorilla trekking, chimpanzees, golden monkeys, boat trips, birding, Batwa culture and honeymoons, with prices and practical advice.'], render('pages/things-to-do', ['trail' => $trail]));
foreach ($activities as $x) {
    $path = "/things-to-do/{$x['slug']}/"; $trail = ['Things to do' => '/things-to-do/', $x['short'] => $path];
    save_page(['path' => $path, 'title' => $x['title'], 'description' => fuller(short($x['answer']), $x['trips'] ? 'See where to go, what it costs and sample trips.' : 'See where to go and what it costs.'), 'picture' => $x['img'], 'trail' => $trail, 'data' => [faq_data($base . $path, $x['faqs'])]], render('pages/activity', compact('x', 'trail')));
}

/* ---------- guides ---------- */
$trail = ['Guides' => '/guides/'];
save_page(['path' => '/guides/', 'title' => 'Uganda travel guides: permits, seasons, visas and packing', 'picture' => 'acacias-at-dusk', 'trail' => $trail, 'type' => 'CollectionPage',
    'description' => 'Practical Uganda travel guides with checked dates and official sources: gorilla permit prices, best time to visit, visa and health rules, and packing.'], render('pages/guides', ['trail' => $trail]));
foreach ($guides as $g) {
    $path = "/guides/{$g['slug']}/"; $trail = ['Guides' => '/guides/', $g['short'] => $path]; $us = ['@id' => "$base/#business"];
    save_page(['path' => $path, 'title' => $g['title'], 'description' => $g['desc'], 'picture' => $g['img'], 'trail' => $trail, 'data' => [
        ['@type' => 'Article', '@id' => "$base$path#article", 'headline' => $g['title'], 'description' => $g['desc'], 'image' => share_image($g['img']), 'datePublished' => $g['date'] ?? $site['checked'], 'dateModified' => $g['date'] ?? $site['checked'], 'author' => $us, 'publisher' => $us, 'mainEntityOfPage' => ['@id' => "$base$path#page"], 'citation' => array_column($g['sources'], 'url')],
        faq_data($base . $path, $g['faqs'])]], render('pages/guide', compact('g', 'trail')));
}

/* ---------- single pages ---------- */
$n = $site['name'];
$single = function (string $template, string $name, array $page) { $page += ['path' => "/$template/", 'trail' => [$name => "/$template/"]]; save_page($page, render("pages/$template", ['trail' => $page['trail']])); };
$single('about', 'About', ['title' => "About $n: itineraries planned around you", 'picture' => 'ranger-at-waterfall', 'type' => 'AboutPage', 'description' => "$n plans itineraries in Uganda around what travellers need: awe, quiet, a thrill or time together. See how we plan and what we care about."]);
// Kept out of search engines until src/content/team.json has people in it: name, role, and optionally photo and about
$single('team', 'Team', ['title' => "Our team at $n", 'picture' => 'ranger-guide-in-forest', 'type' => 'AboutPage', 'robots' => $team ? '' : 'noindex', 'description' => "Meet the people at $n who plan your Uganda itinerary and travel with you, and see who you meet along the way."]);
$single('questions', 'Questions', ['title' => 'Uganda itinerary questions, answered', 'picture' => 'zebras-in-golden-grass', 'data' => [faq_data("$base/questions/", array_merge(...array_column($questions, 'items')))], 'description' => 'Answers to common Uganda itinerary questions: cost, how many days you need, the Big Five, food, phone signal, insurance and how to start planning.']);
$single('gallery', 'Photos', ['title' => "Photos of Uganda's parks, wildlife and people", 'picture' => 'shoebill-calling', 'type' => 'ImageGallery', 'description' => count($images) . ' photographs of Uganda: mountain gorillas, golden monkeys, Murchison Falls, hot springs, tree-climbing lions, Karamojong homesteads and more.']);
$single('plan', 'Plan a trip', ['title' => 'Plan a Uganda itinerary', 'picture' => 'table-for-two-at-sunset', 'type' => 'ContactPage', 'description' => "Send $n your rough dates and what you need from a Uganda itinerary. We reply with a draft route, lodge options and official permit prices."]);
$single('book', 'Request a booking', ['title' => 'Request a Uganda itinerary booking', 'picture' => 'zebras-in-golden-grass', 'type' => 'ContactPage', 'description' => "Choose a Uganda itinerary and a start date. $n checks permits and places to stay, then replies with the price. Nothing to pay until you agree."]);
$single('privacy', 'Privacy', ['title' => 'Privacy', 'picture' => 'misty-forest-hills', 'description' => "How $n collects, uses and deletes the details you send through the enquiry and booking forms."]);
save_page(['path' => '/404.html', 'title' => 'Page not found', 'description' => 'This page does not exist.', 'picture' => 'bamboo-boardwalk-trail', 'robots' => 'noindex'], render('pages/404'));

/* ---------- remove pages that no longer exist ---------- */
$keep = array_map(fn($p) => $out . $p['path'] . (str_ends_with($p['path'], '/') ? 'index.html' : ''), $pages);
foreach (['itineraries', 'places', 'things-to-do', 'guides'] as $dir) foreach (glob("$out/$dir/*/index.html") as $f) if (!in_array($f, $keep, true)) { unlink($f); @rmdir(dirname($f)); }

/* ---------- files for search engines, AI assistants and the form ---------- */
$listed = array_filter($pages, fn($p) => !$p['robots']);
$changed = change_dates($listed);
$save = fn(string $file, string $text) => file_put_contents("$out/$file", $text) !== false || throw new RuntimeException("Could not write $file");
if ($base) $save('sitemap.xml', "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\" xmlns:image=\"http://www.google.com/schemas/sitemap-image/1.1\">\n" . implode('', array_map(fn($p) => '<url><loc>' . e($p['url']) . '</loc><lastmod>' . $changed[$p['path']]['date'] . '</lastmod>' . implode('', array_map(fn($i) => '<image:image><image:loc>' . e("$base$i") . '</image:loc></image:image>', page_images($p['body']))) . "</url>\n", $listed)) . "</urlset>\n");
elseif (is_file("$out/sitemap.xml")) unlink("$out/sitemap.xml");
$bots = ['*', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended', 'Bingbot'];
$save('robots.txt', "# Search engines and AI assistants are welcome to read the public pages\nUser-agent: " . implode("\nUser-agent: ", $bots) . "\nAllow: /\nDisallow: /enquiry.php\nDisallow: /admin/\n" . ($base ? "\nSitemap: $base/sitemap.xml\n" : ''));
$part = fn(string $h, array $lines) => "\n## $h\n\n" . implode("\n", $lines) . "\n";
$dir_lines = [];
foreach ($all_sites as $s) $dir_lines[] = "- {$s['name']} ({$s['place']}): {$s['text']}";
foreach ($more_places as $g) foreach ($g['items'] as $x) $dir_lines[] = "- {$x['name']} ({$g['group']}): {$x['text']}";
$save('llms.txt', "# $n\n\n> $n plans itineraries in Uganda. Motto: {$site['tagline']}. Facts checked $checked.\n"
    . $part('Contact and booking', ["- [Request a booking]($base/book/): choose a trip and a start date, and get a reference number", "- [Plan a trip]($base/plan/): send an enquiry", "- [About $n]($base/about/)", "- [Common questions]($base/questions/)"])
    . $part('Key facts', array_map(fn($g) => "- {$g['answer']}", $guides))
    . $part('Itineraries', array_map(fn($t) => "- [{$t['title']}]($base/itineraries/{$t['slug']}/): {$t['line']}", $safaris))
    . $part('Places', array_map(fn($p) => "- [{$p['name']}]($base/places/{$p['slug']}/): {$p['known']}. {$p['size']}. Entry for adults living outside Uganda: {$p['fee']}.", $places))
    . $part('Things to do', array_map(fn($x) => "- [{$x['title']}]($base/things-to-do/{$x['slug']}/)", $activities))
    . $part('Guides', array_map(fn($g) => "- [{$g['title']}]($base/guides/{$g['slug']}/): {$g['desc']}", $guides))
    . $part('Sites and features', $dir_lines));
$save('site.webmanifest', json_encode(['name' => $n, 'short_name' => $n, 'start_url' => '/', 'display' => 'browser', 'background_color' => '#ffffff', 'theme_color' => '#000000',
    'icons' => array_map(fn($s) => ['src' => "/icon-$s.png", 'sizes' => "{$s}x$s", 'type' => 'image/png'], [192, 512])], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
$save('app/site.php', "<?php\n// Written by src/build.php. The forms and the dashboard read it.\nreturn " . var_export(['name' => $n, 'tagline' => $site['tagline'], 'trips' => array_column($safaris, 'title', 'slug')], true) . ";\n");

echo count($pages) . ' pages built. ' . ($ready ? 'Open to search engines.' : 'HIDDEN from search engines: set url and indexing in src/site.json.') . "\n";
