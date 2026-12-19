<?php
require_once __DIR__.'/../config.php';
api_require_write();
header('Content-Type: application/json; charset=utf-8');
$in = json_decode(file_get_contents('php://input'), true);
$rows = $in['rows'] ?? [];
$db = db();
$by = current_user()['name'] ?? '';
$st = $db->prepare("INSERT INTO transactions(date,trans_num,currency,amount,from_account,to_account,from_comm,to_comm,description,mashkok,created_by,status,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)");
$n=0;
foreach ($rows as $r) {
  if (empty($r['currency'])||empty($r['amount'])) continue;
  $tFrom = $r['from_account'] ?? '';
  $tTo = $r['to_account'] ?? '';
  // بنام و جمع نباید یک حساب باشد
  if ($tFrom !== '' && $tTo !== '' && $tFrom === $tTo) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'same-account','message'=>'بنام و جمع نباید یک حساب باشد']);
    exit;
  }
  // نمبر معامله ضروری است (خالی قابل ثبت نیست) و فقط عدد
  $tn = trim((string)($r['trans_num'] ?? ''));
  if ($tn === '') {
    http_response_code(422);
    echo json_encode(['ok'=>false,'error'=>'number-required','message'=>'نمبر معامله ضروری است'], JSON_UNESCAPED_UNICODE);
    exit;
  }
  if (!preg_match('/^[0-9]+$/', $tn)) {
    http_response_code(422);
    echo json_encode(['ok'=>false,'error'=>'invalid-number','message'=>'اطلاعات نامطلوب (Unprocessable Data)'], JSON_UNESCAPED_UNICODE);
    exit;
  }
  $r['trans_num'] = $tn;
  $st->execute([$r['date']??today(), $r['trans_num']??'', $r['currency'], (float)$r['amount'], $r['from_account']??'', $r['to_account']??'', (float)($r['from_comm']??0), (float)($r['to_comm']??0), $r['description']??'', (int)($r['mashkok']??0), $by, 'pending', date('Y-m-d H:i:s')]);
  $n++;
}
log_activity("Transaction New: $n entries",'Transaction');
echo json_encode(['ok'=>true,'inserted'=>$n]);
