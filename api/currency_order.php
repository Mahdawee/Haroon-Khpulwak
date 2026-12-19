<?php
require_once __DIR__.'/../config.php';
api_require_admin();
$code = strtoupper(trim($_GET['code'] ?? ''));
$dir = ($_GET['dir'] ?? '') === 'down' ? 'down' : 'up';
if ($code !== '') {
  $list = db()->query("SELECT code, sort_order FROM currencies ORDER BY sort_order, code")->fetchAll(PDO::FETCH_ASSOC);
  $idx = null;
  foreach ($list as $i => $r) if ($r['code'] === $code) { $idx = $i; break; }
  if ($idx !== null) {
    $swap = $dir === 'up' ? $idx - 1 : $idx + 1;
    if (isset($list[$swap])) {
      $a = $list[$idx]; $b = $list[$swap];
      $db = db();
      $db->prepare("UPDATE currencies SET sort_order=? WHERE code=?")->execute([$b['sort_order'], $a['code']]);
      $db->prepare("UPDATE currencies SET sort_order=? WHERE code=?")->execute([$a['sort_order'], $b['code']]);
      log_activity("Currency Order: $code $dir", 'Settings');
    }
  }
}
header('Location: ../index.php?page=currencies');
