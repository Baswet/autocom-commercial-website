<?php
use App\Controllers\Admin\ContentController as CC;
$pr = $edit ?? [];
$old = fn ($k, $d = '') => old($k, (string) ($pr[$k] ?? $d));
$dt = fn ($k) => !empty($pr[$k]) ? date('Y-m-d\TH:i', strtotime($pr[$k])) : '';
$badge = ['Live' => 'status-published', 'Scheduled' => 'status-draft', 'Ended' => 'status-archived', 'Draft' => 'status-draft'];
?>
<header class="admin-head"><h1>Promotions</h1></header>
<p class="muted">A promotion sets a <strong>promotional price</strong> for each product. Customers pay it on product cards, the product page, the cart and checkout while the promotion is <strong>approved</strong> and between its start and end. Before and after those times the normal price applies again automatically. The percentage off is calculated from the two prices. A product can only be in one approved promotion at a time. Tick <strong>Flash Sale</strong> to show the promotion in the homepage Flash Sales rail with a countdown to its end.</p>
<div class="admin-split">
  <section class="card table-wrap">
    <?php if ($rows): ?>
    <table class="table"><thead><tr><th>Promotion</th><th>Runs</th><th>Products</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
    <?php foreach ($rows as $r): $st = CC::promotionStatus($r); ?>
      <tr><td><strong><?= e($r['title']) ?></strong><?= !empty($r['is_flash']) ? ' <span class="status status-published">Flash Sale</span>' : '' ?></td>
        <td class="tiny"><?= $r['starts_at'] ? e(date('j M Y H:i', strtotime($r['starts_at']))) : 'Now' ?> – <?= $r['ends_at'] ? e(date('j M Y H:i', strtotime($r['ends_at']))) : 'open' ?></td>
        <td><?= (int) $r['product_count'] ?></td><td><span class="status <?= $badge[$st] ?>"><?= $st ?></span></td>
        <td class="row-actions"><a class="btn btn-ghost btn-sm" href="/admin/promotions?edit=<?= (int) $r['id'] ?>">Edit</a>
          <form method="post" action="/admin/promotions/<?= (int) $r['id'] ?>/delete" data-confirm="Delete this promotion? Its products return to their normal prices."><?= csrf_field() ?><button class="btn btn-ghost btn-sm">Delete</button></form></td></tr>
    <?php endforeach; ?></tbody></table>
    <?php else: ?><p class="muted">No promotions yet. The Deals page and Flash Sales rail stay hidden until one is approved.</p><?php endif; ?>
  </section>
  <section class="card">
    <h2 class="h3"><?= $edit ? 'Edit promotion' : 'New promotion' ?><?= $edit ? ' <span class="status ' . $badge[CC::promotionStatus($edit)] . '">' . CC::promotionStatus($edit) . '</span>' : '' ?></h2>
    <form method="post" action="/admin/promotions/<?= $edit ? (int) $edit['id'] : 'new' ?>">
      <?= csrf_field() ?>
      <div class="field"><label for="p-t">Title *</label><input id="p-t" name="title" required maxlength="160" value="<?= e($old('title')) ?>"></div>
      <div class="field"><label for="p-d">Description</label><textarea id="p-d" name="description" rows="2" maxlength="500"><?= e($old('description')) ?></textarea></div>
      <div class="field-row">
        <div class="field"><label for="p-s">Starts</label><input id="p-s" type="datetime-local" name="starts_at" value="<?= e(old('starts_at', $dt('starts_at'))) ?>"><small class="muted">Empty = immediately</small></div>
        <div class="field"><label for="p-e">Ends</label><input id="p-e" type="datetime-local" name="ends_at" value="<?= e(old('ends_at', $dt('ends_at'))) ?>"><small class="muted">Nairobi time</small></div>
      </div>
      <label class="check"><input type="checkbox" name="is_approved" value="1"<?= $old('is_approved') ? ' checked' : '' ?>> Approved — active on the website between the dates</label>
      <label class="check"><input type="checkbox" name="is_flash" value="1"<?= $old('is_flash') ? ' checked' : '' ?>> Flash Sale — homepage rail with countdown (needs an end)</label>
      <?php if ($edit): ?>
        <?php if ($linked): ?>
        <h3 class="h4">Products in this promotion (<?= count($linked) ?>)</h3>
        <div class="table-wrap"><table class="table promo-lines"><thead><tr><th>Product</th><th>Normal</th><th>Promotional (KES)</th><th>Off</th><th>Remove</th></tr></thead><tbody>
        <?php foreach ($linked as $l): $base = base_price($l); $pp = $l['promo_price'] !== null ? (float) $l['promo_price'] : null; ?>
          <tr><td><a href="/product/<?= e($l['slug']) ?>" target="_blank" rel="noopener"><?= e($l['name']) ?></a><?= $l['status'] !== 'published' ? ' <span class="tiny muted">(not published)</span>' : '' ?></td>
            <td class="tiny"><?= $base !== null ? e(format_kes($base)) : '—' ?></td>
            <td><input name="promo[<?= (int) $l['id'] ?>]" inputmode="decimal" size="9" value="<?= $pp !== null ? e((string) (0 + $pp)) : '' ?>" aria-label="Promotional price for <?= e($l['name']) ?>"></td>
            <td class="tiny"><?= ($pp && $base && $pp < $base) ? '-' . (int) round(100 - $pp / $base * 100) . '%' : '—' ?></td>
            <td><input type="checkbox" name="remove[<?= (int) $l['id'] ?>]" value="1" aria-label="Remove <?= e($l['name']) ?>"></td></tr>
        <?php endforeach; ?></tbody></table></div>
        <?php endif; ?>
        <fieldset class="field"><legend>Add products</legend>
          <label for="p-flt" class="tiny">Filter the list</label><input id="p-flt" type="search" placeholder="Type to filter, e.g. Logitech" data-filter-select="p-add">
          <select id="p-add" name="add_products[]" multiple size="10" aria-label="Products to add (hold Ctrl or Cmd to select several)">
            <?php $cat = false; foreach ($products as $pp): if ($pp['category'] !== $cat): if ($cat !== false) echo '</optgroup>'; $cat = $pp['category']; ?><optgroup label="<?= e($cat ?? 'Uncategorised') ?>"><?php endif; $b = base_price($pp); ?>
              <option value="<?= (int) $pp['id'] ?>"<?= $b === null ? ' disabled' : '' ?>><?= e($pp['name']) ?> — <?= $b !== null ? e(format_kes($b)) : 'no price' ?></option>
            <?php endforeach; if ($cat !== false) echo '</optgroup>'; ?>
          </select>
          <small class="muted">Hold Ctrl (Cmd on Mac) to select several.</small>
          <div class="field-row">
            <div class="field"><label for="p-pct">Percentage off</label><input id="p-pct" name="add_pct" inputmode="decimal" placeholder="e.g. 10"></div>
            <div class="field"><label for="p-fx">or one promotional price (KES)</label><input id="p-fx" name="add_price" inputmode="decimal"></div>
          </div>
        </fieldset>
      <?php else: ?><p class="tiny muted">Save the promotion first, then add products.</p><?php endif; ?>
      <button class="btn btn-primary" type="submit">Save promotion</button>
    </form>
  </section>
</div>
