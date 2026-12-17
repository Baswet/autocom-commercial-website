<?php $labels = \App\Controllers\ShopController::STATUSES; $pay = \App\Controllers\ShopController::PAYMENT;
$total = 0.0; $unpriced = 0;
foreach ($items as $i) { if ($i['unit_price'] === null) { $unpriced++; } else { $total += $i['unit_price'] * $i['quantity']; } } ?>
<div class="wrap account">
  <?= \App\Core\View::partial('partials/account-nav', ['section' => $section]) ?>
  <section class="acc-main box">
    <p><a href="/account/orders">← Orders</a></p>
    <h1 class="box-h">Order <?= e($o['reference']) ?></h1>
    <p class="muted">Placed <?= e(date('j M Y, H:i', strtotime($o['created_at']))) ?> · <span class="status st-<?= e($o['status']) ?>"><?= e($labels[$o['status']] ?? $o['status']) ?></span></p>
    <ul class="cart-lines-ro">
      <?php foreach ($items as $i): ?>
        <li><span class="mini-thumb"><?php if ($i['thumb']): ?><img src="/<?= e($i['thumb']) ?>" alt="" width="56" height="56"><?php else: ?><?= icon('package', 22) ?><?php endif; ?></span>
          <span class="mini-name"><a href="/product/<?= e($i['product_slug']) ?>"><?= e($i['product_name']) ?></a><small>Qty <?= (int) $i['quantity'] ?></small></span>
          <strong><?= $i['unit_price'] !== null ? e(format_kes($i['unit_price'] * $i['quantity'])) : 'To be confirmed' ?></strong></li>
      <?php endforeach; ?>
    </ul>
    <dl class="dl">
      <dt>Items</dt><dd><?= e(format_kes($total)) ?><?= $unpriced ? ' + ' . $unpriced . ' to be priced' : '' ?></dd>
      <dt>Delivery</dt><dd><?= $o['delivery_method'] === 'delivery' ? e(trim($o['address'] . ', ' . $o['town'], ', ')) . ($o['delivery_fee'] !== null ? ' — ' . e(format_kes($o['delivery_fee'])) : '') : 'Collect at the shop' ?></dd>
      <dt>Payment</dt><dd><?= e($pay[$o['payment_method']] ?? $o['payment_method']) ?></dd>
      <?php if ($o['admin_note']): ?><dt>Message from <?= e(brand_name()) ?></dt><dd><?= nl2br(e($o['admin_note'])) ?></dd><?php endif; ?>
    </dl>
    <p><a class="btn btn-ghost" href="/contact?type=order">Ask about this order</a> <a class="btn btn-ghost" href="/warranty">Warranty or repair</a></p>
  </section>
</div>
