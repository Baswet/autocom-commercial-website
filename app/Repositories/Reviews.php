<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\DB;

/** Customer reviews. Only approved reviews count towards ratings; nothing is shown until staff approve it. */
final class Reviews
{
    public const MIN_BODY = 10;

    /** @return array{avg:float,count:int,dist:array<int,int>} */
    public static function summary(int $productId): array
    {
        $dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach (DB::all("SELECT rating, COUNT(*) AS n FROM reviews WHERE product_id = ? AND status = 'approved' GROUP BY rating", [$productId]) as $r) {
            $dist[(int) $r['rating']] = (int) $r['n'];
        }
        $count = array_sum($dist);
        $sum = 0;
        foreach ($dist as $s => $n) {
            $sum += $s * $n;
        }
        return ['avg' => $count ? round($sum / $count, 1) : 0.0, 'count' => $count, 'dist' => $dist];
    }

    /** Approved reviews, newest first, with a short public name (first name and initial). */
    public static function approved(int $productId, int $limit = 30): array
    {
        $rows = DB::all("SELECT r.*, c.name AS customer_name FROM reviews r JOIN customers c ON c.id = r.customer_id
            WHERE r.product_id = ? AND r.status = 'approved' ORDER BY r.created_at DESC, r.id DESC LIMIT " . (int) $limit, [$productId]);
        foreach ($rows as &$r) {
            $r['display_name'] = self::publicName((string) $r['customer_name']);
        }
        unset($r);
        return $rows;
    }

    public static function publicName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = $parts[0] ?? 'Customer';
        $last = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) . '.' : '';
        return trim($first . ' ' . $last);
    }

    public static function mine(int $productId, int $customerId): ?array
    {
        return DB::one('SELECT * FROM reviews WHERE product_id = ? AND customer_id = ?', [$productId, $customerId]) ?: null;
    }

    /** True when the customer has a non-cancelled AutoCom order containing the product. */
    public static function boughtBy(int $productId, int $customerId): bool
    {
        return (bool) DB::value("SELECT 1 FROM order_items oi JOIN orders o ON o.id = oi.order_id
            WHERE o.customer_id = ? AND oi.product_id = ? AND o.status <> 'cancelled' LIMIT 1", [$customerId, $productId]);
    }

    /** CSS class for a star bar filled to the nearest half star (rs-0 … rs-10). */
    public static function starClass(float $avg): string
    {
        return 'rs-' . (int) round(max(0, min(5, $avg)) * 2);
    }
}
