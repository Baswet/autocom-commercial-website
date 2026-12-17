<?php
$wish = \App\Core\Customer::wishlistIds();
$deptUrl = fn ($d) => $d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug'];
$wa = whatsapp_link('Hello AutoCom, I would like to order:');
$heroSlides = $slides ?: [['headline' => 'Technology for work, study and play', 'body' => 'Laptops, gaming, phones, networking and more — order online and collect at our Nakuru shop.', 'primary_label' => 'Shop now', 'primary_url' => '/categories', 'theme' => 'blue', 'image_path' => null, 'eyebrow' => brand_name()]];
?>
<div class="wrap home">
  <section class="carousel hero-wide" data-carousel aria-roledescription="carousel" aria-label="Featured">
    <div class="carousel-track">
      <?php foreach ($heroSlides as $i => $s): ?>
        <article class="slide slide-<?= e($s['theme'] ?? 'blue') ?><?= !empty($s['image_path']) ? ' has-img' : '' ?>" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= count($heroSlides) ?>"<?= $i ? ' hidden' : '' ?>>
          <?php if (!empty($s['image_path'])): ?><img class="slide-img" src="/<?= e($s['image_path']) ?>" alt="<?= e($s['image_alt'] ?? '') ?>" width="1600" height="600"<?= $i ? ' loading="lazy"' : ' fetchpriority="high"' ?>><?php endif; ?>
          <div class="slide-copy">
            <?php if (!empty($s['eyebrow'])): ?><p class="slide-eyebrow"><?= e($s['eyebrow']) ?></p><?php endif; ?>
            <h2 class="slide-h"><?= e($s['headline']) ?></h2>
            <?php if (!empty($s['body'])): ?><p class="slide-body"><?= e($s['body']) ?></p><?php endif; ?>
            <p class="slide-actions">
              <?php if (!empty($s['primary_url'])): ?><a class="btn btn-buy" href="<?= e($s['primary_url']) ?>"><?= e($s['primary_label'] ?: 'Shop now') ?> <?= icon('arrow-right', 18) ?></a><?php endif; ?>
              <?php if (!empty($s['secondary_url'])): ?><a class="btn btn-ghost-light" href="<?= e($s['secondary_url']) ?>"><?= e($s['secondary_label'] ?: 'Learn more') ?></a><?php endif; ?>
            </p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php if (count($heroSlides) > 1): ?>
      <button class="car-btn car-prev" type="button" aria-label="Previous slide"><?= icon('chevron-left', 22) ?></button>
      <button class="car-btn car-next" type="button" aria-label="Next slide"><?= icon('chevron-right', 22) ?></button>
      <div class="car-dots" role="group" aria-label="Choose slide"><?php foreach ($heroSlides as $i => $s): ?><button type="button" aria-label="Slide <?= $i + 1 ?>"<?= $i ? '' : ' aria-current="true"' ?>></button><?php endforeach; ?></div>
    <?php endif; ?>
  </section>

  <ul class="usp" aria-label="Why shop with us">
    <li><?= icon('store', 22) ?><span><strong>Real shop in Nakuru</strong><small>Visit, test and collect</small></span></li>
    <li><?= icon('check', 22) ?><span><strong>Order now, pay later</strong><small>We confirm price and stock first</small></span></li>
    <li><?= icon('truck', 22) ?><span><strong>Collection or delivery</strong><small>Pay on collection or delivery</small></span></li>
    <li><?= icon('whatsapp', 22) ?><span><strong>Order on WhatsApp</strong><small><?= e(biz('phone') ?: 'Chat with our team') ?></small></span></li>
  </ul>

  <section class="circles panel-mint" aria-labelledby="cat-h">
    <header class="rail-head"><div class="rail-title"><h2 id="cat-h">Shop by Category</h2></div><a class="see-all" href="/categories">See All <?= icon('arrow-right', 18) ?></a></header>
    <ul>
      <?php foreach ($tree as $d): ?>
        <li><a href="<?= e($deptUrl($d)) ?>">
          <span class="circle<?= empty($d['image_path']) ? ' circle-ic' : '' ?>"><?php if (!empty($d['image_path'])): ?><img src="/<?= e($d['image_path']) ?>" alt="" width="160" height="160" loading="lazy"><?php else: ?><?= icon($d['icon'] ?: 'grid', 44) ?><?php endif; ?></span>
          <span class="circle-l"><?= e($d['name']) ?></span>
        </a></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <?php if ($deals): ?>
    <?= \App\Core\View::partial('partials/rail', ['title' => 'Flash Sales | Live Now', 'items' => $deals, 'link' => '/deals', 'theme' => 'deal', 'wish' => $wish,
        'extra' => !empty($promotions[0]['ends_at']) ? '<p class="countdown" data-ends="' . e(date('c', strtotime($promotions[0]['ends_at']))) . '">' . icon('clock', 16) . ' <b>--</b></p>' : '']) ?>
  <?php endif; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Top Picks for You', 'items' => $featured, 'link' => '/deals', 'theme' => 'brand', 'wish' => $wish]) ?>

  <?php if ($sideTiles || $strips): ?>
  <section class="promo-tiles" aria-label="Promotions">
    <?php foreach (array_merge($sideTiles, array_slice($strips, 0, 2)) as $t): ?>
      <a class="promo-tile slide-<?= e($t['theme'] ?? 'blue') ?>" href="<?= e($t['primary_url'] ?: '/shop') ?>">
        <?php if ($t['image_path']): ?><img src="/<?= e($t['image_path']) ?>" alt="" width="600" height="300" loading="lazy"><?php endif; ?>
        <span><strong><?= e($t['headline']) ?></strong><?php if ($t['body']): ?><small><?= e($t['body']) ?></small><?php endif; ?><em><?= e($t['primary_label'] ?: 'Shop now') ?> <?= icon('arrow-right', 14) ?></em></span>
      </a>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <?php if ($inShop): ?>
    <?= \App\Core\View::partial('partials/rail', ['title' => 'On Our Shelves Now', 'sub' => 'Confirmed stock at the Nakuru shop', 'items' => $inShop, 'link' => null, 'theme' => 'mint', 'wish' => $wish]) ?>
  <?php endif; ?>

  <?php foreach ($sections as $i => [$key, $title, $sub, $link, $theme, $items]): ?>
    <?= \App\Core\View::partial('partials/rail', compact('title', 'link', 'theme', 'items', 'wish')) ?>
    <?php if ($i === 3 && isset($strips[2])): $s = $strips[2]; ?>
      <a class="strip slide-<?= e($s['theme'] ?? 'blue') ?>" href="<?= e($s['primary_url'] ?: '/shop') ?>">
        <?php if ($s['image_path']): ?><img src="/<?= e($s['image_path']) ?>" alt="" width="1200" height="200" loading="lazy"><?php endif; ?>
        <span class="strip-copy"><?php if ($s['eyebrow']): ?><small><?= e($s['eyebrow']) ?></small><?php endif; ?><strong><?= e($s['headline']) ?></strong><?php if ($s['body']): ?><span><?= e($s['body']) ?></span><?php endif; ?></span>
        <span class="btn btn-buy btn-sm"><?= e($s['primary_label'] ?: 'Shop now') ?></span>
      </a>
    <?php endif; ?>
  <?php endforeach; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'New Arrivals', 'items' => $newArrivals, 'link' => '/new-arrivals', 'theme' => 'warm', 'wish' => $wish]) ?>

  <?php if ($brands): ?>
  <section class="brand-wall" aria-labelledby="brand-h">
    <header class="rail-head"><div class="rail-title"><h2 id="brand-h">Shop by Brand</h2></div></header>
    <ul><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><span><?= e($b['brand']) ?></span><small><?= (int) $b['n'] ?> items</small></a></li><?php endforeach; ?></ul>
  </section>
  <?php endif; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Pick Up Where You Left Off', 'items' => $recent, 'link' => null, 'theme' => 'warm', 'wish' => $wish]) ?>

  <section class="home-about">
    <div>
      <h2>About <?= e(brand_name()) ?></h2>
      <p><?= e(brand_name()) ?> is a computer and electronics shop<?= biz('address_line') ? ' at ' . e(biz('address_line')) : '' ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?>. Browse the catalogue, add what you need to your cart and send your order. We call you to confirm price, availability and how you want to collect or receive it — nothing is charged online.</p>
      <p class="muted small">Prices marked “Indicative market price” are researched from other Kenyan retailers so you can compare; AutoCom’s own price is confirmed when we call you.</p>
      <p><a class="btn btn-primary" href="/support#ordering">How ordering works</a> <?php if ($wa): ?><a class="btn btn-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?> WhatsApp us</a><?php endif; ?></p>
    </div>
  </section>
</div>
