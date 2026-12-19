# منطق دامنه و گردش داده

## چرخهٔ write فعلی

صفحه PHP با include مستقیم HTML/قالب، فرم یا JavaScript endpointهای `api/*.php` را فراخوانی می‌کند. APIها config/session و معمولاً helperهای مجوز را بار می‌کنند، ورودی `$_POST`/JSON/GET را می‌خوانند و با PDO prepared statement در SQLite می‌نویسند. بعضی endpointهای multi-row loop دارند؛ transaction boundary باید endpoint به endpoint بررسی شود. این معماری domain/service layer یکپارچه و مستقل ندارد؛ توابع مشترک اصلی در `lib/` هستند.

## محورهای دامنه

- **Account/Customer:** جدول customers، شرکت account code 1، انواع مشتری، اطلاعات KYC، opening balance. `customer_guard` مانع حذف مشتری استفاده‌شده؛ جزئیات rule باید از guard و همه call sites آزموده شود.
- **Journal:** یک ردیف ساده (debit یا credit) یا exchange دوارزی؛ نگاشت ledger مرکزی در `journal_row_sides`, `journal_sides_for_account`, `journal_company_cash`, `journal_ledger_for_account`.
- **Transfer:** یک مبلغ واحد از حساب به حساب، کمیسیون از/به؛ وضعیت. `transaction_detail.php` جزئیات نمایشی را آماده می‌کند؛ balance/reportها مصرف‌کننده‌اند.
- **Hawala:** sent و received دو جدول مستقل؛ وضعیت/نوع/ارز و طرفین. تغییر وضعیت در `hawala_status.php` می‌تواند `hawala_status_log` بسازد. دریافت دارای چرخه execution مجزا و فایل خصوصی است.
- **Exchange:** فرم متکی به `ex_prepare`, `ex_validate`, FX helperها و `save_exchange`; account normalization بسته به type و sale_purchase؛ ۳ نوع مستند cash/account/client-to-client.
- **Reports:** ledger rows/matrix و statement هر کدام ممکن است view rules داشته باشند؛ source of truth محاسبات در توابع lib است، نه stored balance.
- **Settings/master data:** currencies, settings, rates, categories, branches, channels, partners, agents، users.

## اعتبارسنجی

مشاهده‌شده: login password verify، نقش write/admin helperها، customer code duplicate/sequence functions، currency delete-use check در `delete.php`، exchange `ex_validate`, hawala duplicate checks و نوع حساب، اجرای دریافتی CSRF/date/size/document constraints. دامنه و یکنواختی validation تمام APIs هنوز **Partially Verified**؛ `api_require_write` به‌تنهایی validation ورودی نیست.

## الگوهای persistence و خطرهای رفتاری

- update/insert غالباً مستقیم؛ UI می‌تواند multi-row staging داشته باشد و submit all؛ باید مشخص شود آیا batch اتمیک است یا ردیف به ردیف.
- soft cancellation برای حواله‌ها در کنار hard delete API؛ مقررات حفظ سند ناهمگون.
- عملکرد balance با جمع query در request، در بخش‌هایی `fetchAll` و loops PHP؛ در مقیاس بزرگ نیاز به benchmark و query-plan.
- هیچ outbox/change log عمومی برای کل داده‌ها وجود ندارد؛ `activities` صرفاً activity text است و برای audit قابل اتکا نیست.
- راهنمای `sync` و export JSON به تنهایی sync چنددستگاهی یا conflict-resolution محسوب نمی‌شود.

## وضعیت حوزه‌ها

| حوزه | وضعیت | مدرک/شکاف |
|---|---|---|
| ژورنال و قواعد سطر دفتر | Verified برای تبدیل row→debit/credit در helper | `lib/balance.php`; API/edit/UI هنوز تطبیق موردی |
| تبادله و FX | Verified برای توابع محاسبه و نگاشت حساب؛ Partially Verified برای workflow کامل و گزارش P&L | `lib/exchange.php`, `balance.php`, save API |
| حواله و اجرای دریافتی | Verified در سرویس اجرا/undo و ledger principal | فایل‌ها و endpointها؛ concurrency/transaction scenario باید آزموده شود |
| مشتری/افتتاحیه/KYC | Partially Verified | save_customer_full پیچیده، وابستگی و حفظ مدارک باید بررسی شود |
| انتقال، مصرف، چک | Partially Verified | CRUD روشن؛ اثر کارمزد/وضعیت و گزارش‌های متقابل هنوز کامل نیست |
| گزارش‌ها و reconciliation | Partially Verified | report functions موجود؛ تطبیق cross-report در آزمون‌های مستقل لازم |
| Sync | Unknown به‌عنوان قابلیت sync خودکار چنددستگاهی | `pages/sync.php`/JSON export فقط ظاهر اطلاعاتی/خروجی را ثابت می‌کند |
