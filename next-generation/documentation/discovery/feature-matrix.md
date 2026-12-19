# ماتریس قابلیت و میزان کشف

**Verified** در اینجا یعنی منطق/مسیر در کد یا سند مستقیم یافت شده؛ نه تضمین بی‌نقص بودن/تست کامل. Partially Verified = implementation موجود ولی تمام dependencies/edge cases/permissions/report tie-out بررسی نشده. Unknown = مدرک کافی پیدا نشده.

| قابلیت | مدرک اصلی | وضعیت کشف | نیاز برای parity |
|---|---|---|---|
| ورود و نقش‌های سه‌گانه | config, api/login, index | Verified (مسیر پایه) | direct API/session security و role tests |
| dashboard و فعالیت‌ها | pages/dashboard, balance | Partially Verified | با baseline داده و report tie-out |
| customer CRUD، شماره حساب و انواع | customers pages, save_customer_full, config | Partially Verified | همه validations، self-access، code uniqueness race |
| opening balance | schema, customer form, statement | Partially Verified | رفتار edit/delete، تاریخ، تجمیع چندسطر |
| KYC/photo/signature | customers schema, upload APIs | Partially Verified | limits, private storage, access/retention |
| journal simple/exchange | balance helper, save/edit APIs | Verified ledger mapping; partial workflow | UI/validation/atomic multi-insert and tests |
| transfer / account transactions | schema, save_transactions, balance | Partially Verified | commission/status/cash/balance reconciliation |
| sent hawala | page + save/update/status + ledger | Partially Verified | all type/commission/cancel branches |
| received hawala | page + save/pass/execution services | Verified core execution path; partial whole module | pending/done/cancel reports, multi-row, concurrency |
| execution docs + undo/revision | rec_execution* libs/APIs | Verified service rules | role, CSRF, failure/crash/restore tests |
| exchange + FX | exchange lib, pages/API | Verified compute helpers; partial overall | all legacy cases and P&L oracle |
| expense | save API/schema/P&L | Partially Verified | second currency/type and treatment |
| cheque | page/API/customer statement helper | Partially Verified | issue/clear/cancel state semantics |
| balance sheets | balance helper and pages | Partially Verified | each report/currency and reconciliation |
| profit & loss | reports library | Partially Verified | full formula, source inclusion, rounding |
| customer statements | customer_statement lib | Partially Verified | all filters/marks/pending/previous balance cases |
| calendar | date APIs/helpers | Partially Verified | calendar modes/timezone and event source |
| backup/restore/reset | db.php, APIs | Partially Verified | restore atomicity, restore-tested backups, security |
| CSV import/export | APIs, samples, README | Partially Verified | every format, encoding, rollback, errors |
| JSON sync/export | sync page/export API | Partially Verified as export; **Unknown** automatic sync | clarify UX, data semantics, conflicts |
| user management | users page/save_user/delete | Partially Verified | role enum/password lifecycle/audit |
| branches/channels/partners/agents | pages/save_simple/tables | Partially Verified | actual linkage and financial impact |
| printer/fax/letterhead | print pages/APIs | Partially Verified | exact layouts and hardware/print validation |
| responsive/offline app | local vendor/responsive CSS | Partially Verified (current offline local web) | genuine offline scenarios; no evidence sync/native |
| millions/20-year scale | indexes and pagination components | Partially Verified | benchmark, query plans, archival/recovery |
| cross-device sync | no general outbox found | Unknown | user choices and architecture phase |
| audit trail for all financial mutation | created_by/status/execution history | Partially Verified | immutable generalized audit and deletion semantics |
| legacy import from SQL backup | no supplied backup; importer not implemented | Unknown / intentionally deferred | later phase only |
