<?php
require_once __DIR__.'/../config.php';
api_require_write();
$name=trim($_POST['name']??'');
if($name!=='') db()->prepare("INSERT INTO expense_categories(name) VALUES(?)")->execute([$name]);
log_activity('ExpenseCategory New: '.$name,'Settings');
header('Location: ../index.php?page=expense_categories');
