<?php
/** @var array $p */
$img = $p['thumb'] ?? null;
$icon = $p['category_icon'] ?? 'grid';
?>
<article class="product-card">
  <a class="product-media" href="/product/<?= e($p['slug']) ?>" tabindex="-1" aria-hidden="true">
    <?php if ($img): ?>
      <img src="/<?= e($img) ?>" alt="" width="600" height="600" loading="lazy" decoding="async">
    <?php else: ?>
      <span class="placeholder-art" data-icon="<?= e($icon) ?>"><?= icon($icon, 56) ?><small>Photo coming soon</small></span>
    <?php endif; ?>
    <span class="card-badges">
      <?php if (!empty($p['is_demo']) && !is_prod()): ?><span class="pill pill-demo">Demo</span><?php endif; ?>
      <?php if (!empty($p['is_new'])): ?><span class="pill">New</span><?php endif; ?>
      <?php if (!empty($p['previous_price'])): ?><span class="pill pill-accent">Offer</span><?php endif; ?>
    </span>
  </a>
  <div class="product-body">
    <?php if (!empty($p['brand'])): ?><p class="product-brand"><?= e($p['brand']) ?></p><?php endif; ?>
    <h3 class="product-title"><a href="/product/<?= e($p['slug']) ?>"><?= e($p['name']) ?></a></h3>
    <p class="product-stock stock-<?= e($p['availability']) ?>"><?= e(availability_label($p['availability'])) ?></p>
    <p class="product-price">
      <?php if ($p['price'] !== null): ?>
        <strong><?= e(format_kes($p['price'])) ?></strong>
        <?php if (!empty($p['previous_price']) && (float) $p['previous_price'] > (float) $p['price']): ?><s aria-label="Previous price"><?= e(format_kes($p['previous_price'])) ?></s><?php endif; ?>
      <?php else: ?>
        <span class="muted">Price on request</span>
      <?php endif; ?>
    </p>
  </div>
</article>
