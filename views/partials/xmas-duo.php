<?php
/**
 * Christmas gift adverts shown as a pair directly under the hero (Best value picks).
 * Same spotlight-poster language as the Gift Guide slideshow (xmas-mag), but static, side by side.
 * @var array $b  The resolved s-christmas campaign from the banner library (productItems carry live prices).
 */
$items = [];
foreach ($b['productItems'] ?? [] as $p) {
    $items[$p['slug']] = $p;
}
$ads = [
    'nintendo-switch-2-console' => [
        'kicker' => 'Gaming gifts', 'lines' => ['Play.', 'Share.', 'Celebrate.'],
        'text' => 'Play on the TV at home or take it with you. The console the whole family can unwrap.',
        'cta' => ['Shop gift ideas', '/gaming'], 'cut' => 'cut/switch-2.webp', 'tone' => 'red',
    ],
    'sony-dualsense-wireless-controller' => [
        'kicker' => 'Gaming accessories', 'lines' => ['Grip.', 'Game.', 'Win.'],
        'text' => 'The PlayStation 5 controller, with haptic feedback and adaptive triggers.',
        'cta' => ['Shop now', null], 'cut' => 'cut/dualsense.webp', 'tone' => 'green',
    ],
];
$show = [];
foreach ($ads as $slug => $a) {
    if (isset($items[$slug])) {
        $show[] = ['p' => $items[$slug]] + $a;
    }
}
if (!$show) {
    return;
}
$wh = function (string $src): string {
    $s = @getimagesize(BASE_PATH . '/public/assets/banners/' . $src) ?: [900, 600];
    return ' width="' . (int) $s[0] . '" height="' . (int) $s[1] . '"';
};
?>
<section class="xd" aria-label="Christmas gift adverts">
  <p class="xd-link"><span class="xd-link-a">Best value picks</span><span class="xd-link-sep" aria-hidden="true"></span><span class="xd-link-b"><?= icon('star', 12) ?> Christmas gifting</span></p>
  <div class="xd-grid">
    <?php foreach ($show as $s): $p = $s['p']; $href = '/product/' . $p['slug']; ?>
    <article class="xd-ad xm-t-<?= e($s['tone']) ?>">
      <span class="xd-snow" aria-hidden="true"></span>
      <header class="xd-mast">
        <p class="xd-issue">AutoCom Gift Guide <span>· December</span></p>
        <h2 class="xd-title"><?= e($b['title'] ?? 'Tech Gifts They’ll Actually Use') ?></h2>
      </header>
      <div class="xd-body">
        <div class="xd-copy">
          <p class="xm-brand"><span class="xm-dot" aria-hidden="true"></span><?= e($b['eyebrow'] ?? 'Christmas gifting') ?> <span>· <?= e($s['kicker']) ?></span></p>
          <h3 class="xd-h"><?php foreach ($s['lines'] as $l): ?><span><?= e($l) ?></span><?php endforeach; ?></h3>
          <span class="xm-rule" aria-hidden="true"></span>
          <p class="xm-name"><a href="<?= e($href) ?>"><?= e($p['name']) ?></a></p>
          <p class="xd-text"><?= e($s['text']) ?></p>
          <p class="xm-row">
            <a class="xm-chip" href="<?= e($href) ?>" aria-label="<?= e($p['name']) ?>, <?= e(format_kes($p['shown'])) ?>"><?= e(format_kes($p['shown'])) ?></a>
            <a class="xm-cta" href="<?= e($s['cta'][1] ?? $href) ?>"><?= e($s['cta'][0]) ?> <?= icon('arrow-right', 16) ?></a>
          </p>
        </div>
        <a class="xd-art" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
          <span class="xm-beam"></span>
          <span class="xm-plinth"></span>
          <img src="/assets/banners/<?= e($s['cut']) ?>" alt=""<?= $wh($s['cut']) ?> loading="lazy" decoding="async">
        </a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
