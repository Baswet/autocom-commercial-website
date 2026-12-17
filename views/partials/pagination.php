<?php
/** @var int $page @var int $pages @var string $base @var array $query */
if ($pages <= 1) {
    return;
}
$link = fn (int $n) => url($base, array_merge($query, ['page' => $n > 1 ? $n : null]));
$nums = array_unique(array_filter([1, $page - 2, $page - 1, $page, $page + 1, $page + 2, $pages], fn ($n) => $n >= 1 && $n <= $pages));
sort($nums);
?>
<nav class="pager" aria-label="Pagination">
  <?php if ($page > 1): ?><a href="<?= e($link($page - 1)) ?>" rel="prev" aria-label="Previous page"><?= icon('chevron-left', 18) ?></a><?php endif; ?>
  <?php $prev = 0; foreach ($nums as $n): ?>
    <?php if ($n - $prev > 1): ?><span class="gap">…</span><?php endif; ?>
    <?php if ($n === $page): ?><span aria-current="page"><?= $n ?></span><?php else: ?><a href="<?= e($link($n)) ?>"><?= $n ?></a><?php endif; ?>
  <?php $prev = $n; endforeach; ?>
  <?php if ($page < $pages): ?><a href="<?= e($link($page + 1)) ?>" rel="next" aria-label="Next page"><?= icon('chevron-right', 18) ?></a><?php endif; ?>
</nav>
