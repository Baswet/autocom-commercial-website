<?php
$wa = whatsapp_link('Hello ' . brand_name() . ', I have an enquiry from your website.');
$hours = lines(biz('opening_hours'));
?>
<div class="visit-panel">
  <div class="visit-copy">
    <p class="eyebrow"><?= icon('pin', 14) ?> Visit us</p>
    <h2 id="visit-h">Find <?= e(brand_name()) ?> in <?= e(biz('city') ?: 'Nakuru') ?></h2>
    <?php if (biz('address_line')): ?>
      <p class="visit-address"><?= biz_html('address_line') ?><?php if (biz('address_detail')): ?><br><?= biz_html('address_detail') ?><?php endif; ?><?php if (biz('landmark')): ?><br><span class="muted"><?= biz_html('landmark') ?></span><?php endif; ?></p>
    <?php else: ?>
      <p class="muted">Our shop address will be published here once confirmed. Meanwhile, send us an enquiry and we’ll get back to you.</p>
    <?php endif; ?>
    <?php if ($hours): ?>
      <div class="hours"><h3><?= icon('clock', 16) ?> Opening hours<?= biz_unverified('opening_hours') ? ' <span class="tag-unverified">Unverified</span>' : '' ?></h3><ul><?php foreach ($hours as $h): ?><li><?= e($h) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <div class="visit-actions">
      <?php if ($wa): ?><a class="btn btn-whatsapp" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?> WhatsApp us</a><?php endif; ?>
      <?php if (biz('phone')): ?><a class="btn btn-ghost" href="<?= e(tel_link(biz('phone'))) ?>"><?= icon('phone', 18) ?> Call <?= e(biz('phone')) ?></a><?php endif; ?>
      <?php if (biz('phone_secondary')): ?><a class="btn btn-ghost" href="<?= e(tel_link(biz('phone_secondary'))) ?>"><?= icon('phone', 18) ?> <?= e(biz('phone_secondary')) ?></a><?php endif; ?>
      <a class="btn btn-ghost" href="/contact"><?= icon('chat', 18) ?> Send an enquiry</a>
      <?php if (biz('map_url')): ?><a class="btn btn-ghost" href="<?= e(biz('map_url')) ?>" target="_blank" rel="noopener"><?= icon('external', 18) ?> Open in Maps</a><?php endif; ?>
    </div>
  </div>
  <figure class="visit-art">
    <img src="<?= e(asset('img/visit-store.webp')) ?>" alt="Laptops on display at the <?= e(brand_name()) ?> shop counter" width="979" height="734" loading="lazy" decoding="async">
  </figure>
</div>
