# Communication Patterns

MicroEdu uses synchronous HTTP for immediate validation and asynchronous queue events for side effects.

## Synchronous HTTP

Use synchronous calls when the caller needs an immediate answer before continuing.

Examples:

- API Gateway forwards `GET /api/v1/courses` to Course Service.
- Enrollment Service validates a user through Auth Service.
- Enrollment Service validates a course through Course Service.
- Payment Service can expose payment state for other services to query.

Required headers for internal calls:

```http
X-Correlation-ID: req_example
X-Internal-Service-Token: CHANGE_ME_INTERNAL_SERVICE_TOKEN
```

## Asynchronous events

Use events when the caller can publish a fact and let another service react later.

Examples:

- Payment Service publishes `PaymentCompleted`.
- Notification Service consumes `PaymentCompleted`.
- Enrollment Service can publish `CertificateIssued`.
- Notification Service consumes `CertificateIssued`.

## Choosing a pattern

| Need | Prefer | Reason |
|---|---|---|
| Validate user before enrollment | Synchronous HTTP | Enrollment cannot continue without the answer |
| Send notification after payment | Event | Payment should not depend on notification delivery |
| Fetch course catalog | Synchronous HTTP | Client expects immediate data |
| Record notification log | Event consumer | It is a side effect of another domain event |
