# MicroEdu

![Status](https://img.shields.io/badge/status-learning_project-blue)
![Laravel](https://img.shields.io/badge/Laravel-11-red)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4)
![Architecture](https://img.shields.io/badge/architecture-microservices-green)

MicroEdu is a backend-only RESTful API learning project that demonstrates practical Laravel microservices architecture for an online education domain.

## What is MicroEdu?

MicroEdu is a public portfolio repository designed to show how a learning platform can be decomposed into multiple Laravel services. It focuses on backend APIs, service boundaries, databases per service, internal HTTP communication, queue-based events, OpenAPI documentation, and local Docker orchestration.

MicroEdu is not a production LMS. It is a learning project that favors clear architecture examples and beginner-friendly documentation over production completeness.

## Why this project exists

Many Laravel examples are monoliths. MicroEdu explores how Laravel can be used when a system is split into smaller services with clear ownership. The project gives developers a concrete reference for gateway routing, token validation, isolated databases, event publishing, queued consumers, and observable request flows.

## Learning goals

- Understand Laravel microservices at a practical scaffold level.
- Learn the database-per-service pattern.
- Practice API Gateway routing and response aggregation.
- Compare synchronous service calls with asynchronous queue events.
- Use correlation IDs for request tracing.
- Document REST APIs with OpenAPI and Postman.
- Run a multi-service backend stack with Docker Compose.

## Architecture overview

![Architecture overview](docs/screenshots/architecture-overview.svg)

Caption: MicroEdu splits the education domain into one gateway and five domain services. Each domain service owns its own database.

## Screenshot preview

The screenshots below are intentionally backend-focused. The SVG files are architecture diagrams, while the PNG files are clearly labeled placeholders that show exactly what should be captured after the local stack is running.

![Architecture overview](docs/screenshots/architecture-overview.svg)

Caption: System map showing the API client, API Gateway, six service boundaries, database ownership, and Redis-backed event flow.

![API Gateway flow](docs/screenshots/api-gateway-flow.svg)

Caption: Gateway routing flow for public requests, including rate limiting, correlation ID forwarding, internal service token forwarding, and response aggregation.

![Swagger placeholder](docs/screenshots/swagger-auth-service-placeholder.png)

Caption: Placeholder for the Auth Service OpenAPI or Swagger UI page. Replace it with a real screenshot after loading `auth-service/docs/openapi.yaml`.

![Postman placeholder](docs/screenshots/postman-flow-placeholder.png)

Caption: Placeholder for the Postman request flow. Replace it after importing `docs/postman/microedu.postman_collection.json` and running the health, auth, course, enrollment, payment, and notification requests.

![Docker placeholder](docs/screenshots/docker-containers-placeholder.png)

Caption: Placeholder for `docker compose ps`, showing the six Laravel services, five MySQL containers, Redis, phpMyAdmin, and the notification worker.

![Queue placeholder](docs/screenshots/queue-monitoring-placeholder.png)

Caption: Placeholder for queue processing output or Horizon-style monitoring after a simulated payment event is consumed by Notification Service.

![Health placeholder](docs/screenshots/health-check-placeholder.png)

Caption: Placeholder for `make health`, showing all service health endpoints returning `status: ok` with correlation IDs.

![Example API response placeholder](docs/screenshots/example-api-response-placeholder.png)

Caption: Placeholder for a captured JSON API response with `data`, `message`, and `correlation_id` fields.

## Microservices list

| Service | Port | Responsibility | Database |
|---|---:|---|---|
| API Gateway | 8000 | Single entry point, routing, rate limiting, aggregation | none or gateway config |
| Auth Service | 8001 | Registration, login, profile, RBAC, token validation | microedu_auth |
| Course Service | 8002 | Courses, modules, lessons, quizzes, ratings | microedu_courses |
| Enrollment Service | 8003 | Enrollments, progress, certificates, prerequisites | microedu_enrollments |
| Payment Service | 8004 | Simulated payments, invoices, transactions | microedu_payments |
| Notification Service | 8005 | Simulated email, push notifications, reminders | microedu_notifications |

## Technology stack

- Laravel 11
- PHP 8.3
- MySQL 8
- Redis
- Laravel queues
- Laravel HTTP Client or Guzzle
- Laravel Sanctum-style token concept
- OpenAPI documentation
- Docker Compose
- PHPUnit or Pest test examples
- Postman collection
- Mermaid diagrams
- JSON structured logging
- Correlation ID middleware

## Repository structure

```text
microedu/
|-- api-gateway/
|-- auth-service/
|-- course-service/
|-- enrollment-service/
|-- payment-service/
|-- notification-service/
|-- docs/
|-- scripts/
|-- docker-compose.yml
|-- Makefile
`-- README.md
```

## End-to-end flow

1. User registers and logs in through Auth Service.
2. User receives a token.
3. User browses courses through Course Service.
4. User enrolls through Enrollment Service.
5. Enrollment Service validates user and course through internal service calls.
6. Payment Service simulates payment.
7. Payment Service publishes a payment event.
8. Notification Service consumes the event.
9. Enrollment Service updates progress or certificate state.
10. User receives notification log.

## API Gateway explanation

The API Gateway is the public entry point. It forwards requests to internal services, applies rate limiting, forwards `X-Correlation-ID`, provides a gateway health endpoint, and includes examples for simple response aggregation.

Gateway responsibilities are intentionally limited. It should not own domain tables, duplicate business logic, or bypass service APIs. Its job is to receive public requests, normalize cross-cutting concerns, and forward traffic to the correct owner service.

Example gateway routes:

| Gateway route | Target service | Learning purpose |
|---|---|---|
| `GET /api/v1/courses` | Course Service | Public catalog routing |
| `POST /api/v1/auth/login` | Auth Service | Authentication routing |
| `POST /api/v1/enrollments` | Enrollment Service | Domain command routing |
| `POST /api/v1/payments/simulate` | Payment Service | Command routing with event side effects |

## Service-to-service communication

Services use internal HTTP clients for request-response checks, such as validating a user or course before enrollment. Internal calls include `X-Correlation-ID` and an internal service token from environment configuration.

Example synchronous calls:

- Enrollment Service calls Auth Service to validate the learner.
- Enrollment Service calls Course Service to validate the course.
- API Gateway forwards public requests to the correct internal service.

Each internal call should preserve the incoming `X-Correlation-ID` so the request can be traced through logs across service boundaries.

## Event-driven communication

Payment simulation publishes a payment event. Notification Service consumes the event and records a notification log. This illustrates how background processing can reduce coupling between services.

Example asynchronous flow:

1. Payment Service stores a simulated successful transaction.
2. Payment Service publishes a `PaymentCompleted` event to the queue.
3. Notification Service consumes the event.
4. Notification Service records a simulated email or push notification log.
5. Enrollment Service can later react to payment state without owning payment tables.

## Database-per-service pattern

Each domain service owns its database. Other services must not read another service database directly. Data sharing happens through APIs or events.

## Observability and correlation ID

Every request receives a correlation ID. If `X-Correlation-ID` is present, services keep it. If missing, middleware generates one. The ID is included in logs and responses and is forwarded across internal calls.

Recommended local debugging pattern:

```bash
curl -H "X-Correlation-ID: req_demo_microedu" http://localhost:8000/api/v1/courses
```

Then search service logs for `req_demo_microedu`.

## Security model

The Auth Service issues bearer tokens. Protected endpoints require `Authorization: Bearer <token>`. Internal service calls use a separate service token concept. This repository uses safe example values only.

## Local setup

```bash
git clone https://github.com/alfisyahry/microedu.git
cd microedu
cp .env.example .env
make setup
```

The scaffold includes Laravel-style files and documentation. Install Composer dependencies inside each service before running application commands.

## Docker setup

```bash
make start
make health
```

Docker Compose defines the six services, five MySQL databases, Redis, and optional phpMyAdmin.

## Environment configuration

Start with `.env.example`. Use local dummy values for learning. Never commit a real `.env` file.

## Running migrations

```bash
make migrate
```

Each service owns its migrations and database connection settings.

## Running seeders

Run seeders from each service directory after dependencies are installed:

```bash
php artisan db:seed
```

## API documentation

Each service includes `docs/openapi.yaml`. Start with these files when exploring endpoints or importing documentation into Swagger UI.

## Postman or Bruno collection

A Postman collection is available at `docs/postman/microedu.postman_collection.json`. Bruno notes are available in `docs/bruno/README.md`.

## Testing

```bash
make test
```

The tests are example-focused and cover health checks, validation, endpoint behavior, service client behavior, and events.

## Troubleshooting

- If a service cannot connect to MySQL, check the service database host and credentials.
- If queues do not process events, confirm Redis is running and queue workers are started.
- If a request is hard to trace, copy the `correlation_id` from the response and search service logs.
- If Docker ports are busy, adjust the published ports in `docker-compose.yml`.

## Roadmap

- Add full Laravel application installations for each service.
- Add contract tests with generated OpenAPI validation.
- Add gateway aggregation examples with fallback behavior.
- Add Horizon dashboards for queue monitoring.
- Add CI workflows for linting and tests.

## Contributing

See `CONTRIBUTING.md` for setup, branch, validation, and documentation expectations.

## License

This project is released under the MIT License. See `LICENSE`.
