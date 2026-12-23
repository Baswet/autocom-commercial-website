<?php
declare(strict_types=1);

use App\Core\Env;
use App\Core\Settings;

/** HTML-escape for output contexts (text and quoted attributes). */
function e(mixed $v): string
{
    return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function base_url(string $path = ''): string
{
    $base = rtrim((string) Env::get('APP_URL', ''), '/');
    return $base . '/' . ltrim($path, '/');
}

/** Site-relative URL (keeps working on any host during development). */
function url(string $path = '', array $query = []): string
{
    $u = '/' . ltrim($path, '/');
    $query = array_filter($query, fn ($v) => $v !== null && $v !== '');
    return $query ? $u . '?' . http_build_query($query) : $u;
}

function asset(string $path): string
{
    $file = BASE_PATH . '/public/assets/' . ltrim($path, '/');
    $v = is_file($file) ? substr((string) filemtime($file), -6) : '1';
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function is_prod(): bool
{
    return Env::isProduction();
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'item';
}

function format_kes(mixed $amount): string
{
    if ($amount === null || $amount === '') {
        return '';
    }
    return 'KSh ' . number_format((float) $amount, 0, '.', ',');
}

function availability_label(string $a): string
{
    return [
        'in_stock' => 'In stock',
        'limited' => 'Limited stock',
        'out_of_stock' => 'Out of stock',
        'on_request' => 'Ready to order',
        'preorder' => 'Available to order',
    ][$a] ?? 'Ask for availability';
}

function availability_options(): array
{
    return ['in_stock' => 'In stock', 'limited' => 'Limited stock', 'on_request' => 'Available on request', 'preorder' => 'Available to order', 'out_of_stock' => 'Out of stock'];
}

/** Verified business setting, or null. In development, unverified values are returned for preview. */
function biz(string $key): ?string
{
    return Settings::public($key);
}

function biz_unverified(string $key): bool
{
    return !is_prod() && Settings::get($key) !== null && !Settings::isVerified($key);
}

/** Escaped business value with an "Unverified" marker in preview builds. Returns '' when nothing may be shown. */
function biz_html(string $key, bool $nl2br = false): string
{
    $v = biz($key);
    if ($v === null) {
        return '';
    }
    $html = $nl2br ? nl2br(e($v)) : e($v);
    return biz_unverified($key) ? $html . ' <span class="tag-unverified" title="Placeholder — awaiting owner confirmation">Unverified</span>' : $html;
}

function whatsapp_link(string $message): ?string
{
    $num = Settings::verified('whatsapp_number');
    if (!$num) {
        return null; // CTA stays disabled until a verified number exists
    }
    $digits = preg_replace('/\D+/', '', $num);
    if (str_starts_with($digits, '0')) {
        $digits = '254' . substr($digits, 1);
    }
    return 'https://wa.me/' . $digits . '?text=' . rawurlencode($message);
}

function tel_link(?string $phone): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', (string) $phone);
}

function excerpt(?string $text, int $len = 160): string
{
    $t = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)) ?? '');
    return mb_strlen($t) > $len ? rtrim(mb_substr($t, 0, $len - 1)) . '…' : $t;
}

/** Parse "Key: Value" lines into pairs. */
function parse_specs(?string $specs): array
{
    $out = [];
    foreach (preg_split('/\R/', (string) $specs) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (str_contains($line, ':')) {
            [$k, $v] = array_map('trim', explode(':', $line, 2));
            $out[] = [$k, $v];
        } else {
            $out[] = ['', $line];
        }
    }
    return $out;
}

