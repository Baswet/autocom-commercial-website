<?php $wa = whatsapp_link('Hello AutoCom, I need help with an order.'); ?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <section class="help-hero box">
    <h1>Hi, how can we help?</h1>
    <ul class="help-quick">
      <li><a href="/account/orders"><?= icon('package', 28) ?><span>Track an order</span></a></li>
      <li><a href="#ordering"><?= icon('cart', 28) ?><span>How to order</span></a></li>
      <li><a href="#delivery"><?= icon('truck', 28) ?><span>Delivery &amp; collection</span></a></li>
      <li><a href="#payment"><?= icon('credit', 28) ?><span>Payment</span></a></li>
      <li><a href="/warranty"><?= icon('tool', 28) ?><span>Warranty &amp; repairs</span></a></li>
      <li><a href="/contact"><?= icon('chat', 28) ?><span>Contact us</span></a></li>
    </ul>
  </section>
  <div class="help-grid">
    <section class="box" id="ordering">
      <h2>How ordering works</h2>
      <ol class="steps">
        <li><strong>Choose your items.</strong> Add products to your cart. Items marked “Price on request” can be added too.</li>
        <li><strong>Send your order.</strong> Checkout asks for your name, phone and whether you will collect or want delivery. No card or M-Pesa details are taken online.</li>
        <li><strong>We call you.</strong> We confirm the price, stock, warranty and timing. Your order is only final once you agree.</li>
        <li><strong>Collect or receive it</strong> and pay as agreed.</li>
      </ol>
      <p class="muted small">Catalogue items show manufacturer specifications. Exact stock, colours and configurations are confirmed when we call you.</p>
    </section>
    <section class="box" id="delivery">
      <h2>Delivery &amp; collection</h2>
      <p><strong>Collection:</strong> <?= e(biz('address_line') ?: 'our Nakuru shop') ?><?= biz('address_detail') ? ', ' . e(biz('address_detail')) : '' ?><?= biz('city') ? ', ' . e(biz('city')) : '' ?>.</p>
      <?php if (biz('opening_hours')): ?><p><strong>Opening hours:</strong><br><?= nl2br(e(biz('opening_hours'))) ?></p><?php endif; ?>
      <p><strong>Delivery:</strong> <?= biz('delivery_policy') ? biz_html('delivery_policy') : 'Delivery can be arranged. The cost and timing depend on your location and are confirmed when we call you.' ?></p>
    </section>
    <section class="box" id="payment">
      <h2>Payment</h2>
      <p><?= biz('payment_methods') ? biz_html('payment_methods', true) : 'You pay when you collect your order at the shop or when it is delivered, after we have confirmed it with you. This website does not take payments.' ?></p>
    </section>
    <section class="box" id="warranty">
      <h2>Warranty, returns &amp; repairs</h2>
      <p><?= biz('warranty_policy') ? biz_html('warranty_policy', true) : 'Warranty terms depend on the product and are confirmed with you when your order is confirmed. Keep your receipt or order reference.' ?></p>
      <?php if (biz('returns_policy')): ?><p><?= biz_html('returns_policy', true) ?></p><?php endif; ?>
      <p><a class="btn btn-primary" href="/warranty">Make a warranty or repair request</a></p>
    </section>
    <section class="box">
      <h2>Talk to us</h2>
      <?php if (biz('phone')): ?><p><?= icon('phone', 16) ?> <a href="<?= e(tel_link(biz('phone'))) ?>"><?= e(biz('phone')) ?></a><?= biz('phone_secondary') ? ' · <a href="' . e(tel_link(biz('phone_secondary'))) . '">' . e(biz('phone_secondary')) . '</a>' : '' ?></p><?php endif; ?>
      <?php if ($wa): ?><p><a class="btn btn-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?> Chat on WhatsApp</a></p><?php endif; ?>
      <p><a href="/contact">Send us a message</a> · <a href="/quote">Request a business quotation</a></p>
    </section>
  </div>
</div>
