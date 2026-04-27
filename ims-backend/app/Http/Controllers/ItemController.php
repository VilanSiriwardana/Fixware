<?php

namespace App\Http\Controllers;

use App\Exceptions\InventoryOperationException;
use App\Http\Requests\BorrowItemRequest;
use App\Services\InventoryService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response;

class ItemController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function borrow(BorrowItemRequest $request, int $id)
    {
        try {
            $borrowRecord = $this->inventoryService->borrowItem(
                itemId: $id,
                quantity: (int) $request->validated('quantity'),
                data: [
                    'borrower_name' => $request->validated('borrower_name'),
                    'borrower_contact' => $request->validated('borrower_contact'),
                    'expected_return_at' => $request->validated('expected_return_at'),
                    'created_by' => (int) $request->user()->id,
                ],
            );

            return response()->json([
                'message' => 'Item borrowed successfully.',
                'data' => $borrowRecord,
            ], Response::HTTP_CREATED);
        } catch (InventoryOperationException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Item not found.',
            ], Response::HTTP_NOT_FOUND);
        }
    }
}
