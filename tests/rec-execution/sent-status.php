<?php
require __DIR__.'/bootstrap.php';
$db->exec("INSERT INTO sent_hawala(id,status) VALUES(1,'pending')");
$_GET=['t'=>'sent','id'=>'1','s'=>'done'];
ob_start();register_shutdown_function(function(){ $body=ob_get_clean();$ok=http_response_code()===422 && db()->query('SELECT status FROM sent_hawala WHERE id=1')->fetchColumn()==='pending';echo ($ok?'PASS':'FAIL')." sent execution action rejected without mutation\n";if(!$ok)exit(1);});
$source=str_replace("require_once __DIR__.'/../config.php';",'',file_get_contents(BASE_DIR.'/api/hawala_status.php'));eval('?>'.$source);
