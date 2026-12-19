# فرمول‌های محاسباتی مستندشده از کد

**واحدها:** هر amount در واحد currency ستون/ردیف است؛ هیچ جمع بین ارزهای مختلف بدون نرخ تبدیل صریح معنی ندارد. مثال‌ها محاسبهٔ expression کد هستند، نه خروجی تأییدشدهٔ owner. rounding: مگر گفته شود round در کد دیده نشده است.

## 1. Debit / Credit / net

- Simple journal: debit side = amount اگر trans_type=`debit`; credit side = amount اگر `credit`.
- Balance API: `net = sum(credit) - sum(debit)`.
- مثال: افتتاحیه A: debit 100 USD, credit 30 USD؛ journal credit 20 USD → D=100, C=50, net=−50 USD. Display label طلب/قرض برای علامت net نیاز به تأیید دارد.

## 2. FX base value

Functions `ex_unit_in_base`, `ex_ratio`, `ex_market_rate`, `ex_auto_formula` in `lib/exchange.php`.

Given base AFN, AFN rate=1, USD `is_higher=1,rate=68`:
- unit(USD)=68 AFN/USD; unit(AFN)=1 AFN/AFN.
- ratio(USD,AFN)=68/1=68 AFN per USD; market rate=max(68,1/68)=68 (rounded six decimals); auto formula=multiply.
- `ex_convert(10 USD,68,multiply)=680 AFN`.
- reverse `ex_convert_back(680 AFN,68,multiply)=10 USD`.
- If purchase=AFN and sale=USD, ratio=1/68<1; market rate remains 68; formula divide; 680 AFN / 68 = 10 USD.

If either currency rate <=0, ratio/rate can be 0; code does not invent market rate. `ex_market_rate` uses 6 decimals; amount calculation rounds 2 decimal places. Which scales should be used per currency is not encoded.

## 3. Exchange market baseline and P&L

Let purchase=10 USD, sale=700 AFN, manual rate=70, market rate=68, formula=multiply, calculation_input=`sale_amount` (code comment: purchase entered).
- Market sale baseline=`round(10*68,2)=680 AFN`.
- Diff=`700−680=20 AFN`; because calculation_input is sale_amount, code returns amount 20, status `loss` (counterintuitive); if calculation_input=`purchase_amount`, it returns status `profit`.
- If `abs(rate−rate_default)<0.000001`, code returns neutral 0 independent of sale difference.
- Else if `abs(sale−baseline)<0.005`, neutral 0.

These are **observed function outputs**, not accepted economic semantics. `pages/profit_loss.php`, `report_income_statement()` and `report_daily_profit_loss()` aggregate/sign/convert this value differently. No trusted final P&L oracle yet.

## 4. Account exchange postings

For purchase 10 USD, sale 680 AFN, purchase_account=C, sale_account=A, ex_type=account_exchange:
- `exchange_sides_for_account(A)`: debit 10 USD, credit 680 AFN. A net: −10 USD, +680 AFN.
- company C gets inverse legs: credit 10 USD, debit 680 AFN.
- Each currency's system legs balance separately. Cash summary excludes account_exchange.

For client-to-client with purchase A, sale B:
- A (purchase side): credit 10 USD and debit 680 AFN.
- B (sale side): debit 10 USD and credit 680 AFN.
- This is exact code behavior; whether this captures intended customer exchange is owner-confirmation required.

Cash exchange: both accounts usually company; purchase currency credited, sale currency debited. `cash_sums_by_date` adds purchase amount to cash and subtracts sale amount.

## 5. Journal exchange formula

`api/save_journal.php` only fills the missing opposite amount:
- `trans_type=debit`, paid=10 USD, rate=68, formula multiply, received empty ⇒ received=round(10×68,2)=680.
- `trans_type=credit`, received=680 AFN, paid empty, same rate/formula ⇒ paid=round(680×68,2)=46,240 (literal current expression). This conflicts with inverse conversion likely expected 10 USD, but cannot be changed or presumed without owner/legacy test.
- divide branch reverses operation per code: debit received=paid/rate; credit paid=received/rate.
- same paid/received currency returns HTTP 400; amounts <=0 / missing currencies can skip row.

