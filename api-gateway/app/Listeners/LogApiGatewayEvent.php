<?php

namespace App\Listeners;

use App\Events\ApiGatewayEvent;

class LogApiGatewayEvent
{
    public function handle(ApiGatewayEvent $event): void { logger()->info('api-gateway event handled', $event->payload); }
}
