<?php
require_once __DIR__.'/../config.php';
api_require_admin();
$code = strtoupper(trim($_POST['code'] ?? ''));
$name = trim($_POST['name_fa'] ?? '');
$rate = (float)($_POST['rate'] ?? 0);
$hi = (int)!!($_POST['is_higher'] ?? 0);
$formula = $hi ? 'multiply' : 'divide';
if ($code !== '' && $name !== '') {
  db()->prepare("UPDATE currencies SET name_fa=?, rate_to_usd=?, formula=?, is_higher=? WHERE code=?")
    ->execute([$name, $rate, $formula, $hi, $code]);
  log_activity('Currency Edit: '.$code, 'Settings');
}
header('Location: ../index.php?page=currencies');
