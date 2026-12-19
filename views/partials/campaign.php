<?php
/**
 * Campaign banner templates (design language v6). @var array $c  resolved by App\Repositories\Campaigns::get()
 * Templates: cinematic · trails · split · bigtype · float · cover · angle · road · room · wall · wave · glass
 */
if (empty($c)) {
    return;
}
$dim = function (string $src): array {
    static $seen = [];
    $seen[$src] ??= @getimagesize(BASE_PATH . '/public/assets/banners/' . $src) ?: [800, 600];
    return $seen[$src];
};
$img = function (string $src, string $alt, string $cls = '') use ($dim): string {
    [$w, $h] = $dim($src);
    return '<img class="' . e($cls) . '" src="/assets/banners/' . e($src) . '" alt="' . e($alt) . '" width="' . (int) $w . '" height="' . (int) $h . '" loading="lazy" decoding="async">';
};
$photo = function (array $p, string $cls = '') {
    return '<img class="' . e($cls) . '" src="/' . e($p['large'] ?: $p['thumb']) . '" alt="' . e($p['name']) . '" width="600" height="600" loading="lazy" decoding="async">';
};
$chip = fn (array $p) => '<a class="cb-chip" href="/product/' . e($p['slug']) . '"><span>' . e($p['name']) . '</span><strong>' . e(format_kes($p['shown'])) . '</strong></a>';
$copy = function (array $c) {
    return '<div class="cb-copy">' . (!empty($c['kicker']) ? '<p class="cb-kicker">' . e($c['kicker']) . '</p>' : '')
        . '<h2 class="cb-title">' . e($c['title']) . '</h2>' . (!empty($c['text']) ? '<p class="cb-text">' . e($c['text']) . '</p>' : '')
        . (!empty($c['cta']) ? '<a class="cb-cta" href="' . e($c['href']) . '">' . e($c['cta']) . ' ' . icon('arrow-right', 16) . '</a>' : '') . '</div>';
};
$tpl = $c['tpl'];
?>
<?php if ($tpl === 'cinematic'): ?>
<section class="cb cb-cinematic full-bleed pat-dots" aria-label="<?= e($c['title']) ?>" data-reveal>
  <div class="wrap cb-in">
    <?= $copy($c) ?>
    <div class="cb-stage">
      <?php foreach ($c['items'] as $i => $p): ?>
        <a class="cb-hero-prod cb-hp-<?= $i ?>" href="/product/<?= e($p['slug']) ?>"><?= $photo($p) ?></a>
      <?php endforeach; ?>
      <span class="cb-glow" aria-hidden="true"></span>
    </div>
    <div class="cb-chips"><?php foreach ($c['items'] as $p): ?><?= $chip($p) ?><?php endforeach; ?></div>
  </div>
</section>

<?php elseif ($tpl === 'trails'): ?>
<section class="cb cb-trails" aria-label="<?= e($c['title']) ?>" data-reveal>
  <span class="cb-streaks" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>
  <?= $copy($c) ?>
  <div class="cb-art">
    <?php foreach ($c['art'] as $i => $a): ?>
      <a class="cb-cut cb-cut-<?= $i ?>" href="/product/<?= e($a['p']['slug']) ?>"><?= $img($a['src'], $a['p']['name']) ?><span class="cb-tag"><?= e(format_kes($a['p']['shown'])) ?></span></a>
    <?php endforeach; ?>
  </div>
</section>

<?php elseif ($tpl === 'split'): ?>
<section class="cb cb-split" aria-label="<?= e($c['left']['title']) ?> and <?= e($c['right']['title']) ?>" data-reveal>
  <?php foreach (['left', 'right'] as $side): $s = $c[$side]; $sp = !empty($s['product']) ? \App\Repositories\Campaigns::product($s['product']) : null; ?>
    <a class="cb-half cb-<?= $side ?>" href="<?= e($s['href']) ?>">
      <span class="cb-kicker"><?= e($s['kicker']) ?></span>
      <span class="cb-title"><?= e($s['title']) ?></span>
      <?php if ($sp): ?><span class="cb-price"><?= e(format_kes($sp['shown'])) ?></span><?php endif; ?>
      <span class="cb-cta"><?= e($s['cta']) ?> <?= icon('arrow-right', 16) ?></span>
      <?= $img($s['art'], $s['alt'], 'cb-split-img') ?>
    </a>
  <?php endforeach; ?>
  <span class="cb-seam" aria-hidden="true">or</span>
</section>

<?php elseif ($tpl === 'bigtype'): ?>
<section class="cb cb-bigtype" aria-label="<?= e($c['title']) ?>" data-reveal>
  <span class="cb-word" aria-hidden="true"><?= e($c['word']) ?></span>
  <?php foreach ($c['art'] as $a): ?><a class="cb-cut" href="/product/<?= e($a['p']['slug']) ?>"><?= $img($a['src'], $a['p']['name']) ?></a><?php endforeach; ?>
  <?= $copy($c) ?>
  <?php foreach ($c['art'] as $a): ?><a class="cb-price-pill" href="/product/<?= e($a['p']['slug']) ?>"><?= e($a['p']['name']) ?> <strong><?= e(format_kes($a['p']['shown'])) ?></strong></a><?php endforeach; ?>
</section>

<?php elseif ($tpl === 'float'): ?>
<section class="cb cb-float" aria-label="<?= e($c['title']) ?>" data-reveal>
  <?= $copy($c) ?>
  <div class="cb-art">
    <?php foreach ($c['art'] as $i => $a): ?>
      <a class="cb-cut cb-f<?= $i ?> shadow-ground" href="/product/<?= e($a['p']['slug']) ?>"><?= $img($a['src'], $a['p']['name']) ?><span class="cb-tag"><?= e(format_kes($a['p']['shown'])) ?></span></a>
    <?php endforeach; ?>
  </div>
