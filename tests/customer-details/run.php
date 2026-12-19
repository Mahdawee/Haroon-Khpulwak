<?php
declare(strict_types=1);
// Real SQLite schema/migrations in memory. Never load config.php's DB bootstrap.
define('BASE_DIR', dirname(__DIR__, 2));
define('DB_FILE', ':memory:');
define('DATA_DIR', sys_get_temp_dir());
define('APP_NAME', 'SARAFI TEST');
require BASE_DIR.'/db.php';
$config = file_get_contents(BASE_DIR.'/config.php');
eval(substr($config, strpos($config, 'function e('))); // real helpers, no bootstrap
require BASE_DIR.'/lib/balance.php';
require BASE_DIR.'/lib/customer_guard.php';
require BASE_DIR.'/lib/i18n.php';
require BASE_DIR.'/lib/listui.php';
require BASE_DIR.'/lib/jalali.php';
require BASE_DIR.'/lib/datex.php';
require BASE_DIR.'/lib/exchange.php';
require BASE_DIR.'/lib/customer_statement.php';
$_SESSION = ['user'=>['id'=>1,'role'=>'admin','name'=>'Tester']];
$db = db();
$db->exec(file_get_contents(BASE_DIR.'/schema.sql'));
db_migrate($db);
$checks = 0;
function check(bool $ok, string $label): void {
  global $checks;
  if (!$ok) throw new RuntimeException('FAIL: '.$label);
  $checks++;
}
function put(string $table, array $row): void {
  $columns = implode(',', array_keys($row));
  $st = db()->prepare("INSERT INTO $table ($columns) VALUES (".implode(',', array_fill(0,count($row),'?')).")");
  $st->execute(array_values($row));
}
function has_customer(string $id): bool {
  $st=db()->prepare('SELECT 1 FROM customers WHERE id=?'); $st->execute([$id]); return $st->fetchColumn() !== false;
}
put('customers',['id'=>'company','code'=>'1','firstname'=>'حساب','lastname'=>'شرکت']);
put('customers',['id'=>'alice','code'=>'2','firstname'=>'احمد','lastname'=>'احمدی']);
put('customers',['id'=>'bob','code'=>'3','firstname'=>'محمود','lastname'=>'محمدی']);
foreach ([['USD','دالر'],['AFN','افغانی']] as [$code,$name]) put('currencies',['code'=>$code,'name_fa'=>$name,'rate_to_usd'=>$code==='USD'?68:1,'is_higher'=>$code==='USD'?1:0]);
check(delete_customer_if_unused($db,'company')==='company' && has_customer('company'),'company cannot be deleted');
check(delete_customer_if_unused($db,'missing')==='not_found','nonexistent id');
// Every reference column, including zero-amount/zero-net records, independently blocks deletion.
foreach (customer_transaction_references() as $table=>$cols) {
  foreach ($cols as $col) {
    put($table,[$col=>'alice']+($table==='rec_execution_origin'?['rec_type'=>'rec_hawala_with_account']:[]));
    check(delete_customer_if_unused($db,'alice')==='used', "$table.$col blocks");
    check(has_customer('alice'), "$table.$col preserves customer");
    check((int)$db->query("SELECT COUNT(*) FROM $table")->fetchColumn()===1, "$table.$col preserves transaction");
    $db->exec("DELETE FROM $table");
  }
}
foreach (['transactions','sent_hawala','rec_hawala'] as $table) {
  foreach (['pending','done','cancelled'] as $status) {
    put($table,['from_account'=>'alice','to_account'=>'bob','status'=>$status]);
    check(delete_customer_if_unused($db,'alice')==='used', "$table $status from");
    check(delete_customer_if_unused($db,'bob')==='used', "$table $status to");
    $db->exec("DELETE FROM $table");
  }
}
$db->exec("UPDATE settings SET v='alice' WHERE k='expense_account'");
check(delete_customer_if_unused($db,'alice')==='configured','configured expense account protected');
$db->exec("UPDATE settings SET v='' WHERE k='expense_account'");
put('customers',['id'=>"test' OR 1=1 --",'code'=>'90']);
check(delete_customer_if_unused($db,"test' OR 1=1 --")==='deleted' && has_customer('alice'),'bound id does not delete other accounts');
put('customers',['id'=>'empty','code'=>'91']);
put('statement_marks',['kind'=>'journal','ref_id'=>99,'customer_id'=>'empty']);
check(delete_customer_if_unused($db,'empty')==='deleted' && !has_customer('empty'),'unused customer can be deleted');
check((int)$db->query("SELECT COUNT(*) FROM statement_marks WHERE customer_id='empty'")->fetchColumn()===0,'UI marks cleaned');
$db->exec('ALTER TABLE cheques RENAME TO cheques_test');
try { delete_customer_if_unused($db,'alice'); check(false,'expected query failure'); }
catch (PDOException $e) { check(has_customer('alice'),'query failure rolls back and keeps account'); }
$db->exec('ALTER TABLE cheques_test RENAME TO cheques');
// Concrete examples, including both exchange amounts and precise manually chosen rate/formula.
$common=['date'=>'2026-09-19','created_at'=>'2026-09-19 12:00:00','created_by'=>'Tester','description'=>'فروش مال'];
$j=$common+['id'=>1,'account_id'=>'alice','journal_type'=>'exchange','trans_type'=>'credit','currency'=>'AFN','amount'=>6800,'paid_currency'=>'USD','paid_amount'=>100,'recieved_currency'=>'AFN','recieved_amount'=>6800,'rate'=>68,'formula'=>'multiply','mashkok'=>1];
$x=$common+['id'=>1,'ex_type'=>'account_exchange','sale_purchase'=>'purchase','purchase_account'=>'company','sale_account'=>'alice','purchase_currency'=>'USD','purchase_amount'=>100,'sale_currency'=>'AFN','sale_amount'=>6800,'rate'=>68,'formula'=>'multiply'];
$h=$common+['id'=>1,'hawala_num'=>'H-12','from_account'=>'alice','to_account'=>'bob','sender'=>'فرستنده تست','receiver'=>'گیرنده تست','send_currency'=>'USD','send_amount'=>100,'rec_currency'=>'AFN','rec_amount'=>6800,'rate'=>68,'formula'=>'multiply','hawala_is_rate'=>'exchange','status'=>'done','province'=>'کابل','dr_comm'=>2,'dr_comm_cur'=>'USD','cr_comm'=>30,'cr_comm_cur'=>'AFN'];
$tr=$common+['id'=>1,'trans_num'=>'T-9','from_account'=>'alice','to_account'=>'bob','currency'=>'USD','amount'=>50,'status'=>'pending'];
$ch=$common+['id'=>1,'cheque_num'=>'C-7','account_id'=>'alice','currency'=>'USD','amount'=>25];
$expense=$common+['id'=>1,'ex_type'=>'simple','title'=>'کرایه دفتر','category'=>'کرایه','currency1'=>'USD','amount1'=>100,'currency2'=>'AFN','amount2'=>500];
$opening=['customer_id'=>'alice','currency'=>'USD','debit'=>10,'credit'=>20,'date'=>'2026-09-01'];
$cases=['journal'=>$j,'exchange'=>$x,'sent'=>$h,'rec'=>$h,'transaction'=>$tr,'cheque'=>$ch,'expense'=>$expense,'opening'=>$opening];
$tables=['journal'=>'journal_entries','exchange'=>'exchanges','sent'=>'sent_hawala','rec'=>'rec_hawala','transaction'=>'transactions','cheque'=>'cheques','expense'=>'expenses','opening'=>'opening_balances'];
foreach($cases as $kind=>$r){
  $before=$r;$text=transaction_detail($kind,$r);
  check($before===$r,"$kind leaves raw data unchanged");
  check($text!=='',"$kind detail present");
  if(!in_array($kind,['opening','sent','rec'],true)) check(substr_count($text,'از درک «فروش مال»')===1,"$kind note once");
  put($tables[$kind],$r);
}
$journal=transaction_detail('journal',$j);
foreach(['رسید از','احمد احمدی','100.00 USD','6,800.00 AFN','نرخ 68','معادل'] as $part) check(str_contains($journal,$part),'journal contains '.$part);
$manual=$x;$manual['rate']=1.086957;$manual['formula']='divide';
check(str_contains(transaction_detail('exchange',$manual),'نرخ 1.086957'),'precise stored rate retained');
$simple=$j;$simple['journal_type']='simple';$simple['trans_type']='debit';$simple['description']='';
$text=transaction_detail('journal',$simple);
check(str_contains($text,'پرداخت به') && !str_contains($text,'نرخ') && !str_contains($text,'از درک'),'simple debit no fabricated purpose/rate');
$evil=$j;$evil['description']='<script>alert(1)</script>';
check(!str_contains(e(transaction_detail('journal',$evil)),'<script>'),'detail escaped at HTML boundary');
foreach(['sent','rec'] as $kind){
  check(transaction_detail($kind,$h)==='حواله #H-12 — فرستنده: فرستنده تست — گیرنده: گیرنده تست', $kind.' only number, sender, receiver');
  foreach(['اجرا','ارسالی','دریافتی','کمیشن','USD','AFN','کابل','فروش مال'] as $excluded) check(!str_contains(transaction_detail($kind,$h),$excluded),$kind.' concise: no '.$excluded);
}
check(!str_contains(transaction_detail('transaction',$tr),'نااجرا'),'transfer description omits status');
// Real page rendering: targeted narrative scope and unchanged editable notes.
function page_html(string $name,array $get=[]): string {
  $_GET=$get; $page=$name;
  ob_start();try { include BASE_DIR.'/pages/'.$name.'.php'; return ob_get_contents(); } finally { ob_end_clean(); }
}
$ledgerBefore=ledger_matrix();
$pages=[['roznamcha','journal',[]]];
foreach($pages as [$page,$kind,$get]){
  $html=page_html($page,$get);
  check(str_contains($html,e(transaction_detail($kind,$cases[$kind]))), "$page renders shared description");
}
// Lists with dedicated amount/account columns should not repeat an auto-narrative.
foreach(['journal'=>'journal','transactions'=>'transaction','exchange'=>'exchange','expenses'=>'expense','sent_hawala'=>'sent','recieved_hawala'=>'rec','cheques'=>'cheque','fax'=>'rec','fax_print'=>'rec','journal_voucher'=>'journal','exchange_print'=>'exchange'] as $page=>$kind){
  $html=page_html($page,['id'=>1]);
  check(!str_contains($html,e(transaction_detail($kind,$cases[$kind]))), "$page avoids redundant auto detail");
}
check(str_contains(page_html('journal'),'class="tx-detail">فروش مال'),'journal list displays raw user note');
check(detail_account('alice')==='احمد احمدی','name only: no account code, parentheses or labels');
check(!str_contains(transaction_detail('journal',$j),'2 ('),'journal detail does not decorate customer names');
$_GET=['customer'=>'alice','statement_currency'=>'USD','all'=>'1'];
ob_start();render_customer_statement();$html=ob_get_clean();
foreach(['exchange','transaction','sent','cheque','opening'] as $kind) check(str_contains($html,e(transaction_detail($kind,$cases[$kind]))),'customer statement '.$kind);
$html=page_html('journal_edit',['id'=>1]);
check(str_contains($html,'name="description" value="فروش مال"'),'edit input stays raw note');
$db->exec("UPDATE sent_hawala SET status='cancelled'; UPDATE rec_hawala SET status='cancelled'");
$html=page_html('cancelled_hawala');$cancelled=$h;$cancelled['status']='cancelled';
check(!str_contains($html,e(transaction_detail('sent',$cancelled))),'cancelled list avoids repetitive auto detail');
$db->exec("UPDATE sent_hawala SET status='done'; UPDATE rec_hawala SET status='done'");
check($ledgerBefore===ledger_matrix(),'display changes leave ledger balances unchanged');
check(!str_contains(page_html('recieved_hawala'),'data-rec-execute='),'done hawala has no execute action');
$db->exec("UPDATE rec_hawala SET status='pending'");
check(str_contains(page_html('recieved_hawala'),'href="?page=rec_execute&amp;id=1"'),'pending writer gets detailed execution link');
check(str_contains(page_html('rec_execute',['id'=>1]),'id="recExecutionForm"')&&!empty($_SESSION['rec_execute_csrf']),'detailed execution page owns CSRF-protected form');
$_SESSION['user']['role']='viewer';
$html=page_html('recieved_hawala');check(!str_contains($html,'data-rec-execute=')&&!str_contains($html,'window.REC_EXECUTE'),'viewer gets no execution UI/token');
$_SESSION['user']['role']='admin';$db->exec("UPDATE rec_hawala SET status='done'");
$raw=$db->query('SELECT description FROM journal_entries WHERE id=1')->fetchColumn();
check($raw==='فروش مال','stored note unchanged after renders');
// Exercise the real CSV implementation without its config bootstrap (same in-memory DB).
function export_test_csv(string $type): array {
  $_GET=['t'=>$type];
  $source=file_get_contents(BASE_DIR.'/api/export_csv.php');
  $source=str_replace("require_once __DIR__.'/../config.php';", '', $source);
  ob_start();try { eval('?>'.$source); $csv=ob_get_contents(); } finally { ob_end_clean(); }
  $csv=preg_replace('/^\xEF\xBB\xBF/', '', $csv);
  $stream=fopen('php://temp','r+');fwrite($stream,$csv);rewind($stream);
  $header=fgetcsv($stream, 0, ',', '"', '');$row=fgetcsv($stream, 0, ',', '"', '');fclose($stream);
  return array_combine($header,$row);
}
foreach(['journal'=>'journal','exchange'=>'exchange','transactions'=>'transaction','sent'=>'sent','rec'=>'rec','expenses'=>'expense'] as $type=>$kind){
  $csv=export_test_csv($type);
  if(isset($csv['description'])) check($csv['description']==='فروش مال', "$type CSV raw note preserved");
  check(!isset($csv['details']), "$type CSV avoids duplicate narrative column");
}
// ---------- قوانین جدید تصویب‌شدهٔ صراف (Opening، تبادل جمع/بنام، کمیشن انتقالات) ----------
function mcell(string $acct,string $cur): array { $m=ledger_matrix(); return $m[$acct][$cur] ?? ['d'=>0,'cr'=>0]; }
function mdelta(float $b,float $a): float { return round($a-$b,4); }
// (۱) Opening به‌تنهایی معامله نیست — مشتری فقط‌با-Opening حذفپذیر است و سطرهایش پاک می‌شوند
$db->exec("INSERT INTO customers(id,code,firstname,lastname) VALUES('opener','600','تست','اپنینگ')");
$db->exec("INSERT INTO opening_balances(customer_id,currency,debit,credit,date) VALUES('opener','USD',40,60,'2026-09-01')");
check(delete_customer_if_unused($db,'opener')==='deleted' && !has_customer('opener'),'opening-only customer deletable');
check((int)$db->query("SELECT COUNT(*) FROM opening_balances WHERE customer_id='opener'")->fetchColumn()===0,'opening rows removed with customer');
$db->exec("INSERT INTO opening_balances(customer_id,currency,debit,date) VALUES('opener2','USD',5,'2026-09-01')");
$db->exec("INSERT INTO customers(id,code,firstname,lastname) VALUES('opener2','601','تست','دوم')");
$db->exec("INSERT INTO transactions(from_account,to_account,amount,currency,date) VALUES('opener2','bob',1,'USD','2026-09-05')");
check(delete_customer_if_unused($db,'opener2')==='used','opening plus one transaction still blocks');
$db->exec("DELETE FROM transactions WHERE from_account='opener2' OR to_account='opener2'");
$db->exec("DELETE FROM opening_balances WHERE customer_id='opener2'");
check(delete_customer_if_unused($db,'opener2')==='deleted','back to opening-only → deletable');
// (۲) تبادل در جمع/بنام: جمع → مبلغ برد روی شرکت «جمع» ؛ هر دو طرف «اضافه» می‌شوند
$bc=mcell('company','USD'); $ba=mcell('alice','AFN');
$db->exec("INSERT INTO journal_entries(date,trans_type,account_id,journal_type,currency,amount,rate,formula,paid_currency,paid_amount,recieved_currency,recieved_amount,created_at) VALUES('2026-09-05','credit','alice','exchange','USD',100,68,'multiply','USD',100,'AFN',6800,'2026-09-05 10:00:05')");
check(mdelta($bc['cr'],mcell('company','USD')['cr'])===100.0 && mdelta($bc['d'],mcell('company','USD')['d'])===0.0,'credit-exchange: paid leg credited to company');
check(mdelta($ba['cr'],mcell('alice','AFN')['cr'])===6800.0 && mdelta($ba['d'],mcell('alice','AFN')['d'])===0.0,'credit-exchange: customer received leg credited');
// بنام-تبادل: مشتری−برد ؛ شرکت−رسید
$bau=mcell('alice','USD'); $bca=mcell('company','AFN');
$db->exec("INSERT INTO journal_entries(date,trans_type,account_id,journal_type,currency,amount,rate,formula,paid_currency,paid_amount,recieved_currency,recieved_amount,created_at) VALUES('2026-09-05','debit','alice','exchange','USD',50,68,'multiply','USD',50,'AFN',3400,'2026-09-05 10:00:06')");
check(mdelta($bau['d'],mcell('alice','USD')['d'])===50.0,'debit-exchange: customer paid leg debited');
check(mdelta($bca['d'],mcell('company','AFN')['d'])===3400.0 && mdelta($bca['cr'],mcell('company','AFN')['cr'])===0.0,'debit-exchange: company received leg debited');
$_GET=['customer'=>'company','statement_currency'=>'USD','all'=>'1'];
ob_start();render_customer_statement();$html=ob_get_clean();
check(str_contains($html,'رسید از') && str_contains($html,'100.00 USD'),'company exchange paid row shown as جمع/credit under new rule');
// (۷) کمیشن انتقالات: برد → شرکت+/مشتری− ؛ رسید → مشتری+/شرکت− ؛ به ارز معامله
$sa=mcell('alice','USD');$sb=mcell('bob','USD');$sc=mcell('company','USD');
$db->exec("INSERT INTO transactions(date,trans_num,from_account,to_account,amount,currency,from_comm,to_comm,status,created_at) VALUES('2026-09-05','C-21','alice','bob',50,'USD',2,3,'done','2026-09-05 10:00:07')");
check(mdelta($sa['d'],mcell('alice','USD')['d'])===52.0 && mdelta($sa['cr'],mcell('alice','USD')['cr'])===0.0,'from side debited amount + from_comm');
check(mdelta($sb['cr'],mcell('bob','USD')['cr'])===53.0 && mdelta($sb['d'],mcell('bob','USD')['d'])===0.0,'to side credited amount + to_comm');
check(mdelta($sc['cr'],mcell('company','USD')['cr'])===2.0 && mdelta($sc['d'],mcell('company','USD')['d'])===3.0,'company: from_comm جمع / to_comm بنام');
$db->exec("INSERT INTO transactions(date,trans_num,from_account,to_account,amount,currency,status,created_at) VALUES('2026-09-05','C-22','alice','bob',5,'USD','done','2026-09-05 10:00:08')");
$trow=$db->query("SELECT * FROM transactions WHERE trans_num='C-21'")->fetch(PDO::FETCH_ASSOC);
foreach(['C-21','کمیشن برد 2','کمیشن رسید 3'] as $part) check(str_contains(transaction_detail('transaction',$trow),$part),'transaction detail carries '.$part);
$_GET=['customer'=>'alice','statement_currency'=>'USD','all'=>'1'];
ob_start();render_customer_statement();$html=ob_get_clean();
check(str_contains($html,'کمیشن برد انتقال #C-21') && !str_contains($html,'کمیشن برد انتقال #C-22'),'alice: from_comm row with number only when nonzero');
$_GET=['customer'=>'bob','statement_currency'=>'USD','all'=>'1'];
ob_start();render_customer_statement();$html=ob_get_clean();
check(str_contains($html,'کمیشن رسید انتقال #C-21'),'bob: to_comm row with transaction number');
$_GET=['customer'=>'company','statement_currency'=>'USD','all'=>'1'];
ob_start();render_customer_statement();$html=ob_get_clean();
check(str_contains($html,'کمیشن برد انتقال #C-21') && str_contains($html,'کمیشن رسید انتقال #C-21'),'company: both commission sides appear');
// گاردهای سروری «همان ارز» در tests/api-guards/check-guards.mjs تحلیل ایستا می‌شوند.
// (۳/۴) ارز‌محور و فلگ بالاتر: قیمت‌گذاری از قرارداد is_higher
check(ex_base_code()==='AFN','pivot base detected from currency rows');
check(abs(ex_unit_in_base('USD')-68.0)<0.0001,'pivot price: higher flag keeps stored rate as price');
check(abs(ex_unit_in_base('AFN')-1.0)<0.0001,'pivot price of base is one');
check(abs(ex_ratio('USD','AFN')-68.0)<0.0001,'pair ratio matches pivot prices');
$db->exec("INSERT INTO settings(k,v) VALUES('base_currency','USD') ON CONFLICT(k) DO UPDATE SET v='USD'");
// lib/exchange map is memoised per request — settings-only override needs a fresh process;
// the boot-time read is exercised live and covered statically.
$db->exec("DELETE FROM settings WHERE k='base_currency'");
check(ex_rates_map()['USD']['is_higher']===1,'currency map carries the higher-flag');

