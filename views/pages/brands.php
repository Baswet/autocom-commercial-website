<?php
$groups = [];
foreach ($brands as $b) {
    $first = strtoupper(mb_substr($b['brand'], 0, 1));
    $groups[ctype_alpha($first) ? $first : '#'][] = $b['brand'];
}
ksort($groups);
?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <section class="dept tone-paper brands-page" aria-labelledby="brands-h">
    <header class="dept-head"><div><h1 id="brands-h">All brands</h1><p>Every brand in the AutoCom catalogue, A to Z.</p></div></header>
    <nav class="brand-letters" aria-label="Jump to letter"><?php foreach (array_keys($groups) as $l): ?><a href="#b-<?= e($l === '#' ? 'num' : $l) ?>"><?= e($l) ?></a><?php endforeach; ?></nav>
    <?php foreach ($groups as $l => $names): ?>
      <div class="brand-group" id="b-<?= e($l === '#' ? 'num' : $l) ?>">
        <h2><?= e($l) ?></h2>
        <ul class="brand-tiles"><?php foreach ($names as $n): ?><li><a href="/shop?brand[]=<?= e(rawurlencode($n)) ?>"><?= e($n) ?></a></li><?php endforeach; ?></ul>
      </div>
    <?php endforeach; ?>
  </section>
</div>
