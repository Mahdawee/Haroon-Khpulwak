<?php
require __DIR__.'/bootstrap.php';
$case=$argv[1]??'pending-cancelled';[$old,$new]=explode('-',$case);
seed(1,'company','rec_hawala_without_account',$old);$before=row(1);
$_GET=['t'=>'rec','id'=>1,'s'=>$new];
ob_start();register_shutdown_function(function()use($before,$case){ob_end_clean();$ok=http_response_code()===422&&row(1)===$before;echo ($ok?'PASS':'FAIL')." old received status route blocked: $case\n";if(!$ok)exit(1);});
$source=str_replace("require_once __DIR__.'/../config.php';",'',file_get_contents(BASE_DIR.'/api/hawala_status.php'));eval('?>'.$source);
