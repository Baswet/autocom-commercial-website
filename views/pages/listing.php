<?php
$items = $result['items'];
$query = array_filter($filters, fn ($v) => $v !== null && $v !== '' && $v !== 'newest');
$sortOptions = ['newest' => 'Newest', 'name' => 'Name (A–Z)'];
if ($hasPrices) {
    $sortOptions += ['price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low'];
}
$activeCount = count(array_filter([$filters['brand'], $filters['availability'], $filters['category'] ?? null]));
?>
<div class="container">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
  <header class="page-head">
    <h1><?= e($filters['q'] !== '' ? 'Results for “' . $filters['q'] . '”' : $title) ?></h1>
    <p class="muted"><?= $filters['q'] !== '' ? e($result['total'] . ' product' . ($result['total'] === 1 ? '' : 's') . ' found') : e($intro) ?></p>
  </header>

  <?php foreach ($promotions as $pr): ?>
    <div class="promo-strip"><?= icon('tag', 18) ?><div><strong><?= e($pr['title']) ?></strong><?php if ($pr['description']): ?> — <?= e($pr['description']) ?><?php endif; ?><?php if ($pr['ends_at']): ?> <span class="muted">Ends <?= e(date('j M Y', strtotime($pr['ends_at']))) ?>.</span><?php endif; ?></div></div>
  <?php endforeach; ?>

  <div class="listing-layout">
    <aside class="filters" id="filters" aria-label="Filters" data-drawer>
      <div class="filters-head">
        <h2>Filter</h2>
        <button class="icon-btn filters-close" type="button" aria-label="Close filters"><?= icon('close', 20) ?></button>
      </div>
      <form method="get" action="<?= e($path) ?>" class="filters-form">
        <?php if ($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>
        <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">
        <fieldset>
          <legend>Category</legend>
          <ul class="filter-links">
            <li><a href="<?= e(url('/shop', ['q' => $filters['q'] ?: null])) ?>"<?= !$category && empty($filters['category']) ? ' aria-current="true"' : '' ?>>All products</a></li>
            <?php foreach ($categories as $c): ?>
              <li><a href="<?= e(url('/category/' . $c['slug'], ['q' => $filters['q'] ?: null])) ?>"<?= ($category['id'] ?? null) == $c['id'] ? ' aria-current="true"' : '' ?>><?= e($c['name']) ?> <span class="muted">(<?= (int) $c['product_count'] ?>)</span></a></li>
            <?php endforeach; ?>
          </ul>
        </fieldset>
        <?php if ($brands): ?>
        <fieldset>
          <legend><label for="f-brand">Brand</label></legend>
          <select id="f-brand" name="brand">
            <option value="">All brands</option>
            <?php foreach ($brands as $b): ?><option value="<?= e($b) ?>"<?= $filters['brand'] === $b ? ' selected' : '' ?>><?= e($b) ?></option><?php endforeach; ?>
          </select>
        </fieldset>
        <?php endif; ?>
        <fieldset>
          <legend>Availability</legend>
          <label class="check"><input type="checkbox" name="availability" value="in_stock"<?= $filters['availability'] ? ' checked' : '' ?>> In stock only</label>
        </fieldset>
        <div class="filters-actions">
          <button class="btn btn-primary btn-block" type="submit">Apply filters</button>
          <?php if ($activeCount): ?><a class="btn btn-ghost btn-block" href="<?= e($path) ?>">Clear</a><?php endif; ?>
        </div>
      </form>
    </aside>

    <div class="listing-main">
      <div class="listing-toolbar">
        <button class="btn btn-ghost btn-sm filters-open" type="button" aria-controls="filters" aria-expanded="false"><?= icon('filter', 16) ?> Filters<?= $activeCount ? " ($activeCount)" : '' ?></button>
        <p class="muted result-count" aria-live="polite"><?= $result['total'] ?> product<?= $result['total'] === 1 ? '' : 's' ?></p>
        <form method="get" action="<?= e($path) ?>" class="sort-form">
          <?php foreach ($query as $k => $v): if ($k === 'sort') continue; ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
          <label for="sort">Sort by</label>
          <select id="sort" name="sort" data-autosubmit>
            <?php foreach ($sortOptions as $k => $label): ?><option value="<?= e($k) ?>"<?= $filters['sort'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
          </select>
          <noscript><button class="btn btn-ghost btn-sm" type="submit">Sort</button></noscript>
        </form>
      </div>

      <?php if ($items): ?>
        <div class="product-grid">
          <?php foreach ($items as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p]) ?><?php endforeach; ?>
        </div>
        <?= \App\Core\View::partial('partials/pagination', ['page' => $result['page'], 'pages' => $result['pages'], 'base' => $path, 'query' => $query]) ?>
      <?php else: ?>
        <div class="empty-state">
          <?= icon('search', 40) ?>
          <h2><?= $filters['q'] !== '' ? 'No products match your search' : 'No products here yet' ?></h2>
          <p class="muted">We may still be able to get it for you. Tell us what you need and we’ll check availability.</p>
          <div class="empty-actions">
            <a class="btn btn-primary" href="<?= e(url('/contact', ['type' => 'availability'])) ?>">Ask about a product</a>
            <a class="btn btn-ghost" href="/shop">Browse all products</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
