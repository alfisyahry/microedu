# Architecture

## System context

MicroEdu is a backend-only learning platform split into six Laravel-based services. Clients call the API Gateway, and the gateway forwards traffic to internal services.

```mermaid
flowchart LR
    Client[API Client] --> Gateway[API Gateway]
    Gateway --> Auth[Auth Service]
    Gateway --> Course[Course Service]
    Gateway --> Enrollment[Enrollment Service]
    Gateway --> Payment[Payment Service]
    Payment --> Redis[(Redis Queue)]
    Redis --> Notification[Notification Service]
```

## Container view

Each service runs as an independent container. Domain services have separate MySQL databases. Redis supports queues and event simulation.

## Service decomposition

- API Gateway: Single public entry point for route forwarding, rate limiting, correlation ID forwarding, aggregation examples, and gateway health checks.
- Auth Service: Owns users, roles, profile data, token issuing, and token validation.
- Course Service: Owns the course catalog, modules, lessons, quizzes, questions, and ratings.
- Enrollment Service: Owns enrollment state, progress tracking, certificates, and prerequisite validation.
- Payment Service: Owns simulated payments, invoice creation, transactions, and payment event publishing.
- Notification Service: Owns simulated email notifications, simulated push notifications, reminder logs, and queued consumers.

## API Gateway responsibilities

The gateway accepts public API requests, forwards them to services, forwards correlation IDs, applies rate limits, exposes `GET /gateway/health`, and demonstrates aggregation.

## Database-per-service explanation

Each service owns its schema. If Enrollment needs course details, it calls Course Service rather than querying `microedu_courses` directly.

## Sync vs async communication

Synchronous communication is used for validation and user-facing reads. Asynchronous communication is used for side effects such as notifications.

## Event flow

```mermaid
sequenceDiagram
    participant Client
    participant Gateway
    participant Payment
    participant Redis
    participant Notification
    Client->>Gateway: POST /api/v1/payments/simulate
    Gateway->>Payment: Forward request with X-Correlation-ID
    Payment->>Payment: Store payment and transaction
    Payment->>Redis: Publish PaymentCompleted event
    Redis->>Notification: Deliver queued event
    Notification->>Notification: Store notification log
    Payment-->>Gateway: Payment response
    Gateway-->>Client: Response with correlation_id
```

## Authentication flow

Clients register or log in through Auth Service. Auth returns a token. Protected endpoints require `Authorization: Bearer <token>`. Services can validate tokens through Auth Service.

## Correlation ID flow

```mermaid
flowchart TD
    A[Incoming request] --> B{Has X-Correlation-ID?}
    B -- yes --> C[Reuse incoming ID]
    B -- no --> D[Generate request ID]
    C --> E[Attach to logs and response]
    D --> E
    E --> F[Forward to internal service clients]
```

## Failure scenario examples

- Auth Service unavailable: protected requests fail with a dependency error.
- Course Service unavailable: Enrollment cannot validate course existence.
- Redis unavailable: payment can store local state but event delivery is delayed.
- Notification Service unavailable: queued jobs can be retried later.

## Mermaid diagrams

Additional Mermaid files are available in `docs/architecture/diagrams`.
