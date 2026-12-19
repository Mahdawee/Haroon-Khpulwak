<?php
// Exercise the actual unchanged checkbox endpoint against memory-only fixtures.
require __DIR__.'/bootstrap.php';
$n=0;
function ck($condition,string $message):void{global $n;if(!$condition)throw new RuntimeException('FAIL '.$message);$n++;}
function pass_batch(array $ids,string $target):void{
  $_SERVER['REQUEST_METHOD']='POST';$_POST=['ids'=>$ids,'pass_to'=>$target];
  $source=file_get_contents(BASE_DIR.'/api/pass_hawala.php');
  $source=str_replace("require_once __DIR__.'/../config.php';",'',$source);
  eval('?>'.$source);
}
function state():array{
  $result=[];
  foreach(['rec_hawala','rec_executions','rec_execution_files','hawala_status_log'] as $table)$result[$table]=db()->query("SELECT * FROM $table ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
  return $result;
}
seed(1);seed(2);seed(3,'','rec_hawala_without_account','cancelled');seed(4);
execute_test(4);
$cancelled=row(3);$executed=row(4);$records=$db->query('SELECT * FROM rec_executions')->fetchAll(PDO::FETCH_ASSOC);
pass_batch([1,2,2,3,4,999],'company');
ck(row(1)['status']==='done'&&row(2)['status']==='done','batch executes pending rows');
ck(row(3)===$cancelled&&row(4)===$executed,'cancelled and already-executed rows untouched');
ck($db->query('SELECT * FROM rec_executions')->fetchAll(PDO::FETCH_ASSOC)===$records,'checkbox route invents no identity receipts');
ck(cash_sums()['USD']===-300.0,'duplicate checkbox ID does not pay twice');
ck(row(1)['date']==='2024-01-01'&&rec_valid_date(row(1)['execution_date']),'registration preserved and execution date assigned');
$before=state();pass_batch([1,2,3,4],'company');ck(state()===$before,'repeated batch cannot execute done rows again');

// ABA: cancel/restore/pass within the same second returns all visible financial
// fields to exactly their old values. An earlier edit form must still be stale.
$first=row(1);$stale=input(1,'company',['execution_date'=>$first['execution_date']]);
$db->exec("UPDATE rec_hawala SET status='cancelled' WHERE id=1;UPDATE rec_hawala SET status='pending' WHERE id=1");
ck(row(1)['execution_record_id']==0&&row(1)['execution_date']==='','restore clears active receipt and execution date');
pass_batch([1],'company');
$db->prepare('UPDATE rec_hawala SET execution_date=?,executed_at=? WHERE id=1')->execute([$first['execution_date'],$first['executed_at']]);
ck(rec_execution_version(row(1))!==$stale['version'],'same-second reexecution invalidates the old form');
$before=state();$rejected=false;
try{update_rec_execution($db,1,$stale,[],'Old form');}catch(DomainException $e){$rejected=true;}
ck($rejected&&state()===$before,'old execution identity cannot be applied to a later bulk execution');
$cash=cash_sums();$ledger=ledger_matrix();
update_rec_execution($db,1,input(1,'company',['execution_date'=>$first['execution_date']]),[],'Fresh form');
ck(cash_sums()===$cash&&ledger_matrix()===$ledger,'fresh bulk-completion form adds no payment');
ck(rec_active_execution($db,row(1))['created_by']==='Fresh form','fresh form becomes current receipt');
$before=state();pass_batch([1],'client');ck(state()===$before,'batch cannot overwrite revised destination or receipt');

seed(5);seed(6,'','rec_hawala_with_account');
pass_batch([5,6,6],'client');
ck(row(5)['rec_type']==='rec_hawala_with_account'&&row(6)['to_account']==='client','account batch preserves cash/account classification');
ck(cash_sums()===$cash&&ledger_matrix()['client']['USD']['cr']===200.0,'account batch credits each row once without cash');
$ledger=ledger_matrix();
update_rec_execution($db,5,input(5,'client',['execution_date'=>row(5)['execution_date']]),[],'Account editor');
ck(ledger_matrix()===$ledger&&cash_sums()===$cash,'account receipt completion does not credit again');
$version=rec_execution_version(row(5));db_migrate($db);
ck(rec_execution_version(row(5))===$version,'repeated migration does not invalidate a current form');
// The same lifecycle token also protects an old single-execution form when a
// previously pending row is executed, cancelled, then restored to pending.
seed(7,'company');$pending=row(7);$stale=input(7);execute_test(7);
$db->exec("UPDATE rec_hawala SET status='cancelled' WHERE id=7;UPDATE rec_hawala SET status='pending' WHERE id=7");
$restored=row(7);unset($pending['execution_generation'],$restored['execution_generation']);
ck($pending===$restored,'restore may recreate every field visible to the old single-execution form');
$before=state();$rejected=false;
try{execute_pending_rec($db,7,$stale,[],'Old pending form');}catch(DomainException $e){$rejected=true;}
ck($rejected&&state()===$before,'old pending form cannot execute a restored lifecycle');
$previousCash=cash_sums()['USD'];execute_test(7);
ck(cash_sums()['USD']===$previousCash-100,'fresh execution form pays the restored row exactly once');
echo "$n actual checkbox/execution lifecycle checks passed\n";
