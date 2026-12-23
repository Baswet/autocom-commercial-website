<?php
/** Refurbished Universe department section. @var array $b from StoreController::refurbBlock() */
if (empty($b)) {
    return;
}
$c = $b['c'];
$wish = $wish ?? \App\Core\Customer::wishlistIds();
$link = '/refurbished/' . $b['key'];
?>
<section class="ru ru-<?= e($b['key']) ?>" aria-labelledby="ru-<?= e($b['key']) ?>-h">
  <div class="ru-banner">
    <div class="ru-copy">
      <p class="ru-kicker"><?= icon('recycle', 16) ?> Refurbished Universe</p>
      <h2 id="ru-<?= e($b['key']) ?>-h"><?= e($c['label']) ?></h2>
      <p class="ru-text"><?= e($c['text']) ?></p>
      <p class="ru-grades" aria-label="Condition grades"><?php foreach (array_keys(refurb_grades()) as $g): ?><span class="grade grade-<?= e(strtolower($g)) ?>"><?= e($g) ?></span><?php endforeach; ?></p>
    </div>
    <div class="ru-side">
      <a class="ru-cta" href="<?= e($link) ?>">Shop Refurbished <?= icon('arrow-right', 16) ?></a>
      <span class="ru-count"><?= $b['total'] ? number_format($b['total']) . ' refurbished item' . ($b['total'] === 1 ? '' : 's') : 'Collection opening soon' ?></span>
    </div>
  </div>
  <?php if ($b['brands']): ?>
    <ul class="ru-brands"><?php foreach ($b['brands'] as $br): ?><li><a href="<?= e($link . '?' . http_build_query(['brand' => [$br]])) ?>"><?= e('Refurbished ' . $br) ?></a></li><?php endforeach; ?></ul>
  <?php endif; ?>
  <?php if ($b['items']): ?>
    <div class="rail-body ru-rail">
      <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
      <div class="rail-track" tabindex="0" aria-label="<?= e($c['label']) ?>">
        <?php foreach ($b['items'] as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish, 'style' => 'std']) ?><?php endforeach; ?>
      </div>
      <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
    </div>
    <p class="ru-more"><a href="<?= e($link) ?>">See All <?= e($c['label']) ?> <?= icon('arrow-right', 14) ?></a></p>
  <?php else: ?>
    <div class="ru-empty">
      <span class="ru-empty-ic" aria-hidden="true"><?= icon($c['icon'], 28) ?></span>
      <div><strong>No refurbished <?= e(strtolower($c['short'])) ?> listed right now.</strong>
        <p>Every refurbished item we list shows its condition grade and the checks done on it. Tell us what you are looking for and we will let you know when a matching unit arrives.</p></div>
      <a class="btn btn-ghost btn-sm" href="/contact?type=availability">Ask for a refurbished unit</a>
    </div>
  <?php endif; ?>
</section>
