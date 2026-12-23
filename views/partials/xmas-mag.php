<?php
/**
 * Christmas Gifting: editorial magazine advert, run as a fast crossfading slideshow (campaigns.js).
 * Layout follows a dark "spotlight poster": small brand line, stacked thin headline, short rule,
 * product name and copy, outlined price chip, product on a diagonal, feature row along the bottom.
 * @var array $b  The resolved s-christmas campaign from the banner library (productItems carry live prices).
 */
$items = [];
foreach ($b['productItems'] ?? [] as $p) {
    $items[$p['slug']] = $p;
}
$copy = [
    'nintendo-switch-2-console' => [
        'kicker' => 'Gaming gifts', 'lines' => ['Play.', 'Share.', 'Celebrate.'],
        'text' => 'Play on the TV at home or take it with you. The console the whole family can unwrap.',
        'cta' => [$b['label'] ?? 'Shop gift ideas', $b['url'] ?? '/gaming'], 'cut' => 'cut/switch-2.webp', 'tone' => 'red',
    ],
    'apple-airpods-pro-2nd-generation-usb-c' => [
        'kicker' => 'Audio gifts', 'lines' => ['Listen.', 'Unwrap.', 'Repeat.'],
        'text' => 'Active Noise Cancellation and a USB-C charging case, ready to wrap.',
        'cta' => ['Shop now', null], 'cut' => null, 'tone' => 'gold',
    ],
    'sony-dualsense-wireless-controller' => [
        'kicker' => 'Gaming accessories', 'lines' => ['Grip.', 'Game.', 'Win.'],
        'text' => 'The PlayStation 5 controller, with haptic feedback and adaptive triggers.',
        'cta' => ['Shop now', null], 'cut' => 'cut/dualsense.webp', 'tone' => 'green',
    ],
];
$slides = [];
foreach ($copy as $slug => $c) {
    if (isset($items[$slug])) {
        $slides[] = ['p' => $items[$slug]] + $c;
    }
}
if (!$slides) {
    return;
}
$count = count($slides) + (count($slides) > 1 ? 1 : 0);
$cutWh = function (string $src): string {
    $s = @getimagesize(BASE_PATH . '/public/assets/banners/' . $src) ?: [900, 600];
    return ' width="' . (int) $s[0] . '" height="' . (int) $s[1] . '"';
};
$n = 0;
$pad = fn (int $i) => str_pad((string) $i, 2, '0', STR_PAD_LEFT);
?>
<section class="xm" aria-labelledby="xm-h" aria-roledescription="carousel" data-xm data-interval="3500" tabindex="0">
  <span class="xm-snow" aria-hidden="true"></span>
  <header class="xm-mast">
    <p class="xm-issue"><?= icon('star', 12) ?> AutoCom Gift Guide <span>· December</span></p>
    <h2 id="xm-h" class="xm-title"><?= e($b['title']) ?></h2>
    <p class="xm-count" aria-hidden="true"><b data-xm-now>01</b> / <?= $pad($count) ?></p>
  </header>

  <div class="xm-stage">
    <?php foreach ($slides as $s): $p = $s['p']; $href = '/product/' . $p['slug']; $n++; ?>
    <article class="xm-slide xm-t-<?= e($s['tone']) ?><?= $n === 1 ? ' is-on' : '' ?>" aria-roledescription="slide" aria-label="<?= $n ?> of <?= $count ?>: <?= e($p['name']) ?>"<?= $n === 1 ? '' : ' aria-hidden="true" inert' ?>>
      <div class="xm-copy">
        <p class="xm-brand"><span class="xm-dot" aria-hidden="true"></span><?= e($b['eyebrow'] ?? 'Christmas gifting') ?> <span>· <?= e($s['kicker']) ?></span></p>
        <h3 class="xm-h"><?php foreach ($s['lines'] as $k => $l): ?><span><?= e($l) ?></span><?php endforeach; ?></h3>
        <span class="xm-rule" aria-hidden="true"></span>
        <p class="xm-name"><a href="<?= e($href) ?>"><?= e($p['name']) ?></a></p>
        <p class="xm-text"><?= e($s['text']) ?></p>
        <p class="xm-row">
          <a class="xm-chip" href="<?= e($href) ?>" aria-label="<?= e($p['name']) ?>, <?= e(format_kes($p['shown'])) ?>"><?= e(format_kes($p['shown'])) ?></a>
          <a class="xm-cta" href="<?= e($s['cta'][1] ?? $href) ?>"><?= e($s['cta'][0]) ?> <?= icon('arrow-right', 16) ?></a>
        </p>
      </div>
      <a class="xm-art<?= $s['cut'] ? ' is-cut' : ' is-photo' ?>" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
        <span class="xm-beam"></span>
        <span class="xm-plinth"></span>
        <?php if ($s['cut']): ?>
          <img src="/assets/banners/<?= e($s['cut']) ?>" alt=""<?= $cutWh($s['cut']) ?> loading="lazy" decoding="async">
        <?php else: ?>
          <span class="xm-print"><img src="/<?= e($p['large']) ?>" alt="" width="1200" height="900" loading="lazy" decoding="async"></span>
        <?php endif; ?>
      </a>
    </article>
    <?php endforeach; ?>

    <?php if (count($slides) > 1): $n++; ?>
    <article class="xm-slide xm-trio xm-t-gold" aria-roledescription="slide" aria-label="<?= $n ?> of <?= $count ?>: The gift list" aria-hidden="true" inert>
      <div class="xm-copy">
        <p class="xm-brand"><span class="xm-dot" aria-hidden="true"></span><?= e($b['eyebrow'] ?? 'Christmas gifting') ?> <span>· The gift list</span></p>
        <h3 class="xm-h"><span>Gift.</span><span>Play.</span><span>Listen.</span></h3>
        <span class="xm-rule" aria-hidden="true"></span>
        <p class="xm-text"><?= e($b['text']) ?></p>
        <p class="xm-row"><a class="xm-cta" href="<?= e($b['url'] ?? '/gaming') ?>"><?= e($b['label'] ?? 'Shop gift ideas') ?> <?= icon('arrow-right', 16) ?></a></p>
      </div>
      <div class="xm-art xm-trio-art">
        <span class="xm-beam" aria-hidden="true"></span>
        <?php foreach ($slides as $k => $s): $p = $s['p']; ?>
          <a class="xm-pick" href="/product/<?= e($p['slug']) ?>">
            <span class="xm-pick-img"><img src="/<?= e($p['large']) ?>" alt="" width="400" height="300" loading="lazy" decoding="async"></span>
            <span class="xm-pick-name"><?= e($p['name']) ?></span>
            <b><?= e(format_kes($p['shown'])) ?></b>
          </a>
        <?php endforeach; ?>
      </div>
    </article>
    <?php endif; ?>
  </div>

  <ul class="xm-feats" aria-label="How Christmas orders work">
    <li><?= icon('gift', 22) ?><span><strong>Order now</strong><small>Before the holidays</small></span></li>
    <li><?= icon('store', 22) ?><span><strong>Collect in Nakuru</strong><small>From our Highway Towers shop</small></span></li>
    <li><?= icon('cash', 22) ?><span><strong>Pay on collection</strong><small>Or when it is delivered</small></span></li>
    <li><?= icon('whatsapp', 22) ?><span><strong>Order on WhatsApp</strong><small>Chat with our team</small></span></li>
  </ul>

  <?php if ($count > 1): ?>
  <div class="xm-nav">
    <button class="xm-btn xm-prev" type="button" aria-label="Previous slide"><?= icon('chevron-left', 20) ?></button>
    <div class="xm-dots" role="group" aria-label="Choose slide">
      <?php for ($i = 1; $i <= $count; $i++): ?><button type="button" aria-label="Slide <?= $i ?>"<?= $i === 1 ? ' aria-current="true"' : '' ?>><i></i></button><?php endfor; ?>
    </div>
    <button class="xm-btn xm-next" type="button" aria-label="Next slide"><?= icon('chevron-right', 20) ?></button>
  </div>
  <?php endif; ?>
</section>
