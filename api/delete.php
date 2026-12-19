<?php
require_once __DIR__.'/../config.php';
require_login();
if (($_SESSION['user']['role'] ?? '') === 'viewer') { http_response_code(403); exit('⛔ فقط خواندن'); }
if (($_GET['t'] ?? '') === 'user') require_admin();
$t=$_GET['t']??''; $id=$_GET['id']??'';
$map=['journal'=>'journal_entries','transaction'=>'transactions','sent'=>'sent_hawala','rec'=>'rec_hawala','exchange'=>'exchanges','cheque'=>'cheques','expense'=>'expenses','customer'=>'customers','user'=>'users','expcat'=>'expense_categories','channel'=>'channels','branch'=>'branches','partner'=>'partners','agent'=>'agents','opening'=>'opening_balances'];
// حذف ارز: فقط ادمین + اگر در تراکنش‌ها استفاده شده باشد، بلاک شود
if (($t === 'currency') && $id !== '') {
  require_admin();
  $db = db();
  $uses = 0;
  foreach ([
    "SELECT COUNT(*) FROM opening_balances WHERE currency=" . $db->quote($id),
    "SELECT COUNT(*) FROM journal_entries WHERE currency=" . $db->quote($id),
    "SELECT COUNT(*) FROM transactions WHERE currency=" . $db->quote($id),
    "SELECT COUNT(*) FROM exchanges WHERE purchase_currency=" . $db->quote($id) . " OR sale_currency=" . $db->quote($id),
    "SELECT COUNT(*) FROM cheques WHERE currency=" . $db->quote($id),
    "SELECT COUNT(*) FROM expenses WHERE currency1=" . $db->quote($id) . " OR currency2=" . $db->quote($id),
  ] as $q) { $uses += (int)$db->query($q)->fetchColumn(); }
  if ($uses === 0) {
    $db->prepare("DELETE FROM currencies WHERE code=?")->execute([$id]);
    log_activity("Delete currency #$id", 'Delete');
  }
  header('Location: ../index.php?page=currencies' . ($uses > 0 ? '&err=used' : ''));
  exit;
}
// Customer deletion is always guarded on the server, including direct URLs.
if ($t === 'customer' && $id !== '') {
  require_once BASE_DIR.'/lib/customer_guard.php';
  try {
    $result = delete_customer_if_unused(db(), (string)$id);
    if ($result === 'deleted') log_activity("Delete customer #$id", 'Delete');
  } catch (Throwable $e) {
    error_log('Customer deletion failed: '.$e->getMessage());
    $result = 'error';
  }
  header('Location: ../index.php?page=customers&delete_result='.rawurlencode($result));
  exit;
}
if(isset($map[$t]) && $id!==''){
  if($t==='user'){ db()->prepare("DELETE FROM users WHERE id=? AND username NOT IN ('admin')")->execute([$id]); }
  else db()->prepare("DELETE FROM {$map[$t]} WHERE id=?")->execute([$id]);
  log_activity("Delete $t #$id",'Delete');
}
header('Location: '.($_SERVER['HTTP_REFERER'] ?? '../index.php'));
echo '<script>history.back()</script>';
