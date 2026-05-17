# API Gateway API

Base URL: `http://localhost:8000`

## Endpoints

- `GET /gateway/health`
- `GET /api/v1/courses`
- `POST /api/v1/auth/login`
- `POST /api/v1/enrollments`
- `POST /api/v1/payments/simulate`

## Error format

```json
{"message": "Validation failed.", "errors": {"field": ["Error message"]}, "correlation_id": "req_xxxxx"}
```

See `api-gateway/docs/openapi.yaml` for the OpenAPI contract.
