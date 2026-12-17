<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <h1 class="page-h">All categories</h1>
  <div class="allcats">
    <?php foreach ($tree as $d): $href = $d['slug'] === 'gaming' ? '/gaming' : '/category/' . $d['slug']; ?>
      <section class="box allcats-box<?= $d['slug'] === 'gaming' ? ' is-gaming' : '' ?>">
        <h2><a href="<?= e($href) ?>"><span class="cat-ic"><?= icon($d['icon'] ?: 'grid', 24) ?></span> <?= e($d['name']) ?></a> <small><?= (int) $d['product_count'] ?> items</small></h2>
        <?php if ($d['description']): ?><p class="muted small"><?= e($d['description']) ?></p><?php endif; ?>
        <ul><?php foreach ($d['children'] as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"><?= e($c['name']) ?></a> <small><?= (int) $c['product_count'] ?></small></li><?php endforeach; ?></ul>
        <a class="see-all" href="<?= e($href) ?>">See all <?= icon('chevron-right', 14) ?></a>
      </section>
    <?php endforeach; ?>
  </div>
</div>
