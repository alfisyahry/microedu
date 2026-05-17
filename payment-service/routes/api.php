<?php

use App\Http\Controllers\PaymentServiceController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'show']);

Route::prefix('api/v1')->middleware(['correlation.id'])->group(function (): void {
    Route::post('invoices', [PaymentServiceController::class, 'index']);
    Route::get('invoices/{id}', [PaymentServiceController::class, 'store']);
    Route::post('payments/simulate', [PaymentServiceController::class, 'show']);
    Route::get('payments/{id}', [PaymentServiceController::class, 'update']);
});
