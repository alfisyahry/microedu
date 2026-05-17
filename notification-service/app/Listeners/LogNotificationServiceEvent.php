<?php

namespace App\Listeners;

use App\Events\NotificationServiceEvent;

class LogNotificationServiceEvent
{
    public function handle(NotificationServiceEvent $event): void { logger()->info('notification-service event handled', $event->payload); }
}
