<header class="admin-head"><h1>My account</h1></header>
<section class="card narrow-card">
  <p><strong><?= e($user['name']) ?></strong><br><span class="muted"><?= e($user['email']) ?> · <?= e(ucfirst($user['role'])) ?></span></p>
  <h2 class="h3">Change password</h2>
  <form method="post" action="/admin/account">
    <?= csrf_field() ?>
    <div class="field"><label for="cp">Current password</label><input id="cp" type="password" name="current_password" required autocomplete="current-password"></div>
    <div class="field"><label for="np">New password <span class="muted">(at least 12 characters)</span></label><input id="np" type="password" name="new_password" required minlength="12" autocomplete="new-password"></div>
    <div class="field"><label for="cf">Confirm new password</label><input id="cf" type="password" name="confirm_password" required minlength="12" autocomplete="new-password"></div>
    <button class="btn btn-primary" type="submit">Update password</button>
  </form>
</section>
