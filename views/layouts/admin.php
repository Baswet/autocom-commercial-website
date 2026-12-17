<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$newCount = (int) \App\Core\DB::value("SELECT COUNT(*) FROM enquiries WHERE status = 'new'");
$newOrders = (int) \App\Core\DB::value("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
$nav = [
    ['/admin', 'Dashboard', 'dashboard'],
    ['/admin/orders', 'Orders', 'bag'],
    ['/admin/customers', 'Customers', 'user'],
    ['/admin/products', 'Products', 'laptop'],
    ['/admin/categories', 'Categories', 'grid'],
    ['/admin/hero', 'Banners', 'image'],
    ['/admin/promotions', 'Promotions', 'tag'],
    ['/admin/enquiries', 'Enquiries', 'chat'],
    ['/admin/settings', 'Business info', 'settings'],
    ['/admin/audit', 'Activity log', 'log'],
];
$user = \App\Core\Auth::user();
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e(($meta['title'] ?? 'Admin') . ' · AutoCom admin') ?></title>
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
<script src="<?= e(asset('js/admin.js')) ?>" defer></script>
</head>
<body class="admin">
<a class="skip-link" href="#main">Skip to content</a>
<div class="admin-shell">
  <aside class="admin-side">
    <a class="logo" href="/admin"><svg width="26" height="26" viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="9" fill="#111318"/><path d="M9 22 15 9h2l6 13h-3.2l-1.3-3h-5l-1.3 3H9Zm5.6-5.6h3.2L16.2 12.6l-1.6 3.8Z" fill="#fff"/><circle cx="24.5" cy="9" r="2" fill="#16B8D4"/></svg><span>Auto<b>Com</b> <small>admin</small></span></a>
    <nav aria-label="Admin">
      <ul>
        <?php foreach ($nav as [$href, $label, $ic]): $active = $href === '/admin' ? $path === '/admin' : str_starts_with($path, $href); ?>
          <li><a href="<?= e($href) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= icon($ic, 18) ?> <?= e($label) ?><?php if ($href === '/admin/enquiries' && $newCount): ?><span class="badge-count"><?= $newCount ?></span><?php endif; ?><?php if ($href === '/admin/orders' && $newOrders): ?><span class="badge-count"><?= $newOrders ?></span><?php endif; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="admin-side-foot">
      <a href="/" target="_blank" rel="noopener"><?= icon('external', 16) ?> View website</a>
      <a href="/admin/account"><?= icon('user', 16) ?> <?= e($user['name'] ?? '') ?></a>
      <form method="post" action="/admin/logout"><?= csrf_field() ?><button class="linklike" type="submit"><?= icon('logout', 16) ?> Sign out</button></form>
    </div>
  </aside>
  <main id="main" class="admin-main" tabindex="-1">
    <?php foreach (take_flash() as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>" role="<?= $f['type'] === 'error' ? 'alert' : 'status' ?>"><?= e($f['msg']) ?></div>
    <?php endforeach; ?>
    <?php if (!empty($_SESSION['_errors'])): ?>
      <div class="alert alert-error" role="alert"><ul><?php foreach ($_SESSION['_errors'] as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?= $content ?>
  </main>
</div>
</body>
</html>
