<?php
// نمبر بعدی مسلسل: حواله دریافتی هر نمایندگی / حواله ارسالی / معامله / کود مشتری
require_once __DIR__.'/../config.php';
api_require_login();
header('Content-Type: application/json; charset=utf-8');
$t = $_GET['t'] ?? '';
$next = 1; $next_label = '1';
/** از فهرست نمبرحواله‌های یک نمایندگی، نمبر بعدی را می‌سازد.
 *  '21' → 22  |  'R-2026-0010' → 'R-2026-0011' (پیشوند و تعداد صفر حفظ می‌شود) */
function hawala_next_from(array $nums): array {
  $tail = 0; $prefix = null; $pad = 0;
  foreach ($nums as $hn) {
    $hn = trim((string)$hn);
    if ($hn === '') continue;
    if (preg_match('/^(.*?)(\d+)$/', $hn, $m)) {
      $v = (int)$m[2];
      if ($v > $tail) { $tail = $v; $prefix = $m[1]; $pad = strlen($m[2]); }
    }
  }
  if ($tail <= 0) return [1, '1'];
  $n = $tail + 1;
  $label = ($prefix === null || $prefix === '')
    ? (string)$n
    : $prefix . str_pad((string)$n, max($pad, strlen((string)$n)), '0', STR_PAD_LEFT);
  return [$n, $label];
}
try {
  if ($t === 'rec') {
    // مسلسل هر نمایندگی جدا: بعد از آخرین حواله همان نمایندگی
    $from = $_GET['from'] ?? '';
    if ($from !== '') {
      $st = db()->prepare("SELECT hawala_num FROM rec_hawala WHERE from_account=? ORDER BY id");
      $st->execute([$from]);
    } else {
      $st = db()->query("SELECT hawala_num FROM rec_hawala ORDER BY id");
    }
    [$next, $next_label] = hawala_next_from($st->fetchAll(PDO::FETCH_COLUMN));
  } elseif ($t === 'sent') {
    // مسلسل هر نمایندگی جدا: بعد از آخرین حواله ارسالی همان نمایندگی (به کجا)
    $to = $_GET['to'] ?? '';
    if ($to !== '') {
      $st = db()->prepare("SELECT hawala_num FROM sent_hawala WHERE to_account=? ORDER BY id");
      $st->execute([$to]);
    } else {
      $st = db()->query("SELECT hawala_num FROM sent_hawala ORDER BY id");
    }
    [$next, $next_label] = hawala_next_from($st->fetchAll(PDO::FETCH_COLUMN));
  } elseif ($t === 'trans') {
    $m = db()->query("SELECT MAX(CAST(trans_num AS INTEGER)) FROM transactions")->fetchColumn();
    $next = ($m === false || $m === null) ? 1 : ((int)$m + 1);
  } elseif ($t === 'customer') {
    $next = (int)next_customer_code();
  } else {
    http_response_code(400); echo json_encode(['ok'=>false,'error'=>'bad-type']); exit;
  }
} catch (Throwable $e) { $next = 1; }
if ($next < 1) $next = 1;
if ($next_label === '') $next_label = (string)$next;
echo json_encode(['ok'=>true,'next'=>$next,'next_label'=>$next_label], JSON_UNESCAPED_UNICODE);
