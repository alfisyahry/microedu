<?php

use App\Events\PaymentServiceEvent;

it('stores event payload', function (): void {
    $event = new PaymentServiceEvent(['correlation_id' => 'req_test']);
    expect($event->payload['correlation_id'])->toBe('req_test');
});
