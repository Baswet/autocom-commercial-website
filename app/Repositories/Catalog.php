<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\DB;

/** Categories, hero slides and promotions (small read models for the storefront). */
final class Catalog
{
    public static function categories(bool $withCounts = false): array
    {
        $rows = DB::all('SELECT * FROM categories WHERE is_published = 1 ORDER BY sort_order, name');
        if ($withCounts) {
            foreach ($rows as &$r) {
                $r['product_count'] = (int) DB::value('SELECT COUNT(*) FROM products p WHERE p.category_id = ? AND ' . Products::visibleWhere(), [$r['id']]);
            }
        }
        return $rows;
    }

    public static function category(string $slug): ?array
    {
        return DB::one('SELECT * FROM categories WHERE slug = ? AND is_published = 1', [$slug]);
    }

    public static function heroSlides(): array
    {
        return DB::all('SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order, id LIMIT 5');
    }

    public static function activePromotions(): array
    {
        return DB::all('SELECT * FROM promotions WHERE is_approved = 1 AND (starts_at IS NULL OR starts_at <= ?) AND (ends_at IS NULL OR ends_at >= ?) ORDER BY id DESC', [now(), now()]);
    }
}
