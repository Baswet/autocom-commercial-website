<?php
$wish = \App\Core\Customer::wishlistIds();
$items = $result['items'];
$facets = $result['facets'];
$f = $filters;
$query = array_filter(['q' => $f['q'] ?: null, 'sort' => $f['sort'] !== 'popular' ? $f['sort'] : null, 'brand' => $f['brand'] ?: null, 'f' => $f['f'] ?: null,
    'min' => $f['min'], 'max' => $f['max'], 'in_stock' => $f['in_stock']], fn ($v) => $v !== null);
$without = function (string $key, ?string $sub = null, ?string $val = null) use ($query): string {
    $q = $query;
    if ($sub !== null) {
        $q['f'][$sub] = array_values(array_diff($q['f'][$sub] ?? [], [$val]));
        if (!$q['f'][$sub]) unset($q['f'][$sub]);
        if (empty($q['f'])) unset($q['f']);
    } elseif ($val !== null) {
        $q[$key] = array_values(array_diff($q[$key] ?? [], [$val]));
        if (!$q[$key]) unset($q[$key]);
    } else {
        unset($q[$key]);
    }
    return '?' . http_build_query($q);
};
$active = [];
foreach ($f['brand'] as $b) $active[] = [$b, $without('brand', null, $b)];
foreach ($f['f'] as $k => $vals) foreach ($vals as $v) $active[] = [$k . ': ' . $v, $without('f', $k, $v)];
if ($f['min'] !== null) $active[] = ['From ' . format_kes($f['min']), $without('min')];
if ($f['max'] !== null) $active[] = ['Up to ' . format_kes($f['max']), $without('max')];
if ($f['in_stock']) $active[] = ['In stock only', $without('in_stock')];
$sorts = ['popular' => 'Popularity', 'newest' => 'Newest arrivals', 'name' => 'Name (A–Z)'] + ($hasPrices ? ['price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low'] : []);
$deptLink = fn ($c) => $c['slug'] === 'gaming' ? '/gaming' : '/category/' . $c['slug'];
?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>

  <?php if ($category && $f['q'] === '' && $result['page'] === 1):
      $bannerImg = $category['image_path'] ?? null;
      if (!$bannerImg && $dept) { $bannerImg = $dept['image_path'] ?? null; }
      $deptSlug = $dept['slug'] ?? $category['slug']; ?>
    <section class="cat-banner cb-<?= e($deptSlug) ?>" aria-label="<?= e($title) ?>">
      <div class="cat-banner-copy">
        <?php if ($dept && $dept['id'] !== $category['id']): ?><p class="cat-banner-eyebrow"><?= e($dept['name']) ?></p><?php endif; ?>
        <p class="cat-banner-title"><?= e($title) ?></p>
        <?php if ($intro): ?><p class="cat-banner-intro"><?= e($intro) ?></p><?php endif; ?>
        <p class="cat-banner-meta"><?= (int) $result['total'] ?> products · Order online, pay on collection or delivery</p>
      </div>
      <?php if ($bannerImg): ?><img class="cat-banner-img" src="/<?= e($bannerImg) ?>" alt="" width="400" height="400"><?php endif; ?>
    </section>
  <?php endif; ?>

  <?php if ($subcats): ?>
    <section class="subcat-strip" aria-label="<?= e($title) ?> categories">
      <ul>
        <?php foreach ($subcats as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"><span class="cat-ic"><?php if (!empty($c['image_path'])): ?><img src="/<?= e($c['image_path']) ?>" alt="" width="96" height="96" loading="lazy"><?php else: ?><?= icon($c['icon'] ?: ($category['icon'] ?? 'grid'), 30) ?><?php endif; ?></span><span><?= e($c['name']) ?></span><small><?= (int) $c['product_count'] ?> items</small></a></li><?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>

  <?php if (!empty($topPicks)): ?>
    <?= \App\Core\View::partial('partials/rail', ['title' => 'Top picks | ' . $title, 'sub' => 'Popular choices in this category', 'items' => $topPicks, 'link' => null, 'theme' => 'deal', 'wish' => $wish]) ?>
  <?php endif; ?>

  <div class="listing">
    <aside class="filters" id="filters" aria-label="Filters">
      <form method="get" action="<?= e($path) ?>" data-filters>
        <div class="filters-head"><h2>Filters</h2><button class="icon-btn filters-close" type="button" aria-label="Close filters"><?= icon('close', 20) ?></button></div>
        <?php if ($f['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($f['q']) ?>"><?php endif; ?>
        <?php if ($f['sort'] !== 'popular'): ?><input type="hidden" name="sort" value="<?= e($f['sort']) ?>"><?php endif; ?>

        <div class="fbox">
          <h3>Category</h3>
          <ul class="fcats">
            <?php if ($category && $dept && $dept['id'] !== $category['id']): ?>
              <li><a href="<?= e($deptLink($dept)) ?>"><?= icon('chevron-left', 14) ?> <?= e($dept['name']) ?></a></li>
              <?php foreach ($siblings as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"<?= $c['id'] === $category['id'] ? ' aria-current="page"' : '' ?>><?= e($c['name']) ?></a></li><?php endforeach; ?>
            <?php elseif ($category): ?>
              <?php foreach ($subcats as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"><?= e($c['name']) ?> <small><?= (int) $c['product_count'] ?></small></a></li><?php endforeach; ?>
            <?php else: ?>
              <?php foreach ($tree as $d): ?><li><a href="<?= e($deptLink($d)) ?>"><?= e($d['name']) ?> <small><?= (int) $d['product_count'] ?></small></a></li><?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </div>

        <?php if ($facets['brands']): ?>
        <fieldset class="fbox" data-collapse>
          <legend>Brand</legend>
          <div class="fopts">
            <?php foreach ($facets['brands'] as $b => $n): ?>
              <label class="check"><input type="checkbox" name="brand[]" value="<?= e($b) ?>"<?= in_array($b, $f['brand'], true) ? ' checked' : '' ?>> <?= e($b) ?> <small>(<?= (int) $n ?>)</small></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <?php endif; ?>

        <?php foreach ($facets['specs'] as $key => $vals): ?>
        <fieldset class="fbox" data-collapse>
          <legend><?= e($key) ?></legend>
          <div class="fopts">
            <?php foreach ($vals as $v => $n): ?>
              <label class="check"><input type="checkbox" name="f[<?= e($key) ?>][]" value="<?= e($v) ?>"<?= in_array((string) $v, $f['f'][$key] ?? [], true) ? ' checked' : '' ?>> <?= e($v) ?> <small>(<?= (int) $n ?>)</small></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <?php endforeach; ?>

        <?php if ($hasPrices && $facets['price_max']): ?>
        <fieldset class="fbox">
          <legend>Price (KSh)</legend>
          <ul class="price-bands">
            <?php foreach ($priceBands as [$lo, $hi, $label]): $bq = $query; unset($bq['min'], $bq['max'], $bq['page']); if ($lo !== null) $bq['min'] = $lo; if ($hi !== null) $bq['max'] = $hi;
              $on = $f['min'] == $lo && $f['max'] == $hi; ?>
              <li><a href="<?= e($path . '?' . http_build_query($bq)) ?>"<?= $on ? ' aria-current="true"' : '' ?>><?= e($label) ?></a></li>
            <?php endforeach; ?>
          </ul>
          <div class="price-row">
            <label><span class="sr-only">Minimum price</span><input type="number" name="min" min="0" step="100" inputmode="numeric" placeholder="<?= (int) $facets['price_min'] ?>" value="<?= $f['min'] !== null ? (int) $f['min'] : '' ?>"></label>
            <span>–</span>
            <label><span class="sr-only">Maximum price</span><input type="number" name="max" min="0" step="100" inputmode="numeric" placeholder="<?= (int) $facets['price_max'] ?>" value="<?= $f['max'] !== null ? (int) $f['max'] : '' ?>"></label>
          </div>
        </fieldset>
        <?php endif; ?>

        <fieldset class="fbox">
          <legend>Availability</legend>
          <label class="check"><input type="checkbox" name="in_stock" value="1"<?= $f['in_stock'] ? ' checked' : '' ?>> In stock at the shop</label>
        </fieldset>
        <div class="filters-foot">
          <button class="btn btn-primary btn-block" type="submit">Apply filters</button>
          <?php if ($active): ?><a class="btn btn-ghost btn-block" href="<?= e($path . ($f['q'] !== '' ? '?q=' . rawurlencode($f['q']) : '')) ?>">Clear all</a><?php endif; ?>
        </div>
      </form>
    </aside>

    <section class="results" aria-labelledby="res-h">
      <header class="results-head">
        <div>
          <h1 id="res-h"><?= $f['q'] !== '' ? 'Results for “' . e($f['q']) . '”' : e($title) ?></h1>
          <p class="muted">(<?= number_format($result['total']) ?> product<?= $result['total'] === 1 ? '' : 's' ?> found)</p>
        </div>
        <form class="sort" method="get" action="<?= e($path) ?>" data-autosubmit>
          <?php foreach ($query as $k => $v): if ($k === 'sort') continue; ?>
            <?php if (is_array($v)): foreach ($v as $kk => $vv): if (is_array($vv)): foreach ($vv as $x): ?>
              <input type="hidden" name="<?= e($k) ?>[<?= e($kk) ?>][]" value="<?= e($x) ?>">
            <?php endforeach; else: ?>
              <input type="hidden" name="<?= e($k) ?>[]" value="<?= e($vv) ?>">
            <?php endif; endforeach; else: ?>
              <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
          <?php endif; endforeach; ?>
          <label for="sort">Sort by:</label>
          <select id="sort" name="sort"><?php foreach ($sorts as $k => $label): ?><option value="<?= e($k) ?>"<?= $f['sort'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select>
          <noscript><button class="btn btn-ghost btn-sm" type="submit">Sort</button></noscript>
        </form>
        <button class="btn btn-ghost btn-sm filters-open" type="button" aria-controls="filters"><?= icon('filter', 16) ?> Filters<?= $active ? ' (' . count($active) . ')' : '' ?></button>
      </header>

      <?php if ($intro && $result['page'] === 1 && $f['q'] === '' && !$category): ?><p class="results-intro"><?= e($intro) ?></p><?php endif; ?>
      <?php if ($relatedCats): ?>
        <p class="related-cats">Related categories: <?php foreach ($relatedCats as $c): ?><a href="<?= e($deptLink($c)) ?>"><?= e($c['name']) ?></a><?php endforeach; ?></p>
      <?php endif; ?>
      <?php if ($active): ?>
        <ul class="chips" aria-label="Active filters"><?php foreach ($active as [$label, $href]): ?><li><a href="<?= e($path . $href) ?>"><?= e($label) ?> <?= icon('close', 12) ?><span class="sr-only"> remove filter</span></a></li><?php endforeach; ?></ul>
      <?php endif; ?>
      <?php if ($promotions): ?>
        <div class="promo-note"><?= icon('bolt', 18) ?> <?php foreach ($promotions as $pr): ?><strong><?= e($pr['title']) ?></strong><?= $pr['ends_at'] ? ' — ends ' . e(date('j M Y', strtotime($pr['ends_at']))) : '' ?> <?php endforeach; ?></div>
      <?php endif; ?>

      <?php if ($path === '/deals' && ($season = \App\Repositories\Banners::season())): ?><?= \App\Core\View::partial('partials/ad', ['b' => $season, 'as' => 'season']) ?><?php endif; ?>
      <?php if ($items): ?>
        <div class="grid-p">
          <?php foreach ($items as $p): ?><?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish]) ?><?php endforeach; ?>
        </div>
        <?= \App\Core\View::partial('partials/pagination', ['page' => $result['page'], 'pages' => $result['pages'], 'base' => $path, 'query' => $query]) ?>
      <?php else: ?>
        <div class="empty">
          <?= icon('search', 40) ?>
          <h2>No products match<?= $f['q'] !== '' ? ' “' . e($f['q']) . '”' : ' these filters' ?></h2>
          <p class="muted">Check the spelling, try fewer filters or a more general word. We can also source items that are not listed.</p>
          <p><a class="btn btn-primary" href="/contact?type=availability">Ask us to source it</a> <a class="btn btn-ghost" href="/categories">Browse categories</a></p>
        </div>
        <?php if ($f['q'] !== ''): ?>
          <div class="try-searches"><span>Popular searches:</span>
            <?php foreach (['laptop', 'iphone', 'samsung', 'playstation', 'router', 'printer', 'ssd', 'headphones'] as $s): ?><a href="/shop?q=<?= e($s) ?>"><?= e($s) ?></a><?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($fallback)): ?><?= \App\Core\View::partial('partials/rail', ['title' => 'You might like these instead', 'items' => $fallback, 'link' => '/shop', 'theme' => 'plain', 'wish' => $wish]) ?><?php endif; ?>
      <?php endif; ?>
      <?php
      // Adverts after the results: the matching product advert, then other departments.
      $adFor = \App\Repositories\Banners::chain($category['slug'] ?? null);
      $pAd = $adFor ? \App\Repositories\Banners::productAd($adFor) : null;
      $pAds = $pAd ? [$pAd] : ($adFor ? [] : array_slice(\App\Repositories\Banners::productAds(), 0, 2));
      ?>
      <?php if ($pAds): ?><div class="<?= count($pAds) > 1 ? 'ad-prods' : '' ?> ad-after"><?php foreach ($pAds as $x): ?><?= \App\Core\View::partial('partials/ad', ['b' => $x, 'as' => 'product']) ?><?php endforeach; ?></div><?php endif; ?>
      <section class="ad-cats ad-after" aria-labelledby="more-dept-h">
        <header class="ad-cats-head"><h2 id="more-dept-h"><?= $category ? 'Explore More Departments' : 'Shop By Department' ?></h2></header>
        <div class="ad-cats-grid ad-cats-3"><?php foreach (\App\Repositories\Banners::categoryAds($deptSlug ?? null, 6) as $c): ?><?= \App\Core\View::partial('partials/ad', ['b' => $c, 'as' => 'category']) ?><?php endforeach; ?></div>
      </section>
    </section>
  </div>
</div>
