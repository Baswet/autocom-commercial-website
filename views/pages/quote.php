<?php
$sent = isset($_GET['sent']);
$ref = $sent ? ($_SESSION['last_ref'] ?? null) : null;
?>
<div class="container">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? [['Home', '/'], ['Quotation list', null]]]) ?>
  <header class="page-head">
    <h1>Your quotation list</h1>
    <p class="muted">Collect the products you’re interested in and send one request. We’ll confirm prices and availability — no payment is taken online.</p>
  </header>

  <?php if ($sent): ?>
    <div class="card success-state" role="status">
      <?= icon('check', 40) ?>
      <h2>Quotation request sent</h2>
      <?php if ($ref): ?><p>Your reference is <strong><?= e($ref) ?></strong>.</p><?php endif; ?>
      <p class="muted">We’ll contact you with a quotation as soon as possible.</p>
      <a class="btn btn-ghost" href="/shop">Continue browsing</a>
    </div>
  <?php elseif (!$items): ?>
    <div class="empty-state">
      <?= icon('bag', 40) ?>
      <h2>Your quotation list is empty</h2>
      <p class="muted">Use “Add to quotation list” on any product page.</p>
      <a class="btn btn-primary" href="/shop">Browse products</a>
    </div>
  <?php else: ?>
    <div class="quote-layout">
      <section class="card" aria-labelledby="ql-h">
        <h2 id="ql-h" class="h3"><?= count($items) ?> product<?= count($items) === 1 ? '' : 's' ?></h2>
        <form method="post" action="/quote/update">
          <?= csrf_field() ?>
          <ul class="quote-items">
            <?php foreach ($items as $id => $p): ?>
              <li>
                <span class="quote-thumb"><?php if ($p['thumb']): ?><img src="/<?= e($p['thumb']) ?>" alt="" width="64" height="64" loading="lazy"><?php else: ?><?= icon('grid', 28) ?><?php endif; ?></span>
                <span class="quote-name"><a href="/product/<?= e($p['slug']) ?>"><?= e($p['name']) ?></a><small class="muted"><?= $p['price'] !== null ? e(format_kes($p['price'])) . ' each' : 'Price on request' ?> · <?= e(availability_label($p['availability'])) ?></small></span>
                <label class="sr-only" for="qty-<?= (int) $id ?>">Quantity for <?= e($p['name']) ?></label>
                <input class="qty" id="qty-<?= (int) $id ?>" type="number" name="qty[<?= (int) $id ?>]" value="<?= (int) ($qty[$id] ?? 1) ?>" min="0" max="99" inputmode="numeric">
                <button class="icon-btn" type="submit" name="remove" value="<?= (int) $id ?>" aria-label="Remove <?= e($p['name']) ?>"><?= icon('trash', 18) ?></button>
              </li>
            <?php endforeach; ?>
          </ul>
          <button class="btn btn-ghost btn-sm" type="submit">Update quantities</button>
        </form>
      </section>
      <section class="card form-card" aria-labelledby="qf-h">
        <h2 id="qf-h" class="h3">Request a quotation</h2>
        <form method="post" action="/quote/submit" novalidate>
          <?= csrf_field() ?>
          <?= \App\Core\View::partial('partials/enquiry-fields', ['formStarted' => $formStarted]) ?>
          <div class="field">
            <label for="f-message">Notes <span class="muted">(optional)</span></label>
            <textarea id="f-message" name="message" rows="3" maxlength="3000" placeholder="e.g. delivery location, preferred specs, budget"><?= e(old('message')) ?></textarea>
          </div>
          <div class="field">
            <label class="check"><input type="checkbox" name="consent" value="1" required> I agree that <?= e(brand_name()) ?> may contact me about this request. See our <a href="/privacy">privacy notice</a>.</label>
            <?= isset($_SESSION['_errors']['consent']) ? '<p class="field-error">' . e($_SESSION['_errors']['consent']) . '</p>' : '' ?>
          </div>
          <button class="btn btn-primary btn-lg btn-block" type="submit">Send quotation request</button>
        </form>
      </section>
    </div>
  <?php endif; ?>
</div>