## 6. Transaction principal and commissions

Example A→B, amount=100 USD, from_comm=2, to_comm=3. All fees treated as USD by current schema/helper/report assumption.

- `ledger_matrix`: A debit=102 USD; B credit=103 USD; company credit=2 and debit=3 USD; system aggregate D=105,C=105.
- Account snapshot `api/account_balance.php`: A debit=100, B credit=100 (fee omitted); statement adds A from_comm debit 2 and B to_comm credit 3.
- `ledger_sums`: aggregate adds amount+both fees to both global D and C.
- P&L page totals both fee columns as commission income without sign reversal.

No rounding applied at API save; `(float)` cast. This cross-path delta is verified. Policy should decide fee effects and then code must be tested against one canonical posting table.

## 7. Hawala formulas / balance side

### Sent
For A→R, send 100 USD, receive 680 AFN, exchange form:
- row stores both currency/amount pairs and rate/formula.
- A from side debit 100 USD if noncancelled; R to side credit 680 AFN if account exists; pending/done status does not change that side in examined ledger helpers.
- if no rec values, save endpoint substitutes send currency/amount.
- cash sent type: cash summary adds 100 USD (if noncancelled); account type does not change cash.

### Received
For R source, send 100 USD and rec 680 AFN:
- pending: R debit 100 USD.
- after done to A: current account ledgers credit A 100 USD (send pair), not 680 AFN (rec pair).
- done cash execution to company and rec_type without_account: cash summary subtracts 100 USD on effective execution date.
- Whether rec pair is quote-only or settlement amount is unknown.

### Commission fields
`dr_comm_cur/dr_comm`, `cr_comm_cur/cr_comm` are stored; `report_income_statement()`/`pages/profit_loss.php` aggregate both for noncancelled hawala; examined balance helper does not post hawala commissions. No net-fee formula is present in those routes.

## 8. Expense and other data

Expense example amount1=50 AFN, amount2=5 USD:
- cash summary: AFN−50 and USD−5.
- `report_income_statement` sums both columns by currency/category, net subtracts expense totals.
- `pages/profit_loss.php` inspected aggregate reads currency1/amount1 only; thus USD second component is not included in its `expTotals` projection. Difference is verified.
- Save API casts to float; no rounding/validation in shown endpoint.

Cheque: no balance debit/credit formula established. `cs_pending_cheques` returns sum(amount) as separate pending total; not part of shown ledger matrix.

## 9. Report aggregation

- Daily report `report_daily_profit_loss`: P&L sign from profit_status (`loss` negative, `profit` positive, else zero), converts using currency table rate/formula; `difference = today's P&L - previous report-day P&L` (not cumulative). Its `amounts_converted[code]` in inspected code equals `round(volume,2)` and no conversion is applied there despite comment. Needs golden output.
- Income statement `report_income_statement`: exchange P/L signs status and uses sale currency fallback purchase; commission sums CR+DR for noncancelled sent/received; expenses both currency amount columns; net per currency income−expense.
- Page `profit_loss.php`: raw `profit_loss` aggregate in purchase currency; adds all transfer and noncancelled hawala commission totals; expense1 only; converts per-currency values with `to_usd` current currency rate/formula. These are distinct formulas.

## 10. Storage and precision summary

SQLite columns `REAL`; PHP float; explicit round calls limited to described exchange/journal/report expressions. Formatting (`fa_num`) rounds display to 2 digits but does not change DB. No universal financial decimal policy, arithmetic precision, historical rate snapshot or UTC ledger instant is present. Therefore outputs beyond exact listed expressions remain **Unspecified**, not golden-approved.
