<?php

it('returns health status', function (): void {
    $this->getJson('/health')->assertOk()->assertJsonPath('service', 'auth-service')->assertJsonPath('status', 'ok');
});
