# ظاهر و نظام طراحی فعلی

## Verified از CSS/templates

- `partials/header.php` تعیین `lang`, `dir` با `app_lang()/app_dir()`؛ Bootstrap RTL/LTR انتخابی؛ Bootstrap 5، Font Awesome، Select2 theme، DataTables (فقط فهرست صفحات منتخب)، فونت محلی، styles اصلی و responsive/date picker.
- فونت default سراسری: `Vazirmatn`, fallback Tahoma/sans-serif در `assets/css/style.css`; فونت‌های محلی Vazirmatn، Noto Naskh Arabic و Inter در `assets/vendor/fonts`.
- body background `#eef1f6`; topbar سفید، border `#e3e6ee`, min-height 64px; sidebar تیره `#1e1e2d`, عرض 270px و متن خاکستری؛ active/hover `#43425d`.
- رنگ اکشن default `#29b6f6`, hover آبی تیره؛ input آبی کم‌رنگ `#d9f0fb`; teal `#14b8a6`; journal rows/debit-credit رنگ‌های متفاوت؛ جدول‌ها header peach `#ffdf9e`; pending زرد، passed سبز و cancelled سرخ.
- header: لوگو، نام صرافی، شمارندهٔ حواله pending، ثبت مشتری، shortcutهای سریع در xl، offcanvas «ثبت معاملات»، تنظیمات و user/logout.
- sidebar ناوبری گروه‌بندی‌شده؛ جزئیات menu label/order در `partials/sidebar.php` موجود است و باید برای بازسازی با تصویر ثبت شود.
- CSS breakpoint: تا max-width 992px sidebar fixed بیرون viewport راست و با `.show` نمایان می‌شود. Print، sidebar/topbar/footer را حذف می‌کند.
- CSS/HTML کلاس‌های اختصاصی برای filter card، list card، quick actions، pill buttons، data table، sticky action column، modal radius 22px، staging table، toast/notifications.
- viewport meta device-width; `assets/css/responsive.css`, `assets/js/responsive.js` کنترل responsive/mobile هستند.

## Partially Verified / نیازمند نمونه‌برداری UI

- فرم‌های ثبت گروهی ۴ مسیر طبق README: حواله ارسالی، دریافتی، ژورنال، انتقالات؛ add-to-list ثم submit all. بررسی DOM و فایل صفحه نشان‌دهندهٔ پیاده‌سازی، اما همه فیلدها/keyboard/focus/error state هنوز استخراج نشده‌اند.
- جدول‌ها از DataTables در فهرست‌ها؛ export print/copy/excel/csv/pdf طبق README/JS. Server-side pagination نامشخص؛ default client-side می‌تواند در میلیون‌ها ردیف مشکل‌ساز شود.
- responsive CSS وجود دارد، اما usability واقعی موبایل/تبلت، scroll table، modal height، touch targets و landscape با device/browser تست نشده.
- RTL/LTR ترجمه و تقویم‌های میلادی/شمسی/قمری توابع جدا دارند؛ پوشش کامل ترجمه و قواعد input calendar هنوز تست cross-page نشده.
- لوگو و سربرگ چاپ؛ تنظیم theme color/font size زنده از settings در header injection می‌شوند. validation/sanitization رنگ/فونت نیاز به امنیت‌سنجی دارد.

## Behavior baseline لازم

پیش از بازسازی capture شود: login, dashboard, sidebar expanded/collapsed, هر صفحهٔ اصلی در desktop/tablet/mobile، مودال‌های پنج shortcut، DataTables filters/sort/export, inline validation, success/error notifications, print layouts، RTL و English. هر capture باید با دادهٔ مصنوعی یکسان و نسخه/viewport مشخص ذخیره شود. هیچ صفحه‌ای صرفاً از CSS به‌عنوان «دقیقاً مشابه» اعلام نمی‌شود.
