<?php
require_once __DIR__.'/config.php';
require_once BASE_DIR.'/lib/balance.php';
require_once BASE_DIR.'/lib/exchange.php';
require_once BASE_DIR.'/lib/reports.php';
require_once BASE_DIR.'/lib/listui.php';
require_once BASE_DIR.'/lib/jalali.php';
require_once BASE_DIR.'/lib/i18n.php';
require_once BASE_DIR.'/lib/datex.php';
require_once BASE_DIR.'/lib/customer_statement.php';
$page = $_GET['page'] ?? 'dashboard';
$allowed = ['dashboard','journal','journal_edit','journal_voucher','roznamcha','roznamcha_single','sent_hawala','recieved_hawala','rec_execute','rec_execute_print','cancelled_hawala','exchange','exchange_print','exchange_edit','customers','customers_add','cheques','transactions','balance','balance_dollar','balance_jama','balance_branch','profit_loss','micro_balance','expenses','expense_categories','reports','settings','backup','language','fontstyle','channels','expense_account','branches','sync','currencies','morning_rates','calendar','partners','agents','users','fax','fax_print','import','letterhead','login'];
if(!in_array($page,$allowed)) $page='dashboard';
// login page is public; everything else needs session
if ($page === 'login') {
  if (is_logged_in()) { header('Location: index.php?page=dashboard'); exit; }
  include BASE_DIR.'/pages/login.php';
  exit;
}
require_login();
// admin-only pages
if (in_array($page,['users','backup'])) require_admin();
$titles=['rec_execute'=>'اجرای حواله دریافتی','dashboard'=>'Dashboard','journal'=>'روزنامچه | لیست','journal_edit'=>'روزنامچه | ویرایش','journal_voucher'=>'فاکتور بنام / جمع','roznamcha'=>'روزنامچه اول','roznamcha_single'=>'روزنامچه دوم','sent_hawala'=>'حواله های ارسالی | لیست','recieved_hawala'=>'حواله دریافتی | لیست','cancelled_hawala'=>'حواله های لغو شده','exchange'=>'تبادله | لیست','exchange_print'=>'برگ رسید تبادله','exchange_edit'=>'تبادله | ویرایش','customers'=>'مشتریان | لیست','customers_add'=>'مشتریان | جدید','cheques'=>'چک ها','transactions'=>'تراکنش های حساب | لیست','balance'=>'ترازنامه عمومی','balance_dollar'=>'موجودی بر اساس دالر','balance_jama'=>'ترازنامه جمع/بنام','balance_branch'=>'ترازنامه نمایندگی ها','profit_loss'=>'صورتحساب سود و زیان','micro_balance'=>'ترازنامه خورد','expenses'=>'مصارف','expense_categories'=>'شاخه های مصارف','reports'=>'گزارشات','settings'=>'تنظیمات سیستم','backup'=>'ایمپورت/ایکسپورت بکپ','language'=>'زبان','fontstyle'=>'تنظیم سایز فونت و رنگ','channels'=>'چینل های حوالجات','expense_account'=>'حساب خرج','branches'=>'مدیریت شعبات','sync'=>'معلومات سینک کردن','currencies'=>'اسعار','morning_rates'=>'تعین نرخ گل صبح','calendar'=>'تقویم','partners'=>'شرکا','agents'=>'نماینده گان','users'=>'یوزرها','fax'=>'فکس حواله‌ها','fax_print'=>'چاپ فکس','import'=>'انتقالات دیتا حواله ها','letterhead'=>'سربرگ چاپ','login'=>'ورود'];
$page_title=$titles[$page]??'Dashboard';
// «لیست گزارشات» حذف شد → بدون sub به اولین گزارش می‌رود (قبل از خروجی، تا ریدایرکت کار کند)
if ($page === 'reports' && empty($_GET['sub']) && trim((string)($_GET['customer'] ?? '')) === '') {
  header('Location: index.php?page=reports&sub=customers'); exit;
}
if ($page === 'rec_execute_print') { include BASE_DIR.'/pages/rec_execute_print.php'; exit; }
if ($page === 'fax_print') { include BASE_DIR.'/pages/fax_print.php'; exit; } // clean print layout
if ($page === 'exchange_print') { include BASE_DIR.'/pages/exchange_print.php'; exit; } // سند تبادله (mastersoft voucher)
if ($page === 'journal_voucher') { include BASE_DIR.'/pages/journal_voucher.php'; exit; } // فاکتور بنام/جمع — چاپ مستقل
include BASE_DIR.'/partials/header.php';
include BASE_DIR.'/pages/'.$page.'.php';
include BASE_DIR.'/partials/footer.php';
