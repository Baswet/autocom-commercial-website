<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public const MAX_ATTEMPTS = 5;
    public const WINDOW_MINUTES = 15;

    public static function hash(string $password): string
    {
        return defined('PASSWORD_ARGON2ID')
            ? password_hash($password, PASSWORD_ARGON2ID)
            : password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /** @return array{ok:bool,error?:string} */
    public static function attempt(string $email, string $password): array
    {
        $email = strtolower(trim($email));
        $bucket = 'login:' . hash('sha256', ip_hash() . '|' . $email); // fixed length (fits rate_limits.bucket)
        $ipBucket = 'login-ip:' . substr(ip_hash(), 0, 64);
        if (RateLimiter::tooMany($bucket, self::MAX_ATTEMPTS, self::WINDOW_MINUTES * 60)
            || RateLimiter::tooMany($ipBucket, self::MAX_ATTEMPTS * 4, self::WINDOW_MINUTES * 60)) {
            Audit::log('login_throttled', 'user', null, $email);
            return ['ok' => false, 'error' => 'Too many sign-in attempts. Please wait 15 minutes and try again.'];
        }

        $user = DB::one('SELECT * FROM users WHERE email = ? AND is_active = 1', [$email]);
        // Always run a verify to keep timing similar for unknown accounts.
        $hash = $user['password_hash'] ?? self::hash(bin2hex(random_bytes(8)));
        if (!$user || !password_verify($password, $hash)) {
            RateLimiter::hit($bucket);
            RateLimiter::hit($ipBucket);
            Audit::log('login_failed', 'user', null, $email);
            return ['ok' => false, 'error' => 'Email or password is incorrect.'];
        }

        if (password_needs_rehash($user['password_hash'], defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT)) {
            DB::update('users', ['password_hash' => self::hash($password)], 'id = ?', [$user['id']]);
        }

        RateLimiter::clear($bucket);
        session_regenerate_id(true);
        Csrf::rotate();
        $_SESSION['uid'] = (int) $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['ua'] = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        DB::update('users', ['last_login_at' => now()], 'id = ?', [$user['id']]);
        Audit::log('login', 'user', (int) $user['id']);
        return ['ok' => true];
    }

    public static function logout(): void
    {
        if (self::id()) {
            Audit::log('logout', 'user', self::id());
        }
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function id(): ?int
    {
        if (empty($_SESSION['uid'])) {
            return null;
        }
        if (($_SESSION['ua'] ?? '') !== hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '')) {
            return null;
        }
        return (int) $_SESSION['uid'];
    }

    public static function user(): ?array
    {
        static $u = false;
        if ($u === false) {
            $u = self::id() ? DB::one('SELECT id, email, name, role FROM users WHERE id = ? AND is_active = 1', [self::id()]) : null;
        }
        return $u;
    }

    /** Guard for every admin route. Expand roles here when staff accounts are added. */
    public static function requireRole(array $roles = ['owner']): void
    {
        $user = self::user();
        if (!$user) {
            redirect('/admin/login');
        }
        if (!in_array($user['role'], $roles, true)) {
            http_response_code(403);
            exit('Forbidden');
        }
    }
}
