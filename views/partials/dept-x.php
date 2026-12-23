<?php
/**
 * Department showcase with a layout of its own per department, so the homepage is not one repeated grid.
 *   split     identity panel (subcategories, CTA, artwork) beside a compact 4×2 product grid   — Computing
 *   spotlight one large framed product beside a 2×2 grid                                        — Phones
 *   cinema    dark "screen" row                                                                  — TVs & Monitors
 *   list      compact image-left tiles                                                           — Car electronics
 *   mosaic    dark feature tile with a grid of small cards                                       — Audio
 * Product tiles are the site's own product card (add to cart, wishlist) inside a themed stage.
 * @var string $id @var string $title @var string $kicker @var string $desc @var string $href @var array $items
 * @var string $layout @var string $theme @var ?array $dept (tree entry, for subcategory links) @var ?string $art (cut-out)
 */
// A department can also be given by slug alone: its priced products are fetched here (cards show the catalogue's own photo rules).
if (empty($items) && !empty($slug) && ($cat = \App\Repositories\Catalog::category($slug))) {
    $items = \App\Repositories\Products::rail(['categories' => \App\Repositories\Catalog::idsWithChildren((int) $cat['id']), 'priced' => true], 18);
    $items = array_values(array_filter($items, fn ($p) => !empty($p['thumb'])));
}
if (empty($items) || count($items) < 4) {
    return;
}
$desc = $desc ?? '';
$art = $art ?? null;
$dept = $dept ?? null;
$wish = $wish ?? \App\Core\Customer::wishlistIds();
$card = fn (array $p) => \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish]);
$subs = array_slice($dept['children'] ?? [], 0, in_array($layout, ['split', 'flip'], true) ? 6 : 5);
$own = fn (array $p) => !empty($p['thumb']) && str_starts_with((string) $p['thumb'], 'uploads/');
// The spotlight/feature product: the first one with its own photograph.
$lead = null;
if (in_array($layout, ['spotlight', 'mosaic'], true)) {
    foreach ($items as $k => $p) {
        if ($own($p) && shown_price($p) !== null) {
            $lead = $p;
            unset($items[$k]);
            break;
        }
    }
    $items = array_values($items);
}
$max = ['flip' => 10, 'pop' => 10, 'split' => 10, 'spotlight' => 8, 'cinema' => 10, 'list' => 10, 'mosaic' => 10][$layout] ?? 10;
$items = array_slice($items, 0, $max);
$chips = function () use ($subs, $href, $title): string {
    ob_start(); ?>
    <ul class="dx-subs" aria-label="<?= e($title) ?> categories">
      <?php foreach ($subs as $s): ?><li><a href="/category/<?= e($s['slug']) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?>
    </ul>
    <?php return (string) ob_get_clean();
};
// Product rows scroll horizontally (Jumia-style): arrows on desktop, swipe on touch, the next card peeking in.
$grid = function () use ($items, $card, $title): string {
    ob_start(); ?>
    <div class="rail-body dx-rail">
      <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
      <div class="dx-grid rail-track" tabindex="0" aria-label="<?= e($title) ?> products"><?php foreach ($items as $p): ?><?= $card($p) ?><?php endforeach; ?></div>
      <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
    </div>
    <?php return (string) ob_get_clean();
};
$big = function (array $p, string $cls) {
    $large = \App\Repositories\Products::largePhoto($p) ?: $p['thumb'];
    ob_start(); ?>
    <a class="<?= e($cls) ?>" href="/product/<?= e($p['slug']) ?>">
      <span class="dx-lead-stage"><span class="dx-ring" aria-hidden="true"></span><img src="/<?= e($large) ?>" alt="<?= e($p['name']) ?>" width="600" height="600" loading="lazy" decoding="async"></span>
      <span class="dx-lead-copy">
        <?php if (!empty($p['brand'])): ?><span class="dx-lead-brand"><?= e($p['brand']) ?></span><?php endif; ?>
        <strong><?= e($p['name']) ?></strong>
        <b><?= e(format_kes(shown_price($p))) ?></b>
        <em>View product <?= icon('arrow-right', 14) ?></em>
      </span>
    </a>
    <?php return (string) ob_get_clean();
};
?>
<section class="dx dx-<?= e($layout) ?> dx-t-<?= e($theme) ?>" aria-labelledby="<?= e($id) ?>-h">
<?php if ($layout === 'split' || $layout === 'flip'): ?>
  <div class="dx-id">
    <span class="dx-id-shape" aria-hidden="true"></span>
    <p class="dx-kicker"><?= e($kicker) ?></p>
    <h2 id="<?= e($id) ?>-h"><?= e($title) ?></h2>
    <p class="dx-desc"><?= e($desc) ?></p>
    <?= $subs ? $chips() : '' ?>
    <a class="dx-cta" href="<?= e($href) ?>">Shop all <?= icon('arrow-right', 16) ?></a>
    <?php if (!empty($art)): ?><img class="dx-id-art" src="/assets/banners/<?= e($art) ?>" alt="" width="600" height="400" loading="lazy" decoding="async"><?php endif; ?>
  </div>
  <?= $grid() ?>
<?php else: ?>
  <header class="dx-head">
    <div class="dx-titles">
      <p class="dx-kicker"><?= e($kicker) ?></p>
      <h2 id="<?= e($id) ?>-h"><?= e($title) ?></h2>
    </div>
    <?= $subs ? $chips() : '' ?>
    <a class="dx-all" href="<?= e($href) ?>">See all <?= icon('arrow-right', 14) ?></a>
  </header>
  <?php if ($layout === 'spotlight'): ?>
    <div class="dx-body">
      <?= $lead ? $big($lead, 'dx-lead') : '' ?>
      <?= $grid() ?>
    </div>
  <?php elseif ($layout === 'mosaic'): ?>
    <div class="dx-body">
      <?= $grid() ?>
      <?= $lead ? $big($lead, 'dx-lead dx-lead-dark') : '' ?>
    </div>
  <?php else: ?>
    <?= $grid() ?>
  <?php endif; ?>
<?php endif; ?>
</section>
