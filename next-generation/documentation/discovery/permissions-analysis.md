# تحلیل دسترسی و نقش‌ها

## آنچه در کد تأیید شد

- session در `config.php`; `current_user()`, `is_logged_in()`, `is_admin()`, `can_write()`, `require_login()`, `require_admin()`, `api_require_login()`, `api_require_admin()`, `api_require_write()`.
- نقش‌های seeded: `admin`, `manager`, `viewer`. `can_write()` همهٔ authenticated roles به‌جز `viewer` را مجاز می‌داند؛ admin-only helper فقط role دقیق admin را می‌پذیرد.
- `index.php`: به‌جز login، صفحات login-required؛ `users` و `backup` admin-only. مدیر و viewer می‌توانند سایر pages را بخوانند؛ UI دکمه‌های نوشتن برای can_write مخفی/غیرفعال می‌کند.
- login API lookup username و `password_verify`; logout endpoint جدا. `users.username` unique؛ `save_user` hash password با `password_hash`.
- API guardها endpoint-specific هستند، پس رفتار page gate به تنهایی امنیت داده را ثابت نمی‌کند.

## پوشش مشاهده‌شده / مخاطره‌آمیز برای بازبینی

| سطح | رفتار | ارزیابی |
|---|---|---|
| Page | login required؛ admin only برای users/backup | **Verified** |
| Read APIs | عمدتاً `api_require_login` | **Partially Verified**؛ هر endpoint فهرست API را ببینید |
| Writes | اکثر saveها `api_require_write` | **Partially Verified**؛ coverage کامل و IDOR checks لازم |
| Mutating GET | `hawala_status`, `transaction_status`, `hide_account` یا `mark_statement` روش‌های GET/POST متفاوت دارند؛ چند فایل query-only write دارند | **Verified** وجود mutation؛ CSRF risk assessment لازم |
| Delete | `delete.php` login، admin برای user/currency-specific branches؛ role write check همه مسیرها باید بازبینی شود | **Partially Verified** |
| Backups/export | backup/restore/reset admin؛ `export_json` فقط login در کد scan؛ ممکن است دادهٔ حساس شامل شود | **Verified** guard سطح کد، **Unknown** سیاست مورد انتظار |
| Customer portal | customers دارای cust_username/password/self_access؛ auth/runtime این دسترسی در این پاس ردیابی کامل نشده | **Unknown** end-to-end |
| Session | session_start؛ regenerate/session cookie flags, expiry, MFA/lockout/password policy هنوز کامل بررسی نشده | **Partially Verified/Unknown** |
| CSRF | اجرای/undo دریافت explicit token؛ endpointهای دیگر پوشش جامع اثبات نشده | **Partially Verified** |
| Audit | created_by در چندین business table و hawala_status_log؛ activity log متنی best-effort | **Partially Verified**، تغییرات generic audit trail نیست |

## ماتریس موقت نقش‌ها

| عمل | admin | manager | viewer | وضعیت |
|---|---:|---:|---:|---|
| ورود/مشاهده صفحات معمول | بله | بله | بله | Verified page gate |
| افزودن/ویرایش از APIهای save متداول | بله | بله | خیر | Partially Verified endpoint-by-endpoint |
| مدیریت کاربران | بله | خیر | خیر | Verified page/API guard |
| backup/restore/reset | بله | خیر | خیر | Partially Verified |
| تغییر تنظیمات عمومی/نرخ/ارز | admin-only در `save_setting`, `save_rates`, update currency | خیر | خیر | Verified API gates؛ رفتار تمام settingها باید ماتریس شود |
| حذف entityهای دیگر | وابسته به branch در delete.php | نامشخص | نامشخص | Unknown until exhaustive call-site tests |

هیچ permission model object-level یا tenant/branch scope system اثبات نشده. نباید این جدول را policy کامل production دانست تا تمام endpointها، direct requestها، ownership و CSRF آزموده شوند.
