<?php
/**
 * Computing — Laptops & Computers, as a premium workstation showcase: the Dell Precision 7540 poster (light field, large black
 * heading, laptop over a big blue shape, specs listed down the right with icons, warranty line, shopping actions), the
 * Computing category links, then a horizontal row of genuine Computing product cards.
 * @var ?array $p (dell-precision-7540-mobile-workstation) @var array $items @var array $wish
 */
$cats = [['laptops', 'Laptops'], ['business-laptops', 'Business Laptops'], ['macbooks', 'MacBooks & Apple'], ['chromebooks', 'Chromebooks'], ['desktops-workstations', 'Desktops & Workstations'], ['all-in-one-mini-pcs', 'All-in-One & Mini PCs']];
$card = fn (array $x) => \App\Core\View::partial('partials/product-card', ['p' => $x, 'wish' => $wish]);
$now = $p ? shown_price($p) : null;
$d = $p ? deal_info($p) : null;
$ic = [
    'ssd' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="6" width="19" height="12" rx="2"/><rect x="5.5" y="9" width="9" height="6" rx="1"/><circle cx="18" cy="12" r="1"/></svg>',
    'cpu' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="6" width="12" height="12" rx="1.5"/><rect x="9.5" y="9.5" width="5" height="5"/><path d="M9 2v3M12 2v3M15 2v3M9 19v3M12 19v3M15 19v3M2 9h3M2 12h3M2 15h3M19 9h3M19 12h3M19 15h3"/></svg>',
    'ram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="9" rx="1"/><path d="M5 10v3M8 10v3M11 10v3M14 10v3M17 10v3M4 16v2.5M20 16v2.5"/></svg>',
    'screen' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="4" width="19" height="12.5" rx="1.5"/><path d="M8 20.5h8M12 16.5v4"/></svg>',
    'gpu' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="6" width="20" height="11" rx="1.5"/><circle cx="9" cy="11.5" r="3"/><path d="M15 9.5h4M15 12.5h4M4 17v2.5M8 17v2.5"/></svg>',
];
// Verified against the product record's specs.
$specs = [['ssd', '512GB SSD'], ['cpu', 'Intel Core i7, 9th Generation'], ['ram', '16GB RAM'], ['screen', '15.6-inch Display, Non-Touch'], ['gpu', 'NVIDIA Quadro T2000 GPU']];
?>
<section class="dps" aria-labelledby="dps-h">
  <header class="dps-bar">
    <div class="dps-titles"><p class="dps-kicker">Computing</p><h2 id="dps-h">Laptops &amp; Computers</h2></div>
    <a class="dps-all" href="/category/computing">All Computing <?= icon('arrow-right', 14) ?></a>
  </header>

  <?php if ($p && $now !== null): ?>
  <div class="dps-poster">
    <a class="dps-cover" href="/product/<?= e($p['slug']) ?>" aria-label="<?= e($p['name']) ?>, view product"></a>
    <h3 class="dps-name">DELL PRECISION 7540</h3>
    <div class="dps-stage">
      <span class="dps-shape" aria-hidden="true"></span>
      <img class="dps-laptop" src="/assets/banners/promo/dell-precision-7540.webp" alt="Dell Precision 7540 mobile workstation" width="1100" height="675" loading="lazy" decoding="async">
    </div>
    <div class="dps-side">
      <ul class="dps-specs" aria-label="Specifications">
        <?php foreach ($specs as [$k, $t]): ?><li><span class="dps-ic"><?= $ic[$k] ?></span><?= e($t) ?></li><?php endforeach; ?>
      </ul>
      <div class="dps-buy">
        <p class="dps-price"><b><?= e(format_kes($now)) ?></b><?php if ($d): ?> <s><?= e(format_kes($d['was'])) ?></s> <em>-<?= (int) $d['off'] ?>%</em><?php endif; ?></p>
        <p class="dps-cond"><?= is_refurb($p) ? 'Refurbished · ' . e($p['refurb_grade'] ?? 'Quality-checked') . ' condition' : 'New' ?></p>
        <p class="dps-actions"><a class="dps-btn" href="/product/<?= e($p['slug']) ?>">View Product <?= icon('arrow-right', 16) ?></a><a class="dps-btn2" href="/category/computing">Shop Computing</a></p>
      </div>
      <?php if (!empty($p['warranty_months'])): ?><p class="dps-war"><?= icon('shield', 16) ?> <?= (int) $p['warranty_months'] ?>-month warranty</p><?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <nav class="dps-cats" aria-label="Computing categories">
    <?php foreach ($cats as [$slug, $label]): ?><a href="/category/<?= e($slug) ?>"><?= e($label) ?></a><?php endforeach; ?>
  </nav>

  <?php if ($items): ?>
  <div class="rail-body dps-rail">
    <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
    <div class="rail-track" tabindex="0" aria-label="Computing products"><?php foreach ($items as $x): ?><?= $card($x) ?><?php endforeach; ?></div>
    <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
  </div>
  <?php endif; ?>
</section>
