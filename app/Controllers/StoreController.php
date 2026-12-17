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
        $newArrivals = Products::search(['flag' => 'new'], 1, 8)['items'];
        $featured = Products::search(['flag' => 'featured'], 1, 8)['items'];
        $promotions = Catalog::activePromotions();
        $offers = $promotions ? Products::search(['flag' => 'offers'], 1, 4)['items'] : [];
        View::render('pages/home', [
            'meta' => [
                'title' => Settings::public('seo_home_title') ?: (brand_name() . ' — Computers, Electronics & Accessories in Nakuru'),
                'description' => Settings::public('seo_home_description') ?: 'Explore computers, electronics and accessories for work, learning and everyday life. Ask for a quotation or enquire on WhatsApp.',
                'canonical' => '/',
            ],
            'slides' => Catalog::heroSlides(),
            'categories' => Catalog::categories(true),
            'newArrivals' => $newArrivals,
            'featured' => $featured,
            'promotions' => $promotions,
            'offers' => $offers,
            'highlights' => array_slice(lines(Settings::public('trust_highlights')), 0, 4),
            'whyShop' => array_map(fn ($l) => array_map('trim', array_pad(explode('|', $l, 2), 2, '')), lines(Settings::public('why_shop'))),
        ]);
    }

    public function shop(): void
    {
        $this->listing(null, 'Shop all products', 'Browse our range of computers, electronics and accessories.', '/shop');
    }

    public function category(string $slug): void
    {
        $cat = Catalog::category($slug);
        if (!$cat) {
            Router::notFound();
        }
        $this->listing($cat, $cat['name'], $cat['description'] ?: ('Browse ' . $cat['name'] . ' available from ' . brand_name() . '.'), '/category/' . $cat['slug']);
    }

    public function newArrivals(): void
    {
        $this->listing(null, 'New arrivals', 'Recently added products.', '/new-arrivals', 'new');
    }

    public function offers(): void
    {
        $promos = Catalog::activePromotions();
        $this->listing(null, 'Offers', $promos ? 'Current approved promotions.' : 'There are no active offers right now.', '/offers', 'offers', $promos);
    }

    private function listing(?array $cat, string $title, string $intro, string $path, ?string $flag = null, array $promotions = []): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $q = mb_substr($q, 0, 80);
        $sort = in_array($_GET['sort'] ?? '', ['newest', 'name', 'price_asc', 'price_desc'], true) ? $_GET['sort'] : 'newest';
        $brand = mb_substr(trim((string) ($_GET['brand'] ?? '')), 0, 100);
        $avail = ($_GET['availability'] ?? '') === 'in_stock' ? 'in_stock' : '';
        $catId = $cat['id'] ?? null;
        if (!$cat && !empty($_GET['category'])) {
            $c = Catalog::category((string) $_GET['category']);
            $catId = $c['id'] ?? null;
        }
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = Products::search(['q' => $q, 'category' => $catId, 'sort' => $sort, 'flag' => $flag, 'brand' => $brand, 'availability' => $avail], $page);

        $metaTitle = $q !== '' ? "Search results for “{$q}”" : $title;
        View::render('pages/listing', [
            'meta' => [
                'title' => $metaTitle . ' | ' . brand_name(),
                'description' => excerpt($intro, 155),
                'canonical' => $path . ($result['page'] > 1 ? '?page=' . $result['page'] : ''),
                'noindex' => $q !== '' || $brand !== '' || $avail !== '',
            ],
            'title' => $title,
            'intro' => $intro,
            'path' => $path,
            'category' => $cat,
            'categories' => Catalog::categories(true),
            'brands' => Products::brands(),
            'result' => $result,
            'filters' => ['q' => $q, 'sort' => $sort, 'brand' => $brand, 'availability' => $avail, 'category' => $cat ? null : ($_GET['category'] ?? null)],
            'hasPrices' => Products::hasPrices(),
            'promotions' => $promotions,
            'breadcrumbs' => array_filter([['Home', '/'], $cat ? ['Shop', '/shop'] : null, [$title, null]]),
        ]);
    }

    public function product(string $slug): void
    {
        $p = Products::findPublic($slug);
        if (!$p) {
            Router::notFound();
        }
        $images = Products::images((int) $p['id']);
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
            'related' => Products::related($p),
            'breadcrumbs' => array_filter([['Home', '/'], ['Shop', '/shop'], $p['category_name'] ? [$p['category_name'], '/category/' . $p['category_slug']] : null, [$p['name'], null]]),
        ]);
    }

    public function about(): void
    {
        View::render('pages/about', [
            'meta' => ['title' => 'About & Support | ' . brand_name(), 'description' => 'About ' . brand_name() . ', our location, opening hours and customer support.', 'canonical' => '/about'],
        ]);
    }

    public function privacy(): void
    {
        View::render('pages/privacy', [
            'meta' => ['title' => 'Privacy notice | ' . brand_name(), 'description' => 'How ' . brand_name() . ' handles the personal information you share through enquiries.', 'canonical' => '/privacy'],
        ]);
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        if (!is_prod() || \App\Core\Env::get('SITE_INDEXABLE') !== '1') {
            // Staging / pre-launch: keep search engines out until the owner approves launch.
            echo "User-agent: *\nDisallow: /\n";
            return;
        }
        echo "User-agent: *\nDisallow: /admin\nDisallow: /quote\nDisallow: /*?q=\n\nSitemap: " . base_url('sitemap.xml') . "\n";
    }

    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $urls = [['/', null], ['/shop', null], ['/new-arrivals', null], ['/about', null], ['/contact', null], ['/privacy', null]];
        if (Catalog::activePromotions()) {
            $urls[] = ['/offers', null];
        }
        foreach (Catalog::categories() as $c) {
            $urls[] = ['/category/' . $c['slug'], $c['updated_at']];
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
