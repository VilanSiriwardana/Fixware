<?php

namespace App\Observers;

use App\Models\Item;
use App\Services\AuditLogService;

class ItemObserver
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function created(Item $item): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_ITEM_CREATED,
            entityType: AuditLogService::ENTITY_ITEM,
            entityId: $item->id,
            oldValue: null,
            newValue: [
                'name' => $item->name,
                'code' => $item->code,
                'quantity' => $item->quantity,
                'status' => $item->status,
                'place_id' => $item->place_id,
                'created_by' => $item->created_by,
            ],
        );
    }

    public function updated(Item $item): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_ITEM_UPDATED,
            entityType: AuditLogService::ENTITY_ITEM,
            entityId: $item->id,
            oldValue: [
                'quantity' => $item->getOriginal('quantity'),
                'status' => $item->getOriginal('status'),
                'place_id' => $item->getOriginal('place_id'),
                'name' => $item->getOriginal('name'),
                'code' => $item->getOriginal('code'),
            ],
            newValue: [
                'quantity' => $item->quantity,
                'status' => $item->status,
                'place_id' => $item->place_id,
                'name' => $item->name,
                'code' => $item->code,
            ],
        );
    }

    public function deleted(Item $item): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_ITEM_DELETED,
            entityType: AuditLogService::ENTITY_ITEM,
            entityId: $item->id,
            oldValue: [
                'name' => $item->name,
                'code' => $item->code,
                'quantity' => $item->quantity,
                'status' => $item->status,
                'place_id' => $item->place_id,
            ],
            newValue: null,
        );
    }
}
