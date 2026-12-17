<?php
$social = array_filter([
    'facebook' => ['Facebook', biz('facebook_url')], 'instagram' => ['Instagram', biz('instagram_url')], 'tiktok' => ['TikTok', biz('tiktok_url')],
    'youtube' => ['YouTube', biz('youtube_url')], 'x' => ['X', biz('x_url')], 'linkedin' => ['LinkedIn', biz('linkedin_url')],
], fn ($s) => $s[1]);
if (!$social) {
    return;
}
?>
<div class="card">
  <h2 class="h3">Follow <?= e(brand_name()) ?></h2>
  <ul class="social-list">
    <?php foreach ($social as $k => [$label, $href]): ?>
      <li><a href="<?= e($href) ?>" target="_blank" rel="noopener"><?= icon($k, 18) ?> <?= e($label) ?><?= biz_unverified($k . '_url') ? ' <span class="tag-unverified">Unverified</span>' : '' ?></a></li>
    <?php endforeach; ?>
  </ul>
</div>
