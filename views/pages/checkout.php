<?php
$errors = $_SESSION['_errors'] ?? [];
$err = fn (string $f) => isset($errors[$f]) ? '<p class="field-error" id="err-' . e($f) . '">' . e($errors[$f]) . '</p>' : '';
$aria = fn (string $f) => isset($errors[$f]) ? ' aria-invalid="true" aria-describedby="err-' . e($f) . '"' : '';
$u = $customer ?? null;
$val = fn (string $k) => old($k, (string) ($u[$k] ?? ''));
$method = old('delivery_method', 'pickup');
$pay = old('payment_method', 'pay_on_collection');
?>
<div class="wrap">
  <div class="checkout">
    <form class="checkout-main" method="post" action="/checkout" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="_ts" value="<?= (int) $formStarted ?>">
      <div class="hp" aria-hidden="true"><label for="website">Leave this field empty</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>

      <h1 class="page-h">Checkout</h1>
      <?php if (!$u): ?><p class="box note-box">Have an account? <a href="/account/login?return=/checkout">Sign in</a> to track this order. You can also check out as a guest.</p><?php endif; ?>

      <section class="box step-box">
        <h2 class="box-h"><span class="step-n">1</span> Your details</h2>
        <div class="field-row">
          <div class="field"><label for="c-name">Full name <span class="req">*</span></label><input id="c-name" name="name" required maxlength="120" autocomplete="name" value="<?= e($val('name')) ?>"<?= $aria('name') ?>><?= $err('name') ?></div>
          <div class="field"><label for="c-phone">Phone number <span class="req">*</span></label><input id="c-phone" name="phone" type="tel" required maxlength="20" autocomplete="tel" inputmode="tel" placeholder="07XX XXX XXX" value="<?= e($val('phone')) ?>"<?= $aria('phone') ?>><?= $err('phone') ?></div>
        </div>
        <div class="field"><label for="c-email">Email <span class="muted">(optional)</span></label><input id="c-email" name="email" type="email" maxlength="190" autocomplete="email" value="<?= e($val('email')) ?>"<?= $aria('email') ?>><?= $err('email') ?></div>
      </section>

      <section class="box step-box">
        <h2 class="box-h"><span class="step-n">2</span> Delivery or collection</h2>
        <div class="radio-cards" role="radiogroup" aria-label="Delivery option">
          <label class="radio-card"><input type="radio" name="delivery_method" value="pickup"<?= $method === 'pickup' ? ' checked' : '' ?> data-toggle-delivery> <span><strong><?= icon('store', 18) ?> Collect at the shop</strong><small><?= e(biz('address_line') ?: 'Our Nakuru shop') ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?> — free</small></span></label>
          <label class="radio-card"><input type="radio" name="delivery_method" value="delivery"<?= $method === 'delivery' ? ' checked' : '' ?> data-toggle-delivery> <span><strong><?= icon('truck', 18) ?> Deliver to me</strong><small><?= $deliveryFee !== null ? 'From ' . e(format_kes($deliveryFee)) : 'Fee confirmed when we call you' ?><?= biz('delivery_areas') ? ' · ' . e(biz('delivery_areas')) : '' ?></small></span></label>
        </div>
        <?= $err('delivery_method') ?>
        <div class="delivery-fields" data-delivery-fields<?= $method === 'delivery' ? '' : ' hidden' ?>>
          <div class="field-row">
            <div class="field"><label for="c-town">Town <span class="req">*</span></label><input id="c-town" name="town" maxlength="80" autocomplete="address-level2" value="<?= e($val('town')) ?>"<?= $aria('town') ?>><?= $err('town') ?></div>
            <div class="field"><label for="c-addr">Delivery address <span class="req">*</span></label><input id="c-addr" name="address" maxlength="255" autocomplete="street-address" placeholder="Building, street, landmark" value="<?= e($val('address')) ?>"<?= $aria('address') ?>><?= $err('address') ?></div>
          </div>
        </div>
      </section>

      <section class="box step-box">
        <h2 class="box-h"><span class="step-n">3</span> Payment</h2>
        <div class="radio-cards" role="radiogroup" aria-label="Payment option">
          <?php foreach ($payment as $k => $label): ?>
            <label class="radio-card"><input type="radio" name="payment_method" value="<?= e($k) ?>"<?= $pay === $k ? ' checked' : '' ?>> <span><strong><?= icon($k === 'pay_on_delivery' ? 'truck' : 'store', 18) ?> <?= e($label) ?></strong><small><?= $k === 'pay_on_delivery' ? 'Pay the rider once you have checked the item.' : 'Pay at the counter when you pick it up.' ?></small></span></label>
          <?php endforeach; ?>
          <div class="radio-card is-off" aria-disabled="true"><span><strong><?= icon('lock', 18) ?> Online payment</strong><small>Not available yet — this website does not take card or mobile-money payments.</small></span></div>
        </div>
        <?= $err('payment_method') ?>
        <p class="muted small"><?= biz('payment_methods') ? biz_html('payment_methods') : 'No payment is taken on this website. You pay when you collect or receive your order, after we confirm it.' ?></p>
      </section>

      <section class="box step-box">
        <div class="field"><label for="c-notes">Order notes <span class="muted">(optional)</span></label><textarea id="c-notes" name="notes" rows="3" maxlength="1000" placeholder="Preferred colour, specification, best time to call…"><?= e(old('notes')) ?></textarea></div>
        <div class="field"><label class="check"><input type="checkbox" name="consent" value="1"<?= old('consent') ? ' checked' : '' ?><?= $aria('consent') ?>> I agree that <?= e(brand_name()) ?> may contact me about this order. See the <a href="/privacy">privacy notice</a>.</label><?= $err('consent') ?></div>
        <?php if (biz('order_note')): ?><p class="note"><?= biz_html('order_note') ?></p><?php endif; ?>
        <button class="btn btn-buy btn-lg btn-block" type="submit"><?= icon('check', 18) ?> Place order</button>
        <p class="muted small center">We will call you to confirm your order and arrange collection or delivery.</p>
      </section>
    </form>

    <aside class="box checkout-sum" aria-labelledby="os-h">
      <h2 id="os-h" class="box-h">Order summary</h2>
      <ul class="mini-lines">
        <?php foreach ($cart['lines'] as $l): $p = $l['p']; ?>
          <li><span class="mini-thumb"><?php if (!empty($p['thumb'])): ?><img src="/<?= e($p['thumb']) ?>" alt="" width="48" height="48"><?php else: ?><?= icon($p['category_icon'] ?? 'grid', 22) ?><?php endif; ?></span><span class="mini-name"><?= e($p['name']) ?> <small>× <?= (int) $l['qty'] ?></small></span><strong><?= $l['line'] !== null ? e(format_kes($l['line'])) : '' ?></strong></li>
        <?php endforeach; ?>
      </ul>
      <p class="sum-row"><span>Items subtotal</span><strong><?= e(format_kes($cart['subtotal'])) ?></strong></p>
      <p class="sum-row"><span>Delivery</span><strong data-fee><?= $deliveryFee !== null ? 'Pickup free / delivery ' . e(format_kes($deliveryFee)) : 'Confirmed by phone' ?></strong></p>
      <p class="sum-row sum-total"><span>Total (pay on collection or delivery)</span><strong><?= e(format_kes($cart['subtotal'])) ?><?= $deliveryFee === null ? ' + delivery if chosen' : '' ?></strong></p>
      <p class="small"><a href="/cart"><?= icon('chevron-left', 14) ?> Modify cart</a></p>
      <ul class="buy-trust"><li><?= icon('lock', 16) ?> Nothing is charged online</li><li><?= icon('phone', 16) ?> We call you to confirm</li></ul>
    </aside>
  </div>
</div>
<?php unset($_SESSION['_errors'], $_SESSION['_old']); ?>
