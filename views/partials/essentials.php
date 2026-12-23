<?php
/**
 * "Considered essentials" — the former h-lifestyle hero slide, moved out of the rotation to stand on its own directly under the hero.
 * Same artwork, copy and luxury styling as the slide; only the size is more compact. @var array $b (resolved banner entry)
 */
if (empty($b)) {
    return;
}
$img = fn (string $src) => '/assets/banners/' . $src;
$wh = function (string $src): string {
    $s = @getimagesize(BASE_PATH . '/public/assets/banners/' . $src) ?: [800, 600];
    return ' width="' . (int) $s[0] . '" height="' . (int) $s[1] . '"';
};
?>
<section class="ess hx hx-luxury ad-h-lifestyle" aria-labelledby="ess-h">
  <span class="hx-deco" aria-hidden="true"></span>
  <div class="hx-copy">
    <p class="hx-eyebrow"><?= e($b['eyebrow']) ?></p>
    <h2 class="hx-h" id="ess-h"><?= e($b['title']) ?></h2>
    <p class="hx-text"><?= e($b['text']) ?></p>
    <p class="hx-actions"><a class="btn hx-cta" href="<?= e($b['url']) ?>"><?= e($b['label']) ?> <?= icon('arrow-right', 18) ?></a></p>
  </div>
  <div class="hx-art">
    <?php foreach ($b['art'] ?? [] as [$src, $cls, $alt]): ?><img class="<?= e($cls) ?>" src="<?= e($img($src)) ?>" alt="<?= e($alt) ?>"<?= $wh($src) ?> loading="lazy" decoding="async"><?php endforeach; ?>
    <?php if (!empty($b['chipItems'])): ?>
      <div class="hx-chips"><?php foreach ($b['chipItems'] as $p): ?><a class="ad-chip" href="/product/<?= e($p['slug']) ?>"><span><?= e($p['name']) ?></span><b><?= e(format_kes($p['shown'])) ?></b></a><?php endforeach; ?></div>
    <?php endif; ?>
  </div>
</section>
