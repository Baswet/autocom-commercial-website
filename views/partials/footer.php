<?php
$tree = \App\Repositories\Catalog::tree();
$social = array_filter([
    'facebook' => ['Facebook', biz('facebook_url')], 'instagram' => ['Instagram', biz('instagram_url')], 'tiktok' => ['TikTok', biz('tiktok_url')],
    'youtube' => ['YouTube', biz('youtube_url')], 'x' => ['X', biz('x_url')], 'linkedin' => ['LinkedIn', biz('linkedin_url')],
], fn ($s) => $s[1]);
$brands = array_slice(\App\Repositories\Products::brands(), 0, 32);
$wa = whatsapp_link('Hello AutoCom, I have a question.');
?>
<svg class="sep-wave news-wave" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40V22C240 2 480 2 720 18s480 26 720 4V40Z" fill="#0b4ea2"/></svg>
<section class="news-band" aria-labelledby="news-h">
  <div class="wrap news-in">
    <div class="news-copy">
      <h2 id="news-h"><?= icon('mail', 22) ?> New to <?= e(brand_name()) ?>?</h2>
      <p>Get our new arrivals and tech picks by email. You can unsubscribe at any time — see our <a href="/privacy">privacy notice</a>.</p>
    </div>
    <form class="news-form" method="post" action="/newsletter">
      <?= csrf_field() ?><input type="hidden" name="_ts" value="<?= time() ?>"><input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <input type="hidden" name="return" value="<?= e(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/') ?>">
      <label class="sr-only" for="news-email">Email address</label>
      <input id="news-email" type="email" name="email" required maxlength="190" placeholder="Enter your email address" autocomplete="email">
      <button class="btn news-btn" type="submit">Subscribe</button>
      <label class="news-consent"><input type="checkbox" name="consent" value="1" required> I agree to receive emails from <?= e(brand_name()) ?>.</label>
    </form>
    <div class="news-help">
      <p class="news-help-h"><?= icon('help', 20) ?> Need help?</p>
      <p><a href="/support">Help Center</a><?php if (biz('phone')): ?> · <a href="<?= e(tel_link(biz('phone'))) ?>"><?= e(biz('phone')) ?></a><?php endif; ?></p>
    </div>
  </div>
