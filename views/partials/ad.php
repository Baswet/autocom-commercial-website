<?php
/**
 * Reusable advert component. @var array $b (a resolved banner-library entry) @var string $as hero|strip|category|product|season
 * Text is always HTML over the artwork; prices come from the catalogue (Banners::product), so they match the product page.
 */
$as = $as ?? 'strip';
$img = fn (string $src) => '/assets/banners/' . $src;
// Real pixel size of a library image, so the browser reserves space before it loads.
$wh = function (string $src): string {
    static $seen = [];
    $seen[$src] ??= @getimagesize(BASE_PATH . '/public/assets/banners/' . $src) ?: [800, 600];
    return ' width="' . (int) $seen[$src][0] . '" height="' . (int) $seen[$src][1] . '"';
};
$chip = function (array $p, string $cls = 'ad-chip') {
    return '<a class="' . $cls . '" href="/product/' . e($p['slug']) . '"><span>' . e($p['name']) . '</span><b>' . e(format_kes($p['shown'])) . '</b></a>';
};
$lazy = !empty($first) ? ' fetchpriority="high"' : ' loading="lazy"';
?>
<?php if ($as === 'hero'): ?>
<article class="slide hx hx-<?= e($b['style']) ?> ad-<?= e($b['key']) ?><?= !empty($b['tone']) ? ' tone-' . e($b['tone']) : '' ?>" aria-roledescription="slide" aria-label="<?= e($label ?? $b['title']) ?>">
  <?php if (!empty($b['bg'])): ?><img class="hx-bg" src="<?= e($img($b['bg'])) ?>" alt="<?= e($b['bgAlt'] ?? '') ?>"<?= $wh($b['bg']) ?><?= $lazy ?>><?php if (!empty($b['bgAlt'])): ?><img class="hx-bg-sharp" src="<?= e($img($b['bg'])) ?>" alt=""<?= $wh($b['bg']) ?><?= $lazy ?>><?php endif; ?><?php endif; ?>
  <span class="hx-deco" aria-hidden="true"></span>
  <div class="hx-copy">
    <p class="hx-eyebrow"><?= e($b['eyebrow']) ?></p>
    <h2 class="hx-h"><?= !empty($b['em']) ? str_replace(e($b['em']), '<span class="hx-em">' . e($b['em']) . '</span>', e($b['title'])) : e($b['title']) ?></h2>
    <p class="hx-text"><?= e($b['text']) ?></p>
    <p class="hx-actions">
      <a class="btn hx-cta" href="<?= e($b['url']) ?>"><?= e($b['label']) ?> <?= icon('arrow-right', 18) ?></a>
      <?php if (!empty($b['url2'])): ?><a class="btn hx-cta2" href="<?= e($b['url2']) ?>"><?= e($b['label2']) ?></a><?php endif; ?>
    </p>
  </div>
  <?php if (!empty($b['art']) || !empty($b['productItems']) || !empty($b['chipItems'])): ?>
  <div class="hx-art">
    <?php foreach ($b['art'] ?? [] as [$src, $cls, $alt]): ?><img class="<?= e($cls) ?>" src="<?= e($img($src)) ?>" alt="<?= e($alt) ?>"<?= $wh($src) ?><?= $lazy ?>><?php endforeach; ?>
    <?php if (!empty($b['productItems'])): ?>
      <div class="hx-collage">
        <?php foreach ($b['productItems'] as $p): ?>
          <a class="hx-tile" href="/product/<?= e($p['slug']) ?>"><img src="/<?= e($p['thumb']) ?>" alt="<?= e($p['name']) ?>" width="160" height="160"<?= $lazy ?>><span><?= e($p['name']) ?></span><b><?= e(format_kes($p['shown'])) ?></b></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($b['chipItems'])): ?><div class="hx-chips"><?php foreach ($b['chipItems'] as $p): ?><?= $chip($p) ?><?php endforeach; ?></div><?php endif; ?>
  </div>
  <?php endif; ?>
</article>

