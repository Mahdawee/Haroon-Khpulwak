<?php
// ورودی روزنامچه (رسید/برد): بارگذاری + به روز رسانی — عیناً مثل mastersoft journal/update
// GET  api/journal_entry.php?id=12           → ردیف برای صفحه ویرایش
// POST api/journal_entry.php (id + فیلدها)   → به روز رسانی؛ با redirect=1 به لیست برمی‌گردد
require_once __DIR__.'/../config.php';
require_once BASE_DIR.'/lib/balance.php';
api_require_login();
header('Content-Type: application/json; charset=utf-8');
$db = db();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$in = [];
if ($method === 'POST') {
  $raw = file_get_contents('php://input');
  if ($raw !== '' && $raw !== false) { $j = json_decode($raw, true); if (is_array($j)) $in = $j; }
  if (!$in) $in = $_POST;
}
$id = (int)($in['id'] ?? ($_GET['id'] ?? 0));

// ---------- بارگذاری یک ردیف ----------
if ($method === 'GET') {
  $st = $db->prepare("SELECT * FROM journal_entries WHERE id=?");
  $st->execute([$id]);
  $r = $st->fetch(PDO::FETCH_ASSOC);
  if (!$r) { http_response_code(404); echo json_encode(['ok'=>false,'error'=>'not found'], JSON_UNESCAPED_UNICODE); exit; }
  echo json_encode(['ok'=>true,'row'=>$r], JSON_UNESCAPED_UNICODE); exit;
}

api_require_write();

// ---------- به روز رسانی ----------
$st = $db->prepare("SELECT * FROM journal_entries WHERE id=?");
$st->execute([$id]);
$old = $st->fetch(PDO::FETCH_ASSOC);
if (!$old) { http_response_code(404); echo json_encode(['ok'=>false,'error'=>t('یافت نشد')], JSON_UNESCAPED_UNICODE); exit; }

$date  = trim((string)($in['date'] ?? $old['date']));
$type  = (string)($in['trans_type'] ?? $old['trans_type']);
$acc   = trim((string)($in['account_id'] ?? $old['account_id']));
$jtype = (string)($in['journal_type'] ?? ($old['journal_type'] ?? 'simple'));
$desc  = trim((string)($in['description'] ?? ''));
$mash  = !empty($in['mashkok']) ? 1 : 0;
$comm  = !empty($in['comm']) ? 1 : 0;
$num = function ($v) { return (float)str_replace(',', '', (string)$v); };

$err = [];
if ($date === '')                 $err[] = t('تاریخ');
if (!in_array($type, ['debit','credit'], true)) $err[] = t('نوع ورودی');
if ($acc === '')                  $err[] = t('حساب');
if (!in_array($jtype, ['simple','exchange'], true)) $jtype = 'simple';

$currency = ''; $amount = 0.0; $rate = 0.0;
$paidCur = ''; $paidAmt = 0.0; $recCur = ''; $recAmt = 0.0;

if ($jtype === 'simple') {
  $currency = (string)($in['currency'] ?? ''); $amount = $num($in['amount'] ?? 0);
  if ($currency === '') $err[] = t('واحد پول');
  if ($amount <= 0)     $err[] = t('مبلغ');
  // مثل mastersoft: در تایپ ساده، ارز/مبلغ برد و رسید از نوع ورودی ساخته می‌شود
  if ($type === 'credit') { $recCur = $currency; $recAmt = $amount; }
  else                    { $paidCur = $currency; $paidAmt = $amount; }
} else {
  $rate     = $num($in['rate'] ?? 0);
  $paidCur  = (string)($in['paid_currency'] ?? '');
  $paidAmt  = $num($in['paid_amount'] ?? 0);
  $recCur   = (string)($in['recieved_currency'] ?? '');
  $recAmt   = $num($in['recieved_amount'] ?? 0);
  // طرفِ نوع ورودی ورودی کاربر است؛ طرف دیگر از نرخ ساخته می‌شود (اگر خالی آمده باشد)
  $mult = ((string)($in['formula'] ?? 'multiply') !== 'divide');
  if ($type === 'credit') {   // جمع: رسید ورودی → برد محاسبه‌شده
    if ($paidAmt <= 0 && $recAmt > 0 && $rate > 0) $paidAmt = round($mult ? ($recAmt * $rate) : ($recAmt / $rate), 2);
  } else {                    // بنام: برد ورودی → رسید محاسبه‌شده
    if ($recAmt <= 0 && $paidAmt > 0 && $rate > 0) $recAmt = round($mult ? ($paidAmt * $rate) : ($paidAmt / $rate), 2);
  }
  if ($paidCur === '' || $paidAmt <= 0) { $err[] = t('ارز برد'); }
  if ($recCur === ''  || $recAmt  <= 0) { $err[] = t('ارز رسید'); }
  if ($rate < 0) $err[] = t('نرخ');
  // ارز/مبلغ اصلی = طرف مطابق نوع ورودی (همان طرفی که روی حساب انتخابی می‌نشیند)
  if ($type === 'credit') { $currency = $recCur;  $amount = $recAmt; }
  else                    { $currency = $paidCur; $amount = $paidAmt; }
}
if ($err) { http_response_code(422); echo json_encode(['ok'=>false,'error'=>implode(' ، ',array_unique($err))], JSON_UNESCAPED_UNICODE); exit; }

$formula = ((string)($in['formula'] ?? 'multiply') === 'divide') ? 'divide' : 'multiply';
$db->prepare("UPDATE journal_entries SET date=?, trans_type=?, account_id=?, journal_type=?, currency=?, amount=?, rate=?, formula=?, paid_currency=?, paid_amount=?, recieved_currency=?, recieved_amount=?, description=?, mashkok=?, comm=? WHERE id=?")
   ->execute([$date,$type,$acc,$jtype,$currency,$amount,$rate,$formula,$paidCur,$paidAmt,$recCur,$recAmt,$desc,$mash,$comm,$id]);

if (function_exists('log_activity')) {
  try { log_activity('Journal Update', '#'.$id.' — '.$type.' '.$currency.' '.$amount); } catch (Throwable $t) {}
}
if (!empty($in['redirect'])) { header('Location: ../index.php?page=journal&updated='.$id); exit; }
echo json_encode(['ok'=>true,'id'=>$id,'message'=>t('اطلاعات ورودی با موفقیت به روز شد.')], JSON_UNESCAPED_UNICODE);
