<?php
declare(strict_types=1);
namespace WaTest;
use PDO;
// Execute the real endpoint/auth helpers against isolated SQLite and a fake HTTP
// environment; config.php's application bootstrap is deliberately not executed.
$root=dirname(__DIR__,2);
$case=$argv[1] ?? 'success';
$status=200;
function header(string $value, bool $replace=true, int $code=0): void { if($code) $GLOBALS['status']=$code; }
function http_response_code(?int $code=null) { if($code!==null)$GLOBALS['status']=$code;return $GLOBALS['status']; }
function file_get_contents($path, $include=false, $context=null, $offset=0, $length=null) {
  if($path==='php://input')return substr($GLOBALS['body'],$offset,$length??strlen($GLOBALS['body']));
  return \file_get_contents($path,$include,$context,$offset,$length);
}
function db(): PDO { return $GLOBALS['db']; }
$db=new PDO('sqlite::memory:');$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec(\file_get_contents($root.'/schema.sql'));
$db->exec("INSERT INTO sent_hawala(id,date,hawala_num,sender,receiver,send_currency,send_amount,rec_currency,rec_amount,status) VALUES(1,'2026-09-19','H1','Alice','Bob','USD',100,'USD',100,'pending')");
$config=\file_get_contents($root.'/config.php');
eval('namespace WaTest; use \\PDO; use \\Throwable; '.substr($config,strpos($config,'function e(')));
$_SESSION=['user'=>['id'=>1,'name'=>'Test','role'=>'admin'],'wa_share_csrf'=>'valid-token'];
$_SERVER=['REQUEST_METHOD'=>'POST','HTTP_X_CSRF_TOKEN'=>'valid-token'];
$body='{"ids":[1],"include_note":false}';$expected=200;
switch($case){
 case 'guest':unset($_SESSION['user']);$expected=401;break;
 case 'viewer':$_SESSION['user']['role']='viewer';$expected=403;break;
 case 'method':$_SERVER['REQUEST_METHOD']='GET';$expected=405;break;
 case 'csrf':$_SERVER['HTTP_X_CSRF_TOKEN']='wrong';$expected=403;break;
 case 'disabled':putenv('SARAFI_WHATSAPP_SHARE=0');$expected=404;break;
 case 'invalid':$body='{"ids":["1 OR 1=1"]}';$expected=422;break;
 case 'large':$body=str_repeat(' ',9000);$expected=413;break;
 case 'cancelled':$db->exec("UPDATE sent_hawala SET status='cancelled'");$expected=422;break;
 case 'missing':$body='{"ids":[9]}';$expected=422;break;
}
$before=$db->query('SELECT * FROM sent_hawala')->fetchAll(PDO::FETCH_ASSOC);
ob_start();
register_shutdown_function(function()use($case,$expected,$before){
 $body=ob_get_clean();$data=json_decode($body,true);
 $unchanged=$before===db()->query('SELECT * FROM sent_hawala')->fetchAll(PDO::FETCH_ASSOC);
 $ok=$GLOBALS['status']===$expected&&is_array($data)&&($data['ok']??null)===($expected===200)&&$unchanged;
 if(!$ok){echo "FAIL API $case: HTTP ".$GLOBALS['status']." body: $body\n";exit(1);}
 echo "PASS API $case ($expected), financial rows unchanged\n";
});
$source=\file_get_contents($root.'/modules/whatsapp_share/api.php');
$source=str_replace("require_once dirname(__DIR__,2).'/config.php';",'',$source);
$source=str_replace('__DIR__',var_export($root.'/modules/whatsapp_share',true),$source);
$source=preg_replace('/^<\?php\s*/','',$source);
eval('namespace WaTest; use \\Throwable; use \\InvalidArgumentException; use \\JsonException; '.$source);
