# Auth Service

## Service purpose

Owns users, roles, profile data, token issuing, and token validation.

## Port

8001

## Database

microedu_auth

## Main responsibilities

- User registration
- Login
- Profile management
- Role-based access control
- Token issuing
- Token validation

## API endpoints

- `POST /api/v1/register`
- `POST /api/v1/login`
- `GET /api/v1/me`
- `POST /api/v1/logout`
- `GET /api/v1/users/{id}`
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
php artisan serve --host=0.0.0.0 --port=8001
```

## Docker command

```bash
docker compose up auth-service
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
{"service": "auth-service", "status": "ok", "timestamp": "2026-01-01T00:00:00Z", "version": "v1"}
```

## Internal communication dependencies

- none

## Events published

- UserRegistered

## Events consumed

- none

## Known limitations

- This is a learning scaffold and not a complete production implementation.
- The service requires full Laravel installation before framework commands can run.
