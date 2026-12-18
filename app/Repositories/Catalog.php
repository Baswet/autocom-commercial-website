<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\DB;

/** Categories (two-level tree), hero slides and promotions. */
final class Catalog
{
    private static ?array $all = null;

    /** All published categories, keyed by id, with product counts (direct + children). */
    public static function all(): array
    {
        if (self::$all === null) {
            $rows = DB::all('SELECT * FROM categories WHERE is_published = 1 ORDER BY sort_order, name');
            $counts = [];
            foreach (DB::all('SELECT p.category_id, COUNT(*) AS n FROM products p WHERE ' . Products::visibleWhere() . ' GROUP BY p.category_id') as $r) {
                $counts[(int) $r['category_id']] = (int) $r['n'];
            }
            // Categories without their own picture borrow a product photo from inside them (public display only).
            $thumbs = [];
            foreach (DB::all('SELECT p.category_id, MIN(COALESCE((SELECT i.path_small FROM product_images i WHERE i.product_id = p.id ORDER BY i.sort_order, i.id LIMIT 1), p.rep_image)) AS t
                FROM products p WHERE ' . Products::visibleWhere() . ' GROUP BY p.category_id') as $r) {
                if ($r['t']) {
                    $thumbs[(int) $r['category_id']] = $r['t'];
                }
            }
            $out = [];
            foreach ($rows as $r) {
                if (empty($r['image_path']) && isset($thumbs[(int) $r['id']])) {
                    $r['image_path'] = $thumbs[(int) $r['id']];
                }
                $r['id'] = (int) $r['id'];
                $r['parent_id'] = $r['parent_id'] !== null ? (int) $r['parent_id'] : null;
                $r['direct_count'] = $counts[$r['id']] ?? 0;
                $r['product_count'] = $r['direct_count'];
                $out[$r['id']] = $r;
            }
            foreach ($out as $r) {
                if ($r['parent_id'] && isset($out[$r['parent_id']])) {
                    $out[$r['parent_id']]['product_count'] += $r['direct_count'];
                }
            }
            self::$all = $out;
        }
        return self::$all;
    }

    /** Top-level departments, each with 'children'. Empty departments are hidden. */
    public static function tree(bool $hideEmpty = true): array
    {
        $all = self::all();
        $tops = [];
        foreach ($all as $c) {
            if (!$c['parent_id'] || !isset($all[$c['parent_id']])) {
                $c['children'] = [];
                $tops[$c['id']] = $c;
            }
        }
        foreach ($all as $c) {
            if ($c['parent_id'] && isset($tops[$c['parent_id']]) && (!$hideEmpty || $c['product_count'] > 0)) {
                $tops[$c['parent_id']]['children'][] = $c;
            }
        }
        return array_values(array_filter($tops, fn ($t) => !$hideEmpty || $t['product_count'] > 0));
    }

    /** Flat list (footer, sitemap). */
    public static function categories(bool $withCounts = false): array
    {
        return array_values(self::all());
    }

    public static function category(string $slug): ?array
    {
        foreach (self::all() as $c) {
            if ($c['slug'] === $slug) {
                return $c;
            }
        }
        return null;
    }

    public static function find(?int $id): ?array
    {
        return $id ? (self::all()[$id] ?? null) : null;
    }

    public static function children(int $id): array
    {
        return array_values(array_filter(self::all(), fn ($c) => $c['parent_id'] === $id && $c['product_count'] > 0));
    }

    /** Category id plus its children's ids (for listing a department). */
    public static function idsWithChildren(int $id): array
    {
        $ids = [$id];
        foreach (self::all() as $c) {
            if ($c['parent_id'] === $id) {
                $ids[] = $c['id'];
            }
        }
        return $ids;
    }

    public static function parentOf(array $cat): ?array
    {
        return self::find($cat['parent_id']);
    }

    public static function heroSlides(string $placement = 'hero', int $limit = 6): array
    {
        return DB::all('SELECT * FROM hero_slides WHERE is_active = 1 AND placement = ? ORDER BY sort_order, id LIMIT ' . $limit, [$placement]);
    }

    public static function activePromotions(): array
    {
        return DB::all('SELECT * FROM promotions WHERE is_approved = 1 AND (starts_at IS NULL OR starts_at <= ?) AND (ends_at IS NULL OR ends_at >= ?) ORDER BY id DESC', [now(), now()]);
    }

    public static function flush(): void
    {
        self::$all = null;
    }
}
