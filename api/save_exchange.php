<?php
require_once __DIR__.'/../config.php';
api_require_write();
require_once BASE_DIR.'/lib/balance.php';
require_once BASE_DIR.'/lib/exchange.php';
header('Content-Type: application/json; charset=utf-8');
$db=db();
$by = current_user()['name'] ?? '';

// سند (doc upload)
$doc='';
if(!empty($_FILES['doc']['tmp_name'])){
  $up=BASE_DIR.'/data/uploads';
  if(!is_dir($up)) @mkdir($up,0777,true);
  $ext=pathinfo($_FILES['doc']['name']??'',PATHINFO_EXTENSION);
  $fn='ex_'.time().'_'.bin2hex(random_bytes(4)).($ext?'.'.$ext:'');
  if(@move_uploaded_file($_FILES['doc']['tmp_name'],$up.'/'.$fn)) $doc='data/uploads/'.$fn;
}

$editId = (int)($_POST['id'] ?? 0);
$redirect = !empty($_POST['redirect']);

// ---- حساب‌ها اول با قاعدهٔ همان حالت نرمال می‌شوند، بعد اعتبارسنجی ----
// (ردیف‌های قدیمی که مشتری روی سمت قفل ذخیره شده‌اند، همین‌جا ترمیم می‌شوند؛
//  سمت شرکت = حساب شرکت، و طرف مشتری هرگز پاک نمی‌شود — مثل UI پاپ‌آپ/صفحهٔ ویرایش)
[$__pacc, $__sacc] = ex_normalize_accounts(
  (string)($_POST['ex_type'] ?? 'cash_exchange'),
  (string)($_POST['sale_purchase'] ?? 'purchase'),
  (string)($_POST['purchase_account'] ?? ''),
  (string)($_POST['sale_account'] ?? '')
);
$_POST['purchase_account'] = $__pacc;
$_POST['sale_account']     = $__sacc;

// ---- اعتبارسنجی: همان قوانین mastersoft (ارز یکسان، مشتری‌به‌مشتری، ازحساب) ----
$err = ex_validate($_POST);
if ($err !== null) {
  if ($redirect) { header('Location: ../index.php?page=exchange_edit&id='.$editId.'&err='.urlencode($err)); exit; }
  http_response_code(400);
  echo json_encode(['ok'=>false,'error'=>'invalid','message'=>$err], JSON_UNESCAPED_UNICODE);
  exit;
}

// ---- محاسبه کامل: نرخ بازار، مبلغ سمت مقابل، مفاد/نقص + وضعیت ----
$e = ex_prepare($_POST);

// سند فقط اگر آپلود شده باشد (در ویرایش، سند قبلی حفظ می‌شود)
if ($doc === '' && $editId > 0) {
  try {
    $st=$db->prepare("SELECT doc FROM exchanges WHERE id=?"); $st->execute([$editId]);
    $doc=(string)($st->fetchColumn() ?: '');
  } catch (Throwable $t) { $doc=''; }
}

if ($editId > 0) {
  // ویرایش — همان ردیف، بدون ساخت ردیف تکراری
  $st=$db->prepare("UPDATE exchanges SET date=?,ex_type=?,sale_purchase=?,purchase_currency=?,purchase_amount=?,sale_currency=?,sale_amount=?,rate=?,formula=?,purchase_account=?,sale_account=?,description=?,profit_loss=?,daily_rate=?,rate_field_default=?,sale_amount_default=?,profit_status=?,calculation_input=?,debit_type=?,lilam=?,doc=?,created_by=? WHERE id=?");
  $st->execute([$e['date'],$e['ex_type'],$e['sale_purchase'],$e['purchase_currency'],$e['purchase_amount'],
    $e['sale_currency'],$e['sale_amount'],$e['rate'],$e['formula'],$e['purchase_account'],$e['sale_account'],
    $e['description'],$e['profit_loss'],$e['daily_rate'],$e['rate_field_default'],$e['sale_amount_default'],
    $e['profit_status'],$e['calculation_input'],$e['debit_type'],$e['lilam'],$doc,$by,$editId]);
  log_activity('Exchange Edit #'.$editId,'Exchange');
  if ($redirect) { header('Location: ../index.php?page=exchange&updated='.$editId); exit; }
  echo json_encode(['ok'=>true,'id'=>$editId,'mode'=>'edit','profit_loss'=>$e['profit_loss'],'profit_status'=>$e['profit_status']], JSON_UNESCAPED_UNICODE);
  exit;
}

$db->prepare("INSERT INTO exchanges(date,ex_type,sale_purchase,purchase_currency,purchase_amount,sale_currency,sale_amount,rate,formula,purchase_account,sale_account,description,profit_loss,daily_rate,rate_field_default,sale_amount_default,profit_status,calculation_input,debit_type,lilam,doc,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
->execute([$e['date'],$e['ex_type'],$e['sale_purchase'],$e['purchase_currency'],$e['purchase_amount'],
  $e['sale_currency'],$e['sale_amount'],$e['rate'],$e['formula'],$e['purchase_account'],$e['sale_account'],
  $e['description'],$e['profit_loss'],$e['daily_rate'],$e['rate_field_default'],$e['sale_amount_default'],
  $e['profit_status'],$e['calculation_input'],$e['debit_type'],$e['lilam'],$doc,$by,date('Y-m-d H:i:s')]);

$newId = (int)$db->lastInsertId();
log_activity('Exchange New','Exchange');
if ($redirect) { header('Location: ../index.php?page=exchange&saved='.$newId); exit; }
echo json_encode(['ok'=>true,'id'=>$newId,'mode'=>'new','profit_loss'=>$e['profit_loss'],'profit_status'=>$e['profit_status']], JSON_UNESCAPED_UNICODE);
