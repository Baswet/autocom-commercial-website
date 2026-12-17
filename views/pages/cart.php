<?php $lines = $cart['lines']; $wish = \App\Core\Customer::wishlistIds(); ?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <?php if (!$lines): ?>
    <div class="empty box">
      <?= icon('cart', 48) ?>
      <h1>Your cart is empty</h1>
      <p class="muted">Browse our categories and discover our best deals.</p>
      <p><a class="btn btn-primary" href="/">Start shopping</a></p>
    </div>
    <?= \App\Core\View::partial('partials/rail', ['title' => 'Top picks', 'items' => $featured, 'link' => '/deals', 'theme' => 'brand', 'wish' => $wish]) ?>
  <?php else: ?>
    <div class="cart">
      <section class="box cart-lines" aria-labelledby="cart-h">
        <h1 id="cart-h" class="box-h">Cart (<?= (int) $cart['count'] ?>)</h1>
        <form method="post" action="/cart/update">
          <?= csrf_field() ?>
          <ul>
            <?php foreach ($lines as $l): $p = $l['p']; ?>
              <li class="cart-line">
                <a class="cart-thumb" href="/product/<?= e($p['slug']) ?>"><?php if (!empty($p['thumb'])): ?><img src="/<?= e($p['thumb']) ?>" alt="" width="80" height="80" loading="lazy"><?php else: ?><span class="ph"><?= icon($p['category_icon'] ?? 'grid', 32) ?></span><?php endif; ?></a>
                <div class="cart-info">
                  <a href="/product/<?= e($p['slug']) ?>" class="cart-name"><?= e($p['name']) ?></a>
                  <p class="small st-<?= e($p['availability']) ?>"><?= e(availability_label($p['availability'])) ?></p>
                  <button class="link-btn" type="submit" name="remove" value="<?= (int) $p['id'] ?>"><?= icon('trash', 16) ?> Remove</button>
                </div>
                <div class="cart-price">
                  <strong><?php if ($p['price'] !== null): ?><?= e(format_kes($p['price'])) ?><?php elseif ($p['market_price'] !== null): ?><?= e(format_kes($p['market_price'])) ?><?php else: ?><span class="por">Price on request</span><?php endif; ?></strong>
                  <?php if ($p['price'] === null && $p['market_price'] !== null): ?><small class="cart-ind">Indicative market price</small><?php endif; ?>
                  <div class="qty-step">
                    <button type="submit" name="dec" value="<?= (int) $p['id'] ?>" aria-label="Decrease quantity of <?= e($p['name']) ?>"<?= $l['qty'] <= 1 ? ' disabled' : '' ?>><?= icon('minus', 16) ?></button>
                    <span aria-live="polite"><?= (int) $l['qty'] ?></span>
                    <button type="submit" name="inc" value="<?= (int) $p['id'] ?>" aria-label="Increase quantity of <?= e($p['name']) ?>"><?= icon('plus', 16) ?></button>
                  </div>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        </form>
      </section>
      <aside class="box cart-sum" aria-labelledby="sum-h">
        <h2 id="sum-h" class="box-h">Cart summary</h2>
        <p class="sum-row"><span>Subtotal<?= $cart['unpriced'] ? ' (priced items)' : '' ?></span><strong><?= e(format_kes($cart['subtotal'])) ?></strong></p>
        <?php if ($cart['estimate'] > 0): ?><p class="sum-row"><span>Indicative value of unconfirmed items</span><strong>≈ <?= e(format_kes($cart['estimate'])) ?></strong></p><?php endif; ?>
        <?php if ($cart['unpriced']): ?><p class="note"><?= icon('alert', 16) ?> <?= (int) $cart['unpriced'] ?> item<?= $cart['unpriced'] === 1 ? ' has' : 's have' ?> no confirmed AutoCom price yet. We confirm the price with you by phone before the order goes ahead.</p><?php endif; ?>
        <p class="muted small">Delivery fees are not included yet. Nothing is charged online.</p>
        <a class="btn btn-primary btn-lg btn-block" href="/checkout">Checkout <?= $cart['subtotal'] > 0 ? '(' . e(format_kes($cart['subtotal'])) . ')' : '' ?></a>
        <form method="post" action="/cart/to-quote"><?= csrf_field() ?><button class="btn btn-ghost btn-block" type="submit"><?= icon('quote', 16) ?> Request a formal quotation instead</button></form>
        <p class="small"><a href="/">← Continue shopping</a></p>
      </aside>
    </div>
  <?php endif; ?>
  <?= \App\Core\View::partial('partials/rail', ['title' => 'Recently viewed', 'items' => $recent, 'link' => null, 'theme' => 'plain', 'wish' => $wish]) ?>
</div>
