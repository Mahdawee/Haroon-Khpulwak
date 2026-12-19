<?php
// ذخیره جدول‌های ساده تنظیمات: channels / branches / partners / agents
require_once __DIR__.'/../config.php';
api_require_write();
$map=[
 'channels'=>['name'],
 'branches'=>['name','phone','address'],
 'partners'=>['name','phone','share'],
 'agents'=>['name','phone','commission'],
];
$t=$_POST['t']??'';
if(!isset($map[$t])){ header('Location: ../index.php?page=settings'); exit; }
$cols=$map[$t]; $vals=[];
foreach($cols as $c) $vals[]=$_POST[$c]??'';
if(trim($vals[0])!==''){
  db()->prepare("INSERT INTO $t(".implode(',',$cols).") VALUES(".implode(',',array_fill(0,count($cols),'?')).")")->execute($vals);
  log_activity("New $t: ".$vals[0],'Settings');
}
$back=['channels'=>'channels','branches'=>'branches','partners'=>'partners','agents'=>'agents'][$t];
header('Location: ../index.php?page='.$back);
