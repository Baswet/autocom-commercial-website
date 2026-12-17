<?php $wish = array_map(fn ($p) => (int) $p['id'], $items); ?>
<div class="wrap account">
  <?= \App\Core\View::partial('partials/account-nav', ['section' => $section]) ?>
  <section class="acc-main box">
    <h1 class="box-h">Saved items (<?= count($items) ?>)</h1>
    <?php if (!$items): ?>
      <div class="empty"><?= icon('heart', 40) ?><h2>You haven’t saved an item yet</h2><p class="muted">Tap the heart on any product to save it here.</p><p><a class="btn btn-primary" href="/">Continue shopping</a></p></div>
    <?php else: ?>
      <div class="grid-p grid-p-sm"><?php foreach ($items as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish]) ?><?php endforeach; ?></div>
    <?php endif; ?>
  </section>
</div>
