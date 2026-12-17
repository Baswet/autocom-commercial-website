<?php
declare(strict_types=1);

namespace App\Core;

final class Migrator
{
    public static function run(callable $log = null): array
    {
        $log ??= fn ($m) => null;
        $pdo = DB::pdo();
        $driver = DB::driver();
        $pk = $driver === 'mysql' ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
        $opts = $driver === 'mysql' ? 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
        $bool = $driver === 'mysql' ? 'TINYINT(1)' : 'INTEGER';

        $pdo->exec("CREATE TABLE IF NOT EXISTS migrations (name VARCHAR(190) NOT NULL PRIMARY KEY, applied_at DATETIME NOT NULL) $opts");
        $done = array_column(DB::all('SELECT name FROM migrations'), 'name');
        $applied = [];
        $files = glob(BASE_PATH . '/database/migrations/*.sql');
        sort($files);
        foreach ($files as $file) {
            $name = basename($file);
            if (in_array($name, $done, true)) {
                continue;
            }
            $sql = str_replace(['{{PK}}', '{{TABLE_OPTS}}', '{{BOOL}}'], [$pk, $opts, $bool], file_get_contents($file));
            $sql = preg_replace('/^\s*--.*$/m', '', $sql);
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            // MySQL DDL auto-commits, so each migration is applied statement-by-statement and recorded at the end.
            foreach ($statements as $stmt) {
                $pdo->exec($stmt);
            }
            DB::insert('migrations', ['name' => $name, 'applied_at' => now()]);
            $log("Applied $name");
            $applied[] = $name;
        }
        return $applied;
    }
}
