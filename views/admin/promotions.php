<?php $pr = $edit ?? []; $old = fn ($k, $d = '') => old($k, (string) ($pr[$k] ?? $d)); $d = fn ($k) => !empty($pr[$k]) ? date('Y-m-d', strtotime($pr[$k])) : ''; ?>
<header class="admin-head"><h1>Promotions</h1></header>
<p class="muted">Only <strong>approved</strong> promotions within their dates appear on the site. A “previous price” must be a genuine earlier price, higher than the current price.</p>
<div class="admin-split">
  <section class="card table-wrap">
    <?php if ($rows): ?>
    <table class="table"><thead><tr><th>Promotion</th><th>Dates</th><th>Products</th><th>Approved</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><strong><?= e($r['title']) ?></strong></td>
        <td class="tiny"><?= $r['starts_at'] ? e(date('j M Y', strtotime($r['starts_at']))) : 'Now' ?> – <?= $r['ends_at'] ? e(date('j M Y', strtotime($r['ends_at']))) : 'open' ?></td>
        <td><?= (int) $r['product_count'] ?></td><td><?= $r['is_approved'] ? '<span class="status status-published">Yes</span>' : '<span class="status status-draft">No</span>' ?></td>
        <td class="row-actions"><a class="btn btn-ghost btn-sm" href="/admin/promotions?edit=<?= (int) $r['id'] ?>">Edit</a>
          <form method="post" action="/admin/promotions/<?= (int) $r['id'] ?>/delete" data-confirm="Delete this promotion?"><?= csrf_field() ?><button class="btn btn-ghost btn-sm">Delete</button></form></td></tr>
    <?php endforeach; ?></tbody></table>
    <?php else: ?><p class="muted">No promotions. The Offers page says there are no active offers.</p><?php endif; ?>
  </section>
  <section class="card">
    <h2 class="h3"><?= $edit ? 'Edit promotion' : 'New promotion' ?></h2>
    <form method="post" action="/admin/promotions/<?= $edit ? (int) $edit['id'] : 'new' ?>">
      <?= csrf_field() ?>
      <div class="field"><label for="p-t">Title *</label><input id="p-t" name="title" required maxlength="160" value="<?= e($old('title')) ?>"></div>
      <div class="field"><label for="p-d">Description</label><textarea id="p-d" name="description" rows="2" maxlength="500"><?= e($old('description')) ?></textarea></div>
      <div class="field-row">
        <div class="field"><label for="p-s">Starts</label><input id="p-s" type="date" name="starts_at" value="<?= e(old('starts_at', $d('starts_at'))) ?>"></div>
        <div class="field"><label for="p-e">Ends</label><input id="p-e" type="date" name="ends_at" value="<?= e(old('ends_at', $d('ends_at'))) ?>"></div>
      </div>
      <label class="check"><input type="checkbox" name="is_approved" value="1"<?= $old('is_approved') ? ' checked' : '' ?>> Approved by owner — show on website</label>
      <?php if ($edit): ?>
        <fieldset class="field"><legend>Add a product to this promotion</legend>
          <div class="field-row">
            <div class="field"><label for="p-lp">Product</label><select id="p-lp" name="link_product"><option value="">—</option><?php foreach ($products as $pp): ?><option value="<?= (int) $pp['id'] ?>"><?= e($pp['name']) ?><?= $pp['price'] !== null ? ' — ' . e(format_kes($pp['price'])) : ' (no price)' ?></option><?php endforeach; ?></select></div>
            <div class="field"><label for="p-pp">Previous price (KES, optional)</label><input id="p-pp" name="previous_price" inputmode="decimal"></div>
          </div>
        </fieldset>
        <?php if ($linked): ?><ul class="linked-list"><?php foreach ($linked as $l): ?><li><?= e($l['name']) ?> — now <?= e(format_kes($l['price'])) ?: 'no price' ?><?= $l['previous_price'] ? ', was ' . e(format_kes($l['previous_price'])) : '' ?> <button class="btn btn-ghost btn-sm" name="unlink" value="<?= (int) $l['id'] ?>">Remove</button></li><?php endforeach; ?></ul><?php endif; ?>
      <?php else: ?><p class="tiny muted">Save the promotion first, then add products.</p><?php endif; ?>
      <button class="btn btn-primary" type="submit">Save promotion</button>
    </form>
  </section>
</div>
