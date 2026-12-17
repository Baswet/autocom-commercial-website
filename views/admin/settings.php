<header class="admin-head"><h1>Business information</h1></header>
<div class="alert alert-info" role="note">Tick <strong>Confirmed</strong> only for details you have checked. Unconfirmed details are <strong>hidden on the live website</strong> (they show with an “Unverified” label only in the preview).</div>
<form method="post" action="/admin/settings" class="settings-form">
  <?= csrf_field() ?>
  <?php foreach ($fields as $group => $items): ?>
    <section class="card">
      <h2 class="h3"><?= e($group) ?></h2>
      <?php foreach ($items as $key => [$label, $type]): $val = $values[$key]['v'] ?? ''; $ok = $values[$key]['ok'] ?? false; ?>
        <div class="setting-row">
          <div class="field">
            <label for="s-<?= e($key) ?>"><?= e($label) ?></label>
            <?php if ($type === 'textarea'): ?>
              <textarea id="s-<?= e($key) ?>" name="s[<?= e($key) ?>]" rows="3" maxlength="5000"><?= e($val) ?></textarea>
            <?php else: ?>
              <input id="s-<?= e($key) ?>" name="s[<?= e($key) ?>]" type="<?= $type === 'tel' ? 'tel' : ($type === 'email' ? 'email' : ($type === 'url' ? 'url' : 'text')) ?>" maxlength="300" value="<?= e($val) ?>">
            <?php endif; ?>
          </div>
          <label class="check verify"><input type="checkbox" name="v[<?= e($key) ?>]" value="1"<?= $ok ? ' checked' : '' ?>> Confirmed</label>
        </div>
      <?php endforeach; ?>
    </section>
  <?php endforeach; ?>
  <div class="sticky-save"><button class="btn btn-primary btn-lg" type="submit">Save business information</button></div>
</form>
