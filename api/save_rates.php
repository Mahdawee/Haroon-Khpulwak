<?php
require_once __DIR__.'/../config.php';
api_require_admin();
// ارز‌محور: اول بازمقیاس همهٔ نرخ‌ها (ارزش واقعی هر ارز حفظ می‌شود)
// ★ هنگام تعویض محور، مقادیر خام نرخ/فلگِ همین سابمیت در نظر گرفته نمی‌شوند — چک‌باکس‌ها و
//   ورودی‌های قدیمیِ صفحه (بر اساس محور قبلی) سرِ بازمقیاس نمی‌ریزند. بهتر هم هست:
//   صفحهٔ تازه دقیقاً وضعیت درست را برمی‌گرداند و ادمین آن‌گاه نرخ‌ها را ویرایش کند.
$_SESSION['_last_switch_msg'] = '';
$base = strtoupper(trim((string)($_POST['base_currency'] ?? '')));
$oldBase = function_exists('ex_base_code') ? ex_base_code() : '';
$switched = ($base !== '' && strtoupper($oldBase) !== $base && function_exists('currency_set_base') && currency_set_base($base));
if ($switched) {
  log_activity('Pivot Currency: '.$base,'Settings');
} else {
  foreach(($_POST['rate']??[]) as $code=>$rate){
    $hi = (int)!!($_POST['is_higher'][$code] ?? 0);
    $f = $hi ? 'multiply' : 'divide';
    db()->prepare("UPDATE currencies SET rate_to_usd=?,formula=?,is_higher=? WHERE code=?")->execute([(float)$rate,$f,$hi,$code]);
  }
}
log_activity('Rates updated','Settings');
header('Location: ../index.php?page=currencies');
