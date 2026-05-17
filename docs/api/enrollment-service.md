# Enrollment Service API

Base URL: `http://localhost:8003`

## Endpoints

- `POST /api/v1/enrollments`
- `GET /api/v1/enrollments`
- `GET /api/v1/enrollments/{id}`
- `POST /api/v1/enrollments/{id}/progress`
- `POST /api/v1/enrollments/{id}/certificate`
- `GET /health`

## Error format

```json
{"message": "Validation failed.", "errors": {"field": ["Error message"]}, "correlation_id": "req_xxxxx"}
```

See `enrollment-service/docs/openapi.yaml` for the OpenAPI contract.
