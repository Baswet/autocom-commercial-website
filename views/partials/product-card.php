<?php
/**
 * Product card. One markup, several card families chosen with $style (see design-research/final-design-system):
 *   std (default) · float · tech · retail · minimal · editorial · wide · campaign
 * @var array $p  Product row from Products::* (needs thumb, category_icon, previous_price, promo).
 * @var ?string $style
 */
$style = $style ?? 'std';
$img = $p['thumb'] ?? null;
$img2 = $p['thumb2'] ?? null;
$icon = $p['category_icon'] ?? 'grid';
$href = '/product/' . $p['slug'];
// A price drop only shows for a genuine, approved promotion on AutoCom's own price; nothing is invented.
$deal = deal_info($p);
$wished = isset($wish) ? in_array((int) $p['id'], $wish, true) : false;
$stock = stock_info($p);
$canBuy = $stock['state'] !== 'out_of_stock';
$rc = (int) ($p['rating_count'] ?? 0);
$shown = shown_price($p);
?>
<article class="card-p cs-<?= e($style) ?><?= $deal ? ' has-deal' : '' ?>">
  <a class="card-p-media<?= $img2 ? ' has-alt' : '' ?>" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
    <?php if ($img): ?>
      <img src="/<?= e($img) ?>" alt="" width="300" height="300" loading="lazy" decoding="async">
      <?php if ($img2): ?><img class="card-p-alt" src="/<?= e($img2) ?>" alt="" width="300" height="300" loading="lazy" decoding="async"><?php endif; ?>
    <?php else: ?>
      <span class="ph" data-icon="<?= e($icon) ?>"><?= icon($icon, 44) ?><small><?= e($p['brand'] ?: 'AutoCom') ?></small><em><?= e($p['model'] ?? '') ?></em></span>
    <?php endif; ?>
    <span class="card-p-tags">
      <?php if (is_refurb($p)): ?><span class="tag tag-refurb"><?= icon('recycle', 12) ?> Refurbished</span><?php endif; ?>
      <?php if ($deal && empty($deal['demo'])): ?><span class="tag tag-label"><?= !empty($p['promo_flash']) ? 'Limited offer' : ($deal['off'] >= 15 ? 'Top deal' : 'Deal') ?></span><?php endif; ?>
      <?php if ($deal): ?><span class="tag tag-drop"><?= icon('bolt', 12) ?> -<?= $deal['off'] ?>%</span><?php endif; ?>
      <?php if ($deal && $deal['demo']): ?><span class="tag tag-demo">Demo deal</span><?php endif; ?>
      <?php if (!empty($p['is_demo']) && !is_prod()): ?><span class="tag tag-demo">Demo</span><?php endif; ?>
      <?php if (!empty($p['is_new']) && !$deal): ?><span class="tag tag-new">New</span><?php endif; ?>
    </span>
    <?php if ($stock['qty'] !== null && $stock['qty'] > 0): ?><span class="card-p-band<?= $stock['state'] === 'limited' ? ' st-limited' : '' ?>"><?= e($stock['label']) ?></span><?php elseif ($stock['state'] === 'limited'): ?><span class="card-p-band st-limited">Limited stock</span><?php endif; ?>
    <?php if ($style === 'editorial' && !empty($p['brand'])): ?><span class="card-p-word" aria-hidden="true"><?= e($p['brand']) ?></span><?php endif; ?>
  </a>
  <form class="card-p-wish" method="post" action="/wishlist/toggle" data-wish>
    <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="return" value="<?= e($href) ?>">
    <button type="submit" class="wish-btn" aria-pressed="<?= $wished ? 'true' : 'false' ?>" aria-label="Save <?= e($p['name']) ?>"><?= icon('heart', 18) ?></button>
  </form>
  <?php if ($canBuy): ?>
  <form class="card-p-add" method="post" action="/cart/add" data-add>
    <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="return" value="<?= e($_SERVER['REQUEST_URI'] ?? '/') ?>">
    <button type="submit" class="plus-btn" aria-label="Add <?= e($p['name']) ?> to cart" title="Add to cart"><?= icon('plus', 20) ?></button>
  </form>
  <?php endif; ?>
  <div class="card-p-body">
    <?php if ($style === 'campaign' && $deal && $deal['title']): ?><p class="card-p-ribbon"><?= e($deal['title']) ?></p><?php endif; ?>
    <?php if (in_array($style, ['editorial', 'wide', 'minimal'], true) && !empty($p['brand'])): ?><p class="card-p-brand"><?= e($p['brand']) ?></p><?php endif; ?>
    <h3 class="card-p-name"><a href="<?= e($href) ?>"><?= e($p['name']) ?></a></h3>
    <?php if (is_refurb($p)): ?><p class="card-p-cond"><?php if (!empty($p['refurb_grade'])): ?><span class="grade grade-<?= e(strtolower($p['refurb_grade'])) ?>"><?= e($p['refurb_grade']) ?></span><?php else: ?><span class="grade grade-none">Refurbished</span><?php endif; ?><?php if ((int) ($p['warranty_months'] ?? 0) > 0): ?> <small><?= icon('shield', 12) ?> <?= (int) $p['warranty_months'] ?>-month warranty</small><?php endif; ?></p><?php endif; ?>
    <?php if ($rc > 0): ?><p class="card-p-rate" aria-label="Rated <?= e(number_format((float) $p['rating_avg'], 1)) ?> out of 5 from <?= $rc ?> review<?= $rc === 1 ? '' : 's' ?>"><span class="stars-bar <?= \App\Repositories\Reviews::starClass((float) $p['rating_avg']) ?>" aria-hidden="true"><i>★★★★★</i><span>★★★★★</span></span> <b><?= e(number_format((float) $p['rating_avg'], 1)) ?>/5</b> <small>(<?= $rc ?>)</small></p><?php endif; ?>
    <p class="card-p-price">
      <strong><?= $shown !== null ? e(format_kes($shown)) : '' ?></strong>
    </p>
    <?php if ($deal): ?>
      <p class="card-p-was"><s aria-label="Was <?= e(format_kes($deal['was'])) ?>"><?= e(format_kes($deal['was'])) ?></s> <span class="badge-off">-<?= $deal['off'] ?>%</span></p>
      <p class="card-p-save">You save <?= e(format_kes($deal['save'])) ?></p>
    <?php endif; ?>
    <?php if (in_array($stock['state'], ['in_stock', 'limited', 'out_of_stock'], true)): ?><p class="card-p-stock st-<?= e($stock['state']) ?>"><?= e($stock['label']) ?></p><?php endif; ?>
  </div>
</article>
