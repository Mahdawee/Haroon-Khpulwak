# ADR-0001: Financial core foundation storage and arithmetic

- Status: Superseded as product architecture by ADR-0002; retained as a standalone executable reference prototype until equivalent TypeScript integration tests exist.
- Date: 2026-12-19

## Context

Need a safe, executable initial ledger core that can be tested without changing the legacy application or installing third-party dependencies. Financial policy is not yet fully confirmed. Existing old application uses SQLite REAL and several inconsistent balance projections.

## Decision

Use Python 3.11 standard-library `Decimal` parsing + integer minor units in the core, SQLite as disposable local development adapter, and append-only balanced postings. The first surface is a service/library and temporary CLI demo, not an unauthenticated network API. Each operation has a UUID idempotency key and payload hash. Journal, postings, audit event and sync outbox record commit atomically. Corrections are new reversal operations. Currency scale is metadata and must match on all postings; no implied FX conversion.

## Rationale

- Python `Decimal` can parse user-facing decimal strings exactly; persisted money is integer, not float.
- Python's built-in `sqlite3` and unittest allow reproducible offline tests without touching root dependencies or legacy DB.
- SQL constraints/FKs plus `BEGIN IMMEDIATE` provide useful first-stage invariants; SQLite remains appropriate for isolated local write authority, not a shared network DB file.
- Deferring network/API exposure avoids shipping financial writes without authentication, permission, CSRF, tenant/device scope or accepted business rules.

## Consequences / limits

- This is not a final cross-platform UI/runtime commitment. iOS/Android cannot simply execute this module as a standard Python package; before mobile implementation, decide whether domain rules move to a portable shared runtime or a trusted API with local offline engine.
- The first core models balanced postings only, not customer workflows, FX valuation, commission policy, chart of accounts, fiscal period close, permissions or conflict-resolution.
- SQLite stored amounts are signed 64-bit INTEGER. Currency scales are configurable 0–9. Scale/range/rounding policy must be approved before importing actual balances.
- Outbox exists as a transactional record only; transport, acknowledgement, conflict policy and multi-device sync are not implemented.
- `actor_id` is currently supplied by caller; no authentication layer exists. Do not expose service directly to users/network.
- The user-provided `base app` folder and `empty.sql` file were not found in the current checkout; the ADR may be revisited after those source materials become available.
