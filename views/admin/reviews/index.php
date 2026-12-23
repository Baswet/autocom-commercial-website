<?php use App\Controllers\Admin\ReviewAdminController as R; ?>
<header class="admin-head"><h1>Reviews</h1></header>
<p class="muted">Customers who are signed in can rate and review products. A review is shown on the website, and counts towards the product’s star rating, only after you approve it. “Verified purchase” means the customer has an AutoCom order for that product.</p>
<nav class="tabs" aria-label="Review status">
  <?php foreach (R::STATUSES as $k => $label): ?><a class="btn btn-sm <?= $k === $status ? 'btn-primary' : 'btn-ghost' ?>" href="/admin/reviews?status=<?= $k ?>"><?= $label ?> (<?= (int) ($counts[$k] ?? 0) ?>)</a> <?php endforeach; ?>
</nav>
<section class="card table-wrap">
  <?php if ($rows): ?>
  <table class="table"><thead><tr><th>Product</th><th>Rating</th><th>Review</th><th>Customer</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><a href="/product/<?= e($r['product_slug']) ?>" target="_blank" rel="noopener"><?= e($r['product_name']) ?></a></td>
      <td><span aria-label="<?= (int) $r['rating'] ?> out of 5"><?= str_repeat('★', (int) $r['rating']) . str_repeat('☆', 5 - (int) $r['rating']) ?></span></td>
      <td><?php if ($r['title']): ?><strong><?= e($r['title']) ?></strong><br><?php endif; ?><?= nl2br(e($r['body'])) ?><br><span class="tiny muted"><?= e(date('j M Y H:i', strtotime($r['updated_at']))) ?><?= $r['verified'] ? ' · Verified purchase' : '' ?></span></td>
      <td class="tiny"><?= e($r['customer_name']) ?><br><?= e($r['customer_email']) ?></td>
      <td class="row-actions"><form method="post" action="/admin/reviews/<?= (int) $r['id'] ?>"><?= csrf_field() ?>
        <?php if ($r['status'] !== 'approved'): ?><button class="btn btn-primary btn-sm" name="action" value="approved">Approve</button><?php endif; ?>
        <?php if ($r['status'] !== 'rejected'): ?><button class="btn btn-ghost btn-sm" name="action" value="rejected">Reject</button><?php endif; ?>
        <button class="btn btn-ghost btn-sm" name="action" value="delete" data-confirm="Delete this review permanently?">Delete</button></form></td></tr>
  <?php endforeach; ?></tbody></table>
  <?php else: ?><p class="muted">No <?= strtolower(R::STATUSES[$status]) ?> reviews.</p><?php endif; ?>
</section>
