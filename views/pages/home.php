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
  </aside>
  </div>

  <?php if ($xmas): ?><?= \App\Core\View::partial('partials/xmas-duo', ['b' => $xmas]) ?><?php endif; ?>

  <?= \App\Core\View::partial('partials/dept-mosaic', ['tree' => $tree, 'catThumbs' => $catThumbs]) ?>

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

  <?php if ($xmas): ?><?= \App\Core\View::partial('partials/xmas-mag', ['b' => $xmas]) ?><?php endif; ?>

  <?php if ($deals): $fe = $flashPromo['ends_at'] ?? null; $fd = $dealsAreReal ? deal_info($deals[0]) : null; ?>
  <section class="flash<?= $dealsAreReal ? '' : ' flash-featured' ?>" aria-labelledby="flash-h">
    <header class="flash-head<?= $fe ? ' fx-edge' : '' ?>">
      <div class="flash-title-wrap">
        <span class="flash-bolt" aria-hidden="true"><?= icon($dealsAreReal ? 'bolt' : 'star', 22) ?></span>
        <h2 id="flash-h" class="flash-title"><?= $dealsAreReal ? ($fe ? 'Flash Sales <span class="flash-live">| Live Now</span>' : 'Top Deals') : 'Featured Products' ?></h2>
        <span class="flash-sub"><?= $dealsAreReal ? e($fd['title'] ?: 'Genuine price drops') : 'Hand-picked by the AutoCom team' ?><?php if ($fd && $fd['demo']): ?> <span class="tag tag-demo">Demo deal</span><?php endif; ?></span>
      </div>
      <?php if ($fe): ?><div class="flash-timer" data-ends="<?= e(date('c', strtotime($fe))) ?>" aria-label="Time left"><span><b data-d>--</b><small>days</small></span><span><b data-h>--</b><small>hrs</small></span><span><b data-m>--</b><small>min</small></span><span><b data-s>--</b><small>sec</small></span></div><?php endif; ?>
      <a class="flash-all" href="<?= $dealsAreReal ? '/deals' : '/shop' ?>">See all <?= icon('arrow-right', 16) ?></a>
    </header>
    <div class="flash-track">
      <?php foreach ($deals as $p): ?><?= $card($p) ?><?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>


  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'computers', 'kicker' => 'Computing', 'title' => 'Laptops & Computers', 'desc' => 'Business, student and Apple laptops, desktops and mini PCs.', 'href' => '/category/computing', 'items' => $depts['computers'], 'layout' => 'split', 'theme' => 'blue', 'dept' => $treeBy['computing'] ?? null, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/compare') ?>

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

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'phones', 'kicker' => 'Phones & Tablets', 'title' => 'Smartphones & Tablets', 'desc' => '', 'href' => '/category/phones-tablets', 'items' => $depts['phones'], 'layout' => 'spotlight', 'theme' => 'sun', 'dept' => $treeBy['phones-tablets'] ?? null, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/stock-ad', ['shopPhoto' => $shopPhoto]) ?>

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'tvs', 'kicker' => 'Monitors & TVs', 'title' => 'TVs & Monitors', 'desc' => '', 'href' => '/category/monitors-displays', 'items' => $depts['tvs'], 'layout' => 'cinema', 'theme' => 'slate', 'dept' => $treeBy['monitors-displays'] ?? null, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'parts', 'slug' => 'components-storage', 'kicker' => 'Components & Storage', 'title' => 'Build & Upgrade', 'desc' => 'Processors, graphics cards, memory, SSDs and cases for your next build.', 'href' => '/category/components-storage', 'items' => [], 'layout' => 'flip', 'theme' => 'cyan', 'dept' => $treeBy['components-storage'] ?? null, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'car', 'kicker' => 'On the road', 'title' => 'Car Electronics', 'desc' => '', 'href' => '/category/car-electronics', 'items' => $depts['car'], 'layout' => 'list', 'theme' => 'gold', 'dept' => $treeBy['car-electronics'] ?? null, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'audio', 'kicker' => 'Audio & Video', 'title' => 'Audio & Accessories', 'desc' => '', 'href' => '/category/audio-entertainment', 'items' => $depts['audio'], 'layout' => 'mosaic', 'theme' => 'violet', 'dept' => $treeBy['audio-entertainment'] ?? null, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/reel-ad') ?>
  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'acc', 'slug' => 'accessories-peripherals', 'kicker' => 'Accessories & Peripherals', 'title' => 'Finish Your Setup', 'href' => '/category/accessories-peripherals', 'items' => [], 'layout' => 'pop', 'theme' => 'mint', 'dept' => $treeBy['accessories-peripherals'] ?? null, 'wish' => $wish]) ?>
  <?= \App\Core\View::partial('partials/dept-x', ['id' => 'cams', 'slug' => 'cameras-photography', 'kicker' => 'Cameras & Drones', 'title' => 'Capture Every Moment', 'href' => '/category/cameras-photography', 'items' => [], 'layout' => 'spotlight', 'theme' => 'photo', 'dept' => $treeBy['cameras-photography'] ?? null, 'wish' => $wish]) ?>

  <?php if ($tabs): ?>
  <section class="dept tone-teal explore" aria-labelledby="ex-h" data-tabs>
    <header class="dept-head"><div><h2 id="ex-h">Networking, Security &amp; Office</h2><p>Routers and switches, CCTV, printers and backup power for home and business.</p></div></header>
    <div class="ex-tabs" role="tablist" aria-labelledby="ex-h">
      <?php foreach ($tabs as $i => $x): ?><button type="button" role="tab" id="ex-t-<?= e($x['slug']) ?>" aria-controls="ex-p-<?= e($x['slug']) ?>" aria-selected="<?= $i ? 'false' : 'true' ?>"<?= $i ? ' tabindex="-1"' : '' ?>><?= e($x['label']) ?></button><?php endforeach; ?>
    </div>
    <?php foreach ($tabs as $i => $x): ?>
      <div class="ex-panel" role="tabpanel" id="ex-p-<?= e($x['slug']) ?>" aria-labelledby="ex-t-<?= e($x['slug']) ?>"<?= $i ? ' hidden' : '' ?>>
        <div class="dept-row"><?php foreach ($x['items'] as $p): ?><?= $card($p) ?><?php endforeach; ?></div>
        <a class="dept-all ex-all" href="/category/<?= e($x['slug']) ?>">Shop all <?= e($x['label']) ?> <?= icon('arrow-right', 16) ?></a>
      </div>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <?php if ($recent): ?><?= \App\Core\View::partial('partials/rail', ['title' => 'Pick Up Where You Left Off', 'items' => $recent, 'link' => null, 'theme' => 'warm', 'wish' => $wish]) ?><?php endif; ?>

  <?php if ($brands): ?>
  <section class="dept tone-paper brand-strip" aria-labelledby="brand-h">
    <header class="dept-head"><div><h2 id="brand-h">Featured Brands</h2><p>Shop by the brands you trust.</p></div><a class="dept-all" href="/brands">All brands <?= icon('arrow-right', 16) ?></a></header>
    <ul class="brand-tiles"><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><?= e($b['brand']) ?></a></li><?php endforeach; ?></ul>
  </section>
  <?php endif; ?>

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