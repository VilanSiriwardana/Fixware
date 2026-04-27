<?php

namespace App\Services;

use App\Exceptions\InventoryOperationException;
use App\Models\BorrowRecord;
use App\Models\Item;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    /**
     * @throws InventoryOperationException
     * @throws ModelNotFoundException
     */
    public function borrowItem(int $itemId, int $quantity, array $data): BorrowRecord
    {
        if ($quantity <= 0) {
            throw new InventoryOperationException('Borrow quantity must be greater than zero.');
        }

        return DB::transaction(function () use ($itemId, $quantity, $data): BorrowRecord {
            $item = Item::query()
                ->whereKey($itemId)
                ->lockForUpdate()
                ->firstOrFail();

            $oldItemState = [
                'quantity' => $item->quantity,
                'status' => $item->status,
            ];

            if ($item->quantity < $quantity) {
                throw new InventoryOperationException('Requested quantity exceeds available stock.');
            }

            $item->quantity -= $quantity;

            if ($item->quantity === 0) {
                $item->status = Item::STATUS_BORROWED;
            }

            Item::withoutEvents(function () use ($item): void {
                $item->save();
            });

            $borrowRecord = BorrowRecord::query()->create([
                'item_id' => $item->id,
                'borrower_name' => Arr::get($data, 'borrower_name'),
                'borrower_contact' => Arr::get($data, 'borrower_contact'),
                'quantity' => $quantity,
                'borrowed_at' => now(),
                'expected_return_at' => Arr::get($data, 'expected_return_at'),
                'status' => BorrowRecord::STATUS_BORROWED,
                'created_by' => Arr::get($data, 'created_by'),
            ]);

            $newItemState = [
                'quantity' => $item->quantity,
                'status' => $item->status,
            ];

            $this->auditLogService->log(
                action: AuditLogService::ACTION_ITEM_BORROWED,
                entityType: AuditLogService::ENTITY_ITEM,
                entityId: $item->id,
                oldValue: $oldItemState,
                newValue: $newItemState,
            );

            $this->auditLogService->log(
                action: AuditLogService::ACTION_BORROW_CREATED,
                entityType: AuditLogService::ENTITY_BORROW,
                entityId: $borrowRecord->id,
                oldValue: null,
                newValue: [
                    'item_id' => $borrowRecord->item_id,
                    'quantity' => $borrowRecord->quantity,
                    'status' => $borrowRecord->status,
                    'borrowed_at' => optional($borrowRecord->borrowed_at)->toISOString(),
                    'expected_return_at' => optional($borrowRecord->expected_return_at)->toISOString(),
                    'created_by' => $borrowRecord->created_by,
                ],
            );

            return $borrowRecord;
        });
    }

    /**
     * @throws InventoryOperationException
     * @throws ModelNotFoundException
     */
    public function returnItem(int $borrowId): BorrowRecord
    {
        return DB::transaction(function () use ($borrowId): BorrowRecord {
            $borrowRecord = BorrowRecord::query()
                ->whereKey($borrowId)
                ->lockForUpdate()
                ->firstOrFail();

            $oldBorrowState = [
                'status' => $borrowRecord->status,
                'returned_at' => optional($borrowRecord->returned_at)->toISOString(),
                'quantity' => $borrowRecord->quantity,
            ];

            if ($borrowRecord->returned_at !== null || $borrowRecord->status === BorrowRecord::STATUS_RETURNED) {
                throw new InventoryOperationException('Item has already been returned.');
            }

            $item = Item::query()
                ->whereKey($borrowRecord->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldItemState = [
                'quantity' => $item->quantity,
                'status' => $item->status,
            ];

            $item->quantity += $borrowRecord->quantity;
            $item->status = Item::STATUS_IN_STORE;

            Item::withoutEvents(function () use ($item): void {
                $item->save();
            });

            $borrowRecord->returned_at = now();
            $borrowRecord->status = BorrowRecord::STATUS_RETURNED;
            $borrowRecord->save();

            $newItemState = [
                'quantity' => $item->quantity,
                'status' => $item->status,
            ];

            $newBorrowState = [
                'status' => $borrowRecord->status,
                'returned_at' => optional($borrowRecord->returned_at)->toISOString(),
                'quantity' => $borrowRecord->quantity,
            ];

            $this->auditLogService->log(
                action: AuditLogService::ACTION_ITEM_RETURNED,
                entityType: AuditLogService::ENTITY_ITEM,
                entityId: $item->id,
                oldValue: $oldItemState,
                newValue: $newItemState,
            );

            $this->auditLogService->log(
                action: AuditLogService::ACTION_BORROW_UPDATED,
                entityType: AuditLogService::ENTITY_BORROW,
                entityId: $borrowRecord->id,
                oldValue: $oldBorrowState,
                newValue: $newBorrowState,
            );

            return $borrowRecord->refresh();
        });
    }
}
