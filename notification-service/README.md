# Notification Service

## Service purpose

Owns simulated email notifications, simulated push notifications, reminder logs, and queued consumers.

## Port

8005

## Database

microedu_notifications

## Main responsibilities

- Simulated email notification
- Simulated push notification
- Reminder logging
- Queue consumers

## API endpoints

- `GET /api/v1/notifications`
- `GET /api/v1/notifications/{id}`
- `POST /api/v1/notifications/simulate`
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
php artisan serve --host=0.0.0.0 --port=8005
```

## Docker command

```bash
docker compose up notification-service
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
{"service": "notification-service", "status": "ok", "timestamp": "2026-01-01T00:00:00Z", "version": "v1"}
```

## Internal communication dependencies

- Redis queue

## Events published

- NotificationLogged

## Events consumed

- PaymentCompleted
- CertificateIssued

## Known limitations

- This is a learning scaffold and not a complete production implementation.
- The service requires full Laravel installation before framework commands can run.
