<?php

namespace App\Listeners;

use App\Events\EnrollmentServiceEvent;

class LogEnrollmentServiceEvent
{
    public function handle(EnrollmentServiceEvent $event): void { logger()->info('enrollment-service event handled', $event->payload); }
}