<?php elseif ($as === 'strip'): ?>
<section class="ad-strip ads-<?= e($b['style']) ?> ad-<?= e($b['key']) ?>" aria-label="<?= e($b['title']) ?>">
  <div class="ad-strip-copy">
    <p class="ad-eyebrow"><?= e($b['eyebrow']) ?></p>
    <h2 class="ad-h"><?= e($b['title']) ?></h2>
    <p class="ad-text"><?= e($b['text']) ?></p>
    <a class="btn ad-cta" href="<?= e($b['url']) ?>"><?= e($b['label']) ?> <?= icon('arrow-right', 16) ?></a>
  </div>
  <div class="ad-strip-art">
    <?php foreach ($b['art'] ?? [] as [$src, $cls, $alt]): ?><img class="<?= e($cls) ?>" src="<?= e($img($src)) ?>" alt="<?= e($alt) ?>"<?= $wh($src) ?> loading="lazy"><?php endforeach; ?>
    <?php foreach ($b['productItems'] ?? [] as $p): ?>
      <a class="ad-mini" href="/product/<?= e($p['slug']) ?>"><img src="/<?= e($p['thumb']) ?>" alt="<?= e($p['name']) ?>" width="120" height="120" loading="lazy"><span><?= e($p['name']) ?></span><b><?= e(format_kes($p['shown'])) ?></b></a>
    <?php endforeach; ?>
  </div>
</section>

<?php elseif ($as === 'season'): ?>
<section class="ad-season tone-<?= e($b['tone']) ?> ad-<?= e($b['key']) ?>" aria-label="<?= e($b['title']) ?>">
  <span class="ad-season-deco" aria-hidden="true"></span>
  <div class="ad-strip-copy">
    <p class="ad-eyebrow"><?= e($b['eyebrow']) ?></p>
    <h2 class="ad-h"><?= e($b['title']) ?></h2>
    <p class="ad-text"><?= e($b['text']) ?></p>
    <a class="btn ad-cta" href="<?= e($b['url']) ?>"><?= e($b['label']) ?> <?= icon('arrow-right', 16) ?></a>
  </div>
  <div class="ad-strip-art">
    <?php foreach ($b['productItems'] as $p): ?>
      <a class="ad-mini" href="/product/<?= e($p['slug']) ?>"><img src="/<?= e($p['thumb']) ?>" alt="<?= e($p['name']) ?>" width="120" height="120" loading="lazy"><span><?= e($p['name']) ?></span><b><?= e(format_kes($p['shown'])) ?></b></a>
    <?php endforeach; ?>
  </div>
</section>

<?php elseif ($as === 'category'): ?>
<a class="ad-cat tone-<?= e($b['tone']) ?> ad-<?= e($b['key']) ?>" href="<?= e($b['url']) ?>">
  <span class="ad-cat-copy"><strong><?= e($b['title']) ?></strong><small><?= e($b['text']) ?></small><em>Shop now <?= icon('arrow-right', 14) ?></em></span>
  <?php [$src, $cls, $alt] = $b['art'][0]; ?><img class="<?= e($cls) ?>" src="<?= e($img($src)) ?>" alt=""<?= $wh($src) ?> loading="lazy">
</a>

<?php elseif ($as === 'product'): $p = $b['p']; ?>
<section class="ad-prod ads-<?= e($b['style']) ?> ad-<?= e($b['key']) ?>" aria-label="<?= e($b['eyebrow']) ?>">
  <div class="ad-prod-copy">
    <p class="ad-eyebrow"><?= e($b['eyebrow']) ?></p>
    <h2 class="ad-h"><a href="/product/<?= e($p['slug']) ?>"><?= e($p['name']) ?></a></h2>
    <p class="ad-text"><?= e($b['text']) ?></p>
    <p class="ad-price"><?= e(format_kes($p['shown'])) ?></p>
    <a class="btn ad-cta" href="/product/<?= e($p['slug']) ?>">View product <?= icon('arrow-right', 16) ?></a>
  </div>
  <a class="ad-prod-art" href="/product/<?= e($p['slug']) ?>" tabindex="-1" aria-hidden="true">
    <?php if (!empty($b['cut'])): ?><img class="a-cut" src="<?= e($img($b['cut'])) ?>" alt=""<?= $wh($b['cut']) ?> loading="lazy"><?php else: ?><img class="a-photo" src="/<?= e($p['large']) ?>" alt="" width="800" height="800" loading="lazy"><?php endif; ?>
  </a>
</section>
<?php endif; ?>
