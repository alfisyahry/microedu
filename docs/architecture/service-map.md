# Service Map

| Service | Port | Responsibility | Database |
|---|---:|---|---|
| API Gateway | 8000 | Single entry point, routing, rate limiting, aggregation | none or gateway config |
| Auth Service | 8001 | Registration, login, profile, RBAC, token validation | microedu_auth |
| Course Service | 8002 | Courses, modules, lessons, quizzes, ratings | microedu_courses |
| Enrollment Service | 8003 | Enrollments, progress, certificates, prerequisites | microedu_enrollments |
| Payment Service | 8004 | Simulated payments, invoices, transactions | microedu_payments |
| Notification Service | 8005 | Simulated email, push notifications, reminders | microedu_notifications |
