# فهرست APIها و سرویس‌ها

**روش:** بررسی همهٔ `api/*.php` برای method/input, role guard, SQL/write و helperهای مستقیم. متد HTTP همه endpointها در این جدول به‌صورت `GET/POST` فقط وقتی کد فرم را نشان می‌دهد؛ بعضی endpointها با query string تغییر می‌دهند. CSRF coverage کل سیستم verified نشده است.

| Endpoint | ورودی/خروجی و اثر شناخته‌شده | Auth / داده / وضعیت |
|---|---|---|
| account_balance | id,currency؛ ماندهٔ openings، transaction و ledger را JSON می‌کند | login; customers + ledger tables; **Partial** |
| backup | فایل backup با `VACUUM INTO` | admin; DB file; **Verified** |
| calendar_events | start/end؛ شمارش رویدادهای روزانه | login; dates from business tables; **Partial** |
| check_duplicate | type/number/account/code؛ پاسخ duplicate | login; hawala/transactions/customers; **Partial** |
| currency_order | code,dir؛ swap sort_order | admin; currencies; **Verified** |
| customers_search | q,limit؛ customer id/code/name، cap و query | login; customers; **Verified** |
| delete | t,id؛ حذف entity با guardهای موردی (currency/customer/user و…) | login; user admin; business writes generally viewer guard not apparent; **Partial / review security** |
| execute_rec | id, csrf, receiver details/files; execute service | write; rec_hawala/execution/file; **Verified** |
| export_csv | t, filters/date/account/currency; CSV | login; several business tables; **Partial** |
| export_json | export tables as JSON | login; broad DB read; **Verified** path; sensitivity/admin scope needs review |
| hawala_status | t,id,status,note; update status and insert log | login; sent/rec + status log; **Partial security** |
| hide_account | id,hide; update customer.hide_balance | login; customers; **Partial security** |
| import | csv,type; rows inserted by type | write; customers/opening/journal etc.; **Partial** |
| journal_entry | id and payload; read/edit journal row | login for read, write for update; journal_entries; **Verified** path |
| login | username/password; session on password_verify match | public; users; **Verified** |
| logout | destroy session | session; **Verified** |
| mark_statement | kind/ref/customer/seen/color; insert/update mark | write; statement_marks; **Verified** basic path |
| next_number | customer code sequence | login; customers; **Verified** |
| pass_hawala | ids/group account pass action | write; rec_hawala; **Partial** |
| rec_document | execution document fetch by identifiers | login; rec_execution_files; **Partial security** |
| reset_data | reset data after precautions/backup | admin; many tables; **Partial** requires review restore semantics |
| restore | restore uploaded backup | admin; whole DB; **Partial** |
| save_adjust | balance adjustment | write; journal/opening or adjustments; **Partial** |
| save_category | category | write; expense_categories | **Verified** basic |
| save_cheque | cheque form | write; cheques | **Partial validation** |
| save_currency | currency create | admin; currencies | **Partial** |
| save_customer | customer save (simple path) | write; customers | **Partial** |
| save_customer_full | customer + opening/KYC files/self-access/edit behavior | write; customers/opening_balances/uploads | **Partial** |
| save_exchange | exchange validate/normalize and create/update, optional doc | write; exchanges; `ex_validate`,`ex_prepare` | **Partial** |
| save_expense | inserts expense fields, casts amount float | write; expenses | **Verified** input/write path |
| save_journal | JSON batch rows; insert journal entries | write; journal_entries | **Partial** atomicity/validation |
| save_letterhead | admin; settings + upload/remove image/title | admin; settings/uploads | **Partial** |
| save_morning_rate | date,currency,rate; insert history + update currency current rate | write; morning_rates/currencies | **Verified** |
| save_rates | base_currency and rate/is_higher map | admin; currencies/settings | **Verified** basic |
| save_rec | JSON row(s); received hawala | write; rec_hawala, channel/customer checks | **Partial** |
| save_sent | JSON row(s); sent hawala | write; sent_hawala/customer checks | **Partial** |
| save_setting | k,v upsert | admin; settings | **Verified** |
| save_simple | whitelisted table/column CRUD for master data | write; branches/channels/partners/agents etc. | **Partial** security allowlist |
| save_transactions | JSON batch; transfers | write; transactions | **Partial** validation/atomicity |
| save_user | name/username/password/role; hashed create | admin; users | **Verified** create; role enum/input restrictions partial |
| transaction_status | id,status; update transaction status | login; transactions | **Partial security** |
| undo_rec_execution | csrf/id; reverse execution service | write; rec_hawala/executions | **Verified** service path |
| update_currency | code/name/rate/is_higher update | admin; currencies | **Verified** |
| update_rec | rec fields, account/type and duplicate validation | write; rec_hawala | **Partial** |
| update_rec_execution | csrf/id/files; create revision through service | write; rec_executions/files | **Verified** service path |
| update_sent | sent fields and account/duplicate validation | write; sent_hawala | **Partial** |

## Service/function map (مهم)

- `config.php`: PDO bootstrap, app/timezone/locale, authentication role helpers, customer code functions, account/company helpers.
- `db.php`: schema initialization/version/migrations, indexes, daily backup/rotation/precaution.
- `lib/balance.php`: currency/account labels, journal/exchange/hawala ledger sides, sums/matrix/cash, pending balances.
- `lib/exchange.php`: base currency, rates, ratios, conversion, profit, account normalization, validation/preparation.
- `lib/reports.php`: report ledger rows, day rates, daily P&L, income statement.
- `lib/customer_statement.php`: statement modules/kinds, previous balance, pending transaction/cheque and renderer.
- `lib/rec_execution.php`, `rec_undo.php`, `rec_documents.php`, `rec_receipt.php`: execution lifecycle, revision/undo, attachment validation and receipt data.
- `lib/transaction_details.php`, `listui.php`, `jalali.php`, `datex.php`, `i18n.php`, `customer_guard.php`: detail formatting, list UI, date/calendar, translations and customer deletion protection.

## امنیت API: نکات بررسی‌شده و شکاف

مشاهدهٔ mixed conventions: `api_require_write()` روی writeهای زیادی؛ برخی status/hide/mark تنها login دارند و mutation را با GET انجام می‌دهند. JSON export فقط login دارد و potentially همه جدول‌ها را می‌خواند. این‌ها یافتهٔ نیازمند threat review هستند، نه نتیجهٔ exploit. CSRF در اجرای مدارک/undo صریح است اما coverage عمومی دیده نشده. API design نسخه‌دار، schema validation یکنواخت، rate limit و audit کامل مشاهده نشد.
