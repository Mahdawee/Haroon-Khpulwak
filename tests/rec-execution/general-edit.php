<?php
require __DIR__.'/bootstrap.php';
$n=0;
function ck($condition,string $message):void{global $n;if(!$condition)throw new RuntimeException('FAIL '.$message);$n++;}
seed(1);
$png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aH0sAAAAASUVORK5CYII=');
$first=execute_test(1,'company',[],[rec_document_data('photo',$png)]);
$old=row(1);$identity=rec_active_execution($db,$old);$stale=input(1);
// Use the actual general-edit endpoint, not an approximation of its UPDATE SQL.
$_SERVER['REQUEST_METHOD']='POST';
$_POST=['id'=>1,'send_amount'=>125,'receiver'=>'Corrected receiver','description'=>'Only the user note'];
$source=str_replace("require_once __DIR__.'/../config.php';",'',file_get_contents(BASE_DIR.'/api/update_rec.php'));
ob_start();eval('?>'.$source);$reply=json_decode(ob_get_clean(),true);
ck(($reply['ok']??false)===true,'general edit succeeds for an executed receipt');
$updated=row(1);
ck($updated['send_amount']==125&&$updated['receiver']==='Corrected receiver'&&$updated['description']==='Only the user note','general fields updated');
foreach(['status','date','execution_date','executed_at','execution_record_id','execution_generation'] as $field)ck($updated[$field]===$old[$field],"general edit preserves $field");
ck(rec_active_execution($db,$updated)===$identity,'general edit does not rewrite original identity');
ck(cash_sums()['USD']===-125.0,'general amount correction adjusts current effect once');
$rejected=false;
try{update_rec_execution($db,1,$stale,[],'Old form');}catch(DomainException $e){$rejected=true;}
ck($rejected&&row(1)===$updated&&$db->query('SELECT COUNT(*) FROM rec_executions')->fetchColumn()==1,'general edit invalidates an older execution-edit form without mutation');
$cash=cash_sums();$ledger=ledger_matrix();
$new=update_rec_execution($db,1,input(1,'company',['notes'=>'New execution note']),[],'Editor');
ck(cash_sums()===$cash&&ledger_matrix()===$ledger,'fresh identity edit preserves corrected accounting');
$active=rec_active_execution($db,row(1));
ck($active['id']==$new&&json_decode($active['snapshot'],true)['send_amount']==125,'new revision records current corrected amount');
ck(json_decode($identity['snapshot'],true)['send_amount']==100,'old receipt retains its original amount');
$s=$db->prepare('SELECT content FROM rec_execution_files WHERE execution_id=?');$s->execute([$new]);
ck($s->fetchColumn()===$png,'identity attachment survives both kinds of edit');
$html=render_page('rec_execute_print',['id'=>1]);
ck(str_contains($html,'125.00 USD')&&str_contains($html,'Corrected receiver')&&str_contains($html,'1403-123-456'),'print combines current hawala values with active identity');
echo "$n general/execution edit coordination checks passed\n";
