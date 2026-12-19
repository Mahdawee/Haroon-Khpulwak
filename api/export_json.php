<?php
// دانلود JSON همه دیتا (سینک)
require_once __DIR__.'/../config.php';
api_require_login();
$db=db(); $out=['date'=>date('c')];
foreach(['currencies','customers','opening_balances','journal_entries','transactions','sent_hawala','rec_hawala','exchanges','cheques','expenses','expense_categories','channels','branches','partners','agents','morning_rates','settings'] as $t){
  try{ $out[$t]=$db->query("SELECT * FROM $t")->fetchAll(PDO::FETCH_ASSOC); }catch(Throwable $e){ $out[$t]=[]; }
}
header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="sarafi-sync-'.date('Ymd').'.json"');
echo json_encode($out, JSON_UNESCAPED_UNICODE);