</section>
<footer class="ftr">
  <div class="ftr-top">
    <div class="wrap ftr-top-in">
      <a class="brand brand-light" href="/"><?= \App\Core\View::partial('partials/logo') ?></a>
      <div class="ftr-cta">
        <p><strong>Need help choosing?</strong> Talk to the AutoCom team about laptops, gaming setups, networks or CCTV.</p>
        <div class="ftr-cta-btns">
          <?php if ($wa): ?><a class="btn btn-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?> WhatsApp</a><?php endif; ?>
          <?php if (biz('phone')): ?><a class="btn btn-ghost-light" href="<?= e(tel_link(biz('phone'))) ?>"><?= icon('phone', 18) ?> <?= e(biz('phone')) ?></a><?php endif; ?>
          <a class="btn btn-ghost-light" href="/contact"><?= icon('chat', 18) ?> Contact form</a>
        </div>
      </div>
    </div>
  </div>
  <div class="wrap ftr-grid">
    <nav aria-label="Customer service">
      <h2 class="ftr-h">Customer service</h2>
      <ul>
        <li><a href="/support">Help Center</a></li>
        <li><a href="/contact">Contact us</a></li>
        <li><a href="/support#delivery">Shipping &amp; delivery</a></li>
        <li><a href="/support#returns">Returns &amp; refunds</a></li>
        <li><a href="/support#faq">Frequently asked questions</a></li>
        <li><a href="/warranty">Warranty &amp; repairs</a></li>
      </ul>
    </nav>
    <nav aria-label="Shopping information">
      <h2 class="ftr-h">Shopping information</h2>
      <ul>
        <li><a href="/support#ordering">How to order</a></li>
        <li><a href="/account/orders">Track your order</a></li>
        <li><a href="/support#payment">Payment information</a></li>
        <li><a href="/support#delivery">Delivery &amp; collection</a></li>
        <li><a href="/account/wishlist">Saved items</a></li>
      </ul>
    </nav>
    <nav aria-label="Discover AutoCom">
      <h2 class="ftr-h">Discover AutoCom</h2>
      <ul>
        <li><a href="/categories">Product categories</a></li>
        <li><a href="#ftr-brands">Featured brands</a></li>
        <li><a href="/new-arrivals">Latest arrivals</a></li>
        <li><a href="/deals">Special deals</a></li>
        <li><a href="/gaming">Gaming Zone</a></li>
      </ul>
      <h2 class="ftr-h ftr-h2">About AutoCom</h2>
      <ul>
        <li><a href="/about">About us</a></li>
        <li><a href="/privacy">Privacy notice</a></li>
        <li><a href="/image-credits">Image credits</a></li>
      </ul>
    </nav>
    <div>
      <h2 class="ftr-h">Contact us</h2>
      <address class="ftr-contact">
        <p><span>Business name</span> <?= e(biz('legal_name') ?: brand_name()) ?><?= biz_unverified('legal_name') ? ' <span class="tag-unverified">Unverified</span>' : '' ?></p>
        <?php if (biz('address_line')): ?><p><span>Address</span> <?= biz_html('address_line') ?><?php if (biz('address_detail')): ?>, <?= biz_html('address_detail') ?><?php endif; ?><?php if (biz('city')): ?>, <?= e(biz('city')) ?><?php endif; ?></p><?php endif; ?>
        <?php if (biz('phone')): ?><p><span>Phone</span> <a href="<?= e(tel_link(biz('phone'))) ?>"><?= e(biz('phone')) ?></a><?php if (biz('phone_secondary')): ?> · <a href="<?= e(tel_link(biz('phone_secondary'))) ?>"><?= e(biz('phone_secondary')) ?></a><?php endif; ?></p><?php endif; ?>
        <?php if (biz('whatsapp_number')): ?><p><span>WhatsApp</span> <?= e(biz('whatsapp_number')) ?></p><?php endif; ?>
        <?php if (biz('email')): ?><p><span>Email</span> <a href="mailto:<?= e(biz('email')) ?>"><?= e(biz('email')) ?></a><?= biz_unverified('email') ? ' <span class="tag-unverified">Unverified</span>' : '' ?></p><?php endif; ?>
        <?php if (biz('opening_hours')): ?><p><span>Hours</span> <?= nl2br(e(biz('opening_hours'))) ?></p><?php endif; ?>
      </address>
      <?php if ($social): ?>
        <h2 class="ftr-h">Join us on</h2>
        <ul class="ftr-social">
          <?php foreach ($social as $k => [$label, $href]): ?><li><a href="<?= e($href) ?>" rel="noopener" target="_blank" aria-label="<?= e(brand_name() . ' on ' . $label) ?>"><?= icon($k, 20) ?></a></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
  <div class="wrap ftr-pay">
    <h2 class="ftr-h">Payment</h2>
    <ul class="pay-list">
      <li><?= icon('store', 18) ?> Pay at the shop when you collect</li>
      <li><?= icon('truck', 18) ?> Pay on delivery</li>
      <li class="pay-soon"><?= icon('lock', 18) ?> Online payment: not available yet — nothing is charged on this website</li>
    </ul>
  </div>
  <div class="wrap ftr-depts">
    <h2 class="ftr-h">Departments</h2>
    <ul><?php foreach ($tree as $d): ?><li><a href="<?= e($d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug']) ?>"><?= e($d['name']) ?></a></li><?php endforeach; ?></ul>
  </div>
  <?php if ($brands): ?>
  <div class="wrap ftr-brands" id="ftr-brands">
    <h2 class="ftr-h">Brands</h2>
    <ul><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><?= e($b['brand']) ?></a></li><?php endforeach; ?></ul>
  </div>
  <?php endif; ?>
  <div class="wrap ftr-base">
    <p>© <?= date('Y') ?> <?= e(biz('legal_name') ?: brand_name()) ?>. All rights reserved.</p>
    <p>Product names, logos and brands belong to their owners. Listing a brand does not mean AutoCom is an authorised dealer. Product photos are credited on each product page.</p>
  </div>
</footer>
