<?php
$cats = \App\Repositories\Catalog::categories();
$social = array_filter([
    'facebook' => ['Facebook', biz('facebook_url')], 'instagram' => ['Instagram', biz('instagram_url')], 'tiktok' => ['TikTok', biz('tiktok_url')],
    'youtube' => ['YouTube', biz('youtube_url')], 'x' => ['X', biz('x_url')], 'linkedin' => ['LinkedIn', biz('linkedin_url')],
], fn ($s) => $s[1]);
?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a class="logo" href="/"><svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="9" fill="#111318"/><path d="M9 22 15 9h2l6 13h-3.2l-1.3-3h-5l-1.3 3H9Zm5.6-5.6h3.2L16.2 12.6l-1.6 3.8Z" fill="#fff"/><circle cx="24.5" cy="9" r="2" fill="#16B8D4"/></svg><span>Auto<b>Com</b></span></a>
      <p class="muted"><?= biz('tagline') ? biz_html('tagline') : 'Computers, electronics and accessories for work, learning and everyday life.' ?></p>
      <?php if ($social): ?>
        <ul class="social" aria-label="Social media">
          <?php foreach ($social as $k => [$label, $href]): ?>
            <li><a href="<?= e($href) ?>" rel="noopener" target="_blank" aria-label="<?= e(brand_name() . ' on ' . $label) ?>"><?= icon($k, 18) ?></a></li>
          <?php endforeach; ?>
        </ul>
        <?php if (biz_unverified('facebook_url')): ?><p class="tiny"><span class="tag-unverified">Unverified social links</span></p><?php endif; ?>
      <?php endif; ?>
    </div>
    <nav aria-label="Shop">
      <h2 class="footer-h">Shop</h2>
      <ul>
        <li><a href="/shop">All products</a></li>
        <li><a href="/new-arrivals">New arrivals</a></li>
        <?php foreach (array_slice($cats, 0, 5) as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?>
      </ul>
    </nav>
    <nav aria-label="Help">
      <h2 class="footer-h">Help</h2>
      <ul>
        <li><a href="/contact">Contact &amp; enquiries</a></li>
        <li><a href="/quote">Request a quotation</a></li>
        <li><a href="/about">About &amp; support</a></li>
        <?php if (biz('warranty_policy') || biz('returns_policy') || biz('delivery_policy')): ?><li><a href="/about#policies">Warranty, returns &amp; delivery</a></li><?php endif; ?>
        <li><a href="/privacy">Privacy notice</a></li>
      </ul>
    </nav>
    <div>
      <h2 class="footer-h">Visit or call</h2>
      <address>
        <?php if (biz('address_line')): ?><p><?= icon('pin', 16) ?> <span><?= biz_html('address_line') ?><?php if (biz('address_detail')): ?><br><?= biz_html('address_detail') ?><?php endif; ?><?php if (biz('city')): ?><br><?= e(biz('city')) ?><?php endif; ?></span></p><?php endif; ?>
        <?php if (biz('phone')): ?><p><?= icon('phone', 16) ?> <a href="<?= e(tel_link(biz('phone'))) ?>"><?= e(biz('phone')) ?></a><?= biz_unverified('phone') ? ' <span class="tag-unverified">Unverified</span>' : '' ?><?php if (biz('phone_secondary')): ?><span class="sep">/</span><a href="<?= e(tel_link(biz('phone_secondary'))) ?>"><?= e(biz('phone_secondary')) ?></a><?php endif; ?></p><?php endif; ?>
        <?php if (biz('opening_hours')): ?><p><?= icon('clock', 16) ?> <span><?= nl2br(e(biz('opening_hours'))) ?></span></p><?php endif; ?>
        <?php if (biz('email')): ?><p><?= icon('mail', 16) ?> <a href="mailto:<?= e(biz('email')) ?>"><?= e(biz('email')) ?></a><?= biz_unverified('email') ? ' <span class="tag-unverified">Unverified</span>' : '' ?></p><?php endif; ?>
        <?php if (!biz('address_line') && !biz('phone')): ?><p class="muted">Contact details coming soon. Please use the <a href="/contact">enquiry form</a>.</p><?php endif; ?>
      </address>
    </div>
  </div>
  <div class="container footer-base">
    <p>© <?= date('Y') ?> <?= e(biz('legal_name') ?: brand_name()) ?>. All rights reserved.</p>
    <p class="muted">Product names and brands belong to their respective owners. Listing a brand does not imply an official partnership.</p>
  </div>
</footer>
