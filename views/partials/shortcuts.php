<?php
/** Compact colourful category shortcuts. @var array $items categories (image_path or thumb)  @var ?int $current  @var string $theme */
if (empty($items)) {
    return;
}
?>
<nav class="dsc dsc-<?= e($theme) ?>" aria-label="<?= e($label ?? 'Shop by category') ?>">
  <ul class="dsc-list">
    <?php foreach ($items as $i => $c): $img = $c['image_path'] ?? ($c['thumb'] ?? null); ?>
      <li><a class="dsc-tile dsc-c<?= $i % 8 ?>" href="<?= $c['slug'] === 'gaming' ? '/gaming' : '/category/' . e($c['slug']) ?>"<?= isset($current) && (int) $current === (int) $c['id'] ? ' aria-current="page"' : '' ?>>
        <span class="dsc-ic"><?php if ($img): ?><img src="/<?= e($img) ?>" alt="" width="64" height="64" loading="lazy" decoding="async"><?php else: ?><?= icon($c['icon'] ?: 'grid', 24) ?><?php endif; ?></span>
        <span class="dsc-l"><?= e($c['name']) ?></span>
      </a></li>
    <?php endforeach; ?>
  </ul>
</nav>
