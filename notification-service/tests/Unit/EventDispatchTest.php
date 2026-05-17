<?php

use App\Events\NotificationServiceEvent;

it('stores event payload', function (): void {
    $event = new NotificationServiceEvent(['correlation_id' => 'req_test']);
    expect($event->payload['correlation_id'])->toBe('req_test');
});
