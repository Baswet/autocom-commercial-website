<?php $S = \App\Controllers\Admin\EnquiryAdminController::STATUSES; $T = \App\Controllers\EnquiryController::TYPES; ?>
<header class="admin-head">
  <h1>Enquiries <span class="muted">(<?= $total ?>)</span></h1>
  <div class="admin-actions"><a class="btn btn-ghost" href="<?= e(url('/admin/enquiries/export', array_filter($filters))) ?>"><?= icon('log', 16) ?> Export CSV</a></div>
</header>
<form class="card filter-bar" method="get" action="/admin/enquiries">
  <label class="sr-only" for="eq">Search</label><input id="eq" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Name, phone, reference, message">
  <label class="sr-only" for="es">Status</label><select id="es" name="status"><option value="">All statuses</option><?php foreach ($S as $k => $l): ?><option value="<?= $k ?>"<?= $filters['status'] === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
  <label class="sr-only" for="et">Type</label><select id="et" name="type"><option value="">All types</option><?php foreach ($T as $k => $l): ?><option value="<?= $k ?>"<?= $filters['type'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
  <button class="btn btn-ghost" type="submit">Filter</button>
</form>
<div class="card table-wrap">
<?php if ($rows): ?>
  <table class="table">
    <thead><tr><th>Reference</th><th>Customer</th><th>Type</th><th>About</th><th>Status</th><th>Received</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr<?= $r['status'] === 'new' ? ' class="is-new"' : '' ?>>
        <td><a href="/admin/enquiries/<?= (int) $r['id'] ?>"><strong><?= e($r['reference']) ?></strong></a></td>
        <td><?= e($r['name']) ?><div class="tiny muted"><?= e($r['phone']) ?></div></td>
        <td><?= e($T[$r['type']] ?? $r['type']) ?></td>
        <td class="tiny"><?= e(excerpt($r['product_interest'] ?: $r['message'], 60)) ?></td>
        <td><span class="status status-<?= e($r['status']) ?>"><?= e($S[$r['status']] ?? $r['status']) ?></span></td>
        <td class="tiny"><?= e(date('j M Y, H:i', strtotime($r['created_at']))) ?></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table>
<?php else: ?><p class="muted">No enquiries match.</p><?php endif; ?>
</div>
<?= \App\Core\View::partial('partials/pagination', ['page' => $page, 'pages' => $pages, 'base' => '/admin/enquiries', 'query' => array_filter($filters)]) ?>
