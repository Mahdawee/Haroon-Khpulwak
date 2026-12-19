<?php
declare(strict_types=1);
namespace RecTest;
use PDO;
define('BASE_DIR',dirname(__DIR__,2));define('APP_NAME','TEST');
require BASE_DIR.'/lib/rec_execution.php';
require BASE_DIR.'/db.php'; // No live database bootstrap or calls to the global db().
function db(): PDO{return $GLOBALS['testdb'];}
function header(string $value,bool $replace=true,int $code=0):void{if($code)$GLOBALS['status']=$code;}
function http_response_code(?int $code=null){if($code!==null)$GLOBALS['status']=$code;return $GLOBALS['status'];}
$testdb=new PDO('sqlite::memory:');$testdb->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$testdb->exec(file_get_contents(BASE_DIR.'/schema.sql'));\db_migrate($testdb);
$testdb->exec("INSERT INTO customers(id,code) VALUES('company','1'),('agent','2');INSERT INTO rec_hawala(id,hawala_num,from_account,rec_type,status,send_amount,send_currency) VALUES(1,'R1','agent','rec_hawala_without_account','pending',100,'USD')");
$config=file_get_contents(BASE_DIR.'/config.php');eval('namespace RecTest; use \\PDO; use \\Throwable; '.substr($config,strpos($config,'function e(')));
$_SESSION=['user'=>['id'=>1,'name'=>'Tester','role'=>'admin'],'rec_execute_csrf'=>'token'];
$_SERVER=['REQUEST_METHOD'=>'POST'];$_POST=['csrf'=>'token','id'=>'1','to_account'=>'company'];
$undoEndpoint=($argv[2]??'')==='undo';
$editEndpoint=($argv[2]??'')==='edit'||$undoEndpoint;
if($editEndpoint)$testdb->exec("UPDATE rec_hawala SET status='done',to_account='company' WHERE id=1");
$_POST+=['recipient_name'=>'Receiver','phone'=>'+93700123456','tazkira'=>'123-45','execution_date'=>'2024-01-02','mode'=>'cash','confirmed'=>'1','version'=>\rec_execution_version($testdb->query('SELECT * FROM rec_hawala WHERE id=1')->fetch(PDO::FETCH_ASSOC))];
$_FILES=[];
$case=$argv[1]??'success';$status=200;$expected=200;
switch($case){
case 'guest':unset($_SESSION['user']);$expected=401;break;
case 'viewer':$_SESSION['user']['role']='viewer';$expected=403;break;
case 'manager':$_SESSION['user']['role']='manager';break;
case 'method':$_SERVER['REQUEST_METHOD']='GET';$expected=405;break;
case 'csrf':$_POST['csrf']='bad';$expected=403;break;
case 'csrf-array':$_POST['csrf']=[];$expected=403;break;
case 'invalid':$_POST['id']='1 OR 1=1';$expected=422;break;
case 'array-id':$_POST['id']=[];$expected=422;break;
case 'array-target':$_POST['to_account']=[];$expected=422;break;
case 'missing':$_POST['id']='999';$expected=404;break;
case 'target':$_POST['mode']='account';$_POST['to_account']='unknown';$expected=422;break;
case 'same-account':$_POST['mode']='account';$_POST['to_account']='agent';$expected=422;break;
case 'pending':$testdb->exec("UPDATE rec_hawala SET status='pending'");$expected=409;break;
case 'done':$testdb->exec("UPDATE rec_hawala SET status='done'");$expected=409;break;
case 'cancelled':$testdb->exec("UPDATE rec_hawala SET status='cancelled'");$expected=409;break;
case 'large':$_SERVER['CONTENT_LENGTH']=13*1024*1024;$expected=413;break;
case 'discarded':$_POST=[];$_SERVER['CONTENT_LENGTH']=100;$expected=413;break;
case 'name':$_POST['recipient_name']='';$expected=422;break;
case 'long-name':$_POST['recipient_name']=str_repeat('A',151);$expected=422;break;
case 'long-notes':$_POST['notes']=str_repeat('A',1501);$expected=422;break;
case 'invalid-utf8':$_POST['recipient_name']="\xC3(";$expected=422;break;
case 'invalid-phone-utf8':$_POST['phone']="\xC3(";$expected=422;break;
case 'phone':$_POST['phone']='bad';$expected=422;break;
case 'tazkira':$_POST['tazkira']='';$expected=422;break;
case 'date':$_POST['execution_date']='2024-02-30';$expected=422;break;
case 'future':$_POST['execution_date']='2999-01-01';$expected=422;break;
case 'mode':$_POST['mode']='other';$expected=422;break;
case 'confirmation':$_POST['confirmed']='0';$expected=422;break;
case 'stale':$_POST['version']=str_repeat('a',64);$expected=409;break;
case 'repassed':$testdb->exec("UPDATE rec_hawala SET status='cancelled';UPDATE rec_hawala SET status='pending';UPDATE rec_hawala SET status='done'");$expected=409;break;
case 'file':$_FILES=['photo'=>['error'=>UPLOAD_ERR_PARTIAL]];$expected=422;break;
case 'fake-upload':$_FILES=['photo'=>['error'=>UPLOAD_ERR_OK,'tmp_name'=>__FILE__]];$expected=422;break;
case 'log-failure':$testdb->exec("CREATE TRIGGER fail_log BEFORE INSERT ON hawala_status_log BEGIN SELECT RAISE(ABORT,'test failure'); END");$expected=500;break;
}
$before=$testdb->query('SELECT * FROM rec_hawala')->fetchAll(PDO::FETCH_ASSOC);ob_start();
register_shutdown_function(function()use($expected,$case,$before,$editEndpoint,$undoEndpoint){
$body=ob_get_clean();$data=json_decode($body,true);$db=db();$after=$db->query('SELECT * FROM rec_hawala')->fetchAll(PDO::FETCH_ASSOC);$logs=(int)$db->query('SELECT COUNT(*) FROM hawala_status_log')->fetchColumn();
$history=(int)$db->query('SELECT COUNT(*) FROM rec_executions')->fetchColumn();
$financial=$expected===200 && $undoEndpoint ? ($after[0]['status']==='pending'&&$after[0]['to_account']===''&&$logs===1&&$history===0) : ($expected===200 ? ($after[0]['status']==='done'&&$after[0]['to_account']==='company'&&$logs===1&&$history===1) : ($before===$after&&$logs===0&&$history===0));
if($GLOBALS['status']!==$expected||!is_array($data)||($data['ok']??null)!==($expected===200)||!$financial){echo "FAIL execution API $case: HTTP ".$GLOBALS['status']." body: $body\n";exit(1);}
echo "PASS ".($undoEndpoint?'undo':($editEndpoint?'revision':'execution'))." API $case ($expected)\n";
});
$source=file_get_contents(BASE_DIR.'/api/'.($undoEndpoint?'undo_rec_execution.php':($editEndpoint?'update_rec_execution.php':'execute_rec.php')));$source=str_replace("require_once __DIR__.'/../config.php';",'',$source);$source=preg_replace('/^<\?php\s*/','',$source);
eval('namespace RecTest; use \\Throwable; use \\OutOfBoundsException; use \\DomainException; use \\InvalidArgumentException; '.$source);
