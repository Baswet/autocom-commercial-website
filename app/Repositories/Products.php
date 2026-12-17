<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\DB;

final class Products
{
    public const PER_PAGE = 12;

    /** Public visibility rule: published, and never demo data in production. */
    public static function visibleWhere(string $alias = 'p'): string
    {
        $w = "$alias.status = 'published'";
        if (is_prod()) {
            $w .= " AND $alias.is_demo = 0";
        }
        return $w . " AND ($alias.category_id IS NULL OR $alias.category_id IN (SELECT id FROM categories WHERE is_published = 1))";
    }

    private static function selectSql(): string
    {
        return "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.icon AS category_icon,
                (SELECT path_small FROM product_images i WHERE i.product_id = p.id ORDER BY sort_order, id LIMIT 1) AS thumb,
                (SELECT alt_text FROM product_images i WHERE i.product_id = p.id ORDER BY sort_order, id LIMIT 1) AS thumb_alt,
                (SELECT pp.previous_price FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
                   WHERE pp.product_id = p.id AND pr.is_approved = 1
                   AND (pr.starts_at IS NULL OR pr.starts_at <= :now1) AND (pr.ends_at IS NULL OR pr.ends_at >= :now2)
                   ORDER BY pr.id DESC LIMIT 1) AS previous_price
                FROM products p LEFT JOIN categories c ON c.id = p.category_id";
    }

    /**
     * @param array{q?:string,category?:int,sort?:string,flag?:string,availability?:string,brand?:string} $f
     * @return array{items:array,total:int,page:int,pages:int}
     */
    public static function search(array $f, int $page = 1, int $perPage = self::PER_PAGE): array
    {
        $where = [self::visibleWhere()];
        $params = [':now1' => now(), ':now2' => now()];
        if (!empty($f['q'])) {
            $terms = array_slice(array_filter(preg_split('/\s+/', mb_strtolower(trim($f['q'])))), 0, 6);
            foreach ($terms as $i => $t) {
                $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $t) . '%';
                // Distinct placeholder per column: MySQL native prepares forbid reusing a named parameter.
                $ors = [];
                foreach (['p.name', "COALESCE(p.brand,'')", "COALESCE(p.model,'')", "COALESCE(p.sku,'')", "COALESCE(p.keywords,'')"] as $j => $col) {
                    $ors[] = "LOWER($col) LIKE :q{$i}_$j ESCAPE '!'";
                    $params[":q{$i}_$j"] = $like;
                }
                $where[] = '(' . implode(' OR ', $ors) . ')';
            }
        }
        if (!empty($f['category'])) {
            $where[] = 'p.category_id = :cat';
            $params[':cat'] = (int) $f['category'];
        }
        if (!empty($f['brand'])) {
            $where[] = 'p.brand = :brand';
            $params[':brand'] = $f['brand'];
        }
        if (!empty($f['availability']) && $f['availability'] === 'in_stock') {
            $where[] = "p.availability IN ('in_stock','limited')";
        }
        if (($f['flag'] ?? '') === 'new') {
            $where[] = 'p.is_new = 1';
        }
        if (($f['flag'] ?? '') === 'featured') {
            $where[] = 'p.is_featured = 1';
        }
        if (($f['flag'] ?? '') === 'offers') {
            $where[] = "p.id IN (SELECT pp.product_id FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
                        WHERE pr.is_approved = 1 AND (pr.starts_at IS NULL OR pr.starts_at <= :now3) AND (pr.ends_at IS NULL OR pr.ends_at >= :now4))";
            $params[':now3'] = now();
            $params[':now4'] = now();
        }
        $order = match ($f['sort'] ?? 'newest') {
            'name' => 'p.name ASC',
            'price_asc' => 'CASE WHEN p.price IS NULL THEN 1 ELSE 0 END, p.price ASC',
            'price_desc' => 'CASE WHEN p.price IS NULL THEN 1 ELSE 0 END, p.price DESC',
            default => 'p.created_at DESC, p.id DESC',
        };
        $w = implode(' AND ', $where);
        $countParams = array_filter($params, fn ($k) => !in_array($k, [':now1', ':now2'], true), ARRAY_FILTER_USE_KEY);
        $total = (int) DB::value("SELECT COUNT(*) FROM products p WHERE $w", $countParams);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $pages));
        $offset = ($page - 1) * $perPage;
        $items = DB::all(self::selectSql() . " WHERE $w ORDER BY $order LIMIT $perPage OFFSET $offset", $params);
        return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public static function findPublic(string $slug): ?array
    {
        return DB::one(self::selectSql() . ' WHERE p.slug = :slug AND ' . self::visibleWhere(), [':slug' => $slug, ':now1' => now(), ':now2' => now()]);
    }

    public static function related(array $product, int $limit = 4): array
    {
        return DB::all(self::selectSql() . ' WHERE ' . self::visibleWhere() . ' AND p.id <> :id AND p.category_id = :cat ORDER BY p.is_featured DESC, p.created_at DESC LIMIT ' . $limit, [
            ':id' => $product['id'], ':cat' => (int) $product['category_id'], ':now1' => now(), ':now2' => now(),
        ]);
    }

    public static function byIds(array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $rows = DB::all("SELECT p.id, p.name, p.slug, p.brand, p.model, p.price, p.availability,
            (SELECT path_small FROM product_images i WHERE i.product_id = p.id ORDER BY sort_order, id LIMIT 1) AS thumb
            FROM products p WHERE p.id IN ($in) AND " . self::visibleWhere(), $ids);
        return array_column($rows, null, 'id');
    }

    public static function images(int $productId): array
    {
        return DB::all('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$productId]);
    }

    public static function brands(): array
    {
        return array_column(DB::all('SELECT DISTINCT p.brand FROM products p WHERE ' . self::visibleWhere() . " AND p.brand IS NOT NULL AND p.brand <> '' ORDER BY p.brand"), 'brand');
    }

    public static function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = slugify($name);
        $slug = $base;
        $n = 2;
        while (DB::value('SELECT id FROM products WHERE slug = ? AND id <> ?', [$slug, $exceptId ?? 0])) {
            $slug = $base . '-' . $n++;
        }
        return $slug;
    }

    public static function hasPrices(): bool
    {
        return (bool) DB::value('SELECT COUNT(*) FROM products p WHERE ' . self::visibleWhere() . ' AND p.price IS NOT NULL');
    }
}
