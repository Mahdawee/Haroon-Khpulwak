<?php
require_once __DIR__.'/../config.php';
log_activity('Logout: '.($_SESSION['user']['username']??''),'Login');
session_destroy();
header('Location: ../index.php?page=login');
