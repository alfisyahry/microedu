# Course Service API

Base URL: `http://localhost:8002`

## Endpoints

- `GET /api/v1/courses`
- `POST /api/v1/courses`
- `GET /api/v1/courses/{id}`
- `PUT /api/v1/courses/{id}`
- `DELETE /api/v1/courses/{id}`
- `GET /api/v1/courses/{id}/modules`
- `POST /api/v1/courses/{id}/ratings`
- `GET /health`

## Error format

```json
{"message": "Validation failed.", "errors": {"field": ["Error message"]}, "correlation_id": "req_xxxxx"}
```

See `course-service/docs/openapi.yaml` for the OpenAPI contract.
