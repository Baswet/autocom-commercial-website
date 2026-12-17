<?php
$errors = $_SESSION['_errors'] ?? [];
$err = fn (string $f) => isset($errors[$f]) ? '<p class="field-error" id="err-' . e($f) . '">' . e($errors[$f]) . '</p>' : '';
?>
<div class="wrap auth">
  <section class="box auth-box">
    <span class="auth-ic"><?= icon('user', 32) ?></span>
    <h1>Create your account</h1>
    <p class="muted">Track orders and save items for later.</p>
    <form method="post" action="/account/register" novalidate>
      <?= csrf_field() ?><input type="hidden" name="return" value="<?= e($return) ?>"><input type="hidden" name="_ts" value="<?= time() ?>">
      <div class="hp" aria-hidden="true"><label for="website">Leave this field empty</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>
      <div class="field"><label for="r-name">Full name</label><input id="r-name" name="name" required maxlength="120" autocomplete="name" value="<?= e(old('name')) ?>"><?= $err('name') ?></div>
      <div class="field"><label for="r-email">Email</label><input id="r-email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?= e(old('email')) ?>"><?= $err('email') ?></div>
      <div class="field"><label for="r-phone">Phone <span class="muted">(optional)</span></label><input id="r-phone" name="phone" type="tel" maxlength="20" autocomplete="tel" value="<?= e(old('phone')) ?>"><?= $err('phone') ?></div>
      <div class="field-row">
        <div class="field"><label for="r-pass">Password</label><input id="r-pass" name="password" type="password" required minlength="8" autocomplete="new-password"><?= $err('password') ?></div>
        <div class="field"><label for="r-pass2">Confirm password</label><input id="r-pass2" name="password_confirm" type="password" required minlength="8" autocomplete="new-password"><?= $err('password_confirm') ?></div>
      </div>
      <p class="muted small">At least 8 characters.</p>
      <div class="field"><label class="check"><input type="checkbox" name="terms" value="1"> I have read the <a href="/privacy">privacy notice</a>.</label><?= $err('terms') ?></div>
      <button class="btn btn-primary btn-lg btn-block" type="submit">Create account</button>
    </form>
    <p class="center">Already have an account? <a href="/account/login?return=<?= e(rawurlencode($return)) ?>">Sign in</a></p>
  </section>
</div>
<?php unset($_SESSION['_errors'], $_SESSION['_old']); ?>
