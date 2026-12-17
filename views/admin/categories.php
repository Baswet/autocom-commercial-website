<?php $c = $edit ?? []; $old = fn ($k, $d = '') => old($k, (string) ($c[$k] ?? $d)); ?>
<header class="admin-head"><h1>Categories</h1></header>
<div class="admin-split">
  <section class="card table-wrap">
    <table class="table">
      <thead><tr><th>Order</th><th>Category</th><th>Products</th><th>Visible</th><th><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= (int) $r['sort_order'] ?></td>
            <td<?= !empty($r['is_child']) ? ' style="padding-left:2rem"' : '' ?>><?= icon($r['icon'] ?: 'grid', 16) ?> <?= !empty($r['is_child']) ? e($r['name']) : '<strong>' . e($r['name']) . '</strong>' ?><div class="tiny muted">/category/<?= e($r['slug']) ?></div></td>
            <td><?= (int) $r['product_count'] ?></td>
            <td><?= $r['is_published'] ? '<span class="status status-published">Yes</span>' : '<span class="status status-draft">Hidden</span>' ?></td>
            <td class="row-actions">
              <a class="btn btn-ghost btn-sm" href="/admin/categories?edit=<?= (int) $r['id'] ?>">Edit</a>
              <form method="post" action="/admin/categories/<?= (int) $r['id'] ?>/delete" data-confirm="Delete this category?"><?= csrf_field() ?><button class="btn btn-ghost btn-sm" type="submit">Delete</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
  <section class="card">
    <h2 class="h3"><?= $edit ? 'Edit “' . e($edit['name']) . '”' : 'Add a category' ?></h2>
    <form method="post" action="/admin/categories/<?= $edit ? (int) $edit['id'] : 'new' ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="field"><label for="c-name">Name *</label><input id="c-name" name="name" required maxlength="120" value="<?= e($old('name')) ?>"></div>
      <div class="field"><label for="c-parent">Department</label><select id="c-parent" name="parent_id"><option value="">— Top-level department —</option><?php foreach ($parents as $pa): if ($edit && (int) $pa['id'] === (int) $edit['id']) continue; ?><option value="<?= (int) $pa['id'] ?>"<?= (string) $old('parent_id') === (string) $pa['id'] ? ' selected' : '' ?>><?= e($pa['name']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="c-fk">Filters <span class="muted">(departments only: spec labels, comma separated, e.g. Processor, Memory, Storage)</span></label><input id="c-fk" name="filter_keys" maxlength="400" value="<?= e($old('filter_keys')) ?>"></div>
      <div class="field"><label for="c-desc">Description</label><textarea id="c-desc" name="description" rows="3" maxlength="1000"><?= e($old('description')) ?></textarea></div>
      <div class="field-row">
        <div class="field"><label for="c-icon">Icon</label><select id="c-icon" name="icon"><?php foreach ($icons as $ic): ?><option value="<?= $ic ?>"<?= $old('icon', 'grid') === $ic ? ' selected' : '' ?>><?= $ic ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="c-order">Order</label><input id="c-order" name="sort_order" type="number" value="<?= e($old('sort_order', '0')) ?>"></div>
      </div>
      <div class="field"><label for="c-img">Card image <span class="muted">(optional, landscape)</span></label><input id="c-img" type="file" name="image" accept="image/jpeg,image/png,image/webp"><?php if (!empty($c['image_path'])): ?><img class="tiny-preview" src="/<?= e($c['image_path']) ?>" alt="" width="120" height="90"><?php endif; ?></div>
      <label class="check"><input type="checkbox" name="is_published" value="1"<?= $old('is_published') ? ' checked' : '' ?>> Show on website</label>
      <div class="field"><label for="c-st">SEO title</label><input id="c-st" name="seo_title" maxlength="160" value="<?= e($old('seo_title')) ?>"></div>
      <div class="field"><label for="c-sd">SEO description</label><textarea id="c-sd" name="seo_description" rows="2" maxlength="300"><?= e($old('seo_description')) ?></textarea></div>
      <button class="btn btn-primary" type="submit">Save category</button>
      <?php if ($edit): ?><a class="btn btn-ghost" href="/admin/categories">Cancel</a><?php endif; ?>
    </form>
  </section>
</div>
