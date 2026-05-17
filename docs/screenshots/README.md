# Screenshot Guide

MicroEdu is a backend-only API project, so screenshots should prove architecture, API behavior, runtime health, and event processing rather than showing a frontend application.

The current PNG files are honest placeholders. They are designed to be replaced after the stack can run locally. Do not replace them with screenshots from unrelated systems.

## Screenshot inventory

| File | Type | What it should show | When to replace |
|---|---|---|---|
| `architecture-overview.svg` | Diagram | Service boundaries, databases, queue, and client entry point | Keep updated when architecture changes |
| `api-gateway-flow.svg` | Diagram | Gateway routing, rate limiting, correlation ID forwarding, and aggregation | Keep updated when gateway behavior changes |
| `swagger-auth-service-placeholder.png` | Placeholder | Auth Service OpenAPI page loaded in Swagger UI | After OpenAPI UI is available locally |
| `postman-flow-placeholder.png` | Placeholder | Imported Postman collection with successful request chain | After running the collection |
| `docker-containers-placeholder.png` | Placeholder | `docker compose ps` showing all expected containers | After Docker stack starts successfully |
| `queue-monitoring-placeholder.png` | Placeholder | Queue worker, Horizon page, or terminal output processing payment events | After queue workers are running |
| `health-check-placeholder.png` | Placeholder | `make health` output or individual `GET /health` responses | After services are reachable |
| `example-api-response-placeholder.png` | Placeholder | A representative JSON API response with `correlation_id` | After calling a real endpoint |

## Capture checklist

1. Install PHP 8.3, Composer, Docker, and Docker Compose.
2. Copy `.env.example` to `.env` for local runtime use.
3. Run `make start`.
4. Run `make health`.
5. Import `docs/postman/microedu.postman_collection.json` into Postman.
6. Run the auth, course, enrollment, payment, and notification flows.
7. Capture screenshots with filenames matching this folder.

## Quality rules

- Keep screenshots readable at README size.
- Capture the actual MicroEdu project, not mock tools or unrelated services.
- Do not include real tokens, real passwords, private URLs, or local machine secrets.
- Prefer terminal output, Swagger UI, Postman, Docker Desktop, or queue monitoring views.
- Keep placeholder labels visible until a real screenshot replaces the file.
