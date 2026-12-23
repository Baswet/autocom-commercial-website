<?php
/**
 * Cameras & Drones: keeps the film-strip concept (sprocket holes round the featured panel) as a slow, elegant auto slideshow of
 * camera products that have their own photographs, then a horizontal row of supporting products. Products are read from the
 * catalogue; slides change every 4 s, pause on hover/focus and stay still under prefers-reduced-motion.
 * @var array $tree @var array $wish
 */
use App\Repositories\Catalog;
use App\Repositories\Products;

$named = ['canon-eos-2000d-dslr-with-ef-s-18-55mm-lens', 'dji-osmo-pocket-3-gimbal-camera', 'canon-rf-50mm-f-1-8-stm-lens', 'canon-eos-r50-mirrorless-camera-with-rf-s-18-45mm-lens', 'gopro-hero12-black-action-camera'];
$cat = Catalog::category('cameras-photography');
if (!$cat) {
    return;
}
$own = fn (array $p) => !empty($p['thumb']) && str_starts_with((string) $p['thumb'], 'uploads/');
$all = [];
foreach ($named as $s) {
    if (($p = Products::findPublic($s)) && shown_price($p) !== null) {
        $all[$p['id']] = $p;
    }
}
foreach (Products::rail(['categories' => Catalog::idsWithChildren((int) $cat['id']), 'priced' => true], 24) as $p) {
    $all[$p['id']] ??= $p;
}
$slides = array_slice(array_values(array_filter($all, $own)), 0, 5);
$slideIds = array_column($slides, 'id');
$rest = array_values(array_filter($all, fn ($p) => !in_array($p['id'], $slideIds, true) && !empty($p['thumb'])));
if (count($slides) < 2) {
    return;
}
$links = [['digital-cameras', 'Mirrorless & DSLR'], ['action-cameras-drones', 'Action Cameras & Drones'], ['lenses', 'Lenses'], ['tripods-gimbals-lighting', 'Tripods, Gimbals & Lighting']];
$card = fn (array $x) => \App\Core\View::partial('partials/product-card', ['p' => $x, 'wish' => $wish]);
?>
<section class="cms" aria-labelledby="cms-h">
  <header class="cms-head">
    <div class="cms-titles"><p class="cms-kicker">Cameras &amp; Drones</p><h2 id="cms-h">Capture Every Moment</h2></div>
    <ul class="cms-links" aria-label="Cameras and drones categories"><?php foreach ($links as [$s, $l]): ?><li><a href="/category/<?= e($s) ?>"><?= e($l) ?></a></li><?php endforeach; ?></ul>
    <a class="cms-all" href="/category/cameras-photography">See all <?= icon('arrow-right', 14) ?></a>
  </header>
  <div class="cms-body">
    <div class="cms-film" data-film="4000" aria-roledescription="carousel" aria-label="Featured cameras">
      <span class="cms-holes cms-holes-t" aria-hidden="true"></span>
      <div class="cms-frames">
        <?php foreach ($slides as $i => $p): $d = deal_info($p); ?>
          <a class="cms-frame<?= $i ? '' : ' is-on' ?>" href="/product/<?= e($p['slug']) ?>"<?= $i ? ' aria-hidden="true" tabindex="-1"' : '' ?>>
            <span class="cms-img"><img src="/<?= e(Products::largePhoto($p) ?: $p['thumb']) ?>" alt="<?= e($p['name']) ?>" width="600" height="600" loading="lazy" decoding="async"></span>
            <span class="cms-copy">
              <?php if (!empty($p['brand'])): ?><span class="cms-brand"><?= e($p['brand']) ?></span><?php endif; ?>
              <strong><?= e($p['name']) ?></strong>
              <b><?= e(format_kes(shown_price($p))) ?><?php if ($d): ?> <s><?= e(format_kes($d['was'])) ?></s> <em>-<?= (int) $d['off'] ?>%</em><?php endif; ?></b>
              <em class="cms-go">View product <?= icon('arrow-right', 14) ?></em>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
      <span class="cms-holes cms-holes-b" aria-hidden="true"></span>
      <div class="cms-thumbs" role="group" aria-label="Choose camera">
        <?php foreach ($slides as $i => $p): ?><button type="button" aria-label="<?= e($p['name']) ?>"<?= $i ? '' : ' aria-current="true"' ?>><img src="/<?= e($p['thumb']) ?>" alt="" width="64" height="64" loading="lazy"></button><?php endforeach; ?>
      </div>
    </div>
    <?php if ($rest): ?>
    <div class="rail-body cms-rail">
      <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
      <div class="rail-track" tabindex="0" aria-label="Cameras and drones products"><?php foreach (array_slice($rest, 0, 12) as $x): ?><?= $card($x) ?><?php endforeach; ?></div>
      <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
    </div>
    <?php endif; ?>
  </div>
</section>
