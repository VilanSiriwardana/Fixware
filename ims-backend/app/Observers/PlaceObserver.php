<?php

namespace App\Observers;

use App\Models\Place;
use App\Services\AuditLogService;

class PlaceObserver
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function created(Place $place): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_PLACE_CREATED,
            entityType: AuditLogService::ENTITY_PLACE,
            entityId: $place->id,
            oldValue: null,
            newValue: [
                'cupboard_id' => $place->cupboard_id,
                'name' => $place->name,
                'code' => $place->code,
                'description' => $place->description,
            ],
        );
    }

    public function deleted(Place $place): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_PLACE_DELETED,
            entityType: AuditLogService::ENTITY_PLACE,
            entityId: $place->id,
            oldValue: [
                'cupboard_id' => $place->cupboard_id,
                'name' => $place->name,
                'code' => $place->code,
                'description' => $place->description,
            ],
            newValue: null,
        );
    }
}
