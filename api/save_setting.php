<?php
require_once __DIR__.'/../config.php';
api_require_admin();
$k=$_POST['k']??''; $v=$_POST['v']??'';
if($k!=='') db()->prepare("INSERT INTO settings(k,v) VALUES(?,?) ON CONFLICT(k) DO UPDATE SET v=excluded.v")->execute([$k,$v]);
log_activity('Setting: '.$k,'Settings');
header('Location: '.($_SERVER['HTTP_REFERER']??'../index.php?page=settings'));