function client_ip(): string
{
    // Behind a trusted proxy configure TRUSTED_PROXY_HEADER; never trust X-Forwarded-For by default.
    $hdr = Env::get('TRUSTED_PROXY_HEADER');
    if ($hdr) {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $hdr));
        if (!empty($_SERVER[$key])) {
            return trim(explode(',', $_SERVER[$key])[0]);
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function ip_hash(): string
{
    return hash_hmac('sha256', client_ip(), (string) Env::get('APP_KEY', 'dev-key'));
}

function redirect(string $to, int $code = 303): never
{
    // Only same-site relative paths are allowed, preventing open redirects.
    if (!preg_match('#^/(?!/)#', $to)) {
        $to = '/';
    }
    header('Location: ' . $to, true, $code);
    exit;
}

function flash(string $type, string $msg): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'msg' => $msg];
}

function take_flash(): array
{
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

function old(string $key, mixed $default = ''): string
{
    return (string) ($_SESSION['_old'][$key] ?? $default);
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(App\Core\Csrf::token()) . '">';
}

function brand_name(): string
{
    return Settings::public('business_name') ?: 'AutoCom';
}

function lines(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
}

function quote_list(): array
{
    return $_SESSION['quote'] ?? [];
}

function quote_count(): int
{
    return array_sum(quote_list());
}

function icon(string $name, int $size = 20): string
{
    return App\Core\Icons::svg($name, $size);
}


/** Price to show/sort by: AutoCom's confirmed price, else the researched indicative market price. */
function shown_price(array $p): ?float
{
    $base = base_price($p);
    $promo = promo_price_of($p);
    if ($promo !== null && ($base === null || $promo < $base)) {
        return $promo; // an approved promotion within its dates: what the customer pays on cards, product page, cart and checkout
    }
    return $base;
}

/** The product's normal price, without any promotion: AutoCom's price, else the catalogue display price. */
function base_price(array $p): ?float
{
    if (isset($p['price']) && $p['price'] !== null) {
        return (float) $p['price'];
    }
    return isset($p['market_price']) && $p['market_price'] !== null ? (float) $p['market_price'] : null;
}

/** Active promotional price (already filtered by approval and dates in SQL), or null. */
function promo_price_of(array $p): ?float
{
    return isset($p['promo_price']) && $p['promo_price'] !== null && (float) $p['promo_price'] > 0 ? (float) $p['promo_price'] : null;
}

/**
 * Stock state from the real data: a maintained unit count wins over the availability label.
 * @return array{state:string,qty:?int,label:string}
 */
function stock_info(array $p): array
{
    $qty = isset($p['stock_qty']) && $p['stock_qty'] !== null && $p['stock_qty'] !== '' ? (int) $p['stock_qty'] : null;
    if ($qty !== null) {
        if ($qty <= 0) {
            return ['state' => 'out_of_stock', 'qty' => 0, 'label' => 'Out of stock'];
        }
        return ['state' => $qty <= 5 ? 'limited' : 'in_stock', 'qty' => $qty, 'label' => $qty <= 5 ? "Only $qty left" : "$qty items in stock"];
    }
    $a = (string) ($p['availability'] ?? '');
    return ['state' => $a, 'qty' => null, 'label' => availability_label($a)];
}

/** True when the price shown is an indicative market price, not AutoCom's confirmed price. */
function price_is_indicative(array $p): bool
{
    return ($p['price'] ?? null) === null && ($p['market_price'] ?? null) !== null;
}

/**
 * Deal details for a product row, or null when there is no genuine price drop.
 * A drop needs AutoCom's own price (set by staff) below the previous price recorded on an
 * approved, running promotion. Nothing is inferred from market prices.
 * @return ?array{now:float,was:float,off:int,save:float,title:string,ends:?string,desc:string,demo:bool}
 */
function deal_info(array $p): ?array
{
    if (($promo = promo_price_of($p)) !== null) {
        // Promotional price against the product's own normal price.
        $was = base_price($p) ?? 0.0;
        $now = $promo;
    } else {
        // Older promotions: a recorded genuine previous price against the current price.
        $was = isset($p['previous_price']) ? (float) $p['previous_price'] : 0.0;
        $now = isset($p['price']) && $p['price'] !== null ? (float) $p['price'] : 0.0;
    }
    if ($was <= 0 || $now <= 0 || $now >= $was) {
        return null;
    }
    [$title, $ends, $desc] = array_pad(explode('|', (string) ($p['promo'] ?? ''), 3), 3, '');
    if (is_prod() && str_starts_with($title, '[Demo]')) {
        return null; // demo promotions never show on the live site
    }
    return [
        'now' => $now, 'was' => $was, 'off' => (int) round(100 - $now / $was * 100), 'save' => $was - $now,
        'title' => preg_replace('/^\[Demo\]\s*/', '', $title), 'ends' => $ends !== '' ? $ends : null, 'desc' => $desc,
        'demo' => str_starts_with($title, '[Demo]'), 'flash' => !empty($p['promo_flash']),
    ];
}

/* ---------------- Refurbished Universe ---------------- */

/** AutoCom's proposed condition grades (labels and their customer-facing meaning). Staff assign a grade only after checking the item. */
function refurb_grades(): array
{
    return [
        'Premium' => 'Excellent cosmetic condition, with minimal visible signs of use.',
        'Excellent' => 'Very clean condition, with only minor signs of previous use.',
        'Good' => 'Fully functional with visible but clearly described cosmetic wear.',
        'Fair' => 'Functional with more noticeable cosmetic wear, disclosed before purchase.',
    ];
}

function is_refurb(array $p): bool
{
    return ($p['item_condition'] ?? 'New') === 'Refurbished';
}

/** The three Refurbished Universe collections, with the departments/categories that feed each one. */
function refurb_collections(): array
{
    return [
        'laptops' => ['label' => 'Refurbished Laptops', 'short' => 'Laptops & Computers', 'dept' => 'computing', 'icon' => 'laptop',
            'text' => 'Quality-checked laptops and desktops from business and consumer ranges.'],
        'phones' => ['label' => 'Refurbished Phones', 'short' => 'Phones & Tablets', 'dept' => 'phones-tablets', 'icon' => 'phone',
            'text' => 'iPhones, Galaxy phones, Android handsets and tablets at smarter prices.'],
        'gaming' => ['label' => 'Refurbished Gaming Universe', 'short' => 'Gaming', 'dept' => 'gaming', 'icon' => 'gamepad',
            'text' => 'Consoles, gaming laptops, controllers and gear — checked and ready to play.'],
    ];
}

/** Which collection a refurbished product belongs to: the staff choice, otherwise its category's department. */
function refurb_collection_of(array $p): ?string
{
    if (!empty($p['refurb_dept']) && isset(refurb_collections()[$p['refurb_dept']])) {
        return $p['refurb_dept'];
    }
    $cat = !empty($p['category_id']) ? \App\Repositories\Catalog::find((int) $p['category_id']) : null;
    $dept = $cat ? (\App\Repositories\Catalog::parentOf($cat) ?: $cat) : null;
    foreach (refurb_collections() as $k => $c) {
        if ($dept && $dept['slug'] === $c['dept']) {
            return $k;
        }
    }
    return null;
}

/** Department colour theme key used by the Top Deals, shortcut and brand components. */
function dept_theme(?string $slug): string
{
    return in_array($slug, ['computing', 'gaming', 'phones-tablets', 'components-storage', 'networking', 'printers-office', 'monitors-displays',
        'audio-entertainment', 'ups-power', 'cctv-security', 'smart-home', 'cameras-photography', 'software', 'accessories-peripherals', 'car-electronics'], true) ? $slug : 'deals';
}

/** A collection's labels, including the 'all' listing that brings every refurbished product together. */
function refurb_collection_info(string $key): ?array
{
    if ($key === 'all') {
        return ['label' => 'All Refurbished', 'short' => 'technology', 'dept' => 'computing', 'icon' => 'recycle',
            'text' => 'Every refurbished laptop, phone and gaming device in one place.'];
    }
    return refurb_collections()[$key] ?? null;
}