</section>

<?php elseif ($tpl === 'cover'): $m = $c['main']; ?>
<section class="cb cb-cover" aria-label="<?= e($c['issue']) ?>" data-reveal>
  <header class="cb-mast"><span><?= e($c['masthead']) ?></span><small><?= e(date('F Y')) ?></small></header>
  <a class="cb-cover-photo" href="/product/<?= e($m['slug']) ?>"><?= $photo($m) ?></a>
  <div class="cb-cover-copy">
    <p class="cb-kicker"><?= e($c['issue']) ?></p>
    <h2 class="cb-title"><a href="/product/<?= e($m['slug']) ?>"><?= e($m['name']) ?></a></h2>
    <p class="cb-price"><?= e(format_kes($m['shown'])) ?></p>
    <ul class="cb-lines"><?php foreach ($c['lines'] as [$label, $href]): ?><li><a href="<?= e($href) ?>"><?= e($label) ?> <?= icon('arrow-right', 14) ?></a></li><?php endforeach; ?></ul>
  </div>
</section>

<?php elseif ($tpl === 'angle'): ?>
<section class="cb cb-angle fx-cut" aria-label="<?= e($c['title']) ?>" data-reveal>
  <span class="cb-wedge" aria-hidden="true"></span>
  <?= $copy($c) ?>
  <?php foreach ($c['art'] as $a): ?><a class="cb-cut" href="/product/<?= e($a['p']['slug']) ?>"><?= $img($a['src'], $a['p']['name']) ?><span class="cb-tag"><?= e(format_kes($a['p']['shown'])) ?></span></a><?php endforeach; ?>
</section>

<?php elseif ($tpl === 'road'): ?>
<section class="cb cb-road" aria-label="<?= e($c['title']) ?>" data-reveal>
  <span class="cb-roadlines" aria-hidden="true"></span>
  <?= $copy($c) ?>
  <div class="cb-dash">
    <?php foreach ($c['art'] as $a): ?><a class="cb-cut" href="/product/<?= e($a['p']['slug']) ?>"><?= $img($a['src'], $a['p']['name']) ?><span class="cb-tag"><?= e(format_kes($a['p']['shown'])) ?></span></a><?php endforeach; ?>
    <?php foreach ($c['items'] as $p): ?><a class="cb-mini" href="/product/<?= e($p['slug']) ?>"><?= $photo($p) ?><span><?= e($p['name']) ?></span><strong><?= e(format_kes($p['shown'])) ?></strong></a><?php endforeach; ?>
  </div>
</section>

<?php elseif ($tpl === 'room'): ?>
<section class="cb cb-room" aria-label="<?= e($c['title']) ?>" data-reveal>
  <?= $copy($c) ?>
  <div class="cb-scene" aria-hidden="false">
    <span class="rm-window" aria-hidden="true"></span><span class="rm-sofa" aria-hidden="true"></span><span class="rm-table" aria-hidden="true"></span><span class="rm-lamp" aria-hidden="true"></span>
    <?php foreach ($c['spots'] as [$kind, $label, $href]): ?>
      <a class="rm-spot rm-<?= e($kind) ?>" href="<?= e($href) ?>"><span class="rm-dev" aria-hidden="true"></span><span class="rm-dot" aria-hidden="true"></span><span class="rm-label"><?= e($label) ?></span></a>
    <?php endforeach; ?>
  </div>
</section>

<?php elseif ($tpl === 'wall'): ?>
<section class="cb cb-wall" aria-label="<?= e($c['title']) ?>" data-reveal>
  <?= $copy($c) ?>
  <a class="cb-tv" href="<?= e($c['href']) ?>"><?= $img($c['art'], 'A smart TV on a living-room wall') ?><span class="cb-screen-glow" aria-hidden="true"></span></a>
  <span class="cb-console" aria-hidden="true"></span>
</section>

<?php elseif ($tpl === 'wave'): ?>
<section class="cb cb-wave" aria-label="<?= e($c['title']) ?>" data-reveal>
  <div class="cb-rings" aria-hidden="true"><i></i><i></i><i></i></div>
  <a class="cb-cut" href="<?= e($c['href']) ?>"><?= $img($c['art'], 'Over-ear headphones') ?></a>
  <?= $copy($c) ?>
  <?php foreach ($c['items'] as $p): ?><a class="cb-chip cb-chip-float" href="/product/<?= e($p['slug']) ?>"><?= $photo($p, 'cb-chip-img') ?><span><?= e($p['name']) ?></span><strong><?= e(format_kes($p['shown'])) ?></strong></a><?php endforeach; ?>
</section>

<?php elseif ($tpl === 'glass'): ?>
<section class="cb cb-glass" aria-label="<?= e($c['title']) ?>" data-reveal>
  <span class="cb-blob b1" aria-hidden="true"></span><span class="cb-blob b2" aria-hidden="true"></span><span class="cb-blob b3" aria-hidden="true"></span>
  <div class="cb-pane fx-glass"><?= $copy($c) ?></div>
  <?php foreach ($c['art'] as $a): ?><a class="cb-cut" href="/product/<?= e($a['p']['slug']) ?>"><?= $img($a['src'], $a['p']['name']) ?><span class="cb-tag"><?= e(format_kes($a['p']['shown'])) ?></span></a><?php endforeach; ?>
</section>
<?php endif; ?>
