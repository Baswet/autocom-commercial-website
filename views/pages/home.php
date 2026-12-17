<?php
$wish = \App\Core\Customer::wishlistIds();
$deptUrl = fn ($d) => $d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug'];
$wa = whatsapp_link('Hello AutoCom, I would like to order:');
?>
<div class="wrap home">
  <section class="hero-grid" aria-label="Highlights">
    <nav class="dept-side" aria-label="Shop by department">
      <ul>
        <?php foreach ($tree as $d): ?>
          <li><a href="<?= e($deptUrl($d)) ?>"><?= icon($d['icon'] ?: 'grid', 18) ?><span><?= e($d['name']) ?></span></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="carousel" data-carousel aria-roledescription="carousel" aria-label="Featured">
      <div class="carousel-track">
        <?php foreach ($slides ?: [['headline' => 'Technology for work, study and play', 'body' => 'Laptops, gaming, phones, networking and more — order online and collect at our Nakuru shop.', 'primary_label' => 'Shop now', 'primary_url' => '/categories', 'theme' => 'blue', 'image_path' => null, 'eyebrow' => brand_name()]] as $i => $s): ?>
          <article class="slide slide-<?= e($s['theme'] ?? 'blue') ?>" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= max(1, count($slides)) ?>"<?= $i ? ' hidden' : '' ?>>
            <?php if (!empty($s['image_path'])): ?><img class="slide-img" src="/<?= e($s['image_path']) ?>" alt="<?= e($s['image_alt'] ?? '') ?>" width="1200" height="600"<?= $i ? ' loading="lazy"' : ' fetchpriority="high"' ?>><?php endif; ?>
            <div class="slide-copy">
              <?php if (!empty($s['eyebrow'])): ?><p class="slide-eyebrow"><?= e($s['eyebrow']) ?></p><?php endif; ?>
              <h2 class="slide-h"><?= e($s['headline']) ?></h2>
              <?php if (!empty($s['body'])): ?><p class="slide-body"><?= e($s['body']) ?></p><?php endif; ?>
              <p class="slide-actions">
                <?php if (!empty($s['primary_url'])): ?><a class="btn btn-accent" href="<?= e($s['primary_url']) ?>"><?= e($s['primary_label'] ?: 'Shop now') ?></a><?php endif; ?>
                <?php if (!empty($s['secondary_url'])): ?><a class="btn btn-ghost-light" href="<?= e($s['secondary_url']) ?>"><?= e($s['secondary_label'] ?: 'Learn more') ?></a><?php endif; ?>
              </p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if (count($slides) > 1): ?>
        <button class="car-btn car-prev" type="button" aria-label="Previous slide"><?= icon('chevron-left', 22) ?></button>
        <button class="car-btn car-next" type="button" aria-label="Next slide"><?= icon('chevron-right', 22) ?></button>
        <div class="car-dots" role="group" aria-label="Choose slide"><?php foreach ($slides as $i => $s): ?><button type="button" aria-label="Slide <?= $i + 1 ?>"<?= $i ? '' : ' aria-current="true"' ?>></button><?php endforeach; ?></div>
      <?php endif; ?>
    </div>

    <div class="side-tiles">
      <div class="help-tile">
        <p class="help-tile-h"><?= icon('phone', 18) ?> Order by phone</p>
        <?php if (biz('phone')): ?><p><a href="<?= e(tel_link(biz('phone'))) ?>"><strong><?= e(biz('phone')) ?></strong></a></p><?php endif; ?>
        <?php if ($wa): ?><p><a class="btn btn-wa btn-sm btn-block" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?> WhatsApp us</a></p><?php endif; ?>
        <hr>
        <p class="help-tile-h"><?= icon('store', 18) ?> Collect in Nakuru</p>
        <p class="muted small"><?= e(biz('address_line') ?: 'Our Nakuru shop') ?></p>
        <hr>
        <p class="help-tile-h"><?= icon('tool', 18) ?> Repairs &amp; warranty</p>
        <p><a href="/warranty" class="small">Book a repair →</a></p>
      </div>
      <?php foreach ($sideTiles as $t): ?>
        <a class="side-tile slide-<?= e($t['theme'] ?? 'blue') ?>" href="<?= e($t['primary_url'] ?: '/shop') ?>">
          <?php if ($t['image_path']): ?><img src="/<?= e($t['image_path']) ?>" alt="" width="400" height="220" loading="lazy"><?php endif; ?>
          <span><strong><?= e($t['headline']) ?></strong><?php if ($t['body']): ?><small><?= e($t['body']) ?></small><?php endif; ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <ul class="usp" aria-label="Why shop with us">
    <li><?= icon('store', 22) ?><span><strong>Real shop in Nakuru</strong><small>Visit, test and collect</small></span></li>
    <li><?= icon('check', 22) ?><span><strong>Order now, pay later</strong><small>We confirm price and stock first</small></span></li>
    <li><?= icon('truck', 22) ?><span><strong>Collection or delivery</strong><small>Pay on collection or delivery</small></span></li>
    <li><?= icon('tool', 22) ?><span><strong>Repairs &amp; support</strong><small>Warranty and service requests</small></span></li>
  </ul>

  <section class="cat-tiles" aria-labelledby="cat-h">
    <header class="rail-head"><h2 id="cat-h">Shop by category</h2><a class="see-all" href="/categories">All categories <?= icon('chevron-right', 16) ?></a></header>
    <ul>
      <?php foreach ($tree as $d): ?>
        <li><a href="<?= e($deptUrl($d)) ?>" class="<?= $d['slug'] === 'gaming' ? 'is-gaming' : '' ?>"><span class="cat-ic"><?= icon($d['icon'] ?: 'grid', 28) ?></span><span><?= e($d['name']) ?></span></a></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <?php if ($deals): ?>
    <?= \App\Core\View::partial('partials/rail', ['title' => 'Flash deals', 'icon' => 'bolt', 'items' => $deals, 'link' => '/deals', 'theme' => 'deal', 'wish' => $wish,
        'extra' => !empty($promotions[0]['ends_at']) ? '<p class="countdown" data-ends="' . e(date('c', strtotime($promotions[0]['ends_at']))) . '">Time left: <b>--</b></p>' : '']) ?>
  <?php endif; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Top picks', 'sub' => 'Popular with our customers', 'icon' => 'star', 'items' => $featured, 'link' => '/deals', 'theme' => 'brand', 'wish' => $wish]) ?>

  <?php foreach ($strips as $i => $s): if ($i >= 2) break; ?>
    <a class="strip slide-<?= e($s['theme'] ?? 'blue') ?>" href="<?= e($s['primary_url'] ?: '/shop') ?>">
      <?php if ($s['image_path']): ?><img src="/<?= e($s['image_path']) ?>" alt="" width="1200" height="200" loading="lazy"><?php endif; ?>
      <span class="strip-copy"><?php if ($s['eyebrow']): ?><small><?= e($s['eyebrow']) ?></small><?php endif; ?><strong><?= e($s['headline']) ?></strong><?php if ($s['body']): ?><span><?= e($s['body']) ?></span><?php endif; ?></span>
      <span class="btn btn-accent btn-sm"><?= e($s['primary_label'] ?: 'Shop now') ?></span>
    </a>
  <?php endforeach; ?>

  <?php if ($inShop): ?>
    <?= \App\Core\View::partial('partials/rail', ['title' => 'On our shelves now', 'sub' => 'Confirmed stock at the Nakuru shop', 'icon' => 'store', 'items' => $inShop, 'link' => null, 'theme' => 'mint', 'wish' => $wish]) ?>
  <?php endif; ?>

  <?php foreach ($sections as $i => [$key, $title, $sub, $link, $theme, $items]): ?>
    <?= \App\Core\View::partial('partials/rail', compact('title', 'sub', 'link', 'theme', 'items', 'wish')) ?>
    <?php if ($i === 3 && isset($strips[2])): $s = $strips[2]; ?>
      <a class="strip slide-<?= e($s['theme'] ?? 'blue') ?>" href="<?= e($s['primary_url'] ?: '/shop') ?>">
        <?php if ($s['image_path']): ?><img src="/<?= e($s['image_path']) ?>" alt="" width="1200" height="200" loading="lazy"><?php endif; ?>
        <span class="strip-copy"><strong><?= e($s['headline']) ?></strong><?php if ($s['body']): ?><span><?= e($s['body']) ?></span><?php endif; ?></span>
        <span class="btn btn-accent btn-sm"><?= e($s['primary_label'] ?: 'Shop now') ?></span>
      </a>
    <?php endif; ?>
  <?php endforeach; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'New arrivals', 'icon' => 'sparkle', 'items' => $newArrivals, 'link' => '/new-arrivals', 'theme' => 'plain', 'wish' => $wish]) ?>

  <?php if ($brands): ?>
  <section class="brand-wall" aria-labelledby="brand-h">
    <header class="rail-head"><h2 id="brand-h">Shop by brand</h2></header>
    <ul><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><?= e($b['brand']) ?><small><?= (int) $b['n'] ?> items</small></a></li><?php endforeach; ?></ul>
  </section>
  <?php endif; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Recently viewed', 'items' => $recent, 'link' => null, 'theme' => 'plain', 'wish' => $wish]) ?>

  <section class="home-about">
    <div>
      <h2>About <?= e(brand_name()) ?></h2>
      <p><?= e(brand_name()) ?> is a computer and electronics shop<?= biz('address_line') ? ' at ' . e(biz('address_line')) : '' ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?>. Browse the catalogue, add what you need to your cart and send your order. We call you to confirm price, availability and how you want to collect or receive it — nothing is charged online.</p>
      <p><a class="btn btn-primary" href="/support#ordering">How ordering works</a> <a class="btn btn-ghost" href="/about">About us</a></p>
    </div>
  </section>
</div>
