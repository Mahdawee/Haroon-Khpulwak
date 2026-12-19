# Golden Reference & Financial Behavior Specification

**Purpose:** مرجع قابل version-control برای رفتار قدیمی و معیار parity نسخهٔ جدید. وضعیت: پیش‌نویس شواهدی؛ golden output تأییدشدهٔ owner هنوز موجود نیست. هیچ‌یک از اختلاف‌ها در کد اصلاح نشده‌اند.

## 1. قواعد و برچسب اطمینان

- **Observed code behavior**: نتیجهٔ مستقیم مسیر فعلی در فایل/تابع ذکرشده؛ ممکن است bug/تناقض باشد.
- **Owner-approved rule**: در این پاس هیچ‌کدام برای موارد اختلافی اخذ نشده‌اند.
- **Golden expected**: هنوز باید سناریو روی legacy ایزوله اجرا و خروجی تصدیق شود.
- مبلغ debit/credit خام بر اساس کد از ستون‌های ثبت‌شده است. مقدار net در API حساب = `credit − debit`; این لزوماً معنی اقتصادی «طلب/بدهی» برای هر نوع حساب را اثبات نمی‌کند.
- هر سند باید در واحد ارزی خودش مقایسه شود؛ USD + AFN را بدون تبدیل مصوب جمع نکنید.

## 2. موجودیت‌ها و write path

| عملیات | UI → API/تابع | ذخیره |
|---|---|---|
| Journal multi-row | header modal → `assets/js/app.js:317` → `api/save_journal.php` | `journal_entries` |
| Transfer multi-row | `app.js:489` → `api/save_transactions.php` | `transactions` |
| Sent hawala multi-row | `app.js:654` → `api/save_sent.php` | `sent_hawala` |
| Received hawala multi-row | `app.js:755` → `api/save_rec.php` | `rec_hawala` |
| Received pass-bulk | `pages/recieved_hawala.php` POST → `api/pass_hawala.php` | update `rec_hawala`; no execution document/log in this route |
| Received single execution | page → `api/execute_rec.php` → `execute_pending_rec()` | `rec_hawala`, `rec_executions`, `rec_execution_files`, `hawala_status_log` |
| Exchange | modal/edit → `app.js:1156` → `api/save_exchange.php` → `ex_validate/ex_prepare` | `exchanges` |
| Customer/opening | `pages/customers_add.php` → `save_customer_full.php` | `customers`, `opening_balances` |
| Expense/cheque | `app.js:1254/1259` → respective save endpoint | `expenses` / `cheques` |

## 3. Account projection definitions

1. **Account snapshot API** (`api/account_balance.php`):
   - Single currency: opening debit/credit + `journal_ledger_for_account` + transfer principal only + `hawala_ledger_for_account` + `exchange_ledger_for_account`; returns `balance=credit−debit`.
   - all currencies: opening/journal/transfer principal/hawala/exchange net; convert each using `to_usd(amount, rate, formula)` and sum.
   - Does not apply transaction `from_comm`/`to_comm` in inspected query path.
2. **Balance sheet page** (`pages/balance.php`): `ledger_matrix()` by account/currency, values are credit/debit/net according to filter. `ledger_matrix` does include transaction commission legs.
3. **Dashboard** (`pages/dashboard.php`): `ledger_sums()` totals system-wide debit/credit, `cash_sums()` cash balances, `pending_sums('rec_hawala')`; P&L totals are not dashboard KPI in inspected markup. `ledger_sums` has its own commission aggregation.
4. **Customer statement** (`render_customer_statement`): queries row-by-row, includes customer-side transaction commissions; pending transaction summary is a separate function; date window default two months, previous balance aggregated by `cs_prev_balance`.
5. **Reports**: `report_ledger_rows()` and `report_income_statement()` are separate constructions; `pages/profit_loss.php` contains another direct profit/currency calculation distinct from `report_income_statement()`.

These are distinct projections. Until reconciled, none is designated canonical golden ledger.

## 4. Behavior by operation — code evidence and uncertainty

### 4.1 Journal

- Simple `trans_type=debit`: `currency/amount` becomes debit; `credit`: becomes credit (`journal_row_sides`).
- Exchange row stores `paid_*`, `recieved_*`, `rate`, `formula`, and trans_type. On save, if opposite amount missing: credit input calculates paid=`round(recieved*rate,2)` for multiply (or recieved/rate); debit input calculates received=`round(paid*rate,2)` (or paid/rate). Same currency is rejected 400; invalid/incomplete row may be skipped. See `api/save_journal.php`.
- Account-side journal mapping from `journal_sides_for_account`: customer gets side matching trans_type (credit→received; debit→paid); for customer exchange the company opposite side is special mapped (credit→company credit of paid; debit→company debit of received). Company-owned cash row carries both.
- `journal_company_cash`: simple credit enters / debit exits; exchange customer credit: paid is cash-in; debit: received is cash-out; company-owned exchange: received in, paid out.
- **not approved:** economic correctness of the formula direction, and whether an exchange journal is intended balanced in the conventional accounting sense.

### 4.2 Transfer

