<?php
declare(strict_types=1);
// Usage: php bin/create-admin.php owner@example.com "Owner Name"
// Prompts for a password (min 12 chars). Re-running for an existing email resets its password.
require dirname(__DIR__) . '/app/bootstrap.php';
if (PHP_SAPI !== 'cli') {
    exit('CLI only');
}
use App\Core\Audit;
use App\Core\Auth;
use App\Core\DB;

[$_, $email, $name] = array_pad($argv, 3, null);
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php bin/create-admin.php email \"Full name\"\n");
    exit(1);
}
$password = getenv('ADMIN_PASSWORD') ?: null; // for automated test setups only
if (!$password) {
    echo 'Password (min 12 characters): ';
    if (DIRECTORY_SEPARATOR === '/') {
        system('stty -echo');
    }
    $password = trim((string) fgets(STDIN));
    if (DIRECTORY_SEPARATOR === '/') {
        system('stty echo');
    }
    echo PHP_EOL;
}
if (strlen($password) < 12) {
    fwrite(STDERR, "Password must be at least 12 characters.\n");
    exit(1);
}
$email = strtolower($email);
$existing = DB::one('SELECT id FROM users WHERE email = ?', [$email]);
if ($existing) {
    DB::update('users', ['password_hash' => Auth::hash($password), 'is_active' => 1, 'updated_at' => now()], 'id = ?', [$existing['id']]);
    Audit::log('admin_password_reset_cli', 'user', (int) $existing['id']);
    echo "Password reset for $email\n";
} else {
    $id = DB::insert('users', ['email' => $email, 'name' => $name ?: 'Owner', 'password_hash' => Auth::hash($password), 'role' => 'owner', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);
    Audit::log('admin_created_cli', 'user', $id);
    echo "Owner account created for $email\n";
}
