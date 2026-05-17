# Notification Service API

Base URL: `http://localhost:8005`

## Endpoints

- `GET /api/v1/notifications`
- `GET /api/v1/notifications/{id}`
- `POST /api/v1/notifications/simulate`
- `GET /health`

## Error format

```json
{"message": "Validation failed.", "errors": {"field": ["Error message"]}, "correlation_id": "req_xxxxx"}
```

See `notification-service/docs/openapi.yaml` for the OpenAPI contract.
