<?php
/**
 * Highway Towers band: the owner-supplied Dell laptop showcase video fills the whole frame (object-fit: cover), with a
 * small text overlay on the left. Muted, looping, inline; fetched only when the band nears the screen (home8.js); the
 * poster frame shows while loading, if autoplay is refused, and under prefers-reduced-motion. The whole frame links to
 * business laptops.
 */
$vid = '/assets/videos/highway-towers/highway-towers-laptop-showcase';
?>
<section class="sk sk-full" aria-labelledby="sk-h">
  <video class="sk-bg" data-lazy-video muted loop playsinline autoplay preload="none" width="394" height="540"
    poster="<?= e($vid) ?>-poster.webp" aria-hidden="true" tabindex="-1">
    <source data-src="<?= e($vid) ?>.mp4" type="video/mp4">
  </video>
  <span class="sk-veil" aria-hidden="true"></span>
  <div class="sk-copy">
    <p class="sk-kick"><?= icon('pin', 12) ?> Highway Towers, Nakuru</p>
    <h2 id="sk-h"><span class="sk-l1">Laptops on the shelf.</span> <span class="sk-l2">Ready when you are.</span></h2>
  </div>
  <a class="sk-hit" href="/category/business-laptops" aria-label="Laptops on the shelf at Highway Towers, Nakuru. Shop business laptops"></a>
</section>
