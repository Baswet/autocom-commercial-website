<?php /** Recently viewed products (this browser session), newest first. @var array $items */ $wish = \App\Core\Customer::wishlistIds(); ?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <section class="dept tone-paper recent-page" aria-labelledby="recent-h">
    <header class="dept-head"><div><h1 id="recent-h">Your Recent Finds</h1><p>Products you have looked at on this device, newest first.</p></div><a class="dept-all" href="/shop">Keep browsing <?= icon('arrow-right', 16) ?></a></header>
    <?php if ($items): ?>
      <div class="grid-p"><?php foreach ($items as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish]) ?><?php endforeach; ?></div>
    <?php else: ?>
      <p class="rf-empty"><?= icon('eye', 20) ?> <span>Nothing here yet. Products you view will appear here.</span> <a href="/shop">Start browsing <?= icon('arrow-right', 14) ?></a></p>
    <?php endif; ?>
  </section>
</div>
