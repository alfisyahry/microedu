<?php

it('returns health status', function (): void {
    $this->getJson('/health')->assertOk()->assertJsonPath('service', 'enrollment-service')->assertJsonPath('status', 'ok');
});
