<?php
declare(strict_types=1);

namespace App\Repositories;

/**
 * Reads the banner library (app/Banners/library.php) and joins each advert to live catalogue data,
 * so any price shown in an advert is the same figure the product card, product page and cart show.
 */
final class Banners
{
    private static ?array $lib = null;
    private static array $products = [];

    private static function lib(): array
    {
        return self::$lib ??= require BASE_PATH . '/app/Banners/library.php';
    }

    /** True when the entry's optional dates include $today (Y-m-d). Entries without dates are always on. */
    public static function isOn(array $b, ?string $today = null): bool
    {
        $w = $b['when'] ?? null;
        if (!$w) {
            return true;
        }
        $t = strtotime($today ?? date('Y-m-d'));
        $md = date('m-d', $t);
        if (!empty($w['from']) && date('Y-m-d', $t) < $w['from']) return false;
        if (!empty($w['to']) && date('Y-m-d', $t) > $w['to']) return false;
        if (!empty($w['md'])) {
            $hit = false;
            foreach ($w['md'] as [$a, $z]) {
                $hit = $hit || ($md >= $a && $md <= $z);
            }
            if (!$hit) return false;
        }
        if (!empty($w['dow']) && !in_array((int) date('N', $t), $w['dow'], true)) return false;
        if (!empty($w['dom']) && ((int) date('j', $t) < $w['dom'][0] || (int) date('j', $t) > $w['dom'][1])) return false;
        return true;
    }

    /** A published product that has its own photograph (never a similar-model stand-in), with its shown price. */
    public static function product(string $slug): ?array
    {
        if (!array_key_exists($slug, self::$products)) {
            $p = Products::findPublic($slug);
            $ok = $p && !empty($p['thumb']) && !str_contains((string) $p['thumb'], 'assets/types/') && shown_price($p) !== null;
            if ($ok) {
                $imgs = Products::images((int) $p['id']);
                $p['large'] = $imgs[0]['path_large'] ?? $p['thumb'];
                $p['shown'] = shown_price($p);
            }
            self::$products[$slug] = $ok ? $p : null;
        }
        return self::$products[$slug];
    }

    private static function resolve(array $b): array
    {
        $b['chipItems'] = array_values(array_filter(array_map([self::class, 'product'], $b['chips'] ?? [])));
        $b['productItems'] = array_values(array_filter(array_map([self::class, 'product'], $b['products'] ?? [])));
        return $b;
    }

    /** Homepage hero: today's seasonal campaign (if any) first, then the rotating campaigns. */
    public static function hero(?string $today = null): array
    {
        $out = [];
        if ($s = self::season($today)) {
            $out[] = $s;
        }
        foreach (self::lib()['hero'] as $b) {
            if (self::isOn($b, $today)) {
                $out[] = self::resolve($b);
            }
        }
        return $out;
    }

    /** The first seasonal campaign whose dates include today (they are listed in priority order). */
    public static function season(?string $today = null): ?array
    {
        foreach (self::lib()['season'] as $b) {
            if (self::isOn($b, $today)) {
                $b = self::resolve($b);
                return $b['productItems'] ? $b : null;
            }
        }
        return null;
    }

    public static function strips(): array
    {
        return array_map([self::class, 'resolve'], array_values(array_filter(self::lib()['strip'], [self::class, 'isOn'])));
    }

    public static function strip(string $key): ?array
    {
        foreach (self::strips() as $s) {
            if ($s['key'] === $key) return $s;
        }
        return null;
    }

    /** Category adverts; with $exclude the advert for that category is left out (no advert for the page you are on). */
    public static function categoryAds(?string $exclude = null, int $limit = 12): array
    {
        $ads = array_values(array_filter(self::lib()['category'], fn ($a) => $a['cat'] !== $exclude));
        return array_slice($ads, 0, $limit);
    }

    public static function categoryAd(string $slug): ?array
    {
        foreach (self::lib()['category'] as $a) {
            if ($a['cat'] === $slug) return $a;
        }
        return null;
    }

    /** Product adverts. With $for (category slugs, most specific first) the best match comes first. */
    public static function productAds(array $for = [], int $limit = 5): array
    {
        $ads = [];
        foreach (self::lib()['product'] as $a) {
            if ($p = self::product($a['product'])) {
                $a['p'] = $p;
                $rank = 99;
                foreach ($for as $i => $slug) {
                    if (in_array($slug, $a['for'], true)) {
                        $rank = min($rank, $i);
                    }
                }
                $a['rank'] = $rank;
                $ads[] = $a;
            }
        }
        usort($ads, fn ($x, $y) => $x['rank'] <=> $y['rank']);
        return array_slice($ads, 0, $limit);
    }

    public static function productAd(array $for): ?array
    {
        $a = self::productAds($for, 1)[0] ?? null;
        return $a && $a['rank'] < 99 ? $a : null;
    }

    /** The category's slug followed by its parents' slugs, most specific first (for matching adverts). */
    public static function chain(?string $slug): array
    {
        $out = [];
        $c = $slug ? Catalog::category($slug) : null;
        while ($c && count($out) < 6) {
            $out[] = $c['slug'];
            $c = !empty($c['parent_id']) ? Catalog::find((int) $c['parent_id']) : null;
        }
        return $out;
    }

    /** Every entry, for the test suite and the library page in the docs. */
    public static function all(): array
    {
        return self::lib();
    }
}
