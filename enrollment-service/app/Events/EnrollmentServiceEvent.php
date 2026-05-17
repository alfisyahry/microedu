<?php

namespace App\Events;

class EnrollmentServiceEvent
{
    public function __construct(public readonly array $payload) {}
}
