# پرسش‌های نهایی باز — پاسخ لازم پیش از freeze قواعد مالی

برای هر پاسخ، ثبت شود: صاحب‌تصمیم/تاریخ، rule، مثال با مقادیر دقیق، اثر روی هر حساب/شرکت/صندوق، رفتار report، cancellation/reversal و تأیید کتبی. هیچ پاسخ از حدس agent پر نشده است.

## اولویت بحرانی — دفتر و مانده

1. **تعریف debit/credit و net:** برای هر نوع حساب (مشتری/شرکت/نمایندگی)، آیا net=`credit−debit` و علامت مثبت دقیقاً «طلب» است؟ مثال opening بنام/جمع را تأیید کنید.
2. **مغایرت commission انتقال:** `ledger_matrix` commission را در balances می‌گذارد، اما `api/account_balance.php` principal-only است؛ کدام خروجی درست است؟ مثال A→B 100 USD، from commission 2 و to commission 3؛ مشخص کنید balance هر سه حساب و report P&L.
3. **وضعیت انتقال:** آیا pending باید در مانده مشتری/شرکت و statement وارد شود؟ کدام transition مجازند؟ آیا تغییر status برای ledger باعث posting/reversal می‌شود؟
4. **حواله دریافتی ارزی:** اگر send=100 USD و rec=6,800 AFN، پس از پاس/اجرا کدام حساب چه ارزی/مبلغی credit می‌شود؟ کدام فقط quote است؟ چرا helper فعلی مقصد را send_currency/send_amount می‌زند؟
5. **حواله ارسالی pending:** آیا مبلغ از مشتری/شرکت از لحظه ثبت debit می‌شود یا فقط بعد از done؟ آیا نبودن to_account باید باعث ثبت یا رد شود؟ آیا commissionها در ledger هستند؟
6. **ژورنال exchange formula:** نمونهٔ نوع credit با paid USD / received AFN / rate 68 و مبلغ دریافت 680: چه مقدار paid باید محاسبه شود—10 یا 46,240؟ کدام ارز طرف مشتری و کدام شرکت؟ API موجود `save_journal.php` با multiply محاسبهٔ received×rate می‌کند، پس نتیجهٔ فعلی 46,240؛ تأیید کنید انتظار اصلاحی چیست.
7. **تبادله ازحساب:** نمونه purchase 10 USD / sale 680 AFN: code در purchase account چه debit/credit دو ارزی دارد، طرف شرکت چه دارد؟ نقدی نیست؛ تأیید علامت و cash.
8. **Cash semantics:** آیا فقط ژورنال روی حساب شرکت، cash exchange، sent cash، received cash-to-company و expense در صندوق اثر دارند؟ آیا transaction می‌تواند cash باشد؟ آیا cheque باعث reserve/cash movement می‌شود؟
9. **کمیسیون حواله:** README آن را گزارش-only می‌گوید؛ آیا تمام انواع/CR/DR همین‌اند؟ آیا gross/commission خالص پرداخت‌شده فرق دارد؟
10. **P&L تبادله:** پول `profit_loss` در چه ارزی ثبت می‌شود؟ تابع `ex_profit` وضعیت را بر اساس ورودی کاربر و اختلاف sale با market برمی‌گرداند؛ income statement در sale currency می‌گذارد. تأیید مثال خرید/فروش در نرخ بازار و خارج از بازار.

## نرخ، عدد و تاریخ

11. Scale و smallest unit برای AFN, USD, PKR, TOMAN و همهٔ ارزها؛ آیا 2 decimals universal است؟ rounding: half-up/bankers/truncate؟ نرخ چند رقم؟
12. آیا نرخ روز `morning_rates` باید برای روز transaction به کار رود یا نرخ جاری `currencies`؟ گزارش P&L روزانه فعلاً گزارش روز را از morning_rates می‌گیرد ولی conversion path دیگر static rate استفاده می‌کند.
13. base currency عوض شود: آیا ارزش تاریخی/گزارش‌های قبلی باید ثابت بماند؟ چه نرخ‌هایی در چه تاریخی معتبرند؟
14. تقویم input/output، UTC/local timestamp، تاریخ execution در برابر transaction date، آینده/تاریخ عقب و timezone.

## اسناد، اعتبار و حذف

15. برای هر نوع سند، edit/delete/cancel مجاز است؟ آیا اصلاح با reversal و replacement انجام شود؟ چه نقشی، چه reason، چه تأییدی؟
16. آیا user اجازهٔ تغییر تراکنش بعد از اجرای حواله یا ارسال گزارش دارد؟ چگونه ledger history immutable می‌ماند؟
17. `transaction_status` چه enumهایی دارد و چه سطوحی مجازند؟ آیا pending/done/cancelled به balance مرتبط است؟
18. آیا شمارهٔ حواله/انتقال باید duplicate باشدنی؟ README می‌گوید transaction number تکرار آزاد است؛ حواله uniqueness و scope (branch/date/channel) روشن نیست. Idempotency باید جدا از visible number باشد.
19. delete/undo execution: مدارک قبلی باید retain شوند یا purge؟ README می‌گوید reset/delete حواله مدارک اجرا را حذف می‌کند؛ چه نقش/مدت retention؟
20. backup/export چه داده‌هایی را شامل شود؟ چه نقش‌هایی، encryption key، retention و audit download؟

## همگام‌سازی آفلاین / عملیات

21. در آفلاین، چه مبلغی می‌تواند از ماندهٔ مشترک خرج شود؟ دستگاه‌ها/شعبه‌ها چطور سهمیه/authorization می‌گیرند؟ چه‌کار باید کرد اگر دو دفتر در نقاط مختلف از یک سقف خرج کنند؟
22. عملیات ممنوع در offline (مثلاً نرخ مرجع، برداشت بالاتر از escrow، تغییر مشتری KYC، reversal) کدام‌اند؟ pending server approval acceptable است؟
23. آیا offline login بر اساس credential/cache محلی، مدت انقضا و revoke چطور باشد؟
24. مرجع مرکزی PostgreSQL/network, hosting/data residency, branch connectivity, user/device scale, RPO/RTO, backup frequency, audit retention.

## پاسخ کلی

بدون پاسخ 1–10 و golden examples، مالی جدید قابل parity-test نیست. این پرسش‌ها مانع طراحی فنی نیستند؛ مانع freeze شدن قواعد محصول و شروع پیاده‌سازی مالی‌اند.
