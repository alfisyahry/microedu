<?php

namespace App\Events;

class CourseServiceEvent
{
    public function __construct(public readonly array $payload) {}
}
