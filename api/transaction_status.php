<?php
require_once __DIR__.'/../config.php';
require_login();
if (($_SESSION['user']['role'] ?? '') === 'viewer') { http_response_code(403); exit('⛔ فقط خواندن'); }
$id=(int)($_GET['id']??0); $s=$_GET['s']??'done';
if($id) db()->prepare("UPDATE transactions SET status=? WHERE id=?")->execute([$s,$id]);
log_activity("Transaction #$id -> $s",'Transaction');
header('Location: '.($_SERVER['HTTP_REFERER']??'../index.php?page=transactions'));
echo '<script>history.back()</script>';
