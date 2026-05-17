<?php

it('returns health status', function (): void {
    $this->getJson('/health')->assertOk()->assertJsonPath('service', 'course-service')->assertJsonPath('status', 'ok');
});
