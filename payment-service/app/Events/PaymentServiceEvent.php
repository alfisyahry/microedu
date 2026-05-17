<?php

namespace App\Events;

class PaymentServiceEvent
{
    public function __construct(public readonly array $payload) {}
}
