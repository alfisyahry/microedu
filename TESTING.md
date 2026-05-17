# Testing Guide

## Unit testing

Use unit tests for service clients, event payloads, queue jobs, and small domain helpers.

```bash
cd payment-service
php artisan test --testsuite=Unit
```

## Feature testing

Use feature tests for HTTP routes, validation errors, authorization checks, and JSON response shapes.

```bash
cd course-service
php artisan test --testsuite=Feature
```

## Contract testing between services

The OpenAPI files are the source of truth for service contracts. A future contract testing step can validate gateway forwarding and internal clients against these files.

Suggested contract checks:

- endpoint path exists
- request schema matches documentation
- response schema matches documentation
- error response includes `correlation_id`

## Health check testing

Every service exposes `GET /health`.

Expected response:

```json
{
  "service": "auth-service",
  "status": "ok",
  "timestamp": "2026-01-01T00:00:00Z",
  "version": "v1"
}
```

## Queue testing

Payment and Notification services are the main queue examples. Test event payload shape, queued job dispatch, and listener behavior.

## API Gateway testing

Gateway tests should verify:

- route forwarding
- rate limiting behavior
- dependency failure responses
- correlation ID forwarding
- response aggregation examples

## Example commands

```bash
make test
cd auth-service && php artisan test
cd payment-service && php artisan test --filter EventDispatchTest
bash scripts/health-check.sh
```
