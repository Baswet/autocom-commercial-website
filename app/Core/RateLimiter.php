<?php
declare(strict_types=1);

namespace App\Core;

final class RateLimiter
{
    private static function key(string $bucket): string
    {
        return strlen($bucket) > 120 ? substr($bucket, 0, 40) . hash('sha256', $bucket) : $bucket;
    }

    public static function tooMany(string $bucket, int $max, int $windowSeconds): bool
    {
        $since = date('Y-m-d H:i:s', time() - $windowSeconds);
        return (int) DB::value('SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND created_at > ?', [self::key($bucket), $since]) >= $max;
    }

    public static function hit(string $bucket): void
    {
        DB::insert('rate_limits', ['bucket' => self::key($bucket), 'created_at' => now()]);
        if (random_int(1, 50) === 1) {
            DB::exec('DELETE FROM rate_limits WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
        }
    }

    public static function clear(string $bucket): void
    {
        DB::exec('DELETE FROM rate_limits WHERE bucket = ?', [self::key($bucket)]);
    }
}
