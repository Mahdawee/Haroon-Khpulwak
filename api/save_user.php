<?php
require_once __DIR__.'/../config.php';
api_require_admin();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { header('Location: ../index.php?page=users'); exit; }
$name=$_POST['name']??''; $username=$_POST['username']??''; $role=$_POST['role']??'viewer';
if(!in_array($role,['admin','manager','viewer'])) $role='viewer';
if(!$name||!$username||empty($_POST['password'])){ header('Location: ../index.php?page=users'); exit; }
try {
  db()->prepare("INSERT INTO users(name,username,password,role) VALUES(?,?,?,?)")
    ->execute([$name,$username,password_hash($_POST['password'],PASSWORD_DEFAULT),$role]);
  log_activity('User New: '.$username,'User');
} catch (Throwable $t) {}
header('Location: ../index.php?page=users');
