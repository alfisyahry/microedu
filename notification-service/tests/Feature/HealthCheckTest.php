<?php

it('returns health status', function (): void {
    $this->getJson('/health')->assertOk()->assertJsonPath('service', 'notification-service')->assertJsonPath('status', 'ok');
});
