# پرسش‌ها و ابهام‌های باز

## لازم پیش از قفل‌کردن مدل مالی

1. برای حواله ارسالی/دریافتی، هر نوع (cash/account، pending/done/cancelled) دقیقاً چه debit/creditهایی برای شرکت، مشتری، نمایندگی و صندوق تولید می‌کند؟ مثال‌های عددی مورد تأیید ارائه شود.
2. آیا commissionهای حواله صرفاً گزارش درآمد هستند یا در مانده مشتری/شرکت اثر دارند؟ README تصمیم را باز گذاشته است.
3. `transactions` status چه مقادیر و معنایی دارد؟ آیا pending در balance ظاهر می‌شود؟ `from_comm`/`to_comm` بر حسب ارز همان ردیف‌اند؟
4. فرمول سود/زیان تبادله: currency واحد profit_loss چیست؟ `profit_status` label و علامت‌ها چه معنایی دارند؟ نرخ روزانه چه زمانی snapshot می‌شود؟
5. نرخ ارز: scale/rounding دقیق برای هر ارز، ارز محوری، update history، تاریخ اعتبار نرخ و rate fallback هنگام نرخ خالی چیست؟
6. آیا مانده منفی/اعتبار بیش از حد مجاز است؟ آفلاین، آیا برای هر دستگاه/شعبه سقف یا سهمیه می‌خواهیم؟
7. معنای دقیق `mashkok`, `comm`, `debit_type`, `lilam`, `sale_purchase`, `hawala_is_rate` و فرق statusها.
8. اصلاح سند: کدام جدول‌ها hard-delete دارند؟ چه چیزی باید reversal، soft cancel، یا immutable revision باشد؟ آیا مدیر می‌تواند حذف دائمی کند؟
9. زمان ثبت در timezone محلی: تاریخ اقتصادی/تاریخ اجرا/UTC event time؛ تقویم شمسی/قمری و DST (در کابل) semantics.
10. تعریف سود، دخل/کیش، ترازنامهٔ خورد، و هشت/زیرگزارش‌های reports؛ source-of-truth قابل اعتماد و نمونه خروجی قدیمی.

## نیازهای محصول/عملیات

- تعداد هم‌زمان کاربر/شعبه/دستگاه، میزان قطع اینترنت، اتصال LAN درون شعبه، سرور یا peer authority، دسترسی اینترنتی و data residency.
- مشتری self-access: ورود مشتری، scope مشاهده، تغییر رمز، reset/ابطال و APIهای مربوط کجا هستند؟
- شعبه، شریک، نماینده و channel دقیقاً چگونه به تراکنش متصل‌اند؟ جداول داده دارند ولی رابطهٔ صریح دیده نشد.
- retention و رمزنگاری اسناد KYC و backup؛ حق حذف/مدت نگهداری و نقش‌های مشاهده‌کننده.
- ترجیح/محدودیت فناوری و توان نگهداری backend/mobile؛ دستگاه‌های واقعی و browser/OS minimum.
- معیارهای performance: p95، حجم سالانه هر جدول، queryهای پرتکرار، اندازه backup و RPO/RTO.

## Discovery/validation کارهای باقی‌مانده

- بازبینی فایل‌به‌فایل تمام ۴۲ صفحه و تمامی handlerهای JS (به‌ویژه `partials/header.php` و `footer.php`) و ثبت هر ورودی/دکمه/validation.
- بازبینی کامل ۴۱ API: HTTP method، auth, CSRF, validation, transaction, SQL, error codes, audit, idempotency, sensitivity.
- اجرای test suites موجود و ساخت mapping test→feature، همراه با گزارش fail/pass.
- استخراج کامل history جدول‌ها از migrations و نسخه‌های schema؛ dump واقعی در فاز legacy بعداً، نه اکنون.
- UI screenshot walkthrough در viewportهای معتبر و زبان‌های موجود.
- reconciliation synthetic golden data برای تک‌تک گزارش‌ها، نه اتکا به توضیحات doc.

هیچ پرسشی در این فایل با حدس پاسخ داده نشده؛ این فهرست ورودی لازم برای تأیید کاربر/مالک دامنه است.
