<?php
require_once __DIR__.'/../config.php';
api_require_write(); // viewer ممنوع
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { header('Location: ../index.php?page=import'); exit; }
$type = $_POST['type'] ?? '';
$allowed = ['customers','journal','sent','rec','transactions'];
if (!in_array($type,$allowed) || empty($_FILES['csv']['tmp_name'])) { header('Location: ../index.php?page=import&errmsg='.urlencode('فایل نامعتبر')); exit; }

$db = db();
db_backup_precaution('pre-import'); // نسخهٔ احتیاطی خودکار پیش از درون‌ریزی
// currency map: code + fa names
$curMap = [];
foreach ($db->query("SELECT code,name_fa FROM currencies")->fetchAll(PDO::FETCH_ASSOC) as $c) {
  $curMap[strtoupper($c['code'])] = $c['code'];
  $curMap[$c['name_fa']] = $c['code'];
}
function norm_cur($v, $map) {
  $v = trim((string)$v);
  if (isset($map[strtoupper($v)])) return $map[strtoupper($v)];
  return $map[$v] ?? $v;
}
function resolve_account($v) {
  $v = trim((string)$v);
  if ($v === '') return '';
  $db = db();
  $st = $db->prepare("SELECT id FROM customers WHERE id=? OR code=? LIMIT 1");
  $st->execute([$v,$v]);
  $r = $st->fetch(PDO::FETCH_ASSOC);
  return $r ? $r['id'] : '';
}

$f = fopen($_FILES['csv']['tmp_name'],'r');
if (!$f) { header('Location: ../index.php?page=import&errmsg='.urlencode('فایل باز نشد')); exit; }
// strip BOM
$bom = fread($f,3);
if ($bom !== "\xEF\xBB\xBF") rewind($f);
$header = fgetcsv($f);
if (!$header) { header('Location: ../index.php?page=import&errmsg='.urlencode('فایل خالی است')); exit; }
$header = array_map(fn($h)=>trim($h), $header);
$col = array_flip($header);
$g = fn($row,$k)=>trim($row[$col[$k]] ?? '');
$ok=0; $err=0; $errMsg='';

