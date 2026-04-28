<?php

namespace App\Observers;

use App\Models\Cupboard;
use App\Services\AuditLogService;

class CupboardObserver
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function created(Cupboard $cupboard): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_CUPBOARD_CREATED,
            entityType: AuditLogService::ENTITY_CUPBOARD,
            entityId: $cupboard->id,
            oldValue: null,
            newValue: [
                'name' => $cupboard->name,
                'location' => $cupboard->location,
                'description' => $cupboard->description,
            ],
        );
    }

    public function deleted(Cupboard $cupboard): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_CUPBOARD_DELETED,
            entityType: AuditLogService::ENTITY_CUPBOARD,
            entityId: $cupboard->id,
            oldValue: [
                'name' => $cupboard->name,
                'location' => $cupboard->location,
                'description' => $cupboard->description,
            ],
            newValue: null,
        );
    }
}
