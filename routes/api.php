<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/* Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::apiResource('customers', CustomerController::class);
    Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])
        ->middleware(['auth:sanctum', 'abilities:delete']);
    Route::apiResource('invoices', InvoiceController::class);
    Route::post('invoices/bulk', [InvoiceController::class, 'bulkStore']);
}); */

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Customers
    Route::get('customers', [CustomerController::class, 'index']);
    Route::get('customers/{customer}', [CustomerController::class, 'show']);
    Route::post('customers', [CustomerController::class, 'store'])->middleware('ability:create');
    Route::patch('customers/{customer}', [CustomerController::class, 'update'])->middleware('ability:update');
    Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->middleware('ability:delete');

    // Invoices
    Route::get('invoices', [InvoiceController::class, 'index']);
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show']);
    Route::post('invoices', [InvoiceController::class, 'store'])->middleware('ability:create');
    Route::patch('invoices/{invoice}', [InvoiceController::class, 'update'])->middleware('ability:update');
    Route::delete('invoices/{invoice}', [InvoiceController::class, 'destroy'])->middleware('ability:delete');

    // Bulk invoices
    Route::post('invoices/bulk', [InvoiceController::class, 'bulkStore'])->middleware('ability:create');
});
