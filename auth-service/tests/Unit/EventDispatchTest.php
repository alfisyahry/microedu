<?php

use App\Events\AuthServiceEvent;

it('stores event payload', function (): void {
    $event = new AuthServiceEvent(['correlation_id' => 'req_test']);
    expect($event->payload['correlation_id'])->toBe('req_test');
});
