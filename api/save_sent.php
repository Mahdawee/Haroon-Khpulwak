<?php
require_once __DIR__.'/../config.php';
api_require_write();
header('Content-Type: application/json; charset=utf-8');
$in = json_decode(file_get_contents('php://input'), true);
$rows = $in['rows'] ?? [];
$db = db();
$by = current_user()['name'] ?? '';
$st = $db->prepare("INSERT INTO sent_hawala(date,hawala_num,hawala_is_rate,sent_type,send_currency,send_amount,rec_currency,rec_amount,rate,formula,from_account,to_account,sender,receiver,province,description,dr_comm_cur,dr_comm,cr_comm_cur,cr_comm,status,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
$company = company_account_id();
$n=0;
foreach ($rows as $r) {
  if (($r['hawala_is_rate'] ?? '') === 'exchange' && ($r['rec_currency'] ?? '') !== ''
      && strtoupper((string)$r['send_currency']) === strtoupper((string)$r['rec_currency'])) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'same-currency','message'=>'ارز ارسال و ارز تبادله نباید یکی باشد'], JSON_UNESCAPED_UNICODE);
    exit;
  }
  if (empty($r['send_currency'])||empty($r['send_amount'])) continue;
  $stype = $r['sent_type'] ?? 'sent_hawala_cash';
  $from = $r['from_account'] ?? '';
  // قانون: نقد => فقط شرکت؛ حساب => همه مشتریان (شرکت ممنوع نیست ولی معمولاً مشتری)
  if ($stype === 'sent_hawala_cash') {
    $from = $company; // پول نقد به صرافی آورده شده
  } else {
    if ($from === '') continue; // حساب بدون مشتری معنی ندارد
  }
  // «به کجا» فقط نمایندگی حواله‌جات (مرجع توزیع نمبرحواله)
  $to = $r['to_account'] ?? '';
  if ($to !== '') {
    $chk = $db->prepare("SELECT ctype FROM customers WHERE id=?");
    $chk->execute([$to]);
    if ($chk->fetchColumn() !== 'rep') {
      http_response_code(400);
      echo json_encode(['ok'=>false,'error'=>'to-must-be-rep','message'=>'به کجا فقط نمایندگی حواله‌جات انتخاب شود؛ اول یک مشتری با نوعیت «نمایندگی حواله‌جات» بسازید']);
      exit;
    }
  }
  if ($from !== '' && $to !== '' && $from === $to) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'same-account','message'=>'از کجا و به کجا نباید یک حساب باشد']);
    exit;
  }
  // نام فرستنده/گیرنده اجباری — کاملاً خالی ممنوع؛ هر کاراکتری (حتی یک فاصله) پذیرفته می‌شود
  if ((string)($r['sender'] ?? '') === '' || (string)($r['receiver'] ?? '') === '') {
    http_response_code(422);
    echo json_encode(['ok'=>false,'error'=>'name-required','message'=>'نام فرستنده و نام گیرنده ضروری است'], JSON_UNESCAPED_UNICODE);
    exit;
  }
  // نمبر حواله ضروری است (خالی قابل ثبت نیست) و فقط عدد
  $hn = trim((string)($r['hawala_num'] ?? ''));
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
  $r['hawala_num'] = $hn;
  $st->execute([$r['date']??today(), $r['hawala_num']??'', $r['hawala_is_rate']??'simple', $stype, $r['send_currency'], (float)$r['send_amount'], (($r['rec_currency'] ?? '') ?: $r['send_currency']), (float)(($r['rec_amount'] ?? '') ?: $r['send_amount']), (float)($r['rate']??0), $r['formula']??'multiply', $from, $r['to_account']??'', $r['sender']??'', $r['receiver']??'', $r['province']??'', $r['description']??'', $r['dr_comm_cur']??'', (float)($r['dr_comm']??0), $r['cr_comm_cur']??'', (float)($r['cr_comm']??0), 'pending', $by, date('Y-m-d H:i:s')]);
  $n++;
}
log_activity("Sent Hawala New: $n entries",'Sent_Hawala');
echo json_encode(['ok'=>true,'inserted'=>$n]);
