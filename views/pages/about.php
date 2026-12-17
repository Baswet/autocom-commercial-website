<?php
$about = biz('about_text');
$policies = array_filter(['Warranty' => 'warranty_policy', 'Returns & exchanges' => 'returns_policy', 'Delivery' => 'delivery_policy', 'Payment methods' => 'payment_methods'], fn ($k) => biz($k));
?>
<div class="container">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => [['Home', '/'], ['About & support', null]]]) ?>
  <div class="about-hero">
    <div>
      <p class="eyebrow"><?= icon('sparkle', 14) ?> About us</p>
      <h1>About <?= e(brand_name()) ?></h1>
      <?php if ($about): ?>
        <div class="prose"><?php foreach (preg_split('/\R{2,}/', $about) as $para): ?><p><?= nl2br(e($para)) ?></p><?php endforeach; ?></div>
        <?php if (biz_unverified('about_text')): ?><p class="tiny"><span class="tag-unverified">Draft text — awaiting owner approval</span></p><?php endif; ?>
      <?php else: ?>
        <p class="lede">Computers, electronics and accessories for work, learning and everyday life.</p>
      <?php endif; ?>
      <div class="hero-actions"><a class="btn btn-primary" href="/shop">Browse products</a><a class="btn btn-ghost" href="/contact">Contact us</a></div>
    </div>
    <figure class="about-photo">
      <img src="<?= e(asset('img/about-store.webp')) ?>" alt="Shelves of computer accessories, headsets, mice and networking equipment inside the shop" width="980" height="735" loading="lazy">
      <?php if (!is_prod()): ?><figcaption class="tiny"><span class="tag-unverified">Photo from AutoCom’s Facebook page — owner permission pending</span></figcaption><?php endif; ?>
    </figure>
  </div>

  <?php if ($policies): ?>
  <section class="section" id="policies" aria-labelledby="pol-h">
    <h2 id="pol-h">Warranty, returns &amp; delivery</h2>
    <div class="policy-grid">
      <?php foreach ($policies as $label => $key): ?>
        <div class="card"><h3><?= e($label) ?></h3><p><?= biz_html($key, true) ?></p></div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <section class="section" aria-labelledby="visit-h"><?= \App\Core\View::partial('partials/visit-panel') ?></section>
</div>
