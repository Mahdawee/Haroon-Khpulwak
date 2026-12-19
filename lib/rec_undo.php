<?php
require_once __DIR__.'/rec_execution.php';

function rec_undo_origin_exists(PDO $db,array $origin):bool {
  if($origin['to_account']==='')return true;
  $s=$db->prepare('SELECT 1 FROM customers WHERE id=?');$s->execute([$origin['to_account']]);return $s->fetchColumn()!==false;
}

/** New executions capture this before status changes, without changing bulk pass. */
function rec_execution_origin(PDO $db,array $r): ?array {
  $s=$db->prepare('SELECT rec_type,to_account FROM rec_execution_origin WHERE hawala_id=?');$s->execute([$r['id']]);
  if($origin=$s->fetch(PDO::FETCH_ASSOC))return rec_undo_origin_exists($db,$origin)?$origin:null;
  // Upgrade compatibility: follow only the active revision chain, never a prior cycle.
  $entry=rec_active_execution($db,$r);$seen=[];
  while($entry && !isset($seen[$entry['id']])){
    $seen[$entry['id']]=true;
    if(($entry['event']??'execute')==='execute'){
      $old=json_decode($entry['snapshot'],true);
      if(is_array($old) && ($old['status']??'')==='pending' && in_array($old['rec_type']??'',['rec_hawala_without_account','rec_hawala_with_account'],true))
        { $origin=['rec_type'=>$old['rec_type'],'to_account'=>(string)($old['to_account']??'')];return rec_undo_origin_exists($db,$origin)?$origin:null; }
      return null;
    }
    $s=$db->prepare('SELECT * FROM rec_executions WHERE id=? AND hawala_id=?');$s->execute([(int)($entry['previous_id']??0),$r['id']]);$entry=$s->fetch(PDO::FETCH_ASSOC);
  }
  return null;
}

/** Remove the current payment effect and ALL identity/document revisions atomically. */
function undo_rec_execution(PDO $db,int $id,array $data,string $by): void {
  $db->exec('BEGIN IMMEDIATE');
  try{
    $s=$db->prepare('SELECT * FROM rec_hawala WHERE id=?');$s->execute([$id]);$r=$s->fetch(PDO::FETCH_ASSOC);
    if(!$r)throw new OutOfBoundsException('حواله یافت نشد.');
    if($r['status']!=='done')throw new DomainException('فقط اجرای حوالهٔ اجراشده قابل برگشت است؛ لیست را تازه کنید.');
    if(($data['confirmed']??'')!=='1')throw new InvalidArgumentException('اخطار حذف اسناد و برگشت اجرا را تأیید کنید.');
    $version=$data['version']??null;
    if(!is_string($version)||!hash_equals(rec_execution_version($r),$version))throw new DomainException('حواله تغییر کرده است؛ لیست را تازه و دوباره بررسی کنید.');
    $origin=rec_execution_origin($db,$r);
    if(!$origin && ($data['legacy_confirmed']??'')!=='1')throw new InvalidArgumentException('نوع و حساب زمان ثبتِ این اجرای قدیمی در دسترس نیست. حفظ این دو مشخصهٔ فعلی را جداگانه تأیید کنید.');
    // Never guess an unavailable legacy registration destination/type.
    $origin=$origin??['rec_type'=>$r['rec_type'],'to_account'=>$r['to_account']];
    $db->prepare("UPDATE rec_hawala SET status='pending',rec_type=?,to_account=?,execution_date='',executed_at='',execution_record_id=0 WHERE id=?")->execute([$origin['rec_type'],$origin['to_account'],$id]);
    $db->prepare('DELETE FROM rec_execution_files WHERE execution_id IN (SELECT id FROM rec_executions WHERE hawala_id=?)')->execute([$id]);
    $db->prepare('DELETE FROM rec_executions WHERE hawala_id=?')->execute([$id]);
    $db->prepare('DELETE FROM rec_execution_origin WHERE hawala_id=?')->execute([$id]);
    $db->prepare("DELETE FROM hawala_status_log WHERE htype='rec' AND hid=?")->execute([$id]);
    // Minimal accountability only: no identity, document, snapshot or execution date.
    $db->prepare('INSERT INTO hawala_status_log(htype,hid,hnum,old_status,new_status,note,created_by,created_at) VALUES(?,?,?,?,?,?,?,?)')->execute(['rec',$id,$r['hawala_num'],'done','pending','برگشت اجرا و حذف مشخصات اجرای حواله',$by,date('Y-m-d H:i:s')]);
    $db->exec('COMMIT');
  }catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}
}
