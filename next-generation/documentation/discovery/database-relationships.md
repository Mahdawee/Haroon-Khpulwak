# نقشهٔ روابط پایگاه داده

## اصل مهم

در DDL قابل مشاهده، تقریباً هیچ `FOREIGN KEY ... REFERENCES` صریحی تعریف نشده است. روابط زیر عمدتاً **روابط منطقی بر اساس شناسهٔ ذخیره‌شده** هستند، نه ضمانت Referential Integrity دیتابیس؛ به همین دلیل orphanها ممکن‌اند. نوع دقیق ستون‌ها در `database-analysis.md` است.

```text
currencies.code
  ├─ opening_balances.currency
  ├─ journal_entries.currency / paid_currency / recieved_currency
  ├─ transactions.currency
  ├─ sent_hawala.send_currency / rec_currency / commission currencies
  ├─ rec_hawala.send_currency / rec_currency / commission currencies
  ├─ exchanges.purchase_currency / sale_currency
  ├─ cheques.currency
  ├─ expenses.currency1 / currency2
  └─ morning_rates.currency

customers.id
  ├─ opening_balances.customer_id
  ├─ journal_entries.account_id
  ├─ transactions.from_account / to_account
  ├─ sent_hawala.from_account / to_account
  ├─ rec_hawala.from_account / to_account
  ├─ exchanges.purchase_account / sale_account
  ├─ cheques.account_id
  ├─ statement_marks.customer_id
  └─ customer self-access/KYC attributes reside on customers itself

expense_categories.name  -- textual/category convention --> expenses.category
channels.id              -- numeric convention --> sent_hawala.channel_id / rec_hawala.channel_id
rec_hawala.id            -- logical --> rec_executions.hawala_id / rec_execution_origin.hawala_id
rec_executions.id        -- logical --> rec_execution_files.execution_id
rec_executions.id        -- previous/revision link --> rec_executions.previous_id
hawala_status_log.(htype,hid) -- polymorphic logical ref --> sent_hawala.id OR rec_hawala.id
```

## جدول به جدول: جهت‌ها و اعتماد

| جدول مرجع | ستون وابسته | جدول هدف | نوع رابطه / وضعیت |
|---|---|---|---|
| currencies | currency code columns در ۱۰ جدول ذکرشده | currencies.code | logical many-to-one؛ no FK; **Partially Verified** بر اساس مصرف کد |
| customers | customer/account columns فوق | customers.id | logical many-to-one، یک حساب تکرارشونده؛ no FK; **Verified** برای ستون‌های شناخته‌شده، اعتبار واقعی رکورد هنگام import تضمین نیست |
| expenses | category | expense_categories.name | قرارداد متنی، نه ID؛ تغییر نام می‌تواند دستهٔ تاریخی را جدا کند؛ **Verified** ساختار |
| hawala | channel_id | channels.id | عددی و منطقی؛ default 0 می‌تواند sentinel باشد؛ FK غایب; **Partially Verified** |
| rec_executions | hawala_id | rec_hawala.id | یک حواله چند event اجرا/undo/revision ممکن؛ index غیر یکتا; **Verified** schema/service |
| rec_execution_origin | hawala_id | rec_hawala.id | snapshot یک‌به‌یک با PK خود؛ cascade مشخص نیست; **Verified** schema |
| rec_execution_files | execution_id | rec_executions.id | فایل‌های متعدد به ازای execution؛ UNIQUE(execution_id,kind); cascade مشخص نیست; **Verified** schema |
| rec_executions | previous_id | rec_executions.id | self-reference convention، FK ندارد; **Partially Verified** |
| statement_marks | (kind,ref_id) | polymorphic transaction row | composite identity; ref id معنی‌اش به kind وابسته؛ FK ممکن نیست بدون subtype; **Partially Verified** |
| hawala_status_log | (htype,hid) | sent_hawala/rec_hawala | polymorphic history؛ FK غایب; **Verified** schema، تمام نویسندگان log باید بررسی شوند |
| users | created_by text in business tables | users.name/identity? | فقط متن creator دیده می‌شود، نه user_id؛ join پایدار/تاریخچه نقش نامشخص; **Unknown** قرارداد دائمی |
| branches | — | تراکنش؟ | گزارش شعبه وجود دارد، اما در جداول اصلی branch_id مشخص مشاهده نشد؛ رابطه ممکن است از حساب/تنظیمات باشد; **Unknown** |
| partners, agents | — | حواله/دفتر؟ | جداول master data موجود؛ ارتباط عددی/اثر کارمزد کامل کشف نشده; **Unknown** |

## کلیدها و وابستگی‌ها

PKهای صریح: هر جدول business اغلب `id INTEGER AUTOINCREMENT`; currencies `code`; customers `id TEXT`; settings `k`; statement_marks `(kind,ref_id)`; rec_execution_origin `hawala_id`. قیدهای unique صریح دیگر: users.username و rec_execution_files(execution_id,kind). هیچ FK constraint در introspection DB حاضر برنگشت.

### خطرات داده‌ای

حذف account/currency با guard برنامه‌ای وابسته است؛ import/restore ممکن است آن را دور بزند. رشتهٔ category و created_by با تغییر نام می‌شکند. polymorphic references قابل audit نیستند بدون discriminator معتبر. `channel_id=0` و empty-string accountها باید در هر migration با معنی‌شناسی حفظ شوند. قبل از بازسازی، orphan-check query برای هر edge در DB و dump، و گزارش نتیجه لازم است.
