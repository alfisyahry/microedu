<?php

use App\Http\Controllers\ApiGatewayController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'show']);
Route::get('/gateway/health', [HealthController::class, 'gateway']);
Route::prefix('api/v1')->middleware(['correlation.id'])->group(function (): void {
    Route::get('courses', [ApiGatewayController::class, 'index']);
    Route::post('auth/login', [ApiGatewayController::class, 'store']);
    Route::post('enrollments', [ApiGatewayController::class, 'show']);
    Route::post('payments/simulate', [ApiGatewayController::class, 'update']);
});
