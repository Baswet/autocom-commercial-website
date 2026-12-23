<?php
/**
 * Gaming poster recreated from Pinterest pin 829295718927095895 (design-references/pinterest-dell-poster/): black field with
 * orange/gold light swirls, orange model line, huge outlined "GAMING LAPTOP", laptop in the centre, a price callout on the left
 * with a vertical line and dot, and a row of five orange spec icons with gold dividers. Product, price and specs come from the
 * catalogue record (dell-g15-5530-gaming-laptop). A rail of Gaming Zone products follows.
 * $mode: 'slide' renders only the poster as a homepage hero slide; 'rail' renders only the Gaming Zone product rail;
 * anything else renders both (the original section).
 * @var ?array $p @var array $items @var array $wish @var ?string $mode @var ?string $label
 */
$mode = $mode ?? 'all';
if ($mode !== 'rail' && (empty($p) || ($now = shown_price($p)) === null)) {
    return;
}
$d = deal_info($p);
$card = fn (array $x) => \App\Core\View::partial('partials/product-card', ['p' => $x, 'wish' => $wish]);
$ic = [
    'cpu' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="6" width="12" height="12" rx="1.5"/><rect x="9.5" y="9.5" width="5" height="5"/><path d="M9 2v3M12 2v3M15 2v3M9 19v3M12 19v3M15 19v3M2 9h3M2 12h3M2 15h3M19 9h3M19 12h3M19 15h3"/></svg>',
    'gpu' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="6" width="20" height="11" rx="1.5"/><circle cx="9" cy="11.5" r="3"/><path d="M15 9.5h4M15 12.5h4M4 17v2.5M8 17v2.5"/></svg>',
    'ssd' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="6" width="19" height="12" rx="2"/><rect x="5.5" y="9" width="9" height="6" rx="1"/><circle cx="18" cy="12" r="1"/></svg>',
    'ram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="7" width="20" height="9" rx="1"/><path d="M5 10v3M8 10v3M11 10v3M14 10v3M17 10v3M4 16v2.5M20 16v2.5"/></svg>',
    'screen' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="4" width="19" height="12.5" rx="1.5"/><path d="M8 20.5h8M12 16.5v4"/></svg>',
];
// From the product record's specs (Processor, Graphics, Storage, Memory, Display).
$specs = [['cpu', 'CPU', '13th Gen Intel Core i5 / i7'], ['gpu', 'GPU', 'NVIDIA RTX 3050 / 4050 / 4060'], ['ssd', 'SSD', '512GB / 1TB SSD'], ['ram', 'RAM', '8GB / 16GB DDR5'], ['screen', 'Display', '15.6" FHD, 120Hz / 165Hz']];
?>
<?php if ($mode === 'slide'): ?>
<article class="slide hx-g15" aria-roledescription="slide" aria-label="<?= e($label ?? $p['name']) ?>">
<?php elseif ($mode === 'rail'): ?>
<?php if ($items): ?><section class="g15 g15-railonly" aria-labelledby="g15-rh"><?php endif; ?>
<?php else: ?>
<section class="g15" aria-labelledby="g15-h">
<?php endif; ?>
  <?php if ($mode !== 'rail'): ?>
  <div class="g15-poster<?= $mode === 'slide' ? ' g15-slide' : '' ?>">
    <a class="g15-cover" href="/product/<?= e($p['slug']) ?>" aria-label="<?= e($p['name']) ?>, view product"></a>
    <span class="g15-swirl" aria-hidden="true"></span>
    <svg class="g15-lines" viewBox="0 0 1200 520" preserveAspectRatio="none" aria-hidden="true">
      <path d="M-20 420 C 200 300, 380 520, 620 380 S 980 160, 1220 260"/>
      <path class="l2" d="M-20 140 C 180 260, 420 40, 640 150 S 1000 360, 1220 220"/>
      <path class="l3" d="M-20 470 C 260 380, 480 470, 700 420 S 1040 330, 1220 380"/>
    </svg>
    <p class="g15-model">DELL G15-5530</p>
    <h2 class="g15-title" id="g15-h">GAMING LAPTOP</h2>
    <img class="g15-laptop" src="/assets/banners/promo/dell-g15-5530.webp" alt="Dell G15 5530 gaming laptop" width="1100" height="708" loading="lazy" decoding="async">
    <p class="g15-offer">
      <?php if ($d): ?><b><?= (int) $d['off'] ?>% OFF</b><?php endif; ?>
      <span>AVAILABLE FOR</span>
      <strong><?= e(number_format($now)) ?></strong>
      <?php if ($d): ?><s>KSh <?= e(number_format($d['was'])) ?></s><?php endif; ?>
    </p>
    <ul class="g15-specs">
      <?php foreach ($specs as [$k, $l, $t]): ?><li><span class="g15-ic"><?= $ic[$k] ?></span><b><?= e($l) ?></b><span><?= e($t) ?></span></li><?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>
  <?php if ($mode !== 'slide' && $items): ?>
  <header class="g15-rail-head"><h3 id="g15-rh">Gaming Zone</h3><a href="/gaming">Enter the Gaming Zone <?= icon('arrow-right', 14) ?></a></header>
  <div class="rail-body g15-rail">
    <button class="rail-btn rail-prev" type="button" aria-label="Scroll left" hidden><?= icon('chevron-left', 22) ?></button>
    <div class="rail-track" tabindex="0" aria-label="Gaming products"><?php foreach ($items as $x): ?><?= $card($x) ?><?php endforeach; ?></div>
    <button class="rail-btn rail-next" type="button" aria-label="Scroll right" hidden><?= icon('chevron-right', 22) ?></button>
  </div>
  <?php endif; ?>
<?php if ($mode === 'slide'): ?>
</article>
<?php elseif ($mode !== 'rail' || $items): ?>
</section>
<?php endif; ?>
