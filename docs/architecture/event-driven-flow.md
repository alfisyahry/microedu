# Event-Driven Flow

Payment Service dispatches a payment completion event after simulated payment. Notification Service consumes the event and stores a notification log.

## Payment completed flow

1. Client calls `POST /api/v1/payments/simulate` through API Gateway.
2. API Gateway forwards the request to Payment Service.
3. Payment Service records a simulated payment and transaction.
4. Payment Service publishes `PaymentCompleted`.
5. Redis stores the queued event job.
6. Notification Service worker consumes the job.
7. Notification Service records a notification and a notification log.
8. Client can later inspect notification records through Notification Service.

## Example event payload

```json
{
  "event": "PaymentCompleted",
  "payment_id": 1001,
  "invoice_id": 501,
  "user_id": 25,
  "course_id": 9,
  "amount": 49000,
  "currency": "IDR",
  "correlation_id": "req_payment_demo"
}
```

## Reliability notes

- Events should include `correlation_id`.
- Consumers should tolerate duplicate delivery.
- Failed queue jobs should be retried before being marked failed.
- Event payloads should include IDs, not copied full records from another service.
