# Vendor — کتابخانه‌های محلی (آفلاین)

این پوشه باعث می‌شود SARAFI **بدون اینترنت** روی هر لپتاپی کار کند.
قبلاً همه‌ی این فایل‌ها از CDN لود می‌شدند و با قطع/کندی اینترنت، صفحه بدون استایل باز می‌شد.

## نسخه‌ها (هم‌ارز همان CDNهای قبلی)

| فایل | نسخه | منبع npm |
|---|---|---|
| bootstrap.* / bootstrap.bundle.min.js | 5.3.3 | `bootstrap@5.3.3` |
| jquery-3.7.1.min.js | 3.7.1 | `jquery@3.7.1` |
| jquery.dataTables.min.js | 1.13.8 | `datatables.net@1.13.8` |
| dataTables.bootstrap5.* | 1.13.8 | `datatables.net-bs5@1.13.8` |
| i18n/fa.json, en-GB.json | 1.13.8 | `datatables.net-plugins` |
| select2.min.* | 4.1.0-rc.0 | `select2@4.1.0-rc.0` |
| select2-bootstrap-5-theme.* | 1.3.0 | `select2-bootstrap-5-theme@1.3.0` |
| sweetalert2.all.min.js | 11.26.25 | `sweetalert2@11` (پین‌شده) |
| moment.min.js | 2.30.1 | `moment@2.30.1` |
| fullcalendar.global.min.js | 6.1.15 | `fullcalendar@6.1.15` |
| all.min.css + webfonts | 6.5.2 | `@fortawesome/fontawesome-free@6.5.2` |
| fonts/*.woff2 (Vazirmatn/Noto/Inter) | 5.3.0 | `@fontsource/*` (لایسنس OFL) |

## به‌روزرسانی

```bash
npm pack bootstrap@5.3.3 jquery@3.7.1 datatables.net@1.13.8 datatables.net-bs5@1.13.8 \
  select2@4.1.0-rc.0 select2-bootstrap-5-theme@1.3.0 sweetalert2@11 moment@2.30.1 \
  @fortawesome/fontawesome-free@6.5.2 fullcalendar@6.1.15
```

سپس فایل‌های لازم را از داخل `package/` هر پکیج در همین ساختار پوشه جایگزین کنید.
