<?php
require __DIR__.'/bootstrap.php';
$n=0;function ck($v,$msg){global $n;if(!$v)throw new RuntimeException('FAIL '.$msg);$n++;}
function snapshot():array{return [db()->query('SELECT * FROM rec_hawala ORDER BY id')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM hawala_status_log')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM rec_executions')->fetchAll(PDO::FETCH_ASSOC),db()->query('SELECT * FROM rec_execution_files')->fetchAll(PDO::FETCH_ASSOC),ledger_matrix(),cash_sums()];}
function rejects(int $id,string $to,string $class,array $overrides=[],array $files=[]):void{$before=snapshot();try{execute_test($id,$to,$overrides,$files);ck(false,'expected rejection');}catch(Throwable $e){ck($e instanceof $class,'correct rejection '.$class.': '.$e->getMessage());}ck($before===snapshot(),'rejected execution leaves all finances/documents unchanged');}
seed(1);seed(2,'client','rec_hawala_with_account');seed(3);seed(4,'client','rec_hawala_with_account','cancelled');seed(5);seed(6);
$before=row(1);$beforeLedger=ledger_matrix();
$png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aH0sAAAAASUVORK5CYII=');
$doc=rec_document_data('fingerprint',$png);$eid=execute_test(1,'company',[],[$doc]);$after=row(1);
ck($after['status']==='done'&&$after['to_account']==='company'&&$after['rec_type']==='rec_hawala_without_account','cash execution');
ck($after['date']==='2024-01-01'&&$after['execution_date']==='2024-01-03'&&$after['executed_at']!=='','registration date preserved; distinct execution date');
foreach(['status','to_account','execution_date','executed_at','execution_record_id','execution_generation'] as $key){unset($before[$key],$after[$key]);}ck($before===$after,'stored amounts, rate, notes and other fields preserved');
ck(cash_sums()['USD']===-100.0,'cash decreases exactly once');ck(cash_sums_by_date('2024-01-01')['USD']==0,'no cash deducted on registration date');ck(cash_sums_by_date('2024-01-03')['USD']===-100.0,'cash deducted on execution date');
ck(ledger_matrix()['rep']===$beforeLedger['rep'],'agent debit unchanged');ck(ledger_matrix()['company']['USD']['cr']===100.0,'destination credit');
$record=$db->query('SELECT * FROM rec_executions')->fetch(PDO::FETCH_ASSOC);ck($record['recipient_name']==='احمد احمدی'&&$record['phone']==='+93700123456'&&$record['tazkira']==='1403-123-456','required identity saved and phone normalized');ck(json_decode($record['snapshot'],true)['send_amount']==100,'immutable original financial snapshot');
$f=$db->query('SELECT * FROM rec_execution_files')->fetch(PDO::FETCH_ASSOC);ck($f['content']===$png&&$f['sha256']===hash('sha256',$png)&&$f['kind']==='fingerprint','private BLOB saved intact');
ck($db->query('SELECT COUNT(*) FROM hawala_status_log')->fetchColumn()==1,'one status audit log');
$legs=report_ledger_rows();$totals=[];foreach($legs as $leg){$totals[$leg['date']]['c']=($totals[$leg['date']]['c']??0)+$leg['c'];$totals[$leg['date']]['d']=($totals[$leg['date']]['d']??0)+$leg['d'];}
ck($totals['2024-01-01']['d']===500.0&&$totals['2024-01-01']['c']===0.0,'report ledger registration debits only');ck($totals['2024-01-03']['c']===100.0&&$totals['2024-01-03']['d']===0.0,'report ledger destination credit on execution date');
foreach([['company','2024-01-01',false],['company','2024-01-03',true],['rep','2024-01-01',true],['rep','2024-01-03',false]] as [$cid,$date,$present]){
  $_GET=['customer'=>$cid,'statement_currency'=>'USD','from'=>$date,'to'=>$date];ob_start();render_customer_statement();$html=ob_get_clean();ck(str_contains($html,'حواله #R1')===$present,'statement date split '.$cid.' '.$date);
}
rejects(1,'company',DomainException::class);$cash=cash_sums();execute_test(2,'client');ck(cash_sums()===$cash,'account execution no cash impact');ck(ledger_matrix()['client']['USD']['cr']===100.0,'account destination credit');execute_test(3,'client');ck(row(3)['rec_type']==='rec_hawala_with_account'&&cash_sums()===$cash,'explicit change cash to account');
rejects(4,'client',DomainException::class);rejects(999,'company',OutOfBoundsException::class);rejects(5,'missing',InvalidArgumentException::class);rejects(5,'rep',InvalidArgumentException::class);rejects(5,"company' OR 1=1",InvalidArgumentException::class);
foreach([['recipient_name'=>''],['phone'=>''],['phone'=>'abc'],['tazkira'=>''],['execution_date'=>'2024-02-30'],['execution_date'=>'2023-12-31'],['execution_date'=>'2999-01-01'],['mode'=>'invalid'],['mode'=>'account','to_account'=>'company'],['mode'=>'account','to_account'=>''],['confirmed'=>'0'],['phone'=>[]],['notes'=>str_repeat('X',6001)]] as $bad)rejects(5,'company',InvalidArgumentException::class,$bad);
rejects(5,'company',DomainException::class,['version'=>str_repeat('a',64)]);
$stale=input(5);$db->exec('UPDATE rec_hawala SET send_amount=101 WHERE id=5');rejects(5,'company',DomainException::class,['version'=>$stale['version']]);
rejects(6,'company',InvalidArgumentException::class,[],[['kind'=>'photo','content'=>'<svg onload="evil()"></svg>']]);
$db->exec("CREATE TRIGGER fail_status_log BEFORE INSERT ON hawala_status_log BEGIN SELECT RAISE(ABORT,'forced log failure'); END");rejects(6,'company',PDOException::class,[],[$doc]);$db->exec('DROP TRIGGER fail_status_log');
execute_test(6,'company',['phone'=>'۰۷۰۰۱۲۳۴۵۶']);ck($db->query('SELECT phone FROM rec_executions ORDER BY id DESC LIMIT 1')->fetchColumn()==='0700123456','Persian digits accepted');
foreach([['photo',''],['other',str_repeat('x',2097153)],['other','<?php echo 1;'],['other','<svg/>'],['other','%PDF-1.7 truncated'],['unknown',$png],['photo',"%PDF-1.7\n%%EOF"]] as [$kind,$content]){try{rec_document_data($kind,$content);ck(false,'bad file accepted');}catch(InvalidArgumentException $e){ck(true,'bad file rejected');}}
ck(rec_document_data('signature',"%PDF-1.7\n%%EOF")['mime']==='application/pdf','optional PDF supported as download only');
try{rec_read_uploads(['photo'=>['error'=>UPLOAD_ERR_PARTIAL]]);ck(false,'partial upload accepted');}catch(InvalidArgumentException $e){ck(true,'partial upload rejected');}
try{rec_read_uploads(['photo'=>['error'=>UPLOAD_ERR_OK,'tmp_name'=>__FILE__]]);ck(false,'local path accepted');}catch(InvalidArgumentException $e){ck(true,'is_uploaded_file enforced');}
// Date-aware ledger, previous balance and actual page rendering.
ck(cs_prev_balance('company','USD','2024-01-03')===[0.0,0.0],'no destination previous balance before execution');
ck(cs_prev_balance('company','USD','2024-01-04')===[200.0,0.0],'destination previous balance after execution');
$html=render_page('roznamcha',['from'=>'2024-01-03','to'=>'2024-01-03']);ck(str_contains($html,'حواله #R1'),'cash daybook shows execution on its date');
$html=render_page('rec_execute',['id'=>1]);ck(str_contains($html,'احمد احمدی')&&str_contains($html,'api/rec_document.php?id='),'saved receipt and document download link');ck(!str_contains($html,'id="recExecutionForm"'),'done row cannot be executed again');
$html=render_page('rec_execute',['id'=>5]);foreach(['name="recipient_name"','name="phone"','name="tazkira"','name="execution_date"','name="mode"','name="to_account"','name="fingerprint"','name="version"','name="confirmed"'] as $field)ck(str_contains($html,$field),'form field '.$field);
$_SESSION['user']['role']='viewer';$html=render_page('rec_execute',['id'=>1]);ck(!str_contains($html,'1403-123-456')&&!str_contains($html,'api/rec_document.php'),'viewer cannot see identity');$_SESSION['user']['role']='admin';
// CSV keeps both dates and follows the selected date basis, without exporting KYC.
$_GET=['t'=>'rec','date_field'=>'execution','from'=>'2024-01-03','to'=>'2024-01-03'];
$source=str_replace("require_once __DIR__.'/../config.php';",'',file_get_contents(BASE_DIR.'/api/export_csv.php'));ob_start();eval('?>'.$source);$csv=ob_get_clean();
ck(str_contains($csv,'execution_date')&&str_contains($csv,'2024-01-01,R1')&&str_contains($csv,'2024-01-03'),'CSV contains both dates with execution filter');ck(!str_contains($csv,'1403-123-456')&&!str_contains($csv,'+93700123456'),'CSV omits private identity');
// Bulk route unchanged; its exact existing SQL receives only date metadata via trigger.
seed(10);$db->prepare("UPDATE rec_hawala SET to_account=?,status='done' WHERE id=? AND status='pending'")->execute(['company',10]);ck(row(10)['execution_date']===date('Y-m-d'),'bulk pass automatically records execution date');ck(row(10)['date']==='2024-01-01','bulk pass retains registration');
seed(11,'company','rec_hawala_without_account','done');db_migrate($db);ck(row(11)['execution_date']==='','legacy done row is not assigned a fabricated date');
$db->exec("UPDATE rec_hawala SET status='cancelled' WHERE id=1;UPDATE rec_hawala SET status='pending' WHERE id=1");ck(row(1)['execution_date']===''&&$db->query('SELECT COUNT(*) FROM rec_executions WHERE hawala_id=1')->fetchColumn()==1,'restore resets active date but retains audit identity');execute_test(1,'client');ck($db->query('SELECT COUNT(*) FROM rec_executions WHERE hawala_id=1')->fetchColumn()==2,'re-execution creates new history, not overwrite');
$db->exec('DELETE FROM rec_hawala WHERE id=1');ck($db->query('SELECT COUNT(*) FROM rec_executions WHERE hawala_id=1')->fetchColumn()==0&&$db->query('SELECT COUNT(*) FROM rec_execution_files')->fetchColumn()==0,'delete cleans private documents and prevents reused ID leaks');
$db->exec("INSERT INTO journal_entries(date,account_id,currency,amount,trans_type) VALUES('2024-01-06','client','USD',17,'credit'),('2024-01-07','client','USD',23,'debit')");
$legs=report_ledger_rows();ck(count(array_filter($legs,static fn($r)=>$r['date']==='2024-01-06'&&$r['c']===17.0))===1,'journal report credit retains its own date');ck(count(array_filter($legs,static fn($r)=>$r['date']==='2024-01-07'&&$r['d']===23.0))===1,'journal report debit retains its own date');
echo "$n detailed received-execution checks passed\n";
