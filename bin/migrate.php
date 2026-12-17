<?php
declare(strict_types=1);
// Usage: php bin/migrate.php   — applies pending migrations (idempotent).
require dirname(__DIR__) . '/app/bootstrap.php';
if (PHP_SAPI !== 'cli') {
    exit('CLI only');
}
$applied = App\Core\Migrator::run(fn ($m) => print($m . PHP_EOL));
echo $applied ? 'Done.' . PHP_EOL : 'Nothing to migrate.' . PHP_EOL;
