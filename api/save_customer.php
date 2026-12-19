<?php
require_once __DIR__.'/../config.php';
api_require_write();
header('Content-Type: application/json; charset=utf-8');
$db=db();
$id='CUS-'.strtoupper(substr(md5(uniqid()),0,12));
// نمبر حساب = عدد بعد از آخرین حساب موجود؛ نمبر تکراری مردود است (قانون duplicate سر جایش است)
$want=trim((string)($_POST['account_no'] ?? ($_POST['account'] ?? '')));
if ($want === '' || !customer_code_is_seq($want)) {
  $code = next_customer_code();      // خالی یا غیرعددی → نمبر مسلسل خودکار
} else {
  if (customer_code_exists($want)) {
    http_response_code(409);
    echo json_encode(['ok'=>false,'error'=>'duplicate','message'=>'این نمبر قبلاً ثبت شده است ('.$want.') — نمبر بعدی: '.next_customer_code()], JSON_UNESCAPED_UNICODE);
    exit;
  }
  $code = $want;
}
// نوعیت: فقط از ۵ نوع معتبر، پیش‌فرض general (مثل فرم کامل)
$ctype=(string)($_POST['ctype'] ?? 'general');
if(!array_key_exists($ctype, customer_types())) $ctype='general';
$db->prepare("INSERT INTO customers(id,code,firstname,lastname,phone,email,account_no,address,ctype,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?)")
->execute([$id,(string)$code,$_POST['firstname']??'',$_POST['lastname']??'',$_POST['phone']??'',$_POST['email']??'',(string)$code,$_POST['address']??'',$ctype,current_user()['name']??'',date('Y-m-d H:i:s')]);
log_activity('Customer New: '.($_POST['firstname']??''),'Customer');
echo json_encode(['ok'=>true,'customer'=>['id'=>$id,'code'=>(string)$code,'firstname'=>$_POST['firstname']??'','lastname'=>$_POST['lastname']??'','ctype'=>$ctype]]);
