#!/usr/bin/env bash
set -euo pipefail
printf 'MicroEdu setup check\n'
command -v php >/dev/null 2>&1 || printf 'php is not installed or not in PATH. Install PHP 8.3 before running services.\n'
command -v composer >/dev/null 2>&1 || printf 'composer is not installed or not in PATH. Install Composer before installing dependencies.\n'
command -v docker >/dev/null 2>&1 || printf 'docker is not installed or not in PATH. Docker is optional for scaffold inspection.\n'
for service in api-gateway auth-service course-service enrollment-service payment-service notification-service; do [ -f "$service/composer.json" ] && printf 'Service ready: %s\n' "$service"; done
printf 'Copy .env.example to .env only for local runtime use. Do not commit .env.\n'
