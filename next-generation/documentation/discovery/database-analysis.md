# تحلیل پایگاه دادهٔ فعلی

**منبع مشاهده:** `schema.sql`, `db.php` (`DB_SCHEMA_VERSION=20260920`, `db_migrate`), و introspection read-only از SQLite checkout برای جداول/ستون‌های حاضر. هیچ DDL/داده‌ای تغییر نکرد. فایل DB فعلی ممکن است snapshot محلی باشد؛ منبع حقیقت ساختاری در کد init/migrations است و بعضی columnها در نسخه‌های مختلف ایجاد می‌شوند.

| جدول | PK / یکتا | ستون‌ها (نام: نوع SQLite/مفهوم) | شاخص/یادداشت |
|---|---|---|---|
| currencies | code TEXT PK | name_fa TEXT NOT NULL, rate_to_usd REAL, formula TEXT, is_higher INTEGER, sort_order INTEGER | sort_order افزودهٔ migration |
| customers | id TEXT PK | code, firstname, lastname, phone, email, account_no, address, ctype, created_at; cust_username/password, self_access, photo, tazkira_copy, sign_copy, upload_file, created_by, hide_balance, type_h_k, danger_grade, kyc_expiry, card_type, card_number, source_of_income, monthly_income, goal_of_account | code در schema یکتا نیست؛ customer fields حساس |
| opening_balances | id INTEGER AI PK | customer_id, currency, debit REAL, credit REAL, date TEXT | index customer_id,currency |
| journal_entries | id INTEGER AI PK | date, trans_type, account_id, journal_type, currency, amount REAL, rate REAL, formula, paid_currency, paid_amount REAL, recieved_currency, recieved_amount REAL, description, mashkok, comm, created_at, created_by | index account_id,currency و date |
| transactions | id INTEGER AI PK | date, trans_num, currency, amount REAL, from_account, to_account, from_comm REAL, to_comm REAL, description, mashkok, created_at, created_by, status | index from/to+currency, date, status |
| sent_hawala | id INTEGER AI PK | date, hawala_num, hawala_is_rate, sent_type, send_currency/amount, rec_currency/amount, rate, formula, from_account, to_account, sender, receiver, province, description, dr_comm_cur/dr_comm, cr_comm_cur/cr_comm, status, created_at, created_by, channel_id | index status/date, from/to account |
| rec_hawala | id INTEGER AI PK | date, hawala_num, hawala_is_rate, rec_type, send/rec currencies & amounts, rate, formula, from/to account, sender, receiver, province, description, dr/cr commission pairs, status, created_at, created_by, channel_id, execution_record_id, execution_generation, execution_date, executed_at | index status/date, from/to account, execution_date |
| exchanges | id INTEGER AI PK | date, ex_type, sale_purchase, purchase_currency/amount, sale_currency/amount, rate, formula, purchase_account, sale_account, description, profit_loss, created_at/by, daily_rate, doc, rate_field_default, sale_amount_default, profit_status, calculation_input, debit_type, lilam | index date/type/currencies/accounts |
| cheques | id INTEGER AI PK | date, cheque_num, account_id, currency, amount REAL, description, created_at/by | index account |
| expenses | id INTEGER AI PK | date, ex_type, title, category, currency1, amount1, currency2, amount2, description, created_at/by | index date |
| activities | id INTEGER AI PK | text, type, created_at | free-text activity; no guaranteed audit semantics |
| users | id INTEGER AI PK; username UNIQUE | name, username, password, role | password hash in current login path |
| settings | k TEXT PK | v TEXT | generic key-value; key semantics dispersed |
| channels | id INTEGER AI PK | name | no observed FK |
| branches | id INTEGER AI PK | name, phone, address | no observed FK in table |
| partners | id INTEGER AI PK | name, phone, share REAL | no observed FK |
| agents | id INTEGER AI PK | name, phone, commission REAL | no observed FK |
| expense_categories | id INTEGER AI PK | name | category stored as text in expenses; no FK |
| morning_rates | id INTEGER AI PK | date, currency, rate REAL, created_at | index date |
| statement_marks | composite PK(kind,ref_id) | customer_id, seen, color | index customer_id; generic cross-record mark |
| rec_executions | id INTEGER AI PK | hawala_id, execution_date, mode, to_account, recipient_name, phone, tazkira, father_name, address, notes, snapshot, created_by, created_at, event, previous_id | index hawala_id,id |
| rec_execution_files | id INTEGER AI PK; UNIQUE(execution_id,kind) | execution_id, kind, mime, size, sha256, content BLOB | private documents as BLOB |
| rec_execution_origin | hawala_id INTEGER PK | rec_type, to_account | snapshot of original execution state |
| hawala_status_log | id INTEGER AI PK | htype, hid, hnum, agent_id, to_account, currency/amount, to_currency/to_amount, old_status/new_status, note, created_by/at | no observed FK/index |

### Constraints, type, performance

- Most date/account/reference columns are plain TEXT, no declared FK; enum-like values are text without CHECK. Financial amounts and rates predominantly REAL. IDs are local AUTOINCREMENT except customer UUID-like text ID and currency code.
- No general unique constraint for transaction/hawala number or account code observed; selected application duplicate checks only. `users.username` unique; document kind unique per execution; statement mark composite unique.
- DB config enables WAL, synchronous NORMAL, cache_size -64000, temp_store MEMORY, busy_timeout 5000; listed indexes are in `db.php`.
- Schema migration uses `ALTER TABLE ADD COLUMN` and idempotent conditionals; current schema version is one scalar. Migration functions include one-time corrective exchange formula/account transformations; these are operationally significant and should not be replayed blindly against migrated data.
- `db_auto_backup_daily`, backup/restore behavior and retention still need separate verification. Foreign key enforcement is not established by current inspection.

## وضعیت

جداول و ستون‌های حاضر: **Verified** در کد/DB checkout. کامل بودن برای تمام نسخه‌های قدیمی: **Partially Verified**؛ برای آن dump قدیمی لازم است که طبق درخواست این مرحله بررسی نمی‌شود. معنی برخی ستون‌های legacy (`debit_type`, `lilam`, `mashkok`, `comm`, `execution_generation`) و null/empty semantics: **Partially Verified/Unknown**.
