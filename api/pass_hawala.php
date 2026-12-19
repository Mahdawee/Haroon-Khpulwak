<?php
// پاس گروهی حواله‌های دریافتی به حساب + اجرا
// قانون: فقط pending ها پاس می‌شوند.
// اگر شرکت انتخاب شود => نقد اجرا: پول از دخل خارج می‌شود (کیش کم می‌شود، فقط برای نوع نقده)
// اگر حساب دیگر => جمع به همان حساب بدون اثر روی دخل/کیش + نوعیت به «ازحساب» تغییر می‌کند
require_once __DIR__.'/../config.php';
require_once BASE_DIR.'/lib/balance.php';
api_require_write();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { header('Location: ../index.php?page=recieved_hawala'); exit; }
$ids = $_POST['ids'] ?? [];
$to = $_POST['pass_to'] ?? '';
if (!$ids || !$to) { header('Location: ../index.php?page=recieved_hawala'); exit; }
$company = company_account_id();
$isCashExec = ($to === $company);
// اگر به حسابی غیر از شرکت پاس شد: نوعیت از نقد به «از حساب» تغییر کند تا روی دخل تاثیر نگذارد
// اگر به شرکت پاس شد: نوعیت دست نمی‌خورد (نقد اجرا => خروج از دخل)
if ($isCashExec) {
  $st = db()->prepare("UPDATE rec_hawala SET to_account=?, status='done' WHERE id=? AND status='pending'");
} else {
  $st = db()->prepare("UPDATE rec_hawala SET to_account=?, status='done', rec_type='rec_hawala_with_account' WHERE id=? AND status='pending'");
}
$n=0;
foreach ((array)$ids as $id) { $st->execute([$to,(int)$id]); $n+=$st->rowCount(); }
$kind = $isCashExec ? 'نقد از دخل (کیش −)' : 'جمع به حساب (بدون کیش + نوعیت=ازحساب)';
log_activity("Hawala Pass: $n to ".account_label($to)." [$kind]",'Hawala');
header('Location: ../index.php?page=recieved_hawala&fstatus=done');
