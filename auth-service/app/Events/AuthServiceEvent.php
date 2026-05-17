<?php

namespace App\Events;

class AuthServiceEvent
{
    public function __construct(public readonly array $payload) {}
}
