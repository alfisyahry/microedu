<?php

it('returns health status', function (): void {
    $this->getJson('/health')->assertOk()->assertJsonPath('service', 'payment-service')->assertJsonPath('status', 'ok');
});
