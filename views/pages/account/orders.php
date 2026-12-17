<?php $labels = \App\Controllers\ShopController::STATUSES; ?>
<div class="wrap account">
  <?= \App\Core\View::partial('partials/account-nav', ['section' => $section]) ?>
  <section class="acc-main box">
    <h1 class="box-h">Orders</h1>
    <?php if (!$orders): ?>
      <div class="empty"><?= icon('package', 40) ?><h2>You have placed no orders yet</h2><p><a class="btn btn-primary" href="/">Start shopping</a></p></div>
    <?php else: ?>
      <ul class="order-list">
        <?php foreach ($orders as $o): ?>
          <li><a href="/account/orders/<?= e($o['reference']) ?>"><strong><?= e($o['reference']) ?></strong><span><?= e($o['first_item']) ?><?= $o['item_count'] > 1 ? ' + ' . ((int) $o['item_count'] - 1) . ' more' : '' ?></span><span><?= e(date('j M Y', strtotime($o['created_at']))) ?></span><span class="status st-<?= e($o['status']) ?>"><?= e($labels[$o['status']] ?? $o['status']) ?></span><?= icon('chevron-right', 16) ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
