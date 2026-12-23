<?php
/**
 * Campaign bento after the supplied marketplace screenshot: two large campaign tiles over three smaller ones,
 * each led by the product's own AutoCom photograph (shown whole, never cropped or recoloured) on a coloured stage.
 * A tile is skipped when its product has no photograph or price on this site.
 */
use App\Repositories\Banners;

$tiles = [
    ['apple-macbook-pro-14-inch-m3', 'blue', 'Pro performance', 'Built for creators.', '/category/macbooks', 'Shop MacBooks'],
    ['samsung-galaxy-s24-ultra-256gb', 'sun', 'Flagship phones', 'The ultimate Galaxy.', '/category/smartphones', 'Shop smartphones'],
    ['sony-playstation-5-pro-console', 'grape', 'Gaming zone', 'Next-gen play.', '/gaming', 'Enter the Gaming Zone'],
    ['apple-airpods-pro-2nd-generation-usb-c', 'violet', 'Premium audio', 'Hear every detail.', '/category/audio-entertainment', 'Shop audio'],
    ['logitech-mx-master-3s-wireless-mouse', 'mint', 'Accessories', 'Finish your setup.', '/category/accessories-peripherals', 'Shop accessories'],
];
$items = [];
foreach ($tiles as [$slug, $tone, $kick, $line, $href, $cta]) {
    if ($p = Banners::product($slug)) {
        $items[] = compact('p', 'tone', 'kick', 'line', 'href', 'cta');
    }
}
if (count($items) < 3) {
    return;
}
?>
<section class="pb" aria-labelledby="pb-h">
  <h2 id="pb-h" class="sr-only">This week's campaigns</h2>
  <div class="pb-grid pb-n<?= count($items) ?>">
    <?php foreach ($items as $i => $t): $p = $t['p']; ?>
      <article class="pb-tile pb-<?= e($t['tone']) ?><?= $i < 2 ? ' pb-big' : '' ?>">
        <div class="pb-copy">
          <p class="pb-kick"><?= e($t['kick']) ?></p>
          <h3 class="pb-line"><a href="<?= e($t['href']) ?>"><?= e($t['line']) ?></a></h3>
          <p class="pb-prod"><?= e($p['name']) ?> <b><?= e(format_kes($p['shown'])) ?></b></p>
          <span class="pb-cta" aria-hidden="true"><?= e($t['cta']) ?> <?= icon('arrow-right', 14) ?></span>
        </div>
        <a class="pb-photo" href="/product/<?= e($p['slug']) ?>" aria-label="<?= e($p['name']) ?>">
          <span class="pb-glow" aria-hidden="true"></span>
          <img src="/<?= e($p['large']) ?>" alt="<?= e($p['name']) ?>" width="600" height="600" loading="lazy" decoding="async">
        </a>
      </article>
    <?php endforeach; ?>
  </div>
  <ul class="pb-trust" aria-label="Why shop with AutoCom">
    <li><?= icon('store', 20) ?><span><b>Real shop in Nakuru</b> Highway Towers, see before you buy</span></li>
    <li><?= icon('cash', 20) ?><span><b>Pay on collection</b> or when it is delivered</span></li>
    <li><?= icon('tool', 20) ?><span><b>Repairs &amp; warranty</b> at our Nakuru shop</span></li>
    <li><?= icon('whatsapp', 20) ?><span><b>Order on WhatsApp</b> 0723 923 144</span></li>
  </ul>
</section>
