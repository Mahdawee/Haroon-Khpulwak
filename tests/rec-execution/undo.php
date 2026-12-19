<?php
require __DIR__.'/bootstrap.php';require BASE_DIR.'/lib/rec_undo.php';
$n=0;function ck($v,$label){global $n;if(!$v)throw new RuntimeException('FAIL '.$label);$n++;}
function state(){return [db()->query('SELECT * FROM rec_hawala')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM rec_executions')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM rec_execution_files')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM rec_execution_origin')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM hawala_status_log')->fetchAll(PDO::FETCH_ASSOC)];}
function undo($id,$overrides=[]){undo_rec_execution(db(),$id,array_replace(['version'=>rec_execution_version(row($id)),'confirmed'=>'1'],$overrides),'Undo tester');}
function rejected($id,$class,$data=[]){$before=state();$rejected=false;try{undo($id,$data);}catch(Throwable $e){$rejected=$e instanceof $class;}ck($rejected,'correct rejection');ck(state()===$before,'rejected undo is atomic');}
seed(1,'client','rec_hawala_with_account');seed(2);seed(3,'','rec_hawala_without_account','cancelled');seed(4);
$before=row(1);$cash=cash_sums();$ledger=ledger_matrix();
$png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aH0sAAAAASUVORK5CYII=');
execute_test(1,'company',[],[rec_document_data('photo',$png)]);
update_rec_execution($db,1,input(1,'client',['notes'=>'Private note']),[],'Editor');
execute_test(4,'company',[],[rec_document_data('fingerprint',$png)]);$other=rec_active_execution($db,row(4));
$afterExec=cash_sums();
require BASE_DIR.'/lib/customer_guard.php';
$db->exec("INSERT INTO customers(id,code) VALUES('original-target','9')");seed(9,'original-target');execute_test(9);
ck(delete_customer_if_unused($db,'original-target')==='used','Undo origin destination cannot be deleted after execution moves target');
$db->exec('DELETE FROM rec_hawala WHERE id=9');
ck($db->query('SELECT COUNT(*) FROM rec_execution_origin WHERE hawala_id=9')->fetchColumn()==0,'deletion cleans origin');
rejected(1,InvalidArgumentException::class,['confirmed'=>'0']);rejected(1,DomainException::class,['version'=>'stale']);rejected(2,DomainException::class);rejected(3,DomainException::class);rejected(999,OutOfBoundsException::class);
$db->exec("CREATE TRIGGER fail_undo BEFORE INSERT ON hawala_status_log BEGIN SELECT RAISE(ABORT,'forced'); END");rejected(1,PDOException::class);$db->exec('DROP TRIGGER fail_undo');
$oldVersion=rec_execution_version(row(1));undo(1);
$restored=row(1);unset($before['execution_generation'],$restored['execution_generation']);ck($before===$restored,'restore all registered fields, including type and target before execution');
ck(rec_execution_version(row(1))!==$oldVersion,'old edit forms invalidated');
ck($db->query('SELECT COUNT(*) FROM rec_executions WHERE hawala_id=1')->fetchColumn()==0,'all identity revisions removed');
ck($db->query('SELECT COUNT(*) FROM rec_execution_files')->fetchColumn()==1,'all target attachments removed; other hawala document retained');
ck(rec_active_execution($db,row(4))===$other,'other hawala untouched');
ck(cash_sums()===$afterExec,'undo account execution leaves other cash execution intact');
ck(empty(ledger_matrix()['client']),'recipient credit removed');ck(ledger_matrix()['rep']===$ledger['rep'],'agent registration debit retained');
$logs=$db->query("SELECT * FROM hawala_status_log WHERE htype='rec' AND hid=1")->fetchAll(PDO::FETCH_ASSOC);ck(count($logs)===1&&$logs[0]['new_status']==='pending'&&$logs[0]['amount']==0,'only minimal undo audit remains');
$html=render_page('rec_execute',['id'=>1]);ck(!str_contains($html,'Private note')&&!str_contains($html,'1403-123-456')&&!str_contains($html,'rx-existing'),'fresh form exposes none of the deleted identity');
rejected(1,DomainException::class);
execute_test(1,'company');undo(1);ck(row(1)['status']==='pending'&&cash_sums()===$afterExec,'reexecution and cash undo each affect cash once');
// Exact existing checkbox endpoint SQL captures the pending registration values.
$original=row(2);$db->exec("UPDATE rec_hawala SET to_account='client',status='done',rec_type='rec_hawala_with_account' WHERE id=2");undo(2);$after=row(2);unset($original['execution_generation'],$after['execution_generation']);ck($original===$after,'bulk pass restores original cash type and blank target');
// Upgrade path: no origin table row, but a pending snapshot exists for single execution.
execute_test(2);$db->exec('DELETE FROM rec_execution_origin WHERE hawala_id=2');ck(rec_execution_origin($db,row(2))['to_account']==='','legacy single origin recovered from active snapshot');undo(2);
// Unknown old bulk state must not be invented; requires an extra acknowledged warning.
seed(5,'client','rec_hawala_with_account','done');rejected(5,InvalidArgumentException::class);undo(5,['legacy_confirmed'=>'1']);ck(row(5)['status']==='pending'&&row(5)['to_account']==='client','legacy fallback explicit; metadata not guessed');
$html=render_page('recieved_hawala');ck(substr_count($html,'data-rec-undo=')===1&&str_contains($html,'data-rec-undo="4"'),'only done writers get Undo');ck(!str_contains($html,'s=cancelled'),'received list has no cancellation GET');
$_SESSION['user']['role']='viewer';ck(!str_contains(render_page('recieved_hawala'),'data-rec-undo='),'viewer has no Undo action');
echo "$n destructive execution undo checks passed\n";
