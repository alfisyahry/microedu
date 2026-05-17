<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HealthController
{
    public function show(Request $request): JsonResponse
    {
        return response()->json(['service' => 'notification-service', 'status' => 'ok', 'timestamp' => now()->toIso8601String(), 'version' => 'v1', 'correlation_id' => $request->headers->get('X-Correlation-ID')]);
    }

    public function gateway(Request $request): JsonResponse
    {
        return $this->show($request);
    }
}
