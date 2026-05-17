# MicroEdu Project Notes

## Problem statement

Learning microservices with Laravel can be difficult because many examples either stay too abstract or become production-heavy too quickly. MicroEdu provides a concrete backend-only reference that shows service boundaries, API routing, databases per service, internal communication, queues, and documentation.

## Target users

- Backend developers learning Laravel microservices.
- Students building a public portfolio project.
- Developers who want to compare monolithic Laravel patterns with service-oriented boundaries.
- Reviewers who want to inspect architectural thinking from code and documentation.

## Learning outcomes

A beginner should understand how to split an education backend into services, expose RESTful APIs, document service contracts, trace requests with correlation IDs, and simulate event-driven workflows.

## Architecture decision records summary

- Use backend-only REST APIs to keep focus on service design.
- Use one API Gateway for external access.
- Use one database per domain service.
- Use synchronous HTTP for validation and lookup flows.
- Use asynchronous queue events for notification-style workflows.
- Use OpenAPI files as public API contracts.
- Use Docker Compose for local orchestration.

## Service boundaries

Auth owns users, roles, and tokens. Course owns course catalog data. Enrollment owns learner-course state, progress, certificates, and prerequisites. Payment owns invoices, payments, and transaction records. Notification owns notification records and logs. API Gateway owns public routing behavior only.

## Communication strategy

Synchronous calls are used when the caller needs an immediate answer. Asynchronous events are used when another service can process a fact later.

## Data ownership

Each service writes to its own database. Cross-service data access must happen through APIs or events, not direct database reads.

## Error handling strategy

All services use a shared error format containing `message`, `errors`, and `correlation_id`. Validation failures, missing resources, and internal dependency failures map to clear HTTP status codes.

## Fault isolation strategy

A service failure should be contained when possible. The gateway can return dependency errors without exposing implementation details. Queue events allow payment processing to finish even if notification delivery is temporarily unavailable.

## Observability strategy

Correlation IDs are generated or forwarded by middleware, included in structured logs, sent in responses, and propagated to service clients.

## Testing strategy

Tests cover health checks, validation failures, simple endpoint success paths, service client behavior, and event dispatch or queue job examples.

## Security considerations

Bearer tokens protect user-facing endpoints. Internal service calls require an internal service token. Example values are safe placeholders. This project is for learning and requires additional hardening before real deployment.

## Known limitations

- The repository is a scaffold, not a completed production LMS.
- Payment handling is simulated only.
- Notification delivery is simulated only.
- Distributed transactions are intentionally avoided.
- Full Laravel dependencies must be installed before running framework commands.

## Future improvements

- Add full authentication implementation with Sanctum.
- Add contract testing against OpenAPI files.
- Add service-level Dockerfiles.
- Add CI checks.
- Add retry and dead-letter queue examples.
