<?php
/** @var int $page @var int $pages @var string $base @var array $query */
if ($pages <= 1) {
    return;
}
$link = fn (int $n) => url($base, array_merge($query, ['page' => $n > 1 ? $n : null]));
?>
<nav class="pagination" aria-label="Pagination">
  <?php if ($page > 1): ?><a class="btn btn-ghost btn-sm" href="<?= e($link($page - 1)) ?>" rel="prev"><?= icon('chevron-left', 16) ?> Previous</a><?php endif; ?>
  <span class="page-status">Page <?= $page ?> of <?= $pages ?></span>
  <?php if ($page < $pages): ?><a class="btn btn-ghost btn-sm" href="<?= e($link($page + 1)) ?>" rel="next">Next <?= icon('chevron-right', 16) ?></a><?php endif; ?>
</nav>
