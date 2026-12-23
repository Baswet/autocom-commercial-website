<?php
/**
 * Top Deals: colourful horizontal rail of products in a live approved promotion (genuine discounts only).
 * @var array $items  @var string $title  @var ?string $link  @var string $theme  @var ?string $kicker
 */
if (empty($items)) {
    return;
}
$wish = $wish ?? \App\Core\Customer::wishlistIds();
$rid = 'td-' . substr(md5($title), 0, 6);
$best = max(array_map(fn ($p) => deal_info($p)['off'] ?? 0, $items));
$ends = null;
foreach ($items as $p) {
    $parts = explode('|', (string) ($p['promo'] ?? ''));
    if (!empty($parts[1]) && ($ends === null || $parts[1] < $ends)) {
        $ends = $parts[1];
    }
}
?>
<section class="td td-<?= e($theme) ?>" aria-labelledby="<?= e($rid) ?>">
  <header class="td-head">
    <div class="td-title">
      <span class="td-flame" aria-hidden="true"><?= icon('bolt', 22) ?></span>
      <div>
        <h2 id="<?= e($rid) ?>"><?= e($title) ?></h2>
        <p class="td-msg">Up to <b><?= (int) $best ?>% off</b> on approved promotions<?= $ends ? ' · ends ' . e(date('j M', strtotime($ends))) : '' ?></p>
      </div>
    </div>
    <?php if (!empty($link)): ?><a class="td-all" href="<?= e($link) ?>">See All Deals <?= icon('arrow-right', 16) ?></a><?php endif; ?>
  </header>
  <div class="rail-body">
    <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
    <div class="rail-track" tabindex="0" aria-label="<?= e($title) ?> products">
      <?php foreach ($items as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish, 'style' => 'std']) ?><?php endforeach; ?>
    </div>
    <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
  </div>
</section>
