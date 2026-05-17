# MicroEdu Documentation

This folder contains architecture notes, API references, diagrams, screenshot placeholders, and API client collections for the MicroEdu backend-only learning platform.

## Recommended reading order

1. `architecture/overview.md` explains the system shape and service boundaries.
2. `architecture/service-map.md` lists each service, port, responsibility, and database.
3. `architecture/database-per-service.md` explains why services do not share tables.
4. `architecture/communication-patterns.md` compares synchronous HTTP calls and asynchronous events.
5. `architecture/event-driven-flow.md` walks through the simulated payment-to-notification event flow.
6. `architecture/observability.md` explains correlation ID tracing.
7. `api/` contains per-service endpoint summaries.
8. `postman/microedu.postman_collection.json` can be imported into Postman.
9. `screenshots/README.md` explains how to replace placeholders with real backend screenshots.

## Diagram files

Mermaid source diagrams live in `architecture/diagrams`. Exported README-friendly diagrams live in `screenshots`.

| Diagram | Purpose |
|---|---|
| `architecture/diagrams/system-context.mmd` | High-level client and service context |
| `architecture/diagrams/service-architecture.mmd` | Gateway, services, databases, and Redis |
| `architecture/diagrams/request-flow.mmd` | Request routing and correlation ID forwarding |
| `architecture/diagrams/event-flow.mmd` | Payment event processing |
| `architecture/diagrams/database-map.mmd` | Database ownership map |

## API references

Each service has two documentation layers:

- service-local OpenAPI: `{service}/docs/openapi.yaml`
- repository-level summary: `docs/api/{service}.md`

Use OpenAPI files for tools such as Swagger UI, and use the Markdown files for quick reading in GitHub.
