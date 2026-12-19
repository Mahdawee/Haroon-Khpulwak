# نقشه راه و دروازه‌های پذیرش

| فاز | کار | معیار خروج |
|---|---|---|
| 1 Discovery | تحلیل تمام صفحات، API، قواعد، schema و آزمون‌ها؛ baseline UI و مصاحبه موارد مبهم | inventory قابل ردیابی هر قابلیت/قانون به کد و آزمون؛ فهرست ابهام‌های تأییدشده |
| 2 Architecture | تصمیم فناوری با prototype کوچک، threat model، schema دامنه، پروتکل sync و تصمیم‌های ثبت‌شده | ADRهای تأییدشده؛ نمونه تست‌شده SQLite/Postgres و محدودیت پلتفرم‌ها روشن |
| 3 Foundation | workspace مستقل، CI، domain/application، Decimal، migration، auth/audit، design tokens | build/test قابل تکرار؛ تست دفتر متوازن و عدم تغییر برنامه قدیمی |
| 4 UI reconstruction | بازسازی گردش‌کارها به ترتیب اولویت و تطبیق تصویری/دسترسی | هر قابلیت ردیابی‌شده، آزمون فرم/مجوز و بازبینی کاربر |
| 5 Offline engine | SQLite desktop/native، IndexedDB web، outbox و backup محلی | restart/crash/retry و workflow آفلاین با تست persistence و restore |
| 6 Online & sync | API امن، PostgreSQL، inbox/outbox، idempotency، conflict workflow | آزمون سه دستگاه قطع/وصل، duplicate delivery، reorder، تعارض و reconciliation |
| 7 Cross-platform | وب/PWA، Tauri و موبایل منتخب | ماتریس نصب، فایل، دسترس‌پذیری، offline، lifecycle و دستگاه واقعی |
| 8 Legacy compatibility | parse/inspect dump، mapping نسخه‌دار، dry-run و importer | شمارش و checksum، تطبیق مانده/دفتر، گزارش ردیف‌های ردشده؛ بدون حذف معنایی |
| 9 Validation | مالی، امنیتی، کارایی، بازیابی، مهاجرت و تطبیق رفتار با قدیم | تمام acceptance criteria و اختلاف‌ها با تأیید؛ هیچ خطای بحرانی باز نماند |
| 10 Production readiness | سخت‌سازی، observability، مستندات عملیات، rollout و rollback | بازیابی تمرین‌شده، runbook، SLO و تأیید انتشار |

## ریسک‌های اصلی

- قواعد مالی بعضاً مستند نشده/تصمیم‌گیری‌نشده؛ ساخت مدل بدون تأیید باعث drift می‌شود.
- پذیرش عملیات آفلاین روی منابع مشترک، تضمین قید جهانی را ناممکن می‌کند مگر سیاست محدودکننده کسب‌وکار انتخاب شود.
- dump و schema قدیمی در دسترس نیست؛ مهاجرت اکنون خارج از دامنه است.
- داده‌های هویتی/تصویری و backup حساس‌اند؛ حفظ/انتقال/رمزنگاری و حذف قانونی باید تعیین شود.
- محدودیت اجرای پس‌زمینه و فضای ذخیره‌سازی موبایل/مرورگر وابسته به OS است؛ PWA تضمین native نیست.
- میلیون‌ها رکورد هدف عملکردی‌اند اما بار واقعی، query، هم‌زمانی و سخت‌افزار باید اندازه‌گیری شود.

## ممنوعیت‌های دروازه‌ای

هیچ مرحله‌ای «کامل» اعلام نمی‌شود مگر معیار خروجش آزموده شود. هیچ migration روی داده واقعی بدون backup و dry-run و تطبیق مالی. هیچ sync مالی با LWW. هیچ تغییر در برنامه فعلی بدون دامنه/تست مجزا و ضرورت اثبات‌شده.
