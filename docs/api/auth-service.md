# Auth Service API

Base URL: `http://localhost:8001`

## Endpoints

- `POST /api/v1/register`
- `POST /api/v1/login`
- `GET /api/v1/me`
- `POST /api/v1/logout`
- `GET /api/v1/users/{id}`
- `GET /health`

## Error format

```json
{"message": "Validation failed.", "errors": {"field": ["Error message"]}, "correlation_id": "req_xxxxx"}
```

See `auth-service/docs/openapi.yaml` for the OpenAPI contract.
