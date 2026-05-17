<?php

namespace App\Listeners;

use App\Events\AuthServiceEvent;

class LogAuthServiceEvent
{
    public function handle(AuthServiceEvent $event): void { logger()->info('auth-service event handled', $event->payload); }
}
