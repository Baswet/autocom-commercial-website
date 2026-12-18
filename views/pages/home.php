<?php
$wish = \App\Core\Customer::wishlistIds();
$deptUrl = fn ($d) => $d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug'];
$wa = whatsapp_link('Hello AutoCom, I would like to order:');
$ad = fn (array $b, string $as) => \App\Core\View::partial('partials/ad', ['b' => $b, 'as' => $as]);
// Adverts placed between the homepage rails (index = after that rail), so no two adverts sit together.
$pa = [];
foreach ($productAds as $x) { $pa[$x['key']] = $x; }
$pair = fn (string ...$k) => '<div class="ad-prods">' . implode('', array_map(fn ($key) => isset($pa[$key]) ? $ad($pa[$key], 'product') : '', $k)) . '</div>';
$stripAd = fn (string $key) => ($s = \App\Repositories\Banners::strip($key)) ? $ad($s, 'strip') : '';
$between = array_filter([1 => $pair('x-phone', 'x-gaming'), 3 => $stripAd('p-network'), 5 => $pair('x-laptop', 'x-audio'), 7 => $stripAd('p-creator'), 9 => $stripAd('p-power'), 11 => isset($pa['x-acc']) ? $ad($pa['x-acc'], 'product') : '', 13 => $stripAd('p-business')]);
$tile = fn (array $p, string $size = 'sm') => \App\Core\View::partial('partials/tile', ['p' => $p, 'size' => $size]);
?>
<div class="wrap home">
  <div class="hero-row">
  <section class="carousel hero-x" data-carousel aria-roledescription="carousel" aria-label="Featured campaigns" tabindex="0">
    <div class="carousel-track">
      <?php foreach ($heroAds as $i => $h): ?>
        <?= \App\Core\View::partial('partials/ad', ['b' => $h, 'as' => 'hero', 'first' => $i === 0, 'label' => ($i + 1) . ' of ' . count($heroAds) . ': ' . $h['title']]) ?>
      <?php endforeach; ?>
    </div>
    <?php if (count($heroAds) > 1): ?>
      <button class="car-btn car-prev" type="button" aria-label="Previous slide"><?= icon('chevron-left', 22) ?></button>
      <button class="car-btn car-next" type="button" aria-label="Next slide"><?= icon('chevron-right', 22) ?></button>
      <div class="car-dots" role="group" aria-label="Choose slide"><?php foreach ($heroAds as $i => $h): ?><button type="button" aria-label="Slide <?= $i + 1 ?>: <?= e($h['title']) ?>"<?= $i ? '' : ' aria-current="true"' ?>></button><?php endforeach; ?></div>
      <span class="car-progress" aria-hidden="true"></span>
    <?php endif; ?>
  </section>
  <aside class="hero-side" aria-label="Quick help">
    <a class="hs-card hs-wa fx-sweep" href="<?= e($wa ?: '/contact') ?>"<?= $wa ? ' target="_blank" rel="noopener"' : '' ?>>
      <span class="hs-ic"><?= icon('whatsapp', 26) ?></span>
      <strong>Order on WhatsApp</strong>
      <small><?= e(biz('whatsapp_number') ?: 'Chat with our team') ?></small>
    </a>
    <a class="hs-card hs-fix" href="/warranty">
      <span class="hs-ic"><?= icon('tool', 26) ?></span>
      <strong>Repairs &amp; warranty</strong>
      <small>Laptops, desktops &amp; printers</small>
    </a>
    <a class="hs-card hs-deal" href="/deals">
      <span class="hs-ic"><?= icon('bolt', 26) ?></span>
      <strong>Deals &amp; offers</strong>
      <small>Current promotions</small>
    </a>
  </aside>
  </div>

  <ul class="usp" aria-label="Why shop with us">
    <li><?= icon('store', 22) ?><span><strong>Real shop in Nakuru</strong><small>Visit, test and collect</small></span></li>
    <li><?= icon('check', 22) ?><span><strong>Order now, pay later</strong><small>Pay on collection or delivery</small></span></li>
    <li><?= icon('truck', 22) ?><span><strong>Collection or delivery</strong><small>Nakuru shop or to your door</small></span></li>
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

  <section class="ad-cats" aria-labelledby="dept-ads-h">
    <header class="ad-cats-head"><h2 id="dept-ads-h">Explore Our Departments</h2><a class="see-all" href="/categories">All categories <?= icon('arrow-right', 16) ?></a></header>
    <div class="ad-cats-grid"><?php foreach ($catAds as $c): ?><?= $ad($c, 'category') ?><?php endforeach; ?></div>
  </section>

  <?php if (count($spotlight) >= 3): ?>
  <section class="spot full-bleed" aria-labelledby="spot-h">
    <div class="wrap spot-in">
      <header class="spot-head">
        <span class="sec-kicker">AutoCom Spotlight</span>
        <h2 id="spot-h">The tech everyone is asking about</h2>
        <p>Flagship phones, consoles and laptops — one tap from the full details.</p>
        <a class="btn btn-glass" href="/new-arrivals">See what’s new <?= icon('arrow-right', 16) ?></a>
      </header>
      <div class="spot-main fx-edge"><?= $tile($spotlight[0], 'lg') ?></div>
      <div class="spot-grid"><?php foreach (array_slice($spotlight, 1) as $p): ?><?= $tile($p) ?><?php endforeach; ?></div>
    </div>
  </section>
  <?php endif; ?>

  <?php if (count($workSet) >= 2 && count($createSet) >= 2): ?>
  <section class="split" aria-label="Work and create">
    <div class="split-half split-work">
      <header><span class="sec-kicker">Work &amp; study</span><h2>Laptops built for the daily grind</h2><a href="/category/computing">Shop computers <?= icon('arrow-right', 16) ?></a></header>
      <div class="split-grid"><?php foreach ($workSet as $p): ?><?= $tile($p) ?><?php endforeach; ?></div>
    </div>
    <div class="split-half split-create">
      <header><span class="sec-kicker">Create &amp; capture</span><h2>Cameras, drones &amp; creator kit</h2><a href="/category/cameras-photography">Shop cameras <?= icon('arrow-right', 16) ?></a></header>
      <div class="split-grid"><?php foreach ($createSet as $p): ?><?= $tile($p) ?><?php endforeach; ?></div>
    </div>
  </section>
  <?php endif; ?>


  <?php foreach ($sections as $i => [$key, $title, $sub, $link, $theme, $items]): ?>
    <?= \App\Core\View::partial('partials/rail', compact('title', 'sub', 'link', 'theme', 'items', 'wish')) ?>
    <?php if (isset($between[$i])): ?><?= $between[$i] ?><?php endif; ?>
    <?php if ($i === 1 && count($gamingSet) >= 5): ?>
      <section class="gz full-bleed" aria-labelledby="gz-h">
        <div class="wrap gz-in">
          <header class="gz-head">
            <span class="sec-kicker">Gaming Zone</span>
            <h2 id="gz-h">Level up your setup</h2>
            <p>Consoles, RTX laptops, controllers and headsets.</p>
            <a class="btn btn-neon" href="/gaming">Enter the Gaming Zone <?= icon('arrow-right', 16) ?></a>
          </header>
          <div class="gz-grid">
            <div class="gz-big fx-edge"><?= $tile($gamingSet[0], 'lg') ?></div>
            <?php foreach (array_slice($gamingSet, 1) as $p): ?><?= $tile($p) ?><?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>
    <?php if ($i === 4 && count($valueSet) >= 6): ?>
      <section class="value" aria-labelledby="value-h">
        <header class="sec-head"><div><span class="sec-kicker">Smart buys</span><h2 id="value-h">Great tech under KSh 10,000</h2></div><a class="see-all" href="/shop?max=10000&amp;sort=price_asc">See all <?= icon('arrow-right', 16) ?></a></header>
        <div class="value-grid"><?php foreach ($valueSet as $p): ?><?= $tile($p) ?><?php endforeach; ?></div>
      </section>
    <?php endif; ?>
  <?php endforeach; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'New Arrivals', 'items' => $newArrivals, 'link' => '/new-arrivals', 'theme' => 'warm', 'wish' => $wish]) ?>

  <?php if ($brands): ?>
  <section class="brand-wall bw-glass" aria-labelledby="brand-h">
    <header class="sec-head"><div><span class="sec-kicker">Featured brands</span><h2 id="brand-h">Shop by brand</h2></div></header>
    <ul><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><span><?= e($b['brand']) ?></span><small><?= (int) $b['n'] ?> items</small></a></li><?php endforeach; ?></ul>
  </section>
  <?php endif; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Pick Up Where You Left Off', 'items' => $recent, 'link' => null, 'theme' => 'warm', 'wish' => $wish]) ?>

  <section class="edit" aria-labelledby="edit-h">
    <?php if ($shopPhoto): ?><figure class="edit-photo"><img src="/<?= e($shopPhoto['image_path']) ?>" alt="<?= e($shopPhoto['image_alt']) ?>" width="1400" height="800" loading="lazy"><figcaption>Inside the AutoCom shop<?= biz('address_line') ? ', ' . e(biz('address_line')) : '' ?></figcaption></figure><?php endif; ?>
    <div class="edit-copy">
      <span class="sec-kicker">About <?= e(brand_name()) ?></span>
      <h2 id="edit-h">A real shop behind every order</h2>
      <p><?= e(brand_name()) ?> is a computer and electronics shop<?= biz('address_line') ? ' at ' . e(biz('address_line')) : '' ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?>. Browse the catalogue, add what you need to your cart and send your order. We call you to confirm, then you collect from the shop or have it delivered — and pay only then.</p>
      <ul class="edit-facts">
        <?php if (biz('opening_hours')): ?><li><?= icon('clock', 18) ?> <span><?= nl2br(e(biz('opening_hours'))) ?></span></li><?php endif; ?>
        <?php if (biz('landmark')): ?><li><?= icon('pin', 18) ?> <span><?= e(biz('landmark')) ?></span></li><?php endif; ?>
        <li><?= icon('tool', 18) ?> <span>Service, repair &amp; maintenance</span></li>
      </ul>
      <p><a class="btn btn-primary" href="/support#ordering">How ordering works</a> <a class="btn btn-ghost" href="/about">About us</a></p>
    </div>
  </section>
</div>
