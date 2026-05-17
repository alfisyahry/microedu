#!/usr/bin/env bash
set -euo pipefail
command -v docker >/dev/null 2>&1 || { printf 'docker is required to start the compose stack.\n'; exit 1; }
docker compose up -d