- Save stores principal amount/currency, from/to account, both commissions, `status='pending'` (`save_transactions.php`). Only same account prohibited; transaction number required and digits-only, but no unique index; amount positivity is not enforced by shown endpoint.
- `ledger_matrix`: from account debit = principal + from_comm; to account credit = principal + to_comm; company receives credit of from_comm and debit of to_comm. Aggregate debit and credit both sum principal + both commissions.
- `account_balance`: from debit / to credit = principal only. Statement adds corresponding customer-side commission. P&L page adds both commission fields as income totals. These different routes are observed, not harmonized.
- status endpoint writes arbitrary supplied string via GET; inspected balance projections do not consistently filter status. Expected semantics pending/done are unresolved.

### 4.3 Sent hawala

- Save enforces cash source=company; account type requires nonempty source; optional `to_account` must be customer type rep; source/destination differ; names and numeric nonempty number required; status pending. For falsy/missing rec fields, rec currency/amount falls back to send.
- `hawala_ledger_for_account`: noncancelled source gets debit send amount/currency; nonempty destination gets credit rec amount/currency, irrespective of pending/done. `ledger_matrix` same; account snapshot same. cash only for `sent_type='sent_hawala_cash'`, adds send amount for noncancelled rows.
- Commission stored in row; not a principal ledger leg in helper. Report income functions include commissions. Exact fee posting policy remains unanswered.

### 4.4 Received hawala

- Save requires source ctype rep, sender/receiver, numeric number; creates pending. Both send and receive values stored; empty/falsy rec falls back to send.
- Ledger: source rep debit send currency/amount for noncancelled regardless of status; destination credit **send currency/amount** only when `done`, irrespective of rec pair. `ledger_matrix`/statement/account helpers are consistent on this point. `report_ledger_rows` uses execution date for done credit; most account-level queries use transaction date or `rec_effective_execution_date` depending path.
- Bulk pass: pending-only update to done and destination; noncompany destination changes type to with-account, company keeps existing type. No explicit transaction across selected IDs and no status log in this route.
- Single detailed execution is transactional (`BEGIN IMMEDIATE`); records execution details and file BLOBs, updates status+execution ID+log; cash decreases only when type without-account, done, to company in `cash_sums_by_date`.
- The value/meaning of `rec_currency/rec_amount` is unresolved for converted remittances.

### 4.5 Exchange

- `ex_unit_in_base`: base is 1; other currency value is rate if is_higher else 1/rate. `ex_ratio=unit(purchase)/unit(sale)`. Market rate is absolute orientation >=1 rounded 6; formula auto multiply if ratio≥1 else divide.
- `ex_prepare`: fills market rate from rate_field_default/daily_rate/market rate; rate≤0 falls back; calculates only missing amount and rounds to 2. `ex_profit` compares sale amount vs sale baseline and flips status according to `calculation_input`.
- `exchange_sides_for_account`: cash/purchase account credit purchase; sale account debit sale. Noncash two-account: purchase side gets credit purchase and debit sale; sale side gets debit purchase and credit sale. `exchange_system_legs` and `ledger_matrix` expose both sides. Cash summary includes cash_exchange only.
- DB row records sale/purchase currencies/amounts/rate/formula/accounts/doc/P&L fields. No separate posted ledger lines.
- Actual P&L interpretation must account for a difference: `pages/profit_loss.php` groups raw exchange profit_loss by **purchase_currency** and sums raw values; `report_income_statement()` signs status and uses sale currency fallback; `report_daily_profit_loss()` signs and converts with current `currencies` formula/rate. No approved choice yet.

### 4.6 Opening, expenses, cheques, adjustments

- Opening is per customer/currency with debit, credit, date; balance uses both. Editing customer deletes old openings then reinserts, without an enclosing transaction (`save_customer_full.php`).
- Expenses: `currency1/amount1`, `currency2/amount2`; cash summary subtracts both. `report_income_statement()` includes both; `pages/profit_loss.php` direct `expTotals` query reads only currency1/amount1. This is a confirmed code-path discrepancy.
- Cheques are stored in `cheques`; `cs_pending_cheques()` sums all rows by account/currency without status column; balance_matrix and account_balance snippets do not post cheque legs. Statement displays pending cheque as separate informational summary. Whether they affect spendable/financial balance is unknown.
- `save_adjust.php` stores `adj_plus_<currency>` and `adj_minus_<currency>` setting values, not a transaction/ledger row. `pages/balance.php` reads them; need complete table rendering path to determine final adjustment arithmetic. No signed entry/audit trail.

## 5. Batch/operation error semantics

Journal, transfer and both hawala save endpoints loop and issue inserts without explicit `BEGIN/COMMIT`; PDO autocommit means preceding inserts may remain if a later row returns an error. Some bad rows are skipped (`continue`) with overall response `ok=true` and count of inserted rows. Invalid row exits can therefore return error after prior writes. No idempotency key; re-submit can create duplicates. This is code-derived, no live operation required to establish structure. Exact observed DB persistence under mid-batch failure should be demonstrated only on isolated copy.

## 6. Parity rule

Do not “fix” legacy inconsistencies in the new application by selecting a preferred projection. First preserve exact input scenario and record each legacy output separately (API snapshot, balance sheet, statement, dashboard, P&L). Owner chooses which observed behavior is required compatibility vs legacy defect. Any accepted modernization must be explicit, versioned and have dual-run reconciliation/exception report.
