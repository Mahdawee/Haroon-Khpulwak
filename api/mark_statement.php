<?php
// تیک «ملاحظه شد» و رنگ ردیف استیتمنت
require_once __DIR__.'/../config.php';
api_require_write();
header('Content-Type: application/json; charset=utf-8');
$kind=$_POST['kind']??''; $id=(int)($_POST['id']??0); $cust=$_POST['customer']??'';
if(!in_array($kind,['opening','journal','trans','sent','rec','exchange','cheque'],true)||!$id){ echo json_encode(['ok'=>false]); exit; }
$seen=(int)($_POST['seen']??0); $color=$_POST['color']??'';
$cur=db()->prepare("SELECT seen,color FROM statement_marks WHERE kind=? AND ref_id=?");
$cur->execute([$kind,$id]); $ex=$cur->fetch(PDO::FETCH_ASSOC);
if($ex){
  if($color!=='') $ex['color']=$color; else $ex['seen']=$seen;
  db()->prepare("UPDATE statement_marks SET seen=?,color=?,customer_id=? WHERE kind=? AND ref_id=?")->execute([$ex['seen'],$ex['color'],$cust,$kind,$id]);
} else {
  db()->prepare("INSERT INTO statement_marks(kind,ref_id,customer_id,seen,color) VALUES(?,?,?,?,?)")->execute([$kind,$id,$cust,$seen,$color]);
}
echo json_encode(['ok'=>true]);
