<?php
require __DIR__.'/bootstrap.php';
$n=0;
function ck($condition,string $message):void{global $n;if(!$condition)throw new RuntimeException('FAIL '.$message);$n++;}
function document_state():array{
  $state=[];
  foreach(['rec_hawala','rec_executions','hawala_status_log'] as $table)$state[$table]=db()->query("SELECT * FROM $table ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
  // Avoid duplicating 10 MiB BLOB histories in the test's memory snapshots.
  $state['files']=db()->query('SELECT id,execution_id,kind,mime,size,sha256,length(content) AS bytes FROM rec_execution_files ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
  return $state;
}
function files_for(int $revision):array{
  $s=db()->prepare('SELECT kind,size,sha256 FROM rec_execution_files WHERE execution_id=? ORDER BY kind');$s->execute([$revision]);return $s->fetchAll(PDO::FETCH_ASSOC);
}
function reject_files(callable $operation):void{
  $before=document_state();$cash=cash_sums();$rejected=false;
  try{$operation();}catch(InvalidArgumentException $e){$rejected=true;}
  ck($rejected,'attachment limit rejects request');
  ck(document_state()===$before&&cash_sums()===$cash,'rejection preserves receipt pointer, history, files, audit and cash');
}
seed(1);
$png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aH0sAAAAASUVORK5CYII=');
$large=$png.str_repeat("\0",2*1024*1024-strlen($png));
$kinds=array_keys(rec_document_slots());$uploads=[];
foreach($kinds as $kind)$uploads[]=rec_document_data($kind,$large);
reject_files(fn()=>execute_test(1,'company',[],$uploads)); // 6 × 2 MiB > 10 MiB.
$first=execute_test(1,'company',[],array_slice($uploads,0,5));
$original=files_for($first);$cash=cash_sums();$ledger=ledger_matrix();
ck(count($original)===5&&array_sum(array_column($original,'size'))===10*1024*1024,'exact 10 MiB boundary accepted');
$small=rec_document_data('other',$png);
reject_files(fn()=>update_rec_execution($db,1,input(1),[$small],'Editor'));
ck(files_for($first)===$original,'over-limit addition retains all current documents');
$kept=update_rec_execution($db,1,input(1,'company',['notes'=>'metadata only']),[],'Editor');
ck(files_for($kept)===$original,'metadata-only edit at limit preserves every slot');
// A replacement counts instead of the old slot, not in addition to it.
$replaced=update_rec_execution($db,1,input(1),[rec_document_data('photo',$png),$small],'Editor');
$current=files_for($replaced);
ck(count($current)===6&&array_sum(array_column($current,'size'))===8*1024*1024+2*strlen($png),'replacement frees space for an additional attachment');
ck(files_for($first)===$original&&files_for($kept)===$original,'replacement never rewrites either older revision');
foreach($current as $file){
  $expected=in_array($file['kind'],['photo','other'],true)?$png:$large;
  $s=$db->prepare('SELECT content FROM rec_execution_files WHERE execution_id=? AND kind=?');$s->execute([$replaced,$file['kind']]);
  ck(hash('sha256',$s->fetchColumn())===hash('sha256',$expected),'active document bytes intact: '.$file['kind']);
}
ck(cash_sums()===$cash&&ledger_matrix()===$ledger,'all successful document edits leave accounting unchanged');
$db->exec('DELETE FROM rec_hawala WHERE id=1');
ck($db->query('SELECT COUNT(*) FROM rec_executions')->fetchColumn()==0&&$db->query('SELECT COUNT(*) FROM rec_execution_files')->fetchColumn()==0,'deleting hawala cleans every revision and attachment');
echo "$n retained/replaced attachment boundary checks passed\n";
