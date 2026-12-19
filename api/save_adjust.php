<?php
require_once __DIR__.'/../config.php';
api_require_write();
foreach(($_POST['plus']??[]) as $cur=>$v) db()->prepare("INSERT INTO settings(k,v) VALUES(?,?) ON CONFLICT(k) DO UPDATE SET v=excluded.v")->execute(['adj_plus_'.$cur,(string)(float)$v]);
foreach(($_POST['minus']??[]) as $cur=>$v) db()->prepare("INSERT INTO settings(k,v) VALUES(?,?) ON CONFLICT(k) DO UPDATE SET v=excluded.v")->execute(['adj_minus_'.$cur,(string)(float)$v]);
log_activity('Balance adjustments','Settings');
header('Location: ../index.php?page=balance');
