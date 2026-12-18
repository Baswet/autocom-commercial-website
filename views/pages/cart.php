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
                  <?php if (!empty($p['brand'])): ?><p class="small muted">Brand: <?= e($p['brand']) ?></p><?php endif; ?>
                  <div class="cart-acts">
                    <button class="link-btn" type="submit" name="remove" value="<?= (int) $p['id'] ?>"><?= icon('trash', 16) ?> Remove</button>
                    <button class="link-btn" type="submit" name="later" value="<?= (int) $p['id'] ?>"><?= icon('heart', 16) ?> Save for later</button>
                  </div>
                </div>
                <div class="cart-price">
                  <strong><?= $l['unit'] !== null ? e(format_kes($l['unit'])) : '' ?></strong><?php if ($l['qty'] > 1 && $l['line'] !== null): ?><small class="muted"><?= e(format_kes($l['line'])) ?> for <?= (int) $l['qty'] ?></small><?php endif; ?>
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
        <p class="sum-row"><span>Items subtotal (<?= (int) $cart['count'] ?> item<?= $cart['count'] === 1 ? '' : 's' ?>)</span><strong><?= e(format_kes($cart['subtotal'])) ?></strong></p>
        <p class="sum-row"><span>Collection at the shop</span><span>Free</span></p>
        <p class="sum-row"><span>Door delivery</span><span class="muted">Agreed on the order call</span></p>
        <p class="sum-row sum-total"><span>Total to pay now</span><strong>KSh 0</strong></p>
        <p class="muted small">You pay <?= e(format_kes($cart['subtotal'])) ?><?= ' ' ?>plus any agreed delivery fee when you collect or receive your order. Nothing is charged online.</p>
        <a class="btn btn-buy btn-lg btn-block" href="/checkout">Checkout (<?= e(format_kes($cart['subtotal'])) ?>)</a>
        <a class="btn btn-ghost btn-block" href="/"><?= icon('chevron-left', 16) ?> Continue shopping</a>
        <ul class="buy-trust"><li><?= icon('lock', 16) ?> No card or M-Pesa details are asked for</li><li><?= icon('phone', 16) ?> We call to confirm before preparing your order</li><li><?= icon('rotate', 16) ?> Check the item before you pay</li></ul>
      </aside>
    </div>
  <?php endif; ?>
  <?= \App\Core\View::partial('partials/rail', ['title' => 'Recently viewed', 'items' => $recent, 'link' => null, 'theme' => 'plain', 'wish' => $wish]) ?>
</div>
