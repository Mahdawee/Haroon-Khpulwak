# ممیزی محاسبات مالی و دقت عددی

## دامنه و روش

ردیابی static در `schema.sql`, migrations/db, `lib/exchange.php`, `lib/balance.php`, `lib/customer_statement.php`, `lib/reports.php`, و save APIs. هیچ numeric scenario روی برنامه/DB اجرا نشده؛ محاسبات زیر از expressionهای موجود استخراج شده‌اند. SQL/فایل‌های گزارش به دلیل جدا بودن projectionها باید بعداً روی fixture آزمایش شوند.

## مبلغ، ذخیره، گردکردن

- مبلغ‌های اصلی، نرخ‌ها و commission در SQLite `REAL` هستند. SQLite REAL IEEE-754 binary floating point؛ APIs نیز معمولاً `(float)` cast دارند. مقادیر اعشاری دقیقِ پول تضمین نمی‌شوند. **Verified**.
- کد فقط برخی محاسبات `round(...,2)` می‌کند: journal exchange missing side (`api/save_journal.php`)، exchange output/market sale/profit (`lib/exchange.php`) و گزارش‌ها. ذخیرهٔ ساده/transfer/hawala/expense floats مستقیم است؛ scale per currency و rounding mode global تعریف نشده. **Verified**.
- `number_format` در `fa_num` روی float است و صرفاً نمایش ۲ decimal است؛ ذخیره/ledger precision را به دو اعشار محدود نمی‌کند. **Verified**.
- تاریخ transaction text `Y-m-d`; timestamp محلی `date()` با timezone از settings. UTC instant، precision، DST/zone annotation و monotonic sequence عمومی در دیتابیس نیست. **Verified**.

## نرخ و تبدیل: formulaهای دقیق در کد

- `ex_unit_in_base(code)`: ارز پایه → 1؛ اگر نرخ نامعتبر/صفر → 0؛ اگر `is_higher=1` → `rate_to_usd`; در غیر آن → `1/rate_to_usd`.
- `ex_ratio(purchase,sale)=unit(purchase)/unit(sale)`.
- `ex_market_rate = round(max(ratio,1/ratio),6)`؛ zero if unavailable.
- `ex_auto_formula`: ratio<1 → divide, else multiply.
- `ex_market_rate_for_formula`: multiply → round(ratio,6); divide → round(1/ratio,6).
- `ex_convert(x,r,multiply)=x*r`; divide=`x/r`; `ex_convert_back` inverse.
- `ex_prepare`: manual formula accepted else auto; default rate from rate_field_default, daily_rate, then market rate; if rate≤0 use market. Only missing amount calculated (not both overwritten): when sale missing, round(convert(purchase),2); when purchase missing, round(convert_back(sale),2). Existing amounts are retained.
- `ex_market_sale_amount`: baseline at market rate, rounded 2; sale-input branch has special inverse based on `calculation_input`.

All above **Verified as code behavior**, not correctness of direction semantics for every currency pair. Configuration `formula` is stored but `ex_unit_in_base` uses is_higher (with fallback from formula only if column absent in returned map); migration/old rows can differ. Unknown rates produce 0 and manual rate path is allowed.

## تبادله P/L: exact implementation + audit concern

`ex_profit(sale_amount, sale_amount_default, rate, rate_default, calculation_input)`:
1. If rate & default >0 and absolute difference < 1e-6, result `[0,neutral]`.
2. If absolute sale-vs-market amount difference < .005, `[0,neutral]`.
3. Otherwise `diff=sale−baseline`; if calculation_input is `sale_amount` (comment says user typed purchase amount): positive diff => status `loss`, negative=>`profit`; for the other value it flips.
4. Amount is absolute diff rounded 2.

Potential issue: P&L currency selection in `report_income_statement` is sale currency if available else purchase; `report_daily_profit_loss` converts profit by static currency rate/formula, while its per-day rates are separately obtained from morning_rates (`report_day_rate`). It appears the daily rate is exposed but not used in that conversion expression. The report volume `amounts_converted` code currently stores `round(vol,2)` without conversion in inspected function, despite comments mentioning conversion. These are **Verified code facts; likely semantic/report defect requires owner + legacy comparison**, not silently corrected.

## ژورنال و انتقال

- Simple journal stores one amount/currency and trans_type. No conversion.
- Exchange journal when missing opposite side uses rate and formula; credit branch if paid missing: `round(recAmt * rate,2)` if multiply else `/rate`; debit branch if received missing: `round(paidAmt * rate,2)` if multiply else `/rate`. Inputs/nonpositive/missing accounts can be silently skipped. This expression is **Verified**; whether rate orientation aligns with UI labels **Unknown pending golden case**.
- Transfer stores same transaction currency and principal in both endpoints. Commissions in same `currency` field by schema/API assumptions. `ledger_matrix` uses from_comm and to_comm as additional account effects; endpoint and statement do not all match (see verification report). No rounding at save.

## حواله و cash

- Sent save defaults rec_currency/amount to send currency/amount if absent/falsy; exchange entry can store distinct currencies. Balance from-account debits send; destination credits rec amount/currency only if to_account; cancelled excluded. Pending is included in inspected ledger query.
- Received save same defaults, requires `from_account` be ctype `rep`; its ledger debits representative send currency/amount regardless pending/done. A destination credit is added only when done, but uses send currency/amount, not rec currency/amount. Cash paid when `rec_type=without_account`, done, to=company; amount is send_amount and cash_sums date uses execution_date fallback to date.
- Commission fields are stored. P&L aggregates non-cancelled CR and DR commission separately per currencies in report_income_statement. Ledger helper snippets do not add hawala commission legs; README calls hawala commission report-only. This has code evidence but business approved interpretation unresolved.

## مانده‌ها و report projections

- Per account: `account_balance.php` single currency = opening debit/credit + journal helper + transfer principal + hawala helper + exchange helper; net=`credit−debit`. It omits transfer commissions.
- All-currency branch builds net from opening, journal, transaction principal, hawala and exchange; converts each net using `to_usd` and currency rate/formula. It omits transfer commission too.
- `ledger_matrix` includes opening, journal, transactions + transaction commissions, hawala, exchange. `ledger_sums` global aggregation processes several independent SQL loops and commission effects. `customer_statement` has separate query construction, includes transfer commissions on customer side and date/filter behaviors.
- `cash_sums_by_date`: cash exchanges (+purchase, −sale), noncancelled sent cash (+send), done received cash to company (−send), journal cash via helper and all expenses (−both amount columns). It does not include account exchange/client-to-client or account transfer principal. Whether direct cash transfer transactions are representable is not shown; no cash-specific flag on transactions.
- `report_ledger_rows` includes opening, journal, transfer, hawala, exchange and expenses; notably query scans whole tables into PHP arrays. Dashboard/balance P&L may call different functions.

**Conclusion:** no single canonical balance posting function/table. Balance/report discrepancies are concrete code risks and require reconciliation tests before parity.
