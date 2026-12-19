<?php
declare(strict_types=1);
namespace PrivateTest;
use PDO;
define('BASE_DIR',dirname(__DIR__,2));define('APP_NAME','TEST');
require BASE_DIR.'/db.php';
function db():PDO{return $GLOBALS['testdb'];}
function header(string $h,bool $replace=true,int $code=0):void{$GLOBALS['headers'][]=$h;if($code)$GLOBALS['status']=$code;}
function http_response_code(?int $code=null){if($code!==null)$GLOBALS['status']=$code;return $GLOBALS['status'];}
$testdb=new PDO('sqlite::memory:');$testdb->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$testdb->exec(file_get_contents(BASE_DIR.'/schema.sql'));\db_migrate($testdb);
$config=file_get_contents(BASE_DIR.'/config.php');eval('namespace PrivateTest; use \\PDO; use \\Throwable; '.substr($config,strpos($config,'function e(')));
$_SESSION=['user'=>['id'=>1,'role'=>'admin','name'=>'Tester']];$_GET=['id'=>'1'];$status=200;$headers=[];$expected=200;
$png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aH0sAAAAASUVORK5CYII=');
$testdb->exec("INSERT INTO rec_hawala(id) VALUES(1);INSERT INTO rec_executions(id,hawala_id,execution_date,mode,to_account,recipient_name,phone,tazkira,snapshot,created_by,created_at) VALUES(1,1,'2024-01-03','cash','company','Receiver','1234567','TZ','{}','Tester','2024-01-03')");
$s=$testdb->prepare("INSERT INTO rec_execution_files(id,execution_id,kind,mime,size,sha256,content) VALUES(1,1,'fingerprint','image/png',?,?,?)");$s->bindValue(1,strlen($png));$s->bindValue(2,hash('sha256',$png));$s->bindValue(3,$png,PDO::PARAM_LOB);$s->execute();
$case=$argv[1]??'document';$endpoint=str_starts_with($case,'backup')?'backup':'rec_document';
if(str_contains($case,'guest')){unset($_SESSION['user']);$expected=401;}
elseif(str_contains($case,'viewer')){$_SESSION['user']['role']='viewer';$expected=403;}
elseif(str_contains($case,'manager')){$_SESSION['user']['role']='manager';if($endpoint==='backup')$expected=403;}
elseif($case==='missing'){$_GET['id']='9';$expected=404;}
elseif($case==='array'){$_GET['id']=[];$expected=404;}
elseif($case==='orphan'){$testdb->exec('DELETE FROM rec_executions WHERE id=1');$expected=404;}
elseif($case==='undone'){
 require BASE_DIR.'/lib/rec_undo.php';
 $testdb->exec("UPDATE rec_hawala SET status='done',execution_record_id=1 WHERE id=1");
 $r=$testdb->query('SELECT * FROM rec_hawala WHERE id=1')->fetch(PDO::FETCH_ASSOC);
 \undo_rec_execution($testdb,1,['version'=>\rec_execution_version($r),'confirmed'=>'1'],'Tester');$expected=404;
}
elseif($case==='bad-mime'){$testdb->exec("UPDATE rec_execution_files SET mime='text/html'");$expected=404;}
ob_start();register_shutdown_function(function()use($case,$expected,$endpoint,$png){
$body=ob_get_clean();$ok=$GLOBALS['status']===$expected;
if($expected===200){
 if($endpoint==='rec_document'){$ok=$ok&&$body===$png&&in_array('X-Content-Type-Options: nosniff',$GLOBALS['headers'],true)&&str_contains(implode('\n',$GLOBALS['headers']),'attachment; filename=');}
 else{$path=tempnam(sys_get_temp_dir(),'restore-test-');file_put_contents($path,$body);try{$restored=new PDO('sqlite:'.$path);$ok=$ok&&$restored->query('SELECT content FROM rec_execution_files WHERE id=1')->fetchColumn()===$png;}catch(\Throwable $e){$ok=false;}finally{$restored=null;unlink($path);}}
}else{$ok=$ok&&!str_contains($body,$png);}
echo ($ok?'PASS':'FAIL')." private API $case ($expected)\n";if(!$ok){echo substr($body,0,200);exit(1);}
});
$source=file_get_contents(BASE_DIR.'/api/'.$endpoint.'.php');$source=str_replace("require_once __DIR__.'/../config.php';",'',$source);$source=preg_replace('/^<\?php\s*/','',$source);eval('namespace PrivateTest; use \\PDO; use \\Throwable; '.$source);
