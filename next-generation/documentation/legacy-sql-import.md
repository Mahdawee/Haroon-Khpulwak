# مسیر مستقیم دریافت بکاپ SQL از کاربر

## تعهد تجربهٔ کاربری

ورودی مورد انتظار کاربر **خود فایل بکاپ `.sql`** است. کاربر نباید آن را به CSV، JSON یا قالب داخلی تبدیل کند، نام جدول/ستون را تغییر دهد یا ساختار جدید را از قبل بشناسد. importer نسل جدید مسئول تشخیص، خواندن و نگاشت است. فایل خام به‌عنوان مدرک منبع حفظ می‌شود؛ mapping/version و نتیجهٔ validation همراه batch ثبت خواهد شد.

**وضعیت:** این قرارداد معماری است؛ importer هنوز پیاده‌سازی نشده چون `empty.sql` و فایل بکاپ واقعی در checkout فعلی موجود نیست.

## جریان آیندهٔ importer

1. دریافت فایل `.sql` از wizard مهاجرت؛ بررسی اندازه، encoding و checksum SHA-256؛ فایل اصلی read-only نگه داشته شود.
2. مرحلهٔ inspect-only: تشخیص dialect/version (MySQL/MariaDB, SQLite, PostgreSQL یا dialect واقعی مشاهده‌شده)، جداول/ستون‌ها/کلیدها/روابط/INSERTها و دستورات ناشناخته. هیچ SQL ورودی روی DB محصول اجرا نشود.
3. Preview با تعداد رکورد و جدول‌ها، نوع‌های داده، شناسه‌های تکراری/orphan، ارز/حساب ناشناخته، بازه‌های تاریخ و رکوردهای مشکوک؛ بدون تغییر دادهٔ مقصد.
4. برای dialectهای server-based، بارگذاری اصل dump بدون بازنویسی در DB موقت/کانتینر ایزولهٔ همان dialect/version، بدون شبکه و بدون mount از host؛ فقط read-only extraction پس از load. SQLite dump به DB موقت SQLite جداگانه بارگذاری شود. Engine/version باید بر اساس file evidence انتخاب شود؛ تا زمانی که مشخص نیست حدس نزنیم.
5. خواندن source data با adapter و تبدیل به مدل staging داخلی با raw source reference (table + PK/row ordinal)، source value، target value و mapping version.
6. گزارش اختلاف و quarantine ردیف نامعتبر؛ migration فقط با تأیید کاربر و dry-run موفق، در batch resumable به DB جدید.
7. تطبیق تعداد سندها، تاریخ/شناسه، مجموع‌ها و debit/credit به تفکیک حساب و ارز؛ خروجی reconciliation قابل دانلود و تأیید قبل از cutover.

## مرزهای امنیت و حفاظت

SQL dump ممکن است شامل DDL، trigger/procedure، دادهٔ خصوصی یا دستورهای خطرناک باشد. هیچ dump خامی در فرآیند اصلی برنامه یا دیتابیس مقصد execute نشود. Parser/loader باید sandbox شود: network deny, ephemeral DB/user, resource limits, no secrets/host mounts, read-only evidence, log کامل. دستورات DDL/extensionها در محیط موقت فقط در صورت پشتیبانی adapter و policy امن قابل load هستند. خطای parse نباید فایل اصلی را تغییر دهد.

## پشتیبانی فرمت و fallback

- پسوند `.sql` تنها راه تشخیص نیست؛ header، quoting، syntax و metadata بررسی شود.
- اگر فایل multi-dialect، ناقص، dump از procedure-heavy schema، compressed/encrypted یا version نامشخص باشد، مرحلهٔ inspect گزارش مشخصات و blocker ارائه کند؛ از کاربر conversion دستی نخواهیم مگر آن‌که واقعاً هیچ engine/parser امنی برای همان dialect در دسترس نباشد.
- نسخهٔ engine source حدس زده نشود. از metadata dump و ساختار syntax گزارش شود؛ در صورت ابهام user فقط همان ابهام مشخص را پاسخ دهد، نه اینکه فایل را بازسازی کند.
- هیچ legacy importer در startup برنامهٔ عادی اجرا نمی‌شود؛ importer tool جدا و یک‌بارمصرف/قابل resume است.

## API داخلی future contract

`inspect_sql(path) -> SourceProfile + SchemaCatalog + findings`
`stage_sql(path, profile, mapping_version, staging_db) -> StagingManifest`
`validate_staging(manifest) -> ValidationReport + financial totals`
`dry_run_import(manifest, target_schema) -> ImportPreview + reconciliation`
`apply_import(manifest, approval_id) -> ImportRun + audit + restart cursor`

این‌ها قراردادهای طراحی‌اند، نه implemented functions. Source file, target DB, profile, schema mapping, transform code و outcome با version/hash به هم متصل می‌شوند.
