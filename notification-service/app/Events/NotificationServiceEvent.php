<?php

namespace App\Events;

class NotificationServiceEvent
{
    public function __construct(public readonly array $payload) {}
}
