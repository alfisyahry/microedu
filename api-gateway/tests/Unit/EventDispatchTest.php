<?php

use App\Events\ApiGatewayEvent;

it('stores event payload', function (): void {
    $event = new ApiGatewayEvent(['correlation_id' => 'req_test']);
    expect($event->payload['correlation_id'])->toBe('req_test');
});
