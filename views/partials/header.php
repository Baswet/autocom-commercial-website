<?php
$tree = \App\Repositories\Catalog::tree();
$cartCount = \App\Core\Cart::count();
$cu = \App\Core\Customer::user();
$phone = biz('phone');
$wa = whatsapp_link('Hello AutoCom, I would like to order:');
$q = (string) ($_GET['q'] ?? '');
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$deptUrl = fn ($d) => $d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug'];
$wishCount = count(\App\Core\Customer::wishlistIds());
// Rotating announcements: real store messages only (no invented offers).
$announcements = [
    ['Discover the latest technology at AutoCom', '/new-arrivals'],
    ['Find your next smartphone — iPhone, Galaxy, Tecno & more', '/category/smartphones'],
    ['Explore computers, gaming and accessories', '/category/computing'],
    ['Order online, pay when you collect in Nakuru or on delivery', '/support#ordering'],
    ['Shop your favourite technology categories', '/categories'],
];
?>
<div class="annc" data-annc>
  <div class="wrap annc-in">
    <span class="annc-tag"><?= icon('bolt', 14) ?> AutoCom</span>
    <ul class="annc-list" aria-live="polite">
      <?php foreach ($announcements as $i => [$msg, $href]): ?><li<?= $i ? ' hidden' : '' ?>><a href="<?= e($href) ?>"><?= e($msg) ?> <span aria-hidden="true">→</span></a></li><?php endforeach; ?>
    </ul>
    <?php if ($phone): ?><span class="annc-call"><?= icon('phone', 14) ?> Call<?= $wa ? ' or WhatsApp' : '' ?> <a href="<?= e(tel_link($phone)) ?>"><?= e($phone) ?></a> to order</span><?php endif; ?>
  </div>
</div>
<div class="substrip">
  <div class="wrap substrip-in">
    <nav class="substrip-mid" aria-label="Shopping shortcuts">
      <a class="ss-deal" href="/deals"><?= icon('bolt', 14) ?> Deals</a>
      <a href="/new-arrivals">New Arrivals</a>
      <a href="/shop?sort=popular">Top Picks</a>
      <a class="ss-game" href="/gaming">Gaming</a>
      <a href="/category/smartphones">Smartphones</a>
      <a href="/category/laptops">Laptops</a>
      <a href="/category/accessories-peripherals">Accessories</a>
      <a href="/warranty">Repairs &amp; Warranty</a>
    </nav>
    <?php if (biz('address_line')): ?><a class="substrip-loc" href="/about"><?= icon('pin', 14) ?> <?= e(biz('address_line')) ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?></a><?php endif; ?>
  </div>
