<?php
/**
 * Jumia-style department block: tinted panel, heading + short description + "See all" pill,
 * optional side advert, and a compact product row (grid on desktop, swipe on mobile).
 * @var string $id @var string $title @var string $desc @var string $href @var array $items
 * @var ?string $side  HTML for the side advert   @var string $tone  panel tint class
 */
if (empty($items)) {
    return;
}
$wish = $wish ?? \App\Core\Customer::wishlistIds();
$tone = $tone ?? 'tone-paper';
?>
<section class="dept <?= e($tone) ?><?= !empty($side) ? ' has-side' : '' ?>" aria-labelledby="<?= e($id) ?>-h">
  <header class="dept-head">
    <div>
      <h2 id="<?= e($id) ?>-h"><?= e($title) ?></h2>
      <?php if (!empty($desc)): ?><p><?= e($desc) ?></p><?php endif; ?>
    </div>
    <a class="dept-all" href="<?= e($href) ?>">See all <?= icon('arrow-right', 16) ?></a>
  </header>
  <div class="dept-body">
    <?php if (!empty($side)): ?><div class="dept-side"><?= $side ?></div><?php endif; ?>
    <div class="dept-row">
      <?php foreach ($items as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish]) ?><?php endforeach; ?>
    </div>
  </div>
</section>
