<?php
declare(strict_types=1);
require_once __DIR__.'/rec_documents.php';

function rec_execution_version(array $r): string {
  $snapshot=[];
  foreach (['id','date','hawala_num','status','rec_type','from_account','to_account','sender','receiver','send_currency','send_amount','rec_currency','rec_amount','rate','formula','execution_date','execution_record_id','execution_generation'] as $key) $snapshot[$key]=(string)($r[$key]??'');
  return hash('sha256',json_encode($snapshot,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
}
function rec_valid_date(string $date): bool {
  return preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date)===1 && checkdate((int)substr($date,5,2),(int)substr($date,8,2),(int)substr($date,0,4));
}
function rec_execution_input(PDO $db, array $data, array $r): array {
  $out=[];
  foreach (['recipient_name'=>150,'phone'=>40,'tazkira'=>100,'father_name'=>150,'address'=>500,'notes'=>1500,'execution_date'=>10,'mode'=>10,'to_account'=>150,'version'=>64,'confirmed'=>1] as $key=>$max) {
    $value=$data[$key]??'';
    if (!is_string($value) || strlen($value)>$max*4 || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/',$value)) throw new InvalidArgumentException('اطلاعات فورم نامعتبر یا بیش از حد طولانی است.');
    // Bound bytes before scanning; count Unicode characters, not UTF-8 bytes.
    // Invalid encoding must never become a blank identity or a phone-parser 500.
    // Multipart turns one textarea newline into CRLF; count that pair once.
    $length=preg_match_all('/\r\n|./us',$value);
    if ($length===false || $length>$max) throw new InvalidArgumentException('اطلاعات فورم نامعتبر یا بیش از حد طولانی است.');
    $out[$key]=trim($value);
  }
  if ($out['recipient_name']==='' || $out['phone']==='' || $out['tazkira']==='') throw new InvalidArgumentException('نام، تلفون و نمبر تذکره تحویل‌گیرنده اجباری است.');
  $out['phone']=strtr($out['phone'],array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),str_split('01234567890123456789')));
  $phone=preg_replace('/[\s()\-]+/u','',$out['phone']);
  if (!preg_match('/^\+?[0-9]{7,15}$/D',$phone)) throw new InvalidArgumentException('شماره تلفون معتبر با ۷ تا ۱۵ رقم وارد کنید.');
  $out['phone']=$phone;
  if (!rec_valid_date($out['execution_date']) || $out['execution_date']>date('Y-m-d') || (rec_valid_date((string)$r['date']) && $out['execution_date']<$r['date'])) throw new InvalidArgumentException('تاریخ اجرا باید معتبر، از تاریخ ثبت به بعد و حداکثر امروز باشد.');
  if ($out['confirmed']!=='1') throw new InvalidArgumentException('تأیید مشخصات و اجرای حواله ضروری است.');
  if (!hash_equals(rec_execution_version($r),$out['version'])) throw new DomainException('حواله پس از بازشدن فورم تغییر کرده است؛ صفحه را تازه و دوباره بررسی کنید.');
  if (!in_array($out['mode'],['cash','account'],true)) throw new InvalidArgumentException('نوع اجرای نقد یا ازحساب را انتخاب کنید.');
  if ($out['mode']==='cash') {
    $out['to_account']=(string)$db->query("SELECT id FROM customers WHERE code='1' LIMIT 1")->fetchColumn();
  }
  $st=$db->prepare('SELECT code FROM customers WHERE id=?');$st->execute([$out['to_account']]);$code=$st->fetchColumn();
  $existingCompanyAccount=$r['status']==='done' && $r['rec_type']==='rec_hawala_with_account' && $out['to_account']===(string)$r['to_account'];
  if ($out['to_account']==='' || $code===false || ($out['mode']==='account' && (string)$code==='1' && !$existingCompanyAccount)) throw new InvalidArgumentException('حساب مقصد معتبر انتخاب کنید. برای شرکت، اجرای نقد را انتخاب کنید.');
  if ($out['to_account']===(string)$r['from_account']) throw new InvalidArgumentException('نمایندگی و حساب مقصد نباید یکی باشد.');
  return $out;
}
/** Single detailed execution only. The existing checkbox/bulk pass route is unchanged. */
function execute_pending_rec(PDO $db, int $id, array $data, array $files, string $by): int {
  $db->exec('BEGIN IMMEDIATE');
  try {
    $st=$db->prepare('SELECT * FROM rec_hawala WHERE id=?');$st->execute([$id]);$r=$st->fetch(PDO::FETCH_ASSOC);
    if (!$r) throw new OutOfBoundsException('حواله یافت نشد.');
    if (($r['status']??'')!=='pending') throw new DomainException('این حواله دیگر نااجرا نیست؛ لیست را تازه کنید.');
    $v=rec_execution_input($db,$data,$r);$now=date('Y-m-d H:i:s');
    $type=$v['mode']==='cash'?'rec_hawala_without_account':'rec_hawala_with_account';
    $st=$db->prepare("UPDATE rec_hawala SET status='done',to_account=?,rec_type=?,execution_date=?,executed_at=? WHERE id=? AND status='pending'");
    $st->execute([$v['to_account'],$type,$v['execution_date'],$now,$id]);
    if ($st->rowCount()!==1) throw new DomainException('وضعیت حواله تغییر کرده است.');
    $st=$db->prepare('INSERT INTO rec_executions(hawala_id,execution_date,mode,to_account,recipient_name,phone,tazkira,father_name,address,notes,snapshot,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $st->execute([$id,$v['execution_date'],$v['mode'],$v['to_account'],$v['recipient_name'],$v['phone'],$v['tazkira'],$v['father_name'],$v['address'],$v['notes'],json_encode($r,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$by,$now]);
    $executionId=(int)$db->lastInsertId();
    $db->prepare('UPDATE rec_hawala SET execution_record_id=? WHERE id=?')->execute([$executionId,$id]);
    $total=0;
    foreach ($files as $file) {
      $file=rec_document_data($file['kind'],$file['content']);$total+=$file['size'];
      if ($total>10*1024*1024) throw new InvalidArgumentException('مجموع اسناد حداکثر ۱۰ مگابایت است.');
      $st=$db->prepare('INSERT INTO rec_execution_files(execution_id,kind,mime,size,sha256,content) VALUES(?,?,?,?,?,?)');
      foreach ([$executionId,$file['kind'],$file['mime'],$file['size'],$file['sha256']] as $i=>$value) $st->bindValue($i+1,$value);
      $st->bindValue(6,$file['content'],PDO::PARAM_LOB);$st->execute();
    }
    $st=$db->prepare('INSERT INTO hawala_status_log(htype,hid,hnum,agent_id,to_account,currency,amount,to_currency,to_amount,old_status,new_status,note,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $st->execute(['rec',$id,$r['hawala_num'],$r['from_account'],$v['to_account'],$r['send_currency'],$r['send_amount'],$r['send_currency'],$r['send_amount'],'pending','done','اجرای حواله '.$r['hawala_num'],$by,$now]);
    $db->exec('COMMIT');return $executionId;
  } catch (Throwable $e) {$db->exec('ROLLBACK');throw $e;}
}

/** Active document is explicit: an earlier cancelled execution must not populate a new bulk pass. */
function rec_active_execution(PDO $db, array $r): ?array {
  $s=$db->prepare('SELECT * FROM rec_executions WHERE id=? AND hawala_id=?');
  $s->execute([(int)($r['execution_record_id']??0),(int)$r['id']]);
  return $s->fetch(PDO::FETCH_ASSOC)?:null;
}
/** Revise an already executed receipt, without pending->done or a second cash payment. */
function update_rec_execution(PDO $db,int $id,array $data,array $files,string $by): int {
  $db->exec('BEGIN IMMEDIATE');
  try {
    $s=$db->prepare('SELECT * FROM rec_hawala WHERE id=?');$s->execute([$id]);$r=$s->fetch(PDO::FETCH_ASSOC);
    if(!$r)throw new OutOfBoundsException('حواله یافت نشد.');
    if($r['status']!=='done')throw new DomainException('فقط مشخصات حوالهٔ اجراشده قابل ویرایش است؛ صفحه را تازه کنید.');
    $v=rec_execution_input($db,$data,$r);$previous=rec_active_execution($db,$r);$now=date('Y-m-d H:i:s');
    $type=$v['mode']==='cash'?'rec_hawala_without_account':'rec_hawala_with_account';
    $s=$db->prepare('INSERT INTO rec_executions(hawala_id,execution_date,mode,to_account,recipient_name,phone,tazkira,father_name,address,notes,snapshot,created_by,created_at,event,previous_id) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $s->execute([$id,$v['execution_date'],$v['mode'],$v['to_account'],$v['recipient_name'],$v['phone'],$v['tazkira'],$v['father_name'],$v['address'],$v['notes'],json_encode($r,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$by,$now,'edit',(int)($previous['id']??0)]);
    $revision=(int)$db->lastInsertId();
    // Keep existing attachments unless a new upload replaces that slot. Old revisions are immutable.
    $kinds=[];$validated=[];
    foreach($files as $file){$doc=rec_document_data($file['kind'],$file['content']);$validated[]=$doc;$kinds[]=$doc['kind'];}
    if($previous){
      $sql='INSERT INTO rec_execution_files(execution_id,kind,mime,size,sha256,content) SELECT ?,kind,mime,size,sha256,content FROM rec_execution_files WHERE execution_id=?';
      $params=[$revision,$previous['id']];
      if($kinds){$sql.=' AND kind NOT IN ('.implode(',',array_fill(0,count($kinds),'?')).')';$params=array_merge($params,$kinds);}
      $db->prepare($sql)->execute($params);
    }
    foreach($validated as $doc){
      $s=$db->prepare('INSERT INTO rec_execution_files(execution_id,kind,mime,size,sha256,content) VALUES(?,?,?,?,?,?)');
      foreach([$revision,$doc['kind'],$doc['mime'],$doc['size'],$doc['sha256']] as $i=>$value)$s->bindValue($i+1,$value);
      $s->bindValue(6,$doc['content'],PDO::PARAM_LOB);$s->execute();
    }
    $s=$db->prepare('SELECT COALESCE(SUM(size),0) FROM rec_execution_files WHERE execution_id=?');$s->execute([$revision]);
    if((int)$s->fetchColumn()>10*1024*1024)throw new InvalidArgumentException('مجموع اسناد نگه‌داری‌شده و جدید حداکثر ۱۰ مگابایت است.');
    $db->prepare("UPDATE rec_hawala SET execution_date=?,rec_type=?,to_account=?,execution_record_id=? WHERE id=? AND status='done'")->execute([$v['execution_date'],$type,$v['to_account'],$revision,$id]);
    $s=$db->prepare('INSERT INTO hawala_status_log(htype,hid,hnum,agent_id,to_account,currency,amount,to_currency,to_amount,old_status,new_status,note,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $s->execute(['rec',$id,$r['hawala_num'],$r['from_account'],$v['to_account'],$r['send_currency'],$r['send_amount'],$r['send_currency'],$r['send_amount'],'done','done','ویرایش مشخصات اجرای حواله '.$r['hawala_num'],$by,$now]);
    $db->exec('COMMIT');return $revision;
  }catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}
}
