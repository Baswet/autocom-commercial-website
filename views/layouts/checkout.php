<?php
$meta = $meta ?? [];
$title = $meta['title'] ?? brand_name();
?><!doctype html>
<html lang="en-KE">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#0b4ea2">
<meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= e(asset('css/store.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/experience.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/v6.css')) ?>">
<script src="<?= e(asset('js/store.js')) ?>" defer></script>
</head>
<body class="is-slim">
<a class="skip-link" href="#main">Skip to content</a>
<header class="hdr hdr-slim">
  <div class="wrap hdr-in">
    <a class="brand" href="/" aria-label="<?= e(brand_name()) ?> home"><?= \App\Core\View::partial('partials/logo') ?></a>
    <p class="slim-help"><?= icon('lock', 16) ?> Secure order request<?php if (biz('phone')): ?> · Need help? <a href="<?= e(tel_link(biz('phone'))) ?>"><?= e(biz('phone')) ?></a><?php endif; ?></p>
  </div>
</header>
<main id="main" tabindex="-1" class="slim-main">
<?php foreach (take_flash() as $f): ?>
  <div class="wrap"><div class="alert alert-<?= e($f['type']) ?>" role="<?= $f['type'] === 'error' ? 'alert' : 'status' ?>"><?= e($f['msg']) ?></div></div>
<?php endforeach; ?>
<?= $content ?>
</main>
<footer class="slim-ftr"><div class="wrap"><p>© <?= date('Y') ?> <?= e(brand_name()) ?> · <a href="/privacy">Privacy</a> · <a href="/support">Help Center</a> · <a href="/">Back to the shop</a></p></div></footer>
<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
