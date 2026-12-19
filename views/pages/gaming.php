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
  <section class="circles panel-violet" id="gaming-cats" aria-labelledby="gc-h">
    <header class="rail-head"><div class="rail-title"><h2 id="gc-h">Gaming Categories</h2></div></header>
    <ul>
      <?php foreach ($children as $c): ?>
        <li><a href="/category/<?= e($c['slug']) ?>">
          <span class="circle<?= empty($c['image_path']) ? ' circle-ic' : '' ?>"><?php if (!empty($c['image_path'])): ?><img src="/<?= e($c['image_path']) ?>" alt="" width="140" height="140" loading="lazy"><?php else: ?><?= icon($c['icon'] ?: 'gamepad', 40) ?><?php endif; ?></span>
          <span class="circle-l"><?= e($c['name']) ?></span>
        </a></li>
      <?php endforeach; ?>
      <li><a href="/category/graphics-cards"><span class="circle circle-ic"><?= icon('chip', 40) ?></span><span class="circle-l">Graphics cards</span></a></li>
    </ul>
  </section>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Top gaming picks', 'icon' => 'fire', 'items' => $featured, 'link' => null, 'theme' => 'gaming', 'wish' => $wish, 'card' => 'tech']) ?>

  <?= \App\Core\View::partial('partials/campaign', ['c' => \App\Repositories\Campaigns::get('cinematic-gaming')]) ?>

  <?php if (($season = \App\Repositories\Banners::season()) && in_array($season['key'], ['s-christmas', 's-weekend', 's-blackfriday'], true)): ?><?= \App\Core\View::partial('partials/ad', ['b' => $season, 'as' => 'season']) ?><?php endif; ?>

  <?php foreach ($rails as $ri => [$c, $items]): ?>
    <?= \App\Core\View::partial('partials/rail', ['title' => $c['name'], 'sub' => $c['description'] ?? '', 'items' => $items, 'link' => '/category/' . $c['slug'], 'theme' => 'gaming', 'wish' => $wish, 'card' => $ri % 2 ? 'std' : 'tech']) ?>
    <?php if ($ri === 1): ?><?= \App\Core\View::partial('partials/campaign', ['c' => \App\Repositories\Campaigns::get('angle-gaming')]) ?><?php endif; ?>
    <?php if ($ri === 3): ?><?= \App\Core\View::partial('partials/campaign', ['c' => \App\Repositories\Campaigns::get('bigtype-play')]) ?><?php endif; ?>
  <?php endforeach; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Graphics cards', 'sub' => 'Upgrade your PC for gaming and creative work', 'items' => $gpus, 'link' => '/category/graphics-cards', 'theme' => 'gaming', 'wish' => $wish]) ?>

  <?php if ($brands): ?>
  <section class="brand-wall" aria-labelledby="gb-h">
    <header class="rail-head"><h2 id="gb-h">Gaming brands</h2></header>
    <ul><?php foreach ($brands as $b): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($b['brand'])) ?>"><?= e($b['brand']) ?></a></li><?php endforeach; ?></ul>
  </section>
  <?php endif; ?>

  <section class="box gaming-help">
    <h2>Not sure which console or gaming laptop to choose?</h2>
    <p>Tell us your budget and the games you play — we will suggest a setup that fits.</p>
    <p><a class="btn btn-primary" href="/contact?type=product">Ask for advice</a></p>
  </section>
</div>
