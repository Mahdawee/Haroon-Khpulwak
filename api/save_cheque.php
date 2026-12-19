<?php
require_once __DIR__.'/../config.php';
api_require_write();
$db=db();
$db->prepare("INSERT INTO cheques(date,cheque_num,account_id,currency,amount,description,created_at) VALUES(?,?,?,?,?,?,?)")
->execute([$_POST['date']??today(),$_POST['cheque_num']??'',$_POST['account_id']??'',$_POST['currency']??'',(float)($_POST['amount']??0),$_POST['description']??'',date('Y-m-d H:i:s')]);
log_activity('Cheque New','Cheques');
echo json_encode(['ok'=>true]);
