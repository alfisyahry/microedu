#!/usr/bin/env bash
set -euo pipefail
for service in api-gateway auth-service course-service enrollment-service payment-service notification-service; do printf 'Testing %s\n' "$service"; if [ -f "$service/vendor/bin/phpunit" ]; then (cd "$service" && vendor/bin/phpunit); elif [ -f "$service/artisan" ]; then (cd "$service" && php artisan test); else printf 'Skipping %s: dependencies are not installed.\n' "$service"; fi; done
