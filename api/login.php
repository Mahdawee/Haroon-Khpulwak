<?php
require_once __DIR__.'/../config.php';
$u = $_POST['username'] ?? '';
$p = $_POST['password'] ?? '';
$st = db()->prepare("SELECT * FROM users WHERE username=?");
$st->execute([$u]);
$row = $st->fetch(PDO::FETCH_ASSOC);
if ($row && password_verify($p, $row['password'])) {
  $_SESSION['user'] = ['id'=>$row['id'],'name'=>$row['name'],'username'=>$row['username'],'role'=>$row['role']];
  log_activity('Login: '.$row['username'],'Login');
  header('Location: ../index.php?page=dashboard');
} else {
  header('Location: ../index.php?page=login&err=1');
}
