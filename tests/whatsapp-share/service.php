<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/whatsapp_share/service.php';
$db = new PDO('sqlite::memory:');$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec(file_get_contents(dirname(__DIR__,2).'/schema.sql'));
$st=$db->prepare('INSERT INTO sent_hawala(id,date,hawala_num,sender,receiver,send_currency,send_amount,rec_currency,rec_amount,rate,hawala_is_rate,province,description,status,from_account,to_account,dr_comm,dr_comm_cur) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
$st->execute([1,'2026-09-19','H-100','احمد','محمود','USD',100,'AFN',6800,68,'exchange','کابل','PRIVATE NOTE','pending','SECRET-ACC1','SECRET-ACC2',987,'USD']);
$st->execute([2,'2026-09-19','H-101','Sender','Receiver','USD',20,'USD',20,1,'simple','Bucharest','','done','A','B',0,'']);
$st->execute([3,'2026-09-19','CANCELLED','Sender','Receiver','USD',20,'USD',20,1,'simple','','','cancelled','A','B',0,'']);
$n=0;
function ck($value,$label){global $n;if(!$value)throw new RuntimeException($label);$n++;}
ck(wa_share_ids(['2',1,2])===[2,1],'unique IDs preserve selected order');
foreach([null,[],[0],[-1],['1 OR 1=1'],[true],[1.5],array_fill(0,51,1),['99999999999999']] as $bad){try{wa_share_ids($bad);ck(false,'bad IDs accepted');}catch(InvalidArgumentException $e){ck(true,'bad IDs rejected');}}
$before=$db->query('SELECT * FROM sent_hawala ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$p=wa_share_preview($db,[2,1]);
ck(!isset($p['combined']),'no combined message in API response');
ck(!str_contains($p['items'][0]['text'],'H-100') && !str_contains($p['items'][1]['text'],'H-101'),'one hawala per message');
ck(array_column($p['items'],'id')===[2,1],'message order');
ck(str_contains($p['items'][1]['text'],'6,800.00 AFN')&&str_contains($p['items'][1]['text'],'نرخ: 68'),'exchange amounts/rate');
ck(!str_contains($p['items'][0]['text'],'نرخ:'),'simple message minimal');
foreach(['SECRET-ACC','PRIVATE NOTE','987','from_account','کمیشن'] as $secret)ck(!str_contains($p['items'][1]['text'],$secret),'no internal field '.$secret);
ck(str_contains(wa_share_preview($db,[1],true)['items'][0]['text'],'PRIVATE NOTE'),'notes opt-in only');
foreach([[1,9],[3],[1,3]] as $ids){try{wa_share_preview($db,$ids);ck(false,'invalid batch accepted');}catch(InvalidArgumentException $e){ck(true,'missing/cancelled batch rejected');}}
ck($before===$db->query('SELECT * FROM sent_hawala ORDER BY id')->fetchAll(PDO::FETCH_ASSOC),'no status or financial changes');
putenv('SARAFI_WHATSAPP_SHARE=0');$cfg=require dirname(__DIR__,2).'/modules/whatsapp_share/config.php';ck(!$cfg['enabled'],'env disables module');putenv('SARAFI_WHATSAPP_SHARE');
$api=file_get_contents(dirname(__DIR__,2).'/modules/whatsapp_share/api.php');
foreach(['api_require_write()',"REQUEST_METHOD",'hash_equals','8192',"options['enabled']"] as $gate)ck(str_contains($api,$gate),'API gate: '.$gate);
$mount=file_get_contents(dirname(__DIR__,2).'/pages/sent_hawala.php');ck(str_contains($mount,'if (is_file($waShareMount)) include $waShareMount;'),'removal-safe integration');
echo "$n WhatsApp preview checks passed\n";
