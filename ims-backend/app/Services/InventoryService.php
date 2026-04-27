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

            if ($item->quantity < $quantity) {
                throw new InventoryOperationException('Requested quantity exceeds available stock.');
            }

            $item->quantity -= $quantity;

            if ($item->quantity === 0) {
                $item->status = Item::STATUS_BORROWED;
            }

            $item->save();

            return BorrowRecord::query()->create([
                'item_id' => $item->id,
                'borrower_name' => Arr::get($data, 'borrower_name'),
                'borrower_contact' => Arr::get($data, 'borrower_contact'),
                'quantity' => $quantity,
                'borrowed_at' => now(),
                'expected_return_at' => Arr::get($data, 'expected_return_at'),
                'status' => BorrowRecord::STATUS_BORROWED,
                'created_by' => Arr::get($data, 'created_by'),
            ]);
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

            if ($borrowRecord->returned_at !== null || $borrowRecord->status === BorrowRecord::STATUS_RETURNED) {
                throw new InventoryOperationException('Item has already been returned.');
            }

            $item = Item::query()
                ->whereKey($borrowRecord->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $item->quantity += $borrowRecord->quantity;
            $item->status = Item::STATUS_IN_STORE;
            $item->save();

            $borrowRecord->returned_at = now();
            $borrowRecord->status = BorrowRecord::STATUS_RETURNED;
            $borrowRecord->save();

            return $borrowRecord->refresh();
        });
    }
}
