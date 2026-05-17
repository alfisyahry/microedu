.PHONY: setup start stop test migrate health docs
setup:
	bash scripts/setup.sh
start:
	bash scripts/start.sh
stop:
	bash scripts/stop.sh
test:
	bash scripts/test-all.sh
migrate:
	bash scripts/migrate-all.sh
health:
	bash scripts/health-check.sh
docs:
	@echo "Open docs/README.md and each service docs/openapi.yaml file."
