# تصمیم‌های مالی بحرانی برای تأیید مالک سیستم

هیچ مورد زیر در این مرحله انتخاب/اصلاح نشده است. برای هر تصمیم، پاسخ باید با مثال‌های ورودی، نتیجهٔ حساب‌ها و گزارش، تاریخ اثر و approver ثبت شود.

| ID | تصمیم / شاهد نسخهٔ جاری | گزینه/اطلاعات لازم |
|---|---|---|
| FD-01 | transfer commission: ledger_matrix با account_balance اختلاف دارد؛ amount + from/to fee | fee هر سمت دقیقاً کدام account را بدهکار/بستانکار می‌کند؟ آیا fees در balance API و statement و P&L باید یکسان باشند؟ مثال G-TR-002 |
| FD-02 | pending transfer از API ثبت؛ بعضی balance queryها status-filter ندارند، statement pending summary جداست | pending در balance نهایی، available balance یا فقط تعهد؟ transition matrix مجاز و اثر postings چیست؟ |
| FD-03 | received-hawala destination ledger uses send pair; fields rec pair stored | rec pair نرخ/quote صرف است یا مبلغ واقعی مقصد؟ مثال 100 USD -> 6,800 AFN، با destination account و cash execution |
| FD-04 | sent/received commission در reportها جمع می‌شود ولی helper ledger fee posting ندارد | report-only، expense/income account posting، یا net settlement؟ CR/DR labels و cancellation/timing را تعریف کنید |
| FD-05 | journal exchange credit formula literally computes rec × rate for missing paid | آیا rate همیشه multiplier mapping from paid->received است؟ اگر received side ورودی است، باید inverse باشد؟ مثال 680 AFN @68 expected USD amount؟ |
| FD-06 | exchange account/client-to-client posts two currencies to each side per helper | مثال debit/credit per account را تأیید؛ آیا هر transaction باید هر دو ارز در customer accounts ثبت کند یا فقط settlement currency؟ |
| FD-07 | `ex_profit` flips profit/loss based on `calculation_input`; report pages disagree on sign and currency | economic definition: profit vs loss, baseline, P&L currency, realized/unrealized, daily conversion and history rates |
| FD-08 | expenses amount2 included in cash and income statement but page profit_loss total reads amount1 only | Should both amounts represent actual outflows? which report is golden? |
| FD-09 | cheque appears in customer pending summary; not posted in balance helpers | Does cheque change ledger, available balance, cash, or only informational total? |
| FD-10 | Opening balance is separate debit/credit and has date; edit delete/reinsert | Opening date effective rules; can both debit and credit nonzero? amendment must be audit event? |
| FD-11 | `cash_sums_by_date` only includes listed cash modules; transactions table has no explicit cash type | Is there any cash transfer? What belongs in صندوق report and company account balance? |
| FD-12 | transaction/hawala numbers have application checks but no general unique constraint; transfer num digits-only and documentation says repeated allowed | Keep external number repeat policy; define operation idempotency independent of visible number |
| FD-13 | hard deletion of many financial rows; received execution has explicit undo/history | New system policy: reversal, void, correction, retention, permissions, delete of related docs |
| FD-14 | no fixed decimal scale/rounding in schema; some formula outputs rounded 2, rate 6 | Per-currency scale, rounding mode, intermediate precision, display scale; historical rates/versioning |
| FD-15 | `is_higher`, currency base settings, formula legacy columns can diverge | Canonical rate representation; whether historical conversion uses current/day/transaction rate; conversion when base currency changes |
| FD-16 | report functions have different filters/date handling (transaction status, received execution date, canceled rows) | Define each report inclusion criteria, date basis, as-of time, rounding and approved sample output |
| FD-17 | company identified by customer code='1'; account ID is mutable TEXT | Can company account be edited/merged? immutable identity, historic ID map and branch/account roles |
| FD-18 | offline operations can conflict on global cash/credit/number | Which actions allowed offline, per-device/branch limit/escrow, server approval, conflict resolution, negative balance policy |

## Must decide before implementation of financial behavior

FD-01 through FD-10 and FD-13 through FD-16 are blockers for a claim of financial parity. The new implementation may support a clearly approved, versioned policy that intentionally corrects legacy defects, but comparison must then report the approved divergence rather than silently mask it.
