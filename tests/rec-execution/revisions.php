<?php
require __DIR__.'/bootstrap.php';
$n=0;function ck($v,$label){global $n;if(!$v)throw new RuntimeException('FAIL '.$label);$n++;}
function revise($id,$overrides=[],$files=[]){return update_rec_execution(db(),$id,input($id,'company',$overrides),$files,'Editor');}
function all_state(){return [db()->query('SELECT * FROM rec_hawala')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM rec_executions')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM rec_execution_files')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM hawala_status_log')->fetchAll(PDO::FETCH_ASSOC)];}
function rejected($id,$data,$class,$files=[]){$before=all_state();try{revise($id,$data,$files);ck(false,'rejection expected');}catch(Throwable $e){ck($e instanceof $class,'rejection class '.$e->getMessage());}ck($before===all_state(),'atomic rejected revision');}
seed(1);seed(2);seed(3);seed(4,'company','rec_hawala_with_account');
$png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aH0sAAAAASUVORK5CYII=');
$doc=rec_document_data('fingerprint',$png);$first=execute_test(1,'company',[],[$doc]);
$old=row(1);$cash=cash_sums();$ledger=ledger_matrix();$oldRecord=rec_active_execution($db,$old);$stale=input(1);
$second=revise(1,['execution_date'=>'2024-01-04','recipient_name'=>'New recipient']);
ck(row(1)['status']==='done'&&row(1)['execution_record_id']==$second,'revision switches active pointer, not status');
ck(row(1)['executed_at']===$old['executed_at']&&row(1)['date']===$old['date'],'registration and original execution timestamp preserved');
ck(cash_sums()===$cash&&ledger_matrix()===$ledger,'identity/date revision does not pay or credit twice');
ck(cash_sums_by_date('2024-01-03')['USD']==0&&cash_sums_by_date('2024-01-04')['USD']==-100,'cash day moves to corrected execution date');
ck(cs_prev_balance('company','USD','2024-01-04')===[0.0,0.0]&&cs_prev_balance('company','USD','2024-01-05')===[100.0,0.0],'previous balances follow corrected date');
$s=$db->prepare('SELECT * FROM rec_executions WHERE id=?');$s->execute([$first]);ck($s->fetch(PDO::FETCH_ASSOC)===$oldRecord,'original receipt immutable');
$active=rec_active_execution($db,row(1));ck($active['event']==='edit'&&$active['previous_id']==$first&&$active['created_by']==='Editor','revision provenance');
$s=$db->prepare('SELECT content FROM rec_execution_files WHERE execution_id=?');$s->execute([$second]);ck($s->fetchColumn()===$png,'empty upload preserves existing file');
$third=revise(1,['notes'=>'replaced'],[rec_document_data('fingerprint',"%PDF-1.7\n%%EOF")]);
$s->execute([$first]);ck($s->fetchColumn()===$png,'replaced file retained in old audit');$s->execute([$third]);ck($s->fetchColumn()==="%PDF-1.7\n%%EOF",'new upload replaces only active slot');
rejected(1,['version'=>$stale['version']],DomainException::class);
rejected(2,[],DomainException::class);rejected(999,[],OutOfBoundsException::class);
foreach([['phone'=>''],['tazkira'=>''],['execution_date'=>'2024-02-30'],['execution_date'=>'2023-01-01'],['mode'=>'account','to_account'=>'company']] as $bad)rejected(1,$bad,InvalidArgumentException::class);
rejected(1,[],InvalidArgumentException::class,[['kind'=>'photo','content'=>'<script/>']]);
$db->exec("CREATE TRIGGER fail_rev_log BEFORE INSERT ON hawala_status_log BEGIN SELECT RAISE(ABORT,'forced'); END");rejected(1,[],PDOException::class,[$doc]);$db->exec('DROP TRIGGER fail_rev_log');
revise(1,['mode'=>'account','to_account'=>'client']);ck(cash_sums()['USD']==0,'changing cash to account removes existing cash effect, not duplicate');ck(ledger_matrix()['client']['USD']['cr']===100.0&&empty(ledger_matrix()['company']),'destination moves once');
// Existing bulk path, including its unusual account-to-company case, is preserved.
$db->exec("UPDATE rec_hawala SET status='done',to_account='company' WHERE id IN (2,4)");
ck(rec_active_execution($db,row(2))===null,'bulk row has no invented identity');$bulkCash=cash_sums();revise(2);ck(cash_sums()===$bulkCash&&rec_active_execution($db,row(2))!==null,'bulk metadata can be completed without reexecution');
revise(4,['mode'=>'account','to_account'=>'company']);ck(row(4)['rec_type']==='rec_hawala_with_account'&&cash_sums()===$bulkCash,'legacy bulk account/company edit does not force cash conversion');
$db->exec("UPDATE rec_hawala SET status='cancelled' WHERE id=1");rejected(1,[],DomainException::class);
$db->exec("UPDATE rec_hawala SET status='pending' WHERE id=1;UPDATE rec_hawala SET status='done' WHERE id=1");ck(row(1)['execution_record_id']==0&&rec_active_execution($db,row(1))===null,'later bulk execution cannot reuse cancelled identity');
$html=render_page('rec_execute',['id'=>2,'edit'=>'1']);ck(str_contains($html,'data-editing="1"')&&str_contains($html,'api/update_rec_execution.php'),'done edit uses separate endpoint');ck(str_contains($html,'value="احمد احمدی"'),'identity prefilled');ck(str_contains($html,'rec-form-grid')&&!str_contains($html,'data-rx-step='),'all form sections visible without steps');
$html=render_page('recieved_hawala');ck(str_contains($html,'ویرایش عمومی حواله')&&str_contains($html,'ویرایش مشخصات اجرا'),'both editing actions present');
$html=render_page('rec_execute',['id'=>2]);ck(str_contains($html,'rec_execute_print')&&str_contains($html,'چاپ سند'),'receipt print action');
$html=render_page('rec_execute_print',['id'=>2]);ck(str_contains($html,'نمبر تذکره')&&str_contains($html,'1403-123-456')&&str_contains($html,'@page{size:A4'),'print has identity and paper layout');
$_SESSION['user']['role']='viewer';$html=render_page('rec_execute',['id'=>2,'edit'=>'1']);ck(!str_contains($html,'1403-123-456')&&!str_contains($html,'recExecutionForm'),'viewer cannot read/edit private receipt');$_SESSION['user']['role']='admin';
$db->exec("INSERT INTO sent_hawala(id,date,hawala_num,status) VALUES(1,'2024-01-01','S1','pending'),(2,'2024-01-01','S2','cancelled')");
$html=render_page('sent_hawala');ck(!str_contains($html,'<th>وضعیت</th>')&&!str_contains($html,'&s=done'),'sent table no execution status/action');ck(str_contains($html,'لغوشده')&&str_contains($html,'data-cols-version="2"'),'cancellation remains distinct and column cache versioned');
echo "$n receipt revision/compact/print checks passed\n";
