<?php $S = \App\Controllers\ShopController::STATUSES; $P = \App\Controllers\ShopController::PAYMENT; ?>
<header class="admin-head">
  <h1>Order <?= e($o['reference']) ?></h1>
  <div class="admin-actions"><a class="btn btn-ghost" href="/admin/orders">Back to orders</a></div>
</header>
<form method="post" action="/admin/orders/<?= (int) $o['id'] ?>">
<?= csrf_field() ?>
<div class="form-grid">
  <div class="form-main">
    <section class="card table-wrap">
      <h2 class="h3">Items</h2>
      <table class="table">
        <thead><tr><th>Product</th><th>Qty</th><th>Unit price (KES)</th><th>Line</th></tr></thead>
        <tbody><?php foreach ($items as $i): ?>
          <tr>
            <td><?php if ($i['product_slug']): ?><a href="/product/<?= e($i['product_slug']) ?>" target="_blank" rel="noopener"><?= e($i['product_name']) ?></a><?php else: ?><?= e($i['product_name']) ?><?php endif; ?></td>
            <td><?= (int) $i['quantity'] ?></td>
            <td><label class="sr-only" for="pr<?= (int) $i['id'] ?>">Unit price</label><input id="pr<?= (int) $i['id'] ?>" name="price[<?= (int) $i['id'] ?>]" inputmode="decimal" size="10" value="<?= $i['unit_price'] !== null ? e((string) (float) $i['unit_price']) : '' ?>" placeholder="Confirm price"></td>
            <td><?= $i['unit_price'] !== null ? e(format_kes((float) $i['unit_price'] * (int) $i['quantity'])) : '<span class="muted">—</span>' ?></td>
          </tr>
        <?php endforeach; ?></tbody>
      </table>
      <div class="field-row">
        <div class="field"><label for="df">Delivery fee (KES)</label><input id="df" name="delivery_fee" inputmode="decimal" value="<?= $o['delivery_fee'] !== null ? e((string) (float) $o['delivery_fee']) : '' ?>"></div>
        <div class="field"><p class="tiny muted">Items: <?= e(format_kes($o['items_subtotal'] ?? 0)) ?><?= $o['unpriced_items'] ? ' + ' . (int) $o['unpriced_items'] . ' item(s) to price' : '' ?></p></div>
      </div>
    </section>
    <section class="card">
      <h2 class="h3">Customer</h2>
      <p><strong><?= e($o['name']) ?></strong><br><a href="<?= e(tel_link($o['phone'])) ?>"><?= e($o['phone']) ?></a><?php if ($o['email']): ?><br><a href="mailto:<?= e($o['email']) ?>"><?= e($o['email']) ?></a><?php endif; ?></p>
      <p class="tiny muted"><?= $o['customer_id'] ? 'Registered customer (' . e($o['account_email']) . ')' : 'Guest checkout' ?></p>
      <p><strong>Fulfilment:</strong> <?= $o['delivery_method'] === 'delivery' ? 'Delivery to ' . e($o['town']) . ' — ' . e($o['address']) : 'Collect at the shop' ?><br>
         <strong>Payment:</strong> <?= e($P[$o['payment_method']] ?? $o['payment_method']) ?></p>
      <?php if ($o['notes']): ?><p><strong>Customer note:</strong><br><?= nl2br(e($o['notes'])) ?></p><?php endif; ?>
    </section>
  </div>
  <aside class="form-side">
    <section class="card">
      <h2 class="h3">Status</h2>
      <div class="field"><label for="st">Order status</label><select id="st" name="status"><?php foreach ($S as $k => $l): ?><option value="<?= $k ?>"<?= $o['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="an">Note to the customer <span class="muted">(shown in their account)</span></label><textarea id="an" name="admin_note" rows="4" maxlength="3000"><?= e($o['admin_note']) ?></textarea></div>
      <p class="tiny muted">Placed <?= e(date('j M Y, H:i', strtotime($o['created_at']))) ?> · updated <?= e(date('j M Y, H:i', strtotime($o['updated_at']))) ?></p>
      <button class="btn btn-primary btn-block" type="submit">Save order</button>
    </section>
  </aside>
</div>
</form>
