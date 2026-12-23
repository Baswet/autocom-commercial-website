<?php $wish = \App\Core\Customer::wishlistIds(); ?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <header class="lt-head">
    <h1>Gaming Zone</h1>
    <span class="lt-count"><?= number_format($total) ?> products</span>
  </header>
  <?= \App\Core\View::partial('partials/dept-deals', ['items' => $topDeals, 'title' => 'Top Deals | Gaming', 'link' => '/category/gaming?on_offer=1&sort=discount', 'theme' => 'gaming', 'wish' => $wish]) ?>
  <div id="gaming-cats"><?= \App\Core\View::partial('partials/shortcuts', ['items' => $shortcuts, 'theme' => 'gaming', 'label' => 'Gaming categories']) ?></div>
  <?= \App\Core\View::partial('partials/brand-strip', ['brands' => $brands, 'path' => '/category/gaming', 'theme' => 'gaming', 'title' => 'Gaming brands']) ?>
  <?= \App\Core\View::partial('partials/refurb-section', ['b' => $refurb, 'wish' => $wish]) ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Top gaming picks', 'icon' => 'fire', 'items' => $featured, 'link' => null, 'theme' => 'gaming', 'wish' => $wish, 'card' => 'std']) ?>

  <?= \App\Core\View::partial('partials/campaign', ['c' => \App\Repositories\Campaigns::get('cinematic-gaming')]) ?>

  <?php if (($season = \App\Repositories\Banners::season()) && in_array($season['key'], ['s-christmas', 's-weekend', 's-blackfriday'], true)): ?><?= \App\Core\View::partial('partials/ad', ['b' => $season, 'as' => 'season']) ?><?php endif; ?>

  <?php foreach ($rails as $ri => [$c, $items]): ?>
    <?= \App\Core\View::partial('partials/rail', ['title' => $c['name'], 'sub' => $c['description'] ?? '', 'items' => $items, 'link' => '/category/' . $c['slug'], 'theme' => 'gaming', 'wish' => $wish, 'card' => 'std']) ?>
    <?php if ($ri === 1): ?><?= \App\Core\View::partial('partials/campaign', ['c' => \App\Repositories\Campaigns::get('angle-gaming')]) ?><?php endif; ?>
    <?php if ($ri === 3): ?><?= \App\Core\View::partial('partials/campaign', ['c' => \App\Repositories\Campaigns::get('bigtype-play')]) ?><?php endif; ?>
  <?php endforeach; ?>

  <?= \App\Core\View::partial('partials/rail', ['title' => 'Graphics cards', 'sub' => 'Upgrade your PC for gaming and creative work', 'items' => $gpus, 'link' => '/category/graphics-cards', 'theme' => 'gaming', 'wish' => $wish]) ?>

  <section class="box gaming-help">
    <h2>Not sure which console or gaming laptop to choose?</h2>
    <p>Tell us your budget and the games you play — we will suggest a setup that fits.</p>
    <p><a class="btn btn-primary" href="/contact?type=product">Ask for advice</a></p>
  </section>
</div>
