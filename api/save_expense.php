<?php
require_once __DIR__.'/../config.php';
api_require_write();
$db=db();
$db->prepare("INSERT INTO expenses(date,ex_type,title,category,currency1,amount1,currency2,amount2,description,created_at) VALUES(?,?,?,?,?,?,?,?,?,?)")
->execute([$_POST['date']??today(),$_POST['ex_type']??'simple_expense',$_POST['title']??'',$_POST['category']??'مصارف متفرقه',$_POST['currency1']??'',(float)($_POST['amount1']??0),$_POST['currency2']??'',(float)($_POST['amount2']??0),$_POST['description']??'',date('Y-m-d H:i:s')]);
log_activity('Expense New','Expenses');
echo json_encode(['ok'=>true]);
