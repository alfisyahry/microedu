# Payment Service API

Base URL: `http://localhost:8004`

## Endpoints

- `POST /api/v1/invoices`
- `GET /api/v1/invoices/{id}`
- `POST /api/v1/payments/simulate`
- `GET /api/v1/payments/{id}`
- `GET /health`

## Error format

```json
{"message": "Validation failed.", "errors": {"field": ["Error message"]}, "correlation_id": "req_xxxxx"}
```

See `payment-service/docs/openapi.yaml` for the OpenAPI contract.
