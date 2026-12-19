<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\DB;
use App\Core\Router;
use App\Core\Settings;
use App\Core\View;
use App\Repositories\Catalog;
use App\Repositories\Products;

final class StoreController
{
    public function home(): void
    {
        // Homepage = a curated slice of the catalogue (Jumia-style): one deals block, then departments.
        // Every product appears at most once on the page; the full range stays on category/search pages.
        $shown = [];
        $fresh = function (array $rows, int $n, int $maxPerCat = 99) use (&$shown): array {
            $out = [];
            $perCat = [];
            foreach ($rows as $p) {
                $id = (int) $p['id'];
                $k = (int) ($p['category_id'] ?? 0);
                if (in_array($id, $shown, true) || ($perCat[$k] ?? 0) >= $maxPerCat) {
                    continue;
                }
                $perCat[$k] = ($perCat[$k] ?? 0) + 1;
                $out[] = $p;
                $shown[] = $id;
                if (count($out) >= $n) {
                    break;
                }
            }
            return $out;
        };
        $ids = function (string ...$slugs): array {
            $out = [];
            foreach ($slugs as $slug) {
                if ($c = Catalog::category($slug)) {
                    $out = array_merge($out, Catalog::idsWithChildren($c['id']));
                }
            }
            return $out;
        };
        $pool = fn (array $slugs, int $n = 40) => Products::rail(['categories' => $ids(...$slugs), 'priced' => true], $n);
        $phoneIds = $ids('phones-tablets');

        // Deals: genuine promotions only (Admin → Promotions); otherwise the staff's featured picks.
        $flashPromo = null;
        foreach (Catalog::activePromotions() as $pr) {
            if ($pr['ends_at']) {
                $flashPromo = $pr;
                break;
            }
        }
        $dealRows = array_values(array_filter(Products::rail(['flag' => 'offers', 'priced' => true], 60), 'deal_info'));
        usort($dealRows, fn ($a, $b) => deal_info($b)['off'] <=> deal_info($a)['off']);
        $phonesInDeals = 0;
        $dealRows = array_values(array_filter($dealRows, function ($p) use ($phoneIds, &$phonesInDeals) {
            if (in_array((int) $p['category_id'], $phoneIds, true)) {
                return ++$phonesInDeals <= 2; // phones are one department among many
            }
            return true;
        }));
        $deals = $fresh($dealRows, 12);
        $dealsAreReal = (bool) $deals;
        if (!$deals) {
            $featured = array_values(array_filter(Products::rail(['flag' => 'featured', 'priced' => true], 40), fn ($p) => !in_array((int) $p['category_id'], $phoneIds, true)));
            $deals = $fresh($featured, 12, 2);
        }

        $gamingSet = $fresh(Products::rail(['categories' => $ids('consoles', 'controllers-console-accessories', 'gaming-laptops', 'gaming-headsets', 'vr-headsets', 'gaming-monitors'), 'priced' => true], 40), 7, 2);
        $depts = [
            'computers' => $fresh($pool(['laptops', 'business-laptops', 'macbooks', 'desktops-workstations', 'all-in-one-mini-pcs', 'chromebooks']), 10, 2),
            'phones' => $fresh($pool(['smartphones', 'iphones', 'tablets']), 6, 2),
            'tvs' => $fresh($pool(['televisions', 'tft-led-screens', 'portable-monitors', 'projectors']), 10, 3),
            'car' => $fresh($pool(['car-electronics']), 6, 2),
            'audio' => $fresh($pool(['headphones', 'earbuds-audio', 'speakers-soundbars', 'keyboards-mice', 'cables-adapters-hubs', 'smartwatches-wearables']), 12, 2),
        ];
        $tabs = [];
        foreach ([['networking', 'Networking'], ['cctv-security', 'CCTV & Security'], ['printers-office', 'Printers & Office'], ['ups-power', 'Power & UPS']] as [$slug, $label]) {
            $items = $fresh($pool([$slug]), 6, 2);
            if (count($items) >= 4) {
                $tabs[] = ['slug' => $slug, 'label' => $label, 'items' => $items];
            }
        }
        // Category tiles: departments without their own image borrow a product photo from inside the department.
        $catThumbs = [];
        foreach (Catalog::tree() as $d) {
            if (empty($d['image_path'])) {
                $p = Products::rail(['categories' => Catalog::idsWithChildren($d['id']), 'priced' => true], 1)[0] ?? null;
                if ($p && !empty($p['thumb'])) {
                    $catThumbs[$d['slug']] = $p['thumb'];
                }
            }
        }
        $newest = Products::rail(['flag' => 'new', 'sort' => 'newest', 'priced' => true], 40);
        $newThumb = null;
        foreach ($newest as $p) {
            if (!empty($p['thumb']) && str_starts_with((string) $p['thumb'], 'uploads/')) {
                $newThumb = $p['thumb'];
                break;
            }
        }
        // Hero: drop the two phone-only campaigns so phones don't dominate the first screen.
        $hero = array_values(array_filter(\App\Repositories\Banners::hero(), fn ($b) => !in_array($b['key'] ?? '', ['h-phone', 'h-latest'], true)));

        View::render('pages/home', [
            'meta' => [
                'title' => Settings::public('seo_home_title') ?: (brand_name() . ' Kenya — Laptops, Gaming, Phones, Networking & Electronics'),
                'description' => Settings::public('seo_home_description') ?: 'Shop laptops, gaming consoles and accessories, phones, networking, printers, CCTV, monitors and more from AutoCom, Highway Towers, Nakuru.',
                'canonical' => '/',
            ],
            'tree' => Catalog::tree(),
            'catThumbs' => $catThumbs,
            'newThumb' => $newThumb ?? ($newest[0]['thumb'] ?? null),
            'heroAds' => $hero,
            'flashPromo' => $dealsAreReal ? $flashPromo : null,
            'deals' => $deals,
            'dealsAreReal' => $dealsAreReal,
            'gamingSet' => $gamingSet,
            'depts' => $depts,
            'tabs' => $tabs,
            'brands' => array_slice(Products::brands(), 0, 12),
            'recent' => Products::byIdsOrdered(array_slice($_SESSION['recent'] ?? [], 0, 12)),
            'shopPhoto' => DB::one("SELECT image_path, image_alt FROM hero_slides WHERE image_alt LIKE '%AutoCom shop%' AND image_path IS NOT NULL ORDER BY sort_order LIMIT 1"),
        ]);
    }

