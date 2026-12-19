<?php
/** Horizontal product rail in a tinted panel. @var string $title @var array $items @var ?string $link @var ?string $sub @var string $theme */
if (empty($items)) {
    return;
}
$theme = $theme ?? 'plain';
$wish = $wish ?? \App\Core\Customer::wishlistIds();
$rid = 'rail-' . substr(md5($title), 0, 6);
?>
<section class="rail rail-<?= e($theme) ?>" aria-labelledby="<?= e($rid) ?>">
  <header class="rail-head">
    <div class="rail-title">
      <h2 id="<?= e($rid) ?>"><?= !empty($icon) ? icon($icon, 24) . ' ' : '' ?><?= e($title) ?></h2>
      <?php if (!empty($extra)): ?><?= $extra ?><?php endif; ?>
      <?php if (!empty($sub)): ?><p><?= e($sub) ?></p><?php endif; ?>
    </div>
    <?php if (!empty($link)): ?><a class="see-all" href="<?= e($link) ?>">See All <?= icon('arrow-right', 18) ?></a><?php endif; ?>
  </header>
  <div class="rail-body">
    <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
    <div class="rail-track" tabindex="0" aria-label="<?= e($title) ?> products">
      <?php foreach ($items as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish, 'style' => $card ?? null]) ?><?php endforeach; ?>
    </div>
    <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
  </div>
</section>
