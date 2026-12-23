<?php
/**
 * Site footer: a giant dimensional AUTOCOM wordmark over a black stage (after the Resend footer composition),
 * then a restrained lower area — brand and contact on the left, four shopping columns on the right (after Jumia's
 * footer information architecture), a slim mono brand strip, payment facts and the copyright bar.
 * Every link uses an existing route. Contact details and social links come from the business settings.
 */
$tree = \App\Repositories\Catalog::tree();
$social = array_filter([
    'facebook' => ['Facebook', biz('facebook_url')], 'instagram' => ['Instagram', biz('instagram_url')], 'tiktok' => ['TikTok', biz('tiktok_url')],
    'youtube' => ['YouTube', biz('youtube_url')], 'x' => ['X', biz('x_url')], 'linkedin' => ['LinkedIn', biz('linkedin_url')],
], fn ($s) => $s[1]);
$logos = array_slice(\App\Controllers\StoreController::brandLogos(), 0, 14);
$wa = whatsapp_link('Hello AutoCom, I have a question.');
$name = biz('legal_name') ?: brand_name();
$cols = [
    ['Customer Service', [
        ['Help Center', '/support'], ['Contact Us', '/contact'], ['Frequently Asked Questions', '/support#faq'], ['Shipping & Delivery', '/support#delivery'],
        ['Returns & Refunds', '/support#returns'], ['Warranty & Repairs', '/warranty'], ['How to Order', '/support#ordering'],
    ]],
    ['Shopping Information', [
        ['Track Your Order', '/account/orders'], ['My Account', '/account'], ['Saved Items', '/account/wishlist'], ['Shop All Products', '/shop'],
        ['Latest Arrivals', '/new-arrivals'], ['Special Deals', '/deals'], ['Payment Information', '/support#payment'], ['Collection Information', '/support#delivery'],
    ]],
    ['Explore AutoCom', [
        ['About Us', '/about'], ['Our Store', '/contact'], ['Featured Brands', '/brands'], ['Gaming Zone', '/gaming'],
        ['Product Categories', '/categories'], ['Refurbished', '/refurbished'], ['Special Offers', '/offers'], ['Image Credits', '/image-credits'],
    ]],
];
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
<footer class="afx">
  <div class="afx-stage" aria-hidden="true">
    <svg class="afx-mark" viewBox="0 0 1200 236" preserveAspectRatio="xMidYMax meet" focusable="false">
      <defs>
        <linearGradient id="afxBody" x1="0" y1="60" x2="0" y2="270" gradientUnits="userSpaceOnUse">
          <stop offset="0" stop-color="#232326"/><stop offset=".45" stop-color="#0c0c0d"/><stop offset="1" stop-color="#030303"/>
        </linearGradient>
        <linearGradient id="afxRim" x1="0" y1="56" x2="0" y2="250" gradientUnits="userSpaceOnUse">
          <stop offset="0" stop-color="#f4f4f6" stop-opacity=".95"/><stop offset=".35" stop-color="#9c9ca2" stop-opacity=".7"/>
          <stop offset=".8" stop-color="#3a3a3e" stop-opacity=".45"/><stop offset="1" stop-color="#1a1a1c" stop-opacity=".2"/>
        </linearGradient>
        <filter id="afxGloss" filterUnits="userSpaceOnUse" x="0" y="0" width="1200" height="300" color-interpolation-filters="sRGB">
          <feGaussianBlur in="SourceAlpha" stdDeviation="5" result="soft"/>
          <feSpecularLighting in="soft" surfaceScale="8" specularConstant="1.35" specularExponent="20" lighting-color="#ffffff" result="spec">
            <fePointLight x="380" y="-260" z="320"/>
          </feSpecularLighting>
          <feComposite in="spec" in2="SourceAlpha" operator="in" result="specIn"/>
          <feComponentTransfer in="specIn" result="specSoft"><feFuncA type="linear" slope=".72"/></feComponentTransfer>
          <feMorphology in="SourceAlpha" operator="erode" radius="9" result="e1"/>
          <feMorphology in="SourceAlpha" operator="erode" radius="10.6" result="e2"/>
          <feComposite in="e1" in2="e2" operator="out" result="inner"/>
          <feFlood flood-color="#b9b9bf" flood-opacity=".34"/>
          <feComposite in2="inner" operator="in" result="innerLine"/>
          <feMerge><feMergeNode in="specSoft"/><feMergeNode in="innerLine"/></feMerge>
        </filter>
        <filter id="afxHalo" filterUnits="userSpaceOnUse" x="-20" y="0" width="1240" height="320"><feGaussianBlur stdDeviation="14"/></filter>
      </defs>
      <g font-family="Inter, system-ui, sans-serif" font-weight="800" font-size="252" text-anchor="middle" letter-spacing="-4">
        <text x="600" y="262" textLength="1188" lengthAdjust="spacingAndGlyphs" fill="none" stroke="#ffffff" stroke-opacity=".07" stroke-width="10" filter="url(#afxHalo)">AUTOCOM</text>
        <text x="600" y="262" textLength="1188" lengthAdjust="spacingAndGlyphs" fill="url(#afxBody)">AUTOCOM</text>
        <text x="600" y="262" textLength="1188" lengthAdjust="spacingAndGlyphs" fill="#ffffff" filter="url(#afxGloss)">AUTOCOM</text>
        <text x="600" y="262" textLength="1188" lengthAdjust="spacingAndGlyphs" fill="none" stroke="url(#afxRim)" stroke-width="2.4">AUTOCOM</text>
      </g>
    </svg>
  </div>
  <div class="afx-floor" aria-hidden="true"></div>

  <div class="wrap afx-main">
    <div class="afx-id">
      <p class="afx-brand"><a href="/"><?= e(strtoupper(brand_name())) ?></a></p>
      <p class="afx-tag">Your destination for laptops, electronics, gaming, networking and smart technology.</p>
      <address class="afx-contact">
        <?php if (biz('address_line')): ?><p><span>Location</span><?= biz_html('address_line') ?><?php if (biz('address_detail')): ?>, <?= biz_html('address_detail') ?><?php endif; ?><?php if (biz('city')): ?>,<br><?= e(biz('city')) ?>, Kenya.<?php endif; ?></p><?php endif; ?>
        <?php if (biz('phone')): ?><p><span>Contact</span><a href="<?= e(tel_link(biz('phone'))) ?>"><?= e(biz('phone')) ?></a><?php if (biz('phone_secondary')): ?><br><a href="<?= e(tel_link(biz('phone_secondary'))) ?>"><?= e(biz('phone_secondary')) ?></a><?php endif; ?></p><?php endif; ?>
        <?php if (biz('whatsapp_number') && $wa): ?><p><span>WhatsApp</span><a href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= e(biz('whatsapp_number')) ?></a></p><?php endif; ?>
        <?php if (biz('opening_hours')): ?><p><span>Opening hours</span><?= nl2br(e(biz('opening_hours'))) ?></p><?php endif; ?>
      </address>
      <p class="afx-status"><i aria-hidden="true"></i> <b>AutoCom customer support</b> · Available during business hours</p>
      <ul class="afx-social">
        <?php foreach ($social as $k => [$label, $href]): ?><li><a href="<?= e($href) ?>" rel="noopener" target="_blank" aria-label="<?= e(brand_name() . ' on ' . $label) ?>"><?= icon($k, 16) ?></a></li><?php endforeach; ?>
        <?php if ($wa): ?><li><a href="<?= e($wa) ?>" rel="noopener" target="_blank" aria-label="Chat with <?= e(brand_name()) ?> on WhatsApp"><?= icon('whatsapp', 16) ?></a></li><?php endif; ?>
        <?php if (biz('phone')): ?><li><a href="<?= e(tel_link(biz('phone'))) ?>" aria-label="Call <?= e(brand_name()) ?>"><?= icon('phone', 16) ?></a></li><?php endif; ?>
      </ul>
    </div>

    <div class="afx-nav">
      <?php foreach ($cols as [$h, $links]): ?>
        <details class="afx-col" open>
          <summary><h2><?= e($h) ?></h2><?= icon('chevron-down', 16) ?></summary>
          <ul><?php foreach ($links as [$t, $u]): ?><li><a href="<?= e($u) ?>"><?= e($t) ?></a></li><?php endforeach; ?></ul>
        </details>
      <?php endforeach; ?>
      <details class="afx-col" open>
        <summary><h2>Shop Departments</h2><?= icon('chevron-down', 16) ?></summary>
        <ul>
          <?php foreach ($tree as $d): ?><li><a href="<?= e($d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug']) ?>"><?= e($d['name']) ?></a></li><?php endforeach; ?>
          <li class="afx-all"><a href="/categories">All departments <?= icon('arrow-right', 13) ?></a></li>
        </ul>
      </details>
    </div>
  </div>

  <?php if ($logos): ?>
  <div class="wrap afx-brands" id="ftr-brands">
    <h2>Featured brands</h2>
    <ul>
      <?php foreach ($logos as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>" title="<?= e($b['brand']) ?>"><img<?= in_array($b['logo'], ['brands/lenovo.svg', 'brands/xiaomi.svg', 'brands/huawei.png', 'brands/ugreen.png'], true) ? ' class="afx-box"' : '' ?> src="/assets/<?= e($b['logo']) ?>" alt="<?= e($b['brand']) ?>" width="72" height="24" loading="lazy" decoding="async"></a></li><?php endforeach; ?>
    </ul>
    <a class="afx-more" href="/brands">Explore all brands <?= icon('arrow-right', 13) ?></a>
  </div>
  <?php endif; ?>

  <div class="wrap afx-pay">
    <h2>Payment</h2>
    <ul>
      <li><?= icon('store', 15) ?> Pay at the shop when you collect</li>
      <li><?= icon('truck', 15) ?> Pay on delivery</li>
      <li class="afx-soon"><?= icon('lock', 15) ?> Online payment is not available yet — nothing is charged on this website</li>
    </ul>
  </div>

  <div class="wrap afx-base">
    <p>© <?= date('Y') ?> <?= e($name) ?>. All rights reserved.</p>
    <p class="afx-legal"><a href="/privacy">Privacy Notice</a><span aria-hidden="true">|</span><a href="/about#policies">Terms</a><span aria-hidden="true">|</span><a href="/image-credits">Image Credits</a></p>
    <p class="afx-note">Product names, logos and brands belong to their respective owners. Listing a brand does not mean AutoCom is an authorised dealer.</p>
  </div>
</footer>
