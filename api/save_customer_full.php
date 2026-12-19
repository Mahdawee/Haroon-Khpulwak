<?php
require_once __DIR__.'/../config.php';
api_require_write();
$db=db();
$by = current_user()['name'] ?? '';
// uploads
$up=BASE_DIR.'/data/uploads';
if(!is_dir($up)) @mkdir($up,0777,true);
$files=[];
foreach(['upload_file','photo','tazkira_copy','sign_copy'] as $k){
  if(!empty($_FILES[$k]['tmp_name'])){
    $ext=pathinfo($_FILES[$k]['name']??'',PATHINFO_EXTENSION);
    $fn=$k.'_'.time().'_'.bin2hex(random_bytes(3)).($ext?'.'.$ext:'');
    if(@move_uploaded_file($_FILES[$k]['tmp_name'],$up.'/'.$fn)) $files[$k]='data/uploads/'.$fn;
  }
}
$editId = $_POST['id'] ?? '';
// موجودی‌های قبلی را قبل از هر تغییر (DELETE) نگه می‌داریم تا اگر عدد عوض نشده باشد،
// تاریخ ثبت قبلی حفظ شود (تاریخ فقط روزی جلو می‌رود که خودِ عدد نوشته/تغییر شده باشد)
$prevObs = [];
if ($editId !== '') {
  foreach ([true, false] as $withDate) {
    try {
      $sql = $withDate
        ? "SELECT currency,debit,credit,COALESCE(date,'') dt FROM opening_balances WHERE customer_id=? ORDER BY id"
        : "SELECT currency,debit,credit,'' dt FROM opening_balances WHERE customer_id=? ORDER BY id";
      $stp = $db->prepare($sql); $stp->execute([(string)$editId]);
      foreach ($stp->fetchAll(PDO::FETCH_ASSOC) as $b) {
        $prevObs[(string)$b['currency']] = ['debit'=>(float)$b['debit'],'credit'=>(float)$b['credit'],'date'=>(string)$b['dt']];
      }
      break;
    } catch (Throwable $t) {}
  }
}
if($editId!==''){
  // ویرایش — نمبر حساب هنگام ثبت، «همان نمبر» باقی می‌ماند و از فورم گرفته نمی‌شود.
  // (قبلاً مقدار account_no داخل code نوشته می‌شد و مثلاً '1000+' جای 118 می‌نشست و
  //  نمبر بعدی ۱۰۰۱ می‌شد — همان «یک واحد اضافه».)
  $prevRow = ['code'=>'','account_no'=>''];
  try {
    $stp = $db->prepare("SELECT code, account_no FROM customers WHERE id=?"); $stp->execute([(string)$editId]);
    $prevRow = $stp->fetch(PDO::FETCH_ASSOC) ?: $prevRow;
  } catch (Throwable $t) {}
  $storedCode = trim((string)($prevRow['code'] ?? ''));
  $storedAcco = trim((string)($prevRow['account_no'] ?? ''));
  $postedCode = trim((string)($_POST['account_no'] ?? ''));
  // اگر مشتری قدیمی نمبر نداشت، همان نمبر مسلسل داده می‌شود؛ وگرنه نمبر ثابت می‌ماند
  $code = $storedCode !== '' ? $storedCode : (customer_code_is_seq($postedCode) ? $postedCode : next_customer_code());
  $acco = $storedAcco !== '' ? $storedAcco : $code;
  $sets="firstname=?,lastname=?,phone=?,email=?,account_no=?,address=?,ctype=?,cust_username=?,self_access=?,code=?";
  $pv=[$_POST['firstname']??'',$_POST['lastname']??'',$_POST['phone']??'',$_POST['email']??'',$acco,$_POST['address']??'',$_POST['ctype']??'general',$_POST['cust_username']??'',$_POST['self_access']??'no',(string)$code];
  if(!empty($_POST['cust_password'])){ $sets.=",cust_password=?"; $pv[]=password_hash($_POST['cust_password'],PASSWORD_DEFAULT); }
  foreach($files as $k=>$v){ $sets.=",$k=?"; $pv[]=$v; }
  $pv[]=$editId;
  $db->prepare("UPDATE customers SET $sets WHERE id=?")->execute($pv);
  $db->prepare("DELETE FROM opening_balances WHERE customer_id=?")->execute([$editId]);
  $id=$editId;
  log_activity('Customer Update','Customer');
} else {
  $id='CUS-'.strtoupper(substr(md5(uniqid()),0,12));
  // نمبر حساب = مسلسل بعد از آخرین نمبر. فیلد فورم readonly و خودکار است؛ اگر صفحه کهنه
  // باشد و نمبر گرفته شده باشد، تازه‌ترین نمبر مسلسل گذاشته می‌شود (بدون پرش و بدون تکرار).
  $want = trim((string)($_POST['account_no'] ?? ''));
  $code = (customer_code_is_seq($want) && !customer_code_exists($want)) ? $want : next_customer_code();
  $db->prepare("INSERT INTO customers(id,code,firstname,lastname,phone,email,account_no,address,ctype,cust_username,cust_password,self_access,photo,tazkira_copy,sign_copy,upload_file,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
  ->execute([$id,(string)$code,$_POST['firstname']??'',$_POST['lastname']??'',$_POST['phone']??'',$_POST['email']??'',(string)$code,$_POST['address']??'',$_POST['ctype']??'general',$_POST['cust_username']??'',!empty($_POST['cust_password'])?password_hash($_POST['cust_password'],PASSWORD_DEFAULT):'',$_POST['self_access']??'no',$files['photo']??'',$files['tazkira_copy']??'',$files['sign_copy']??'',$files['upload_file']??'',$by,date('Y-m-d H:i:s')]);
  log_activity('Customer New full','Customer');
}
// موجودی قبلی همه ارزها (بنام یا جمع، هر کدام که پر باشد)
// تاریخ خودکار است و از فورم گرفته نمی‌شود:
//   • عدد تازه نوشته شده            → تاریخ امروز (روز ثبت عدد)
//   • عدد عوض شده                  → تاریخ امروز (روزِ تغییر عدد)
//   • عدد همان عدد قبلی است        → تاریخ ثبت قبلی همان ارز حفظ می‌شود
$today = date('Y-m-d');
$hasDateCol = false;
try { foreach ($db->query("PRAGMA table_info(opening_balances)")->fetchAll(PDO::FETCH_ASSOC) as $cc) { if (($cc['name'] ?? '') === 'date') { $hasDateCol = true; break; } } } catch (Throwable $t) {}
$sti = $hasDateCol
  ? $db->prepare("INSERT INTO opening_balances(customer_id,currency,debit,credit,date) VALUES(?,?,?,?,?)")
  : $db->prepare("INSERT INTO opening_balances(customer_id,currency,debit,credit) VALUES(?,?,?,?)");
$darr=$_POST['debit']??[]; $carr=$_POST['credit']??[];
foreach(array_unique(array_merge(array_keys($darr),array_keys($carr))) as $cur){
  $d=(float)($darr[$cur]??0); $c=(float)($carr[$cur]??0);
  if($d||$c){
    $dt = $today;   // پیش‌فرض: روز ثبت / روز تغییر عدد
    if (isset($prevObs[$cur]) && $prevObs[$cur]['date'] !== ''
        && $prevObs[$cur]['debit'] == $d && $prevObs[$cur]['credit'] == $c) {
      $dt = $prevObs[$cur]['date'];   // عدد عوض نشده → تاریخ قبلی
    }
    $hasDateCol ? $sti->execute([$id,$cur,$d,$c,$dt]) : $sti->execute([$id,$cur,$d,$c]);
  }
}
// ★ بعد از ثبت، صفحه بسته نمی‌شود:
//   ویرایش → همان صفحه ویرایش با پیام موفقیت
//   ثبت جدید → همان صفحه ثبت با فورم تازه (آماده ثبت مشتری بعدی) + پیام موفقیت
if ($editId !== '') {
  header('Location: ../index.php?page=customers_add&edit='.urlencode((string)$editId).'&saved=1');
} else {
  header('Location: ../index.php?page=customers_add&created=1&code='.urlencode((string)$code));
}
