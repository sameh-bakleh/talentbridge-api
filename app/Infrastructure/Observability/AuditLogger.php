<?php

namespace App\Infrastructure\Observability;

use App\Infrastructure\Persistence\Models\AuditLog;
use App\Infrastructure\Persistence\Models\User;

final class AuditLogger
{
    public function log(?User $user, string $action, string $entityType, ?int $entityId = null, array $metadata = []): void
    {
        AuditLog::query()->create([
            'user_id' => $user?->id,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'metadata' => $metadata,
        ]);
    }
}
