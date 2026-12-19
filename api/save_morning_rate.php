<?php
require_once __DIR__.'/../config.php';
api_require_write();
$date=$_POST['date']??today(); $cur=$_POST['currency']??''; $rate=(float)($_POST['rate']??0);
if($cur!==''&&$rate>0){
  db()->prepare("INSERT INTO morning_rates(date,currency,rate,created_at) VALUES(?,?,?,?)")->execute([$date,$cur,$rate,date('Y-m-d H:i:s')]);
  db()->prepare("UPDATE currencies SET rate_to_usd=? WHERE code=?")->execute([$rate,$cur]);
  log_activity("Morning rate $cur=$rate",'Settings');
}
header('Location: ../index.php?page=morning_rates');
