# Observability

Every service uses the `X-Correlation-ID` header. The middleware keeps an incoming ID or generates a new one, then attaches it to logs, responses, and internal service calls.

## Correlation ID behavior

| Situation | Expected behavior |
|---|---|
| Client sends `X-Correlation-ID` | Service keeps and forwards that value |
| Client omits `X-Correlation-ID` | Middleware generates a `req_` identifier |
| Service calls another service | Internal client forwards the same ID |
| Service returns JSON | Response includes `correlation_id` where practical |
| Service writes logs | Log context includes `correlation_id` |

## Local debugging example

```bash
curl -H "X-Correlation-ID: req_microedu_debug" http://localhost:8000/api/v1/courses
```

Search each service log for `req_microedu_debug` to follow the request across the gateway and domain service.

## Structured logging fields

Recommended fields for future implementation:

- `timestamp`
- `level`
- `service`
- `message`
- `correlation_id`
- `route`
- `status_code`
- `duration_ms`
- `dependency`
