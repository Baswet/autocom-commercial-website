<?php
/**
 * HP "reel" advert after Pinterest pin 971581319617854579 (a vertical in-shop video of HP EliteBooks, shown as
 * tall frames). Tall frames built from AutoCom's own photographs of HP products. Every frame links to its product;
 * prices are live.
 */
use App\Repositories\Banners;
use App\Repositories\Products;

$cands = ['hp-elitebook-folio-laptop', 'hp-elitebook-840-g10-laptop', 'hp-elitebook-640-g10-laptop', 'hp-15-fd0000-15-6-inch-laptop', 'hp-elitedesk-800-g3-tower-desktop', 'hp-24-cr0000-all-in-one-pc'];
$found = array_values(array_filter(array_map([Banners::class, 'product'], $cands)));
if (!$found) {
    return;
}
// Up to three frames from AutoCom's own photographs of HP products, in catalogue order.
$frames = [];
foreach ($found as $p) {
    foreach (Products::images((int) $p['id']) as $im) {
        if (count($frames) < 3) {
            $frames[] = ['p' => $p, 'src' => $im['path_large'] ?: $im['path_small']];
        }
    }
}
if (count($frames) < 2) {
    return;
}
$lead = $frames[0]['p'];
?>
<section class="rl" aria-labelledby="rl-h">
  <div class="rl-copy">
    <p class="rl-kick"><span class="rl-dot" aria-hidden="true"></span> HP at AutoCom</p>
    <h2 id="rl-h">HP for business.<br><em>Seen up close.</em></h2>
    <p class="rl-text">Real photos of the HP computers we sell. Come and try one at Highway Towers.</p>
    <a class="rl-cta" href="/shop?brand%5B%5D=HP">Shop all HP <?= icon('arrow-right', 15) ?></a>
  </div>
  <div class="rl-frames rl-n<?= count($frames) ?>">
    <?php foreach ($frames as $i => $f): $p = $f['p']; ?>
      <a class="rl-frame" href="/product/<?= e($p['slug']) ?>">
        <img src="/<?= e($f['src']) ?>" alt="<?= e($p['name']) ?>" width="600" height="800" loading="lazy" decoding="async">
        <span class="rl-bar" aria-hidden="true"><i></i></span>
        <span class="rl-cap"><strong><?= e($p['name']) ?></strong><b><?= e(format_kes($p['shown'])) ?></b></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
