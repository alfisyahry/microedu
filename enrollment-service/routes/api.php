<?php

use App\Http\Controllers\EnrollmentServiceController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'show']);

Route::prefix('api/v1')->middleware(['correlation.id'])->group(function (): void {
    Route::post('enrollments', [EnrollmentServiceController::class, 'index']);
    Route::get('enrollments', [EnrollmentServiceController::class, 'store']);
    Route::get('enrollments/{id}', [EnrollmentServiceController::class, 'show']);
    Route::post('enrollments/{id}/progress', [EnrollmentServiceController::class, 'update']);
    Route::post('enrollments/{id}/certificate', [EnrollmentServiceController::class, 'destroy']);
});
