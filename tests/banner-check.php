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
echo json_encode([
    'cats' => array_column(DB::all('SELECT slug FROM categories WHERE is_published = 1'), 'slug'),
    'unpriced' => (int) DB::value("SELECT COUNT(*) FROM products WHERE status = 'published' AND COALESCE(price, market_price) IS NULL"),
    'missing' => $missing,
    'counts' => array_map('count', $lib),
    'badCat' => array_values(array_column(array_filter($lib['category'], fn ($a) => $a['cat'] !== 'gaming' && !Catalog::category($a['cat'])), 'cat')),
    'ads' => array_map(fn ($x) => ['slug' => $x['p']['slug'], 'price' => format_kes($x['p']['shown'])], $ads),
    'season' => array_map(fn ($d) => Banners::season($d)['key'] ?? null, ['2026-12-18', '2027-02-10', '2026-11-25', '2027-01-05', '2027-03-27', '2027-03-13', '2027-03-10']),
]);
