<?php

namespace App\Services;

use App\Models\Kpi\Auth\AuditLog;

class AuditLogger
{
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId,
        array $changes = []
    ) {
        AuditLog::create([
            'actor_type' => 'operator',
            'actor_id' => auth('operator')->id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'changes' => $changes,
        ]);
    }
}
