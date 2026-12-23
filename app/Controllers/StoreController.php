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
        $active = Catalog::activePromotions();
        foreach ($active as $pr) { // a promotion marked Flash Sale first, else any promotion with an end time
            if (!empty($pr['is_flash']) && $pr['ends_at']) {
                $flashPromo = $pr;
                break;
            }
        }
        foreach ($flashPromo ? [] : $active as $pr) {
            if ($pr['ends_at']) {
                $flashPromo = $pr;
                break;
            }
        }
        $dealRows = array_values(array_filter(!empty($flashPromo['is_flash']) ? Products::inPromotion((int) $flashPromo['id'], 60) : Products::rail(['flag' => 'offers', 'priced' => true], 60), 'deal_info'));
        usort($dealRows, fn ($a, $b) => deal_info($b)['off'] <=> deal_info($a)['off']);
        $phonesInDeals = 0;
        $dealRows = array_values(array_filter($dealRows, function ($p) use ($phoneIds, &$phonesInDeals) {
            if (in_array((int) $p['category_id'], $phoneIds, true)) {
                return ++$phonesInDeals <= 2; // phones are one department among many
            }
            return true;
        }));
        $deals = array_slice($dealRows, 0, 12); // kept for the 'deals are real' flag; the homepage shows Hot Deals instead
        $dealsAreReal = (bool) $deals;
        if (!$deals) {
            $featured = array_values(array_filter(Products::rail(['flag' => 'featured', 'priced' => true], 40), fn ($p) => !in_array((int) $p['category_id'], $phoneIds, true)));
            $deals = $fresh($featured, 12, 2);
        }

        // Poster products (HP advert, Dell Precision showcase, Dell G15 poster) appear once, in their own posters.
        $hpAd = Products::findPublic('hp-probook-450-g10-laptop');
        $dellAd = Products::findPublic('dell-precision-7540-mobile-workstation');
        $g15 = Products::findPublic('dell-g15-5530-gaming-laptop');
        // The Considered Essentials band (MX Master 3S, Apple TV 4K) also counts as shown.
        $essX = [Products::findPublic('logitech-mx-master-3s-wireless-mouse'), Products::findPublic('apple-tv-4k-3rd-generation')];
        foreach ([$hpAd, $dellAd, $g15, ...$essX] as $x) {
            if ($x) {
                $shown[] = (int) $x['id'];
            }
        }

        // Hot Deals: laptops lead. Genuine promotional prices first (biggest saving first), then laptops at their normal
        // price (no deal label), then a few genuine deals from other departments.
        $lapIds = $ids('laptops', 'business-laptops', 'macbooks', 'chromebooks', 'gaming-laptops');
        $lapDeals = array_values(array_filter(Products::rail(['categories' => $lapIds, 'flag' => 'offers', 'priced' => true], 60), 'deal_info'));
        usort($lapDeals, fn ($a, $b) => deal_info($b)['off'] <=> deal_info($a)['off']);
        $hot = $fresh($lapDeals, 9, 3);
        if (count($hot) < 9) {
            $hot = array_merge($hot, $fresh(Products::rail(['categories' => $lapIds, 'priced' => true], 60), 9 - count($hot), 3));
        }
        $otherDeals = array_values(array_filter($dealRows, fn ($p) => !in_array((int) $p['category_id'], $lapIds, true) && !in_array((int) $p['category_id'], $phoneIds, true)));
        $hot = array_merge($hot, $fresh($otherDeals, 3, 1));

        $gamingSet = $fresh(Products::rail(['categories' => $ids('consoles', 'controllers-console-accessories', 'gaming-laptops', 'gaming-headsets', 'vr-headsets', 'gaming-monitors'), 'priced' => true], 40), 10, 2);
        $depts = [
            'computers' => $fresh($pool(['laptops', 'business-laptops', 'macbooks', 'desktops-workstations', 'all-in-one-mini-pcs', 'chromebooks']), 12, 2),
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
        // Hero: drop the two phone-only campaigns so phones don't dominate the first screen, and the Computing slide
        // (its place under the hero is taken by the HP ProBook 450 G10 advert).
        // "Considered essentials" leaves the rotation and sits as its own band directly under the hero.
        $hero = array_values(array_filter(\App\Repositories\Banners::hero(), fn ($b) => !in_array($b['key'] ?? '', ['h-phone', 'h-latest', 'h-computing'], true)));
        $essentials = null;
        foreach ($hero as $k => $b) {
            if (($b['key'] ?? '') === 'h-lifestyle') {
                $essentials = $b;
                unset($hero[$k]);
            }
        }
        $hero = array_values($hero);

        // Phones & Tablets showcase: the named products, read from the catalogue so prices and photos stay live.
        $phoneShow = [];
        foreach (['samsung-galaxy-s24-ultra-256gb', 'samsung-galaxy-a55-5g-256gb', 'apple-iphone-16-128gb', 'modio-m129-8-inch-5g-wi-fi-android-tablet-with-keyboard'] as $slug) {
            if (($p = Products::findPublic($slug)) && shown_price($p) !== null) {
                $phoneShow[] = $p;
            }
        }
        $phoneCats = [];
        foreach ([['smartphones', 'Android Smartphones', 'samsung-galaxy-s24-ultra-256gb'], ['iphones', 'iPhones', 'apple-iphone-16-128gb'], ['feature-phones', 'Feature Phones', null], ['tablets', 'Tablets', 'modio-m129-8-inch-5g-wi-fi-android-tablet-with-keyboard'], ['smartwatches-wearables', 'Smartwatches & Wearables', null]] as [$slug, $label, $pick]) {
            $c = Catalog::category($slug);
            if (!$c) {
                continue;
            }
            $img = null;
            $pp = $pick ? Products::findPublic($pick) : null;
            if ($pp && !empty($pp['thumb'])) {
                $img = $pp['thumb'];
            } else {
                foreach (Products::rail(['categories' => Catalog::idsWithChildren((int) $c['id']), 'priced' => true], 12) as $r) {
                    if (!empty($r['thumb']) && str_starts_with((string) $r['thumb'], 'uploads/')) {
                        $img = $r['thumb'];
                        break;
                    }
                }
            }
            $phoneCats[] = ['slug' => $slug, 'label' => $label, 'img' => $img ?: ($c['image_path'] ?? null)];
        }
        foreach ($phoneShow as $p) {
            $shown[] = (int) $p['id'];
        }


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
            'essentials' => $essentials,
            'hot' => $hot,
            'phoneShow' => $phoneShow,
            'phoneCats' => $phoneCats,
            'brandLogos' => self::brandLogos(),
            'brandTotal' => count(Products::brands()),
            'hpAd' => $hpAd,
            'dellAd' => $dellAd,
            'g15' => $g15,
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

    /** Recently viewed products (session), linked from "Your Recent Finds" on the homepage. */
    public function recent(): void
    {
        View::render('pages/recent', [
            'meta' => ['title' => 'Your Recent Finds | ' . brand_name(), 'noindex' => true, 'canonical' => '/recent'],
            'items' => Products::byIdsOrdered(array_slice($_SESSION['recent'] ?? [], 0, 24)),
            'breadcrumbs' => [['Home', '/'], ['Your Recent Finds', null]],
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
            'brands' => array_slice(Products::brands(Catalog::idsWithChildren($g['id'])), 0, 14),
            'topDeals' => Products::deals(Catalog::idsWithChildren($g['id']), 12),
            'shortcuts' => array_merge(self::shortcuts($g), array_filter([Catalog::category('graphics-cards')])),
            'refurb' => self::refurbBlock('gaming'),
            'total' => (int) DB::value('SELECT COUNT(*) FROM products p WHERE ' . Products::visibleWhere() . ' AND p.category_id IN (' . implode(',', array_map('intval', Catalog::idsWithChildren($g['id']))) . ')'),
            'strips' => array_values(array_filter(Catalog::heroSlides('strip', 6), fn ($s) => ($s['theme'] ?? '') === 'gaming')),
            'breadcrumbs' => [['Home', '/'], ['Gaming', null]],
        ]);
    }

    /** Category shortcuts per department: its own categories plus closely related ones from other departments (only those that exist). */
    /** Brand → logo file (public/assets/brands), for brands that have published products. Order: the original twelve, then by product count. */
    public static function brandLogos(): array
    {
        $first = ['HP', 'Samsung', 'Apple', 'Lenovo', 'TP-Link', 'Dell', 'Logitech', 'Sony', 'ASUS', 'Hikvision', 'Canon', 'Xiaomi'];
        $counts = [];
        foreach (Products::brands() as $b) {
            $counts[$b['brand']] = (int) ($b['n'] ?? $b['count'] ?? 1);
        }
        $out = [];
        foreach ($counts as $brand => $n) {
            $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($brand)), '-');
            foreach (['svg', 'png'] as $ext) {
                if (is_file(BASE_PATH . '/public/assets/brands/' . $slug . '.' . $ext)) {
                    $out[$brand] = ['brand' => $brand, 'logo' => 'brands/' . $slug . '.' . $ext, 'n' => $n];
                    break;
                }
            }
        }
        uksort($out, function ($a, $b) use ($first, $out) {
            $ia = array_search($a, $first, true);
            $ib = array_search($b, $first, true);
            if ($ia !== false || $ib !== false) {
                return ($ia === false ? 99 : $ia) <=> ($ib === false ? 99 : $ib);
            }
            return $out[$b]['n'] <=> $out[$a]['n'];
        });
        return array_values($out);
    }

    private const SHORTCUTS = [
        'phones-tablets' => ['smartphones', 'iphones', 'tablets', 'smartwatches-wearables', 'earbuds-audio', 'headphones', 'mobile-accessories', 'feature-phones'],
        'computing' => ['laptops', 'business-laptops', 'macbooks', 'chromebooks', 'desktops-workstations', 'all-in-one-mini-pcs', 'tft-led-screens', 'keyboards-mice', 'internal-ssds', 'external-storage', 'laptop-accessories', 'servers'],
        'audio-entertainment' => ['headphones', 'earbuds-audio', 'speakers-soundbars', 'microphones', 'webcams', 'streaming-devices', 'smart-speakers-displays'],
        'monitors-displays' => ['tft-led-screens', 'televisions', 'portable-monitors', 'projectors', 'gaming-monitors', 'streaming-devices'],
        'accessories-peripherals' => ['keyboards-mice', 'cables-adapters-hubs', 'mobile-accessories', 'laptop-accessories', 'external-storage', 'webcams'],
    ];

    /** Compact colourful category shortcuts for a department (current category marked). */
    public static function shortcuts(array $dept): array
    {
        $out = [];
        $slugs = self::SHORTCUTS[$dept['slug']] ?? array_column(Catalog::children($dept['id']), 'slug');
        foreach ($slugs as $slug) {
            $c = Catalog::category($slug);
            if (!$c || !Products::rail(['categories' => Catalog::idsWithChildren($c['id'])], 1)) {
                continue;
            }
            if (empty($c['image_path'])) {
                $c['thumb'] = Products::rail(['categories' => [$c['id']], 'priced' => true], 1)[0]['thumb'] ?? null;
            }
            $out[] = $c;
        }
        return $out;
    }

    /** IDs of refurbished products that belong to a Refurbished Universe collection (or to any, for null). */
    public static function refurbIds(?string $key = null): array
    {
        $rows = DB::all("SELECT p.id, p.category_id, p.refurb_dept FROM products p WHERE " . Products::visibleWhere() . " AND p.item_condition = 'Refurbished'");
        return array_values(array_map(fn ($r) => (int) $r['id'], array_filter($rows, fn ($r) => $key === null ? refurb_collection_of($r) !== null : refurb_collection_of($r) === $key)));
    }

    /** Data for a Refurbished Universe department section (works with zero products: the view shows an empty state). */
    public static function refurbBlock(string $key): array
    {
        $ids = self::refurbIds($key);
        $items = $ids ? Products::byIdsOrdered(array_slice($ids, 0, 60)) : [];
        usort($items, fn ($a, $b) => [(deal_info($b)['off'] ?? 0), (int) !empty($b['thumb'])] <=> [(deal_info($a)['off'] ?? 0), (int) !empty($a['thumb'])]);
        $brands = [];
        foreach ($items as $p) {
            if (!empty($p['brand'])) {
                $brands[$p['brand']] = ($brands[$p['brand']] ?? 0) + 1;
            }
        }
        arsort($brands);
        return ['key' => $key, 'c' => refurb_collections()[$key], 'items' => array_slice($items, 0, 12), 'total' => count($ids), 'brands' => array_slice(array_keys($brands), 0, 8)];
    }

    public function refurbished(): void
    {
        $blocks = [];
        foreach (array_keys(refurb_collections()) as $k) {
            $blocks[$k] = self::refurbBlock($k);
        }
        $all = self::refurbIds();
        $items = $all ? Products::byIdsOrdered(array_slice($all, 0, 120)) : [];
        $deals = array_values(array_filter($items, fn ($p) => (deal_info($p)['off'] ?? 0) > 0));
        usort($deals, fn ($a, $b) => deal_info($b)['off'] <=> deal_info($a)['off']);
        $brands = [];
        foreach ($items as $p) {
            if (!empty($p['brand'])) {
                $brands[$p['brand']] = ($brands[$p['brand']] ?? 0) + 1;
            }
        }
        arsort($brands);
        View::render('pages/refurbished', [
            'meta' => ['title' => 'Refurbished Universe — Refurbished Laptops, Phones & Gaming | ' . brand_name(),
                'description' => 'Quality-checked refurbished laptops, smartphones and gaming devices at more accessible prices, with clearly described condition.', 'canonical' => '/refurbished'],
            'blocks' => $blocks,
            'featured' => array_slice($deals ?: $items, 0, 12),
            'featuredAreDeals' => (bool) $deals,
            'brands' => $brands,
            'total' => count($all),
            'breadcrumbs' => [['Home', '/'], ['Refurbished Universe', null]],
        ]);
    }

    public function refurbishedCollection(string $key): void
    {
        $c = refurb_collection_info($key);
        if (!$c) {
            Router::notFound();
        }
        $facets = ['laptops' => ['Processor', 'Memory', 'Storage', 'Display', 'Operating system'], 'phones' => ['Storage', 'Memory', 'Display', 'Operating system'],
            'gaming' => ['Platform', 'Processor', 'Graphics', 'Storage'], 'all' => ['Processor', 'Memory', 'Storage', 'Display']][$key];
        $this->listing(null, $c['label'], $c['text'], '/refurbished/' . $key, 'refurb', [], ['ids' => self::refurbIds($key === 'all' ? null : $key), 'facets' => $facets, 'refurb' => $key]);
    }

    private function listing(?array $cat, string $title, string $intro, string $path, ?string $flag = null, array $promotions = [], array $opts = []): void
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
        $disc = in_array((int) ($_GET['disc'] ?? 0), [5, 10, 15, 20, 30, 50], true) ? (int) $_GET['disc'] : null;
        $rating = in_array((int) ($_GET['rating'] ?? 0), [2, 3, 4], true) ? (int) $_GET['rating'] : null;
        $grades = array_values(array_intersect(array_keys(refurb_grades()), (array) ($_GET['grade'] ?? [])));
        $warranty = ($_GET['warranty'] ?? '') === '1';

        $catIds = $cat ? Catalog::idsWithChildren($cat['id']) : null;
        $dept = $cat ? (Catalog::parentOf($cat) ?: $cat) : null;
        $facetKeys = $opts['facets'] ?? ($dept && $dept['filter_keys'] ? array_values(array_filter(array_map('trim', explode(',', $dept['filter_keys'])))) : []);
        if (!in_array('Colour', $facetKeys, true)) {
            $facetKeys[] = 'Colour'; // offered only where products state more than one colour
        }
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $lf = ['q' => $q, 'categories' => $catIds, 'flag' => $flag, 'brands' => $brands, 'specs' => $specSel,
            'min' => $min, 'max' => $max, 'in_stock' => $inStock, 'on_offer' => $onOffer, 'sort' => $sort, 'disc' => $disc, 'rating' => $rating, 'grades' => $grades, 'warranty' => $warranty];
        if (array_key_exists('ids', $opts)) {
            $lf['only_ids'] = $opts['ids'];
        }
        $result = Products::listing($lf, $page, Products::PER_PAGE, $facetKeys);
        $clean = $q === '' && $result['page'] === 1 && !$brands && !$specSel && $min === null && $max === null && !$inStock && !$onOffer && !$disc && !$rating && !$grades && !$warranty;

        // Department shopping components (category pages, clean first page): Top Deals, shortcuts, brands, refurbished section.
        $topDeals = $shortcuts = $brandStrip = [];
        $refurb = null;
        if ($cat && $clean) {
            $topDeals = Products::deals($catIds, 12);
            if (count($topDeals) < 4 || $result['total'] <= 8) {
                $topDeals = [];
            }
            $shortcuts = self::shortcuts($dept);
            $brandStrip = array_slice(array_values(array_filter(Products::brands($catIds), fn ($b) => (int) $b['n'] >= 1)), 0, 12);
            if (count($brandStrip) < 3) {
                $brandStrip = [];
            }
            $refurbCats = ['computing' => 'laptops', 'laptops' => 'laptops', 'business-laptops' => 'laptops', 'macbooks' => 'laptops', 'chromebooks' => 'laptops', 'desktops-workstations' => 'laptops',
                'phones-tablets' => 'phones', 'smartphones' => 'phones', 'iphones' => 'phones', 'tablets' => 'phones',
                'gaming' => 'gaming', 'consoles' => 'gaming', 'gaming-laptops' => 'gaming', 'controllers-console-accessories' => 'gaming', 'gaming-monitors' => 'gaming'];
            if (isset($refurbCats[$cat['slug']])) {
                $refurb = self::refurbBlock($refurbCats[$cat['slug']]);
            }
        }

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
                'noindex' => !$clean,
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
            'filters' => ['q' => $q, 'sort' => $sort, 'brand' => $brands, 'f' => $specSel, 'min' => $min, 'max' => $max, 'in_stock' => $inStock ? '1' : null, 'on_offer' => $onOffer ? '1' : null,
                'disc' => $disc, 'rating' => $rating, 'grade' => $grades, 'warranty' => $warranty ? '1' : null],
            'topDeals' => $topDeals,
            'shortcuts' => $shortcuts,
            'brandStrip' => $brandStrip,
            'refurb' => $refurb,
            'refurbKey' => $opts['refurb'] ?? null,
            'theme' => dept_theme($dept['slug'] ?? ($flag === 'offers' ? null : 'deals')),
            'hasPrices' => Products::hasPrices(),
            'promotions' => $promotions,
            'relatedCats' => array_slice($relatedCats, 0, 6),
            'breadcrumbs' => $crumbs,
            // Jumia-style "Top picks" rail above the grid on a clean first page of a category.
            'topPicks' => ($cat && $clean && !$topDeals && $result['total'] > 12) ? Products::rail(['categories' => $catIds, 'priced' => true], 12) : [],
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
        $urls = [['/', null], ['/categories', null], ['/gaming', null], ['/deals', null], ['/refurbished', null], ['/refurbished/laptops', null], ['/refurbished/phones', null], ['/refurbished/gaming', null], ['/refurbished/all', null], ['/new-arrivals', null], ['/shop', null], ['/about', null], ['/contact', null], ['/support', null], ['/privacy', null]];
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