    /** Every brand in the catalogue, A–Z (linked from the homepage brand strip and the footer). */
    public function brands(): void
    {
        $all = Products::brands();
        usort($all, fn ($a, $b) => strnatcasecmp($a['brand'], $b['brand']));
        View::render('pages/brands', [
            'meta' => ['title' => 'All brands | ' . brand_name(), 'description' => 'Browse every brand sold by ' . brand_name() . ', A to Z.', 'canonical' => '/brands'],
            'brands' => $all,
            'breadcrumbs' => [['Home', '/'], ['Brands', null]],
        ]);
    }

    public function allCategories(): void
    {
        View::render('pages/categories', [
            'meta' => ['title' => 'All categories | ' . brand_name(), 'description' => 'Browse every department in the ' . brand_name() . ' technology marketplace.', 'canonical' => '/categories'],
            'tree' => Catalog::tree(),
            'breadcrumbs' => [['Home', '/'], ['All categories', null]],
        ]);
    }

    public function shop(): void
    {
        $q = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 80);
        $this->listing(null, $q !== '' ? 'Search results' : 'All products', $q !== '' ? '' : 'Every product in the AutoCom marketplace.', '/shop');
    }

    public function category(string $slug): void
    {
        $cat = Catalog::category($slug);
        if (!$cat) {
            Router::notFound();
        }
        $this->listing($cat, $cat['name'], $cat['description'] ?: ('Shop ' . $cat['name'] . ' at ' . brand_name() . '.'), '/category/' . $cat['slug']);
    }

    public function newArrivals(): void
    {
        $this->listing(null, 'New arrivals', 'The latest additions to the catalogue.', '/new-arrivals', 'new');
    }

    public function deals(): void
    {
        $promos = Catalog::activePromotions();
        if ($promos) {
            $this->listing(null, 'Deals & offers', 'Current approved promotions.', '/deals', 'offers', $promos);
            return;
        }
        $this->listing(null, 'Featured picks', 'No time-limited offers are running right now. These are our featured picks — ask us for today’s best price.', '/deals', 'featured');
    }

    public function offers(): void
    {
        redirect('/deals', 301);
    }

    public function gaming(): void
    {
        $g = Catalog::category('gaming');
        if (!$g) {
            Router::notFound();
        }
        $children = Catalog::children($g['id']);
        $rails = [];
        foreach ($children as $c) {
            $items = Products::rail(['categories' => [$c['id']]], 12);
            if ($items) {
                $rails[] = [$c, $items];
            }
        }
        $gpu = Catalog::category('graphics-cards');
        View::render('pages/gaming', [
            'meta' => ['title' => 'Gaming — Consoles, Gaming Laptops, PCs & Accessories | ' . brand_name(), 'description' => 'PS5, Xbox, Nintendo Switch 2, RTX gaming laptops, monitors, keyboards, mice, headsets, VR and streaming gear.', 'canonical' => '/gaming'],
            'g' => $g,
            'children' => $children,
            'rails' => $rails,
            'featured' => Products::rail(['categories' => Catalog::idsWithChildren($g['id']), 'flag' => 'featured'], 12),
            'gpus' => $gpu ? Products::rail(['categories' => [$gpu['id']]], 8) : [],
            'brands' => array_slice(Products::brands(Catalog::idsWithChildren($g['id'])), 0, 16),
            'strips' => array_values(array_filter(Catalog::heroSlides('strip', 6), fn ($s) => ($s['theme'] ?? '') === 'gaming')),
            'breadcrumbs' => [['Home', '/'], ['Gaming', null]],
        ]);
    }

    private function listing(?array $cat, string $title, string $intro, string $path, ?string $flag = null, array $promotions = []): void
    {
        $q = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 80);
        $sort = in_array($_GET['sort'] ?? '', ['popular', 'newest', 'name', 'price_asc', 'price_desc', 'discount'], true) ? $_GET['sort'] : 'popular';
        $onOffer = ($_GET['on_offer'] ?? '') === '1';
        $brands = array_slice(array_values(array_filter(array_map(fn ($b) => mb_substr(trim((string) $b), 0, 100), (array) ($_GET['brand'] ?? [])))), 0, 20);
        $specSel = [];
        foreach ((array) ($_GET['f'] ?? []) as $k => $vals) {
            $vals = array_slice(array_values(array_filter(array_map(fn ($v) => mb_substr((string) $v, 0, 60), (array) $vals))), 0, 20);
            if ($vals) {
                $specSel[mb_substr((string) $k, 0, 40)] = $vals;
            }
        }
        $min = isset($_GET['min']) && is_numeric($_GET['min']) ? (float) $_GET['min'] : null;
        $max = isset($_GET['max']) && is_numeric($_GET['max']) ? (float) $_GET['max'] : null;
        $inStock = ($_GET['in_stock'] ?? '') === '1';

        $catIds = $cat ? Catalog::idsWithChildren($cat['id']) : null;
        $dept = $cat ? (Catalog::parentOf($cat) ?: $cat) : null;
        $facetKeys = $dept && $dept['filter_keys'] ? array_values(array_filter(array_map('trim', explode(',', $dept['filter_keys'])))) : [];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = Products::listing(['q' => $q, 'categories' => $catIds, 'flag' => $flag, 'brands' => $brands, 'specs' => $specSel,
            'min' => $min, 'max' => $max, 'in_stock' => $inStock, 'on_offer' => $onOffer, 'sort' => $sort], $page, Products::PER_PAGE, $facetKeys);

        // Category suggestions for a search ("Related categories").
        $relatedCats = [];
        if ($q !== '' && !$cat) {
            foreach (Catalog::all() as $c) {
                if ($c['product_count'] && (stripos($c['name'], $q) !== false || stripos($q, rtrim($c['name'], 's')) !== false)) {
                    $relatedCats[] = $c;
                }
            }
        }

        $crumbs = [['Home', '/']];
        if ($cat) {
            if ($parent = Catalog::parentOf($cat)) {
                $crumbs[] = [$parent['name'], $parent['slug'] === 'gaming' ? '/gaming' : '/category/' . $parent['slug']];
            }
            $crumbs[] = [$cat['name'], null];
        } elseif ($q !== '') {
            $crumbs[] = ['Search: “' . $q . '”', null];
        } else {
            $crumbs[] = [$title, null];
        }

        $metaTitle = $q !== '' ? "“{$q}” — search results" : (($cat['seo_title'] ?? null) ?: $title);
        View::render('pages/listing', [
            'meta' => [
                'title' => $metaTitle . ' | ' . brand_name(),
                'description' => excerpt(($cat['seo_description'] ?? null) ?: ($intro ?: "Shop $title at " . brand_name() . '.'), 155),
                'canonical' => $path . ($result['page'] > 1 ? '?page=' . $result['page'] : ''),
                'noindex' => $q !== '' || $brands || $specSel || $min !== null || $max !== null || $inStock || $onOffer,
            ],
            'title' => $title,
            'intro' => $intro,
            'path' => $path,
            'category' => $cat,
            'dept' => $dept,
            'subcats' => $cat ? Catalog::children($cat['id']) : [],
            'siblings' => $cat && $cat['parent_id'] ? Catalog::children($cat['parent_id']) : [],
            'tree' => Catalog::tree(),
            'result' => $result,
            'filters' => ['q' => $q, 'sort' => $sort, 'brand' => $brands, 'f' => $specSel, 'min' => $min, 'max' => $max, 'in_stock' => $inStock ? '1' : null, 'on_offer' => $onOffer ? '1' : null],
            'hasPrices' => Products::hasPrices(),
            'promotions' => $promotions,
            'relatedCats' => array_slice($relatedCats, 0, 6),
            'breadcrumbs' => $crumbs,
            // Jumia-style "Top picks" rail above the grid on a clean first page of a category.
            'topPicks' => ($cat && $q === '' && $result['page'] === 1 && !$brands && !$specSel && $min === null && $max === null && !$inStock && !$onOffer && $result['total'] > 12)
                ? Products::rail(['categories' => $catIds, 'priced' => true], 12) : [],
            // Something to shop when a search or filter finds nothing.
            'fallback' => $result['total'] === 0 ? Products::rail(['priced' => true, 'flag' => 'featured'], 12) : [],
            'priceBands' => [[null, 20000, 'Under KSh 20,000'], [20000, 50000, 'KSh 20,000 – 50,000'], [50000, 100000, 'KSh 50,000 – 100,000'], [100000, null, 'Over KSh 100,000']],
        ]);
    }

    public function product(string $slug): void
    {
        $p = Products::findPublic($slug);
        if (!$p) {
            Router::notFound();
        }
        $recent = array_values(array_diff($_SESSION['recent'] ?? [], [(int) $p['id']]));
        array_unshift($recent, (int) $p['id']);
        $_SESSION['recent'] = array_slice($recent, 0, 20);

        $images = Products::images((int) $p['id']);
        $cat = Catalog::find($p['category_id'] ? (int) $p['category_id'] : null);
        $parent = $cat ? Catalog::parentOf($cat) : null;
        $crumbs = [['Home', '/']];
        if ($parent) {
            $crumbs[] = [$parent['name'], $parent['slug'] === 'gaming' ? '/gaming' : '/category/' . $parent['slug']];
        }
        if ($cat) {
            $crumbs[] = [$cat['name'], '/category/' . $cat['slug']];
        }
        $crumbs[] = [$p['name'], null];
        View::render('pages/product', [
            'meta' => [
                'title' => ($p['seo_title'] ?: $p['name']) . ' | ' . brand_name(),
                'description' => $p['seo_description'] ?: excerpt($p['short_description'] ?: $p['description'], 155),
                'canonical' => '/product/' . $p['slug'],
                'image' => $images[0]['path_large'] ?? null,
                'type' => 'product',
            ],
            'p' => $p,
            'images' => $images,
            'specs' => parse_specs($p['specs']),
            'rails' => Products::pdpRails($p),
            'dept' => $parent ?: $cat,
            'recent' => Products::byIdsOrdered(array_slice($_SESSION['recent'], 1, 12)),
            'breadcrumbs' => $crumbs,
            'inWishlist' => in_array((int) $p['id'], \App\Core\Customer::wishlistIds(), true),
        ]);
    }

    /** JSON typeahead: products and categories. */
    public function suggest(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, max-age=60');
        $q = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 60);
        if (mb_strlen($q) < 2) {
            echo json_encode(['products' => [], 'categories' => []]);
            return;
        }
        $cats = [];
        foreach (Catalog::all() as $c) {
            if ($c['product_count'] && stripos($c['name'], $q) !== false) {
                $cats[] = ['name' => $c['name'], 'url' => $c['slug'] === 'gaming' ? '/gaming' : '/category/' . $c['slug'], 'count' => $c['product_count']];
            }
        }
        $prods = array_map(fn ($p) => [
            'name' => $p['name'], 'url' => '/product/' . $p['slug'], 'brand' => $p['brand'],
            'thumb' => $p['thumb'] ? '/' . $p['thumb'] : null, 'price' => ($sp = shown_price($p)) !== null ? format_kes($sp) : null,
            'category' => $p['category_name'],
        ], Products::suggest($q, 7));
        echo json_encode(['products' => $prods, 'categories' => array_slice($cats, 0, 4)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function about(): void
    {
        View::render('pages/about', [
            'meta' => ['title' => 'About ' . brand_name(), 'description' => 'About ' . brand_name() . ', our Nakuru shop, opening hours and what we do.', 'canonical' => '/about'],
            'breadcrumbs' => [['Home', '/'], ['About us', null]],
        ]);
    }

    /** Who took the photographs used in the site's banners and adverts. */
    public function credits(): void
    {
        View::render('pages/image-credits', [
            'meta' => ['title' => 'Image credits | ' . brand_name(), 'description' => 'Credits and licences for the photographs used in ' . brand_name() . ' banners.', 'canonical' => '/image-credits'],
            'credits' => require BASE_PATH . '/app/Banners/credits.php',
            'breadcrumbs' => [['Home', '/'], ['Image credits', null]],
        ]);
    }

    public function support(): void
    {
        View::render('pages/support', [
            'meta' => ['title' => 'Help Center & Support | ' . brand_name(), 'description' => 'How ordering works, delivery and collection, payment, warranty and repair requests at ' . brand_name() . '.', 'canonical' => '/support'],
            'breadcrumbs' => [['Home', '/'], ['Help Center', null]],
        ]);
    }

    public function privacy(): void
    {
        View::render('pages/privacy', [
            'meta' => ['title' => 'Privacy notice | ' . brand_name(), 'description' => 'How ' . brand_name() . ' handles the personal information you share with us.', 'canonical' => '/privacy'],
            'breadcrumbs' => [['Home', '/'], ['Privacy notice', null]],
        ]);
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        if (!is_prod() || \App\Core\Env::get('SITE_INDEXABLE') !== '1') {
            echo "User-agent: *\nDisallow: /\n";
            return;
        }
        echo "User-agent: *\nDisallow: /admin\nDisallow: /account\nDisallow: /cart\nDisallow: /checkout\nDisallow: /quote\nDisallow: /api/\nDisallow: /*?q=\n\nSitemap: " . base_url('sitemap.xml') . "\n";
    }

    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $urls = [['/', null], ['/categories', null], ['/gaming', null], ['/deals', null], ['/new-arrivals', null], ['/shop', null], ['/about', null], ['/contact', null], ['/support', null], ['/privacy', null]];
        foreach (Catalog::categories() as $c) {
            if ($c['product_count']) {
                $urls[] = ['/category/' . $c['slug'], $c['updated_at']];
            }
        }
        foreach (DB::all('SELECT p.slug, p.updated_at FROM products p WHERE ' . Products::visibleWhere() . ' ORDER BY p.updated_at DESC LIMIT 5000') as $p) {
            $urls[] = ['/product/' . $p['slug'], $p['updated_at']];
        }
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$u, $mod]) {
            echo '  <url><loc>' . e(base_url($u)) . '</loc>' . ($mod ? '<lastmod>' . e(date('Y-m-d', strtotime($mod))) . '</lastmod>' : '') . "</url>\n";
        }
        echo "</urlset>\n";
    }
}
