<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$nav = [
    ['/', 'Home'],
    ['/shop', 'Shop'],
    ['/shop#categories', 'Categories'],
    ['/new-arrivals', 'New Arrivals'],
    ['/offers', 'Offers'],
    ['/about', 'Support'],
];
$count = quote_count();
?>
<header class="site-header">
  <div class="container header-inner">
    <button class="icon-btn menu-toggle" type="button" aria-controls="mobile-nav" aria-expanded="false" aria-label="Open menu"><?= icon('menu', 22) ?></button>
    <a class="logo" href="/" aria-label="<?= e(brand_name()) ?> home">
      <svg width="30" height="30" viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="9" fill="#111318"/><path d="M9 22 15 9h2l6 13h-3.2l-1.3-3h-5l-1.3 3H9Zm5.6-5.6h3.2L16.2 12.6l-1.6 3.8Z" fill="#fff"/><circle cx="24.5" cy="9" r="2" fill="#16B8D4"/></svg>
      <span>Auto<b>Com</b></span>
    </a>
    <nav class="main-nav" aria-label="Main">
      <ul>
        <?php foreach ($nav as [$href, $label]): $active = $href === $path || ($href !== '/' && str_starts_with($path, strtok($href, '#')) && !str_contains($href, '#')); ?>
          <li><a href="<?= e($href) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <form class="header-search" action="/shop" method="get" role="search">
      <label class="sr-only" for="site-search">Search products</label>
      <?= icon('search', 18) ?>
      <input id="site-search" type="search" name="q" placeholder="Search laptops, printers, brands…" value="<?= e($_GET['q'] ?? '') ?>" maxlength="80" autocomplete="off">
    </form>
    <a class="icon-btn quote-btn" href="/quote" aria-label="Quotation list, <?= $count ?> item<?= $count === 1 ? '' : 's' ?>">
      <?= icon('bag', 22) ?>
      <?php if ($count): ?><span class="badge-count" aria-hidden="true"><?= $count ?></span><?php endif; ?>
    </a>
  </div>
  <div class="mobile-nav" id="mobile-nav" hidden>
    <form class="mobile-search" action="/shop" method="get" role="search">
      <label class="sr-only" for="mobile-search">Search products</label>
      <?= icon('search', 18) ?>
      <input id="mobile-search" type="search" name="q" placeholder="Search products" maxlength="80">
    </form>
    <ul>
      <?php foreach ($nav as [$href, $label]): ?><li><a href="<?= e($href) ?>"><?= e($label) ?></a></li><?php endforeach; ?>
      <li><a href="/contact">Contact</a></li>
      <li><a href="/quote">Quotation list<?= $count ? ' (' . $count . ')' : '' ?></a></li>
    </ul>
  </div>
</header>
