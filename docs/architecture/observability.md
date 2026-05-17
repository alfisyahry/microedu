# Observability

Every service uses the `X-Correlation-ID` header. The middleware keeps an incoming ID or generates a new one, then attaches it to logs, responses, and internal service calls.
