<?php
require_once __DIR__.'/../config.php';
api_require_admin();
$code=strtoupper(trim($_POST['code']??''));
$name=trim($_POST['name_fa']??'');
$rate=(float)($_POST['rate']??1);
// فلگ «بالاتر از ارز‌محور» — formula فقط برای سازگاری آرشیو از آن مشتق می‌شود
$hi = (int)!!($_POST['is_higher'] ?? 0);
$formula = $hi ? 'multiply' : 'divide';
if($code!==''&&$name!==''){
  $max=(int)db()->query("SELECT COALESCE(MAX(sort_order),0) FROM currencies")->fetchColumn();
  $st=db()->prepare("INSERT OR IGNORE INTO currencies(code,name_fa,rate_to_usd,formula,is_higher,sort_order) VALUES(?,?,?,?,?,?)");
  $st->execute([$code,$name,$rate,$formula,$hi,$max+10]);
  log_activity('Currency New: '.$code,'Settings');
}
header('Location: ../index.php?page=currencies');
