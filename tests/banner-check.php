<?php
/** Run by tests/run.php against the test database: prints JSON facts about prices and the banner library. */
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\DB;
use App\Repositories\Banners;
use App\Repositories\Catalog;

$lib = Banners::all();
$missing = [];
foreach ($lib as $group) {
    foreach ($group as $b) {
        $files = array_column($b['art'] ?? [], 0);
        foreach (['bg', 'cut'] as $k) { if (!empty($b[$k])) $files[] = $b[$k]; }
        foreach ($files as $f) { if (!is_file(BASE_PATH . '/public/assets/banners/' . $f)) $missing[] = $f; }
    }
}
$ads = Banners::productAds();
$cmpBad = [];
foreach (\App\Repositories\Campaigns::keys() as $k) {
    $c = \App\Repositories\Campaigns::get($k);
    if (!$c) { $cmpBad[] = "$k (did not resolve)"; continue; }
    $files = is_string($c['art'] ?? null) ? [$c['art']] : array_column($c['art'] ?? [], 'src');
    foreach (['left', 'right'] as $side) { if (!empty($c[$side]['art'])) $files[] = $c[$side]['art']; }
    foreach ($files as $f) { if (!is_file(BASE_PATH . '/public/assets/banners/' . $f)) $cmpBad[] = "$k: $f"; }
    foreach ((array) ($c['products'] ?? []) as $slug) { if (!\App\Repositories\Campaigns::product($slug)) $cmpBad[] = "$k: $slug"; }
}
$car = DB::all("SELECT p.slug, COALESCE(p.price, p.market_price) AS pr, p.rep_image FROM products p JOIN categories c ON c.id = p.category_id JOIN categories d ON d.id = c.parent_id WHERE d.slug = 'car-electronics' AND p.status = 'published'");
$deal = fn (array $r) => deal_info($r);
echo json_encode([
    'cats' => array_column(DB::all('SELECT slug FROM categories WHERE is_published = 1'), 'slug'),
    'unpriced' => (int) DB::value("SELECT COUNT(*) FROM products WHERE status = 'published' AND COALESCE(price, market_price) IS NULL"),
    'missing' => $missing,
    'counts' => array_map('count', $lib),
    'badCat' => array_values(array_column(array_filter($lib['category'], fn ($a) => $a['cat'] !== 'gaming' && !Catalog::category($a['cat'])), 'cat')),
    'ads' => array_map(fn ($x) => ['slug' => $x['p']['slug'], 'price' => format_kes($x['p']['shown'])], $ads),
    'campaigns' => count(\App\Repositories\Campaigns::keys()),
    'campaignBad' => $cmpBad,
    'car' => ['n' => count($car), 'unpriced' => count(array_filter($car, fn ($r) => !$r['pr'])), 'nophoto' => count(array_filter($car, fn ($r) => !$r['rep_image'] || !is_file(BASE_PATH . '/public/' . $r['rep_image'])))],
    'deal' => [
        $deal(['price' => 900, 'previous_price' => 1000, 'promo' => 'Sale||']),
        $deal(['price' => 1000, 'previous_price' => 900, 'promo' => 'x||']),
        $deal(['price' => null, 'previous_price' => 1000, 'market_price' => 800, 'promo' => 'x||']),
    ],
    'season' => array_map(fn ($d) => Banners::season($d)['key'] ?? null, ['2026-12-18', '2027-02-10', '2026-11-25', '2027-01-05', '2027-03-27', '2027-03-13', '2027-03-10']),
]);
