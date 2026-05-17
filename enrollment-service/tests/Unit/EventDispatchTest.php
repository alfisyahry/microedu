<?php

use App\Events\EnrollmentServiceEvent;

it('stores event payload', function (): void {
    $event = new EnrollmentServiceEvent(['correlation_id' => 'req_test']);
    expect($event->payload['correlation_id'])->toBe('req_test');
});
