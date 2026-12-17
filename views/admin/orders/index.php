<?php $S = \App\Controllers\ShopController::STATUSES; ?>
<header class="admin-head"><h1>Orders <span class="muted">(<?= $total ?>)</span></h1></header>
<p class="muted tiny">Orders are requests: no payment is taken online. Call the customer to confirm price, availability and collection or delivery, then update the status and prices here. The customer sees the status in their account.</p>
<form class="card filter-bar" method="get" action="/admin/orders">
  <label class="sr-only" for="oq">Search</label><input id="oq" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Reference, name, phone, email">
  <label class="sr-only" for="os">Status</label><select id="os" name="status"><option value="">All statuses</option><?php foreach ($S as $k => $l): ?><option value="<?= $k ?>"<?= $filters['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
  <button class="btn btn-ghost" type="submit">Filter</button>
</form>
<div class="card table-wrap">
<?php if ($rows): ?>
  <table class="table">
    <thead><tr><th>Reference</th><th>Customer</th><th>Items</th><th>Total</th><th>Fulfilment</th><th>Status</th><th>Placed</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr<?= $r['status'] === 'pending' ? ' class="is-new"' : '' ?>>
        <td><a href="/admin/orders/<?= (int) $r['id'] ?>"><strong><?= e($r['reference']) ?></strong></a></td>
        <td><?= e($r['name']) ?><div class="tiny muted"><?= e($r['phone']) ?><?= $r['customer_id'] ? ' · account' : ' · guest' ?></div></td>
        <td><?= (int) $r['item_count'] ?></td>
        <td><?= $r['unpriced_items'] ? '<span class="muted">To confirm</span>' : e(format_kes((float) $r['items_subtotal'] + (float) $r['delivery_fee'])) ?></td>
        <td><?= $r['delivery_method'] === 'delivery' ? 'Delivery · ' . e($r['town']) : 'Collect in shop' ?></td>
        <td><span class="status status-<?= e($r['status']) ?>"><?= e($S[$r['status']] ?? $r['status']) ?></span></td>
        <td class="tiny"><?= e(date('j M Y, H:i', strtotime($r['created_at']))) ?></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table>
<?php else: ?><p class="muted">No orders yet.</p><?php endif; ?>
</div>
<?= \App\Core\View::partial('partials/pagination', ['page' => $page, 'pages' => $pages, 'base' => '/admin/orders', 'query' => array_filter($filters)]) ?>
