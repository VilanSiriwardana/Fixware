<?php

namespace App\Observers;

use App\Models\BorrowRecord;
use App\Services\AuditLogService;

class BorrowRecordObserver
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function created(BorrowRecord $borrowRecord): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_BORROW_CREATED,
            entityType: AuditLogService::ENTITY_BORROW,
            entityId: $borrowRecord->id,
            oldValue: null,
            newValue: $this->snapshot($borrowRecord),
        );
    }

    public function updated(BorrowRecord $borrowRecord): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_BORROW_UPDATED,
            entityType: AuditLogService::ENTITY_BORROW,
            entityId: $borrowRecord->id,
            oldValue: [
                'item_id' => $borrowRecord->getOriginal('item_id'),
                'borrower_name' => $borrowRecord->getOriginal('borrower_name'),
                'borrower_contact' => $borrowRecord->getOriginal('borrower_contact'),
                'quantity' => $borrowRecord->getOriginal('quantity'),
                'borrowed_at' => $borrowRecord->getOriginal('borrowed_at'),
                'expected_return_at' => $borrowRecord->getOriginal('expected_return_at'),
                'returned_at' => $borrowRecord->getOriginal('returned_at'),
                'status' => $borrowRecord->getOriginal('status'),
                'created_by' => $borrowRecord->getOriginal('created_by'),
            ],
            newValue: $this->snapshot($borrowRecord),
        );
    }

    private function snapshot(BorrowRecord $borrowRecord): array
    {
        return [
            'item_id' => $borrowRecord->item_id,
            'borrower_name' => $borrowRecord->borrower_name,
            'borrower_contact' => $borrowRecord->borrower_contact,
            'quantity' => $borrowRecord->quantity,
            'borrowed_at' => optional($borrowRecord->borrowed_at)->toISOString(),
            'expected_return_at' => optional($borrowRecord->expected_return_at)->toISOString(),
            'returned_at' => optional($borrowRecord->returned_at)->toISOString(),
            'status' => $borrowRecord->status,
            'created_by' => $borrowRecord->created_by,
        ];
    }
}
