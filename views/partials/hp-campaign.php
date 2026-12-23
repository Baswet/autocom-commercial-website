<?php
/**
 * HP Collection: image-dominant black-and-gold advert. The supplied photograph
 * (public/assets/banners/campaigns/hp-collection.webp) is shown whole and unaltered, large, in front of a blurred
 * enlargement of itself that fills the section; the copy is a compact card inside the composition.
 */
$url = '/category/laptops?brand%5B%5D=HP';
$src = asset('banners/campaigns/hp-collection.webp');
?>
<section class="hp2" aria-labelledby="hp2-h">
  <img class="hp2-bg" src="<?= e($src) ?>" alt="" width="736" height="1104" loading="lazy" decoding="async" aria-hidden="true">
  <span class="hp2-vignette" aria-hidden="true"></span>
  <span class="hp2-word" aria-hidden="true">HP</span>
  <a class="hp2-photo" href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
    <img src="<?= e($src) ?>" alt="" width="736" height="1104" loading="lazy" decoding="async">
  </a>
  <div class="hp2-card">
    <p class="hp2-eyebrow"><span aria-hidden="true"></span>HP Collection</p>
    <h2 id="hp2-h">Power Meets <em>Elegance.</em></h2>
    <p class="hp2-text">Discover HP laptops designed for productivity, creativity and everyday performance.</p>
    <a class="hp2-cta" href="<?= e($url) ?>">Explore HP Laptops <?= icon('arrow-right', 16) ?></a>
  </div>
  <ul class="hp2-feats">
    <li><?= icon('store', 16) ?> See them in store</li>
    <li><?= icon('tool', 16) ?> Repairs &amp; warranty</li>
    <li><?= icon('truck', 16) ?> Collect or delivery</li>
  </ul>
</section>
