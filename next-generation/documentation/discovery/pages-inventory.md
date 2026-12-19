# موجودی صفحات و گردش‌کارها

**روش:** بررسی `index.php`, `partials/header.php`, `partials/sidebar.php` و هر فایل `pages/*.php`؛ استخراج مستقیم query/APIهای صفحات. «Verified» در این سند یعنی نقش/ورودی/نمایش یا اتصال مستقیمِ ذکرشده در فایل صفحه قابل مشاهده است، نه اینکه تمام محاسبه‌های پایین‌دستی یا اجرای مرورگری آزموده شده باشد. منطق صفحه‌های گزارش/فرم پیچیده که زنجیرهٔ کامل‌شان هنوز ردگیری نشده، Partial است. فایل‌های `pages/` دارای ۴۲ صفحه در snapshot.

| صفحه (`?page=`) | کاربرد/دریافت و نمایش/عملیات | اتصال مستقیم / اعتبارسنجی / وضعیت |
|---|---|---|
| dashboard | کارت‌ها و خلاصهٔ دخل، قرض/طلب، حواله‌های pending، بلانس‌شیت و فعالیت | `activities`; منطق ledger در `lib/balance.php`; **Partially Verified**: داده‌های داشبورد فقط تا حد خواندن query مستقیم بررسی شده |
| journal | فهرست روزنامچه؛ تاریخ/نوع/حساب/ارز و مبالغ، فیلتر/جستجو/چاپ/CSV/حذف/ثبت مودالی | `journal_entries`, `customers`; `save_journal`, `delete`, `export_csv`; `lib/balance.php`; **Partially Verified** |
| journal_edit | ویرایش ردیف موجود؛ بارگذاری بر اساس id و ذخیره | `journal_entries`, `customers`; `journal_entry.php`; **Partially Verified** |
| journal_voucher | نمایش/چاپ سند روزنامچه بر اساس شناسه | `journal_entries`, `customers`; **Partially Verified** |
| roznamcha | گزارش روزانه/دفتر با تاریخ، ردیف‌های ژورنال، حواله، تبادله، مصارف و جمع‌ها | `journal_entries`, `exchanges`, `expenses`, `sent_hawala`, `rec_hawala`, `customers`; `delete`; **Partially Verified** |
| roznamcha_single | نمای دوم روزنامچه/سند روزانه | صفحه query/API مستقیم واضح ندارد؛ جزئیات include/دادهٔ GET هنوز کامل بررسی نشده؛ **Unknown** |
| sent_hawala | لیست حوالهٔ ارسالی، فیلتر، وضعیت، ثبت گروهی، CSV، حذف | `sent_hawala`, `customers`; `save_sent`, `update_sent`, `hawala_status`, `delete`, `export_csv`, `check_duplicate`; قواعد ledger در balance؛ **Partially Verified** |
| recieved_hawala | حوالهٔ دریافتی، pending/done، پاس گروهی، ثبت/ویرایش/اجرا/چاپ/CSV | `rec_hawala`, `customers`; `save_rec`, `update_rec`, `pass_hawala`, `execute_rec`, `undo_rec_execution`, `rec_document`, `delete`; **Partially Verified** |
| rec_execute | اجرای حوالهٔ دریافتی تکی، مشخصات گیرنده/تاریخ/مدارک، ویرایش و undo | `rec_hawala`, `rec_executions`, `rec_execution_files`; execute/update/undo/document APIs؛ منطق خدمات `lib/rec_execution.php`, `lib/rec_undo.php`; **Verified** برای این چرخهٔ پیاده‌سازی‌شده، نه end-to-end production |
| rec_execute_print | چاپ رسید اجرای حواله | `rec_hawala`; **Partially Verified** |
| cancelled_hawala | فهرست حواله‌های لغوشده و log تغییر وضعیت، فیلتر/حذف/restore-status | `sent_hawala`, `rec_hawala`, `hawala_status_log`; `hawala_status`, `delete`; **Partially Verified** |
| exchange | فهرست تبادله، فیلتر/گروه‌بندی/چاپ/CSV/حذف/ثبت | `exchanges`, `customers`; `save_exchange`, `delete`, `export_csv`; `lib/exchange.php`, `lib/balance.php`; **Partially Verified** |
| exchange_edit | ویرایش تبادله و بارگذاری حساب‌ها/ارزها | `exchanges`, `customers`; `save_exchange`; exchange rules؛ **Partially Verified** |
| exchange_print | سند چاپ تبادله | `exchanges`, `customers`; **Partially Verified** |
| customers | فهرست/جستجوی مشتری، وضعیت/ستون‌ها، خروجی، نمایش جزئیات/حذف | `customers`; `delete`, `export_csv`, `customers_search`, `account_balance`; `customer_guard`; **Partially Verified** |
| customers_add | ایجاد/ویرایش مشتری، مشخصات تماس، نوع، افتتاحیهٔ ارزی و فایل‌ها | `customers`, `opening_balances`; `next_number`, `save_customer_full`; اعتبار کد/حفاظت مشتری در helper؛ **Partially Verified** |
| cheques | ثبت/فهرست چک با شماره، حساب، ارز، مبلغ، تاریخ/شرح؛ حذف | `cheques`; `save_cheque`, `delete`; **Partially Verified** |
| transactions | انتقال بین حساب‌ها، مبلغ/ارز/کارمزد/شرح، وضعیت، فیلتر/CSV/حذف | `transactions`, `customers`; `save_transactions`, `transaction_status`, `delete`, `export_csv`; **Partially Verified** |
| balance | ترازنامه عمومی/جستجوی حساب، تعدیل و مخفی‌کردن حساب | `customers`; `save_adjust`, `hide_account`; `ledger_matrix`/balance helpers؛ **Partially Verified** |
| balance_dollar | نمای تبدیل‌شده به ارز مبنا/دالر | منطق ledger مشترک؛ API مستقیم در صفحه scan نشد؛ **Partially Verified** |
| balance_jama | ترازنامه جمع/بنام | `customers`; query و ledger helpers؛ **Partially Verified** |
| balance_branch | گزارش بر اساس شعبه/حساب و ماندهٔ چندین جدول | `journal_entries`, `opening_balances`, `rec_hawala`, `sent_hawala`, `transactions`, `customers`; **Partially Verified** |
| profit_loss | گزارش سود و زیان | `exchanges`, `expenses`, `rec_hawala`, `sent_hawala`, `transactions`; `report_income_statement`/`report_daily_profit_loss`; **Partially Verified** |
| micro_balance | ترازنامهٔ خورد/نمایش تفصیلی | `exchanges`, `journal_entries`, `rec_hawala`, `sent_hawala`; balance helpers؛ **Partially Verified** |
| expenses | ثبت/فهرست مصرف؛ دسته، نوع، ارز/مبالغ، تاریخ، شرح، حذف/CSV | `expenses`, `expense_categories`; `save_expense`, `delete`, `export_csv`; **Partially Verified** |
| expense_categories | مدیریت شاخهٔ مصرف؛ افزودن/حذف و شمارش مصرف‌های وابسته | `expense_categories`, `expenses`; `save_category`, `delete`; **Partially Verified** |
| reports | گزارش‌های چندنوعی مشتری/دفتر/حواله/سود و زیان و جستجو/CSV | چندین جدول؛ `export_csv`, `report_*`, `customer_statement`; **Partially Verified**: تمام subreportها هنوز جداگانه دنبال نشده‌اند |
| settings | صفحهٔ تنظیمات/ورودی‌های نرخ، سربرگ و دسترسی به بخش‌های دیگر | APIهای rates/letterhead/settings؛ **Partially Verified** |
| backup | تهیه/بازگردانی/خروجی JSON/ریست (ادمین) | `backup`, `restore`, `export_json`, `reset_data`; **Partially Verified** |
| language | تنظیم زبان | settings via `save_setting`; **Verified** برای ذخیرهٔ کلید، پوشش ترجمه کامل نشده |
| fontstyle | تنظیم فونت/سایز/رنگ | `save_setting`; CSS dynamic در header؛ **Verified** |
| channels | مدیریت چینل حواله | `channels`; `save_simple`, `delete`; **Partially Verified** |
| expense_account | تعیین حساب خرج در تنظیمات | `customers`; `save_setting`; **Partially Verified** |
| branches | مدیریت شعبات | `branches`; `save_simple`, `delete`; **Partially Verified** |
| sync | صفحهٔ اطلاعات سینک/خروجی JSON | `settings`/`export_json`; صفحهٔ «sync» خودکار چنددستگاهی نیست؛ **Partially Verified** |
| currencies | افزودن/ویرایش/مرتب‌سازی/حذف ارز و نرخ/جهت | `currencies`; `save_currency`, `update_currency`, `save_rates`, `currency_order`, `delete`; **Partially Verified** |
| morning_rates | ثبت تاریخچهٔ نرخ روزانه و به‌روزرسانی نرخ جاری | `morning_rates`, `currencies`; `save_morning_rate`; **Verified** برای مسیر ذخیرهٔ API |
| calendar | تقویم و رخدادهای تاریخ‌دار | `calendar_events`, `save_setting`; **Partially Verified** |
| partners | مدیریت شرکا و سهم | `partners`; `save_simple`, `delete`; **Partially Verified** |
| agents | مدیریت نماینده/کارمزد | `agents`; `save_simple`, `delete`; **Partially Verified** |
| users | فهرست/ایجاد/حذف کاربر و نقش (ادمین) | `users`; `save_user`, `delete`; **Partially Verified** |
| fax | ساخت/فیلتر انتخاب حواله برای فکس/چاپ | حواله‌ها؛ query مستقیم، جزییات فیلتر در فایل؛ **Partially Verified** |
| fax_print | قالب چاپ فکس و مجموع/امضا | query حواله‌ها؛ **Partially Verified** |
| import | ورود CSV برای انواع پشتیبانی‌شده | `api/import.php`; **Partially Verified**: API و قواعد فرمت‌ها باید سناریو به سناریو تکمیل شوند |
| letterhead | سربرگ چاپ و فایل | `save_letterhead`, settings و upload؛ **Partially Verified** |
| login | فرم ورود | `api/login.php`, `users`; hash password، session؛ **Verified** برای مسیر کد |

## رفتار عمومی

`index.php` مسیرها را allowlist می‌کند، login عمومی است و بقیه login می‌خواهند؛ `users` و `backup` admin-only. header میان‌برهای ثبت (journal/exchange/transactions/sent/received)، ثبت مشتری، شمارندهٔ pending، offcanvas ثبت سریع و logout را می‌دهد. DataTables فقط در صفحات فهرستی منتخب بار می‌شود. Responsive CSS در breakpoint 992px sidebar را به off-canvas راست می‌برد؛ ارزیابی واقعی viewport/مرورگر هنوز انجام نشده.

**اقدام برای تکمیل Verified:** walkthrough واقعی صفحه با دادهٔ ساختگی، دنبال‌کردن هر handler جاوااسکریپت تا API و query، تست نقش‌ها و ثبت اسکرین‌شات baseline. نام یک API در فایل صفحه به‌تنهایی صحت رفتارش را اثبات نمی‌کند.
