# Security Policy

## Security policy

MicroEdu is a learning and portfolio project. Security improvements should preserve the backend-only learning scope and avoid committing real credentials.

## Learning-purpose disclaimer

This is not a production LMS. It must be hardened before handling real users, payments, private learning records, or production credentials.

## Token handling

User-facing protected endpoints use bearer token examples.

```http
Authorization: Bearer example_user_token
```

Real tokens should be short-lived, revocable, stored securely, and rotated when compromised.

## Internal service communication

Internal service calls use a separate internal service token concept. Runtime values belong in private configuration, not committed files.

## Rate limiting

The API Gateway is responsible for public rate limiting. Sensitive endpoints such as login and payment simulation should also have service-level protection in a full implementation.

## Input validation

Each service validates its own requests with request classes. Do not rely only on gateway validation, because internal services remain independent trust boundaries.

## Secrets handling

Never commit real `.env` files, tokens, passwords, private keys, certificates, database dumps, or local credentials. Example files must use dummy values such as `CHANGE_ME`, `user`, and `password`.

## Reporting vulnerabilities

Report vulnerabilities privately with:

- affected service
- endpoint or file path
- reproduction steps
- expected impact
- suggested fix if known

## Known risks

- Token validation is a learning scaffold.
- Payment flow is simulated only.
- Notification delivery is simulated only.
- Docker Compose is configured for local development.
- Service-to-service trust requires stronger production controls.
