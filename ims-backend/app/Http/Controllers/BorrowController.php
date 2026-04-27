<?php

namespace App\Http\Controllers;

use App\Exceptions\InventoryOperationException;
use App\Http\Requests\ReturnItemRequest;
use App\Services\InventoryService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response;

class BorrowController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function returnItem(ReturnItemRequest $request, int $id)
    {
        try {
            $borrowRecord = $this->inventoryService->returnItem($id);

            return response()->json([
                'message' => 'Item returned successfully.',
                'data' => $borrowRecord,
            ], Response::HTTP_OK);
        } catch (InventoryOperationException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Borrow record not found.',
            ], Response::HTTP_NOT_FOUND);
        }
    }
}
