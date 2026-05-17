<?php

use App\Http\Controllers\CourseServiceController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'show']);

Route::prefix('api/v1')->middleware(['correlation.id'])->group(function (): void {
    Route::get('courses', [CourseServiceController::class, 'index']);
    Route::post('courses', [CourseServiceController::class, 'store']);
    Route::get('courses/{id}', [CourseServiceController::class, 'show']);
    Route::put('courses/{id}', [CourseServiceController::class, 'update']);
    Route::delete('courses/{id}', [CourseServiceController::class, 'destroy']);
    Route::get('courses/{id}/modules', [CourseServiceController::class, 'modules']);
    Route::post('courses/{id}/ratings', [CourseServiceController::class, 'rate']);
});
