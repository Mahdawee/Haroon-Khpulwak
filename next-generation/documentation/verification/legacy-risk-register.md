# دفتر ریسک نسخهٔ جاری و انتقال به نسل جدید

Severity: Critical = تهدید صحت مالی/داده؛ High = امکان اختلاف/از دست‌رفتن/نشت؛ Medium = قابلیت نگهداری/مقیاس؛ Low = محدودیت قابل‌کنترل. احتمال تخمینی از کد، نه سنجش production. هیچ exploit testing انجام نشده.

| ID | شدت | شاهد فنی و اثر | راهکار/آزمون لازم |
|---|---|---|---|
| R-01 | Critical | SQLite REAL و float cast در `schema.sql`, APIs و helpers؛ دقت اعشار مالی/جمع طولانی تضمین نیست | نسل جدید: integer minor units per-currency/Decimal policy، scale/version، rounding spec؛ golden tests مرزی |
| R-02 | Critical | محاسبات مانده در چند projection مستقل: `account_balance.php`, `ledger_matrix`, `ledger_sums`, customer statement, report rows؛ transaction commissions در بعضی متفاوت/غایب | یک posting model/domain ledger و adapter views؛ reconciliation matrix per account/currency/period |
| R-03 | High | `api/save_journal.php`, `save_transactions.php`, `save_sent.php`, `save_rec.php` loops بدون explicit transaction؛ bad row پس از قبلی می‌تواند batch را جزئاً commit کند، invalid itemها skip می‌شوند | atomic batch یا per-item explicit results/idempotency و transaction semantics؛ fault-injection tests |
| R-04 | High | `rec_hawala` ledger destination uses send currency/amount though schema has rec currency/amount | golden cases + owner decision; preserve both quoted/settlement semantics explicitly |
| R-05 | High | Hard DELETE via GET in `api/delete.php` for journal/transfer/hawala/exchange/expense/opening; no generic reversal/audit before delete found | financial documents append-only, reversal + reason/actor/time; prohibit GET mutations, confirm+CSRF |
| R-06 | High | visible transaction number duplicate checks are not DB unique; same request retry inserts another row; no idempotency key | stable operation UUID + unique scoped key + request hash, server result replay; retry tests |
| R-07 | High | Transaction concurrency: SQLite WAL with busy_timeout 5s; common save APIs do not wrap multirow writes or enforce optimistic version; race on customer code next sequence and duplicate checks | transaction/constraints/sequence allocator, BEGIN IMMEDIATE for local critical writes; test contention and recovery |
| R-08 | High | `account_balance` omits transaction commission while ledger matrix/statement include; transfer statuses are set pending but projections often no status predicate | decide pending/commission policies, unify projection, acceptance compare all views |
| R-09 | High | `transaction_status.php` and `hawala_status.php` mutate via GET; login + viewer check but no CSRF token; transaction accepts arbitrary status | POST+CSRF, enum validation, permissions, audit, optimistic conditional update; security tests |
| R-10 | High | `export_json.php` requires login, not admin; appears to export all tables; customer KYC/users/password hashes/BLOBs depending table | classify export scope, admin authorization, redaction/encryption, audit downloads, test unauthorized role |
| R-11 | High | `save_customer_full.php` writes uploaded files before DB changes and has no encompassing transaction; updates delete openings before reinsert. Failure can orphan uploads or lose balances. Number code no DB unique constraint/race | transactional customer update, staged file promotion and cleanup; unique index after duplicate audit; fault injection |
| R-12 | High | `save_exchange.php` stores upload before validation and may orphan; P/L/service single row but no idempotency; update does not append history | validate then stage upload; append audit/revision; retry and rejection tests |
| R-13 | High | status update and status log are separate; `hawala_status` catches log insert failures silently; cash/balance can change without durable history | atomic status+log transaction, ensure log failure rolls back; test |
| R-14 | High | `hide_account.php` login-only, query mutation; `mark_statement` write guard but HTTP/CSRF details; `delete.php` direct mutation guards vary | endpoint-by-endpoint role/CSRF/IDOR audit; central middleware + API method policy |
| R-15 | Medium | DDL has few/no FK; many TEXT IDs, category/name, polymorphic status logs, channel IDs; orphan references and delete inconsistency possible | schema mapping and orphan census; explicit constraints in new DB; preserve legacy dangling refs in quarantine/report |
| R-16 | Medium | catch(Throwable) in balance/report functions can return zero/empty and hide query/schema failures | structured errors/telemetry, fail closed for financial reporting, tests inject query failure |
| R-17 | Medium | `report_ledger_rows` fetches many rows into PHP and `cash_sums_by_date` fetches table-wide lists; scale concern despite indexes | EXPLAIN/query plan, cursor/seek pagination, SQL aggregation/streaming, million-row benchmark |
| R-18 | Medium | no general immutable audit trail; `activities` free-text and best-effort; `created_by` stores name text not stable user id | actor ID, append-only audit hashes/retention, correction event chain |
| R-19 | High | Offline multi-device invariant impossible for shared limits/unique sequence/available cash with unrestricted offline writes | explicit offline policy: per-device escrow/limits, pending authorization or restrict critical operations; no LWW |
| R-20 | Medium | `sync` page/JSON export doesn't evidence durable replication/outbox, conflict/cursor/retry protocol | do not label existing feature multi-device sync; new outbox/inbox + idempotent protocol and fault tests |
| R-21 | Medium | no FKs/cascade plus execution file references; deleting hawala may remove execution docs (README says delete/reset removes docs) while cancel/restore retains | retention policy; protect record/document linkage; backup restore tests |
| R-22 | Medium | auth: seeded default credentials documented; session flags/rotation/lockout/MFA policy unverified; customer self-access fields present but route chain unknown | remove production defaults, session hardening, password policy, explicitly scope customer portal |
| R-23 | Medium | `save_simple` generic writes and assorted mutation endpoints need exact allow-list/error handling audit | inspect whitelist, prepared values, restrict table/columns, negative direct API tests |
| R-24 | Medium | full-table query + no API pagination guarantee; DataTables may client-side | cursor pagination and bounded APIs; large fixture performance tests |
| R-25 | Medium | backup/export data includes sensitive docs/DB; encryption at rest key lifecycle not demonstrated | encrypted backup, key custody, restore drill, access logs, retention |

## Migration implication

Do not migrate “balance values” as a single snapshot. Reconstruct exact source events and preserve IDs/legacy refs, then compare per-currency trial balance and statements. For unsupported/orphan columns, retain raw source rows and report unresolved mapping rather than dropping. No importer work in this phase.
