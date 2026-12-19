<?php
require_once __DIR__.'/../config.php';
require_login();
if (($_SESSION['user']['role'] ?? '') === 'viewer') { http_response_code(403); exit('⛔ فقط خواندن'); }
$id=$_GET['id']??''; $hide=(int)($_GET['hide']??1);
if($id!=='') db()->prepare("UPDATE customers SET hide_balance=? WHERE id=?")->execute([$hide,$id]);
header('Location: '.($_SERVER['HTTP_REFERER']??'../index.php?page=balance'));
echo '<script>history.back()</script>';
