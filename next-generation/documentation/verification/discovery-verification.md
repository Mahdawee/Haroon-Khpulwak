# Discovery Verification & Financial Rules Validation — گزارش شواهد

تاریخ ممیزی: 2026-12-19. فقط static code trace و خواندن انجام شد. هیچ سناریوی write روی DB اجرا نشد، هیچ migration و تغییری در برنامهٔ قدیمی رخ نداد. فایل‌ها/توابع زیر شواهد مستقیم‌اند؛ متون کامنت/README کمک‌مدرک‌اند و جای رفتار اجرایی را نمی‌گیرند.

## جمع‌بندی

**برای آغاز طراحی معماری، اطلاعات کافی هست؛ برای شروع پیاده‌سازیِ parity مالی هنوز کافی نیست.** لازم است ابتدا پرسش‌های با اثر مستقیم بر دفتر و گزارش با مالک دامنه پاسخ داده شوند و سناریوهای golden با برنامهٔ قدیمی اجرا و خروجی ثبت شوند. این پاس طراحی آزمون کرده، نه اجرای تطبیق مالی.

## بازبینی وضعیت ادعاهای قبلی

`Verified` در برخی مستندات قبلی به‌معنای «کد یا تابع مسیر را نشان می‌دهد» بوده، نه «صحت end-to-end آزموده شده». در این گزارش ادعاها را تفکیک می‌کنیم:

| جریان | شروع UI → API/service → ذخیره | تغییر balance/report طبق کد | خطا/اتمی بودن | وضعیت نهایی |
|---|---|---|---|---|
| ژورنال batch | `partials/header.php` مودال → `assets/js/app.js:317` → `api/save_journal.php` | `journal_entries`; ledger از `journal_sides_for_account`, `journal_ledger_for_account`, `ledger_matrix`, `ledger_sums`; cash از `journal_company_cash` در `cash_sums_by_date`; statement در `render_customer_statement` | Insert در loop بدون BEGIN/transaction؛ ردیف ناقص silently skip؛ same currency خطا پس از احتمال insertهای قبل؛ این مسیر atomic نیست | **Partial end-to-end**؛ نگاشت helperها Verified |
| انتقال حساب | shortcut modal → `app.js:489` → `save_transactions.php` | `transactions`; `ledger_matrix` مبلغ و کمیسیون دوطرف را به حساب‌ها نگاشت می‌کند؛ `account_balance.php`/full balance واریانت‌های متفاوت؛ statement نیز commission حساب می‌کند | loop بدون transaction؛ validates number nonempty/numeric و same account؛ no amount positivity check/DB idempotency؛ ممکن است batch نیمه‌ثبت شود | **Partial**؛ mismatch محاسبه‌ها Verified از کد |
| حواله ارسالی | modal → `app.js:654` → `save_sent.php`; edit `update_sent.php`; status `hawala_status.php` | `sent_hawala`; `hawala_ledger_for_account`, `ledger_matrix`, statement, report rows؛ cash صرفاً `sent_hawala_cash` در `cash_sums_by_date` | loop non-atomic؛ APIها duplicate number یکتا نمی‌کنند؛ status mutation GET و update سپس log در دو statement جدا | **Partial** |
| حواله دریافتی | modal → `app.js:755` → `save_rec.php`; bulk pass `pass_hawala.php`; تک اجرا `execute_rec.php`→`execute_pending_rec`; undo | `rec_hawala`; pending نمایندگی debit؛ done مقصد credit؛ cash out در `cash_sums_by_date` فقط نوع cash+company+done؛ execution tables/files/status log | bulk pass loop بدون transaction؛ status endpoint log با catch خاموش؛ single execution/undo از `BEGIN IMMEDIATE` و rollback | **Partial end-to-end**؛ single execution transactional Verified |
| تبادله ارز | modal → `app.js:1156` → `save_exchange.php`; `ex_normalize_accounts`, `ex_validate`, `ex_prepare` | `exchanges`; `exchange_sides_for_account/system_legs`; `ledger_matrix/sums`, statement, cash, P&L | single insert/update statement؛ validation rejects some invalid states; no transaction required for simple row; attachments moved before validation and may orphan | **Partial end-to-end**; formulas/functions Verified statically |
| مشتری/افتتاحیه | `customers_add.php` form→`save_customer_full.php` | `customers`, `opening_balances`; customer statement/balance consume values | save customer/update/delete openings/insert openings are separate statements, no encompassing transaction; file uploads before DB success; no unique account code constraint | **Partial** |
| مصارف/چک | modals `app.js:1254/1259` → save APIs | `expenses` affects cash, ledger report/P&L; `cheques` in statement pending helper | one insert each; validation sparse server-side; cheque lifecycle not evident | **Partial** |
| balance adjustment | `pages/balance.php` → `save_adjust.php` | writes `settings adj_plus_* / adj_minus_*`; not ledger entry. Need inspect report consumers for exact effect | sequential upserts, no validation/transaction | **Partial**; meaning in all views not established |
| حذف سند | list action → `api/delete.php` | hard DELETE for journal, transfer, sent/received hawala, exchange, cheque, expense, opening; customer specialized guard; currency use guard | GET mutation; no universal audit/reversal/atomic cascade | **Verified** behavior exists; correctness/policy **Partial** |
| گزارش/مانده | page functions + `lib/balance.php`, `reports.php`, `customer_statement.php` | multiple projections recompute ledger from source rows; no stored customer balance table | catch(Throwable) often returns zero/empty silently; datasets sometimes fetchAll/all rows | **Partially Verified**, no runtime reconciliation |

