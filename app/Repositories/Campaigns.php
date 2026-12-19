<?php
declare(strict_types=1);

namespace App\Repositories;

/** Campaign compositions (app/Banners/campaigns.php) resolved with live product data. */
final class Campaigns
{
    private static ?array $all = null;
    private static array $products = [];

    /** Product with its live price and best photo, or null when it is not on sale. */
    public static function product(string $slug): ?array
    {
        if (!array_key_exists($slug, self::$products)) {
            $p = Products::findPublic($slug);
            if ($p && shown_price($p) !== null) {
                $p['shown'] = shown_price($p);
                $p['large'] = Products::largePhoto($p);
            } else {
                $p = null;
            }
            self::$products[$slug] = $p;
        }
        return self::$products[$slug];
    }

    public static function get(string $key): ?array
    {
        self::$all ??= require BASE_PATH . '/app/Banners/campaigns.php';
        $c = self::$all[$key] ?? null;
        if (!$c) {
            return null;
        }
        $c['key'] = $key;
        $c['items'] = array_values(array_filter(array_map([self::class, 'product'], $c['products'] ?? [])));
        // Art pieces tied to a product are dropped if that product is not on sale (a plain path stays as is).
        $c['art'] = is_string($c['art'] ?? null) ? $c['art'] : array_values(array_filter(array_map(function ($a) {
            if (!is_array($a)) {
                return $a;
            }
            $p = isset($a[1]) ? self::product($a[1]) : null;
            return (!isset($a[1]) || $p) ? ['src' => $a[0], 'p' => $p] : null;
        }, (array) ($c['art'] ?? []))));
        if (!empty($c['product'])) {
            $c['main'] = self::product($c['product']);
            if (!$c['main']) {
                return null;
            }
        }
        return $c;
    }

    /** @return string[] */
    public static function keys(): array
    {
        self::$all ??= require BASE_PATH . '/app/Banners/campaigns.php';
        return array_keys(self::$all);
    }
}
