# ADR-0002: Shared TypeScript domain and cross-platform product stack

- Status: Accepted for implementation direction; platform adapters still require prototypes.
- Date: 2026-12-19
- Supersedes ADR-0001 as the **product architecture direction**. The Python/SQLite foundation remains a disposable reference prototype and will not be the shared cross-platform runtime.

## Decision summary

| Layer | انتخاب | مسئولیت/قید |
|---|---|---|
| Shared financial domain | TypeScript + `bigint` minor-unit `Money` | Pure rules, independent of UI/DB/network; no float inputs; currently being implemented in `packages/domain` |
| Web | React + TypeScript, PWA | Responsive interface and offline cache; browser persistence adapter must be selected/tested |
| Desktop | Tauri + React/TypeScript | Windows/macOS/Linux shell; local SQLite file through restricted native commands/adapter |
| Mobile | React Native + TypeScript (recommend Expo-managed only where native modules fit) | Android/iOS native lifecycle and storage; share domain/contracts, not React DOM UI |
| Local desktop/mobile DB | SQLite | Transactional local ledger, outbox/inbox, migrations; encryption/key storage needs platform-specific design |
| Local Web storage | SQLite WASM + OPFS where supported; IndexedDB adapter fallback | Web quota, browser eviction, shared worker/tab locking and browser support must be validated; PWA alone cannot guarantee background sync |
| Central DB | PostgreSQL | Source of accepted multi-device operations, constraints, audit/reporting, backups; start as modular monolith |
| API / Sync | TypeScript modular API (NestJS candidate) + versioned sync endpoints | Authentication, device identity, idempotent push, cursor pull, conflict decisions; no LWW for financial events |
| Desktop/mobile native boundary | Tauri Rust commands / RN native modules as thin persistence/security bridges | Domain policy remains in TS package; bridge only exposes narrow, authorized commands; no arbitrary SQL from WebView |

## Why this over a Python application core

Python stdlib/SQLite was a useful first runnable proof of atomic ledger constraints, but not a strong shared runtime for React, Tauri, React Native and browser offline execution. Maintaining separate Python/TS financial behavior risks different results and makes mobile embedding harder. TypeScript domain code can be imported by web, RN, Tauri UI and Node API; Python prototype is retained temporarily only as a test/reference implementation until equivalent TypeScript application/persistence tests exist, then can be retired.

## Money and rate representation

- Domain `Money` stores `bigint` minor units with an explicit immutable currency scale; values cross JSON boundaries only as canonical decimal/integer strings because `bigint` is not JSON-native.
- `bigint` prevents binary floating arithmetic and permits exact aggregation in memory. Every persistence adapter must range-check; SQLite INTEGER is signed 64-bit. Until real usage magnitude is measured, define one cross-platform accepted maximum and reject overflow explicitly. Do not silently switch precision or round.
- Exchange rates are not plain JS numbers in financial calculations. Store a decimal/rational coefficient + scale, record source/effective time, and round only under an approved per-currency policy. FX conversion function is intentionally not yet in TS core pending approved scale/rounding and golden cases.
- PostgreSQL can use `NUMERIC` or scaled integer; use same domain value and adapter conversion. Choose after data-range decision, not lossy float.

## Offline and synchronization constraints

- Each device writes locally inside one SQLite transaction: immutable operation + postings + audit + outbox, with UUID idempotency key, device identity and local sequence.
- Central PostgreSQL applies each operation idempotently and enforces cross-device invariants; clients pull by durable cursor and store inbox acknowledgements.
- Conflict policy is domain-based. Immutable ledger operations are never overwritten. Metadata may require explicit review. If two offline devices can spend the same finite cash/credit, no sync algorithm can guarantee a global nonnegative balance while accepting both without prior reservation. Design must use server-issued device/branch escrow limits/leases, or mark operations pending-authority; user/business policy will determine which.
- retries are at-least-once transport with exactly-once effect via idempotency/unique keys—not claim of exactly-once networking.
- Sensitive local DB/backups need key management, secure storage, encryption, revocation and recovery plan; SQLite alone does not encrypt.

## Why React Native vs same UI everywhere

React Native is selected over PWA-only/Tauri mobile because native Android/iOS lifecycle, storage and integration are important. Sharing TypeScript financial domain/contracts reduces behavioral duplication; React DOM UI and RN UI are not assumed to be identical. Background sync is opportunistic and OS-controlled, not guaranteed.

## Open prototypes before locking adapters

1. Tauri SQLite concurrency, secure command bridge, backup and encrypted storage on each desktop OS.
2. React Native SQLite transactions, migrations, keychain/keystore and background reconnect on physical Android/iOS.
3. Web SQLite WASM/OPFS compatibility, multi-tab locking and eviction recovery; IndexedDB fallback behavior.
4. NestJS/Postgres idempotent push/pull, tenant/device scoping, migration strategy and load test.
5. Data magnitude/scale maximum and all FX rounding rules.

## Scope of this decision

No React screens, Tauri shell, mobile app, web sync, backend or real SQL importer is claimed implemented. Current implemented TypeScript slice is only exact-money primitives and per-currency balanced postings; Python is an executable prototype, not a production app decision.
