<?php $section = $section ?? ''; ?>
<aside class="acc-nav" aria-label="My account">
  <ul>
    <li><a href="/account"<?= $section === 'overview' ? ' aria-current="page"' : '' ?>><?= icon('user', 18) ?> My account</a></li>
    <li><a href="/account/orders"<?= $section === 'orders' ? ' aria-current="page"' : '' ?>><?= icon('package', 18) ?> Orders</a></li>
    <li><a href="/account/wishlist"<?= $section === 'wishlist' ? ' aria-current="page"' : '' ?>><?= icon('heart', 18) ?> Saved items</a></li>
    <li><a href="/account/profile"<?= $section === 'profile' ? ' aria-current="page"' : '' ?>><?= icon('settings', 18) ?> Account details</a></li>
    <li><a href="/warranty"><?= icon('tool', 18) ?> Warranty &amp; repairs</a></li>
  </ul>
  <form method="post" action="/account/logout"><?= csrf_field() ?><button class="btn btn-ghost btn-block" type="submit"><?= icon('logout', 18) ?> Sign out</button></form>
</aside>
