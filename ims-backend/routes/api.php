<?php

use App\Http\Controllers\BorrowController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::post('/items/{id}/borrow', [ItemController::class, 'borrow']);
    Route::post('/borrows/{id}/return', [BorrowController::class, 'returnItem']);
});
