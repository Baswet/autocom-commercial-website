<header class="admin-head">
  <h1>Products <span class="muted">(<?= $total ?>)</span></h1>
  <div class="admin-actions"><a class="btn btn-primary" href="/admin/products/new"><?= icon('plus', 18) ?> Add product</a></div>
</header>

<form class="card filter-bar" method="get" action="/admin/products">
  <label class="sr-only" for="pq">Search</label>
  <input id="pq" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search name, brand, model, SKU">
  <label class="sr-only" for="ps">Status</label>
  <select id="ps" name="status"><option value="">All statuses</option><?php foreach (['published' => 'Published', 'draft' => 'Draft', 'archived' => 'Archived'] as $k => $l): ?><option value="<?= $k ?>"<?= $filters['status'] === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
  <label class="sr-only" for="pc">Category</label>
  <select id="pc" name="category"><option value="">All categories</option><?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>"<?= (string) $filters['category'] === (string) $c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
  <label class="sr-only" for="pcond">Condition</label>
  <select id="pcond" name="cond"><option value="">New &amp; refurbished</option><?php foreach (['New', 'Refurbished', 'Ex-UK / Used'] as $k): ?><option<?= ($filters['cond'] ?? '') === $k ? ' selected' : '' ?>><?= $k ?></option><?php endforeach; ?></select>
  <label class="check"><input type="checkbox" name="demo" value="1"<?= $filters['demo'] ? ' checked' : '' ?>> Demo only</label>
  <button class="btn btn-ghost" type="submit">Filter</button>
</form>

<?php if ($filters['demo']): ?>
  <form method="post" action="/admin/products/purge-demo" class="card danger-zone" data-confirm="Delete ALL demo products permanently? This cannot be undone.">
    <?= csrf_field() ?>
    <p><strong>Remove demo data.</strong> Deletes every product flagged as demo, with its images. Real products are not affected.</p>
    <button class="btn btn-danger" type="submit"><?= icon('trash', 16) ?> Delete all demo products</button>
  </form>
<?php endif; ?>

<div class="card table-wrap">
<?php if ($rows): ?>
  <table class="table">
    <thead><tr><th scope="col"><span class="sr-only">Photo</span></th><th scope="col">Product</th><th scope="col">Category</th><th scope="col">Price</th><th scope="col">Stock</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $p): ?>
      <tr>
        <td class="thumb-cell"><?php if ($p['thumb']): ?><img src="/<?= e($p['thumb']) ?>" alt="" width="48" height="48" loading="lazy"><?php else: ?><span class="no-thumb" title="No photo"><?= icon('image', 18) ?></span><?php endif; ?></td>
        <td><a href="/admin/products/<?= (int) $p['id'] ?>/edit"><strong><?= e($p['name']) ?></strong></a>
          <div class="tiny muted"><?= e(trim(($p['brand'] ?? '') . ' ' . ($p['model'] ?? ''))) ?>
            <?php if ($p['is_demo']): ?><span class="pill pill-demo">Demo</span><?php endif; ?>
            <?php if ($p['is_featured']): ?><span class="pill">Featured</span><?php endif; ?>
            <?php if ($p['is_new']): ?><span class="pill">New</span><?php endif; ?></div></td>
        <td><?= e($p['category_name'] ?? '—') ?></td>
        <td><?= $p['price'] !== null ? e(format_kes($p['price'])) : ($p['market_price'] !== null ? '<span class="muted" title="Indicative market price">≈ ' . e(format_kes($p['market_price'])) . '</span>' : '<span class="muted">On request</span>') ?></td>
        <td><?= e(availability_label($p['availability'])) ?></td>
        <td><span class="status status-<?= e($p['status']) ?>"><?= e(ucfirst($p['status'])) ?></span></td>
        <td class="row-actions">
          <a class="btn btn-ghost btn-sm" href="/admin/products/<?= (int) $p['id'] ?>/edit">Edit</a>
          <form method="post" action="/admin/products/<?= (int) $p['id'] ?>/status">
            <?= csrf_field() ?>
            <?php if ($p['status'] !== 'published'): ?><button class="btn btn-ghost btn-sm" name="status" value="published">Publish</button><?php endif; ?>
            <?php if ($p['status'] !== 'archived'): ?><button class="btn btn-ghost btn-sm" name="status" value="archived">Archive</button><?php else: ?><button class="btn btn-ghost btn-sm" name="status" value="draft">Restore</button><?php endif; ?>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php else: ?>
  <p class="muted">No products match.</p>
<?php endif; ?>
</div>
<?= \App\Core\View::partial('partials/pagination', ['page' => $page, 'pages' => $pages, 'base' => '/admin/products', 'query' => array_filter($filters)]) ?>
