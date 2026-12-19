# بستهٔ مستندات Discovery عمیق

مستندات این پوشه حاصل مرور static عمیق snapshot فعلی‌اند. منبعِ هر ادعا درون سند (مسیر فایل/تابع/جدول) آمده است. Statusها سطح شواهد را می‌گویند و جای تست پذیرش را نمی‌گیرند.

- [pages-inventory.md](pages-inventory.md) — صفحه به صفحه، نقش، ورودی/نمایش/عملیات و اتصالات مستقیم.
- [business-logic.md](business-logic.md) — گردش داده و منطق دامنه.
- [financial-rules.md](financial-rules.md) — قواعد مالی مستند و فرمول‌های helper.
- [database-analysis.md](database-analysis.md) — جداول، ستون‌ها، کلیدها و indexهای موجود.
- [database-relationships.md](database-relationships.md) — روابط صریح/منطقی و نمودار وابستگی.
- [api-inventory.md](api-inventory.md) — همه endpointها و سرویس‌های اصلی.
- [permissions-analysis.md](permissions-analysis.md) — session/role و وضعیت دسترسی‌ها.
- [ui-design-system.md](ui-design-system.md) — tokens، layout و رفتار responsive مشاهده‌شده.
- [feature-matrix.md](feature-matrix.md) — وضعیت Verified / Partially Verified / Unknown.
- [unresolved-questions.md](unresolved-questions.md) — پرسش‌ها و فعالیت‌های تکمیلی.

### سطح اطمینان و دامنه

- Verified فقط وقتی کد قابل مشاهده یا مسیر مستقیمِ سرویس پشتیبان دارد؛ نه ادعای correctness.
- Partially Verified یعنی بخشی از مسیر شناخته شده ولی زنجیرهٔ کامل، آزمون یا معنای دامنه نامعلوم است.
- Unknown یعنی شواهد کافی در این پاس نیست.
- فایل DB checkout فقط برای introspection schema با اتصال read-only باز شد؛ هیچ write/migration روی آن اجرا نشد. این بررسی جای dump قدیمی نیست.
- هیچ قابلیت جدیدی ساخته یا برنامهٔ اصلی تغییر داده نشده است.
