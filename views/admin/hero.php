<?php $h = $edit ?? []; $old = fn ($k, $d = '') => old($k, (string) ($h[$k] ?? $d)); ?>
<header class="admin-head"><h1>Homepage banners</h1></header>
<p class="muted"><strong>Carousel</strong> slides rotate at the top of the homepage (up to 6). <strong>Side tiles</strong> sit beside the carousel (2). <strong>Strips</strong> are full-width banners between product rows; strips with the Gaming theme also appear on the Gaming page. Never advertise prices or offers that aren’t real.</p>
<div class="admin-split">
  <section class="card table-wrap">
    <?php if ($rows): ?>
    <table class="table">
      <thead><tr><th>Order</th><th>Slide</th><th>Active</th><th><span class="sr-only">Actions</span></th></tr></thead>
      <tbody><?php foreach ($rows as $r): ?>
        <tr><td><?= (int) $r['sort_order'] ?></td>
          <td><span class="tiny muted"><?= e(['hero' => 'Carousel', 'side' => 'Side tile', 'strip' => 'Strip'][$r['placement'] ?? 'hero'] ?? '') ?></span> <?php if ($r['image_path']): ?><img class="tiny-preview" src="/<?= e($r['image_path']) ?>" alt="" width="80" height="60"><?php endif; ?> <strong><?= e($r['headline']) ?></strong></td>
          <td><?= $r['is_active'] ? 'Yes' : 'No' ?></td>
          <td class="row-actions"><a class="btn btn-ghost btn-sm" href="/admin/hero?edit=<?= (int) $r['id'] ?>">Edit</a>
            <form method="post" action="/admin/hero/<?= (int) $r['id'] ?>/delete" data-confirm="Delete this slide?"><?= csrf_field() ?><button class="btn btn-ghost btn-sm">Delete</button></form></td></tr>
      <?php endforeach; ?></tbody>
    </table>
    <?php else: ?><p class="muted">No slides yet — the homepage shows the default hero.</p><?php endif; ?>
  </section>
  <section class="card">
    <h2 class="h3"><?= $edit ? 'Edit slide' : 'Add a slide' ?></h2>
    <form method="post" action="/admin/hero/<?= $edit ? (int) $edit['id'] : 'new' ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="field-row">
        <div class="field"><label for="h-pl2">Placement</label><select id="h-pl2" name="placement"><?php foreach (['hero' => 'Carousel', 'side' => 'Side tile', 'strip' => 'Strip banner'] as $k => $l): ?><option value="<?= $k ?>"<?= $old('placement', 'hero') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="h-th">Colour theme</label><select id="h-th" name="theme"><?php foreach (['' => 'Default', 'gaming' => 'Gaming (neon)', 'dark' => 'Dark', 'blue' => 'AutoCom blue', 'light' => 'Light'] as $k => $l): ?><option value="<?= $k ?>"<?= $old('theme') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
      </div>
      <div class="field"><label for="h-eb">Small label</label><input id="h-eb" name="eyebrow" maxlength="80" value="<?= e($old('eyebrow', 'Explore technology')) ?>"></div>
      <div class="field"><label for="h-hl">Headline *</label><input id="h-hl" name="headline" required maxlength="160" value="<?= e($old('headline')) ?>"></div>
      <div class="field"><label for="h-body">Supporting text</label><textarea id="h-body" name="body" rows="2" maxlength="400"><?= e($old('body')) ?></textarea></div>
      <div class="field-row">
        <div class="field"><label for="h-pl">Main button text</label><input id="h-pl" name="primary_label" maxlength="60" value="<?= e($old('primary_label', 'Explore Products')) ?>"></div>
        <div class="field"><label for="h-pu">Main button link</label><input id="h-pu" name="primary_url" maxlength="255" value="<?= e($old('primary_url', '/shop')) ?>"></div>
      </div>
      <div class="field-row">
        <div class="field"><label for="h-sl">Second button text</label><input id="h-sl" name="secondary_label" maxlength="60" value="<?= e($old('secondary_label', 'Contact AutoCom')) ?>"></div>
        <div class="field"><label for="h-su">Second button link</label><input id="h-su" name="secondary_url" maxlength="255" value="<?= e($old('secondary_url', '/contact')) ?>"></div>
      </div>
      <div class="field"><label for="h-img">Image <span class="muted">(landscape 4:3 recommended)</span></label><input id="h-img" type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
      <div class="field"><label for="h-alt">Image description (alt text)</label><input id="h-alt" name="image_alt" maxlength="200" value="<?= e($old('image_alt')) ?>"></div>
      <div class="field-row">
        <div class="field"><label for="h-ord">Order</label><input id="h-ord" name="sort_order" type="number" value="<?= e($old('sort_order', '0')) ?>"></div>
        <label class="check"><input type="checkbox" name="is_active" value="1"<?= $old('is_active', '1') ? ' checked' : '' ?>> Active</label>
      </div>
      <button class="btn btn-primary" type="submit">Save slide</button>
      <?php if ($edit): ?><a class="btn btn-ghost" href="/admin/hero">Cancel</a><?php endif; ?>
    </form>
  </section>
</div>
