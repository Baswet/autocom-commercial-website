<?php $labels = \App\Controllers\ShopController::STATUSES; $pay = \App\Controllers\ShopController::PAYMENT; ?>
<div class="wrap narrow">
  <section class="box success" role="status">
    <span class="success-ic"><?= icon('check', 36) ?></span>
    <h1>Thank you — we received your order</h1>
    <p>Your order reference is <strong class="ref"><?= e($o['reference']) ?></strong>.</p>
    <p class="muted">We will call <?= e($o['phone']) ?> to confirm prices, availability and <?= $o['delivery_method'] === 'delivery' ? 'delivery' : 'collection' ?>. Nothing has been charged.</p>
  </section>
  <section class="box">
    <h2 class="box-h">Order details</h2>
    <table class="tbl">
      <thead><tr><th>Item</th><th>Qty</th><th class="num">Price</th></tr></thead>
      <tbody>
        <?php foreach ($items as $i): ?><tr><td><a href="/product/<?= e($i['product_slug']) ?>"><?= e($i['product_name']) ?></a></td><td><?= (int) $i['quantity'] ?></td><td class="num"><?= $i['unit_price'] !== null ? e(format_kes($i['unit_price'] * $i['quantity'])) : 'To be confirmed' ?></td></tr><?php endforeach; ?>
      </tbody>
    </table>
    <dl class="dl">
      <dt>Status</dt><dd><?= e($labels[$o['status']] ?? $o['status']) ?></dd>
      <dt>Option</dt><dd><?= $o['delivery_method'] === 'delivery' ? 'Delivery to ' . e(trim($o['address'] . ', ' . $o['town'], ', ')) : 'Collect at the shop' ?></dd>
      <dt>Payment</dt><dd><?= e($pay[$o['payment_method']] ?? $o['payment_method']) ?></dd>
      <dt>Priced items subtotal</dt><dd><?= e(format_kes($o['items_subtotal'])) ?><?= $o['unpriced_items'] ? ' + ' . (int) $o['unpriced_items'] . ' item(s) to be priced' : '' ?></dd>
    </dl>
    <p><a class="btn btn-primary" href="/">Continue shopping</a> <?php if (\App\Core\Customer::id()): ?><a class="btn btn-ghost" href="/account/orders">My orders</a><?php else: ?><a class="btn btn-ghost" href="/account/register">Create an account to track orders</a><?php endif; ?></p>
  </section>
</div>
