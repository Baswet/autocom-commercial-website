<?php
declare(strict_types=1);

/**
 * Demonstration deals for the PREVIEW build only.
 *
 * Creates two approved promotions titled "[Demo] …" and gives a selection of products an AutoCom
 * price below their researched market price, recording the market price as the promotion's
 * previous price. Every card, product page and section shows these with a visible "Demo deal" label.
 *
 * It refuses to run when APP_ENV=production, so the live site only ever shows promotions that staff
 * create in Admin → Promotions. Undo with:  php bin/seed-demo-deals.php --undo
 */
require_once dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\DB;

if (is_prod()) {
    fwrite(STDERR, "Refusing to run: demo deals are for the preview build only (APP_ENV=production).\n");
    exit(1);
}

$log = dirname(__DIR__) . '/storage/demo-deals.json';

$undo = function () use ($log): void {
    if (!is_file($log)) {
        echo "Nothing to undo.\n";
        return;
    }
    $state = json_decode((string) file_get_contents($log), true);
    DB::transaction(function () use ($state) {
        foreach ($state['products'] as $id) {
            DB::exec('UPDATE products SET price = NULL WHERE id = ?', [$id]);
        }
        foreach ($state['promotions'] as $pid) {
            DB::exec('DELETE FROM promotion_products WHERE promotion_id = ?', [$pid]);
            DB::exec('DELETE FROM promotions WHERE id = ?', [$pid]);
        }
    });
    unlink($log);
    echo 'Removed ' . count($state['promotions']) . ' demo promotions and reset ' . count($state['products']) . " demo prices.\n";
};

if (in_array('--undo', $argv, true)) {
    $undo();
    exit(0);
}
if (is_file($log)) {
    $undo();
}

// Products with their own photo first, spread over departments; staff-priced products are never touched.
$pick = function (array $deptSlugs, int $n): array {
    $ids = [];
    foreach ($deptSlugs as $slug) {
        $rows = DB::all("SELECT p.id, p.market_price FROM products p JOIN categories c ON c.id = p.category_id
            LEFT JOIN categories d ON d.id = c.parent_id
            WHERE p.status = 'published' AND p.price IS NULL AND p.market_price IS NOT NULL AND (c.slug = ? OR d.slug = ?)
            ORDER BY (SELECT COUNT(*) FROM product_images i WHERE i.product_id = p.id) DESC, p.is_featured DESC, p.id LIMIT ?", [$slug, $slug, $n]);
        foreach ($rows as $r) {
            $ids[(int) $r['id']] = (float) $r['market_price'];
        }
    }
    return $ids;
};
$round = fn (float $v): float => max(100, round($v / 100) * 100 - 1);

$state = ['products' => [], 'promotions' => []];
DB::transaction(function () use (&$state, $pick, $round) {
    $sets = [
        ['[Demo] Flash Sale', 'Preview-only sample of a timed flash sale.', date('Y-m-d H:i:s', strtotime('+2 days 6 hours')),
            $pick(['phones-tablets', 'gaming', 'audio-entertainment', 'computing'], 3), [0.08, 0.12, 0.15, 0.10, 0.18, 0.07]],
        ['[Demo] Weekly Deals', 'Preview-only sample of an open-ended weekly offer.', null,
            $pick(['monitors-displays', 'accessories-peripherals', 'networking', 'smart-home', 'components-storage', 'printers-office'], 2), [0.05, 0.09, 0.06, 0.11]],
    ];
    foreach ($sets as [$title, $desc, $ends, $products, $cuts]) {
        $pid = DB::insert('promotions', ['title' => $title, 'description' => $desc, 'starts_at' => null, 'ends_at' => $ends,
            'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()]);
        $state['promotions'][] = $pid;
        $i = 0;
        foreach ($products as $id => $market) {
            if (in_array($id, $state['products'], true)) {
                continue;
            }
            $price = $round($market * (1 - $cuts[$i++ % count($cuts)]));
            DB::exec('UPDATE products SET price = ? WHERE id = ?', [$price, $id]);
            DB::insert('promotion_products', ['promotion_id' => $pid, 'product_id' => $id, 'previous_price' => $market]);
            $state['products'][] = $id;
        }
    }
});
file_put_contents($log, json_encode($state));
echo 'Created ' . count($state['promotions']) . ' demo promotions covering ' . count($state['products']) . " products (preview only).\n";