// (۴) تعویض ارز‌محور: نرخ‌ها بازمقیاس می‌شوند و ارزش واقعی هر ارز حفظ می‌ماند
$db->exec("INSERT INTO currencies(code,name_fa,rate_to_usd,is_higher,formula) VALUES('PKR','کلدار',4.1544117647,0,'divide'),('EUR','یورو',72.08,1,'multiply')");
check(currency_set_base('USD')===true,'pivot switch works');
$cr=fn($c)=>$db->query("SELECT rate_to_usd,is_higher,formula FROM currencies WHERE code='$c'")->fetch(PDO::FETCH_ASSOC);
check((float)$cr('USD')['rate_to_usd']===1.0 && (int)$cr('USD')['is_higher']===0,'new pivot row normalised');
check(abs((float)$cr('AFN')['rate_to_usd']-68.0)<0.001 && (int)$cr('AFN')['is_higher']===0,'AFN re-stored as units-per-pivot (below)');
check(abs((float)$cr('PKR')['rate_to_usd']-282.5)<0.02 && (int)$cr('PKR')['is_higher']===0,'PKR roundtrip rate');
check(abs((float)$cr('EUR')['rate_to_usd']-1.06)<0.0001 && (int)$cr('EUR')['is_higher']===1,'EUR above-pivot re-expression');
check((string)$db->query("SELECT v FROM settings WHERE k='base_currency'")->fetchColumn()==='USD','settings persisted');
check(currency_set_base('FAKE')===false,'unknown pivot rejected');
check(currency_set_base('AFN')===true,'switch back works');
check(abs((float)$cr('AFN')['rate_to_usd']-1.0)<0.0001,'AFN re-based to one');
check(abs((float)$cr('USD')['rate_to_usd']-68.0)<0.001,'USD rate restored');
$db->exec("DELETE FROM currencies WHERE code IN ('PKR','EUR')");

