<?php
$wish = \App\Core\Customer::wishlistIds();
$items = $result['items'];
$facets = $result['facets'];
$f = $filters;
$query = array_filter(['q' => $f['q'] ?: null, 'sort' => $f['sort'] !== 'popular' ? $f['sort'] : null, 'brand' => $f['brand'] ?: null, 'f' => $f['f'] ?: null,
    'min' => $f['min'], 'max' => $f['max'], 'in_stock' => $f['in_stock'], 'on_offer' => $f['on_offer'] ?? null,
    'disc' => $f['disc'] ?? null, 'rating' => $f['rating'] ?? null, 'grade' => ($f['grade'] ?? []) ?: null, 'warranty' => $f['warranty'] ?? null], fn ($v) => $v !== null);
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
if (!empty($f['on_offer'])) $active[] = ['On offer', $without('on_offer')];
if (!empty($f['disc'])) $active[] = [$f['disc'] . '% off or more', $without('disc')];
if (!empty($f['rating'])) $active[] = [$f['rating'] . '★ & up', $without('rating')];
foreach ($f['grade'] ?? [] as $g) $active[] = ['Condition: ' . $g, $without('grade', null, $g)];
if (!empty($f['warranty'])) $active[] = ['With warranty', $without('warranty')];
$theme = $theme ?? 'deals';
$sorts = ['popular' => 'Recommended', 'newest' => 'Newest arrivals', 'name' => 'Name (A–Z)'] + ($hasPrices ? ['price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low'] : []) + (($result['offers'] ?? 0) > 0 || $f['sort'] === 'discount' ? ['discount' => 'Biggest discount'] : []);
$deptLink = fn ($c) => $c['slug'] === 'gaming' ? '/gaming' : '/category/' . $c['slug'];
// v6 advertising placements: a department campaign above the results, a sticky skyscraper under the
// filters and one advert tile inside the grid. All link to real departments/products.
$deptKey = $dept['slug'] ?? null;
$catKey = $category['slug'] ?? null;
$cmpMap = ['streaming-devices' => 'glass-tv-stream', 'controllers-console-accessories' => 'angle-gaming', 'consoles' => 'cinematic-gaming',
    'car-electronics' => 'road-car', 'phones-tablets' => 'trails-phones', 'monitors-displays' => 'wall-tv', 'audio-entertainment' => 'wave-audio',
    'smart-home' => 'room-smart', 'accessories-peripherals' => 'float-desk', 'computing' => 'cover-laptops', 'gaming' => 'bigtype-play'];
