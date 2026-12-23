<?php
/**
 * Department mosaic: every top-level department as a coloured bento tile (big tiles for the main
 * departments, a compact strip for the rest). Links, names and subcategories come from the live
 * category tree; artwork is AutoCom's own product cut-outs and category photographs.
 * @var array $tree  Catalog::tree()   @var array $catThumbs  slug => product thumb fallback
 */
$by = [];
foreach ($tree as $d) {
    $by[$d['slug']] = $d;
}
$url = fn (string $slug) => $slug === 'gaming' ? '/gaming' : '/category/' . $slug;
// slug => [theme, size, headline, cut-out artwork]
$tiles = [
    'computing' => ['blue', 'xl', 'Work smarter, anywhere.', 'cut/laptop.webp'],
    'gaming' => ['grape', 'xl', 'Play harder.', 'cut/dualsense.webp'],
    'phones-tablets' => ['sun', 'wide', 'Your next phone is here.', 'cut/iphone-16.webp'],
    'components-storage' => ['cyan', 'sm', 'Build it better.', 'cut/storage.webp'],
    'networking' => ['teal', 'sm', 'Fast Wi-Fi in every room.', 'cut/router.webp'],
    'audio-entertainment' => ['violet', 'wide', 'Hear and stream more.', 'cut/apple-tv-4k.webp'],
    'monitors-displays' => ['slate', 'sm', 'See more.', 'cut/tv.webp'],
    'cameras-photography' => ['photo', 'sm', 'Capture it all.', 'cut/canon-eos-2000d.webp'],
    'accessories-peripherals' => ['mint', 'sm', 'Finish your setup.', 'cut/mx-master-3s.webp'],
];
$wh = function (string $src): string {
    $s = @getimagesize(BASE_PATH . '/public/assets/banners/' . $src) ?: [600, 400];
    return ' width="' . (int) $s[0] . '" height="' . (int) $s[1] . '"';
};
$rest = array_values(array_filter($tree, fn ($d) => !isset($tiles[$d['slug']])));
?>
<section class="dm" aria-labelledby="dm-h">
  <header class="dm-head">
    <h2 id="dm-h">Shop by Department</h2>
    <a href="/categories">All categories <?= icon('arrow-right', 14) ?></a>
  </header>
  <div class="dm-grid">
    <?php foreach ($tiles as $slug => [$theme, $size, $line, $art]): if (!isset($by[$slug])) { continue; } $d = $by[$slug]; $kids = array_slice($d['children'] ?? [], 0, $size === 'xl' ? 4 : ($size === 'wide' ? 2 : 0)); ?>
      <article class="dm-tile dm-<?= e($theme) ?> dm-<?= e($size) ?>">
        <span class="dm-shape" aria-hidden="true"></span>
        <div class="dm-copy">
          <p class="dm-kicker"><?= e($d['name']) ?></p>
          <h3 class="dm-line"><a href="<?= e($url($slug)) ?>"><?= e($line) ?></a></h3>
          <?php if ($kids): ?>
            <ul class="dm-subs"><?php foreach ($kids as $k): ?><li><a href="/category/<?= e($k['slug']) ?>"><?= e($k['name']) ?></a></li><?php endforeach; ?></ul>
          <?php endif; ?>
          <span class="dm-go" aria-hidden="true">Shop <?= $size === 'sm' ? '' : e($d['name']) . ' ' ?><?= icon('arrow-right', 14) ?></span>
        </div>
        <img class="dm-art" src="/assets/banners/<?= e($art) ?>" alt=""<?= $wh($art) ?> loading="lazy" decoding="async">
      </article>
    <?php endforeach; ?>
    <article class="dm-tile dm-gold dm-sm">
      <span class="dm-shape" aria-hidden="true"></span>
      <div class="dm-copy">
        <p class="dm-kicker">Special offers</p>
        <h3 class="dm-line"><a href="/deals">Top picks from the AutoCom team.</a></h3>
        <span class="dm-go" aria-hidden="true">See the picks <?= icon('arrow-right', 14) ?></span>
      </div>
      <span class="dm-bolt" aria-hidden="true"><?= icon('bolt', 54) ?></span>
    </article>
  </div>
  <?php if ($rest): ?>
  <ul class="dm-strip" aria-label="More departments">
    <?php foreach ($rest as $i => $d): $img = $d['image_path'] ?: ($catThumbs[$d['slug']] ?? null); ?>
      <li><a class="dm-chip dm-c<?= $i % 6 ?>" href="<?= e($url($d['slug'])) ?>">
        <span class="dm-chip-img"><?php if ($img): ?><img src="/<?= e($img) ?>" alt="" width="44" height="44" loading="lazy" decoding="async"><?php else: ?><?= icon($d['icon'] ?: 'grid', 20) ?><?php endif; ?></span>
        <span><?= e($d['name']) ?></span>
      </a></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</section>
