<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\DB;

final class Products
{
    public const PER_PAGE = 24;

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
        return "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.icon AS category_icon, c.parent_id AS category_parent_id,
                COALESCE((SELECT path_small FROM product_images i WHERE i.product_id = p.id ORDER BY sort_order, id LIMIT 1), p.rep_image) AS thumb,
                (SELECT alt_text FROM product_images i WHERE i.product_id = p.id ORDER BY sort_order, id LIMIT 1) AS thumb_alt,
                (SELECT pp.previous_price FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
                   WHERE pp.product_id = p.id AND pr.is_approved = 1
                   AND (pr.starts_at IS NULL OR pr.starts_at <= :now1) AND (pr.ends_at IS NULL OR pr.ends_at >= :now2)
                   ORDER BY pr.id DESC LIMIT 1) AS previous_price,
                (SELECT pr.title || '|' || COALESCE(pr.ends_at, '') || '|' || COALESCE(pr.description, '') FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
                   WHERE pp.product_id = p.id AND pr.is_approved = 1
                   AND (pr.starts_at IS NULL OR pr.starts_at <= :now5) AND (pr.ends_at IS NULL OR pr.ends_at >= :now6)
                   ORDER BY pr.id DESC LIMIT 1) AS promo,
                (SELECT pp.promo_price FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
                   WHERE pp.product_id = p.id AND pr.is_approved = 1 AND pp.promo_price IS NOT NULL
                   AND (pr.starts_at IS NULL OR pr.starts_at <= :now7) AND (pr.ends_at IS NULL OR pr.ends_at >= :now8)
                   ORDER BY pr.id DESC LIMIT 1) AS promo_price,
                (SELECT pr.is_flash FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
                   WHERE pp.product_id = p.id AND pr.is_approved = 1
                   AND (pr.starts_at IS NULL OR pr.starts_at <= :now9) AND (pr.ends_at IS NULL OR pr.ends_at >= :now10)
                   ORDER BY pr.id DESC LIMIT 1) AS promo_flash,
                (SELECT ROUND(AVG(r.rating), 1) FROM reviews r WHERE r.product_id = p.id AND r.status = 'approved') AS rating_avg,
                (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.status = 'approved') AS rating_count,
                (SELECT path_small FROM product_images i WHERE i.product_id = p.id ORDER BY sort_order, id LIMIT 1 OFFSET 1) AS thumb2
                FROM products p LEFT JOIN categories c ON c.id = p.category_id";
    }

    private static function nowParams(): array
    {
        $n = now();
        return [':now1' => $n, ':now2' => $n, ':now5' => $n, ':now6' => $n, ':now7' => $n, ':now8' => $n, ':now9' => $n, ':now10' => $n];
    }

    /** Base SQL filter (search text, categories, flags) → [where, params]. */
    private static function baseWhere(array $f): array
    {
        $where = [self::visibleWhere()];
        $params = [];
        if (!empty($f['q'])) {
            $terms = array_slice(array_filter(preg_split('/\s+/', mb_strtolower(trim($f['q'])))), 0, 6);
            foreach ($terms as $i => $t) {
                $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $t) . '%';
                // Distinct placeholder per column: MySQL native prepares forbid reusing a named parameter.
                $ors = [];
                foreach (['p.name', "COALESCE(p.brand,'')", "COALESCE(p.model,'')", "COALESCE(p.sku,'')", "COALESCE(p.keywords,'')", "COALESCE(p.specs,'')",
                    "COALESCE((SELECT name FROM categories cc WHERE cc.id = p.category_id),'')"] as $j => $col) {
                    $ors[] = "LOWER($col) LIKE :q{$i}_$j ESCAPE '!'";
                    $params[":q{$i}_$j"] = $like;
                }
                $where[] = '(' . implode(' OR ', $ors) . ')';
            }
        }
        if (!empty($f['categories'])) {
            $ids = array_values(array_map('intval', $f['categories']));
            $ph = [];
            foreach ($ids as $i => $id) {
                $ph[] = ":c$i";
                $params[":c$i"] = $id;
            }
            $where[] = 'p.category_id IN (' . implode(',', $ph) . ')';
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
        if (array_key_exists('only_ids', $f)) {
            $ids = array_values(array_map('intval', (array) $f['only_ids']));
            $where[] = $ids ? 'p.id IN (' . implode(',', $ids) . ')' : '1 = 0';
        }
        if (($f['flag'] ?? '') === 'refurb' || !empty($f['refurb'])) {
            $where[] = "p.item_condition = 'Refurbished'";
        }
        if (!empty($f['exclude'])) {
            $where[] = 'p.id <> :ex';
            $params[':ex'] = (int) $f['exclude'];
        }
        if (!empty($f['exclude_ids'])) {
            $where[] = 'p.id NOT IN (' . implode(',', array_map('intval', $f['exclude_ids'])) . ')';
        }
        if (!empty($f['brand'])) {
            $where[] = 'LOWER(p.brand) = :brand';
            $params[':brand'] = mb_strtolower((string) $f['brand']);
        }
        return [implode(' AND ', $where), $params];
    }

    /**
     * Listing with facets. Text/category/flag filters run in SQL; brand, spec, price and
     * availability filters and facet counts run in PHP over the (small) matching set.
     *
     * @param array{q?:string,categories?:int[],flag?:string,brands?:string[],specs?:array<string,string[]>,min?:?float,max?:?float,in_stock?:bool,sort?:string} $f
     * @param string[] $facetKeys spec keys offered as filters
     */
    public static function listing(array $f, int $page = 1, int $perPage = self::PER_PAGE, array $facetKeys = []): array
    {
        [$w, $params] = self::baseWhere($f);
        $rows = DB::all("SELECT p.id, p.name, p.brand, p.specs, p.price, p.market_price, p.availability, p.created_at, p.is_featured, p.category_id,
            p.item_condition, p.refurb_grade, p.warranty, p.warranty_months, p.stock_qty,
            (SELECT ROUND(AVG(r.rating), 1) FROM reviews r WHERE r.product_id = p.id AND r.status = 'approved') AS rating_avg,
            (SELECT COUNT(*) FROM product_images i WHERE i.product_id = p.id) AS nimg,
            (SELECT pp.previous_price FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
               WHERE pp.product_id = p.id AND pr.is_approved = 1 AND (pr.starts_at IS NULL OR pr.starts_at <= :lnow1) AND (pr.ends_at IS NULL OR pr.ends_at >= :lnow2)
               ORDER BY pr.id DESC LIMIT 1) AS previous_price,
            (SELECT pp.promo_price FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
               WHERE pp.product_id = p.id AND pr.is_approved = 1 AND pp.promo_price IS NOT NULL AND (pr.starts_at IS NULL OR pr.starts_at <= :lnow3) AND (pr.ends_at IS NULL OR pr.ends_at >= :lnow4)
               ORDER BY pr.id DESC LIMIT 1) AS promo_price
            FROM products p WHERE $w", $params + [':lnow1' => now(), ':lnow2' => now(), ':lnow3' => now(), ':lnow4' => now()]);
        foreach ($rows as &$row) {
            $row['eff'] = shown_price($row);
            $row['off'] = deal_info($row)['off'] ?? 0;
        }
        unset($row);

        $brands = array_filter((array) ($f['brands'] ?? []));
        $specSel = array_filter((array) ($f['specs'] ?? []));
        $tokens = [];
        foreach ($rows as $r) {
            $tokens[$r['id']] = \App\Core\Facets::tokens((string) $r['specs'], $facetKeys);
        }
        $passes = function (array $r, ?string $skip = null) use ($brands, $specSel, $f, $tokens): bool {
            if ($skip !== '__brand' && $brands && !in_array((string) $r['brand'], $brands, true)) {
                return false;
            }
            foreach ($specSel as $key => $vals) {
                if ($key === $skip || !$vals) {
                    continue;
                }
                if (!array_intersect((array) $vals, $tokens[$r['id']][$key] ?? [])) {
                    return false;
                }
            }
            if (isset($f['min']) && $f['min'] !== null && ($r['eff'] === null || $r['eff'] < $f['min'])) {
                return false;
            }
            if (isset($f['max']) && $f['max'] !== null && ($r['eff'] === null || $r['eff'] > $f['max'])) {
                return false;
            }
            if (!empty($f['in_stock']) && !in_array($r['availability'], ['in_stock', 'limited'], true)) {
                return false;
            }
            if (!empty($f['on_offer']) && $r['off'] <= 0) {
                return false;
            }
            if ($skip !== '__disc' && !empty($f['disc']) && $r['off'] < (int) $f['disc']) {
                return false;
            }
            if ($skip !== '__rating' && !empty($f['rating']) && (float) ($r['rating_avg'] ?? 0) < (float) $f['rating']) {
                return false;
            }
            if ($skip !== '__grade' && !empty($f['grades']) && !in_array((string) $r['refurb_grade'], (array) $f['grades'], true)) {
                return false;
            }
            if ($skip !== '__warranty' && !empty($f['warranty']) && !self::hasWarranty($r)) {
                return false;
            }
            return true;
        };

        // Facet counts: each facet is counted with every OTHER active filter applied.
        $facetBrands = [];
        $facetSpecs = array_fill_keys($facetKeys, []);
        foreach ($rows as $r) {
            if ($r['brand'] && $passes($r, '__brand')) {
                $facetBrands[$r['brand']] = ($facetBrands[$r['brand']] ?? 0) + 1;
            }
            foreach ($facetKeys as $k) {
                if (!$passes($r, $k)) {
                    continue;
                }
                foreach ($tokens[$r['id']][$k] ?? [] as $t) {
                    $facetSpecs[$k][$t] = ($facetSpecs[$k][$t] ?? 0) + 1;
                }
            }
        }
        ksort($facetBrands, SORT_NATURAL | SORT_FLAG_CASE);
        // Extra facets, each offered only when the catalogue holds data for it.
        $facetDisc = [];
        foreach ([5, 10, 15, 20, 30, 50] as $d) {
            $n = count(array_filter($rows, fn ($r) => $r['off'] >= $d && $passes($r, '__disc')));
            if ($n) {
                $facetDisc[$d] = $n;
            }
        }
        $facetRating = [];
        foreach ([4, 3, 2] as $st) {
            $n = count(array_filter($rows, fn ($r) => (float) ($r['rating_avg'] ?? 0) >= $st && $passes($r, '__rating')));
            if ($n) {
                $facetRating[$st] = $n;
            }
        }
        $facetGrades = [];
        foreach (array_keys(refurb_grades()) as $g) {
            $n = count(array_filter($rows, fn ($r) => $r['refurb_grade'] === $g && $passes($r, '__grade')));
            if ($n) {
                $facetGrades[$g] = $n;
            }
        }
        $facetWarranty = count(array_filter($rows, fn ($r) => self::hasWarranty($r) && $passes($r, '__warranty')));
        foreach ($facetSpecs as $k => &$vals) {
            uksort($vals, [\App\Core\Facets::class, 'compare']);
        }
        unset($vals);
        // Hide a facet that cannot narrow anything, unless the shopper has already used it.
        $facetSpecs = array_filter($facetSpecs, fn ($v, $k) => count($v) > 1 || !empty($specSel[$k]), ARRAY_FILTER_USE_BOTH);

        $matched = array_values(array_filter($rows, fn ($r) => $passes($r)));
        $sort = $f['sort'] ?? 'popular';
        usort($matched, function ($a, $b) use ($sort) {
            return match ($sort) {
                'name' => strnatcasecmp($a['name'], $b['name']),
                'price_asc' => [$a['eff'] === null, (float) $a['eff']] <=> [$b['eff'] === null, (float) $b['eff']],
                'price_desc' => [$a['eff'] === null, -(float) $a['eff']] <=> [$b['eff'] === null, -(float) $b['eff']],
                'newest' => [$b['created_at'], $b['id']] <=> [$a['created_at'], $a['id']],
                'discount' => [$b['off'], $b['id']] <=> [$a['off'], $a['id']],
                default => [(int) ($b['eff'] !== null), (int) ($b['nimg'] > 0), (int) $b['is_featured'], $b['created_at'], $b['id']] <=> [(int) ($a['eff'] !== null), (int) ($a['nimg'] > 0), (int) $a['is_featured'], $a['created_at'], $a['id']],
            };
        });
        $total = count($matched);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $pages));
        $ids = array_column(array_slice($matched, ($page - 1) * $perPage, $perPage), 'id');
        $items = self::fetchOrdered($ids);
        $prices = array_filter(array_column($rows, 'eff'), fn ($p) => $p !== null);
        return [
            'items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages,
            'offers' => count(array_filter($rows, fn ($r) => $r['off'] > 0)),
            'facets' => ['brands' => $facetBrands, 'specs' => $facetSpecs, 'disc' => $facetDisc, 'rating' => $facetRating, 'grades' => $facetGrades, 'warranty' => $facetWarranty, 'price_min' => $prices ? (float) min($prices) : null, 'price_max' => $prices ? (float) max($prices) : null],
        ];
    }

    /** Verified warranty information exists (months entered, or a written warranty). */
    public static function hasWarranty(array $r): bool
    {
        return (int) ($r['warranty_months'] ?? 0) > 0 || trim((string) ($r['warranty'] ?? '')) !== '';
    }

    /**
     * Products in a live, approved promotion, biggest genuine discount first.
     * @param int[]|null $categoryIds
     */
    public static function deals(?array $categoryIds = null, int $limit = 12, bool $refurb = false): array
    {
        $f = ['flag' => 'offers', 'priced' => true, 'refurb' => $refurb];
        if ($categoryIds) {
            $f['categories'] = $categoryIds;
        }
        $rows = array_values(array_filter(self::rail($f, 200), fn ($p) => (deal_info($p)['off'] ?? 0) > 0));
        usort($rows, fn ($a, $b) => [deal_info($b)['off'], (int) !empty($b['thumb'])] <=> [deal_info($a)['off'], (int) !empty($a['thumb'])]);
        return array_slice($rows, 0, $limit);
    }

    /** Simple query for rails and blocks. */
    public static function search(array $f, int $page = 1, int $perPage = self::PER_PAGE): array
    {
        $f['sort'] ??= 'popular';
        return self::listing($f, $page, $perPage);
    }

    public static function rail(array $f, int $limit = 12): array
    {
        [$w, $params] = self::baseWhere($f);
        if (!empty($f['priced'])) {
            $w .= ' AND COALESCE(p.price, p.market_price) IS NOT NULL';
        }
        if (isset($f['pmax'])) {
            $w .= ' AND COALESCE(p.price, p.market_price) <= ' . (float) $f['pmax'];
        }
        $hasPrice = 'CASE WHEN COALESCE(p.price, p.market_price) IS NOT NULL THEN 0 ELSE 1 END';
        $hasPhoto = 'CASE WHEN EXISTS (SELECT 1 FROM product_images i WHERE i.product_id = p.id) THEN 0 WHEN p.rep_image IS NOT NULL THEN 1 ELSE 2 END';
        $order = match ($f['sort'] ?? 'popular') {
            'newest' => 'p.created_at DESC, p.id DESC',
            'price_asc' => 'COALESCE(p.price, p.market_price) ASC, p.id',
            'price_desc' => "$hasPhoto, COALESCE(p.price, p.market_price) DESC, p.id",
            default => "$hasPrice, $hasPhoto, p.is_featured DESC, p.created_at DESC, p.id DESC",
        };
        return DB::all(self::selectSql() . " WHERE $w ORDER BY $order LIMIT " . (int) $limit, $params + self::nowParams());
    }

    private static function fetchOrdered(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $ph = [];
        $params = self::nowParams();
        foreach (array_values($ids) as $i => $id) {
            $ph[] = ":id$i";
            $params[":id$i"] = (int) $id;
        }
        $rows = array_column(DB::all(self::selectSql() . ' WHERE p.id IN (' . implode(',', $ph) . ')', $params), null, 'id');
        return array_values(array_filter(array_map(fn ($id) => $rows[$id] ?? null, $ids)));
    }

    public static function byIdsOrdered(array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        [$w] = self::baseWhere([]);
        $rows = self::fetchOrdered($ids);
        return array_values(array_filter($rows, fn ($r) => $r['status'] === 'published' && (!is_prod() || !$r['is_demo'])));
    }

    public static function findPublic(string $slug): ?array
    {
        return DB::one(self::selectSql() . ' WHERE p.slug = :slug AND ' . self::visibleWhere(), [':slug' => $slug] + self::nowParams());
    }

    public static function related(array $product, int $limit = 12): array
    {
        return DB::all(self::selectSql() . ' WHERE ' . self::visibleWhere() . ' AND p.id <> :id AND p.category_id = :cat ORDER BY p.is_featured DESC, p.created_at DESC LIMIT ' . $limit, [
            ':id' => $product['id'], ':cat' => (int) $product['category_id'],
        ] + self::nowParams());
    }

    /** Same department, different subcategory (e.g. accessories for a console). */
    public static function alsoFrom(array $product, int $limit = 12): array
    {
        $cat = Catalog::find((int) $product['category_id']);
        if (!$cat) {
            return [];
        }
        $dept = $cat['parent_id'] ?: $cat['id'];
        $ids = array_diff(Catalog::idsWithChildren($dept), [(int) $product['category_id']]);
        if (!$ids) {
            return [];
        }
        return self::rail(['categories' => $ids, 'exclude' => (int) $product['id']], $limit);
    }

    /**
     * Product-page carousels with no product repeated across them:
     * similar (same subcategory), brand, accessories for the department, and other picks.
     * @return array<string,array>
     */
    public static function pdpRails(array $product): array
    {
        $seen = [(int) $product['id']];
        $take = function (array $rows, int $n) use (&$seen): array {
            $out = [];
            foreach ($rows as $r) {
                if (count($out) >= $n) {
                    break;
                }
                if (!in_array((int) $r['id'], $seen, true)) {
                    $seen[] = (int) $r['id'];
                    $out[] = $r;
                }
            }
            return $out;
        };
        $rails = ['similar' => $take(self::related($product, 24), 12)];
        $rails['brand'] = $product['brand'] ? $take(self::rail(['brand' => $product['brand'], 'exclude_ids' => $seen], 24), 12) : [];
        $cat = Catalog::find((int) $product['category_id']);
        $dept = $cat ? Catalog::find((int) ($cat['parent_id'] ?: $cat['id'])) : null;
        $accSlugs = match ($dept['slug'] ?? '') {
            'computing' => ['laptop-accessories', 'keyboards-mice', 'external-storage', 'cables-adapters-hubs'],
            'phones-tablets' => ['mobile-accessories', 'earbuds-audio', 'smartwatches-wearables'],
            'gaming' => ['controllers-console-accessories', 'gaming-headsets', 'gaming-mice', 'gaming-keyboards'],
            'monitors-displays' => ['cables-adapters-hubs', 'streaming-devices', 'speakers-soundbars'],
            'cameras-photography' => ['tripods-gimbals-lighting', 'lenses', 'external-storage'],
            'networking' => ['cables-racks', 'access-points', 'ups'],
            'printers-office' => ['ink-toner-paper', 'cables-adapters-hubs'],
            'cctv-security' => ['dvr-nvr', 'hard-drives', 'cables-racks'],
            'components-storage' => ['pc-cases-cooling', 'power-supplies', 'memory-ram'],
            default => ['cables-adapters-hubs', 'keyboards-mice', 'surge-protection'],
        };
        $accIds = [];
        foreach ($accSlugs as $slug) {
            $c = DB::one('SELECT id FROM categories WHERE slug = ?', [$slug]);
            if ($c && (int) $c['id'] !== (int) $product['category_id']) {
                $accIds[] = (int) $c['id'];
            }
        }
        $rails['accessories'] = $accIds ? $take(self::rail(['categories' => $accIds, 'exclude_ids' => $seen, 'priced' => true], 24), 12) : [];
        $rails['more'] = $take(self::alsoFrom($product, 30), 12);
        return $rails;
    }

    /** Visible products attached to one promotion, own-photo first. */
    public static function inPromotion(int $promotionId, int $limit = 12): array
    {
        return DB::all(self::selectSql() . ' WHERE ' . self::visibleWhere() . ' AND p.id IN (SELECT product_id FROM promotion_products WHERE promotion_id = :pid)
            ORDER BY (SELECT COUNT(*) FROM product_images i WHERE i.product_id = p.id) DESC, p.id LIMIT ' . (int) $limit, [':pid' => $promotionId] + self::nowParams());
    }

    /** Large photo for feature panels: own photo first, else the larger similar-model photo. */
    public static function largePhoto(array $p): ?string
    {
        $own = DB::value('SELECT path_large FROM product_images WHERE product_id = ? ORDER BY sort_order, id LIMIT 1', [(int) $p['id']]);
        if ($own) {
            return (string) $own;
        }
        return !empty($p['rep_image']) ? str_replace('-sm.jpg', '.jpg', (string) $p['rep_image']) : ($p['thumb'] ?? null);
    }

    public static function byIds(array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        // Cart and checkout read prices here: the active promotional price must be included, exactly as on the cards.
        $n = now();
        $rows = DB::all("SELECT p.id, p.name, p.slug, p.brand, p.model, p.price, p.market_price, p.availability, p.stock_qty, p.listing_type, p.category_id,
            COALESCE((SELECT path_small FROM product_images i WHERE i.product_id = p.id ORDER BY sort_order, id LIMIT 1), p.rep_image) AS thumb,
            (SELECT pp.promo_price FROM promotion_products pp JOIN promotions pr ON pr.id = pp.promotion_id
               WHERE pp.product_id = p.id AND pr.is_approved = 1 AND pp.promo_price IS NOT NULL
               AND (pr.starts_at IS NULL OR pr.starts_at <= ?) AND (pr.ends_at IS NULL OR pr.ends_at >= ?)
               ORDER BY pr.id DESC LIMIT 1) AS promo_price
            FROM products p WHERE p.id IN ($in) AND " . self::visibleWhere(), array_merge([$n, $n], $ids));
        return array_column($rows, null, 'id');
    }

    public static function images(int $productId): array
    {
        return DB::all('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$productId]);
    }

    public static function brands(?array $categoryIds = null, bool $refurb = false): array
    {
        $sql = 'SELECT p.brand, COUNT(*) AS n FROM products p WHERE ' . self::visibleWhere() . " AND p.brand IS NOT NULL AND p.brand <> '' AND p.brand <> 'Generic'"
            . ($refurb ? " AND p.item_condition = 'Refurbished'" : '');
        $params = [];
        if ($categoryIds) {
            $sql .= ' AND p.category_id IN (' . implode(',', array_fill(0, count($categoryIds), '?')) . ')';
            $params = array_values($categoryIds);
        }
        return DB::all($sql . ' GROUP BY p.brand ORDER BY n DESC, p.brand', $params);
    }

    /** Typeahead suggestions. */
    public static function suggest(string $q, int $limit = 8): array
    {
        [$w, $params] = self::baseWhere(['q' => $q]);
        return DB::all(self::selectSql() . " WHERE $w ORDER BY p.is_featured DESC, p.name LIMIT " . (int) $limit, $params + self::nowParams());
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
        return (bool) DB::value('SELECT COUNT(*) FROM products p WHERE ' . self::visibleWhere() . ' AND (p.price IS NOT NULL OR p.market_price IS NOT NULL)');
    }
}
