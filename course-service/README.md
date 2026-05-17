# Course Service

## Service purpose

Owns the course catalog, modules, lessons, quizzes, questions, and ratings.

## Port

8002

## Database

microedu_courses

## Main responsibilities

- Course catalog
- Course CRUD
- Modules
- Lessons
- Quizzes
- Ratings

## API endpoints

- `GET /api/v1/courses`
- `POST /api/v1/courses`
- `GET /api/v1/courses/{id}`
- `PUT /api/v1/courses/{id}`
- `DELETE /api/v1/courses/{id}`
- `GET /api/v1/courses/{id}/modules`
- `POST /api/v1/courses/{id}/ratings`
- `GET /health`

## Environment variables

- `APP_ENV`
- `APP_KEY`
- `APP_URL`
- `DB_HOST`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `REDIS_HOST`
- `INTERNAL_SERVICE_TOKEN`

## Local run command

```bash
php artisan serve --host=0.0.0.0 --port=8002
```

## Docker command

```bash
docker compose up course-service
```

## Migration command

```bash
php artisan migrate
```

## Test command

```bash
php artisan test
```

## Health check endpoint

`GET /health`

Example response:

```json
{"service": "course-service", "status": "ok", "timestamp": "2026-01-01T00:00:00Z", "version": "v1"}
```

## Internal communication dependencies

- Auth Service for protected authoring endpoints

## Events published

- CoursePublished

## Events consumed

- none

## Known limitations

- This is a learning scaffold and not a complete production implementation.
- The service requires full Laravel installation before framework commands can run.
