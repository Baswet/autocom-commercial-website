<?php
$wish = \App\Core\Customer::wishlistIds();
$deal = deal_info($p);
$off = $deal['off'] ?? 0;
$canBuy = $p['availability'] !== 'out_of_stock';
$isCatalogue = ($p['listing_type'] ?? 'stock') === 'catalogue';
$wa = whatsapp_link('Hello AutoCom, I am interested in: ' . $p['name'] . ' (' . base_url('/product/' . $p['slug']) . ')');
$desc = trim((string) $p['description']);
$credits = array_values(array_filter(array_column($images, 'credit')));
if (!$images && !empty($p['rep_credit'])) {
    $credits[] = $p['rep_credit'];
}
$warranty = $p['warranty'] ?: biz('warranty_policy');
$sp = shown_price($p);

// Split specs: "In the box" gets its own panel; the first few lines become the highlights.
$inBox = [];
$specRows = [];
foreach ($specs as [$k, $v]) {
    if (strcasecmp($k, 'In the box') === 0) {
        $inBox = array_filter(array_map('trim', preg_split('/[,;]\s*/', $v)));
    } else {
        $specRows[] = [$k, $v];
    }
}
$highlights = array_slice(array_values(array_filter($specRows, fn ($s) => $s[0] !== '' && strlen($s[1]) <= 90)), 0, 5);
$features = array_values(array_filter(array_map('trim', preg_split('/(?<=[.!])\s+/', (string) $p['short_description']))));