while (($row = fgetcsv($f)) !== false) {
  if (count(array_filter($row,fn($x)=>trim((string)$x)!==''))===0) continue;
  try {
    if ($type==='customers') {
      $id='CUS-'.strtoupper(substr(md5(uniqid((string)$ok,true)),0,12));
      $code = free_customer_code((string)$g($row,'code'));
      $ct = $g($row,'ctype') ?: 'general';
      if ($ct === 'sarafi') $ct = 'shop';
      if ($ct === 'temp') $ct = 'general';
      if (!in_array($ct, ['general','shop','rep','bank','project'], true)) $ct = 'general';
      $db->prepare("INSERT INTO customers(id,code,firstname,lastname,phone,email,account_no,address,ctype,created_at) VALUES(?,?,?,?,?,?,?,?,?,?)")
        ->execute([$id,$code,$g($row,'firstname'),$g($row,'lastname'),$g($row,'phone'),$g($row,'email'),$g($row,'account_no')?:$code,$g($row,'address'),$ct,date('Y-m-d H:i:s')]);
      if ($g($row,'currency')!=='' && ($g($row,'debit')!=='' || $g($row,'credit')!=='')) {
        // تاریخ موجودی قبلی از فایل (اگر ستون date/opening_date باشد) — همان تاریخی که در استیتمنت می‌آید
        $obDate = trim((string)($g($row,'opening_date') ?: $g($row,'date')));
        $hasDt = false;
        try { foreach ($db->query("PRAGMA table_info(opening_balances)")->fetchAll(PDO::FETCH_ASSOC) as $cc) { if (($cc['name'] ?? '') === 'date') { $hasDt = true; break; } } } catch (Throwable $t) {}
        if ($hasDt) $db->prepare("INSERT INTO opening_balances(customer_id,currency,debit,credit,date) VALUES(?,?,?,?,?)")
          ->execute([$id, norm_cur($g($row,'currency'),$curMap), (float)$g($row,'debit'), (float)$g($row,'credit'), $obDate]);
        else $db->prepare("INSERT INTO opening_balances(customer_id,currency,debit,credit) VALUES(?,?,?,?)")
          ->execute([$id, norm_cur($g($row,'currency'),$curMap), (float)$g($row,'debit'), (float)$g($row,'credit')]);
      }
      $ok++;
    } elseif ($type==='journal') {
      $tt = $g($row,'trans_type');
      $tt = in_array($tt,['بنام','debit','بده']) ? 'debit' : 'credit';
      $acc = resolve_account($g($row,'account'));
      $cur = norm_cur($g($row,'currency'),$curMap);
      $amt = (float)$g($row,'amount');
      if (!$acc || !$cur || !$amt) throw new Exception('account/currency/amount');
      $db->prepare("INSERT INTO journal_entries(date,trans_type,account_id,currency,amount,description,mashkok,comm,created_at) VALUES(?,?,?,?,?,?,?,?,?)")
        ->execute([$g($row,'date')?:today(),$tt,$acc,$cur,$amt,$g($row,'description'),(int)$g($row,'mashkok'),(int)$g($row,'comm'),date('Y-m-d H:i:s')]);
      $ok++;
    } elseif ($type==='sent' || $type==='rec') {
      $tbl = $type==='sent'?'sent_hawala':'rec_hawala';
      $sc = norm_cur($g($row,'send_currency'),$curMap);
      $sa = (float)$g($row,'send_amount');
      if (!$sc || !$sa) throw new Exception('send_currency/send_amount');
      $rc = $g($row,'rec_currency')!=='' ? norm_cur($g($row,'rec_currency'),$curMap) : $sc;
      $ra = $g($row,'rec_amount')!=='' ? (float)$g($row,'rec_amount') : $sa;
      $stt = $g($row,'status')!=='' ? $g($row,'status') : 'pending';
      if ($type==='sent')
        $db->prepare("INSERT INTO sent_hawala(date,hawala_num,hawala_is_rate,sent_type,send_currency,send_amount,rec_currency,rec_amount,rate,formula,from_account,to_account,sender,receiver,province,description,dr_comm_cur,dr_comm,cr_comm_cur,cr_comm,status,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
          ->execute([$g($row,'date')?:today(),$g($row,'hawala_num'),$g($row,'hawala_is_rate')?:'simple',$g($row,'sent_type')?:'sent_hawala_cash',$sc,$sa,$rc,$ra,(float)$g($row,'rate'),$g($row,'formula')?:'multiply',resolve_account($g($row,'from')),resolve_account($g($row,'to')),$g($row,'sender'),$g($row,'receiver'),$g($row,'province'),$g($row,'description'),'',
0,'',0,$stt,date('Y-m-d H:i:s')]);
      else
        $db->prepare("INSERT INTO rec_hawala(date,hawala_num,hawala_is_rate,rec_type,send_currency,send_amount,rec_currency,rec_amount,rate,formula,from_account,to_account,sender,receiver,province,description,dr_comm_cur,dr_comm,cr_comm_cur,cr_comm,status,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
          ->execute([$g($row,'date')?:today(),$g($row,'hawala_num'),$g($row,'hawala_is_rate')?:'simple',$g($row,'rec_type')?:'rec_hawala_without_account',$sc,$sa,$rc,$ra,(float)$g($row,'rate'),$g($row,'formula')?:'multiply',resolve_account($g($row,'from')),resolve_account($g($row,'to')),$g($row,'sender'),$g($row,'receiver'),$g($row,'province'),$g($row,'description'),'',0,'',0,$stt,date('Y-m-d H:i:s')]);
      $ok++;
    } elseif ($type==='transactions') {
      $cur = norm_cur($g($row,'currency'),$curMap);
      $amt = (float)$g($row,'amount');
      if (!$cur || !$amt) throw new Exception('currency/amount');
      $db->prepare("INSERT INTO transactions(date,trans_num,currency,amount,from_account,to_account,from_comm,to_comm,description,mashkok,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?)")
        ->execute([$g($row,'date')?:today(),$g($row,'trans_num'),$cur,$amt,resolve_account($g($row,'from')),resolve_account($g($row,'to')),(float)$g($row,'from_comm'),(float)$g($row,'to_comm'),$g($row,'description'),0,date('Y-m-d H:i:s')]);
      $ok++;
    }
  } catch (Throwable $t) { $err++; if($err<=3) $errMsg=$t->getMessage(); }
}
fclose($f);
log_activity("Import $type: $ok ok, $err errors",'Import');
header('Location: ../index.php?page=import&imported='.$ok.'&errors='.$err.($errMsg?'&errmsg='.urlencode($errMsg):''));
