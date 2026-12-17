<?php
$slides = $slides ?: [[
    'eyebrow' => 'Explore technology', 'headline' => 'Technology That Moves You Forward.',
    'body' => 'Explore computers, electronics and accessories for work, learning and everyday life.',
    'primary_label' => 'Explore Products', 'primary_url' => '/shop', 'secondary_label' => 'Contact AutoCom', 'secondary_url' => '/contact',
    'image_path' => null, 'image_alt' => '',
]];
$multi = count($slides) > 1;
?>
<section class="container hero-wrap" aria-roledescription="<?= $multi ? 'carousel' : '' ?>" aria-label="Featured">
  <div class="hero" data-carousel<?= $multi ? ' data-interval="7000"' : '' ?>>
    <?php foreach ($slides as $i => $s): ?>
      <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>" id="slide-<?= $i ?>" <?= $multi ? 'role="group" aria-roledescription="slide" aria-label="' . ($i + 1) . ' of ' . count($slides) . '"' : '' ?><?= $i ? ' hidden' : '' ?>>
        <div class="hero-copy">
          <?php if (!empty($s['eyebrow'])): ?><p class="eyebrow"><?= icon('sparkle', 14) ?> <?= e($s['eyebrow']) ?></p><?php endif; ?>
          <?= $i === 0 ? '<h1 class="hero-title">' : '<h2 class="hero-title">' ?><?= e($s['headline']) ?><?= $i === 0 ? '</h1>' : '</h2>' ?>
          <?php if (!empty($s['body'])): ?><p class="hero-text"><?= e($s['body']) ?></p><?php endif; ?>
          <div class="hero-actions">
            <?php if (!empty($s['primary_label'])): ?><a class="btn btn-primary" href="<?= e($s['primary_url'] ?: '/shop') ?>"><?= e($s['primary_label']) ?> <?= icon('arrow-right', 18) ?></a><?php endif; ?>
            <?php if (!empty($s['secondary_label'])): ?><a class="btn btn-ghost" href="<?= e($s['secondary_url'] ?: '/contact') ?>"><?= e($s['secondary_label']) ?></a><?php endif; ?>
          </div>
        </div>
        <div class="hero-visual">
          <?php if (!empty($s['image_path'])): ?>
            <img src="/<?= e($s['image_path']) ?>" alt="<?= e($s['image_alt'] ?? '') ?>" width="1400" height="1050" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
          <?php else: ?>
            <img src="<?= e(asset('img/hero-devices.svg')) ?>" alt="" width="640" height="480" fetchpriority="high">
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if ($multi): ?>
      <div class="hero-controls">
        <button type="button" class="icon-btn hero-prev" aria-label="Previous slide"><?= icon('chevron-left', 18) ?></button>
        <div class="hero-dots" role="tablist" aria-label="Choose slide">
          <?php foreach ($slides as $i => $s): ?><button type="button" role="tab" class="dot<?= $i === 0 ? ' is-active' : '' ?>" aria-controls="slide-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" aria-label="Slide <?= $i + 1 ?>"></button><?php endforeach; ?>
        </div>
        <button type="button" class="icon-btn hero-next" aria-label="Next slide"><?= icon('chevron-right', 18) ?></button>
        <button type="button" class="icon-btn hero-pause" aria-label="Pause slideshow" aria-pressed="false"><span aria-hidden="true">❚❚</span></button>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if ($highlights): ?>
<section class="container highlights" aria-label="Why customers choose us">
  <ul>
    <?php $hIcons = ['shield', 'chat', 'tool', 'truck']; foreach ($highlights as $i => $h): ?>
      <li><?= icon($hIcons[$i % 4], 22) ?><span><?= e($h) ?></span></li>
    <?php endforeach; ?>
  </ul>
  <?php if (biz_unverified('trust_highlights')): ?><p class="tiny center"><span class="tag-unverified">Unverified highlights — hidden on live site until confirmed</span></p><?php endif; ?>
</section>
<?php endif; ?>

<?php if ($categories): ?>
<section class="container section" id="categories" aria-labelledby="cat-h">
  <div class="section-head">
    <h2 id="cat-h">Shop by category</h2>
    <a class="link-arrow" href="/shop">View all <?= icon('arrow-right', 16) ?></a>
  </div>
  <ul class="category-row">
    <?php foreach ($categories as $c): ?>
      <li>
        <a class="category-card" href="/category/<?= e($c['slug']) ?>">
          <span class="category-media">
            <?php if (!empty($c['image_path'])): ?>
              <img src="/<?= e($c['image_path']) ?>" alt="" width="640" height="480" loading="lazy" decoding="async">
            <?php else: ?>
              <span class="placeholder-art"><?= icon($c['icon'] ?: 'grid', 44) ?></span>
            <?php endif; ?>
          </span>
          <span class="category-name"><?= e($c['name']) ?></span>
          <span class="category-count"><?= $c['product_count'] ? $c['product_count'] . ' product' . ($c['product_count'] === 1 ? '' : 's') : 'Ask us' ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<?php if ($newArrivals): ?>
<section class="container section" aria-labelledby="new-h">
  <div class="section-head">
    <h2 id="new-h">New arrivals</h2>
    <a class="link-arrow" href="/new-arrivals">See all <?= icon('arrow-right', 16) ?></a>
  </div>
  <div class="product-grid">
    <?php foreach ($newArrivals as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p]) ?><?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($featured): ?>
<section class="container section" aria-labelledby="feat-h">
  <div class="section-head">
    <h2 id="feat-h">Featured products</h2>
    <a class="link-arrow" href="/shop">Browse the shop <?= icon('arrow-right', 16) ?></a>
  </div>
  <div class="product-grid">
    <?php foreach (array_slice($featured, 0, 4) as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p]) ?><?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($promotions && $offers): $promo = $promotions[0]; ?>
<section class="container section" aria-labelledby="promo-h">
  <div class="promo-band">
    <div>
      <p class="eyebrow"><?= icon('tag', 14) ?> Current offer</p>
      <h2 id="promo-h"><?= e($promo['title']) ?></h2>
      <?php if ($promo['description']): ?><p><?= e($promo['description']) ?></p><?php endif; ?>
      <?php if ($promo['ends_at']): ?><p class="tiny">Ends <?= e(date('j M Y', strtotime($promo['ends_at']))) ?>. While stocks last.</p><?php endif; ?>
      <a class="btn btn-primary" href="/offers">View offers <?= icon('arrow-right', 18) ?></a>
    </div>
    <div class="product-grid product-grid-2">
      <?php foreach (array_slice($offers, 0, 2) as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p]) ?><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($whyShop): ?>
<section class="container section" aria-labelledby="why-h">
  <div class="section-head"><h2 id="why-h">Why shop with <?= e(brand_name()) ?></h2></div>
  <ul class="why-grid">
    <?php foreach (array_slice($whyShop, 0, 4) as [$t, $d]): ?>
      <li><h3><?= e($t) ?></h3><?php if ($d): ?><p><?= e($d) ?></p><?php endif; ?></li>
    <?php endforeach; ?>
  </ul>
  <?php if (biz_unverified('why_shop')): ?><p class="tiny"><span class="tag-unverified">Unverified — hidden on live site until confirmed</span></p><?php endif; ?>
</section>
<?php endif; ?>

<section class="container section" aria-labelledby="visit-h">
  <?= \App\Core\View::partial('partials/visit-panel') ?>
</section>
