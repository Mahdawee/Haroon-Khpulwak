# معماری پیشنهادی نسل جدید

**وضعیت تصمیم:** baseline قابل‌بازنگری؛ انتخاب‌های وابسته به اندازه‌گیری/تأیید در Discovery نهایی قفل نیستند. نه محصول اجرا شده و نه ادعای offline/sync production وجود دارد.

## اصول

1. ادامه رفتاری Sarafi فعلی؛ حفظ RTL، زبان، منو، فرم‌ها و اصطلاحات، با تطبیق تصویری و آزمون پذیرش.
2. دفتر مالی قابل حسابرسی و append-only؛ اصلاح با سند معکوس/اصلاحی، نه حذف بی‌ردپا.
3. هسته دامنه مستقل از UI، OS، شبکه و adapter دیتابیس؛ مرزهای روشن و modular monolith در شروع.
4. offline واقعی روی هر دستگاهِ ثبت‌کننده، همگام‌سازی صریح و قابل بازیابی، و عدم ادعای «مانده جهانی قطعی» وقتی دستگاه‌ها جدا هستند.
5. داده محرمانه کمینه، least privilege، رمزنگاری و audit از طراحی اولیه.

## نمای لایه‌ای

- **واجهة**: React + TypeScript، طراحی RTL/mobile-first و design tokens مستخرج از نسخه فعلی؛ یک shared UI، اما تعامل سازگار با وب، دسکتاپ و موبایل.
- **هسته دامنه** (`packages/domain`): ارز/مبالغ/نرخ/دفتر دوطرفه/حواله/مشتری/قواعد وضعیت و validation؛ بدون وابستگی به React/SQL.
- **کاربردها** (`packages/application`): use-caseها، مجوز، تراکنش‌های کاربردی و قرارداد repository/clock/idempotency.
- **داده محلی**: SQLite روی desktop/native با migration نسخه‌بندی‌شده و transaction؛ IndexedDB برای PWA از طریق adapter جدا. Outbox/inbox، audit و دفتر محلی به‌صورت پایدار.
- **سرور**: API نسخه‌دار + backend احراز هویت‌شده؛ PostgreSQL به‌عنوان پایگاه مرکزی، outbox/inbox و پردازش پس‌زمینه برای عملیات idempotent. انتخاب پیاده‌سازی runtime پس از نمونه‌سازی و بررسی مهارت/نگهداری تیم نهایی می‌شود.
- **پلتفرم‌ها**: Web/PWA برای نصب مرورگری؛ Tauri برای دسکتاپ (SQLite محلی و قابلیت‌های فایل/backup کنترل‌شده)؛ Capacitor یا راهکار native برای Android/iOS با pluginهای محدود و بررسی جداگانه lifecycle، فایل، اعلان و پس‌زمینه. PWA به‌تنهایی معادل native نیست؛ تضمین اجرای sync در پس‌زمینه موبایل ممکن نیست.
- **Adapterهای legacy**: importer/validator/schema mapping مستقل و آفلاین، فقط در فاز مربوط و پس از دریافت dump؛ هرگز در runtime معمول برنامه اجرا نشود.

پیشنهاد ساختار packageها پس از مرحله معماری: `apps/{web,desktop,mobile}`, `services/api`, `packages/{domain,application,contracts,ui,db-sqlite,db-postgres,sync}`, `legacy/{importer,schema-mapping,validators}`, `tests`, `documentation`. این چیدمان پیشنهادی است؛ پوشه فعلی عمداً هنوز اپ/وابستگی ساختگی ندارد.

## انتخاب دیتابیس و مقیاس

- **SQLite محلی**: مناسب دستگاه مستقل، تک‌نویسنده محلی و آفلاین؛ WAL، busy timeout، transaction کوتاه، indexهای سنجیده، backup سازگار و schema migration. برای چند دستگاه به شکل فایل مشترک/NAS یا چندنویسنده هم‌زمان توصیه نمی‌شود.
- **PostgreSQL مرکزی**: مناسب چندکاربره/چندشعبه‌ای، transaction هم‌زمان، constraintها، گزارش‌گیری و پشتیبان‌گیری مرکزی. partitioning فقط پس از سنجش query و حجم واقعی، نه از روز اول.
- **IndexedDB**: مخزن وب آفلاین؛ quota، پاک‌سازی، چند tab و محدودیت مرورگر باید مدیریت شود؛ برای backend مرکزی جایگزین نیست.
- میلیون‌ها ردیف با pagination cursor/seek، index مرکب بر اساس الگوی query و تاریخ/شناسه، گزارش‌های بازه‌ای، پردازش stream/batch و archive read-only. معیارهای p95، رشد سالانه و workload باید پیش از بهینه‌سازی عددی تعیین شوند.

## پول و دفتر

