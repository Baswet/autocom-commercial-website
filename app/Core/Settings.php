<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Key/value business settings. Each value carries a verified flag so unconfirmed
 * business facts are never published in production.
 */
final class Settings
{
    private static ?array $cache = null;

    /** Definitions drive the admin form. type: text|textarea|url|tel|email */
    public const FIELDS = [
        'Identity' => [
            'business_name' => ['Trading name', 'text'],
            'legal_name' => ['Registered business name', 'text'],
            'tagline' => ['Short tagline', 'text'],
        ],
        'Contact' => [
            'phone' => ['Telephone', 'tel'],
            'phone_secondary' => ['Second telephone', 'tel'],
            'whatsapp_number' => ['WhatsApp number (e.g. 07XX XXX XXX)', 'tel'],
            'email' => ['Email address', 'email'],
        ],
        'Location' => [
            'address_line' => ['Street / building', 'text'],
            'address_detail' => ['Floor & shop/room numbers', 'text'],
            'landmark' => ['Nearby landmark', 'text'],
            'city' => ['Town', 'text'],
            'map_url' => ['Google Maps link', 'url'],
            'opening_hours' => ['Opening hours (one line per day range)', 'textarea'],
        ],
        'Social' => [
            'facebook_url' => ['Facebook page URL', 'url'],
            'instagram_url' => ['Instagram URL', 'url'],
            'tiktok_url' => ['TikTok URL', 'url'],
            'youtube_url' => ['YouTube URL', 'url'],
            'x_url' => ['X (Twitter) URL', 'url'],
            'linkedin_url' => ['LinkedIn URL', 'url'],
        ],
        'Policies' => [
            'warranty_policy' => ['Warranty policy', 'textarea'],
            'returns_policy' => ['Returns & exchanges', 'textarea'],
            'delivery_policy' => ['Delivery coverage & charges', 'textarea'],
            'payment_methods' => ['Accepted payment methods', 'textarea'],
        ],
        'Checkout & delivery' => [
            'delivery_fee' => ['Standard delivery fee in KES (number only; leave empty to quote by phone)', 'text'],
            'delivery_areas' => ['Delivery areas and times (shown at checkout)', 'textarea'],
            'order_note' => ['Note shown after an order is placed', 'textarea'],
        ],
        'Homepage' => [
            'trust_highlights' => ['Service highlights (one per line, max 4)', 'textarea'],
            'why_shop' => ['"Why shop with AutoCom" points (Title | description, one per line)', 'textarea'],
            'about_text' => ['About AutoCom (paragraphs)', 'textarea'],
        ],
        'SEO' => [
            'seo_home_title' => ['Homepage title', 'text'],
            'seo_home_description' => ['Homepage meta description', 'textarea'],
        ],
    ];

    private static function load(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            foreach (DB::all('SELECT setting_key, setting_value, is_verified FROM settings') as $r) {
                self::$cache[$r['setting_key']] = ['v' => $r['setting_value'], 'ok' => (bool) $r['is_verified']];
            }
        }
        return self::$cache;
    }

    public static function get(string $key): ?string
    {
        $v = self::load()[$key]['v'] ?? null;
        return ($v === null || trim($v) === '') ? null : $v;
    }

    public static function isVerified(string $key): bool
    {
        return self::load()[$key]['ok'] ?? false;
    }

    public static function verified(string $key): ?string
    {
        return self::isVerified($key) ? self::get($key) : null;
    }

    /** What the public site may show: verified only in production; anything in development. */
    public static function public(string $key): ?string
    {
        return Env::isProduction() ? self::verified($key) : self::get($key);
    }

    public static function set(string $key, ?string $value, bool $verified): void
    {
        $exists = DB::value('SELECT COUNT(*) FROM settings WHERE setting_key = ?', [$key]);
        $row = ['setting_value' => $value, 'is_verified' => $verified ? 1 : 0, 'updated_at' => now()];
        if ($exists) {
            DB::update('settings', $row, 'setting_key = ?', [$key]);
        } else {
            DB::insert('settings', ['setting_key' => $key] + $row);
        }
        self::$cache = null;
    }

    public static function all(): array
    {
        return self::load();
    }

    public static function flush(): void
    {
        self::$cache = null;
    }
}
