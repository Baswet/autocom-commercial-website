<?php
/** Refurbished Universe landing page. Everything shown comes from products staff have marked as Refurbished. */
$wish = \App\Core\Customer::wishlistIds();
?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>

  <section class="ru-land-hero" aria-labelledby="rlh">
    <div class="rlh-copy">
      <p class="ru-kicker"><?= icon('recycle', 16) ?> AutoCom</p>
      <h1 id="rlh">Refurbished Universe</h1>
      <p class="rlh-tag">Great Technology. Smarter Prices.</p>
      <p class="rlh-text">Discover quality-checked laptops, smartphones and gaming devices at more accessible prices.</p>
      <p class="rlh-actions"><a class="ru-cta" href="#ru-depts">Shop Refurbished <?= icon('arrow-right', 16) ?></a></p>
      <p class="ru-grades" aria-label="Condition grades"><?php foreach (array_keys(refurb_grades()) as $g): ?><span class="grade grade-<?= e(strtolower($g)) ?>"><?= e($g) ?></span><?php endforeach; ?></p>
    </div>
    <div class="rlh-art" aria-hidden="true">
      <img class="rlh-a1" src="/assets/banners/cut/laptop.webp" alt="" width="600" height="400" loading="eager">
      <img class="rlh-a2" src="/assets/banners/cut/iphone-15-pro.webp" alt="" width="400" height="400" loading="eager">
      <img class="rlh-a3" src="/assets/banners/cut/dualsense.webp" alt="" width="400" height="300" loading="eager">
    </div>
  </section>

  <section class="ru-depts" id="ru-depts" aria-labelledby="rud-h">
    <h2 id="rud-h" class="ru-h2">Shop by department</h2>
    <ul class="rud-grid">
      <?php foreach ($blocks as $k => $b): ?>
        <li><a class="rud-tile rud-<?= e($k) ?>" href="/refurbished/<?= e($k) ?>">
          <span class="rud-ic"><?= icon($b['c']['icon'], 30) ?></span>
          <strong><?= e($b['c']['label']) ?></strong>
          <small><?= $b['total'] ? number_format($b['total']) . ' item' . ($b['total'] === 1 ? '' : 's') : 'Opening soon' ?></small>
          <span class="rud-go"><?= icon('arrow-right', 18) ?></span>
        </a></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <?php if ($featured): ?>
    <section class="td td-refurb" aria-labelledby="ruf-h">
      <header class="td-head">
        <div class="td-title"><span class="td-flame" aria-hidden="true"><?= icon('recycle', 22) ?></span><div><h2 id="ruf-h"><?= $featuredAreDeals ? 'Featured refurbished deals' : 'Featured refurbished picks' ?></h2><p class="td-msg">Condition grade shown on every item</p></div></div>
      </header>
      <div class="rail-body">
        <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
        <div class="rail-track" tabindex="0" aria-label="Featured refurbished products">
          <?php foreach ($featured as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish, 'style' => 'std']) ?><?php endforeach; ?>
        </div>
        <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
      </div>
    </section>
  <?php else: ?>
    <section class="ru-empty ru-empty-land" aria-label="Refurbished stock">
      <span class="ru-empty-ic" aria-hidden="true"><?= icon('recycle', 28) ?></span>
      <div><strong>Our first refurbished units are being prepared.</strong>
        <p>Refurbished laptops, phones and gaming devices appear here automatically as soon as our team lists them, each with its condition grade and the checks done on it.</p></div>
      <a class="btn btn-ghost btn-sm" href="/contact?type=availability">Ask for a refurbished unit</a>
    </section>
  <?php endif; ?>

  <?php if ($brands): ?>
    <?= \App\Core\View::partial('partials/brand-strip', ['brands' => array_map(fn ($b, $n) => ['brand' => $b, 'n' => $n], array_keys($brands), $brands), 'path' => '/refurbished/all', 'theme' => 'refurb', 'title' => 'Shop by brand']) ?>
  <?php endif; ?>

  <?php foreach ($blocks as $b): if (!$b['items']) continue; ?>
    <?= \App\Core\View::partial('partials/refurb-section', ['b' => $b, 'wish' => $wish]) ?>
  <?php endforeach; ?>

  <section class="ru-why" aria-labelledby="ruw-h">
    <h2 id="ruw-h" class="ru-h2">Why shop refurbished?</h2>
    <ul class="ruw-grid">
      <li><span class="ruw-ic ruw-c0"><?= icon('shield', 26) ?></span><strong>Quality checked</strong><p>Each unit is checked by our team before it is listed; the checks done are written on the product page.</p></li>
      <li><span class="ruw-ic ruw-c1"><?= icon('cash', 26) ?></span><strong>Better value</strong><p>Capable technology for less than buying the same model new.</p></li>
      <li><span class="ruw-ic ruw-c2"><?= icon('eye', 26) ?></span><strong>Clearly described condition</strong><p>A condition grade and notes on any cosmetic wear, so you know what you are getting.</p></li>
      <li><span class="ruw-ic ruw-c3"><?= icon('check', 26) ?></span><strong>Warranty where provided</strong><p>Where a unit carries a warranty, its length is shown. Where none is stated, we do not promise one.</p></li>
    </ul>
  </section>

  <section class="ru-grade-sec" aria-labelledby="rug-h">
    <h2 id="rug-h" class="ru-h2">Condition grades</h2>
    <ul class="rug-grid">
      <?php foreach (refurb_grades() as $g => $txt): ?><li class="rug-<?= e(strtolower($g)) ?>"><span class="grade grade-<?= e(strtolower($g)) ?>"><?= e($g) ?></span><p><?= e($txt) ?></p></li><?php endforeach; ?>
    </ul>
    <p class="gh-note">These are AutoCom's condition labels. Staff assign a grade only after checking the individual unit; ask us for photos of the exact item before you order.</p>
  </section>
</div>
