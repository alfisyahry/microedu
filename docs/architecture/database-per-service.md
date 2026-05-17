# Database Per Service

Each domain service owns one database. This keeps data ownership clear and prevents hidden coupling through shared tables.

## Ownership map

| Service | Database | Example tables |
|---|---|---|
| Auth Service | `microedu_auth` | `users`, `roles`, `user_roles`, `personal_access_tokens` |
| Course Service | `microedu_courses` | `courses`, `modules`, `lessons`, `quizzes`, `quiz_questions`, `course_ratings` |
| Enrollment Service | `microedu_enrollments` | `enrollments`, `progress`, `certificates`, `prerequisites` |
| Payment Service | `microedu_payments` | `payments`, `invoices`, `transactions` |
| Notification Service | `microedu_notifications` | `notifications`, `notification_logs` |

## Rules

- A service may read and write only its own database.
- A service must use another service API when it needs another domain's data.
- Events may copy small immutable facts such as IDs, amounts, status names, and timestamps.
- Events should not become a replacement for full cross-service database joins.

## Example

Enrollment Service should not query `microedu_courses.courses` directly. It should call Course Service and ask whether the course exists and is enrollable.