</div>
<header class="hdr">
  <div class="wrap hdr-in">
    <button class="hdr-menu" type="button" aria-controls="drawer" aria-expanded="false" aria-label="Open categories menu"><?= icon('menu', 24) ?></button>
    <a class="brand" href="/" aria-label="<?= e(brand_name()) ?> home"><?= \App\Core\View::partial('partials/logo') ?></a>
    <form class="search" action="/shop" method="get" role="search" data-suggest>
      <label class="sr-only" for="q">Search products, brands and categories</label>
      <span class="search-ic"><?= icon('search', 20) ?></span>
      <input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="Search products, brands and categories" maxlength="80" autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="suggest" aria-expanded="false">
      <button class="btn btn-primary search-btn" type="submit">Search</button>
      <div class="suggest" id="suggest" role="listbox" aria-label="Suggestions" hidden></div>
    </form>
    <div class="hdr-actions">
      <div class="dd">
        <button class="hdr-act" type="button" aria-expanded="false" aria-haspopup="true" aria-label="Account menu"><?= icon('user', 22) ?><span class="hdr-act-l"><?= $cu ? 'Hi, ' . e(explode(' ', $cu['name'])[0]) : 'Account' ?></span><?= icon('chevron-down', 14) ?></button>
        <div class="dd-menu" hidden>
          <?php if ($cu): ?>
            <a href="/account"><?= icon('user', 18) ?> My account</a>
            <a href="/account/orders"><?= icon('package', 18) ?> Orders</a>
            <a href="/account/wishlist"><?= icon('heart', 18) ?> Saved items</a>
            <form method="post" action="/account/logout"><?= csrf_field() ?><button type="submit" class="dd-btn"><?= icon('logout', 18) ?> Sign out</button></form>
          <?php else: ?>
            <a class="btn btn-primary btn-block" href="/account/login?return=<?= e(rawurlencode($_SERVER['REQUEST_URI'] ?? '/')) ?>">Sign in</a>
            <a href="/account/register"><?= icon('plus', 18) ?> Create an account</a>
            <a href="/account/orders"><?= icon('package', 18) ?> Orders</a>
            <a href="/account/wishlist"><?= icon('heart', 18) ?> Saved items</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="dd dd-help">
        <button class="hdr-act" type="button" aria-expanded="false" aria-haspopup="true" aria-label="Help menu"><?= icon('help', 22) ?><span class="hdr-act-l">Help</span><?= icon('chevron-down', 14) ?></button>
        <div class="dd-menu" hidden>
          <a href="/support">Help Center</a>
          <a href="/support#ordering">How to order</a>
          <a href="/support#delivery">Delivery &amp; collection</a>
          <a href="/account/orders">Track your order</a>
          <a href="/warranty">Warranty &amp; repairs</a>
          <a href="/contact">Contact us</a>
          <?php if ($wa): ?><a class="btn btn-wa btn-block" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?> Chat on WhatsApp</a><?php endif; ?>
        </div>
      </div>
      <a class="hdr-act hdr-wish" href="/account/wishlist" aria-label="Saved items, <?= $wishCount ?>">
        <span class="cart-ic"><?= icon('heart', 22) ?><span class="cart-n cart-n-wish"<?= $wishCount ? '' : ' hidden' ?>><?= $wishCount ?></span></span><span class="hdr-act-l">Saved</span>
      </a>
      <a class="hdr-act hdr-cart" href="/cart" aria-label="Cart, <?= $cartCount ?> item<?= $cartCount === 1 ? '' : 's' ?>">
        <span class="cart-ic"><?= icon('cart', 24) ?><span class="cart-n" data-cart-count<?= $cartCount ? '' : ' hidden' ?>><?= $cartCount ?></span></span><span class="hdr-act-l">Cart</span>
      </a>
    </div>
  </div>
  <nav class="catnav" aria-label="Departments">
    <div class="wrap">
      <ul class="catnav-list">
        <?php foreach ($tree as $d): ?>
          <li class="catnav-item<?= $d['slug'] === 'gaming' ? ' is-gaming' : '' ?>">
            <a href="<?= e($deptUrl($d)) ?>"<?= str_starts_with($path, $deptUrl($d)) ? ' aria-current="page"' : '' ?>><?= icon($d['icon'] ?: 'grid', 18) ?> <?= e($d['name']) ?></a>
            <?php if ($d['children']): ?>
              <div class="mega">
                <div class="mega-in">
                  <p class="mega-h"><a href="<?= e($deptUrl($d)) ?>"><?= e($d['name']) ?></a> <a class="mega-all" href="<?= e($deptUrl($d)) ?>">See all <?= (int) $d['product_count'] ?> products →</a></p>
                  <div class="mega-body">
                    <ul class="mega-list"><?php foreach ($d['children'] as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"><?= e($c['name']) ?> <small><?= (int) $c['product_count'] ?></small></a></li><?php endforeach; ?></ul>
                    <?php if ($megaAd = \App\Repositories\Banners::categoryAd($d['slug'])): ?><div class="mega-ad"><?= \App\Core\View::partial('partials/ad', ['b' => $megaAd, 'as' => 'category']) ?></div><?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
        <li class="catnav-item"><a href="/categories"><?= icon('grid', 18) ?> All categories</a></li>
      </ul>
    </div>
  </nav>
</header>
<div class="drawer" id="drawer" hidden>
  <div class="drawer-panel" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="drawer-head"><?= \App\Core\View::partial('partials/logo') ?><button class="icon-btn drawer-close" type="button" aria-label="Close menu"><?= icon('close', 22) ?></button></div>
    <div class="drawer-body">
      <p class="drawer-h">My account</p>
      <ul class="drawer-list">
        <?php if ($cu): ?><li><a href="/account"><?= icon('user', 18) ?> My account</a></li><?php else: ?><li><a href="/account/login"><?= icon('user', 18) ?> Sign in / Register</a></li><?php endif; ?>
        <li><a href="/account/orders"><?= icon('package', 18) ?> Orders</a></li>
        <li><a href="/account/wishlist"><?= icon('heart', 18) ?> Saved items</a></li>
      </ul>
      <p class="drawer-h">Departments</p>
      <ul class="drawer-list">
        <?php foreach ($tree as $d): ?>
          <li>
            <details>
              <summary><?= icon($d['icon'] ?: 'grid', 18) ?> <?= e($d['name']) ?></summary>
              <ul>
                <li><a href="<?= e($deptUrl($d)) ?>"><strong>All <?= e($d['name']) ?></strong></a></li>
                <?php foreach ($d['children'] as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?>
              </ul>
            </details>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="drawer-h">Help</p>
      <ul class="drawer-list">
        <li><a href="/support"><?= icon('help', 18) ?> Help Center</a></li>
        <li><a href="/warranty"><?= icon('tool', 18) ?> Warranty &amp; repairs</a></li>
        <li><a href="/contact"><?= icon('chat', 18) ?> Contact us</a></li>
        <li><a href="/about"><?= icon('store', 18) ?> About AutoCom</a></li>
      </ul>
    </div>
  </div>
</div>
