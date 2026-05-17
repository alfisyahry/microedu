# API Gateway

## Service purpose

Single public entry point for route forwarding, rate limiting, correlation ID forwarding, aggregation examples, and gateway health checks.

## Port

8000

## Database

none or gateway config

## Main responsibilities

- Single entry point
- Route forwarding
- Rate limiting
- Correlation ID forwarding
- Basic aggregation examples
- Gateway health check

## API endpoints

- `GET /gateway/health`
- `GET /api/v1/courses`
- `POST /api/v1/auth/login`
- `POST /api/v1/enrollments`
- `POST /api/v1/payments/simulate`

## Environment variables

- `APP_ENV`
- `APP_KEY`
- `APP_URL`
- `DB_HOST`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `REDIS_HOST`
- `INTERNAL_SERVICE_TOKEN`

## Local run command

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Docker command

```bash
docker compose up api-gateway
```

## Migration command

```bash
php artisan migrate
```

## Test command

```bash
php artisan test
```

## Health check endpoint

`GET /health`

Example response:

```json
{"service": "api-gateway", "status": "ok", "timestamp": "2026-01-01T00:00:00Z", "version": "v1"}
```

## Internal communication dependencies

- Auth Service
- Course Service
- Enrollment Service
- Payment Service
- Notification Service

## Events published

- none

## Events consumed

- none

## Known limitations

- This is a learning scaffold and not a complete production implementation.
- The service requires full Laravel installation before framework commands can run.
