<?php
/** @var array $p  Product row from Products::* (needs thumb, category_icon, previous_price, market_price). */
$img = $p['thumb'] ?? null;
$icon = $p['category_icon'] ?? 'grid';
$href = '/product/' . $p['slug'];
$off = (!empty($p['previous_price']) && $p['price'] !== null && (float) $p['previous_price'] > (float) $p['price'])
    ? (int) round(100 - ((float) $p['price'] / (float) $p['previous_price']) * 100) : 0;
$wished = isset($wish) ? in_array((int) $p['id'], $wish, true) : false;
$canBuy = $p['availability'] !== 'out_of_stock';
$shown = shown_price($p);
$ind = price_is_indicative($p);
?>
<article class="card-p">
  <a class="card-p-media" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
    <?php if ($img): ?>
      <img src="/<?= e($img) ?>" alt="" width="300" height="300" loading="lazy" decoding="async">
    <?php else: ?>
      <span class="ph" data-icon="<?= e($icon) ?>"><?= icon($icon, 44) ?><small><?= e($p['brand'] ?: 'AutoCom') ?></small><em><?= e($p['model'] ?? '') ?></em></span>
    <?php endif; ?>
    <span class="card-p-tags">
      <?php if (!empty($p['is_demo']) && !is_prod()): ?><span class="tag tag-demo">Demo</span><?php endif; ?>
      <?php if (!empty($p['is_new'])): ?><span class="tag tag-new">New</span><?php endif; ?>
      <?php if (($p['listing_type'] ?? 'stock') === 'stock'): ?><span class="tag tag-shop">In shop</span><?php endif; ?>
    </span>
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
    <h3 class="card-p-name"><a href="<?= e($href) ?>"><?= e($p['name']) ?></a></h3>
    <p class="card-p-price">
      <?php if ($shown !== null): ?>
        <strong><?= e(format_kes($shown)) ?></strong>
      <?php else: ?>
        <strong class="por">Price on request</strong>
      <?php endif; ?>
    </p>
    <?php if ($off > 0): ?><p class="card-p-was"><s><?= e(format_kes($p['previous_price'])) ?></s> <span class="badge-off">-<?= $off ?>%</span></p><?php endif; ?>
    <?php if ($ind): ?><p class="card-p-ind" title="Researched Kenyan market price. AutoCom confirms the final price when we call you.">Indicative market price</p><?php endif; ?>
    <p class="card-p-stock st-<?= e($p['availability']) ?>"><?= e(availability_label($p['availability'])) ?></p>
  </div>
</article>
