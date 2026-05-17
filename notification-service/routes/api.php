<?php

use App\Http\Controllers\NotificationServiceController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'show']);

Route::prefix('api/v1')->middleware(['correlation.id'])->group(function (): void {
    Route::get('notifications', [NotificationServiceController::class, 'index']);
    Route::get('notifications/{id}', [NotificationServiceController::class, 'store']);
    Route::post('notifications/simulate', [NotificationServiceController::class, 'show']);
});
