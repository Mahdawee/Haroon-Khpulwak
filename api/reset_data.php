<?php
// صفر کردن دیتا (فقط ادمین): حذف همه معاملات/مشتریان/حواله‌ها + شروع آیدی‌ها از ۱
// نگه داشته می‌شود: کاربرها، اسعار، تنظیمات، چینل‌ها، شاخه‌های مصارف، حساب شرکت
require_once __DIR__.'/../config.php';
api_require_admin();
$ajax = (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest')
     || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);
function reset_respond(bool $ok, array $extra = []): void {
  global $ajax;
  if ($ajax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(['ok'=>$ok], $extra), JSON_UNESCAPED_UNICODE);
  } else {
    header('Location: ../index.php?page=dashboard');
  }
  exit;
}
if (($_POST['confirm'] ?? '') !== 'RESET') {
  http_response_code(400);
  reset_respond(false, ['error'=>'confirm-required']);
}
// اول بکپ خودکار از وضع فعلی
$bd = BASE_DIR.'/data/backups';
if (!is_dir($bd)) @mkdir($bd, 0777, true);
@copy(DB_FILE, $bd.'/pre-reset-'.date('Ymd-His').'.db');
try {
  $db = db();
  $wipe = ['journal_entries','transactions','sent_hawala','rec_hawala','exchanges','cheques',
           'expenses','opening_balances','activities','morning_rates','statement_marks',
           'hawala_status_log','branches','partners','agents'];
  foreach ($wipe as $t) $db->exec("DELETE FROM \"$t\"");
  $db->exec("DELETE FROM customers WHERE code != '1'");
  $db->exec("DELETE FROM sqlite_sequence WHERE name IN ('".implode("','", $wipe)."','customers')");
  $db->exec('VACUUM');
  log_activity('DB Reset to zero','Settings');
  reset_respond(true);
} catch (Throwable $t) {
  http_response_code(500);
  reset_respond(false, ['error'=>'reset-failed']);
}
