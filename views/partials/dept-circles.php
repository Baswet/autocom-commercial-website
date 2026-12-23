<?php
/**
 * Shop by Department — compact circular shortcuts with Christmas styling (red ring, gold inner ring, holly sprig, stars and
 * snowflakes around the circle, never over the product image). Horizontal scroll with arrows; subcategories in an expandable panel.
 * @var array $tree (Catalog::tree())
 */
$treeBy = array_column($tree ?? [], null, 'slug');
$deps = [
    ['computing', 'Computing', 'Laptops, desktops & mini PCs', '/category/computing', 'cut/laptop.webp'],
    ['gaming', 'Gaming', 'Consoles, controllers & RTX', '/gaming', 'cut/dualsense.webp'],
    ['phones-tablets', 'Phones & Tablets', 'Smartphones, iPhones & tablets', '/category/phones-tablets', 'cut/iphone-16.webp'],
    ['components-storage', 'Components & Storage', 'SSDs, memory & upgrades', '/category/components-storage', 'cut/storage.webp'],
    ['networking', 'Networking', 'Routers, Wi-Fi & switches', '/category/networking', 'cut/router.webp'],
    ['audio-entertainment', 'Audio & Video', 'Headphones, speakers & streaming', '/category/audio-entertainment', 'cut/apple-tv-4k.webp'],
    ['monitors-displays', 'Monitors & TVs', 'Screens for work & play', '/category/monitors-displays', 'cut/tv.webp'],
    ['cameras-photography', 'Cameras & Drones', 'Capture every moment', '/category/cameras-photography', 'cut/canon-eos-2000d.webp'],
    ['accessories-peripherals', 'Accessories & Peripherals', 'Mice, keyboards & more', '/category/accessories-peripherals', 'cut/mx-master-3s.webp'],
    ['deals', 'Special Offers', 'Christmas prices, live now', '/deals', null],
];
$holly = '<svg class="dc-holly" viewBox="0 0 48 40" aria-hidden="true"><path class="lf" d="M24 22c-6-1-12-6-14-13 3 2 6 1 8 3 0-3 2-5 1-8 4 4 6 11 5 18z"/><path class="lf" d="M24 22c6-1 12-6 14-13-3 2-6 1-8 3 0-3-2-5-1-8-4 4-6 11-5 18z"/><circle class="br" cx="20" cy="27" r="4.2"/><circle class="br" cx="28" cy="27" r="4.2"/><circle class="br" cx="24" cy="33" r="4.2"/></svg>';
$star = '<svg class="dc-star" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 1l2.4 5.8 6.1.5-4.7 4 1.5 6L10 14l-5.3 3.3 1.5-6-4.7-4 6.1-.5z"/></svg>';
$flake = '<svg class="dc-flake" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 1v18M2.2 5.5l15.6 9M2.2 14.5l15.6-9M8 3l2 2 2-2M8 17l2-2 2 2"/></svg>';
$gift = '<svg class="dc-gift" viewBox="0 0 64 64" aria-hidden="true"><rect x="10" y="26" width="44" height="30" rx="3" class="bx"/><rect x="6" y="18" width="52" height="11" rx="3" class="lid"/><rect x="28" y="18" width="8" height="38" class="rb"/><path class="bow" d="M32 18c-4-9-15-10-15-3 0 5 9 4 15 3zM32 18c4-9 15-10 15-3 0 5-9 4-15 3z"/></svg>';
?>
<section class="dc" aria-labelledby="dc-h">
  <header class="dc-head">
    <div><h2 id="dc-h"><?= $star ?> Shop by Department</h2><p>Merry Christmas from AutoCom: find your gift by department.</p></div>
    <a class="dc-all" href="/categories">All categories <?= icon('arrow-right', 14) ?></a>
  </header>
  <div class="rail-body dc-rail">
    <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
    <ul class="rail-track dc-track" tabindex="0" aria-label="Departments">
      <?php foreach ($deps as $i => [$slug, $name, $tag, $url, $img]): ?>
        <li class="dc-item">
          <a class="dc-link" href="<?= e($url) ?>">
            <span class="dc-ring<?= $slug === 'deals' ? ' dc-offers' : '' ?>">
              <span class="dc-disc"><?php if ($img): ?><img src="/assets/banners/<?= e($img) ?>" alt="" width="160" height="160" loading="lazy" decoding="async"><?php else: ?><?= $gift ?><?php endif; ?></span>
              <?= $holly ?><?= $i % 2 ? $flake : $star ?>
            </span>
            <strong><?= e($name) ?></strong>
            <small><?= e($tag) ?></small>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
  </div>
  <details class="dc-more">
    <summary>Browse subcategories <?= icon('chevron-down', 16) ?></summary>
    <div class="dc-subs">
      <?php foreach ($deps as [$slug, $name, , $url]): if (empty($treeBy[$slug]['children'])) { continue; } ?>
        <div class="dc-sub"><a class="dc-sub-h" href="<?= e($url) ?>"><?= e($name) ?></a>
          <ul><?php foreach (array_slice($treeBy[$slug]['children'], 0, 6) as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?></ul>
        </div>
      <?php endforeach; ?>
    </div>
  </details>
</section>
