<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationServiceResource extends JsonResource
{
    public function toArray(Request $request): array { return ['id' => $this->resource['id'] ?? null, 'name' => $this->resource['name'] ?? null]; }
}
