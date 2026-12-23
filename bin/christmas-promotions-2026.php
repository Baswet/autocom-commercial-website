<?php
declare(strict_types=1);
// Usage: php bin/christmas-promotions-2026.php            — dry run: prints the plan, changes nothing
//        php bin/christmas-promotions-2026.php --apply    — creates the two approved campaigns
//
// Christmas 2026 campaigns, approved by the owner on 23 Dec 2026: modest 5–15% reductions on the prices customers
// currently see, tiered by department (smaller on low-margin phones, consoles and components; larger on accessories
// and audio). Runs 23 Dec 2026 00:00 – 31 Dec 2026 23:59:59 Nairobi time; afterwards every product returns to its
// normal price automatically. Product prices themselves are never changed. Safe to re-run: it stops if the campaigns exist.
require_once dirname(__DIR__) . '/app/bootstrap.php';
if (PHP_SAPI !== 'cli') {
    exit('CLI only');
}

use App\Controllers\Admin\ContentController as CC;
use App\Core\DB;

$apply = in_array('--apply', $argv, true);
$starts = '2026-12-23 00:00:00';
$ends = '2026-12-31 23:59:59';
$titles = ['flash' => 'Christmas Flash Sale', 'deals' => 'Christmas & New Year Deals'];
if ((int) DB::value('SELECT COUNT(*) FROM promotions WHERE title IN (?, ?)', array_values($titles)) > 0) {
    exit("The Christmas 2026 campaigns already exist. Nothing changed.\n");
}

$tier = [
    'phones-tablets' => 6, 'gaming' => 7, 'computing' => 8, 'components-storage' => 8, 'cameras-photography' => 8,
    'monitors-displays' => 9, 'ups-power' => 9, 'printers-office' => 10, 'networking' => 10, 'cctv-security' => 10,
    'audio-entertainment' => 12, 'car-electronics' => 12, 'smart-home' => 12, 'accessories-peripherals' => 14,
];
$cats = [];
foreach (DB::all('SELECT id, slug, parent_id FROM categories') as $c) {
    $cats[(int) $c['id']] = $c;
}
$top = function (?int $id) use ($cats): string {
    $guard = 0;
    while ($id && !empty($cats[$id]['parent_id']) && $guard++ < 10) {
        $id = (int) $cats[$id]['parent_id'];
    }
    return $id && isset($cats[$id]) ? (string) $cats[$id]['slug'] : '';
};

$rows = DB::all("SELECT p.id, p.name, p.slug, p.price, p.market_price, p.category_id, p.is_featured, p.rep_image,
    (SELECT COUNT(*) FROM product_images i WHERE i.product_id = p.id) AS nimg
    FROM products p WHERE p.status = 'published' AND p.is_demo = 0 ORDER BY p.id");

$plan = [];
foreach ($rows as $p) {
    $dept = $top($p['category_id'] ? (int) $p['category_id'] : null);
    $base = base_price($p);
    if (!isset($tier[$dept]) || $base === null || $base < 500 || (!$p['nimg'] && !$p['rep_image'])) {
        continue; // software licences, unpriced and photo-less items are left at their normal price
    }
    $h = crc32($p['slug']);
    if (!$p['nimg'] && $h % 10 >= 7) {
        continue; // about seven in ten catalogue items, plus every item with AutoCom's own photos
    }
    $plan[] = ['p' => $p, 'dept' => $dept, 'base' => $base, 'pct' => max(5, min(15, $tier[$dept] + ($h % 3) - 1)), 'own' => (int) $p['nimg'] > 0];
}

// Flash Sale: 24 items with AutoCom's own photos first, spread over the departments (at most 2 phones), 4 points deeper.
usort($plan, fn ($a, $b) => [$b['own'], (int) $b['p']['is_featured'], $b['base']] <=> [$a['own'], (int) $a['p']['is_featured'], $a['base']]);
$byDept = [];
foreach ($plan as $i => $x) {
    $byDept[$x['dept']][] = $i;
}
$flash = [];
$cap = ['phones-tablets' => 2];
for ($round = 0; count($flash) < 24 && $round < 10; $round++) {
    foreach ($byDept as $d => $idx) {
        if (count($flash) >= 24) {
            break;
        }
        $taken = count(array_filter($flash, fn ($i) => $plan[$i]['dept'] === $d));
        if (isset($idx[$round]) && $taken < ($cap[$d] ?? 4)) {
            $flash[] = $idx[$round];
        }
    }
}
foreach ($flash as $i) {
    $plan[$i]['pct'] = min(15, $plan[$i]['pct'] + 4);
    $plan[$i]['flash'] = true;
}

$sum = ['flash' => 0, 'deals' => 0];
foreach ($plan as &$x) {
    $x['price'] = CC::promoPriceFor($x['base'], (float) $x['pct']);
    $x['off'] = (int) round(100 - $x['price'] / $x['base'] * 100);
    $sum[!empty($x['flash']) ? 'flash' : 'deals']++;
}
unset($x);
printf("Eligible published products: %d of %d. Flash Sale: %d, Deals: %d.\n", count($plan), count($rows), $sum['flash'], $sum['deals']);
foreach (array_slice($plan, 0, 30) as $x) {
    printf("  %-6s %-22s %-48s %10s -> %10s  -%d%%\n", !empty($x['flash']) ? 'FLASH' : 'deal', $x['dept'], mb_substr($x['p']['name'], 0, 48), format_kes($x['base']), format_kes($x['price']), $x['off']);
}
if (!$apply) {
    exit("Dry run only. Re-run with --apply to create the campaigns.\n");
}

DB::transaction(function () use ($plan, $titles, $starts, $ends) {
    $n = now();
    $ids = [
        'flash' => DB::insert('promotions', ['title' => $titles['flash'], 'description' => 'Limited-time Christmas prices across AutoCom departments. Ends 31 December at midnight.',
            'starts_at' => $starts, 'ends_at' => $ends, 'is_approved' => 1, 'is_flash' => 1, 'created_at' => $n, 'updated_at' => $n]),
        'deals' => DB::insert('promotions', ['title' => $titles['deals'], 'description' => 'Holiday prices on laptops, phones, gaming, audio, networking and more until 31 December.',
            'starts_at' => $starts, 'ends_at' => $ends, 'is_approved' => 1, 'is_flash' => 0, 'created_at' => $n, 'updated_at' => $n]),
    ];
    foreach ($plan as $x) {
        if ($x['price'] <= 0 || $x['price'] >= $x['base']) {
            continue;
        }
        DB::insert('promotion_products', ['promotion_id' => $ids[!empty($x['flash']) ? 'flash' : 'deals'], 'product_id' => (int) $x['p']['id'], 'previous_price' => null, 'promo_price' => $x['price']]);
    }
});
App\Core\Audit::log('promotion_saved', 'promotion', 0, 'Christmas 2026 campaigns created by bin/christmas-promotions-2026.php');
echo "Created.\n";
