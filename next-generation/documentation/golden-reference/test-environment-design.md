# طراحی محیط آزمایشی ایزوله و فقط‌خواندنی نسبت به نسخهٔ اصلی

این سند طراحی/دستورالعمل است؛ هیچ DB copy یا test run در این مرحله ساخته/اجرا نشده است.

## 1. ممنوعیت اتصال به اصل

- هیچ test process، web server، API، test runner یا SQL client به `data/sarafi.db` اصلی وصل نشود.
- مسیر DB نسخهٔ قدیمی در `config.php` به‌صورت `DATA_DIR.'/sarafi.db'` hardcoded است؛ بنابراین اجرای برنامه باید از **کپی کامل workspace** انجام شود که `data/` آن test clone است. اجرای `php -S` از checkout اصلی ممنوع.
- اجرای `db_init()` روی clone هم ممکن است migration/seed/backup انجام دهد؛ clone disposable باشد و پیش از هر run مجدداً از snapshot pristine ساخته شود.
- Source filesystem باید در زمان clone فقط‌خواندنی/غیرقابل‌دسترسی نوشتن باشد و به test container/VM اصلاً به‌صورت writable mount نشود. `chmod` به‌تنهایی مرز امنیتی کافی نیست اگر همان user مالک فایل باشد.

## 2. ساخت snapshot امن

ترتیب پیشنهادی توسط اپراتور مجاز:

1. legacy app و background jobs را متوقف کند تا write جدید متوقف شود؛ کاربران را از DB خارج کند.
2. با ابزار filesystem/storage snapshot اتمیک از **کل مجموعهٔ SQLite** بگیرد: `sarafi.db` و در صورت وجود `sarafi.db-wal`, `sarafi.db-shm`, همراه permissions/metadata. WAL را دستی حذف، truncate یا checkpoint نکنید.
3. Snapshot را به workspace آزمایشی جداگانه منتقل کند. Source فقط‌خواندنی باقی بماند. اگر snapshot consistent و process quiescent بودن قابل اثبات نیست، متوقف شوید و عملیات آزمون را انجام ندهید.
4. در کپی، حساب‌های واقعی، نام/تلفون، تذکره، تصاویر/امضا، session/secrets و backup credentials را حذف یا با دادهٔ مصنوعی جایگزین کنید. برای golden references فقط synthetic fixture استفاده شود؛ hash/IDs حساس را نیز به عنوان PII در نظر گیرید.
5. یک checksum manifest از artifact source-copy ثبت کند؛ source checksum را ثبت/read-only بخواند و copy checksum را مستقل نگه دارد.

روش مجاز دیگر فقط پس از تأیید operator: از DB copy quiescent به DB جدید با SQLite backup API/`VACUUM INTO` در میزبان جدا استفاده شود؛ مقصد مستقل باشد و connection مبدا read-only. هر tooling باید دقیقاً مسیر مبدا/مقصد را ثبت کند. روش فایل snapshot ارجح است تا رفتار opening WAL روی اصل ناخواسته sidecar نسازد.

## 3. جداسازی runner

- VM/container جدا، non-root، بدون mount از original، بدون شبکه/egress، و دارای فقط `legacy-clone/data/sarafi.db` قابل نوشتن.
- Checkout آزمایشی legacy از source code به مسیر موقت کپی شود؛ با assert قبل از startup:
  - `realpath(DB_FILE)` باید زیر مسیر مجاز `.../legacy-clone/data/sarafi.db` باشد.
  - اصل و mount منبع در namespace runner اصلاً حاضر نباشند.
  - test environment variable/marker مثلاً `SARAFI_ENV=golden-test` الزامی باشد؛ اگر marker/path mismatch است startup fail.
  - SQLite `PRAGMA database_list` را بررسی و output را ثبت کنید؛ app start-up migrations فقط روی clone اجرا شوند.
- API calls به `127.0.0.1` داخل همان isolated namespace; no production URL/credentials. Egress firewall deny-by-default.
- هر test run از pristine snapshot clone جدید؛ بعد run archive output+diff و clone را discard. DB اصل پس از run checksum/metadata compare توسط اپراتور read-only validation شود.

> در این مرحله environment guard کدنویسی نشده تا تغییرات فقط سند باقی بماند. این دستورالعمل پیش‌شرط آینده است، نه تضمین فنی اجرایی فعلی.

## 4. Test fixture & workflow

- تنها test accounts/currency/date values مصنوعی؛ هیچ customer KYC/BLOB واقعی.
- هر case مستقل و idempotent setup: create DB clone → apply legacy migrations/seed only to clone → load fixture in a transaction → snapshot before → UI/API case → snapshot after → collect API results/reports → normalize → compare.
- Record request/response, table deltas (no whole sensitive DB dump), account balances, statement, dashboard/cash, daily P&L and period P&L.
- Failure test inject DB exception at deterministic step on clone, assert atomicity/partial persistence explicitly; use test-only fault injection or DB trigger in disposable copy only.
- Concurrent test runner uses two isolated clients against the same **clone DB** to test old behavior; separate clone per case. Never concurrent against source.
- Source binary/data never overwritten; restore means replace only disposable clone from immutable pristine snapshot.

## 5. Stop / recovery conditions

Immediately stop if: source path appears in SQLite database_list, source mount is writable, original checksum changes, app opens checkout root database, clone sidecar provenance is unclear, live users/process may still write during snapshot, or any request reaches production/real network. Do not “repair” source after the fact; preserve evidence and inform owner.
