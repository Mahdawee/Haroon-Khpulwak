# استاندارد مقایسهٔ نسخهٔ قدیمی و نسل جدید

## 1. اصل dual-run

یک case fixture یکسان و پارامتری در دو DB ایزوله و خالی/seed یکسان اجرا شود؛ نه یک دیتابیس مشترک و نه sequential writes به database اصلی. هر run دارای `case_id`, `run_id`, system/app version, schema version, ruleset version, actor role, timezone, calendar, clock, base currency, currency-rate snapshot, input JSON hash و DB clone provenance است.

## 2. Adapter خروجی

هر سیستم به envelope متعارف export می‌کند؛ adapter صرفاً normalize فرمت می‌کند، نه محاسبه/اصلاح مالی. مثال ساختار:

```json
{
  "schema": "sarafi-golden/v1",
  "case_id": "G-TR-002",
  "run_id": "legacy-2026-01-15T120000Z",
  "system": {"name":"legacy", "version":"<git-or-build>", "db_schema":"<version>"},
  "environment": {"currency_rates_hash":"...", "base_currency":"AFN", "timezone":"Asia/Kabul", "business_date":"2026-01-15"},
  "documents": [{
    "kind":"transfer", "source_id":"...", "external_ref":"7001", "status":"pending",
    "date":"2026-01-15", "created_at":"...", "account_from":"A", "account_to":"B",
    "currency":"USD", "amount":"100.00", "rate":null,
    "fees":[{"side":"from","currency":"USD","amount":"2.00"}],
    "raw_source_refs":[{"table":"transactions","pk":"..."}],
    "reversal_of":null
  }],
  "postings": [{"document_ref":"...", "account":"A", "currency":"USD", "debit":"102.00", "credit":"0.00", "posting_type":"principal+fee"}],
  "balances": [{"account":"A","currency":"USD","debit_total":"102.00","credit_total":"0.00","net":"-102.00","as_of":"2026-01-15"}],
  "reports": [{"report":"daily_cash","period_from":"2026-01-15","period_to":"2026-01-15","currency":"USD","value":"..."}],
  "errors": [],
  "reconciliation": {"document_count":1,"posting_count":2,"debit_total_by_currency":{"USD":"..."},"credit_total_by_currency":{"USD":"..."}}
}
```

All money/rate fields are decimal strings preserving declared scale; no JSON float. Null means truly absent; zero is explicit zero. Account/currency codes normalized only for comparison with a documented map; raw originals retained.

## 3. Fields required for compare

- Document count by type/status, stable ID mapping, external/trans/hawala number, source table+PK, create/update/reversal chain.
- Original amount/currency pair(s), rate, formula/direction, market/day rate snapshot, commission amount/currency/side, status and effective business date.
- Normalized posting rows per account/currency with debit and credit separately; opening balance, period movement, closing balance, net.
- Daily/period report output by date, currency, component and account; source documents contributing to each aggregate.
- P&L raw amount, currency, status sign, FX conversion rate/time/source, converted amount and totals; do not compare only rendered total.
- Failure/rejection result and whether any row persisted; retry result and idempotency linkage.

## 4. Identity mapping & traceability

Never equate AUTOINCREMENT ids across systems. Map with stable golden `external_ref` and per-run `source_id`. New app stores a `legacy_reference` record (tenant/source/table/id + migration batch) in implementation phase. For live paired scenarios, propagate `case_id`/external ref as metadata if old system allows; otherwise capture before/after DB snapshots in isolated runs and match with deterministic tuple (type, date, amount/currency, participants, number, description hash) plus explicit disambiguator. Matching ambiguity is a failure requiring manual mapping.

Every diff must drill down:
`report value -> aggregate component -> posting(s) -> source document -> original input -> formula/ruleset`.

## 5. Comparator rules

1. Compare document counts/status distributions exactly; compare IDs by mapping, not raw PK.
2. Compare decimal values with **zero tolerance** where same scale/integer units; if legacy float representation forces tolerance, record currency scale and absolute/relative tolerance per field before run, never auto-widen on failure.
3. Compare amounts by currency separately. FX converted totals are compared only when same rate snapshot/source, formula and rounding rules; show both source amount and converted components.
4. Compare fee amount and fee account legs independently from principal.
5. Reconcile debit/credit per currency and per account; report all mismatches, even if grand totals cancel.
6. Compare statuses and dates; transactions in different status/effective dates are not considered equal because final total matches.
7. Compare daily and period reports at rows and total; no total-only pass.
8. A failure is not auto-corrected by dropping unmatched documents or mapping currencies without explicit mapping version.

## 6. Diff output and pass criteria

`comparison.json` machine readable; `comparison.md/html` human readable. Each diff: case/run ids, field path, legacy value, new value, delta, scale/tolerance, contributing refs, relevant formula/ruleset, severity, resolution owner. Pass requires every required field matched, per-currency postings reconciled, no missing/extra docs, status/date aligned and all declared reports aligned. Known approved divergences require signed decision ID and explicit allowlist scope; no blanket tolerance.

## 7. Audit reproducibility

Save immutable input fixtures, adapters/config, rate and account maps, raw outputs, checksum (SHA-256), timestamps and reviewer approval. A rerun with same fixture/ruleset must reproduce identical normalized output. Redact KYC/credentials; use synthetic records only.
