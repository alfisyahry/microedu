# Deployment Guide

## Local deployment

MicroEdu is intended for local learning and portfolio review. Start with the Docker Compose workflow unless you are developing a single service.

```bash
cp .env.example .env
make start
```

## Docker Compose deployment

The Compose file defines the API Gateway, five domain services, five MySQL databases, Redis, optional phpMyAdmin, and a notification queue worker.

```bash
docker compose up -d
docker compose ps
```

## Environment variables

Use `.env.example` as the template. Keep real values in private runtime configuration only.

Important variables:

- `AUTH_SERVICE_URL`
- `COURSE_SERVICE_URL`
- `ENROLLMENT_SERVICE_URL`
- `PAYMENT_SERVICE_URL`
- `NOTIFICATION_SERVICE_URL`
- `INTERNAL_SERVICE_TOKEN`
- `REDIS_HOST`
- per-service database variables

## Database setup

Each service owns one database:

- `microedu_auth`
- `microedu_courses`
- `microedu_enrollments`
- `microedu_payments`
- `microedu_notifications`

Services must not read another service database directly.

## Redis setup

Redis is used for queue and event-flow examples. In Docker Compose, services use `redis` as the host.

## Queue workers

Queue workers are useful for notification and event-processing examples.

```bash
docker compose up notification-worker
```

## Horizon optional setup

Laravel Horizon can be added later to services that process queues. Keep Horizon configuration inside the service that owns the worker.

## Production notes

This scaffold is not production-ready. A production system would need hardened authentication, TLS, service discovery, centralized secret management, database backups, log aggregation, observability dashboards, retry policies, and incident response procedures.

## Scaling notes

Scale services independently when they are stateless and use external databases and queues. Scale databases per service based on the owning domain's workload.