- از `float`/`REAL` برای پول استفاده نشود. مقدار به‌صورت integer در واحد خرد هر ارز با scale تعریف‌شده یا Decimal دقیق ذخیره شود؛ scale و روش گردکردن هر ارز explicit و نسخه‌دار باشد. نرخ‌ها Decimal با precision/scale محدود و قاعده محاسبه ثبت‌شده باشند.
- ثبت یک use-case مالی، سند ژورنال متوازن و تمام اثرات حساب را در یک ACID transaction محلی/سروری بنویسد. ثبت نهایی immutable؛ تغییر با reverse/replacement با علت، actor و زمان.
- هر عملیات تولیدکننده دفتر دارای UUID تصادفی پایدار از مبدأ، `idempotency_key` یکتا در دامنه tenant/device، payload hash و نتیجه ثبت‌شده باشد؛ retry با همان key پاسخ قبلی بدهد. UUID به‌تنهایی مانع دوباره‌کاری نیست.
- دو تراکنش مستقل از سه شهر: هرکدام با شناسه یکتا در outbox هر دستگاه یک بار پذیرش و منتقل می‌شود؛ سرور با constraint idempotency و transaction واحد اثر را یک‌بار اعمال می‌کند. چون هر سه مستقل‌اند می‌توان هر سه را حفظ کرد. اما اگر دو کاربر آفلاین روی مانده مشترک/سقف اعتبار تصمیم متناقض بگیرند، هیچ الگوریتم sync نمی‌تواند هم تصمیم آفلاین را تضمین کند و هم قید سراسری را بدون منبع اقتدار آنلاین. سیاست باید انتخاب شود: تخصیص مجوز/سهمیه آفلاین به دستگاه یا شعبه، رزرو از پیش، اجازه ثبت pending با حل/تأیید مرکزی، یا منع برخی عملیات در حالت آفلاین. لاگ هشدار/حل تعارض هرگز حذف نمی‌شود.

## پروتکل Sync (طرح، نه پیاده‌سازی)

1. تغییر محلی در یک transaction واحد: domain event/سند + audit + outbox، با device_id، op_id، entity_id، sequence محلی، schema version و وقت UTC؛ زمان دستگاه برای ترتیب قطعی کافی نیست.
2. Push batch با retry/backoff؛ server idempotency، اعتبارسنجی مجوز/نسخه، transaction و acknowledgement پایدار. نگهداری checkpoint و پاسخ خطا برای ادامه پس از crash.
3. Pull بر اساس cursor پایدار؛ inbox و اعمال idempotent؛ tombstone برای حذف مجاز داده غیرمالی. داده مالی حذف نمی‌شود.
4. سیاست تعارض: تغییر دو فیلد مستقل قابل ادغام طبق قواعد دامنه؛ داده مرجع/تنظیمات نسخه‌دار با تعارض قابل مشاهده؛ ledger append-only به‌جای overwrite. برای قیود مانده/سقف، سرور policy را اعمال و عملیات رد/معلق را با دلیل نگه می‌دارد. LWW برای مالی ممنوع.
5. tenant و device ثبت‌شده، revocation، clock skew، rotation کلید، نسخه API/schema، صف مرده، retry و مانیتورینگ backlog از اجزای پروتکل‌اند.

## هویت، امنیت و پشتیبان‌گیری

رمزنگاری انتقال و داده محلی حساس، کلید در OS keystore، رمزنگاری فایل backup و دسترسی محدود، احراز هویت محلی مقاوم (با امکان policy آفلاین)، RBAC/مجوز سطح عمل، audit مقاوم در برابر دستکاری، حفاظت در برابر replay، مدیریت نشست و logout/revoke. رمزنگاری DB محلی تنها با مدیریت امن کلید معنی دارد. backup باید restore-tested، نسخه‌دار و شامل مدارک خصوصی با سیاست نگهداری باشد؛ restore با dry-run و گزارش reconciliation.

## تصمیم اجرایی foundation تا این مرحله

برای محصول چندسکویی، تصمیم جهت‌گیری در ADR [0002](architecture/ADR-0002-cross-platform-stack.md) است: TypeScript shared domain، React web، Tauri desktop، React Native mobile، SQLite local، PostgreSQL central و sync service اختصاصی. ADR [0001](architecture/ADR-0001-financial-core-foundation.md) با Python 3.11/SQLite فقط executable prototype/reference بود؛ برای مسیر محصول superseded شده و تا هم‌ارزی آزمودهٔ TypeScript باقی می‌ماند. Web/native persistence، API و Sync هنوز prototype/implementation نشده‌اند.

## انتخاب‌های نیازمند نمونه‌سازی / تأیید

- Backend: TypeScript/NestJS در کنار TS front-end برای اشتراک قراردادها و تیم واحد، در برابر Rust/Axum/Tauri alignment و کنترل قوی؛ ارزیابی competency، اکوسیستم، عملیات و latency با prototype کوچک. هنوز قطعی نیست.
- Native mobile: Capacitor برای reuse UI در برابر React Native/Flutter/native؛ ارزیابی آفلاین DB، فایل/کاغذی/اسکنر، background execution محدودشده، دسترس‌پذیری و انتشار Android/iOS.
- سیاست عملیات آفلاین با محدودیت مانده/اعتبار، و معنی نهایی کارمزدهای نامشخص: تصمیم کسب‌وکار لازم است.
- واحد خرد/گردکردن، FX revaluation، چندارزی و تقویم/zone: استخراج و تأیید با نمونه واقعی.
