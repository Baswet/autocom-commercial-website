<?php $labels = ['business_name' => 'Business name', 'phone' => 'Telephone', 'whatsapp_number' => 'WhatsApp number', 'address_line' => 'Address', 'opening_hours' => 'Opening hours']; ?>
<header class="admin-head">
  <h1>Dashboard</h1>
  <div class="admin-actions"><a class="btn btn-primary" href="/admin/products/new"><?= icon('plus', 18) ?> Add product</a></div>
</header>

<?php if ($stats['demo'] || $unverified): ?>
<section class="card launch-check" aria-labelledby="lc-h">
  <h2 id="lc-h" class="h3"><?= icon('alert', 18) ?> Before you launch</h2>
  <ul>
    <?php if ($stats['demo']): ?>
      <li><strong><?= $stats['demo'] ?> demo products</strong> are still in the catalogue. They never show on the live site, but should be removed. <a href="/admin/products?demo=1">Review</a></li>
    <?php endif; ?>
    <?php foreach ($unverified as $k): ?>
      <li><?= e($labels[$k]) ?> is not yet confirmed — it is hidden on the live site. <a href="/admin/settings">Confirm in Business info</a></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<ul class="stat-grid">
  <li class="card stat"><span class="stat-n"><?= $stats['new_orders'] ?></span><span>Orders to confirm</span><a href="/admin/orders?status=pending">View</a></li>
  <li class="card stat"><span class="stat-n"><?= $stats['customers'] ?></span><span>Customer accounts</span><a href="/admin/customers">View</a></li>
  <li class="card stat"><span class="stat-n"><?= $stats['catalogue'] ?></span><span>Catalogue listings (price on request)</span><a href="/admin/products?listing=catalogue">View</a></li>
  <li class="card stat"><span class="stat-n"><?= $stats['new_enquiries'] ?></span><span>New enquiries</span><a href="/admin/enquiries?status=new">View</a></li>
  <li class="card stat"><span class="stat-n"><?= $stats['open_enquiries'] ?></span><span>In progress</span><a href="/admin/enquiries?status=in_progress">View</a></li>
  <li class="card stat"><span class="stat-n"><?= $stats['published'] ?></span><span>Live products</span><a href="/admin/products?status=published">View</a></li>
  <li class="card stat"><span class="stat-n"><?= $stats['drafts'] ?></span><span>Drafts</span><a href="/admin/products?status=draft">View</a></li>
  <li class="card stat"><span class="stat-n"><?= $stats['no_image'] ?></span><span>Live without photo</span></li>
  <li class="card stat"><span class="stat-n"><?= $stats['no_price'] ?></span><span>Live without price</span></li>
</ul>

<section class="card" aria-labelledby="lo-h">
  <div class="card-head"><h2 id="lo-h" class="h3">Latest orders</h2><a href="/admin/orders">All orders</a></div>
  <?php if ($latestOrders): ?>
    <table class="table"><thead><tr><th>Reference</th><th>Name</th><th>Status</th><th>Placed</th></tr></thead><tbody>
      <?php foreach ($latestOrders as $r): ?><tr><td><a href="/admin/orders/<?= (int) $r['id'] ?>"><?= e($r['reference']) ?></a></td><td><?= e($r['name']) ?></td><td><span class="status status-<?= e($r['status']) ?>"><?= e(\App\Controllers\ShopController::STATUSES[$r['status']] ?? $r['status']) ?></span></td><td><?= e(date('j M, H:i', strtotime($r['created_at']))) ?></td></tr><?php endforeach; ?>
    </tbody></table>
  <?php else: ?><p class="muted">No orders yet.</p><?php endif; ?>
</section>

<section class="card" aria-labelledby="le-h">
  <div class="card-head"><h2 id="le-h" class="h3">Latest enquiries</h2><a href="/admin/enquiries">All enquiries</a></div>
  <?php if ($latest): ?>
    <table class="table">
      <thead><tr><th>Reference</th><th>Name</th><th>Type</th><th>Status</th><th>Received</th></tr></thead>
      <tbody>
        <?php foreach ($latest as $r): ?>
          <tr><td><a href="/admin/enquiries/<?= (int) $r['id'] ?>"><?= e($r['reference']) ?></a></td><td><?= e($r['name']) ?></td><td><?= e(\App\Controllers\EnquiryController::TYPES[$r['type']] ?? $r['type']) ?></td><td><span class="status status-<?= e($r['status']) ?>"><?= e(\App\Controllers\Admin\EnquiryAdminController::STATUSES[$r['status']] ?? $r['status']) ?></span></td><td><?= e(date('j M, H:i', strtotime($r['created_at']))) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="muted">No enquiries yet.</p>
  <?php endif; ?>
</section>
