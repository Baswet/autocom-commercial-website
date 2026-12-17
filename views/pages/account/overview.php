<?php $labels = \App\Controllers\ShopController::STATUSES; ?>
<div class="wrap account">
  <?= \App\Core\View::partial('partials/account-nav', ['section' => $section]) ?>
  <section class="acc-main">
    <div class="box"><h1 class="box-h">Account overview</h1>
      <div class="acc-cards">
        <div class="acc-card"><h2>Account details</h2><p><strong><?= e($u['name']) ?></strong><br><?= e($u['email']) ?><?= $u['phone'] ? '<br>' . e($u['phone']) : '' ?></p><a href="/account/profile">Edit details</a></div>
        <div class="acc-card"><h2>Delivery address</h2><p><?= $u['address'] ? e($u['address']) . '<br>' . e($u['town'] ?? '') : '<span class="muted">No address saved yet.</span>' ?></p><a href="/account/profile">Edit address</a></div>
        <div class="acc-card"><h2>Orders</h2><p><strong><?= $orderCount ?></strong> order<?= $orderCount === 1 ? '' : 's' ?></p><a href="/account/orders">View orders</a></div>
        <div class="acc-card"><h2>Saved items</h2><p><strong><?= $wishCount ?></strong> item<?= $wishCount === 1 ? '' : 's' ?></p><a href="/account/wishlist">View saved items</a></div>
      </div>
    </div>
    <?php if ($orders): ?>
      <div class="box"><h2 class="box-h">Recent orders</h2>
        <ul class="order-list"><?php foreach ($orders as $o): ?><li><a href="/account/orders/<?= e($o['reference']) ?>"><strong><?= e($o['reference']) ?></strong><span><?= e(date('j M Y', strtotime($o['created_at']))) ?></span><span class="status st-<?= e($o['status']) ?>"><?= e($labels[$o['status']] ?? $o['status']) ?></span></a></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>
  </section>
</div>
