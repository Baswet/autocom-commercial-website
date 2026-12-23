<?php
$wish = \App\Core\Customer::wishlistIds();
$deptUrl = fn ($d) => $d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug'];
$wa = whatsapp_link('Hello AutoCom, I would like to order:');
$ad = fn (array $b, string $as) => \App\Core\View::partial('partials/ad', ['b' => $b, 'as' => $as]);
$tile = fn (array $p, string $size = 'sm') => \App\Core\View::partial('partials/tile', ['p' => $p, 'size' => $size]);
$card = fn (array $p) => \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish]);
$catAd = fn (string $slug) => ($b = \App\Repositories\Banners::categoryAd($slug)) ? $ad($b, 'category') : '';
$dept = fn (array $o) => \App\Core\View::partial('partials/dept-block', $o + ['wish' => $wish]);
// Christmas Gifting runs as its own magazine slideshow below, so it leaves the hero rotation.
$xmas = null;
foreach ($heroAds as $k => $h) {
    if (($h['key'] ?? '') === 's-christmas') {
        $xmas = $h;
        unset($heroAds[$k]);
    }
}
$heroAds = array_values($heroAds);
$treeBy = array_column($tree, null, 'slug');
?>
<div class="wrap home home-v7">
  <div class="hero-row hero-solo">
  <?php
  // The HP ProBook 450 G10 advert is the last hero slide (its only appearance on the homepage).
  $hpSlide = \App\Core\View::partial('partials/hp-advert', ['p' => $hpAd]);
  $slideTitles = array_column($heroAds, 'title');
  if (trim($hpSlide) !== '') { $slideTitles[] = $hpAd['name']; }
  // The Dell G15 5530 gaming poster follows as the next slide (its Gaming Zone product rail stays further down).
  $nG15 = count($slideTitles) + 1;
  $g15Probe = \App\Core\View::partial('partials/g15-poster', ['p' => $g15, 'items' => [], 'wish' => $wish, 'mode' => 'slide', 'label' => '']);
  if (trim($g15Probe) !== '') { $slideTitles[] = $g15['name']; }
  $nSlides = count($slideTitles);
  $g15Slide = trim($g15Probe) !== '' ? \App\Core\View::partial('partials/g15-poster', ['p' => $g15, 'items' => [], 'wish' => $wish, 'mode' => 'slide', 'label' => $nG15 . ' of ' . $nSlides . ': ' . $g15['name']]) : '';
  ?>
  <section class="carousel hero-x hero-fade" data-carousel data-interval="3500" aria-roledescription="carousel" aria-label="Featured campaigns" tabindex="0">
    <div class="carousel-track">
      <?php foreach ($heroAds as $i => $h): ?>
        <?= \App\Core\View::partial('partials/ad', ['b' => $h, 'as' => 'hero', 'first' => $i === 0, 'label' => ($i + 1) . ' of ' . $nSlides . ': ' . $h['title']]) ?>
      <?php endforeach; ?>
      <?php if (trim($hpSlide) !== ''): ?>
        <article class="slide hx-hp" aria-roledescription="slide" aria-label="<?= count($heroAds) + 1 ?> of <?= $nSlides ?>: <?= e($hpAd['name']) ?>"><?= $hpSlide ?></article>
      <?php endif; ?>
      <?= $g15Slide ?>
    </div>
    <?php if ($nSlides > 1): ?>
      <button class="car-btn car-prev" type="button" aria-label="Previous slide"><?= icon('chevron-left', 22) ?></button>
      <button class="car-btn car-next" type="button" aria-label="Next slide"><?= icon('chevron-right', 22) ?></button>
      <div class="car-dots" role="group" aria-label="Choose slide"><?php foreach ($slideTitles as $i => $t): ?><button type="button" aria-label="Slide <?= $i + 1 ?>: <?= e($t) ?>"<?= $i ? '' : ' aria-current="true"' ?>></button><?php endforeach; ?></div>
      <span class="car-progress" aria-hidden="true"></span>
    <?php endif; ?>
  </section>
  </div>

  <nav class="svc" aria-label="Quick help">
    <a class="svc-i svc-wa" href="<?= e($wa ?: '/contact') ?>"<?= $wa ? ' target="_blank" rel="noopener"' : '' ?>>
      <span class="svc-ic"><?= icon('whatsapp', 22) ?></span>
      <span class="svc-t"><strong>Order on WhatsApp</strong><small><?= e(biz('whatsapp_number') ?: 'Chat with our team') ?></small></span>
      <span class="svc-go" aria-hidden="true"><?= icon('arrow-right', 16) ?></span>
    </a>
    <a class="svc-i svc-fix" href="/warranty">
      <span class="svc-ic"><?= icon('tool', 22) ?></span>
      <span class="svc-t"><strong>Repairs &amp; warranty</strong><small>Laptops, desktops &amp; printers</small></span>
      <span class="svc-go" aria-hidden="true"><?= icon('arrow-right', 16) ?></span>
    </a>
  </nav>

  <?= \App\Core\View::partial('partials/essentials', ['b' => $essentials]) ?>

  <section class="rail rail-recent" aria-labelledby="rf-h">
    <header class="rail-head">
      <div class="rail-title"><h2 id="rf-h"><?= icon('clock', 22) ?> Your Recent Finds</h2><p>Products you looked at recently.</p></div>
      <a class="see-all" href="/recent">See All <?= icon('arrow-right', 18) ?></a>
    </header>
    <?php if ($recent): ?>
    <div class="rail-body">
      <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
      <div class="rail-track" tabindex="0" aria-label="Recently viewed products"><?php foreach ($recent as $p): ?><?= $card($p) ?><?php endforeach; ?></div>
      <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
    </div>
    <?php else: ?>
    <p class="rf-empty"><?= icon('eye', 20) ?> <span>Products you view will appear here, so you can find them again quickly.</span> <a href="/shop">Start browsing <?= icon('arrow-right', 14) ?></a></p>
    <?php endif; ?>
  </section>

  <?php if ($hot): $fe = $flashPromo['ends_at'] ?? null; ?>
  <section class="rail rail-hot" aria-labelledby="hd-h">
    <header class="rail-head<?= $fe ? ' fx-edge' : '' ?>">
      <div class="rail-title"><h2 id="hd-h"><?= icon('fire', 22) ?> Hot Deals</h2><p>Laptop prices first, plus a few more genuine Christmas offers.</p></div>
      <?php if ($fe): ?><div class="flash-timer" data-ends="<?= e(date('c', strtotime($fe))) ?>" aria-label="Time left"><span><b data-d>--</b><small>days</small></span><span><b data-h>--</b><small>hrs</small></span><span><b data-m>--</b><small>min</small></span><span><b data-s>--</b><small>sec</small></span></div><?php endif; ?>
      <a class="see-all" href="/deals">See All <?= icon('arrow-right', 18) ?></a>
    </header>
    <div class="rail-body">
      <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
      <div class="rail-track" tabindex="0" aria-label="Hot deals"><?php foreach ($hot as $p): ?><?= $card($p) ?><?php endforeach; ?></div>
      <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
    </div>
  </section>
  <?php endif; ?>

  <?= \App\Core\View::partial('partials/dept-circles', ['tree' => $tree]) ?>

  <?= \App\Core\View::partial('partials/promo-bento') ?>

  <section class="shortcuts" aria-label="Shopping shortcuts">
    <a class="sc sc-car" href="/category/car-electronics">
      <span class="sc-text"><strong>New: Car Electronics</strong><small>Dash cams, chargers and more</small><em>Shop now <?= icon('arrow-right', 14) ?></em></span>
      <span class="sc-img"><img src="/assets/banners/cut/ugreen-car-charger.webp" alt="" width="120" height="88" loading="lazy"></span>
    </a>
    <a class="sc sc-fix" href="/warranty">
      <span class="sc-text"><strong>Repairs &amp; Servicing</strong><small>At our Nakuru shop</small><em>Book a repair <?= icon('arrow-right', 14) ?></em></span>
      <span class="sc-img sc-photo"><?php if ($shopPhoto): ?><img src="/<?= e($shopPhoto['image_path']) ?>" alt="" width="120" height="88" loading="lazy"><?php else: ?><?= icon('tool', 30) ?><?php endif; ?></span>
    </a>
    <a class="sc sc-new" href="/new-arrivals">
      <span class="sc-text"><strong>Just Arrived</strong><small>The latest additions</small><em>See what's new <?= icon('arrow-right', 14) ?></em></span>
      <span class="sc-img"><?php if ($newThumb): ?><img src="/<?= e($newThumb) ?>" alt="" width="120" height="88" loading="lazy"><?php else: ?><?= icon('sparkle', 30) ?><?php endif; ?></span>
    </a>
  </section>



  <?= \App\Core\View::partial('partials/dell-showcase', ['p' => $dellAd, 'items' => $depts['computers'], 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/g15-poster', ['p' => $g15, 'items' => $gamingSet, 'wish' => $wish, 'mode' => 'rail']) ?>

  <?= \App\Core\View::partial('partials/phones-show', ['items' => $phoneShow, 'cats' => $phoneCats, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/stock-ad', ['shopPhoto' => $shopPhoto]) ?>

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'tvs', 'kicker' => 'Monitors & TVs', 'title' => 'TVs & Monitors', 'desc' => '', 'href' => '/category/monitors-displays', 'items' => $depts['tvs'], 'layout' => 'cinema', 'theme' => 'slate', 'dept' => $treeBy['monitors-displays'] ?? null, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'parts', 'slug' => 'components-storage', 'kicker' => 'Components & Storage', 'title' => 'Build & Upgrade', 'desc' => 'Processors, graphics cards, memory, SSDs and cases for your next build.', 'href' => '/category/components-storage', 'items' => [], 'layout' => 'flip', 'theme' => 'cyan', 'dept' => $treeBy['components-storage'] ?? null, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'car', 'kicker' => 'On the road', 'title' => 'Car Electronics', 'desc' => '', 'href' => '/category/car-electronics', 'items' => $depts['car'], 'layout' => 'list', 'theme' => 'gold', 'dept' => $treeBy['car-electronics'] ?? null, 'wish' => $wish]) ?>

  <?php $audio = array_slice($depts['audio'], 0, 11); if ($audio): ?>
  <section class="rail rail-audio" aria-label="Audio and video products">
    <div class="rail-body">
      <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
      <div class="rail-track" tabindex="0" aria-label="Audio and video products"><?php foreach ($audio as $p): ?><?= $card($p) ?><?php endforeach; ?></div>
      <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
    </div>
  </section>
  <?php endif; ?>

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'acc', 'slug' => 'accessories-peripherals', 'kicker' => 'Accessories & Peripherals', 'title' => 'Finish Your Setup', 'href' => '/category/accessories-peripherals', 'items' => [], 'layout' => 'pop', 'theme' => 'mint', 'dept' => $treeBy['accessories-peripherals'] ?? null, 'wish' => $wish]) ?>
  <?= \App\Core\View::partial('partials/cams-strip', ['tree' => $tree, 'wish' => $wish]) ?>

  <?php if ($tabs): ?>
  <section class="dept tone-teal explore" aria-labelledby="ex-h" data-tabs>
    <header class="dept-head"><div><h2 id="ex-h">Networking, Security &amp; Office</h2><p>Routers and switches, CCTV, printers and backup power for home and business.</p></div></header>
    <div class="ex-tabs" role="tablist" aria-labelledby="ex-h">
      <?php foreach ($tabs as $i => $x): ?><button type="button" role="tab" id="ex-t-<?= e($x['slug']) ?>" aria-controls="ex-p-<?= e($x['slug']) ?>" aria-selected="<?= $i ? 'false' : 'true' ?>"<?= $i ? ' tabindex="-1"' : '' ?>><?= e($x['label']) ?></button><?php endforeach; ?>
    </div>
    <?php foreach ($tabs as $i => $x): ?>
      <div class="ex-panel" role="tabpanel" id="ex-p-<?= e($x['slug']) ?>" aria-labelledby="ex-t-<?= e($x['slug']) ?>"<?= $i ? ' hidden' : '' ?>>
        <div class="rail-body ex-rail">
          <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
          <div class="rail-track" tabindex="0" aria-label="<?= e($x['label']) ?> products"><?php foreach ($x['items'] as $p): ?><?= $card($p) ?><?php endforeach; ?></div>
          <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
        </div>
        <a class="dept-all ex-all" href="/category/<?= e($x['slug']) ?>">Shop all <?= e($x['label']) ?> <?= icon('arrow-right', 16) ?></a>
      </div>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <?= \App\Core\View::partial('partials/brand-logos', ['logos' => $brandLogos, 'total' => $brandTotal]) ?>

  <section class="store-band" aria-labelledby="store-h">
    <?php if ($shopPhoto): ?><img class="store-photo" src="/<?= e($shopPhoto['image_path']) ?>" alt="<?= e($shopPhoto['image_alt']) ?>" width="480" height="320" loading="lazy"><?php endif; ?>
    <div class="store-copy">
      <h2 id="store-h">Visit the AutoCom shop</h2>
      <p><?= e(biz('address_line') ?: 'Our shop') ?><?= biz('address_detail') ? ', ' . e(biz('address_detail')) : '' ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?></p>
      <?php if (biz('opening_hours')): ?><p class="store-hours"><?= icon('clock', 16) ?> <?= e(str_replace(["\r\n", "\n"], ' · ', biz('opening_hours'))) ?></p><?php endif; ?>
      <ul class="store-points">
        <li><?= icon('store', 20) ?><span><strong>Real shop in Nakuru</strong><small>See, test and collect</small></span></li>
        <li><?= icon('whatsapp', 20) ?><span><strong>Order on WhatsApp</strong><small><?= e(biz('whatsapp_number') ?: biz('phone') ?: 'Chat with us') ?></small></span></li>
        <li><?= icon('truck', 20) ?><span><strong>Collection or delivery</strong><small>Pay when you collect or on delivery</small></span></li>
        <li><?= icon('tool', 20) ?><span><strong>Repairs &amp; warranty</strong><small><a href="/warranty">Book a repair</a></small></span></li>
      </ul>
    </div>
  </section>
</div>