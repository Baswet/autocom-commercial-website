<?php
$meta = $meta ?? [];
$title = $meta['title'] ?? brand_name();
$desc = $meta['description'] ?? '';
$canonical = isset($meta['canonical']) ? base_url($meta['canonical']) : null;
$ogImage = !empty($meta['image']) ? base_url($meta['image']) : base_url('assets/img/og-default.jpg');
$noindex = !empty($meta['noindex']) || !is_prod() || \App\Core\Env::get('SITE_INDEXABLE') !== '1';
?><!doctype html>
<html lang="en-KE">
<head><meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= e($desc) ?>"><?php endif; ?>
<?php if ($canonical): ?><link rel="canonical" href="<?= e($canonical) ?>"><?php endif; ?>
<?php if ($noindex): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<meta property="og:site_name" content="<?= e(brand_name()) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<?php if ($desc): ?><meta property="og:description" content="<?= e($desc) ?>"><?php endif; ?>
<meta property="og:type" content="<?= e($meta['type'] ?? 'website') ?>">
<?php if ($canonical): ?><meta property="og:url" content="<?= e($canonical) ?>"><?php endif; ?>
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0b4ea2">
<meta name="csrf-token" content="<?= e(\App\Core\Csrf::token()) ?>">
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preload" href="/assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/playfair-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/store.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/banners.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/experience.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/v6.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/campaigns.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/home8.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/identity.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/footer.css')) ?>">
<script src="<?= e(asset('js/store.js')) ?>" defer></script>
<script src="<?= e(asset('js/campaigns.js')) ?>" defer></script>
<script src="<?= e(asset('js/home8.js')) ?>" defer></script>
<?= \App\Core\View::partial('partials/structured-data', get_defined_vars()) ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<?php if (!is_prod()): ?>
<div class="preview-banner" role="note"><?= icon('alert', 14) ?> Preview build — items marked “Unverified” or “Demo” are placeholders and never appear on the live site.</div>
<?php endif; ?>
<?= \App\Core\View::partial('partials/header') ?>
<main id="main" tabindex="-1">
<?php foreach (take_flash() as $f): ?>
  <div class="wrap"><div class="alert alert-<?= e($f['type']) ?>" role="<?= $f['type'] === 'error' ? 'alert' : 'status' ?>"><?= e($f['msg']) ?></div></div>
<?php endforeach; ?>
<?= $content ?>
</main>
<?= \App\Core\View::partial('partials/footer') ?>
<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
