<?php
// SARAFI — SarafMaster clone (PHP + SQLite, no composer needed)
declare(strict_types=1);
session_start();
// HTML همیشه تازه از سرور بیاید تا کش قدیمی مرورگر هیچ‌وقت کد کهنه اجرا نکند
if (!headers_sent()) {
  header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
  header('Pragma: no-cache');
}

define('APP_NAME', 'صرافی و خدمات پولی وحیدالله خوستوال');
define('BASE_DIR', __DIR__);
define('DATA_DIR', BASE_DIR . '/data');

if (!is_dir(DATA_DIR)) { @mkdir(DATA_DIR, 0777, true); }

define('DB_FILE', DATA_DIR . '/sarafi.db');

require_once BASE_DIR . '/db.php';

db_init(); // create tables + seed if needed
app_apply_timezone(); // ناحیهٔ زمانی از تنظیمات — همهٔ date()/strtotime نظر به آن اعمال می‌شود

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function fa_num($n) {
  if ($n === null || $n === '') return '0';
  return number_format((float)$n, 2);
}
function today() { return date('Y-m-d'); }
function log_activity(string $text, string $type='All'): void {
  try {
    $db = db();
    $st = $db->prepare("INSERT INTO activities(text,type,created_at) VALUES(?,?,?)");
    $st->execute([$text, $type, date('Y-m-d H:i:s')]);
  } catch (Throwable $t) {}
}
function company_account_id(): string {
  $db = db();
  $row = $db->query("SELECT id FROM customers WHERE code='1' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
  return $row ? $row['id'] : '';
}
// ---- نمبر حساب مشتری: منحصربه‌فرد و مسلسل از ۱ به بعد ----
// نکته: فقط کودهای «عدد خالص» شمرده می‌شوند. کودهای قدیمی/واردشده مثل '1000+' نباید
// سلسله را خراب کنند (قبلاً CAST('1000+')=1000 می‌شد و نمبر بعدی ۱۰۰۱ درمی‌آمد = یک واحد اضافه).
function next_customer_code(): string {
  try {
    $m = db()->query("SELECT MAX(CAST(TRIM(code) AS INTEGER)) FROM customers
                      WHERE TRIM(COALESCE(code,'')) <> '' AND TRIM(code) NOT GLOB '*[^0-9]*'")->fetchColumn();
    $n = ($m === false || $m === null) ? 1 : ((int)$m + 1);
    if ($n < 1) $n = 1;
    return (string)$n;
  } catch (Throwable $t) { return '1'; }
}
// آیا این متن «نمبر مسلسل» معتبر است؟ (فقط رقم — نه خالی، نه '1000+')
function customer_code_is_seq(string $code): bool {
  return (bool)preg_match('/^\d+$/', trim($code));
}
function customer_code_exists(string $code, string $exceptId=''): bool {
  try {
    if ($exceptId !== '') {
      $st = db()->prepare("SELECT COUNT(*) FROM customers WHERE code=? AND id!=?");
      $st->execute([$code,$exceptId]);
    } else {
      $st = db()->prepare("SELECT COUNT(*) FROM customers WHERE code=?");
      $st->execute([$code]);
    }
    return ((int)$st->fetchColumn()) > 0;
  } catch (Throwable $t) { return false; }
}
// فقط برای ایمپورت CSV: اگر کود تکراری بود به جلو می‌رود تا ردیف‌ها نپرند.
// در ثبت دستی (فرم/پاپ‌آپ/API) استفاده نکنید — آنجا نمبر تکراری باید رد (409/errmsg) شود.
function free_customer_code(string $want=''): string {
  $code = trim($want) !== '' ? trim($want) : next_customer_code();
  for ($i=0; $i<100000; $i++) {
    if (!customer_code_exists($code)) return $code;
    $n = is_numeric($code) ? ((int)$code + 1) : null;
    if ($n === null || $n < 1) { $code = next_customer_code(); continue; }
    $code = (string)$n;
  }
  return $code;
}
// ---- انواع مشتری (دقیقاً ۵ نوع) ----
// general=مشتری عادی | shop=صرافی/دوکان | rep=نمایندگی حواله‌جات | bank=بانک | project=پروژه‌ها
function customer_types(): array {
  return [
    'general' => 'مشتری عادی',
    'shop'    => 'صرافی/دوکان',
    'rep'     => 'نمایندگی حواله‌جات',
    'bank'    => 'بانک',
    'project' => 'پروژه‌ها',
  ];
}
function customer_type_label(string $t): string {
  $m = customer_types();
  return $m[$t] ?? $t;
}
function is_company_account(string $id): bool {
  if ($id === '') return false;
  return $id === company_account_id();
}
// ---- Auth (login + roles: admin / manager / viewer) ----
function current_user(): ?array {
  return $_SESSION['user'] ?? null;
}
function is_logged_in(): bool { return isset($_SESSION['user']); }
function is_admin(): bool { return ($_SESSION['user']['role'] ?? '') === 'admin'; }
function require_login(): void {
  if (!is_logged_in()) { header('Location: index.php?page=login'); exit; }
}
function require_admin(): void {
  require_login();
  if (!is_admin()) { http_response_code(403); exit('⛔ فقط ادمین');
}
}
function api_require_login(): void {
  if (!is_logged_in()) { http_response_code(401); header('Content-Type: application/json; charset=utf-8'); echo json_encode(['ok'=>false,'error'=>'login-required']); exit; }
}
function api_require_admin(): void {
  api_require_login();
  if (!is_admin()) { http_response_code(403); header('Content-Type: application/json; charset=utf-8'); echo json_encode(['ok'=>false,'error'=>'admin-only']); exit;
}
}
// آیا کاربر اجازه ثبت/ویرایش دارد؟ (viewer = فقط خواندن — مثل user_access در mastersoft)
function can_write(): bool { return is_logged_in() && (($_SESSION['user']['role'] ?? '') !== 'viewer'); }
function api_require_write(): void {
  // viewer = فقط خواندن؛ ثبت/حذف ممنوع
  api_require_login();
  if (($_SESSION['user']['role'] ?? '') === 'viewer') { http_response_code(403); header('Content-Type: application/json; charset=utf-8'); echo json_encode(['ok'=>false,'error'=>'read-only']); exit;
}
}
