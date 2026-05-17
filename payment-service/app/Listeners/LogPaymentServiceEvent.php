<?php

namespace App\Listeners;

use App\Events\PaymentServiceEvent;

class LogPaymentServiceEvent
{
    public function handle(PaymentServiceEvent $event): void { logger()->info('payment-service event handled', $event->payload); }
}
