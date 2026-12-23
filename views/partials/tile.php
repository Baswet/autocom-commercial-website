<?php
/** Compact product tile for collages and split panels. @var array $p @var string $size 'lg'|'sm' */
$size = $size ?? 'sm';
$href = '/product/' . $p['slug'];
$img = $size === 'lg' ? \App\Repositories\Products::largePhoto($p) : ($p['thumb'] ?? null);
$price = shown_price($p);
$deal = deal_info($p);
?>
<a class="tile tile-<?= e($size) ?>" href="<?= e($href) ?>">
  <span class="tile-media">
    <?php if ($img): ?><img src="/<?= e($img) ?>" alt="" width="<?= $size === 'lg' ? 600 : 300 ?>" height="<?= $size === 'lg' ? 600 : 300 ?>" loading="lazy" decoding="async"><?php else: ?><?= icon($p['category_icon'] ?? 'grid', 40) ?><?php endif; ?>
  </span>
  <span class="tile-body">
    <?php if ($size === 'lg' && !empty($p['brand'])): ?><span class="tile-brand"><?= e($p['brand']) ?></span><?php endif; ?>
    <span class="tile-name"><?= e($p['name']) ?></span>
    <?php if ($price !== null): ?><span class="tile-price"><?= e(format_kes($price)) ?></span><?php endif; ?>
    <?php if ($deal): ?><span class="tile-was"><s><?= e(format_kes($deal['was'])) ?></s> <span class="badge-off">-<?= (int) $deal['off'] ?>%</span></span><?php endif; ?>
    <?php if ($size === 'lg'): ?><span class="tile-cta">View product <?= icon('arrow-right', 16) ?></span><?php endif; ?>
  </span>
</a>
