<div class="wrap narrow">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <div class="box">
  <h1>Privacy notice</h1>
  <?php if (!is_prod()): ?><p><span class="tag-unverified">Draft for owner and legal review (Kenya Data Protection Act, 2019)</span></p><?php endif; ?>
  <div class="prose">
    <p><?= e(biz('legal_name') ?: brand_name()) ?> (“we”) collects the information you choose to give us on this website: when you send an enquiry, request a quotation, place an order or create an account. This is your name, phone number, email address, delivery town and address (if you ask for delivery), the products you order or ask about, and your messages.</p>
    <h2>Why we use it</h2>
    <p>To confirm and fulfil your orders, answer your enquiries, handle warranty and repair requests, and let you see your order history. We do not sell your information or use it for unrelated marketing.</p>
    <h2>Accounts</h2>
    <p>If you create an account, your password is stored only as a secure one-way hash. You can update your details at any time under “Account details”.</p>
    <h2>Payments</h2>
    <p>This website does not collect card, bank or M-Pesa details. Payment happens when you collect or receive your order.</p>
    <h2>How long we keep it</h2>
    <p>Orders and enquiries are kept as long as needed to serve you and for our business and tax records, after which they are deleted.</p>
    <h2>Who can see it</h2>
    <p>Only authorised <?= e(brand_name()) ?> staff, through a password-protected administration area.</p>
    <h2>Cookies</h2>
    <p>We use one essential session cookie so your cart, sign-in and forms work. We do not use advertising or tracking cookies.</p>
    <h2>Your rights</h2>
    <p>You can ask us to show, correct or delete your information<?= biz('email') ? ' by emailing <a href="mailto:' . e(biz('email')) . '">' . e(biz('email')) . '</a> or' : '' ?> through our <a href="/contact">contact page</a>.</p>
  </div>
  </div>
</div>
