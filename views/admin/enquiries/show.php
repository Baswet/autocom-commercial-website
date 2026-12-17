<?php
$S = \App\Controllers\Admin\EnquiryAdminController::STATUSES;
$T = \App\Controllers\EnquiryController::TYPES;
$digits = preg_replace('/\D+/', '', $e['phone']);
if (str_starts_with($digits, '0')) {
    $digits = '254' . substr($digits, 1);
}
?>
<header class="admin-head">
  <h1>Enquiry <?= e($e['reference']) ?></h1>
  <div class="admin-actions"><a class="btn btn-ghost" href="/admin/enquiries">Back to enquiries</a></div>
</header>
<div class="admin-split">
  <section class="card">
    <dl class="dl">
      <dt>Received</dt><dd><?= e(date('l j F Y, H:i', strtotime($e['created_at']))) ?></dd>
      <dt>Type</dt><dd><?= e($T[$e['type']] ?? $e['type']) ?></dd>
      <dt>Name</dt><dd><?= e($e['name']) ?></dd>
      <dt>Phone</dt><dd><a href="<?= e(tel_link($e['phone'])) ?>"><?= e($e['phone']) ?></a> · <a href="https://wa.me/<?= e($digits) ?>" target="_blank" rel="noopener">WhatsApp</a></dd>
      <?php if ($e['email']): ?><dt>Email</dt><dd><a href="mailto:<?= e($e['email']) ?>"><?= e($e['email']) ?></a></dd><?php endif; ?>
      <?php if ($e['product_interest']): ?><dt>Product</dt><dd><?= e($e['product_interest']) ?></dd><?php endif; ?>
      <dt>Consent to contact</dt><dd><?= $e['consent'] ? 'Yes' : 'No' ?></dd>
    </dl>
    <h2 class="h3">Message</h2>
    <p class="message-box"><?= nl2br(e($e['message'])) ?></p>
    <?php if ($items): ?>
      <h2 class="h3">Quotation items</h2>
      <table class="table"><thead><tr><th>Product</th><th>Qty</th></tr></thead><tbody>
        <?php foreach ($items as $it): ?><tr><td><?= $it['product_id'] ? '<a href="/admin/products/' . (int) $it['product_id'] . '/edit">' . e($it['product_name']) . '</a>' : e($it['product_name']) ?></td><td><?= (int) $it['quantity'] ?></td></tr><?php endforeach; ?>
      </tbody></table>
    <?php endif; ?>
  </section>
  <section class="card">
    <form method="post" action="/admin/enquiries/<?= (int) $e['id'] ?>">
      <?= csrf_field() ?>
      <div class="field"><label for="st">Status</label><select id="st" name="status"><?php foreach ($S as $k => $l): ?><option value="<?= $k ?>"<?= $e['status'] === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="note">Add internal note</label><textarea id="note" name="note" rows="3" maxlength="2000" placeholder="e.g. Called customer, sent quote on WhatsApp"></textarea></div>
      <button class="btn btn-primary" type="submit">Save</button>
    </form>
    <h2 class="h3">Notes</h2>
    <?php if ($notes): ?><ul class="notes"><?php foreach ($notes as $n): ?><li><p><?= nl2br(e($n['note'])) ?></p><span class="tiny muted"><?= e($n['user_name'] ?? '') ?> · <?= e(date('j M Y, H:i', strtotime($n['created_at']))) ?></span></li><?php endforeach; ?></ul><?php else: ?><p class="muted">No notes yet.</p><?php endif; ?>
  </section>
</div>
