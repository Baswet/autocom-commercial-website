<?php
declare(strict_types=1);

namespace App\Core;

/** Customer (shopper) accounts. Separate from staff Auth: different session key, table and pages. */
final class Customer
{
    public const MAX_ATTEMPTS = 6;

    public static function id(): ?int
    {
        return !empty($_SESSION['cid']) ? (int) $_SESSION['cid'] : null;
    }

    public static function user(): ?array
    {
        static $cache = [];
        $id = self::id();
        if (!$id) {
            return null;
        }
        if (!array_key_exists($id, $cache)) {
            $cache[$id] = DB::one('SELECT id, name, email, phone, town, address, created_at FROM customers WHERE id = ? AND is_active = 1', [$id]);
            if (!$cache[$id]) {
                unset($_SESSION['cid']);
            }
        }
        return $cache[$id];
    }

    /** @return array{ok:bool,error?:string,id?:int} */
    public static function register(string $name, string $email, ?string $phone, string $password): array
    {
        $email = strtolower(trim($email));
        if (DB::value('SELECT id FROM customers WHERE email = ?', [$email])) {
            return ['ok' => false, 'error' => 'An account with this email already exists. Please sign in instead.'];
        }
        $id = DB::insert('customers', [
            'name' => $name, 'email' => $email, 'phone' => $phone, 'password_hash' => Auth::hash($password),
            'is_active' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        self::loginAs($id);
        return ['ok' => true, 'id' => $id];
    }

    /** @return array{ok:bool,error?:string} */
    public static function attempt(string $email, string $password): array
    {
        $email = strtolower(trim($email));
        $bucket = 'cust-login:' . hash('sha256', ip_hash() . '|' . $email);
        if (RateLimiter::tooMany($bucket, self::MAX_ATTEMPTS, 900)) {
            return ['ok' => false, 'error' => 'Too many sign-in attempts. Please wait 15 minutes and try again.'];
        }
        $row = DB::one('SELECT id, password_hash FROM customers WHERE email = ? AND is_active = 1', [$email]);
        $hash = $row['password_hash'] ?? Auth::hash(bin2hex(random_bytes(8)));
        if (!$row || !password_verify($password, $hash)) {
            RateLimiter::hit($bucket);
            return ['ok' => false, 'error' => 'Email or password is incorrect.'];
        }
        RateLimiter::clear($bucket);
        self::loginAs((int) $row['id']);
        return ['ok' => true];
    }

    private static function loginAs(int $id): void
    {
        session_regenerate_id(true);
        Csrf::rotate();
        $_SESSION['cid'] = $id;
        DB::update('customers', ['last_login_at' => now()], 'id = ?', [$id]);
        // Attach any guest orders placed in this session to the new account.
        foreach ($_SESSION['guest_orders'] ?? [] as $ref) {
            DB::exec('UPDATE orders SET customer_id = ? WHERE reference = ? AND customer_id IS NULL', [$id, $ref]);
        }
    }

    public static function logout(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        unset($_SESSION['cid'], $_SESSION['guest_orders']);
        session_regenerate_id(true);
        Csrf::rotate();
        $_SESSION['cart'] = $cart;
    }

    /** Redirect to sign-in (remembering where to come back) unless signed in. */
    public static function require(string $return = '/account'): array
    {
        $u = self::user();
        if (!$u) {
            flash('info', 'Please sign in to continue.');
            redirect('/account/login?return=' . rawurlencode($return));
        }
        return $u;
    }

    public static function wishlistIds(): array
    {
        static $ids = null;
        if ($ids === null) {
            $ids = self::id() ? array_map('intval', array_column(DB::all('SELECT product_id FROM wishlist WHERE customer_id = ?', [self::id()]), 'product_id')) : [];
        }
        return $ids;
    }
}
