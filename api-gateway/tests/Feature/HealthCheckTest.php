<?php

it('returns health status', function (): void {
    $this->getJson('/health')->assertOk()->assertJsonPath('service', 'api-gateway')->assertJsonPath('status', 'ok');
});
