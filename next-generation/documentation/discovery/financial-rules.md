# قواعد مالی استخراج‌شده از کد

**مقیاس وضعیت:** Verified = قاعده در تابع اجرایی مشخص؛ Partial = بخشی مستند/کدشده اما آزمون/معنای تجاری کامل نیست؛ Unknown = نمی‌توان از کد تعیین کرد. مبالغ فعلی `REAL` و در کد به float تبدیل می‌شوند؛ این سند توصیهٔ معماری نسل جدید نیست.

| موضوع | قاعدهٔ قابل مشاهده | شواهد / وضعیت |
|---|---|---|
| مشتری/شرکت | حساب شرکت از مشتری با `code='1'` در `company_account_id()` تعیین می‌شود. شناسهٔ مشتری متنی است؛ account reference در معاملات نیز متن است. | `config.php`; **Verified** |
| افتتاحیه | هر سطر دارای customer_id، currency، debit، credit و date؛ ماندهٔ خالصِ محاسبه‌شده در helper از credit−debit. ثبت افتتاحیه به‌خودی‌خود معامله نیست. حذف مشتری فقط با guardِ عدم استفاده و handling افتتاحیهٔ تنها. | schema, `customer_guard.php`, `customer_statement.php`; **Partial** دربارهٔ همهٔ UI مسیرها |
| ژورنال ساده | `trans_type='debit'` به بنام/debit و `credit` به جمع/credit نگاشت می‌شود؛ یک currency/amount روی `journal_entries`. | `journal_row_sides()` در `lib/balance.php`; **Verified** |
| ژورنال exchange | ردیف واحد دارای paid_currency/paid_amount و recieved_currency/recieved_amount، rate/formula؛ account طرف مشتری و طرف شرکت طبق نوع ورودی. محاسبهٔ بالانس تابع `journal_sides_for_account()` است. | `lib/balance.php`; **Verified** برای نگاشت حساب؛ UI/API تطبیق جزئی |
| انتقال حسابی | `transactions`: currency/amount، from_account/to_account، from_comm/to_comm، status (ابتدایی pending), mashkok. مسیر ترازنامه `ledger` از انتقال/وضعیت استفاده می‌کند؛ اثر دقیق کارمزدها باید تمام شاخه‌های گزارش تطبیق شود. | schema, balance helpers/API save; **Partial** |
| حواله ارسالی | ذخیرهٔ دو ارز/مبلغ، نرخ/formula، نوع cash/account، حساب مبدا/مقصد، ارسال‌کننده/گیرنده، ولایت، کمیسیون دوطرفه، وضعیت؛ status لغوشده از ledger کنار گذاشته می‌شود. قانون مستند: نقد از/به شرکت و اثر دخل با توجه به نوع؛ حواله حسابی فقط مانده. | `hawala_ledger_for_account()` و README; **Verified** برای ledger principal؛ commission reports نیازمند تطبیق |
| حواله دریافتی | ثبت pending؛ حساب مبدا/نمایندگی debit بر اساس send_amount؛ به حساب فقط پس از done credit؛ cancelled خارج از ledger. اجرای نقد/پاس/ازحساب وضعیت و to_account را عوض می‌کنند. | `hawala_ledger_for_account()`, `pass_hawala.php`, execution service; **Verified** برای اصل ledger |
| اجرای دریافتی | execution record نگهداری تاریخ اجرا، mode، حساب، گیرنده/مدارک، snapshot، creator/time؛ فایل‌ها BLOB با SHA256 و unique(execution_id,kind). تغییرات/undo دارای منطق نسخه/رویداد. | `lib/rec_execution.php`, `rec_undo.php`, schema; **Verified** برای service implementation؛ سناریوهای کامل نه همه بازبینی‌شده |
| تبادله | خریدگاه credit در ارز خرید و فروشگاه debit در ارز فروش. نقد هر دو حساب شرکت و cash flow؛ ازحساب/client-to-client برای هر سمت دو قید دوارزی متقابل. | `exchange_sides_for_account`, `exchange_system_legs`; **Verified** |
| نرخ ارز | ارز محوری از setting؛ ارزها دارای `rate_to_usd`, `formula`, `is_higher`; نرخ جفت براساس نرخ‌های نسبت به base و higher/جهت. تبدیل با `ex_convert` multiply/divide؛ `currency_set_base` تبدیل/به‌روزرسانی تنظیمات/نرخ‌ها را انجام می‌دهد. | `lib/exchange.php`; **Verified** برای توابع؛ نرخ‌های واقعی و سیاست گردکردن Partial |
| سود/زیان تبادله | ثبت فیلدهای `rate`, `daily_rate`, `rate_field_default`, `sale_amount_default`, `profit_loss`, `profit_status`, `calculation_input`. `ex_profit()` اختلاف مبلغ معامله با مبلغ در نرخ بازار را دسته‌بندی می‌کند؛ مهاجرت db هم قواعد بازسازی legacy دارد. | `lib/exchange.php`, db migrations; **Partial**: semantics وضعیت profit/loss با کسب‌وکار باید تأیید شود |
| مصارف | `expenses` دارای `ex_type`, title/category، currency1/amount1 و currency2/amount2، description. ذخیره API cast به float؛ P&L از جدول مصرف استفاده می‌کند. | `save_expense.php`, report funcs; **Partial**: رابطه دو مبلغ و نوع مصرف نیازمند ردیابی UI |
| چک‌ها | مبلغ/ارز/حساب در `cheques`; صورت‌حساب مشتری helper pending cheque می‌شمارد. زمان/شرط احتساب در گزارش‌ها باید نهایی شود. | `cs_pending_cheques`; **Partial** |
| گزارش مانده | helperها دادهٔ هر ماژول را به debit/credit per currency جمع می‌کنند؛ exchange و journal قواعد مخصوص دارند. opening, transfers, hawala, exchange و journal جدا هستند. | `lib/balance.php`; **Partial** به علت نیاز تطبیق تمام report pages |
| سودوزیان کل | `report_income_statement`, `report_daily_profit_loss`, `report_ledger_rows` از exchanges/expenses/hawala/transactions استفاده دارند؛ نیازمند reconcilation به ledger و بازبینی فیلترها/وضعیت‌ها. | `lib/reports.php`; **Partial** |
| اصلاح/حذف | بیشتر endpointهای `delete.php` رکورد را حذف می‌کنند؛ status حواله می‌تواند cancelled و log شود؛ اجرای دریافتی دارای undo/event history. حذف اسناد مالی عموماً append-only نیست. | APIs/helpers; **Verified** وجود مسیرها؛ پوشش/قواعد هر نوع **Partial** |
| دقت و زمان | مبالغ numeric float/SQLite REAL؛ ثبت زمان غالباً local `date('Y-m-d H:i:s')`, تاریخ معامله text؛ timezone از setting. | schema/config; **Verified** |
| تکرار/شناسه | تراکنش‌های اصلی شناسهٔ `INTEGER AUTOINCREMENT`; شمارهٔ حواله/معامله متن و در بعضی نوع‌ها duplicate check UI/API، اما DB unique constraint عمومی دیده نشد. | schema, `check_duplicate.php`; **Partial** برای کل سیستم |

## قرارداد نام‌گذاری جهت

در helperهای دفتر، `debit` به «بنام» و `credit` به «جمع» متناظر است (منفی/مثبت مشتری را بدون دیدن گزارش نباید فرض کرد). ماندهٔ قابل نمایش با نرخ ارز محوری ممکن است در UI محاسبه شود؛ واحد نهایی باید per-currency نگهداری شود. هیچ floating point در بازسازی مجاز نیست.

## نکات نیازمند تأیید

- آیا «بنام/جمع» برای حساب شرکت دقیقاً همان معنای مشتری را دارد؟ کد بعضی سناریوهای ژورنال را صریحاً special-case می‌کند.
- سیاست نهایی commission حواله: README می‌گوید فعلاً صرفاً درآمد/فهرست و بدون اثر balance؛ باید queryهای گزارش تطبیق شوند.
- وضعیت `pending/done/cancelled` برای همهٔ گزارش‌ها؛ انتقال وضعیت باید atomic باشد؟
- قواعد rounding/precision هر currency، تاریخ مؤثر نرخ، سود تحقق‌یافته/تحقق‌نیافته، و نحوهٔ reversal.
