<?php

use App\Services\InternalServiceClient;

it('can instantiate the internal service client', function (): void {
    expect(new InternalServiceClient())->toBeInstanceOf(InternalServiceClient::class);
});
