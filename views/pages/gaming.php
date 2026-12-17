<?php $wish = \App\Core\Customer::wishlistIds(); ?>
<div class="gaming-hero">
  <div class="wrap gaming-hero-in">
    <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <p class="slide-eyebrow"><?= icon('gamepad', 16) ?> AutoCom Gaming Zone</p>
    <h1>Level up your setup</h1>
    <p class="lede">PlayStation, Xbox and Nintendo consoles, RTX gaming laptops and PCs, high-refresh monitors, keyboards, mice, headsets, VR and streaming gear.</p>
    <p class="slide-actions"><a class="btn btn-accent" href="#gaming-cats">Shop gaming</a> <a class="btn btn-ghost-light" href="/contact?type=product">Build a gaming PC with us</a></p>
  </div>
</div>
<div class="wrap">
  <section class="cat-tiles cat-tiles-dark" id="gaming-cats" aria-labelledby="gc-h">
    <header class="rail-head"><h2 id="gc-h">Gaming categories</h2></header>
    <ul>
      <?php foreach ($children as $c): ?>
        <li><a href="/category/<?= e($c['slug']) ?>"><span class="cat-ic"><?= icon($c['icon'] ?: 'gamepad', 28) ?></span><span><?= e($c['name']) ?></span><small><?= (int) $c['product_count'] ?> items</small></a></li>
      <?php endforeach; ?>
      <li><a href="/category/graphics-cards"><span class="cat-ic"><?= icon('chip', 28) ?></span><span>Graphics cards</span></a></li>
    </ul>
  </section>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Top gaming picks', 'icon' => 'fire', 'items' => $featured, 'link' => null, 'theme' => 'gaming', 'wish' => $wish]) ?>

  <?php foreach ($strips as $s): ?>
    <a class="strip slide-gaming" href="<?= e($s['primary_url'] ?: '/gaming') ?>">
      <?php if ($s['image_path']): ?><img src="/<?= e($s['image_path']) ?>" alt="" width="1200" height="200" loading="lazy"><?php endif; ?>
      <span class="strip-copy"><strong><?= e($s['headline']) ?></strong><?php if ($s['body']): ?><span><?= e($s['body']) ?></span><?php endif; ?></span>
      <span class="btn btn-accent btn-sm"><?= e($s['primary_label'] ?: 'Shop now') ?></span>
    </a>
  <?php endforeach; ?>

  <?php foreach ($rails as [$c, $items]): ?>
    <?= \App\Core\View::partial('partials/rail', ['title' => $c['name'], 'sub' => $c['description'] ?? '', 'items' => $items, 'link' => '/category/' . $c['slug'], 'theme' => 'gaming', 'wish' => $wish]) ?>
  <?php endforeach; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Graphics cards', 'sub' => 'Upgrade your PC for gaming and creative work', 'items' => $gpus, 'link' => '/category/graphics-cards', 'theme' => 'gaming', 'wish' => $wish]) ?>

  <?php if ($brands): ?>
  <section class="brand-wall" aria-labelledby="gb-h">
    <header class="rail-head"><h2 id="gb-h">Gaming brands</h2></header>
    <ul><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><?= e($b['brand']) ?><small><?= (int) $b['n'] ?> items</small></a></li><?php endforeach; ?></ul>
  </section>
  <?php endif; ?>

  <section class="box gaming-help">
    <h2>Not sure which console or gaming laptop to choose?</h2>
    <p>Tell us your budget and the games you play — we will suggest a setup and confirm prices and stock before you commit.</p>
    <p><a class="btn btn-primary" href="/contact?type=product">Ask for advice</a></p>
  </section>
</div>
