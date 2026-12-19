<?php
require_once __DIR__.'/../config.php';
api_require_write();
header('Content-Type: application/json; charset=utf-8');
// بدنه JSON (پاپ‌آپ) یا فرم معمولی — هر دو پذیرفته می‌شود
$raw = (string)file_get_contents('php://input');
$in = json_decode($raw, true);
if (!is_array($in)) { $in = $_POST; }
if (isset($in['rows']) && is_string($in['rows'])) { $in['rows'] = json_decode($in['rows'], true) ?: []; }
$rows = is_array($in['rows'] ?? null) ? $in['rows'] : [];
$db = db();
$by = current_user()['name'] ?? '';
$st = $db->prepare("INSERT INTO journal_entries(date,trans_type,account_id,journal_type,currency,amount,rate,formula,paid_currency,paid_amount,recieved_currency,recieved_amount,description,mashkok,comm,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
$n=0;
foreach ($rows as $r) {
  $jt = (($r['journal_type'] ?? 'simple') === 'exchange') ? 'exchange' : 'simple';
  $type = (($r['trans_type'] ?? 'debit') === 'credit') ? 'credit' : 'debit';
  $num = function ($v) { return (float)str_replace(',', '', (string)$v); };
  $cur = (string)($r['currency'] ?? ''); $amt = $num($r['amount'] ?? 0);
  $paidCur = (string)($r['paid_currency'] ?? ''); $paidAmt = $num($r['paid_amount'] ?? 0);
  $recCur  = (string)($r['recieved_currency'] ?? ''); $recAmt = $num($r['recieved_amount'] ?? 0);
  $rate = $num($r['rate'] ?? 0);
  if ($jt === 'simple') { // مثل mastersoft: در تایپ ساده دو طرف از نوع ورودی ساخته می‌شود
    if ($type === 'credit') { $recCur = $cur; $recAmt = $amt; $paidCur = ''; $paidAmt = 0; }
    else                    { $paidCur = $cur; $paidAmt = $amt; $recCur = ''; $recAmt = 0; }
  } else {
    // ★ منطق نوع ورودی: طرفِ همان نوع، ورودی کاربر است و طرف دیگر خودکار از نرخ محاسبه می‌شود
    //   جمع  → رسید ورودی ، برد = رسید ×|÷ نرخ        بنام → برد ورودی ، رسید = برد ×|÷ نرخ
    $mult = ((string)($r['formula'] ?? 'multiply') !== 'divide');
    if ($type === 'credit') {   // جمع: رسید ورودی → برد محاسبه‌شده
      if ($paidAmt <= 0 && $recAmt > 0 && $rate > 0) $paidAmt = round($mult ? ($recAmt * $rate) : ($recAmt / $rate), 2);
    } else {                    // بنام: برد ورودی → رسید محاسبه‌شده
      if ($recAmt <= 0 && $paidAmt > 0 && $rate > 0) $recAmt = round($mult ? ($paidAmt * $rate) : ($paidAmt / $rate), 2);
    }
    if ($paidCur === '' || $paidAmt <= 0 || $recCur === '' || $recAmt <= 0) continue;
    if (strtoupper($paidCur) === strtoupper($recCur)) {
      http_response_code(400);
      echo json_encode(['ok'=>false,'error'=>'same-currency','message'=>'در ورودی تبادل، ارز برد و ارز رسید نباید یکسان باشد'], JSON_UNESCAPED_UNICODE);
      exit;
    }
    if ($type === 'credit') { $cur = $recCur;  $amt = $recAmt; }   // ارز/مبلغ اصلی = طرف جمع (روی مشتری)
    else                    { $cur = $paidCur; $amt = $paidAmt; }  // ارز/مبلغ اصلی = طرف بنام (روی مشتری)
  }
  if (empty($r['account_id']) || $cur === '' || $amt <= 0) continue;
  $formula = ((string)($r['formula'] ?? 'multiply') === 'divide') ? 'divide' : 'multiply';
  $st->execute([$r['date']??today(), $type, $r['account_id'], $jt, $cur, $amt, $rate, $formula, $paidCur, $paidAmt, $recCur, $recAmt, $r['description']??'', (int)($r['mashkok']??0), (int)($r['comm']??0), $by, date('Y-m-d H:i:s')]);
  $n++;
}
log_activity("Journal New: $n entries", 'Journal');
echo json_encode(['ok'=>true,'inserted'=>$n]);
