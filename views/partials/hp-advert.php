<?php
/**
 * HP promotional poster (recreated from design-references/hp-advert/reference-original.png): navy-to-purple-to-orange field,
 * glowing dots, blue arcs behind the laptop, HP logo, screen-size callout on the left; headline, price and spec icons on the right.
 * Product, prices and specs come from the catalogue record (hp-probook-450-g10-laptop). The whole poster links to the product.
 * @var ?array $p
 */
if (empty($p) || ($now = shown_price($p)) === null) {
    return;
}
$d = deal_info($p);
[$whole] = explode('.', number_format($now, 2));
$ic = [
    'cpu' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="6" width="12" height="12" rx="1.5"/><rect x="9.5" y="9.5" width="5" height="5"/><path d="M9 2v3M12 2v3M15 2v3M9 19v3M12 19v3M15 19v3M2 9h3M2 12h3M2 15h3M19 9h3M19 12h3M19 15h3"/></svg>',
    'screen' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="4" width="19" height="12.5" rx="1.5"/><path d="M8 20.5h8M12 16.5v4"/></svg>',
    'win' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5.2 10.5 4v7.3H3zM12 3.8 21 2.5v8.8h-9zM3 12.7h7.5V20L3 18.8zM12 12.7h9v8.8L12 20.2z"/></svg>',
    'ram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="9" rx="1"/><path d="M5 10v3M8 10v3M11 10v3M14 10v3M17 10v3M4 16v2.5M20 16v2.5"/></svg>',
    'ssd' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="6" width="19" height="12" rx="2"/><rect x="5.5" y="9" width="9" height="6" rx="1"/><circle cx="18" cy="12" r="1"/></svg>',
    'keys' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="1.5"/><path d="M5.5 9.5h1M9 9.5h1M12.5 9.5h1M16 9.5h2.5M5.5 12.5h1M9 12.5h1M12.5 12.5h1M16 12.5h2.5M7 15.5h10"/></svg>',
];
// Verified from the product record's specs (Display, Processor, Memory, Storage, Keyboard, Operating system).
$left = [['cpu', '13th Gen Intel Core i5 / i7'], ['screen', '15.6" Full HD display'], ['win', 'Windows 11 Pro']];
$right = [['ram', '8GB / 16GB DDR4 RAM'], ['ssd', '512GB SSD'], ['keys', 'Numeric keypad']];
?>
<a class="hpad" href="/product/<?= e($p['slug']) ?>" aria-label="<?= e($p['name']) ?>, <?= e(format_kes($now)) ?><?= $d ? ', was ' . e(format_kes($d['was'])) : '' ?>. View product">
  <span class="hpad-bg" aria-hidden="true"></span>
  <span class="hpad-dots" aria-hidden="true"></span>
  <svg class="hpad-arcs" viewBox="0 0 900 400" preserveAspectRatio="none" aria-hidden="true">
    <path class="a1" d="M0 300 H300 C330 300 340 250 400 235 C470 220 560 232 640 262 C700 285 720 330 700 360 C680 392 600 398 470 398 H0 Z"/>
    <path class="a2" d="M0 330 H330 C352 330 360 292 410 280 C470 266 560 276 620 300 C668 320 676 352 650 372 C620 392 560 395 460 395 H0 Z"/>
    <path class="a3" d="M0 352 H360 C380 352 392 322 430 314 C480 304 560 312 600 330 C630 344 632 364 608 376 C580 388 520 390 450 390 H0 Z"/>
  </svg>
  <span class="hpad-left">
    <img class="hpad-logo" src="/assets/banners/promo/hp-logo-white.svg" alt="HP" width="120" height="120">
    <span class="hpad-size" aria-hidden="true"><b>15.6"</b><i></i></span>
    <img class="hpad-laptop" src="/assets/banners/promo/hp-probook-450-g10.webp" alt="HP ProBook 450 G10 laptop" width="1100" height="844" loading="lazy" decoding="async">
    <span class="hpad-call" aria-hidden="true"><b>Full-size<br>keyboard</b><i></i></span>
  </span>
  <span class="hpad-right">
    <span class="hpad-top">
      <span class="hpad-head"><b>ProBook</b><b>450 G10</b></span>
      <span class="hpad-price">
        <span class="hpad-now"><small>KSh</small> <?= e($whole) ?></span>
        <?php if ($d): ?><span class="hpad-was"><s><?= e(format_kes($d['was'])) ?></s> <em>-<?= (int) $d['off'] ?>%</em></span><?php endif; ?>
        <span class="hpad-line">Business performance, built to last.</span>
      </span>
    </span>
    <span class="hpad-specs">
      <span class="hpad-col"><?php foreach ($left as [$k, $t]): ?><span class="hpad-spec"><?= $ic[$k] ?><span><?= e($t) ?></span></span><?php endforeach; ?></span>
      <span class="hpad-col"><?php foreach ($right as [$k, $t]): ?><span class="hpad-spec"><?= $ic[$k] ?><span><?= e($t) ?></span></span><?php endforeach; ?></span>
    </span>
  </span>
</a>
