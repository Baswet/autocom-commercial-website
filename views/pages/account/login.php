<div class="wrap auth">
  <section class="box auth-box">
    <span class="auth-ic"><?= icon('user', 32) ?></span>
    <h1>Welcome back</h1>
    <p class="muted">Sign in with your <?= e(brand_name()) ?> account.</p>
    <form method="post" action="/account/login" novalidate>
      <?= csrf_field() ?><input type="hidden" name="return" value="<?= e($return) ?>">
      <div class="field"><label for="l-email">Email</label><input id="l-email" name="email" type="email" required autocomplete="email" maxlength="190" value="<?= e(old('email')) ?>"></div>
      <div class="field"><label for="l-pass">Password</label><input id="l-pass" name="password" type="password" required autocomplete="current-password" maxlength="200"></div>
      <button class="btn btn-primary btn-lg btn-block" type="submit">Sign in</button>
    </form>
    <p class="center">New to <?= e(brand_name()) ?>? <a href="/account/register?return=<?= e(rawurlencode($return)) ?>">Create an account</a></p>
    <p class="muted small center">Forgot your password? <a href="/contact?type=other">Contact us</a> and we will help you reset it.</p>
  </section>
</div>
