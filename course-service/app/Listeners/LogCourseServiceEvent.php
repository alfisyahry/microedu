<?php

namespace App\Listeners;

use App\Events\CourseServiceEvent;

class LogCourseServiceEvent
{
    public function handle(CourseServiceEvent $event): void { logger()->info('course-service event handled', $event->payload); }
}
