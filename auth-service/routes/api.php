<?php

use App\Http\Controllers\AuthServiceController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'show']);

Route::prefix('api/v1')->middleware(['correlation.id'])->group(function (): void {
    Route::post('register', [AuthServiceController::class, 'index']);
    Route::post('login', [AuthServiceController::class, 'store']);
    Route::get('me', [AuthServiceController::class, 'show']);
    Route::post('logout', [AuthServiceController::class, 'update']);
    Route::get('users/{id}', [AuthServiceController::class, 'destroy']);
});
