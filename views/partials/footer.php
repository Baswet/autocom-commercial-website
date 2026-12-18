<?php
$tree = \App\Repositories\Catalog::tree();
$social = array_filter([
    'facebook' => ['Facebook', biz('facebook_url')], 'instagram' => ['Instagram', biz('instagram_url')], 'tiktok' => ['TikTok', biz('tiktok_url')],
    'youtube' => ['YouTube', biz('youtube_url')], 'x' => ['X', biz('x_url')], 'linkedin' => ['LinkedIn', biz('linkedin_url')],
], fn ($s) => $s[1]);
$brands = array_slice(\App\Repositories\Products::brands(), 0, 32);
$wa = whatsapp_link('Hello AutoCom, I have a question.');
?>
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
    <nav aria-label="Need help?">
      <h2 class="ftr-h">Need help?</h2>
      <ul>
        <li><a href="/support">Help Center</a></li>
        <li><a href="/contact">Contact us</a></li>
        <li><a href="/warranty">Warranty &amp; repairs</a></li>
        <li><a href="/account/orders">Track your order</a></li>
      </ul>
    </nav>
    <nav aria-label="Useful links">
      <h2 class="ftr-h">Useful links</h2>
      <ul>
        <li><a href="/support#ordering">How to order</a></li>
        <li><a href="/support#delivery">Delivery &amp; collection</a></li>
        <li><a href="/support#payment">Payment</a></li>
        <li><a href="/deals">Deals</a></li>
      </ul>
    </nav>
    <nav aria-label="About AutoCom">
      <h2 class="ftr-h">About AutoCom</h2>
      <ul>
        <li><a href="/about">About us</a></li>
        <li><a href="/categories">All categories</a></li>
        <li><a href="/new-arrivals">New arrivals</a></li>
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
  <div class="wrap ftr-depts">
    <h2 class="ftr-h">Departments</h2>
    <ul><?php foreach ($tree as $d): ?><li><a href="<?= e($d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug']) ?>"><?= e($d['name']) ?></a></li><?php endforeach; ?></ul>
  </div>
  <?php if ($brands): ?>
  <div class="wrap ftr-brands">
    <h2 class="ftr-h">Brands</h2>
    <ul><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><?= e($b['brand']) ?></a></li><?php endforeach; ?></ul>
  </div>
  <?php endif; ?>
  <div class="wrap ftr-base">
    <p>© <?= date('Y') ?> <?= e(biz('legal_name') ?: brand_name()) ?>. All rights reserved.</p>
    <p>Product names, logos and brands belong to their owners. Listing a brand does not mean AutoCom is an authorised dealer. Product photos are credited on each product page.</p>
  </div>
</footer>
