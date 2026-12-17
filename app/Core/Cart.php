<?php
declare(strict_types=1);

namespace App\Core;

use App\Repositories\Products;

/** Session shopping cart: [product_id => quantity]. Prices are always re-read from the database. */
final class Cart
{
    public const MAX_LINES = 40;
    public const MAX_QTY = 20;

    public static function raw(): array
    {
        return array_map('intval', $_SESSION['cart'] ?? []);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function add(int $id, int $qty = 1): bool
    {
        $c = self::raw();
        if (!isset($c[$id]) && count($c) >= self::MAX_LINES) {
            return false;
        }
        $c[$id] = min(self::MAX_QTY, max(1, ($c[$id] ?? 0) + $qty));
        $_SESSION['cart'] = $c;
        return true;
    }

    public static function set(int $id, int $qty): void
    {
        $c = self::raw();
        if (!isset($c[$id])) {
            return;
        }
        if ($qty <= 0) {
            unset($c[$id]);
        } else {
            $c[$id] = min(self::MAX_QTY, $qty);
        }
        $_SESSION['cart'] = $c;
    }

    public static function remove(int $id): void
    {
        $c = self::raw();
        unset($c[$id]);
        $_SESSION['cart'] = $c;
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    /**
     * Lines with live product data and totals. Products no longer visible are dropped.
     * @return array{lines:array,subtotal:float,unpriced:int,estimate:float,count:int}  estimate = indicative market value of unpriced lines
     */
    public static function summary(): array
    {
        $raw = self::raw();
        $items = Products::byIds(array_keys($raw));
        $_SESSION['cart'] = array_intersect_key($raw, $items);
        $lines = [];
        $subtotal = 0.0;
        $unpriced = 0;
        $estimate = 0.0;
        foreach ($_SESSION['cart'] as $id => $qty) {
            $p = $items[$id];
            $line = $p['price'] !== null ? (float) $p['price'] * $qty : null;
            if ($line === null) {
                $unpriced++;
                if ($p['market_price'] !== null) {
                    $estimate += (float) $p['market_price'] * $qty;
                }
            } else {
                $subtotal += $line;
            }
            $lines[] = ['p' => $p, 'qty' => $qty, 'line' => $line,
                'indicative' => $line === null && $p['market_price'] !== null ? (float) $p['market_price'] * $qty : null];
        }
        return ['lines' => $lines, 'subtotal' => $subtotal, 'unpriced' => $unpriced, 'estimate' => $estimate, 'count' => array_sum($_SESSION['cart'])];
    }
}
