<?php

namespace App\Events;

class ApiGatewayEvent
{
    public function __construct(public readonly array $payload) {}
}
