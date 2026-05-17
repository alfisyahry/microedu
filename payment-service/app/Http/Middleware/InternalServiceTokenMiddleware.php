<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InternalServiceTokenMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        $expected = config('services.internal.token');
        $provided = $request->headers->get('X-Internal-Service-Token');
        if ($expected && $provided !== $expected) {
            return new JsonResponse(['message' => 'Unauthorized internal service request.', 'errors' => ['token' => ['The internal service token is invalid.']], 'correlation_id' => $request->headers->get('X-Correlation-ID')], 401);
        }
        return $next($request);
    }
}
