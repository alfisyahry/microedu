# Architecture Overview

MicroEdu uses one public API Gateway and five domain services. The main goal is to make service boundaries easy to inspect, run, and extend while keeping the project backend-only.

## Runtime shape

The API client sends requests to API Gateway on port `8000`. The gateway forwards requests to domain services on ports `8001` through `8005`. Each domain service owns a separate MySQL database, and Redis is used for queue-backed event examples.

| Component | Port | Owns data? | Primary role |
|---|---:|---|---|
| API Gateway | 8000 | No | Routing, rate limiting, aggregation, correlation forwarding |
| Auth Service | 8001 | Yes | Users, roles, tokens |
| Course Service | 8002 | Yes | Courses, modules, lessons, quizzes, ratings |
| Enrollment Service | 8003 | Yes | Enrollments, progress, certificates, prerequisites |
| Payment Service | 8004 | Yes | Simulated invoices, payments, transactions |
| Notification Service | 8005 | Yes | Simulated notifications and notification logs |

## Boundary rules

- Services must not query another service database directly.
- Public clients should enter through the API Gateway.
- Internal service calls should forward `X-Correlation-ID`.
- Event consumers should be idempotent where possible.
- Gateway aggregation should not become duplicated domain logic.

## Main learning outcomes

- How to split a Laravel domain into services.
- How to document service ownership.
- How request-response calls differ from event-driven processing.
- How correlation IDs help debug a request across service boundaries.
