<div class="wrap account">
  <?= \App\Core\View::partial('partials/account-nav', ['section' => $section]) ?>
  <section class="acc-main">
    <div class="box">
      <h1 class="box-h">Account details</h1>
      <form method="post" action="/account/profile">
        <?= csrf_field() ?><input type="hidden" name="form" value="details">
        <div class="field-row">
          <div class="field"><label for="p-name">Full name</label><input id="p-name" name="name" required maxlength="120" value="<?= e($u['name']) ?>"></div>
          <div class="field"><label for="p-phone">Phone</label><input id="p-phone" name="phone" type="tel" maxlength="20" value="<?= e($u['phone'] ?? '') ?>"></div>
        </div>
        <div class="field"><label for="p-email">Email</label><input id="p-email" type="email" value="<?= e($u['email']) ?>" disabled><p class="muted small">Contact us to change your email address.</p></div>
        <div class="field-row">
          <div class="field"><label for="p-town">Town</label><input id="p-town" name="town" maxlength="80" value="<?= e($u['town'] ?? '') ?>"></div>
          <div class="field"><label for="p-addr">Delivery address</label><input id="p-addr" name="address" maxlength="255" value="<?= e($u['address'] ?? '') ?>"></div>
        </div>
        <button class="btn btn-primary" type="submit">Save details</button>
      </form>
    </div>
    <div class="box">
      <h2 class="box-h">Change password</h2>
      <form method="post" action="/account/profile">
        <?= csrf_field() ?><input type="hidden" name="form" value="password">
        <div class="field"><label for="p-cur">Current password</label><input id="p-cur" name="current_password" type="password" required autocomplete="current-password"></div>
        <div class="field-row">
          <div class="field"><label for="p-new">New password</label><input id="p-new" name="new_password" type="password" required minlength="8" autocomplete="new-password"></div>
          <div class="field"><label for="p-new2">Confirm new password</label><input id="p-new2" name="new_password_confirm" type="password" required minlength="8" autocomplete="new-password"></div>
        </div>
        <button class="btn btn-ghost" type="submit">Update password</button>
      </form>
    </div>
  </section>
</div>
