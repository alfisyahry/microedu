# Enrollment Service

## Service purpose

Owns enrollment state, progress tracking, certificates, and prerequisite validation.

## Port

8003

## Database

microedu_enrollments

## Main responsibilities

- Course enrollment
- Progress tracking
- Certificate issuing
- Prerequisite validation

## API endpoints

- `POST /api/v1/enrollments`
- `GET /api/v1/enrollments`
- `GET /api/v1/enrollments/{id}`
- `POST /api/v1/enrollments/{id}/progress`
- `POST /api/v1/enrollments/{id}/certificate`
- `GET /health`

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
php artisan serve --host=0.0.0.0 --port=8003
```

## Docker command

```bash
docker compose up enrollment-service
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
{"service": "enrollment-service", "status": "ok", "timestamp": "2026-01-01T00:00:00Z", "version": "v1"}
```

## Internal communication dependencies

- Auth Service
- Course Service
- Payment Service

## Events published

- EnrollmentCreated
- CertificateIssued

## Events consumed

- PaymentCompleted

## Known limitations

- This is a learning scaffold and not a complete production implementation.
- The service requires full Laravel installation before framework commands can run.
