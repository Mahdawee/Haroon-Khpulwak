<?php
require __DIR__.'/bootstrap.php';
seed(1);execute_test(1);
$case=$argv[1]??'admin';$expected=200;
$_GET=['id'=>1];
if($case==='guest'){unset($_SESSION['user']);$expected=403;}
elseif($case==='viewer'){$_SESSION['user']['role']='viewer';$expected=403;}
elseif($case==='manager'){$_SESSION['user']['role']='manager';}
elseif($case==='missing'){$_GET['id']=999;$expected=404;}
ob_start();register_shutdown_function(function()use($expected,$case){$body=ob_get_clean();$status=http_response_code()?:200;$ok=$status===$expected&&($expected===200?str_contains($body,'1403-123-456'):!str_contains($body,'1403-123-456'));echo ($ok?'PASS':'FAIL')." print access $case ($expected)\n";if(!$ok)exit(1);});
include BASE_DIR.'/pages/rec_execute_print.php';
