# آمادگی برای طراحی/پیاده‌سازی و مهاجرت — دروازهٔ تصمیم

## پاسخ معیار پایان

| پرسش | نتیجهٔ فعلی | شاهد / شرط عبور |
|---|---|---|
| ۱. چه قابلیت‌هایی کاملاً شناخته شده‌اند؟ | ساختار صفحه/API، جداول حاضر و چند منطق helper مرکزی؛ چرخهٔ single received-hawala execution/undo در سطح سرویس؛ قواعد محاسبه و ledger exchange/journal در helperها تا حد کد | `discovery/*`, این verification report. «کاملاً» فقط برای رفتار تابع مشخص، نه کل محصول. End-to-end parity هیچ ماژول مالی هنوز تأیید نشده |
| ۲. قواعد مالی نامشخص؟ | معنای برخی pendingها، commission transfer vs report, received-hawala exchange settlement, FX rounding/source/date, P&L currency, cheque effect, correction/delete policy، cash transfer | `final-open-questions.md`; باید مالک مالی پاسخ و نمونه ارقام امضا کند |
| ۳. مشکلات فعلی؟ | REAL/float؛ projectionهای متعارض مانده؛ batch partial writes؛ نبود idempotency/unique business operations؛ hard delete؛ GET mutation؛ status/audit ناهماهنگ؛ no FK؛ queryهای unbounded | `legacy-risk-register.md` با source references |
| ۴. چه رفتاری عیناً حفظ شود؟ | page/menu/labels/RTL/Vazirmatn؛ فرم‌ها و گردش کار؛ نوع‌های journal/hawala/exchange؛ قوانین debit/credit و status فقط پس از تأیید با golden tests؛ report/print outputs؛ customer history/KYC and IDs/relations | ردیابی feature→test، snapshots، accepted financial rulebook، migration reconciliation |
| ۵. اصلاحات ضروری معماری؟ | money exact; append-only journal/reversal; canonical posting; ACID; idempotency; outbox/inbox and conflict policy; permissions/audit; DB constraints; pagination/query scaling; private encrypted backup | ADR + prototype + adversarial tests قبل از domain freeze |
| ۶. اطلاعات کافی برای شروع پیاده‌سازی؟ | **برای scaffold/prototype معماری: بله. برای بازسازی مالی/ماژول‌های production: خیر.** | مالک باید پرسش‌های High/Critical را پاسخ دهد؛ سپس golden scenarios روی legacy با دادهٔ ساختگی/تأییدشده اجرا شوند |

## Migration readiness: فعلاً NOT READY

- هیچ legacy SQL backup در این مرحله بررسی نشده و باید همین‌طور بماند تا فاز مجاز.
- schema حاضر از source current `schema.sql` + `db.php` migrations قابل استخراج است؛ DB checkout introspection فقط read-only بود. این ساختار لزوماً مطابق تمام نسخه‌های عملیاتی/قدیمی نیست.
- قبل از mapping نیازمند: complete DDL/version history، uniqueness/orphan report، row counts per table, currency/account reference census, status distributions, date ranges, financial totals per currency, document inventory/hash, duplicate IDs/sequence numbers.
- acceptance مهاجرت: source/target row counts by table (با explanation موارد تبدیل‌شده)، preserved legacy IDs/external refs، per-currency debit/credit/net, per-account statement opening/closing, status counts, attachments hashes, rejects/quarantine ledger, reproducible import manifest.
- مهاجرت باید dry-run روی copy، idempotent/resumable، backup verified, mapping versioned, error rows retained; هر اختلاف مالی stop gate و human signoff.
- data retention/privacy، دسترسی به KYC، password migration and reset, account-code collision, currency scale, time zone/calendar policy باید روشن شوند.

## شرط اجازهٔ آغاز بازسازی مالی

1. پاسخ کتبی به تمام High/Criticalهای `final-open-questions.md` و risk register.
2. golden dataset کوچک و مصنوعی/مالک‌تأییدشده با ledger/reports outputs از قدیم.
3. تست end-to-end UI→API→DB→balance/statement/report در محیط legacy copy؛ خطاهای موجود مستند شوند.
4. ADRهای money, posting, offline authorization, sync conflicts, identity/permissions و backend/database.
5. دریافت تأیید صریح کاربر برای خروج از Discovery/Verification و شروع Foundation/implementation.

تا آن تأیید، هیچ کدنویسی محصولی، migration یا تغییر در برنامهٔ فعلی مجاز/انجام نشده است.
