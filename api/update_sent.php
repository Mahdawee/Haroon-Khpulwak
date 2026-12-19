<?php
require_once __DIR__.'/../config.php';
api_require_write();
header('Content-Type: application/json; charset=utf-8');
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'bad-id']); exit; }
$allowed = ['date','hawala_num','hawala_is_rate','sent_type','send_currency','send_amount','rec_currency','rec_amount','rate','formula','from_account','to_account','sender','receiver','province','description','dr_comm_cur','dr_comm','cr_comm_cur','cr_comm'];
$num = ['send_amount','rec_amount','rate','dr_comm','cr_comm'];
// قانون نقد/حساب روی ویرایش هم اعمال می‌شود
if (($_POST['sent_type'] ?? '') === 'sent_hawala_cash') {
  $_POST['from_account'] = company_account_id();
}
// نام فرستنده/گیرنده اجباری (در صورت ارسال‌شدن فیلد)
foreach (['sender','receiver'] as $nf) {
  if (array_key_exists($nf, $_POST) && (string)$_POST[$nf] === '') {
    http_response_code(422);
    echo json_encode(['ok'=>false,'error'=>'name-required','message'=>'نام فرستنده و نام گیرنده ضروری است'], JSON_UNESCAPED_UNICODE);
    exit;
  }
}
// نمبر حواله ضروری است و فقط عدد (اگر فیلد ارسال شده باشد — صفرشدن به ته‌دستی ممنوع)
if (array_key_exists('hawala_num', $_POST)) {
  $hn = trim((string)$_POST['hawala_num']);
  if ($hn === '') {
    http_response_code(422);
    echo json_encode(['ok'=>false,'error'=>'number-required','message'=>'نمبر حواله ضروری است'], JSON_UNESCAPED_UNICODE);
    exit;
  }
  if (!preg_match('/^[0-9]+$/', $hn)) {
    http_response_code(422);
    echo json_encode(['ok'=>false,'error'=>'invalid-number','message'=>'اطلاعات نامطلوب (Unprocessable Data)'], JSON_UNESCAPED_UNICODE);
    exit;
  }
  $_POST['hawala_num'] = $hn;
}
// «به کجا» فقط نمایندگی حواله‌جات — تنها اگر تغییر کرده باشد (ردیف‌های قدیمی دست‌نخورده می‌مانند)
if (!empty($_POST['to_account'])) {
  try {
    $chk = db()->prepare("SELECT to_account FROM sent_hawala WHERE id=?");
    $chk->execute([$id]);
    $oldTo = (string)($chk->fetchColumn() ?: '');
    if ((string)$_POST['to_account'] !== $oldTo) {
      $chk2 = db()->prepare("SELECT ctype FROM customers WHERE id=?");
      $chk2->execute([$_POST['to_account']]);
      if ($chk2->fetchColumn() !== 'rep') {
        http_response_code(400);
        echo json_encode(['ok'=>false,'error'=>'to-must-be-rep','message'=>'به کجا فقط نمایندگی حواله‌جات انتخاب شود']);
        exit;
      }
    }
  } catch (Throwable $t) {}
}
// از/به نباید یکی شود (مقادیر نهایی بعد از ادغام با ردیف موجود)
try {
  $cur = db()->prepare("SELECT from_account,to_account FROM sent_hawala WHERE id=?");
  $cur->execute([$id]);
  if ($ex = $cur->fetch(PDO::FETCH_ASSOC)) {
    $fFrom = array_key_exists('from_account', $_POST) ? (string)$_POST['from_account'] : (string)($ex['from_account'] ?? '');
    $fTo = array_key_exists('to_account', $_POST) ? (string)$_POST['to_account'] : (string)($ex['to_account'] ?? '');
    if ($fFrom !== '' && $fTo !== '' && $fFrom === $fTo) {
      http_response_code(400);
      echo json_encode(['ok'=>false,'error'=>'same-account','message'=>'از کجا و به کجا نباید یک حساب باشد']);
      exit;
    }
  }
} catch (Throwable $t) {}
// حالت «ساده»: بلوک مبلغ تبادله شده پنهان است؛ اگر خالی آمد از مبلغ ارسالی پر شود (مثل mastersoft)
foreach (['rec_currency'=>'send_currency','rec_amount'=>'send_amount'] as $tgt=>$src) {
  if (array_key_exists($tgt, $_POST) && (string)$_POST[$tgt] === '' && isset($_POST[$src]) && (string)$_POST[$src] !== '') $_POST[$tgt] = $_POST[$src];
}
$sets = []; $vals = [];
foreach ($allowed as $k) {
  if (!array_key_exists($k, $_POST)) continue;
  $v = $_POST[$k];
  if (in_array($k, $num, true)) $v = (float)$v;
  $sets[] = "$k=?";
  $vals[] = $v;
}
if (!$sets) { echo json_encode(['ok'=>true,'updated'=>0]); exit; }
$vals[] = $id;
db()->prepare("UPDATE sent_hawala SET ".implode(',', $sets)." WHERE id=?")->execute($vals);
log_activity("Sent Hawala Edit #$id", 'Sent_Hawala');
echo json_encode(['ok'=>true,'updated'=>1]);
