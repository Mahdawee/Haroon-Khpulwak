<?php
require __DIR__.'/bootstrap.php';
seed(1);
// Test-only actual page fixture; no live database and no real personal information.
$mode=$argv[1]??'';
if(in_array($mode,['done','edit','print','print-long'],true))execute_test(1,'company',[],[rec_document_data('fingerprint',base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aH0sAAAAASUVORK5CYII='))]);
if($mode==='bulk')$db->exec("UPDATE rec_hawala SET status='done',to_account='company' WHERE id=1");
if(($argv[2]??'')==='full' && !str_starts_with($mode,'print')){require_once BASE_DIR.'/lib/exchange.php';$page='rec_execute';$page_title='اجرای حواله';include BASE_DIR.'/partials/header.php';}
if($mode==='print-long')$db->prepare('UPDATE rec_executions SET notes=? WHERE hawala_id=1')->execute([str_repeat('R',1500)]);
echo render_page(str_starts_with($mode,'print')?'rec_execute_print':'rec_execute',['id'=>1,'edit'=>in_array($mode,['edit','bulk'],true)?'1':'0']);

if(($argv[2]??'')==='full' && !str_starts_with($mode,'print'))include BASE_DIR.'/partials/footer.php';
