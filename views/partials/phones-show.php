<?php
/**
 * Phones & Tablets showcase, after the MobiStore reference (main) and MobileX (secondary): lavender hero with the featured phone on
 * a pedestal and a white offer card, category cards with photos, then supporting product cards in a horizontal row.
 * @var array $items (featured first) @var array $cats @var array $wish
 */
if (empty($items)) {
    return;
}
$lead = $items[0];
$rest = array_slice($items, 1);
$now = shown_price($lead);
$d = deal_info($lead);
$large = \App\Repositories\Products::largePhoto($lead) ?: $lead['thumb'];
$card = fn (array $x) => \App\Core\View::partial('partials/product-card', ['p' => $x, 'wish' => $wish]);
$wished = in_array((int) $lead['id'], $wish, true);
// Two headline facts from the record's own specs (no invented claims).
$facts = [];
foreach (preg_split('/\R/', (string) ($lead['specs'] ?? '')) as $line) {
    if (preg_match('/^(Display|Main camera|Processor|Extras):\s*(.+)$/', trim($line), $m)) {
        $facts[] = $m[2];
    }
}
$facts = array_slice($facts, 0, 3);
?>
<section class="pts" aria-labelledby="pts-h">
  <header class="pts-head">
    <div><h2 id="pts-h">Phones &amp; Tablets</h2><p>Discover smartphones, tablets and everyday connected devices.</p></div>
    <a class="pts-all" href="/category/phones-tablets">Shop all <?= icon('arrow-right', 14) ?></a>
  </header>
  <div class="pts-hero">
    <div class="pts-copy">
      <p class="pts-kick">Latest tech. Best prices.</p>
      <p class="pts-big">Upgrade your <span>everyday</span></p>
      <p class="pts-links"><a class="pts-btn" href="/category/smartphones">Shop smartphones <?= icon('arrow-right', 14) ?></a><a class="pts-btn2" href="/deals">Explore deals</a></p>
    </div>
    <a class="pts-stage" href="/product/<?= e($lead['slug']) ?>" tabindex="-1" aria-hidden="true">
      <img src="/<?= e($large) ?>" alt="" width="600" height="600" loading="lazy" decoding="async">
    </a>
    <div class="pts-card">
      <?php if ($d): ?><span class="pts-tag">Christmas deal · -<?= (int) $d['off'] ?>%</span><?php endif; ?>
      <h3><a href="/product/<?= e($lead['slug']) ?>"><?= e($lead['name']) ?></a></h3>
      <?php if ($facts): ?><ul class="pts-facts"><?php foreach ($facts as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <p class="pts-price"><b><?= e(format_kes($now)) ?></b><?php if ($d): ?> <s><?= e(format_kes($d['was'])) ?></s><?php endif; ?></p>
      <div class="pts-buy">
        <a class="pts-btn" href="/product/<?= e($lead['slug']) ?>">View product <?= icon('arrow-right', 14) ?></a>
        <form method="post" action="/wishlist/toggle" data-wish>
          <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $lead['id'] ?>"><input type="hidden" name="return" value="/">
          <button class="pts-wish wish-btn" type="submit" aria-pressed="<?= $wished ? 'true' : 'false' ?>" aria-label="<?= $wished ? 'Remove from' : 'Add to' ?> wishlist"><?= icon('heart', 18) ?></button>
        </form>
      </div>
    </div>
  </div>
  <div class="pts-lower">
  <ul class="pts-cats">
    <?php foreach ($cats as $c): ?>
      <li><a href="/category/<?= e($c['slug']) ?>">
        <span class="pts-cat-img"><?php if ($c['img']): ?><img src="/<?= e($c['img']) ?>" alt="" width="120" height="120" loading="lazy" decoding="async"><?php else: ?><?= icon('phone-device', 34) ?><?php endif; ?></span>
        <span class="pts-cat-t"><strong><?= e($c['label']) ?></strong><em>Shop now <?= icon('arrow-right', 12) ?></em></span>
      </a></li>
    <?php endforeach; ?>
  </ul>
  <?php if ($rest): ?>
  <div class="rail-body pts-rail">
    <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
    <div class="rail-track" tabindex="0" aria-label="Phones and tablets"><?php foreach ($rest as $x): ?><?= $card($x) ?><?php endforeach; ?></div>
    <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
  </div>
  <?php endif; ?>
  </div>
</section>