$stockText = $p['availability'] === 'on_request' ? 'Available to order' : availability_label($p['availability']);
$rails = $rails ?? [];
$deptName = $dept['name'] ?? ($p['category_name'] ?? 'this department');
$brandCount = $p['brand'] ? (int) \App\Core\DB::value("SELECT COUNT(*) FROM products WHERE status = 'published' AND LOWER(brand) = ?", [mb_strtolower($p['brand'])]) : 0;
$showDemoReviews = !is_prod();
?>
<div class="wrap pdp-page">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>

  <div class="pdp3">
    <!-- Column 1: gallery -->
    <section class="pdp3-gallery gallery" data-gallery aria-label="Product photos">
      <div class="gallery-stage fx-corners" data-zoom>
        <?php if ($images): ?>
          <img src="/<?= e($images[0]['path_large']) ?>" alt="<?= e($images[0]['alt_text'] ?: $p['name']) ?>" width="<?= (int) $images[0]['width'] ?>" height="<?= (int) $images[0]['height'] ?>" fetchpriority="high" data-stage>
        <?php elseif (!empty($p['rep_image'])): ?>
          <img src="/<?= e(str_replace('-sm.jpg', '.jpg', $p['rep_image'])) ?>" alt="<?= e(($p['category_name'] ?? 'Product') . ' — similar model') ?>" width="800" height="800" fetchpriority="high" data-stage>
        <?php else: ?>
          <span class="ph ph-lg" data-icon="<?= e($p['category_icon'] ?? 'grid') ?>"><?= icon($p['category_icon'] ?? 'grid', 96) ?><small><?= e($p['brand'] ?: brand_name()) ?></small><em><?= e($p['model'] ?? '') ?></em></span>
        <?php endif; ?>
        <?php if ($off > 0): ?><span class="badge-off">-<?= $off ?>%</span><?php endif; ?>
        <?php if ($images || !empty($p['rep_image'])): ?><span class="zoom-hint" aria-hidden="true"><?= icon('search', 14) ?> Hover to zoom</span><?php endif; ?>
      </div>
      <?php if (!$images && !empty($p['rep_image'])): ?><?php $isSoft = str_contains($p['rep_image'], '/operating-systems-') || str_contains($p['rep_image'], '/office-productivity-') || str_contains($p['rep_image'], '/security-software-'); ?><p class="rep-note"><?php if ($isSoft): ?>Digital licence: the photo shows the kind of device it runs on; you receive a licence for the <?= e(trim(($p['brand'] ?? '') . ' ' . ($p['model'] ?? ''))) ?> named on this page.<?php else: ?>Photo shows a similar model; you receive the <?= e(trim(($p['brand'] ?? '') . ' ' . ($p['model'] ?? ''))) ?> named on this page.<?php endif; ?></p><?php endif; ?>
      <?php if (count($images) > 1): ?>
        <ul class="gallery-thumbs" aria-label="Choose a photo">
          <?php foreach ($images as $i => $img): ?>
            <li><button type="button" data-src="/<?= e($img['path_large']) ?>" data-alt="<?= e($img['alt_text'] ?: $p['name']) ?>" aria-label="Show photo <?= $i + 1 ?>"<?= $i ? '' : ' aria-current="true"' ?>><img src="/<?= e($img['path_small']) ?>" alt="" width="64" height="64" loading="lazy"></button></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <p class="share muted small">Share: <a href="https://wa.me/?text=<?= e(rawurlencode($p['name'] . ' ' . base_url('/product/' . $p['slug']))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?> WhatsApp</a> <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode(base_url('/product/' . $p['slug']))) ?>" target="_blank" rel="noopener"><?= icon('facebook', 16) ?> Facebook</a></p>
    </section>

    <!-- Column 2: product information -->
    <section class="pdp3-info" aria-labelledby="pdp-title">
      <div class="pdp-tags">
        <?php if (!empty($p['is_demo']) && !is_prod()): ?><span class="tag tag-demo">Demo item</span><?php endif; ?>
        <?php if ($p['is_new']): ?><span class="tag tag-new">New arrival</span><?php endif; ?>
        <?php if (!empty($p['item_condition']) && $p['item_condition'] !== 'New'): ?><span class="tag"><?= e($p['item_condition']) ?></span><?php endif; ?>
        <?php if (!empty($p['category_name'])): ?><a class="tag tag-cat" href="/category/<?= e($p['category_slug']) ?>"><?= e($p['category_name']) ?></a><?php endif; ?>
      </div>
      <h1 class="pdp-title" id="pdp-title"><?= e($p['name']) ?></h1>
      <p class="pdp-meta">
        <?php if ($p['brand']): ?>Brand: <a href="/shop?brand[]=<?= e(rawurlencode($p['brand'])) ?>"><strong><?= e($p['brand']) ?></strong></a> <span class="sep">|</span> <a href="/shop?brand[]=<?= e(rawurlencode($p['brand'])) ?>">More from <?= e($p['brand']) ?></a><?php endif; ?>
      </p>
      <a class="pdp-rating" href="#reviews"><span class="stars stars-0" aria-hidden="true">★★★★★</span> <span>No ratings yet</span></a>

      <?php if ($highlights): ?>
        <div class="pdp-hl">
          <h2 class="pdp-sub">Highlights</h2>
          <dl class="hl-grid">
            <?php foreach ($highlights as [$k, $v]): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?>
          </dl>
        </div>
      <?php endif; ?>
      <?php if ($p['short_description']): ?><p class="pdp-short"><?= e($p['short_description']) ?></p><?php endif; ?>

      <dl class="pdp-ids">
        <?php if ($p['model']): ?><div><dt>Model</dt><dd><?= e($p['model']) ?></dd></div><?php endif; ?>
        <?php if ($p['sku']): ?><div><dt>SKU</dt><dd><?= e($p['sku']) ?></dd></div><?php endif; ?>
        <div><dt>Condition</dt><dd><?= e($p['item_condition'] ?: 'New') ?></dd></div>
        <?php if (!empty($p['category_name'])): ?><div><dt>Category</dt><dd><a href="/category/<?= e($p['category_slug']) ?>"><?= e($p['category_name']) ?></a></dd></div><?php endif; ?>
      </dl>
    </section>

    <!-- Column 3: purchase panel -->
    <aside class="pdp3-buy" aria-label="Buy this item">
      <div class="buy-card">
        <div class="pdp-price">
          <strong><?= $sp !== null ? e(format_kes($sp)) : '' ?></strong>
          <?php if ($deal): ?><span class="was"><s><?= e(format_kes($deal['was'])) ?></s> <span class="badge-off badge-inline">-<?= $off ?>%</span></span><?php endif; ?>
        </div>
        <?php if ($deal): ?>
          <div class="pdp-deal">
            <p class="pdp-deal-save"><?= icon('bolt', 16) ?> You save <?= e(format_kes($deal['save'])) ?><?php if ($deal['demo']): ?> <span class="tag tag-demo">Demo deal</span><?php endif; ?></p>
            <?php if ($deal['title']): ?><p class="pdp-deal-title"><?= e($deal['title']) ?><?= $deal['ends'] ? ' · ends ' . e(date('j M, H:i', strtotime($deal['ends']))) : '' ?></p><?php endif; ?>
            <?php if ($deal['ends']): ?><p class="countdown" data-ends="<?= e(date('c', strtotime($deal['ends']))) ?>"><?= icon('clock', 14) ?> <b>--</b></p><?php endif; ?>
          </div>
        <?php endif; ?>
        <p class="pdp-stock <?= $canBuy ? 'st-ok' : 'st-out_of_stock' ?>"><?= icon($canBuy ? 'check' : 'alert', 16) ?> <?= e($stockText) ?></p>
        <?php if ($canBuy): ?>
          <form class="pdp-buy" method="post" action="/cart/add" data-add>
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
            <input type="hidden" name="return" value="/product/<?= e($p['slug']) ?>">
            <div class="qty-row">
              <span class="qty-l">Quantity</span>
              <div class="qty-step">
                <button type="button" data-step="-1" aria-label="Decrease quantity"><?= icon('minus', 16) ?></button>
                <label class="sr-only" for="buy-qty">Quantity</label>
                <input id="buy-qty" type="number" name="qty" value="1" min="1" max="20" inputmode="numeric">
                <button type="button" data-step="1" aria-label="Increase quantity"><?= icon('plus', 16) ?></button>
              </div>
            </div>
            <button class="btn btn-buy btn-lg btn-block btn-shine" type="submit"><?= icon('cart', 20) ?> Add to cart</button>
          </form>
        <?php else: ?>
          <a class="btn btn-primary btn-lg btn-block" href="/contact?type=availability&amp;product=<?= e($p['slug']) ?>">Notify me when available</a>
        <?php endif; ?>
        <form method="post" action="/wishlist/toggle" data-wish>
          <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="return" value="/product/<?= e($p['slug']) ?>">
          <button class="btn btn-ghost btn-block wish-btn wish-text" type="submit" aria-pressed="<?= $inWishlist ? 'true' : 'false' ?>"><?= icon('heart', 18) ?> <span><?= $inWishlist ? 'Saved' : 'Save for later' ?></span></button>
        </form>
        <?php if ($wa): ?><a class="btn btn-wa btn-block" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?> Order on WhatsApp</a><?php endif; ?>
        <ul class="buy-trust">
          <li><?= icon('lock', 16) ?> Nothing is charged online</li>
          <li><?= icon('phone', 16) ?> We call to confirm before anything is prepared</li>
          <li><?= icon('shield', 16) ?> <a href="#delivery">Warranty &amp; returns</a></li>
        </ul>
      </div>
    </aside>
  </div>

  <!-- Delivery & returns -->
  <section class="pdp-deliv" id="delivery" aria-labelledby="deliv-h" data-deliv>
    <header class="pdp-deliv-head">
      <h2 id="deliv-h"><?= icon('truck', 20) ?> Delivery &amp; returns</h2>
      <label class="deliv-loc"><span>Where are you?</span>
        <select data-deliv-loc>
          <option value="town">Nakuru town</option>
          <option value="county">Elsewhere in Nakuru County</option>
          <option value="kenya">Another county in Kenya</option>
        </select>
      </label>
    </header>
    <div class="deliv-grid">
      <div class="deliv-card">
        <span class="deliv-ic"><?= icon('store', 22) ?></span>
        <div>
          <h3>Collect at the shop <span class="deliv-fee">Free</span></h3>
          <p><?= e(biz('address_line') ?: 'Our shop') ?><?= biz('address_detail') ? ', ' . e(biz('address_detail')) : '' ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?>. Ready once we have confirmed your order by phone. Pay when you collect.</p>
          <?php if (biz('opening_hours')): ?><p class="muted small"><?= nl2br(e(biz('opening_hours'))) ?></p><?php endif; ?>
        </div>
      </div>
      <div class="deliv-card">
        <span class="deliv-ic"><?= icon('truck', 22) ?></span>
        <div>
          <h3>Door delivery <span class="deliv-fee deliv-fee-q">Fee confirmed on the call</span></h3>
          <p data-deliv-msg="town">Within Nakuru town we can bring it to you. The fee and the delivery time are agreed with you on the order call — pay on delivery.</p>
          <p data-deliv-msg="county" hidden>Outside the town, delivery is arranged on the order call. The fee depends on the distance and is agreed before we send anything.</p>
          <p data-deliv-msg="kenya" hidden>For other counties we can send it by courier or bus parcel service. The cost and timing are agreed on the order call, before you pay.</p>
          <?php if (biz('delivery_policy')): ?><p class="muted small"><?= biz_html('delivery_policy') ?></p><?php endif; ?>
        </div>
      </div>
      <div class="deliv-card">
        <span class="deliv-ic"><?= icon('rotate', 22) ?></span>
        <div>
          <h3>Returns</h3>
          <p><?= biz('returns_policy') ? biz_html('returns_policy') : 'Check the item before you pay. If it is the wrong model, faulty or damaged, tell us straight away and we will sort it out with you.' ?> <a href="/support#returns">Returns details</a></p>
        </div>
      </div>
      <div class="deliv-card">
        <span class="deliv-ic"><?= icon('shield', 22) ?></span>
        <div>
          <h3>Warranty</h3>
          <p><?= $warranty ? nl2br(e($warranty)) : 'Warranty terms for this item are confirmed with you on the order call.' ?> <a href="/warranty">Repairs &amp; warranty</a></p>
        </div>
      </div>
    </div>
    <p class="deliv-note"><?= icon('alert', 14) ?> Online delivery booking is not available yet: there is no automatic fee calculator or live tracking. Every delivery is arranged with you by phone.</p>
  </section>

  <!-- Detail sections with sticky section nav -->
  <div class="pdp-body">
    <nav class="pdp-secnav" aria-label="Product sections">
      <?php if ($desc): ?><a href="#details">Description</a><?php endif; ?>
      <?php if ($features || $highlights): ?><a href="#features">Key features</a><?php endif; ?>
      <?php if ($specRows): ?><a href="#specs">Specifications</a><?php endif; ?>
      <?php if ($inBox): ?><a href="#inbox">What’s in the box</a><?php endif; ?>
      <a href="#reviews">Reviews</a>
      <a href="#more-info">Additional information</a>
      <div class="secnav-buy">
        <p class="secnav-name"><?= e($p['name']) ?></p>
        <p class="secnav-price"><?= $sp !== null ? e(format_kes($sp)) : '' ?></p>
        <?php if ($canBuy): ?><form method="post" action="/cart/add" data-add><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="qty" value="1"><input type="hidden" name="return" value="/product/<?= e($p['slug']) ?>"><button class="btn btn-buy btn-block" type="submit"><?= icon('cart', 16) ?> Add to cart</button></form><?php endif; ?>
      </div>
    </nav>
    <div class="pdp-secs">
      <?php if ($desc): ?>
        <section class="pdp-sec" id="details"><h2>Description</h2><div class="prose"><?php foreach (preg_split('/\R{2,}/', $desc) as $para): ?><p><?= nl2br(e($para)) ?></p><?php endforeach; ?></div></section>
      <?php endif; ?>
      <?php if ($features || $highlights): ?>
        <section class="pdp-sec pdp-sec-split" id="features">
          <div>
            <h2>Key features</h2>
            <ul class="feat-list">
              <?php foreach ($features as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
              <?php foreach ($highlights as [$k, $v]): ?><li><strong><?= e($k) ?>:</strong> <?= e($v) ?></li><?php endforeach; ?>
            </ul>
          </div>
          <?php if ($inBox): ?>
            <div id="inbox">
              <h2>What’s in the box</h2>
              <ul class="box-list"><?php foreach ($inBox as $b): ?><li><?= icon('box', 16) ?> <?= e($b) ?></li><?php endforeach; ?></ul>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>
      <?php if ($specRows): ?>
        <section class="pdp-sec" id="specs">
          <h2>Specifications</h2>
          <table class="spec-table"><tbody>
            <?php if ($p['brand']): ?><tr><th scope="row">Brand</th><td><?= e($p['brand']) ?></td></tr><?php endif; ?>
            <?php if ($p['model']): ?><tr><th scope="row">Model</th><td><?= e($p['model']) ?></td></tr><?php endif; ?>
            <?php foreach ($specRows as $s): ?><tr><th scope="row"><?= e($s[0]) ?></th><td><?= e($s[1]) ?></td></tr><?php endforeach; ?>
          </tbody></table>
          <?php if ($isCatalogue): ?><p class="muted small">Specifications are taken from the manufacturer’s published information. The exact configuration and colour are confirmed when we confirm your order.</p><?php endif; ?>
        </section>
      <?php endif; ?>

      <section class="pdp-sec" id="reviews" aria-labelledby="rev-h">
        <h2 id="rev-h">Customer reviews</h2>
        <div class="rev-grid">
          <div class="rev-score">
            <strong>0.0</strong><span class="muted">out of 5</span>
            <span class="stars stars-0" aria-hidden="true">★★★★★</span>
            <small>0 verified ratings</small>
          </div>
          <ul class="rev-dist" aria-label="Rating distribution">
            <?php for ($s = 5; $s >= 1; $s--): ?><li><span><?= $s ?> ★</span><span class="rev-bar"></span><span>0</span></li><?php endfor; ?>
          </ul>
          <div class="rev-empty">
            <p><strong>This product has no reviews yet.</strong></p>
            <p class="muted small">Only customers who bought this item from AutoCom will be able to rate it. Bought it already? <a href="/contact?type=product&amp;product=<?= e($p['slug']) ?>">Tell us how it went</a>.</p>
          </div>
        </div>
        <?php if ($showDemoReviews): ?>
          <div class="rev-demo">
            <p class="rev-demo-tag">Preview build only — sample layout with invented text. Not real customer reviews; never shown on the live site.</p>
            <article class="rev-item"><header><span class="stars" aria-label="5 out of 5">★★★★★</span> <strong>Sample review title</strong></header><p>Example of how a written review will look once customers start rating products.</p><footer class="muted small">Sample reviewer · 12 Dec 2026 · <span class="tag">Demo</span></footer></article>
            <article class="rev-item"><header><span class="stars" aria-label="4 out of 5">★★★★<span class="star-off">★</span></span> <strong>Another sample</strong></header><p>Reviews will show the date, the star rating and a “Verified purchase” label for real orders.</p><footer class="muted small">Sample reviewer · 3 Dec 2026 · <span class="tag">Demo</span></footer></article>
          </div>
        <?php endif; ?>
      </section>

      <section class="pdp-sec pdp-sec-split" id="more-info">
        <div>
          <h2>Additional information</h2>
          <dl class="info-list">
            <div><dt>Product name</dt><dd><?= e($p['name']) ?></dd></div>
            <?php if ($p['sku']): ?><div><dt>SKU</dt><dd><?= e($p['sku']) ?></dd></div><?php endif; ?>
            <div><dt>Condition</dt><dd><?= e($p['item_condition'] ?: 'New') ?></dd></div>
            <div><dt>Availability</dt><dd><?= e($stockText) ?></dd></div>
            <div><dt>Payment</dt><dd>Pay at the shop or on delivery</dd></div>
            <div><dt>Prices</dt><dd>In Kenya shillings (KSh)</dd></div>
          </dl>
        </div>
        <?php if ($p['brand']): ?>
          <div class="brand-box">
            <h2>About the brand</h2>
            <p class="brand-name"><?= e($p['brand']) ?></p>
            <p class="muted"><?= $brandCount ?> <?= e($p['brand']) ?> product<?= $brandCount === 1 ? '' : 's' ?> at AutoCom. Listing a brand does not mean AutoCom is an authorised dealer.</p>
            <a class="btn btn-ghost" href="/shop?brand[]=<?= e(rawurlencode($p['brand'])) ?>">Shop all <?= e($p['brand']) ?> <?= icon('arrow-right', 16) ?></a>
          </div>
        <?php endif; ?>
      </section>

      <section class="pdp-sec" id="ordering">
        <h2>How to order</h2>
        <ol class="steps">
          <li><strong>Add to cart</strong> and send your order — no payment online.</li>
          <li><strong>We call you</strong> to confirm your order and arrange delivery or collection.</li>
          <li><strong>Pay on collection or delivery</strong> once you have checked the item.</li>
        </ol>
      </section>
      <?php if ($credits): ?>
        <p class="credits small muted">Photo credit: <?php foreach ($credits as $i => $c): ?><?= $i ? '; ' : '' ?><?= e($c) ?><?php endforeach; ?>.</p>
      <?php endif; ?>
    </div>
  </div>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Similar products', 'items' => $rails['similar'] ?? [], 'link' => $p['category_slug'] ? '/category/' . $p['category_slug'] : null, 'theme' => 'plain', 'wish' => $wish]) ?>
  <?php if (!empty($rails['accessories'])): ?><?= \App\Core\View::partial('partials/rail', ['title' => 'Recommended accessories', 'items' => $rails['accessories'], 'link' => null, 'theme' => 'sky', 'wish' => $wish]) ?><?php endif; ?>
  <?php $chain = \App\Repositories\Banners::chain($p['category_slug'] ?? null); $pAd = \App\Repositories\Banners::productAd($chain);
  if ($pAd && $pAd['p']['slug'] !== $p['slug']): ?><?= \App\Core\View::partial('partials/ad', ['b' => $pAd, 'as' => 'product']) ?><?php endif; ?>
  <?php if (!empty($rails['brand'])): ?><?= \App\Core\View::partial('partials/rail', ['title' => 'More from ' . $p['brand'], 'items' => $rails['brand'], 'link' => '/shop?brand[]=' . rawurlencode((string) $p['brand']), 'theme' => 'plain', 'wish' => $wish]) ?><?php endif; ?>
  <?= \App\Core\View::partial('partials/rail', ['title' => 'You may also like in ' . $deptName, 'items' => $rails['more'] ?? [], 'link' => null, 'theme' => 'plain', 'wish' => $wish]) ?>
  <section class="ad-cats" aria-labelledby="pdp-dept-h">
    <header class="ad-cats-head"><h2 id="pdp-dept-h">Explore More Departments</h2><a class="see-all" href="/categories">All categories <?= icon('arrow-right', 16) ?></a></header>
    <div class="ad-cats-grid"><?php foreach (\App\Repositories\Banners::categoryAds(end($chain) ?: null, 6) as $c): ?><?= \App\Core\View::partial('partials/ad', ['b' => $c, 'as' => 'category']) ?><?php endforeach; ?></div>
  </section>
  <?= \App\Core\View::partial('partials/rail', ['title' => 'Recently viewed', 'items' => $recent, 'link' => null, 'theme' => 'plain', 'wish' => $wish]) ?>
</div>
