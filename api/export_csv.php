<?php
// اکسپورت CSV لیست‌ها با فلتر فعلی (Excel هم بازش می‌کند)
require_once __DIR__.'/../config.php';
api_require_login();
require_once BASE_DIR.'/lib/balance.php';
$t = $_GET['t'] ?? 'sent';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$t.'-'.date('Ymd').'.csv"');
echo "\xEF\xBB\xBF";
$o=fopen('php://output','w');
$where=[]; $p=[];
$dateColumn=($t==='rec' && ($_GET['date_field']??'')==='execution')?'execution_date':'date';
foreach (['from'=>$dateColumn.'>=','to'=>$dateColumn.'<='] as $k=>$op) { if(!empty($_GET[$k])){ $where[]="$op?"; $p[]=$_GET[$k]; } }
$W=$where?" WHERE ".implode(' AND ',$where):'';

if($t==='sent'||$t==='rec'){
  $table=$t==='sent'?'sent_hawala':'rec_hawala';
  if(!empty($_GET['fstatus'])){ $where[]="status=?"; $p[]=$_GET['fstatus']; }
  if(!empty($_GET['currency'])){ $where[]="send_currency=?"; $p[]=$_GET['currency']; }
  if(!empty($_GET['account'])){ $where[]="(from_account=? OR to_account=?)"; $p[]=$_GET['account']; $p[]=$_GET['account']; }
  if(!empty($_GET['q'])){ $where[]="(sender LIKE ? OR receiver LIKE ? OR hawala_num LIKE ?)"; $p[]='%'.$_GET['q'].'%'; $p[]='%'.$_GET['q'].'%'; $p[]='%'.$_GET['q'].'%'; }
  $st=db()->prepare("SELECT * FROM $table".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC"); $st->execute($p);
  $header=['date','hawala_num','sender','receiver','send_currency','send_amount','rec_currency','rec_amount','rate','from','to','status'];
  if($t==='rec')$header[]='execution_date';
  fputcsv($o,$header, ',', '"', '');
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    $line=[$r['date'],$r['hawala_num'],$r['sender'],$r['receiver'],$r['send_currency'],$r['send_amount'],$r['rec_currency'],$r['rec_amount'],$r['rate'],account_label($r['from_account']),account_label($r['to_account']),$r['status']];
    if($t==='rec')$line[]=$r['execution_date']??'';
    fputcsv($o,$line, ',', '"', '');
  }
} elseif($t==='journal'){
  if(!empty($_GET['type'])){ $where[]="trans_type=?"; $p[]=$_GET['type']; }
  if(!empty($_GET['currency'])){ $where[]="currency=?"; $p[]=$_GET['currency']; }
  if(!empty($_GET['account'])){ $where[]="account_id=?"; $p[]=$_GET['account']; }
  if(!empty($_GET['q'])){ $where[]="description LIKE ?"; $p[]='%'.$_GET['q'].'%'; }
  $st=db()->prepare("SELECT * FROM journal_entries".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC"); $st->execute($p);
  fputcsv($o,['id','date','type','account','currency','debit','credit','description'], ',', '"', '');
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    fputcsv($o,[$r['id'],$r['date'],$r['trans_type'],account_label($r['account_id']),$r['currency'],$r['trans_type']==='debit'?$r['amount']:'',$r['trans_type']==='credit'?$r['amount']:'',$r['description']], ',', '"', '');
  }
} elseif($t==='transactions'){
  if(!empty($_GET['currency'])){ $where[]="currency=?"; $p[]=$_GET['currency']; }
  if(!empty($_GET['account'])){ $where[]="(from_account=? OR to_account=?)"; $p[]=$_GET['account']; $p[]=$_GET['account']; }
  if(!empty($_GET['q'])){ $where[]="(description LIKE ? OR trans_num LIKE ?)"; $p[]='%'.$_GET['q'].'%'; $p[]='%'.$_GET['q'].'%'; }
  $st=db()->prepare("SELECT * FROM transactions".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC"); $st->execute($p);
  fputcsv($o,['id','date','trans_num','currency','amount','from','to','status','description'], ',', '"', '');
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    fputcsv($o,[$r['id'],$r['date'],$r['trans_num'],$r['currency'],$r['amount'],account_label($r['from_account']),account_label($r['to_account']),$r['status']??'',$r['description']], ',', '"', '');
  }
} elseif($t==='exchange'){
  if(!empty($_GET['currency'])){ $where[]="(purchase_currency=? OR sale_currency=?)"; $p[]=$_GET['currency']; $p[]=$_GET['currency']; }
  if(!empty($_GET['q'])){ $where[]="(description LIKE ?)"; $p[]='%'.$_GET['q'].'%'; }
  $st=db()->prepare("SELECT * FROM exchanges".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC"); $st->execute($p);
  fputcsv($o,['id','date','type','rate','purchase_account','purchase_amount','purchase_currency','sale_account','sale_amount','sale_currency','daily_rate','profit_loss','description'], ',', '"', '');
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    fputcsv($o,[$r['id'],$r['date'],$r['ex_type'],$r['rate'],account_label($r['purchase_account']),$r['purchase_amount'],$r['purchase_currency'],account_label($r['sale_account']),$r['sale_amount'],$r['sale_currency'],$r['daily_rate']??'',$r['profit_loss']??'',$r['description']], ',', '"', '');
  }
} elseif($t==='customers'){
  $st=db()->query("SELECT code,firstname,lastname,phone,account_no,address,ctype FROM customers ORDER BY CAST(code AS INTEGER), code");
  fputcsv($o,['code','firstname','lastname','phone','account_no','address','type'], ',', '"', '');
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r) fputcsv($o,array_values($r), ',', '"', '');
} elseif($t==='expenses'){
  if(!empty($_GET['q'])){ $where[]="(title LIKE ? OR description LIKE ?)"; $p[]='%'.$_GET['q'].'%'; $p[]='%'.$_GET['q'].'%'; }
  $st=db()->prepare("SELECT * FROM expenses".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC"); $st->execute($p);
  fputcsv($o,['id','date','title','category','currency','amount','description'], ',', '"', '');
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    fputcsv($o,[$r['id'],$r['date'],$r['title'],$r['category'],$r['currency1'],$r['amount1'],$r['description']], ',', '"', '');
  }
} else { http_response_code(400); echo 'bad type'; }
