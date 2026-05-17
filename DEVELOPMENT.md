# Development Guide

## Prerequisites

- PHP 8.3
- Composer
- Docker and Docker Compose
- MySQL client tools
- Redis client tools
- Git
- Bash-compatible shell for helper scripts

## PHP setup

Install dependencies inside each service folder. Dependencies are intentionally isolated per service.

```bash
cd auth-service
composer install
```

Repeat the command for each service that you want to run locally.

## Docker setup

Copy the environment example for local runtime use, then start the stack.

```bash
cp .env.example .env
make start
```

Do not commit the local `.env` file.

## Running services locally

Each service can be served on its assigned port after dependencies are installed.

```bash
cd auth-service
php artisan serve --host=0.0.0.0 --port=8001
```

Use the service README files for each service-specific port and dependency list.

## Coding standards

- Keep controllers thin.
- Put cross-service HTTP calls in `app/Services`.
- Put input validation in `app/Http/Requests`.
- Put output shaping in `app/Http/Resources`.
- Return errors with `message`, `errors`, and `correlation_id`.
- Forward `X-Correlation-ID` in every internal HTTP call.
- Keep domain data inside the service that owns it.

## Adding a new service

1. Create a folder beside the existing services.
2. Add `README.md`, `.env.example`, `composer.json`, routes, controllers, middleware, requests, resources, models, migrations, seeders, tests, and OpenAPI docs.
3. Add the service to `docker-compose.yml`.
4. Add API documentation under `docs/api`.
5. Add architecture notes when the service changes the system flow.
6. Add Postman requests for health checks and main endpoints.

## Adding a new endpoint

1. Add a route under `routes/api.php`.
2. Add a controller method.
3. Add or update a request validation class.
4. Add or update a resource class.
5. Update `docs/openapi.yaml`.
6. Update `docs/postman/microedu.postman_collection.json`.
7. Add a feature test for success and validation failure paths.

## Adding a new event

1. Add an event class in `app/Events`.
2. Add a listener or queued job.
3. Define the event payload fields in service documentation.
4. Add a test that verifies dispatch or payload shape.
5. Update the event flow documentation if another service consumes it.

## Adding tests

Use feature tests for HTTP behavior and unit tests for service clients, events, and domain helpers.

Recommended minimum test set per endpoint:

- success response
- validation error
- authorization behavior when protected
- correlation ID response header or payload behavior

## Debugging tips

- Send `X-Correlation-ID: req_debug` from Postman or curl.
- Search logs for the same correlation ID across services.
- Check service URLs in `.env` when gateway forwarding fails.
- Check Redis and queue workers when events are not consumed.
- Run `docker compose ps` before debugging service-to-service failures.
