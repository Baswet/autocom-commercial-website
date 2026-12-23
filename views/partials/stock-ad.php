<?php
/**
 * "On the shelf" photographic band, after Pinterest pin 976858975424898186 (a full-frame photograph of stacked HP
 * laptops). AutoCom's own shop photograph fills the band; the words sit in a compact strip over its darker edge.
 * @var ?array $shopPhoto  the site's shop photograph (image_path, image_alt)
 */
if (empty($shopPhoto['image_path'])) {
    return;
}
?>
<section class="sk" aria-labelledby="sk-h">
  <img class="sk-photo" src="/<?= e($shopPhoto['image_path']) ?>" alt="<?= e($shopPhoto['image_alt'] ?? 'Laptops on the shelf at AutoCom, Nakuru') ?>" width="1200" height="800" loading="lazy" decoding="async">
  <span class="sk-shade" aria-hidden="true"></span>
  <div class="sk-copy">
    <p class="sk-kick"><?= icon('pin', 14) ?> Highway Towers, Nakuru</p>
    <h2 id="sk-h">Laptops on the shelf.<br><span>Ready when you are.</span></h2>
    <p class="sk-links">
      <a class="sk-cta" href="/category/business-laptops">Shop business laptops <?= icon('arrow-right', 15) ?></a>
      <a class="sk-ghost" href="/category/laptops">All laptops</a>
    </p>
  </div>
  <span class="sk-tag" aria-hidden="true">In our shop</span>
</section>