$cleanFirst = $category && $f['q'] === '' && $result['page'] === 1 && !$active;
$campaignKey = $cleanFirst ? ($cmpMap[$catKey] ?? $cmpMap[$deptKey] ?? null) : null;
$railAd = $deptKey ? \App\Repositories\Banners::categoryAd($deptKey) : (\App\Repositories\Banners::categoryAds(null, 1)[0] ?? null);
$insertAd = \App\Repositories\Banners::categoryAds($deptKey, 1)[0] ?? null;
$cardStyle = 'std'; // one card design site-wide
?>
<div class="wrap">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>

  <header class="lt-head">
    <h1 id="res-h"><?= $f['q'] !== '' ? 'Results for “' . e($f['q']) . '”' : e($title) ?></h1>
    <span class="lt-count"><?= number_format($result['total']) ?> product<?= $result['total'] === 1 ? '' : 's' ?></span>
  </header>

  <?php if (!empty($refurbKey)): $rc = refurb_collection_info($refurbKey); ?>
    <section class="ru-hero ru-<?= e($refurbKey) ?>" aria-label="Refurbished Universe">
      <div><p class="ru-kicker"><?= icon('recycle', 16) ?> Refurbished Universe</p><p class="ru-text"><?= e($rc['text']) ?> Every listing states its condition grade.</p></div>
      <nav class="ru-switch" aria-label="Refurbished collections"><a href="/refurbished/all"<?= $refurbKey === 'all' ? ' aria-current="page"' : '' ?>>All refurbished</a><?php foreach (refurb_collections() as $k => $x): ?><a href="/refurbished/<?= e($k) ?>"<?= $k === $refurbKey ? ' aria-current="page"' : '' ?>><?= e($x['short']) ?></a><?php endforeach; ?></nav>
    </section>
    <?= \App\Core\View::partial('partials/grade-help') ?>
  <?php endif; ?>

  <?php if ($campaignKey): ?><?= \App\Core\View::partial('partials/campaign', ['c' => \App\Repositories\Campaigns::get($campaignKey)]) ?><?php endif; ?>

  <?php if (!empty($topDeals)): ?><?= \App\Core\View::partial('partials/dept-deals', ['items' => $topDeals, 'title' => 'Top Deals | ' . $title, 'link' => $path . '?on_offer=1&sort=discount', 'theme' => $theme, 'wish' => $wish]) ?><?php endif; ?>
  <?php if (!empty($shortcuts)): ?><?= \App\Core\View::partial('partials/shortcuts', ['items' => $shortcuts, 'current' => $category['id'] ?? null, 'theme' => $theme, 'label' => ($dept['name'] ?? $title) . ' categories']) ?><?php endif; ?>
  <?php if (!empty($brandStrip)): ?><?= \App\Core\View::partial('partials/brand-strip', ['brands' => $brandStrip, 'path' => $path, 'theme' => $theme]) ?><?php endif; ?>
  <?php if (!empty($refurb)): ?><?= \App\Core\View::partial('partials/refurb-section', ['b' => $refurb, 'wish' => $wish]) ?><?php endif; ?>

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
              <?php foreach ($subcats as $c): ?><li><a href="/category/<?= e($c['slug']) ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?>
            <?php elseif (!empty($refurbKey)): ?>
              <li><a href="/refurbished"><?= icon('chevron-left', 14) ?> Refurbished Universe</a></li>
              <li><a href="/refurbished/all"<?= $refurbKey === 'all' ? ' aria-current="page"' : '' ?>>All refurbished</a></li>
              <?php foreach (refurb_collections() as $k => $x): ?><li><a href="/refurbished/<?= e($k) ?>"<?= $k === $refurbKey ? ' aria-current="page"' : '' ?>><?= e($x['label']) ?></a></li><?php endforeach; ?>
            <?php else: ?>
              <?php foreach ($tree as $d): ?><li><a href="<?= e($deptLink($d)) ?>"><?= e($d['name']) ?></a></li><?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </div>

        <?php if ($facets['brands']): ?>
        <fieldset class="fbox" data-collapse>
          <legend>Brand</legend>
          <?php if (count($facets['brands']) > 6): ?><input class="fsearch" type="search" placeholder="Search brands" aria-label="Search brands" data-brand-search><?php endif; ?>
          <div class="fopts" data-brand-list>
            <?php foreach ($facets['brands'] as $b => $n): ?>
              <label class="check"><input type="checkbox" name="brand[]" value="<?= e($b) ?>"<?= in_array($b, $f['brand'], true) ? ' checked' : '' ?>> <?= e($b) ?></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <?php endif; ?>

        <?php foreach ($facets['specs'] as $key => $vals): ?>
        <fieldset class="fbox" data-collapse>
          <legend><?= e($key) ?></legend>
          <div class="fopts">
            <?php foreach ($vals as $v => $n): ?>
              <label class="check"><input type="checkbox" name="f[<?= e($key) ?>][]" value="<?= e($v) ?>"<?= in_array((string) $v, $f['f'][$key] ?? [], true) ? ' checked' : '' ?>> <?= e($v) ?></label>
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

        <?php if (!empty($refurbKey) || !empty($facets['grades'])): ?>
        <fieldset class="fbox" data-collapse>
          <legend>Condition grade</legend>
          <div class="fopts">
            <?php foreach (refurb_grades() as $g => $txt): $n = $facets['grades'][$g] ?? 0; ?>
              <label class="check" title="<?= e($txt) ?>"><input type="checkbox" name="grade[]" value="<?= e($g) ?>"<?= in_array($g, $f['grade'] ?? [], true) ? ' checked' : '' ?><?= $n || in_array($g, $f['grade'] ?? [], true) ? '' : ' disabled' ?>> <span class="grade grade-<?= e(strtolower($g)) ?>"><?= e($g) ?></span> <small class="muted">(<?= $n ?>)</small></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <?php endif; ?>

        <?php if (!empty($facets['disc']) || !empty($f['disc'])): ?>
        <fieldset class="fbox" data-collapse>
          <legend>Discount</legend>
          <div class="fopts">
            <?php foreach ($facets['disc'] as $d => $n): ?>
              <label class="check"><input type="radio" name="disc" value="<?= (int) $d ?>"<?= (int) ($f['disc'] ?? 0) === (int) $d ? ' checked' : '' ?>> <?= (int) $d ?>% or more <small class="muted">(<?= (int) $n ?>)</small></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <?php endif; ?>

        <?php if (!empty($facets['rating']) || !empty($f['rating'])): ?>
        <fieldset class="fbox" data-collapse>
          <legend>Customer rating</legend>
          <div class="fopts">
            <?php foreach ($facets['rating'] as $st => $n): ?>
              <label class="check"><input type="radio" name="rating" value="<?= (int) $st ?>"<?= (int) ($f['rating'] ?? 0) === (int) $st ? ' checked' : '' ?>> <span class="stars-txt" aria-hidden="true"><?= str_repeat('★', (int) $st) . str_repeat('☆', 5 - (int) $st) ?></span> & up <small class="muted">(<?= (int) $n ?>)</small></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <?php endif; ?>

        <?php if (!empty($facets['warranty']) || !empty($f['warranty'])): ?>
        <fieldset class="fbox">
          <legend>Warranty</legend>
          <label class="check"><input type="checkbox" name="warranty" value="1"<?= !empty($f['warranty']) ? ' checked' : '' ?>> With stated warranty <small class="muted">(<?= (int) $facets['warranty'] ?>)</small></label>
        </fieldset>
        <?php endif; ?>

        <fieldset class="fbox">
          <legend>Availability &amp; offers</legend>
          <label class="check"><input type="checkbox" name="in_stock" value="1"<?= $f['in_stock'] ? ' checked' : '' ?>> In stock at the shop</label>
          <?php if (($result['offers'] ?? 0) > 0 || !empty($f['on_offer'])): ?><label class="check"><input type="checkbox" name="on_offer" value="1"<?= !empty($f['on_offer']) ? ' checked' : '' ?>> On offer (price drop)</label><?php endif; ?>
        </fieldset>
        <div class="filters-foot">
          <button class="btn btn-primary btn-block" type="submit">Apply filters</button>
          <?php if ($active): ?><a class="btn btn-ghost btn-block" href="<?= e($path . ($f['q'] !== '' ? '?q=' . rawurlencode($f['q']) : '')) ?>">Clear all</a><?php endif; ?>
        </div>
      </form>
      <?php if ($railAd): $ra = $railAd['art'][0] ?? null; ?>
        <a class="ad-rail fx-corners tone-<?= e($railAd['tone']) ?>" href="<?= e($railAd['url']) ?>">
          <span class="ar-v" aria-hidden="true">AutoCom</span>
          <span class="ar-k"><?= e($railAd['text']) ?></span>
          <strong><?= e($railAd['title']) ?></strong>
          <?php if ($ra): ?><img src="/assets/banners/<?= e($ra[0]) ?>" alt="<?= e($ra[2]) ?>" width="300" height="300" loading="lazy"><?php endif; ?>
          <span class="ar-cta">Shop now <?= icon('arrow-right', 14) ?></span>
        </a>
      <?php endif; ?>
    </aside>

    <section class="results" aria-labelledby="res-h">
      <header class="results-head">
        <p class="res-count"><b><?= number_format($result['total']) ?></b> product<?= $result['total'] === 1 ? '' : 's' ?> found</p>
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
        <div class="view-toggle" role="group" aria-label="Layout"><button type="button" data-view="grid" aria-pressed="true" aria-label="Grid view"><?= icon('grid', 16) ?></button><button type="button" data-view="list" aria-pressed="false" aria-label="List view"><?= icon('list', 16) ?></button></div>
        <button class="btn btn-ghost btn-sm filters-open" type="button" aria-controls="filters"><?= icon('filter', 16) ?> Filters<?= $active ? ' (' . count($active) . ')' : '' ?></button>
      </header>

      <?php if ($intro && $result['page'] === 1 && $f['q'] === '' && !$category && empty($refurbKey)): ?><p class="results-intro"><?= e($intro) ?></p><?php endif; ?>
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
          <?php foreach ($items as $i => $p): ?>
            <?= \App\Core\View::partial('partials/product-card', ['p' => $p, 'wish' => $wish, 'style' => $cardStyle]) ?>
            <?php if ($i === 7 && count($items) > 11 && $insertAd): $ia = $insertAd['art'][0] ?? null; ?>
              <a class="grid-insert tone-<?= e($insertAd['tone']) ?> fx-sweep" href="<?= e($insertAd['url']) ?>">
                <span><strong><?= e($insertAd['title']) ?></strong><small><?= e($insertAd['text']) ?></small><span class="gi-cta">Explore <?= icon('arrow-right', 14) ?></span></span>
                <?php if ($ia): ?><img src="/assets/banners/<?= e($ia[0]) ?>" alt="<?= e($ia[2]) ?>" width="300" height="300" loading="lazy"><?php endif; ?>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <?= \App\Core\View::partial('partials/pagination', ['page' => $result['page'], 'pages' => $result['pages'], 'base' => $path, 'query' => $query]) ?>
      <?php elseif (!empty($refurbKey) && !$active): ?>
        <div class="empty ru-empty-page">
          <?= icon('recycle', 40) ?>
          <h2>Nothing listed in <?= e(refurb_collection_info($refurbKey)["label"]) ?> yet</h2>
          <p class="muted">Refurbished items appear here automatically as soon as our team lists them, each with its condition grade and the checks done on it.</p>
          <p><a class="btn btn-primary" href="/contact?type=availability">Ask for a refurbished unit</a> <a class="btn btn-ghost" href="/refurbished">Refurbished Universe</a></p>
        </div>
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
