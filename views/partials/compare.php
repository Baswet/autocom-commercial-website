<?php
/**
 * Compare & Choose: two laptops side by side (Nexora-style), glass cards, VS badge, key specs, Compare Now.
 * Only real catalogue data: name, photo, shown price and the product's own "Key: Value" spec lines.
 * compare.js swaps, removes and expands; without JavaScript the first pair still renders in full.
 */
use App\Repositories\Catalog;
use App\Repositories\Products;

$catIds = [];
foreach (['laptops', 'business-laptops', 'macbooks', 'gaming-laptops', 'chromebooks'] as $slug) {
    if ($c = Catalog::category($slug)) {
        $catIds = array_merge($catIds, Catalog::idsWithChildren($c['id']));
    }
}
if (!$catIds) {
    return;
}
// The five rows shown on the cards, matched against each product's own spec keys.
$rows = [
    'chip' => ['Processor', ['processor', 'chip', 'cpu'], 'chip'],
    'ram' => ['Memory', ['memory', 'ram'], 'grid'],
    'ssd' => ['Storage', ['storage', 'ssd'], 'disc'],
    'screen' => ['Display', ['display', 'screen'], 'desktop'],
    'os' => ['Operating system', ['operating system', 'os'], 'laptop'],
];
$items = [];
foreach (Products::rail(['categories' => $catIds, 'priced' => true], 60) as $p) {
    $price = shown_price($p);
    if ($price === null || empty($p['thumb'])) {
        continue;
    }
    $all = [];
    foreach (parse_specs($p['specs'] ?? '') as [$k, $v]) {
        if ($k !== '' && $v !== '' && strtolower($k) !== 'in the box') {
            $all[] = [$k, $v];
        }
    }
    $key = [];
    foreach ($rows as $id => [, $names]) {
        foreach ($all as [$k, $v]) {
            if (in_array(strtolower($k), $names, true)) {
                $key[$id] = $v;
                break;
            }
        }
    }
    if (count($key) < 4) {
        continue; // too little to compare honestly
    }
    $items[] = [
        'slug' => $p['slug'], 'name' => $p['name'], 'brand' => (string) $p['brand'], 'img' => '/' . $p['thumb'],
        'price' => format_kes($price), 'key' => $key, 'all' => $all, 'mac' => ($p['category_slug'] ?? '') === 'macbooks' || stripos((string) $p['name'], 'macbook') !== false,
    ];
    if (count($items) >= 14) {
        break;
    }
}
if (count($items) < 2) {
    return;
}
// Opening pair: a MacBook against the best Windows laptop when both exist (as in the reference), else the top two.
$a = 0;
$b = 1;
foreach ($items as $i => $it) {
    if ($it['mac']) {
        $a = $i;
        break;
    }
}
foreach ($items as $i => $it) {
    if ($i !== $a && !$it['mac']) {
        $b = $i;
        break;
    }
}
if ($a === $b) {
    $b = $a === 0 ? 1 : 0;
}
$labels = array_map(fn ($r) => [$r[0], $r[2]], $rows);
$slot = function (?array $it, string $side, int $sel) use ($items, $labels): string {
    ob_start(); ?>
    <div class="cmp-card" data-cmp-slot="<?= e($side) ?>">
      <span class="cmp-glow" aria-hidden="true"></span>
      <div class="cmp-tools">
        <label class="cmp-pick"><span class="sr-only">Choose laptop <?= $side === 'a' ? 'one' : 'two' ?></span>
          <select data-cmp-select>
            <option value="">Choose a laptop…</option>
            <?php foreach ($items as $i => $o): ?><option value="<?= $i ?>"<?= $i === $sel ? ' selected' : '' ?>><?= e($o['name']) ?></option><?php endforeach; ?>
          </select>
        </label>
        <button type="button" class="cmp-x" data-cmp-remove aria-label="Remove this laptop"<?= $it ? '' : ' hidden' ?>><?= icon('close', 14) ?></button>
      </div>
      <div class="cmp-body"<?= $it ? '' : ' hidden' ?>>
        <a class="cmp-img" href="/product/<?= e($it['slug'] ?? '') ?>" tabindex="-1" aria-hidden="true"><img src="<?= e($it['img'] ?? '') ?>" alt="" width="300" height="225" loading="lazy" decoding="async"></a>
        <h3 class="cmp-name"><a href="/product/<?= e($it['slug'] ?? '') ?>"><?= e($it['name'] ?? '') ?></a></h3>
        <p class="cmp-price"><?= e($it['price'] ?? '') ?></p>
        <ul class="cmp-specs">
          <?php foreach ($labels as $id => [$label, $ic]): $v = $it['key'][$id] ?? null; ?>
            <li data-k="<?= e($id) ?>"<?= $v ? '' : ' class="is-missing"' ?>><?= icon($ic, 15) ?><span class="sr-only"><?= e($label) ?>: </span><span class="cmp-v"><?= e($v ?? 'Not listed') ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <p class="cmp-empty"<?= $it ? ' hidden' : '' ?>><?= icon('laptop', 28) ?><span>Choose a laptop to compare</span></p>
    </div>
    <?php return (string) ob_get_clean();
};
$json = json_encode(['items' => $items, 'labels' => array_map(fn ($l) => $l[0], $labels)], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
?>
<section class="cmp" aria-labelledby="cmp-h" data-cmp>
  <header class="cmp-head">
    <div>
      <h2 id="cmp-h">Compare &amp; Choose</h2>
      <p>Put two laptops side by side to find the right one for you.</p>
    </div>
    <a class="cmp-all" href="/category/laptops">All laptops <?= icon('arrow-right', 14) ?></a>
  </header>
  <div class="cmp-pair">
    <?= $slot($items[$a], 'a', $a) ?>
    <span class="cmp-vs" aria-hidden="true">VS</span>
    <?= $slot($items[$b], 'b', $b) ?>
  </div>
  <p class="cmp-go">
    <button type="button" class="cmp-btn" data-cmp-go aria-expanded="false" aria-controls="cmp-table">Compare Now <?= icon('arrow-right', 16) ?></button>
  </p>
  <div class="cmp-table" id="cmp-table" hidden>
    <table>
      <caption class="sr-only">Full specifications side by side</caption>
      <thead><tr><th scope="col">Specification</th><th scope="col" data-cmp-th="a"></th><th scope="col" data-cmp-th="b"></th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
  <script type="application/json" data-cmp-json><?= $json ?></script>
</section>
