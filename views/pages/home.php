<?php
$wish = \App\Core\Customer::wishlistIds();
$deptUrl = fn ($d) => $d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug'];
$wa = whatsapp_link('Hello AutoCom, I would like to order:');
$ad = fn (array $b, string $as) => \App\Core\View::partial('partials/ad', ['b' => $b, 'as' => $as]);
$tile = fn (array $p, string $size = 'sm') => \App\Core\View::partial('partials/tile', ['p' => $p, 'size' => $size]);
$card = fn (array $p, string $style = 'std') => \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish, 'style' => $style]);
$cmp = fn (string $key) => \App\Core\View::partial('partials/campaign', ['c' => \App\Repositories\Campaigns::get($key)]);
$rail = fn (string $title, array $items, ?string $link, string $theme = 'plain', string $cardStyle = 'std', ?string $sub = null) => \App\Core\View::partial('partials/rail', ['title' => $title, 'items' => $items, 'link' => $link, 'theme' => $theme, 'wish' => $wish, 'card' => $cardStyle, 'sub' => $sub]);
$catAd = fn (string $slug) => ($b = \App\Repositories\Banners::categoryAd($slug)) ? $ad($b, 'category') : '';
$pa = [];
foreach ($productAds as $x) { $pa[$x['key']] = $x; }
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

  <?php if ($flash): $fe = $flashPromo['ends_at'] ?? null; $fd = deal_info($flash[0]); ?>
  <section class="flash" aria-labelledby="flash-h" data-reveal>
    <header class="flash-head fx-edge">
      <div class="flash-title-wrap">
        <span class="flash-bolt" aria-hidden="true"><?= icon('bolt', 22) ?></span>
        <h2 id="flash-h" class="flash-title">Flash Sales</h2>
        <span class="flash-sub"><?= e($fd['title'] ?? 'Limited time') ?><?php if ($fd && $fd['demo']): ?> <span class="tag tag-demo">Demo deal</span><?php endif; ?></span>
      </div>
      <?php if ($fe): ?><div class="flash-timer" data-ends="<?= e(date('c', strtotime($fe))) ?>" aria-label="Time left"><span><b data-d>--</b><small>days</small></span><span><b data-h>--</b><small>hrs</small></span><span><b data-m>--</b><small>min</small></span><span><b data-s>--</b><small>sec</small></span></div><?php endif; ?>
      <a class="flash-all" href="/deals">See all deals <?= icon('arrow-right', 16) ?></a>
    </header>
    <div class="flash-track" data-rail>
      <?php foreach ($flash as $p): ?><?= $card($p, 'retail') ?><?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <div class="ticker" aria-label="Store news">
    <div class="ticker-in">
      <?php for ($t = 0; $t < 2; $t++): ?><span<?= $t ? ' aria-hidden="true"' : '' ?>><b>New</b> Car electronics: dash cams, chargers, jump starters <i>&#9670;</i> <b>Order online</b> pay when you collect or on delivery <i>&#9670;</i> <b>Repairs</b> laptops, desktops &amp; printers at Highway Towers <i>&#9670;</i> <b>WhatsApp</b> <?= e(biz('phone') ?: 'Chat with us') ?> <i>&#9670;</i> </span><?php endfor; ?>
    </div>
  </div>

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

  <section class="mini-promos" aria-label="Quick links">
    <a class="mp mp-a" href="/category/car-electronics"><span class="mp-ic"><?= icon('car', 24) ?></span><span><strong>New: Car Electronics</strong><small>Dash cams, chargers &amp; more</small></span></a>
    <a class="mp mp-b" href="/warranty"><span class="mp-ic"><?= icon('tool', 24) ?></span><span><strong>Repairs &amp; servicing</strong><small>At our Nakuru shop</small></span></a>
    <a class="mp mp-c" href="/new-arrivals"><span class="mp-ic"><?= icon('sparkle', 24) ?></span><span><strong>Just arrived</strong><small>The latest additions</small></span></a>
  </section>

  <section class="rail-with-side" aria-label="Hot picks">
    <div class="rws-side"><?= $catAd('phones-tablets') ?></div>
    <div class="rws-main"><?= $rail('Hot Picks', $hot, '/shop', 'plain', 'float', 'Hand-picked by the AutoCom team') ?></div>
  </section>

  <?php if ($drops): ?>
  <section class="drops" aria-labelledby="drops-h" data-reveal>
    <div class="drop-board">
      <header class="board-head"><h2 id="drops-h"><?= icon('tag', 20) ?> Price drops</h2><a href="/shop?on_offer=1&amp;sort=discount">All price drops <?= icon('arrow-right', 14) ?></a></header>
      <ol class="board-rows">
        <?php foreach (array_slice($drops, 0, 6) as $p): $d = deal_info($p); ?>
          <li class="board-row"><a href="/product/<?= e($p['slug']) ?>">
            <span class="board-thumb"><?php if (!empty($p['thumb'])): ?><img src="/<?= e($p['thumb']) ?>" alt="" width="56" height="56" loading="lazy"><?php endif; ?></span>
            <span class="board-name"><?= e($p['name']) ?><?php if ($d['demo']): ?> <span class="tag tag-demo">Demo deal</span><?php endif; ?></span>
            <s><?= e(format_kes($d['was'])) ?></s><strong><?= e(format_kes($d['now'])) ?></strong><em>-<?= $d['off'] ?>%</em>
          </a></li>
        <?php endforeach; ?>
      </ol>
    </div>
    <div class="drops-grid">
      <header class="sec-head"><div><span class="sec-kicker">Today's deals</span><h2>Best offers right now</h2></div></header>
      <div class="drops-cards"><?php foreach (array_slice($drops, count($drops) > 6 ? 6 : 0, 3) as $p): ?><?= $card($p, 'retail') ?><?php endforeach; ?></div>
    </div>
  </section>
  <?php endif; ?>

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

  <?= $cmp('trails-phones') ?>
  <?= $rail('Smartphones & Tablets', $phones, '/category/phones-tablets', 'sky', 'std', 'iPhone, Galaxy, Pixel, Tecno, Infinix and iPad') ?>

  <?= $cmp('split-work-play') ?>

  <section class="rail-with-side rws-right" aria-label="Computers">
    <div class="rws-main"><?= $rail('Computers & Laptops', $computers, '/category/computing', 'plain', 'minimal', 'Business, student, Apple and desktop') ?></div>
    <div class="rws-side"><?= $catAd('computing') ?></div>
  </section>
  <?= $cmp('cover-laptops') ?>

  <?php if (count($gamingSet) >= 5): ?>
  <section class="gz full-bleed sep-angle" aria-labelledby="gz-h">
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

  <section class="ad-cats" aria-labelledby="dept-ads-h">
    <header class="ad-cats-head"><h2 id="dept-ads-h">Explore Our Departments</h2><a class="see-all" href="/categories">All categories <?= icon('arrow-right', 16) ?></a></header>
    <div class="ad-cats-grid"><?php foreach ($catAds as $c): ?><?= $ad($c, 'category') ?><?php endforeach; ?></div>
  </section>

  <?php if ($fresh): ?>
  <section class="fresh" aria-labelledby="fresh-h" data-reveal>
    <header class="sec-head"><div><span class="sec-kicker">Just landed</span><h2 id="fresh-h">New &amp; noteworthy</h2></div><a class="see-all" href="/new-arrivals">All new arrivals <?= icon('arrow-right', 16) ?></a></header>
    <div class="grid-asym"><?php foreach ($fresh as $p): ?><?= $card($p, 'std') ?><?php endforeach; ?></div>
  </section>
  <?php endif; ?>

  <?= $cmp('wall-tv') ?>
  <?= $rail('TVs, Monitors & Projectors', $tvs, '/category/monitors-displays', 'slate') ?>

  <?= $cmp('wave-audio') ?>
  <?= $rail('Audio & Sound', $audio, '/category/audio-entertainment', 'rose', 'editorial', 'Headphones, speakers, soundbars and microphones') ?>

  <?= $cmp('road-car') ?>
  <?= $rail('Car Electronics', $car, '/category/car-electronics', 'warm', 'std', 'Dash cams, chargers, mounts, stereos and jump starters') ?>

  <?= $cmp('room-smart') ?>

  <?php if (count($valueSet) >= 6): ?>
  <section class="value" aria-labelledby="value-h">
    <span class="sec-tab"><?= icon('tag', 14) ?> Smart buys</span>
    <header class="sec-head"><div><h2 id="value-h">Great tech under KSh 10,000</h2></div><a class="see-all" href="/shop?max=10000&amp;sort=price_asc">See all <?= icon('arrow-right', 16) ?></a></header>
    <div class="value-grid"><?php foreach ($valueSet as $p): ?><?= $tile($p) ?><?php endforeach; ?></div>
  </section>
  <?php endif; ?>

  <?= $cmp('float-desk') ?>

  <?php if ($recommended): ?>
  <section class="reco" aria-labelledby="reco-h" data-reveal>
    <header class="sec-head"><div><span class="sec-kicker">Based on what you viewed</span><h2 id="reco-h">Recommended for you</h2></div></header>
    <div class="reco-grid"><?php foreach ($recommended as $p): ?><?= $card($p, 'wide') ?><?php endforeach; ?></div>
  </section>
  <?php endif; ?>

  <?php if ($weekly): $wd = deal_info($weekly[0]); ?>
  <section class="weekly" aria-labelledby="weekly-h" data-reveal>
    <header class="sec-head"><div><span class="sec-kicker"><?= e($wd['title'] ?? 'Weekly deals') ?></span><h2 id="weekly-h">Weekly deals</h2></div><a class="see-all" href="/deals">All deals <?= icon('arrow-right', 16) ?></a></header>
    <div class="weekly-grid"><?php foreach (array_slice($weekly, 0, 6) as $p): ?><?= $card($p, 'campaign') ?><?php endforeach; ?></div>
  </section>
  <?php endif; ?>

  <?php if (count($brandItems) >= 3): ?>
  <section class="brand-spot fx-metal" aria-labelledby="bs-h" data-reveal>
    <div class="bs-copy"><span class="sec-kicker">Featured brand</span><h2 id="bs-h"><?= e($brandName) ?></h2><p>The <?= e($brandName) ?> range at AutoCom, ready to order.</p><a class="btn btn-ghost" href="/shop?brand[]=<?= e(rawurlencode($brandName)) ?>">Shop <?= e($brandName) ?> <?= icon('arrow-right', 16) ?></a></div>
    <div class="bs-grid"><?php foreach ($brandItems as $p): ?><?= $tile($p) ?><?php endforeach; ?></div>
  </section>
  <?php endif; ?>

  <?php if ($brands): ?>
  <section class="brand-wall bw-glass" aria-labelledby="brand-h">
    <header class="sec-head"><div><span class="sec-kicker">Featured brands</span><h2 id="brand-h">Shop by brand</h2></div></header>
    <ul><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><span><?= e($b['brand']) ?></span></a></li><?php endforeach; ?></ul>
  </section>
  <?php endif; ?>

  <?php if ($explore): ?>
  <section class="explore pat-grid" aria-labelledby="ex-h" data-tabs data-reveal>
    <header class="sec-head"><div><span class="sec-kicker">More departments</span><h2 id="ex-h">Explore more</h2></div></header>
    <div class="ex-tabs" role="tablist" aria-labelledby="ex-h">
      <?php foreach ($explore as $i => $x): ?><button type="button" role="tab" id="ex-t-<?= e($x['slug']) ?>" aria-controls="ex-p-<?= e($x['slug']) ?>" aria-selected="<?= $i ? 'false' : 'true' ?>"<?= $i ? ' tabindex="-1"' : '' ?>><?= e($x['label']) ?></button><?php endforeach; ?>
    </div>
    <?php foreach ($explore as $i => $x): ?>
      <div class="ex-panel" role="tabpanel" id="ex-p-<?= e($x['slug']) ?>" aria-labelledby="ex-t-<?= e($x['slug']) ?>"<?= $i ? ' hidden' : '' ?>>
        <div class="ex-grid"><?php foreach ($x['items'] as $p): ?><?= $card($p, 'minimal') ?><?php endforeach; ?></div>
        <a class="ex-all" href="/category/<?= e($x['slug']) ?>">Shop all <?= e($x['label']) ?> <?= icon('arrow-right', 16) ?></a>
      </div>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>


  <?= $rail('Pick Up Where You Left Off', $recent, null, 'warm') ?>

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
