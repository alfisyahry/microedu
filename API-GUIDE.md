# API Guide

## API versioning

All service APIs use `/api/v1/`. Gateway-specific health uses `/gateway/health`.

## Authentication header format

```http
Authorization: Bearer example_user_token
```

## Internal service token concept

Internal calls include a private service token from environment configuration. Use placeholder values locally and replace them only in private runtime configuration.

```http
X-Internal-Service-Token: CHANGE_ME_INTERNAL_SERVICE_TOKEN
X-Correlation-ID: req_example
```

## Error response format

```json
{"message": "Validation failed.", "errors": {"field": ["Error message"]}, "correlation_id": "req_xxxxx"}
```

## Pagination format

```json
{"data": [], "meta": {"current_page": 1, "per_page": 15, "total": 0}, "links": {"next": null, "prev": null}}
```

## Rate limiting format

```json
{"message": "Too many requests.", "retry_after": 60, "correlation_id": "req_xxxxx"}
```

## Example requests and responses

```bash
curl -H "X-Correlation-ID: req_demo" http://localhost:8000/api/v1/courses
```

```json
{"data": [{"id": 1, "title": "Laravel Microservices Fundamentals", "level": "beginner"}], "correlation_id": "req_demo"}
```

## Per-service endpoint overview

### API Gateway
- `GET /gateway/health`
- `GET /api/v1/courses`
- `POST /api/v1/auth/login`
- `POST /api/v1/enrollments`
- `POST /api/v1/payments/simulate`

### Auth Service
- `POST /api/v1/register`
- `POST /api/v1/login`
- `GET /api/v1/me`
- `POST /api/v1/logout`
- `GET /api/v1/users/{id}`
- `GET /health`

### Course Service
- `GET /api/v1/courses`
- `POST /api/v1/courses`
- `GET /api/v1/courses/{id}`
- `PUT /api/v1/courses/{id}`
- `DELETE /api/v1/courses/{id}`
- `GET /api/v1/courses/{id}/modules`
- `POST /api/v1/courses/{id}/ratings`
- `GET /health`

### Enrollment Service
- `POST /api/v1/enrollments`
- `GET /api/v1/enrollments`
- `GET /api/v1/enrollments/{id}`
- `POST /api/v1/enrollments/{id}/progress`
- `POST /api/v1/enrollments/{id}/certificate`
- `GET /health`

### Payment Service
- `POST /api/v1/invoices`
- `GET /api/v1/invoices/{id}`
- `POST /api/v1/payments/simulate`
- `GET /api/v1/payments/{id}`
- `GET /health`

### Notification Service
- `GET /api/v1/notifications`
- `GET /api/v1/notifications/{id}`
- `POST /api/v1/notifications/simulate`
- `GET /health`

