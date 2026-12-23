<?php
/** Official brands: compact chips linking to the listing filtered by that brand. @var array $brands [['brand','n']] @var string $path @var string $theme */
if (empty($brands)) {
    return;
}
$sep = str_contains($path, '?') ? '&' : '?';
?>
<section class="bs bs-<?= e($theme) ?>" aria-labelledby="bs-h">
  <h2 id="bs-h" class="bs-h"><?= icon('badge', 18) ?> <?= e($title ?? 'Official Brands') ?></h2>
  <ul class="bs-list">
    <?php foreach ($brands as $i => $b): $name = is_array($b) ? $b['brand'] : $b; $n = is_array($b) ? (int) $b['n'] : null; ?>
      <li><a class="bs-chip bs-c<?= $i % 6 ?>" href="<?= e($path . $sep . http_build_query(['brand' => [$name]])) ?>">
        <span class="bs-mono" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($name, 0, 1))) ?></span>
        <span class="bs-name"><?= e($name) ?></span><?php if ($n): ?><small><?= $n ?></small><?php endif; ?>
      </a></li>
    <?php endforeach; ?>
  </ul>
</section>
