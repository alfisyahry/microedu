#!/usr/bin/env bash
set -euo pipefail
services=("api-gateway:http://localhost:8000/gateway/health" "auth-service:http://localhost:8001/health" "course-service:http://localhost:8002/health" "enrollment-service:http://localhost:8003/health" "payment-service:http://localhost:8004/health" "notification-service:http://localhost:8005/health")
for entry in "${services[@]}"; do name="${entry%%:*}"; url="${entry#*:}"; printf 'Checking %s at %s\n' "$name" "$url"; if command -v curl >/dev/null 2>&1; then curl --fail --silent --show-error "$url" || printf 'Health check failed for %s. Is it running?\n' "$name"; printf '\n'; else printf 'curl is not installed; skipping request.\n'; fi; done
