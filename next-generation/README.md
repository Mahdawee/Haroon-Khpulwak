# Sarafi نسل جدید — وضعیت پیاده‌سازی

نسخهٔ جاری PHP/SQLite در ریشه و `mastersoft/` دست‌نخورده باقی می‌مانند. کد این نسل فقط داخل همین پوشه است.

## وضعیت فعلی

**Foundation prototype اجرا و تست شده:** Python 3.11+ / stdlib / SQLite برای اعتبارسنجی transaction, audit, outbox, idempotency و reversal. این Python implementation اکنون فقط prototype/reference است، نه پشتهٔ نهایی محصول.

**جهت محصول:** TypeScript shared domain (در حال پیاده‌سازی)؛ React + TypeScript برای web/PWA؛ Tauri برای desktop؛ React Native برای Android/iOS؛ SQLite local، PostgreSQL central و sync service idempotent بدون LWW. انتخاب adapterهای بومی، Web storage و Sync نیازمند prototype است. فعلاً هیچ UI، API احراز هویت‌شده، workflow مشتری/حواله، transport sync یا اپ نصب‌شونده پیاده‌سازی نشده.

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

## هستهٔ مشترک TypeScript (در حال توسعه)

در `packages/domain` پیاده‌سازی اولیهٔ `Currency`, `Money` مبتنی بر `bigint`, `Posting` و balanced-per-currency validation است. ورودی مبلغ decimal string است؛ float رد می‌شود؛ FX و rounding تا تصویب قواعد وارد نشده‌اند.

آزمون/build این بسته:

```bash
cd next-generation/packages/domain
npm ci
npm test
```

## قراردادهای Python prototype (فقط مرجع آزمایشی)

- مقدار scaled integer و رد float/precision اضافی؛ SQLite INTEGER با range signed 64-bit.
- journal per currency balanced؛ FX خودکار نیست.
- idempotency, transaction, audit/outbox و reversal برای آزمون atomicity.
- این implementation برای UI/API/product استفاده نشود؛ TypeScript shared domain جهت نهایی است.

## طرح پوشه

- `packages/core/sarafi_core/`: Money, Posting, DB access, application service
- `packages/db-sqlite/migrations/`: migration اولیهٔ SQLite
- `tests/unit/`: آزمون‌های استاندارد Python، بدون DB اصلی و بدون وابستگی خارجی
- `scripts/demo_finance.py`: اجرای نمونهٔ ساختگی
- `documentation/`: Discovery, Verification, Golden Reference؛ هنوز برخی قواعد مالی نیازمند تأیید هستند.

این foundation تأیید محصول/قواعد مالی legacy نیست و برای دادهٔ واقعی استفاده نشود.
