<?php
$errors = $_SESSION['_errors'] ?? [];
$sent = isset($_GET['sent']);
$ref = $sent ? ($_SESSION['last_ref'] ?? null) : null;
$selType = old('type', $product ? 'product' : (isset($types[$_GET['type'] ?? '']) ? $_GET['type'] : ($mode === 'warranty' ? 'repair' : 'product')));
$isW = $mode === 'warranty';
$wa = whatsapp_link('Hello ' . brand_name() . ', I have an enquiry from your website.');
?>
<div class="container">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <header class="page-head">
    <h1><?= $isW ? 'Warranty claims &amp; repair requests' : 'Contact ' . e(brand_name()) ?></h1>
    <p class="muted"><?= $isW ? 'Tell us what is wrong with your device. Include the model, when and where you bought it, and your order or receipt reference if you have one. We will call you with the next steps.' : 'Ask about a product, check availability or request a quotation. We’ll reply by phone, WhatsApp or email.' ?></p>
  </header>

  <div class="contact-layout">
    <section class="card form-card" aria-labelledby="form-h">
      <?php if ($sent): ?>
        <div class="success-state" role="status">
          <?= icon('check', 40) ?>
          <h2 id="form-h">Thank you — your enquiry was sent</h2>
          <?php if ($ref): ?><p>Your reference is <strong><?= e($ref) ?></strong>.</p><?php endif; ?>
          <p class="muted">We’ll get back to you as soon as possible.</p>
          <a class="btn btn-ghost" href="/shop">Continue browsing</a>
        </div>
      <?php else: ?>
        <h2 id="form-h"><?= $isW ? 'Describe the problem' : 'Send an enquiry' ?></h2>
        <form method="post" action="/contact" novalidate>
          <?= csrf_field() ?>
          <?php if ($product): ?><input type="hidden" name="product_slug" value="<?= e($product['slug']) ?>"><?php endif; ?>
          <?= \App\Core\View::partial('partials/enquiry-fields', ['formStarted' => $formStarted]) ?>
          <div class="field-row">
            <div class="field">
              <label for="f-type">Enquiry type <span class="req" aria-hidden="true">*</span></label>
              <select id="f-type" name="type" required>
                <?php foreach ($types as $k => $label): ?><option value="<?= e($k) ?>"<?= $selType === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
              </select>
              <?= isset($errors['type']) ? '<p class="field-error">' . e($errors['type']) . '</p>' : '' ?>
            </div>
            <div class="field">
              <label for="f-product"><?= $isW ? 'Device / model' : 'Product of interest' ?> <span class="muted">(optional)</span></label>
              <input id="f-product" name="product_interest" type="text" maxlength="200" value="<?= e(old('product_interest', $product['name'] ?? '')) ?>">
            </div>
          </div>
          <div class="field">
            <label for="f-message"><?= $isW ? 'What is the problem?' : 'Message' ?> <span class="req" aria-hidden="true">*</span></label>
            <textarea id="f-message" name="message" rows="5" required maxlength="3000"<?= isset($errors['message']) ? ' aria-invalid="true" aria-describedby="err-message"' : '' ?>><?= e(old('message')) ?></textarea>
            <?= isset($errors['message']) ? '<p class="field-error" id="err-message">' . e($errors['message']) . '</p>' : '' ?>
          </div>
          <div class="field">
            <label class="check"><input type="checkbox" name="consent" value="1" required<?= old('consent') ? ' checked' : '' ?><?= isset($errors['consent']) ? ' aria-invalid="true" aria-describedby="err-consent"' : '' ?>> I agree that <?= e(brand_name()) ?> may contact me about this enquiry. See our <a href="/privacy">privacy notice</a>.</label>
            <?= isset($errors['consent']) ? '<p class="field-error" id="err-consent">' . e($errors['consent']) . '</p>' : '' ?>
          </div>
          <button class="btn btn-primary btn-lg" type="submit">Send enquiry <?= icon('arrow-right', 18) ?></button>
        </form>
      <?php endif; ?>
    </section>

    <aside class="contact-aside">
      <div class="card">
        <h2 class="h3">Prefer to talk?</h2>
        <?php if ($wa): ?><a class="btn btn-wa btn-block" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?> Chat on WhatsApp</a><?php endif; ?>
        <?php if (biz('phone')): ?><a class="btn btn-ghost btn-block" href="<?= e(tel_link(biz('phone'))) ?>"><?= icon('phone', 18) ?> <?= e(biz('phone')) ?></a><?= biz_unverified('phone') ? '<p class="tiny"><span class="tag-unverified">Unverified number</span></p>' : '' ?><?php endif; ?>
        <?php if (biz('phone_secondary')): ?><a class="btn btn-ghost btn-block" href="<?= e(tel_link(biz('phone_secondary'))) ?>"><?= icon('phone', 18) ?> <?= e(biz('phone_secondary')) ?></a><?php endif; ?>
        <?php if (biz('email')): ?><a class="btn btn-ghost btn-block" href="mailto:<?= e(biz('email')) ?>"><?= icon('mail', 18) ?> Email us</a><?php endif; ?>
        <?php if (!$wa && !biz('phone') && !biz('email')): ?><p class="muted">Phone and WhatsApp details will appear here once confirmed. The form is the best way to reach us for now.</p><?php endif; ?>
      </div>
      <?= \App\Core\View::partial('partials/social-links') ?>
    </aside>
  </div>
  <section class="section" aria-labelledby="visit-h"><?= \App\Core\View::partial('partials/visit-panel') ?></section>
</div>
