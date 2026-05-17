<?php

use App\Events\CourseServiceEvent;

it('stores event payload', function (): void {
    $event = new CourseServiceEvent(['correlation_id' => 'req_test']);
    expect($event->payload['correlation_id'])->toBe('req_test');
});