// Zero net amount is still history, not permission to delete.
$db->exec("INSERT INTO journal_entries(account_id,currency,amount,trans_type) VALUES('bob','USD',5,'credit'),('bob','USD',5,'debit')");
check(delete_customer_if_unused($db,'bob')==='used','zero-net account blocked');
check(str_contains(page_html('customers',['delete_result'=>'used']),'در حساب این مشتری معاملاتی وجود دارد که باید قبل از حذف حساب حذف شود.'),'requested message visible');
// User may explicitly remove the transactions first, then delete the empty account.
foreach(customer_transaction_references() as $table=>$cols) $db->exec("DELETE FROM $table");
check(delete_customer_if_unused($db,'alice')==='deleted','deletion possible after all transactions removed');
// ——— تبادل در روزنامچه: جمع ⇒ مبلغ برد آمدِ دخل است (نمی‌رود به بنام) | بنام ⇒ مبلغ رسید رفتِ دخل ———
$coId=company_account_id();
check($coId!=='','company account resolvable for roznamcha test');
// مشتری موجود: alice (USD/AFN). جمع-تبادل: مشتری 100 USD برد می‌دهد و 6800 AFN رسید می‌گیرد
$db->exec("DELETE FROM journal_entries WHERE description LIKE 'roztest%'");
$db->exec("INSERT INTO journal_entries(date,trans_type,account_id,journal_type,description,currency,amount,rate,formula,paid_currency,paid_amount,recieved_currency,recieved_amount,created_at)
  VALUES('2026-09-06','credit','alice','exchange','roztest-jama','AFN',6800,68,'multiply','USD',111,'AFN',6800,'2026-09-06 10:00:01'),
        ('2026-09-06','debit','alice','exchange','roztest-banam','AFN',3400,68,'multiply','USD',50,'AFN',3400,'2026-09-06 10:00:02')");
$ccJ=journal_company_cash(['journal_type'=>'exchange','trans_type'=>'credit','account_id'=>'alice','paid_currency'=>'USD','paid_amount'=>111,'recieved_currency'=>'AFN','recieved_amount'=>6800,'currency'=>'AFN','amount'=>6800]);
check($ccJ['in_cur']==='USD' && $ccJ['in_amt']==111.0 && $ccJ['out_amt']==0.0,'cash(جمع-تبادل): مبلغ برد = ورود نقد به دخل');
$ccB=journal_company_cash(['journal_type'=>'exchange','trans_type'=>'debit','account_id'=>'alice','paid_currency'=>'USD','paid_amount'=>50,'recieved_currency'=>'AFN','recieved_amount'=>3400,'currency'=>'AFN','amount'=>3400]);
check($ccB['out_cur']==='AFN' && $ccB['out_amt']==3400.0 && $ccB['in_amt']==0.0,'cash(بنام-تبادل): مبلغ رسید = خروج نقد از دخل');
// اثر واقعی روی روزنامچه: نخست day-رکوردها پاک شوند تا فقط این دو سطر بمانند
$db->exec("CREATE TABLE IF NOT EXISTS _roz_keep AS SELECT 'keep'");
$db->exec("CREATE TEMP TABLE _jz AS SELECT * FROM journal_entries");
$db->exec("DELETE FROM journal_entries");
$db->exec("INSERT INTO journal_entries SELECT * FROM _jz WHERE description LIKE 'roztest%'");
$s0=cash_sums_by_date('2026-09-06');
check(abs(($s0['USD']??0) - 111) < 0.0001,'roznamcha daily: USD +111 در جمع');
check(abs(($s0['AFN']??0) - (-3400)) < 0.0001,'roznamcha daily: AFN -3400 در بنام');
$db->exec("DELETE FROM journal_entries");
$db->exec("INSERT INTO journal_entries SELECT * FROM _jz");
$db->exec("DROP TABLE _jz");

echo "$checks customer/detail checks passed\n";
