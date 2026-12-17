<div class="login-card card">
  <a class="logo" href="/"><svg width="30" height="30" viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="9" fill="#111318"/><path d="M9 22 15 9h2l6 13h-3.2l-1.3-3h-5l-1.3 3H9Zm5.6-5.6h3.2L16.2 12.6l-1.6 3.8Z" fill="#fff"/><circle cx="24.5" cy="9" r="2" fill="#16B8D4"/></svg><span>Auto<b>Com</b></span></a>
  <h1 class="h2">Sign in to manage your website</h1>
  <form method="post" action="/admin/login">
    <?= csrf_field() ?>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required autocomplete="username" value="<?= e(old('email')) ?>" autofocus>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required autocomplete="current-password">
    </div>
    <button class="btn btn-primary btn-block btn-lg" type="submit">Sign in</button>
  </form>
  <p class="tiny muted">Forgot your password? Ask your website administrator to reset it with <code>php bin/create-admin.php</code>.</p>
</div>
