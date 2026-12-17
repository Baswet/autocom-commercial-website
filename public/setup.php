<?php
declare(strict_types=1);
/**
 * One-time installer for hosts without SSH/Terminal.
 * Requires SETUP_TOKEN in .env (long random string) and ?token=<that value>.
 * Step 1 runs migrations + seeds (idempotent, never deletes data). Step 2 lets the owner create the
 * admin account with their own password. Then it writes storage/setup.lock and refuses to run again.
 * DELETE THIS FILE after setup.
 */
define('AUTOCOM_WEB_SETUP', true);
require_once dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Auth;
use App\Core\DB;
use App\Core\Env;

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
$lock = BASE_PATH . '/storage/setup.lock';
$token = (string) Env::get('SETUP_TOKEN', '');
if (is_file($lock) || strlen($token) < 32 || !hash_equals($token, (string) ($_GET['token'] ?? ''))) {
    http_response_code(404);
    exit('Not found');
}
set_time_limit(600);
$step = $_POST['step'] ?? '';
$msg = [];
$err = '';
if ($step === 'install') {
    ob_start();
    $argv = ['seed.php'];
    App\Core\Migrator::run(function ($m) use (&$msg) { $msg[] = $m; });
    include BASE_PATH . '/bin/seed.php';
    include BASE_PATH . '/bin/seed-catalogue.php';
    $msg[] = trim((string) ob_get_clean());
} elseif ($step === 'admin') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $name = trim((string) ($_POST['name'] ?? 'Owner'));
    $pw = (string) ($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Enter a valid email address.';
    } elseif (strlen($pw) < 12 || $pw !== ($_POST['password_confirm'] ?? '')) {
        $err = 'Password must be at least 12 characters and both entries must match.';
    } elseif (DB::value('SELECT COUNT(*) FROM users')) {
        $err = 'An admin account already exists. Setup is closed.';
        file_put_contents($lock, date('c'));
    } else {
        DB::insert('users', ['email' => $email, 'name' => $name ?: 'Owner', 'password_hash' => Auth::hash($pw), 'role' => 'owner', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);
        file_put_contents($lock, date('c'));
        $msg[] = 'Owner account created. Setup is now locked — sign in at /admin/login.';
    }
}
$hasTables = false;
try { $hasTables = (bool) DB::value("SELECT COUNT(*) FROM products"); } catch (Throwable $e) { }
$q = '?token=' . rawurlencode($token);
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>AutoCom setup</title>
<style>body{font:15px/1.5 system-ui,sans-serif;max-width:560px;margin:40px auto;padding:0 16px}input,button{font:inherit;padding:8px;width:100%;margin:4px 0 12px;box-sizing:border-box}button{background:#0b4ea2;color:#fff;border:0;border-radius:6px;cursor:pointer}pre{background:#f3f3f5;padding:10px;white-space:pre-wrap}.err{color:#b00020}</style></head><body>
<h1>AutoCom setup</h1>
<?php if ($msg): ?><pre><?= htmlspecialchars(implode("\n", $msg)) ?></pre><?php endif; ?>
<?php if ($err): ?><p class="err"><?= htmlspecialchars($err) ?></p><?php endif; ?>
<?php if (!is_file($lock)): ?>
<h2>1. Install database &amp; catalogue</h2>
<p><?= $hasTables ? 'Database is installed. Re-running is safe (nothing is overwritten).' : 'Creates the tables and loads categories, products and banners.' ?></p>
<form method="post" action="<?= htmlspecialchars($q) ?>"><input type="hidden" name="step" value="install"><button>Run install</button></form>
<?php if ($hasTables): ?>
<h2>2. Create the owner admin account</h2>
<form method="post" action="<?= htmlspecialchars($q) ?>" autocomplete="off">
<input type="hidden" name="step" value="admin">
<label>Name<input name="name" required></label>
<label>Email<input name="email" type="email" required></label>
<label>Password (min 12 characters)<input name="password" type="password" required minlength="12" autocomplete="new-password"></label>
<label>Confirm password<input name="password_confirm" type="password" required minlength="12" autocomplete="new-password"></label>
<button>Create admin and lock setup</button></form>
<?php endif; endif; ?>
</body></html>
