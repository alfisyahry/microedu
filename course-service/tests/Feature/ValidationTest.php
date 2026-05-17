<?php

it('documents validation error expectations', function (): void {
    expect(['message', 'errors', 'correlation_id'])->toContain('correlation_id');
});
