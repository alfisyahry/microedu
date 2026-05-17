# Payment Service

## Service purpose

Owns simulated payments, invoice creation, transactions, and payment event publishing.

## Port

8004

## Database

microedu_payments

## Main responsibilities

- Simulated payment only
- Invoice creation
- Transaction management
- Payment events

## API endpoints

- `POST /api/v1/invoices`
- `GET /api/v1/invoices/{id}`
- `POST /api/v1/payments/simulate`
- `GET /api/v1/payments/{id}`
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
php artisan serve --host=0.0.0.0 --port=8004
```

## Docker command

```bash
docker compose up payment-service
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
{"service": "payment-service", "status": "ok", "timestamp": "2026-01-01T00:00:00Z", "version": "v1"}
```

## Internal communication dependencies

- Enrollment Service optional callbacks

## Events published

- PaymentCompleted
- PaymentFailed

## Events consumed

- none

## Known limitations

- This is a learning scaffold and not a complete production implementation.
- The service requires full Laravel installation before framework commands can run.
