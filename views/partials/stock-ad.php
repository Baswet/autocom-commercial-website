<?php
/**
 * Highway Towers band: same copy and buttons, over a three-photo crossfade (bulk laptops, mixed electronics, wholesale stock).
 * Licensed photos, see public/assets/banners/shop/PHOTO_SOURCES.md. Slides change every 3.5 s (paused on hover/focus and under
 * prefers-reduced-motion); one photo is always fully visible, so there is never a blank frame.
 * The "In our shop" tag was removed because these are stock photographs, not pictures of the AutoCom shop.
 */
$slides = [
    ['shop/shop-laptops.webp', 'Rows of laptops on display tables in an electronics store'],
    ['shop/shop-electronics.webp', 'A shopper browsing shelves of mixed electronics'],
    ['shop/shop-wholesale.webp', 'Warehouse aisle stacked with boxed wholesale stock'],
];
?>
<section class="sk sk-show" aria-labelledby="sk-h" aria-roledescription="carousel" data-fade="3500">
  <div class="sk-slides">
    <?php foreach ($slides as $i => [$src, $alt]): ?><img class="sk-photo<?= $i ? '' : ' is-on' ?>" src="/assets/banners/<?= e($src) ?>" alt="<?= e($alt) ?>" width="1600" height="1067" loading="lazy" decoding="async"<?= $i ? ' aria-hidden="true"' : '' ?>><?php endforeach; ?>
  </div>
  <span class="sk-shade" aria-hidden="true"></span>
  <div class="sk-copy">
    <p class="sk-kick"><?= icon('pin', 14) ?> Highway Towers, Nakuru</p>
    <h2 id="sk-h">Laptops on the shelf.<br><span>Ready when you are.</span></h2>
    <p class="sk-links">
      <a class="sk-cta" href="/category/business-laptops">Shop business laptops <?= icon('arrow-right', 15) ?></a>
      <a class="sk-ghost" href="/category/laptops">All laptops</a>
    </p>
  </div>
  <div class="sk-dots" role="group" aria-label="Choose photo">
    <?php foreach ($slides as $i => $s): ?><button type="button" aria-label="Photo <?= $i + 1 ?> of <?= count($slides) ?>"<?= $i ? '' : ' aria-current="true"' ?>></button><?php endforeach; ?>
  </div>
</section>
