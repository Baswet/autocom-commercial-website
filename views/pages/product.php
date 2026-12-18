<?php
$wish = \App\Core\Customer::wishlistIds();
$off = (!empty($p['previous_price']) && $p['price'] !== null && (float) $p['previous_price'] > (float) $p['price'])
    ? (int) round(100 - ((float) $p['price'] / (float) $p['previous_price']) * 100) : 0;
$canBuy = $p['availability'] !== 'out_of_stock';
$isCatalogue = ($p['listing_type'] ?? 'stock') === 'catalogue';
$wa = whatsapp_link('Hello AutoCom, I am interested in: ' . $p['name'] . ' (' . base_url('/product/' . $p['slug']) . ')');
$desc = trim((string) $p['description']);
$credits = array_values(array_filter(array_column($images, 'credit')));
if (!$images && !empty($p['rep_credit'])) {
    $credits[] = $p['rep_credit'];
}
$warranty = $p['warranty'] ?: biz('warranty_policy');
?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>

  <div class="pdp">
    <section class="pdp-main">
      <div class="gallery" data-gallery>
        <div class="gallery-stage">
          <?php if ($images): ?>
            <img src="/<?= e($images[0]['path_large']) ?>" alt="<?= e($images[0]['alt_text'] ?: $p['name']) ?>" width="<?= (int) $images[0]['width'] ?>" height="<?= (int) $images[0]['height'] ?>" fetchpriority="high" data-stage>
          <?php elseif (!empty($p['rep_image'])): ?>
            <img src="/<?= e(str_replace('-sm.jpg', '.jpg', $p['rep_image'])) ?>" alt="<?= e(($p['category_name'] ?? 'Product') . ' — similar model') ?>" width="800" height="800" fetchpriority="high" data-stage>
          <?php else: ?>
            <span class="ph ph-lg" data-icon="<?= e($p['category_icon'] ?? 'grid') ?>"><?= icon($p['category_icon'] ?? 'grid', 96) ?><small><?= e($p['brand'] ?: brand_name()) ?></small><em><?= e($p['model'] ?? '') ?></em></span>
          <?php endif; ?>
          <?php if ($off > 0): ?><span class="badge-off">-<?= $off ?>%</span><?php endif; ?>
        </div>
        <?php if (!$images && !empty($p['rep_image'])): ?><?php $isSoft = str_contains($p['rep_image'], '/operating-systems-') || str_contains($p['rep_image'], '/office-productivity-') || str_contains($p['rep_image'], '/security-software-'); ?><p class="rep-note"><?php if ($isSoft): ?>Digital licence: the photo shows the kind of device it runs on; you receive a licence for the <?= e(trim(($p['brand'] ?? '') . ' ' . ($p['model'] ?? ''))) ?> named on this page.<?php else: ?>Photo shows a similar model; you receive the <?= e(trim(($p['brand'] ?? '') . ' ' . ($p['model'] ?? ''))) ?> named on this page.<?php endif; ?></p><?php endif; ?>
        <?php if (count($images) > 1): ?>
          <ul class="gallery-thumbs" aria-label="Product photos">
            <?php foreach ($images as $i => $img): ?>
              <li><button type="button" data-src="/<?= e($img['path_large']) ?>" data-alt="<?= e($img['alt_text'] ?: $p['name']) ?>" aria-label="Show photo <?= $i + 1 ?>"<?= $i ? '' : ' aria-current="true"' ?>><img src="/<?= e($img['path_small']) ?>" alt="" width="64" height="64" loading="lazy"></button></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <p class="share muted small">Share: <a href="https://wa.me/?text=<?= e(rawurlencode($p['name'] . ' ' . base_url('/product/' . $p['slug']))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?> WhatsApp</a> <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode(base_url('/product/' . $p['slug']))) ?>" target="_blank" rel="noopener"><?= icon('facebook', 16) ?> Facebook</a></p>
      </div>

      <div class="pdp-info">
        <div class="pdp-tags">
          <?php if (!empty($p['is_demo']) && !is_prod()): ?><span class="tag tag-demo">Demo item</span><?php endif; ?>
          <?php if ($p['is_new']): ?><span class="tag tag-new">New arrival</span><?php endif; ?>
          <?php if (!$isCatalogue): ?><span class="tag tag-shop">In our shop</span><?php endif; ?>
          <?php if (!empty($p['item_condition']) && $p['item_condition'] !== 'New'): ?><span class="tag"><?= e($p['item_condition']) ?></span><?php endif; ?>
        </div>
        <h1 class="pdp-title"><?= e($p['name']) ?></h1>
        <p class="pdp-meta">
          <?php if ($p['brand']): ?>Brand: <a href="/shop?brand[]=<?= e(rawurlencode($p['brand'])) ?>"><?= e($p['brand']) ?></a><?php endif; ?>
          <?php if ($p['model']): ?> <span>| Model: <?= e($p['model']) ?></span><?php endif; ?>
          <?php if ($p['sku']): ?> <span>| SKU: <?= e($p['sku']) ?></span><?php endif; ?>
        </p>
        <hr>
        <div class="pdp-price">
          <?php if ($p['price'] !== null): ?>
            <strong><?= e(format_kes($p['price'])) ?></strong>
            <?php if ($off > 0): ?><s><?= e(format_kes($p['previous_price'])) ?></s> <span class="badge-off badge-inline">-<?= $off ?>%</span><?php endif; ?>
          <?php else: ?>
            <?php if ($p['market_price'] !== null): ?>
              <strong><?= e(format_kes($p['market_price'])) ?></strong>
              <p class="pdp-ind"><?= icon('alert', 16) ?><span><strong>Indicative market price</strong> — researched from <?= e($p['market_price_source'] ?: 'a Kenyan retailer') ?><?= $p['market_price_date'] ? ' on ' . e(date('j M Y', strtotime($p['market_price_date']))) : '' ?>. Prices vary by configuration; AutoCom confirms its own price and stock when we call you.</span></p>
            <?php else: ?>
              <strong class="por">Price on request</strong>
              <p class="muted small">Add it to your cart and send the order — we call you with today’s price before anything is confirmed.</p>
            <?php endif; ?>
          <?php endif; ?>
        </div>
        <p class="pdp-stock st-<?= e($p['availability']) ?>"><?= icon($canBuy ? 'check' : 'alert', 16) ?> <?= e(availability_label($p['availability'])) ?><?= $isCatalogue && $canBuy ? ' · stock confirmed when you order' : '' ?></p>
        <?php if ($p['short_description']): ?><p class="pdp-short"><?= e($p['short_description']) ?></p><?php endif; ?>

        <?php if ($canBuy): ?>
          <form class="pdp-buy" method="post" action="/cart/add" data-add>
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
            <input type="hidden" name="return" value="/product/<?= e($p['slug']) ?>">
            <div class="qty-step">
              <button type="button" data-step="-1" aria-label="Decrease quantity"><?= icon('minus', 16) ?></button>
              <label class="sr-only" for="buy-qty">Quantity</label>
              <input id="buy-qty" type="number" name="qty" value="1" min="1" max="20" inputmode="numeric">
              <button type="button" data-step="1" aria-label="Increase quantity"><?= icon('plus', 16) ?></button>
            </div>
            <button class="btn btn-primary btn-lg btn-grow" type="submit"><?= icon('cart', 20) ?> Add to cart</button>
          </form>
        <?php else: ?>
          <a class="btn btn-primary btn-lg btn-block" href="/contact?type=availability&amp;product=<?= e($p['slug']) ?>">Notify me when available</a>
        <?php endif; ?>
        <div class="pdp-alt">
          <form method="post" action="/wishlist/toggle" data-wish>
            <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="return" value="/product/<?= e($p['slug']) ?>">
            <button class="btn btn-ghost wish-btn wish-text" type="submit" aria-pressed="<?= $inWishlist ? 'true' : 'false' ?>"><?= icon('heart', 18) ?> <span><?= $inWishlist ? 'Saved' : 'Save for later' ?></span></button>
          </form>
          <?php if ($wa): ?><a class="btn btn-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?> Order on WhatsApp</a><?php endif; ?>
          <form method="post" action="/quote/add"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>"><button class="btn btn-ghost" type="submit"><?= icon('quote', 18) ?> Add to quotation</button></form>
        </div>
      </div>
    </section>

    <aside class="pdp-side">
      <div class="side-box">
        <h2>Delivery &amp; returns</h2>
        <div class="side-row"><?= icon('store', 22) ?><div><strong>Collect at the shop</strong><p><?= e(biz('address_line') ?: 'Our Nakuru shop') ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?>. Pay when you collect.</p></div></div>
        <div class="side-row"><?= icon('truck', 22) ?><div><strong>Delivery</strong><p><?= biz('delivery_policy') ? biz_html('delivery_policy') : 'Delivery can be arranged — we confirm the cost and timing when we call you.' ?></p></div></div>
        <div class="side-row"><?= icon('shield', 22) ?><div><strong>Warranty</strong><p><?= $warranty ? nl2br(e($warranty)) : 'Warranty terms are confirmed with you when we confirm the order.' ?></p></div></div>
        <?php if (biz('returns_policy')): ?><div class="side-row"><?= icon('package', 22) ?><div><strong>Returns</strong><p><?= biz_html('returns_policy') ?></p></div></div><?php endif; ?>
      </div>
      <div class="side-box">
        <h2>Need help?</h2>
        <?php if (biz('phone')): ?><p><?= icon('phone', 16) ?> <a href="<?= e(tel_link(biz('phone'))) ?>"><?= e(biz('phone')) ?></a></p><?php endif; ?>
        <p><?= icon('chat', 16) ?> <a href="/contact?type=product&amp;product=<?= e($p['slug']) ?>">Ask a question about this item</a></p>
        <p><?= icon('tool', 16) ?> <a href="/warranty">Repairs &amp; warranty</a></p>
      </div>
    </aside>
  </div>

  <div class="pdp-details">
    <nav class="pdp-tabs" aria-label="Product sections">
      <?php if ($desc): ?><a href="#details">Product details</a><?php endif; ?>
      <?php if ($specs): ?><a href="#specs">Specifications</a><?php endif; ?>
      <a href="#reviews">Customer feedback</a>
      <a href="#ordering">How to order</a>
    </nav>
    <?php if ($desc): ?>
      <section class="box" id="details"><h2>Product details</h2><div class="prose"><?php foreach (preg_split('/\R{2,}/', $desc) as $para): ?><p><?= nl2br(e($para)) ?></p><?php endforeach; ?></div></section>
    <?php endif; ?>
    <?php if ($specs): ?>
      <section class="box" id="specs">
        <h2>Specifications</h2>
        <table class="spec-table"><tbody>
          <?php foreach ($specs as $s): ?><tr><th scope="row"><?= e($s[0]) ?></th><td><?= e($s[1]) ?></td></tr><?php endforeach; ?>
        </tbody></table>
        <?php if ($isCatalogue): ?><p class="muted small">Specifications are taken from the manufacturer’s published information. Exact configuration, colour and stock are confirmed when we confirm your order.</p><?php endif; ?>
      </section>
    <?php endif; ?>
    <section class="box" id="reviews">
      <h2>Verified customer feedback</h2>
      <div class="reviews-empty">
        <div class="rating-big"><strong>—</strong><span class="stars" aria-hidden="true">★★★★★</span><small>No ratings yet</small></div>
        <p class="muted">Ratings and reviews appear here from customers who bought this item from AutoCom.</p>
      </div>
    </section>
    <section class="box" id="ordering">
      <h2>How to order</h2>
      <ol class="steps">
        <li><strong>Add to cart</strong> and send your order — no payment online.</li>
        <li><strong>We call you</strong> to confirm price, stock and delivery or collection.</li>
        <li><strong>Pay on collection or delivery</strong> once you have checked the item.</li>
      </ol>
    </section>
    <?php if ($credits): ?>
      <p class="credits small muted">Photo credit: <?php foreach ($credits as $i => $c): ?><?= $i ? '; ' : '' ?><?= e($c) ?><?php endforeach; ?>.</p>
    <?php endif; ?>
  </div>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'You may also like', 'items' => $related, 'link' => $p['category_slug'] ? '/category/' . $p['category_slug'] : null, 'theme' => 'plain', 'wish' => $wish]) ?>
  <?= \App\Core\View::partial('partials/rail', ['title' => 'More in this department', 'items' => $also, 'link' => null, 'theme' => 'plain', 'wish' => $wish]) ?>
  <?= \App\Core\View::partial('partials/rail', ['title' => 'Recently viewed', 'items' => $recent, 'link' => null, 'theme' => 'plain', 'wish' => $wish]) ?>
</div>
