<?php
$pageUrl = base_url('/product/' . $p['slug']);
$waMsg = 'Hello ' . brand_name() . ', I’m interested in: ' . $p['name'] . ($p['model'] ? ' (' . $p['model'] . ')' : '') . '. Is it available? ' . $pageUrl;
$wa = whatsapp_link($waMsg);
$icon = $p['category_icon'] ?? 'grid';
?>
<div class="container">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>

  <div class="pdp">
    <section class="gallery" aria-label="Product images" data-gallery>
      <div class="gallery-main">
        <?php if ($images): ?>
          <img id="gallery-main" src="/<?= e($images[0]['path_large']) ?>" alt="<?= e($images[0]['alt_text'] ?: $p['name']) ?>" width="<?= (int) $images[0]['width'] ?>" height="<?= (int) $images[0]['height'] ?>" fetchpriority="high">
        <?php else: ?>
          <div class="placeholder-art placeholder-lg"><?= icon($icon, 96) ?><small>Product photo coming soon</small></div>
        <?php endif; ?>
      </div>
      <?php if (count($images) > 1): ?>
        <ul class="gallery-thumbs">
          <?php foreach ($images as $i => $img): ?>
            <li><button type="button" class="thumb<?= $i === 0 ? ' is-active' : '' ?>" data-src="/<?= e($img['path_large']) ?>" data-alt="<?= e($img['alt_text'] ?: $p['name']) ?>" aria-label="Show image <?= $i + 1 ?> of <?= count($images) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>>
              <img src="/<?= e($img['path_small']) ?>" alt="" width="96" height="96" loading="lazy">
            </button></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <section class="pdp-info" aria-labelledby="pdp-title">
      <?php if ($p['is_demo'] && !is_prod()): ?><p><span class="pill pill-demo">Demo product — not a real listing</span></p><?php endif; ?>
      <?php if ($p['brand']): ?><p class="product-brand"><?= e($p['brand']) ?></p><?php endif; ?>
      <h1 id="pdp-title"><?= e($p['name']) ?></h1>
      <?php if ($p['model'] || $p['sku']): ?>
        <p class="muted pdp-model"><?php if ($p['model']): ?>Model: <?= e($p['model']) ?><?php endif; ?><?php if ($p['model'] && $p['sku']): ?> · <?php endif; ?><?php if ($p['sku']): ?>SKU: <?= e($p['sku']) ?><?php endif; ?></p>
      <?php endif; ?>

      <div class="pdp-price">
        <?php if ($p['price'] !== null): ?>
          <strong><?= e(format_kes($p['price'])) ?></strong>
          <?php if (!empty($p['previous_price']) && (float) $p['previous_price'] > (float) $p['price']): ?><s><span class="sr-only">Previous price </span><?= e(format_kes($p['previous_price'])) ?></s><?php endif; ?>
        <?php else: ?>
          <strong class="price-request">Price on request</strong>
        <?php endif; ?>
      </div>
      <p class="product-stock stock-<?= e($p['availability']) ?>"><?= icon($p['availability'] === 'out_of_stock' ? 'alert' : 'check', 16) ?> <?= e(availability_label($p['availability'])) ?></p>

      <?php if ($p['short_description']): ?><p class="pdp-lede"><?= e($p['short_description']) ?></p><?php endif; ?>

      <div class="pdp-actions">
        <?php if ($wa): ?>
          <a class="btn btn-whatsapp btn-lg" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 20) ?> Enquire on WhatsApp</a>
        <?php else: ?>
          <span class="btn btn-whatsapp btn-lg is-disabled" aria-disabled="true" title="WhatsApp number awaiting confirmation"><?= icon('whatsapp', 20) ?> Enquire on WhatsApp</span>
          <?php if (!is_prod()): ?><p class="tiny"><span class="tag-unverified">WhatsApp disabled until a verified number is set in Admin → Business info</span></p><?php endif; ?>
        <?php endif; ?>
        <form method="post" action="/quote/add" class="inline-form">
          <?= csrf_field() ?>
          <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
          <input type="hidden" name="return" value="/product/<?= e($p['slug']) ?>">
          <button class="btn btn-primary btn-lg" type="submit"><?= icon('quote', 20) ?> Add to quotation list</button>
        </form>
        <a class="btn btn-ghost" href="<?= e(url('/contact', ['product' => $p['slug']])) ?>"><?= icon('chat', 18) ?> Ask a question</a>
      </div>

      <?php if ($p['warranty']): ?>
        <div class="pdp-note"><?= icon('shield', 18) ?><div><strong>Warranty</strong><p><?= nl2br(e($p['warranty'])) ?></p></div></div>
      <?php endif; ?>
    </section>
  </div>

  <div class="pdp-details">
    <?php if ($specs): ?>
      <section aria-labelledby="spec-h">
        <h2 id="spec-h">Key specifications</h2>
        <table class="spec-table">
          <tbody>
            <?php foreach ($specs as [$k, $v]): ?><tr><?php if ($k !== ''): ?><th scope="row"><?= e($k) ?></th><td><?= e($v) ?></td><?php else: ?><td colspan="2"><?= e($v) ?></td><?php endif; ?></tr><?php endforeach; ?>
          </tbody>
        </table>
      </section>
    <?php endif; ?>
    <?php if ($p['description']): ?>
      <section aria-labelledby="desc-h">
        <h2 id="desc-h">Description</h2>
        <div class="prose"><?php foreach (preg_split('/\R{2,}/', trim($p['description'])) as $para): ?><p><?= nl2br(e($para)) ?></p><?php endforeach; ?></div>
      </section>
    <?php endif; ?>
    <?php if (biz('returns_policy') || biz('delivery_policy')): ?>
      <section aria-labelledby="pol-h">
        <h2 id="pol-h">Delivery &amp; returns</h2>
        <?php if (biz('delivery_policy')): ?><h3>Delivery</h3><p><?= biz_html('delivery_policy', true) ?></p><?php endif; ?>
        <?php if (biz('returns_policy')): ?><h3>Returns</h3><p><?= biz_html('returns_policy', true) ?></p><?php endif; ?>
      </section>
    <?php endif; ?>
  </div>

  <?php if ($related): ?>
    <section class="section" aria-labelledby="rel-h">
      <div class="section-head"><h2 id="rel-h">Related products</h2></div>
      <div class="product-grid"><?php foreach ($related as $r): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $r]) ?><?php endforeach; ?></div>
    </section>
  <?php endif; ?>
</div>
