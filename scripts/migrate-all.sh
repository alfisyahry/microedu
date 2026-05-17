#!/usr/bin/env bash
set -euo pipefail
for service in auth-service course-service enrollment-service payment-service notification-service; do printf 'Migrating %s\n' "$service"; if [ -f "$service/artisan" ]; then (cd "$service" && php artisan migrate --force); else printf 'Skipping %s: Laravel runtime is not installed.\n' "$service"; fi; done
