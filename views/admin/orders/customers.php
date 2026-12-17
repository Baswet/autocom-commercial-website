<header class="admin-head"><h1>Customers <span class="muted">(<?= count($rows) ?>)</span></h1></header>
<form class="card filter-bar" method="get" action="/admin/customers"><label class="sr-only" for="cq">Search</label><input id="cq" type="search" name="q" value="<?= e($q) ?>" placeholder="Name, email, phone"><button class="btn btn-ghost" type="submit">Search</button></form>
<div class="card table-wrap">
<?php if ($rows): ?>
  <table class="table"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Town</th><th>Orders</th><th>Saved</th><th>Joined</th></tr></thead>
  <tbody><?php foreach ($rows as $r): ?><tr>
    <td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><?= e($r['town']) ?></td>
    <td><?php if ($r['orders']): ?><a href="/admin/orders?q=<?= e(rawurlencode($r['email'])) ?>"><?= (int) $r['orders'] ?></a><?php else: ?>0<?php endif; ?></td>
    <td><?= (int) $r['saved'] ?></td><td class="tiny"><?= e(date('j M Y', strtotime($r['created_at']))) ?></td>
  </tr><?php endforeach; ?></tbody></table>
<?php else: ?><p class="muted">No customer accounts yet.</p><?php endif; ?>
</div>
