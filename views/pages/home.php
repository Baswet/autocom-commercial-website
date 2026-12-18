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
?>
<div class="wrap home">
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


  <?php foreach ($sections as $i => [$key, $title, $sub, $link, $theme, $items]): ?>
    <?= \App\Core\View::partial('partials/rail', compact('title', 'link', 'theme', 'items', 'wish')) ?>
    <?php if (isset($between[$i])): ?><?= $between[$i] ?><?php endif; ?>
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
      <p><?= e(brand_name()) ?> is a computer and electronics shop<?= biz('address_line') ? ' at ' . e(biz('address_line')) : '' ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?>. Browse the catalogue, add what you need to your cart and send your order. We call you to confirm your order and how you want to collect or receive it — nothing is charged online.</p>
      <p><a class="btn btn-primary" href="/support#ordering">How ordering works</a> <?php if ($wa): ?><a class="btn btn-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?> WhatsApp us</a><?php endif; ?></p>
    </div>
  </section>
</div>
