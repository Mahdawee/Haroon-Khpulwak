# Sarafi نسل جدید — وضعیت پیاده‌سازی

نسخهٔ جاری PHP/SQLite در ریشه و `mastersoft/` دست‌نخورده باقی می‌مانند. کد این نسل فقط داخل همین پوشه است.

## وضعیت فعلی

**Foundation milestone 1 پیاده‌سازی شده و تست محلی دارد:** هستهٔ حداقلی دفتر مالی با Python 3.11+ و کتابخانه‌های استاندارد، SQLite نسخه‌دار، پول integer-minor-unit، ثبت postingهای متوازن per currency، idempotency، reversal به‌جای تغییر سند، audit و outbox در یک transaction. این یک هستهٔ آزمایشی قابل اجراست؛ هنوز UI، API احراز هویت‌شده، مشتری، ارز/نرخ مدیریتی، workflow ژورنال/حواله، Sync transport، بکاپ عملیاتی، PostgreSQL و نصب چندپلتفرمی ندارد.

> Source check در این checkout: پوشه‌ای به نام `base app` و فایل `empty.sql` پیدا نشد. موجود است `mastersoft/`، `schema.sql`, `db.php` و اسناد قبلی Discovery/Golden Reference. بنابراین این foundation بر مبنای شواهد قبلی و نیازهای معماری ساخته شده، نه بررسی منبع تازه‌ای که این checkout ندارد. پس از در دسترس قرار گرفتن آن منابع باید قواعد مرجع دوباره تطبیق شوند.
>
> برای مهاجرت، هدف این است که شما فایل خام `.sql` را مستقیم بدهید؛ لازم نیست آن را به CSV/JSON یا schema داخلی تبدیل کنید. جریان inspect، staging، dry-run، reconciliation و import ایزوله در [`documentation/legacy-sql-import.md`](documentation/legacy-sql-import.md) تعریف شده است. این importer هنوز پیاده‌سازی نشده و فایل واقعی در مرحلهٔ مربوط بررسی خواهد شد.

## اجرای نمونهٔ disposable

```bash
cd next-generation
PYTHONDONTWRITEBYTECODE=1 python3 scripts/demo_finance.py
```

بدون `--db` برنامه DB موقت در `/tmp` می‌سازد و با پایان process پاک می‌کند. فقط دادهٔ synthetic دارد.

برای آزمون‌های واقعی core:

```bash
cd next-generation
PYTHONDONTWRITEBYTECODE=1 PYTHONPATH=packages/core python3 -m unittest discover -s tests/unit -v
```

## قراردادهای پیاده‌سازی‌شده

- مقادیر با `Money(Currency, integer_minor_units)`؛ ورودی float رد می‌شود، مبلغ با scale بیش از حد رد می‌شود، جمع دو ارز متفاوت ممنوع است.
- SQLite INTEGER مقیاس‌دار؛ currency scale ثبت‌شده در DB باید با scale مقدار برابر باشد. هر posting باید در محدودهٔ signed 64-bit SQLite باشد؛ جمع مانده با aggregate پایتونِ integer نامحدود محاسبه می‌شود تا overflow تابع `SUM(INTEGER)` رخ ندهد.
- هر journal entry حداقل دو posting دارد، برای هر ارز debit == credit؛ FX را خودکار جمع نمی‌کند.
- `operation_key` UUID یکتا؛ retry همان payload، نتیجهٔ همان سند را می‌دهد؛ همان key با payload متفاوت conflict است.
- ثبت operation + entry + postings + audit + outbox در `BEGIN IMMEDIATE` واحد؛ failure همه را rollback می‌کند.
- سند مالی/postings/audit در DB triggerها append-only هستند. اصلاح در این foundation فقط از مسیر reversal جدید با دلیل؛ منطق حسابداری business-specific هنوز باید تعریف شود.

## طرح پوشه

- `packages/core/sarafi_core/`: Money, Posting, DB access, application service
- `packages/db-sqlite/migrations/`: migration اولیهٔ SQLite
- `tests/unit/`: آزمون‌های استاندارد Python، بدون DB اصلی و بدون وابستگی خارجی
- `scripts/demo_finance.py`: اجرای نمونهٔ ساختگی
- `documentation/`: Discovery, Verification, Golden Reference؛ هنوز برخی قواعد مالی نیازمند تأیید هستند.

این foundation تأیید محصول/قواعد مالی legacy نیست و برای دادهٔ واقعی استفاده نشود.
