<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class InternalServiceClient
{
    public function baseRequest(?string $correlationId = null): PendingRequest
    {
        return Http::acceptJson()->withHeaders(['X-Correlation-ID' => $correlationId, 'X-Internal-Service-Token' => config('services.internal.token')]);
    }

    public function get(string $url, ?string $correlationId = null): array
    {
        return $this->baseRequest($correlationId)->get($url)->json() ?? [];
    }
}
