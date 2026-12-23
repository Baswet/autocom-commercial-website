<?php
/**
 * Featured Brands, after the Nuvio "Trusted Partners" blueprint: centred heading and line, then a row of overlapping pale-grey
 * circles with full-colour logos, ending in an "N+ more brands" bubble. Horizontal carousel with arrows, no autoplay.
 * Only brands with published products appear; each circle links to the shop filtered by that brand.
 * Logos: public/assets/brands (sources and licences in public/assets/brands/LOGO_SOURCES.md). @var array $logos @var int $total
 */
if (empty($logos)) {
    return;
}
$more = max(0, (int) $total - count($logos));
?>
<section class="bl" aria-labelledby="bl-h">
  <header class="bl-head">
    <h2 id="bl-h">Featured Brands</h2>
    <p>Shop by the brands you trust.</p>
  </header>
  <div class="rail-body bl-rail">
    <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
    <ul class="rail-track bl-track" tabindex="0" aria-label="Brands">
      <?php foreach ($logos as $b): ?>
        <li><a class="bl-dot" href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>" title="<?= e($b['brand']) ?>"><img src="/assets/<?= e($b['logo']) ?>" alt="<?= e($b['brand']) ?>" width="96" height="48" loading="lazy" decoding="async"></a></li>
      <?php endforeach; ?>
      <?php if ($more): ?><li><a class="bl-dot bl-more" href="/brands"><b><?= $more ?>+</b><span>more brands</span></a></li><?php endif; ?>
    </ul>
    <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
  </div>
  <p class="bl-foot"><a href="/brands">All brands <?= icon('arrow-right', 14) ?></a></p>
</section>
