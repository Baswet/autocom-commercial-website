<header class="admin-head"><h1>Activity log</h1></header>
<div class="card table-wrap">
  <table class="table">
    <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Details</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td class="tiny"><?= e(date('j M Y, H:i:s', strtotime($r['created_at']))) ?></td><td><?= e($r['user_name'] ?? '—') ?></td><td><code><?= e($r['action']) ?></code><?= $r['entity'] ? ' <span class="tiny muted">' . e($r['entity']) . ($r['entity_id'] ? ' #' . (int) $r['entity_id'] : '') . '</span>' : '' ?></td><td class="tiny"><?= e($r['details']) ?></td></tr>
    <?php endforeach; ?></tbody>
  </table>
</div>
<?= \App\Core\View::partial('partials/pagination', ['page' => $page, 'pages' => $pages, 'base' => '/admin/audit', 'query' => []]) ?>