### Direct evidence paths

- `api/save_journal.php`: normalizes simple/exchange; exchange computes missing side using `round(...,2)` and multiply/divide; checks same currency; insert per row.
- `api/save_transactions.php`: validates trans_num digits, same from/to; stores pending; from/to commissions.
- `api/save_sent.php`, `api/save_rec.php`: default field fallbacks, rep account ctype checks, required names/number, same-account; inserts pending.
- `api/pass_hawala.php`: only pending rows updated; destination company vs other account changes cash semantics/type.
- `lib/balance.php`: source of many balance projections; `ledger_matrix`, `ledger_sums`, `cash_sums_by_date`, `hawala_ledger_for_account`, exchange/journal side functions.
- `api/account_balance.php`: single-currency balance includes opening, journal, principal transactions, hawala, exchange; multi-currency path also omits transaction commissions.
- `lib/customer_statement.php`: statement principal and transaction commissions; pending/previous balance and effective execution date.
- `lib/exchange.php`: `ex_unit_in_base`, `ex_ratio`, `ex_market_rate`, `ex_auto_formula`, `ex_convert`, `ex_convert_back`, `ex_market_sale_amount`, `ex_profit`, `ex_validate`, `ex_prepare`.
- `lib/reports.php`: `report_ledger_rows`, `report_daily_profit_loss`, `report_income_statement`; their query semantics differ from cash/account projections.
- `api/execute_rec.php` + `lib/rec_execution.php`: version hash, date/mode/account/recipient validation, `BEGIN IMMEDIATE`, status conditional update, execution/files/log in one transaction; catch rollback.
- `api/undo_rec_execution.php` + `lib/rec_undo.php`: POST+CSRF+write guard; service handles reversal/restoration in transaction (inspect service for final acceptance test).

## Findings requiring corrections to prior discovery docs

1. Per-account transfer commission computation differs: `ledger_matrix()` explicitly charges `from_comm` to from-account (debit) and company (credit), and `to_comm` to to-account (credit) and company (debit). `api/account_balance.php` single and all-currency paths only sum transfer principal, **not commission**. `customer_statement.php` includes the matching customer-side commission. Thus output differs by projection unless hidden page logic applies separate adjustment. **Verified code discrepancy; business-intent still needs approval.**
2. `ledger_sums()` adds both from_comm+to_comm on both global debit and credit totals; this is aggregate symmetric, but not enough to establish correct individual account balance.
3. `transactions.status` is initialized pending, but `ledger_matrix`, `account_balance` and statement principal queries shown do not consistently filter by status. `transaction_status.php` permits arbitrary status string from GET and no audit log. Whether pending should count is unknown policy; currently code suggests status change may not change some balances.
4. Received-hawala destination credit in `hawala_ledger_for_account` and `ledger_matrix` uses **send_currency/send_amount**, not rec_currency/rec_amount. This matches account_balance logic. UI/API stores both currencies and amounts for exchange. Need determine whether receipt's credited destination is always principal send units (likely for pass/execution), while exchange info is only a quote, or a genuine second-currency effect. Do not normalize without owner confirmation and golden cases.
5. `report_income_statement()` sums commission from sent/received hawala (not transfer commissions); `ledger_matrix` includes transfer commissions in accounts; README says remittance commissions currently report-only/no balance effect. Cross-report/business definition must be confirmed.
6. Customer single balance, statements, ledger matrix and report functions use separate SQL/projections; no single canonical posting ledger exists. Reconciliation tests are mandatory.

## پوشش صفحات و API

صفحات و endpoints فهرست‌شده در `../discovery/pages-inventory.md` و `../discovery/api-inventory.md` بازبینی شدند. مواردی که قبلاً Verified نامیده شده‌اند فقط تا محدودهٔ شواهد تابع/API درج‌شده Verified هستند؛ هیچ page parity کامل تأیید نمی‌شود. برای every feature status and exact evidence, see those docs and the matrix.
