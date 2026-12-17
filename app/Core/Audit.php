<?php
declare(strict_types=1);

namespace App\Core;

final class Audit
{
    public static function log(string $action, ?string $entity = null, ?int $entityId = null, ?string $details = null): void
    {
        DB::insert('audit_log', [
            'user_id' => Auth::id(),
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'details' => $details !== null ? mb_substr($details, 0, 500) : null,
            'ip_hash' => PHP_SAPI === 'cli' ? null : ip_hash(),
            'created_at' => now(),
        ]);
    }
}
