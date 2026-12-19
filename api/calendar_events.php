<?php
// رویدادهای تقویم: تعداد ثبت‌ها به تفکیک روز
require_once __DIR__.'/../config.php';
api_require_login();
header('Content-Type: application/json; charset=utf-8');
$start=$_GET['start']??date('Y-m-01'); $end=$_GET['end']??date('Y-m-t');
$ev=[];
foreach(['journal_entries'=>'ژورنال','sent_hawala'=>'ارسالی','rec_hawala'=>'دریافتی','transactions'=>'انتقالات','exchanges'=>'تبادله'] as $t=>$n){
  $st=db()->prepare("SELECT date,COUNT(*) c FROM $t WHERE date>=? AND date<=? GROUP BY date");
  $st->execute([substr($start,0,10),substr($end,0,10)]);
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r) $ev[]=['title'=>$n.': '.$r['c'],'start'=>$r['date']];
}
echo json_encode($ev, JSON_UNESCAPED_UNICODE);
