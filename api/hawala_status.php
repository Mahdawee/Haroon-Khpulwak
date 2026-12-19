<?php
// تغییر وضعیت حواله (اجرا / لغو / بازگرداندن لغو) + ثبت «درک کنسلی» برای استیتمنت
require_once __DIR__.'/../config.php';
require_login();
if (($_SESSION['user']['role'] ?? '') === 'viewer') { http_response_code(403); exit('⛔ فقط خواندن'); }
$t   = ($_GET['t'] ?? 'sent') === 'rec' ? 'rec' : 'sent';
$id  = (int)($_GET['id'] ?? 0);
$new = (string)($_GET['s'] ?? 'done');
$allowed = ['pending','done','cancelled'];
if ($t==='sent' && $new==='done') { http_response_code(422); exit('حوالهٔ ارسالی مرحلهٔ اجرا ندارد.'); }
if ($id <= 0 || !in_array($new, $allowed, true)) { http_response_code(400); exit('پارامتر نامعتبر'); }
$table = $t === 'rec' ? 'rec_hawala' : 'sent_hawala';
$by = current_user()['name'] ?? '';
$old = ''; $row = null;
try {
  $st = db()->prepare("SELECT * FROM $table WHERE id=?");
  $st->execute([$id]);
  $row = $st->fetch(PDO::FETCH_ASSOC) ?: null;
} catch (Throwable $e) { $row = null; }
if (!$row) { http_response_code(404); exit('حواله یافت نشد'); }
$old = (string)($row['status'] ?? '');
// Received execution must be undone by the confirmed, CSRF-protected POST route.
// Preserve recovery of old cancelled records only; no new received cancellation.
if ($t==='rec' && !($old==='cancelled' && $new==='pending')) { http_response_code(422); exit('برای برگشت اجرای حوالهٔ دریافتی، دکمهٔ لغو اجرا (Undo) را استفاده کنید.'); }

if ($old !== $new) {
  db()->prepare("UPDATE $table SET status=? WHERE id=?")->execute([$new, $id]);
  // ---- ثبت در گزارش وضعیت (با یادداشت فارسی برای استیتمنت) ----
  $num   = (string)($row['hawala_num'] ?? '');
  $agent = (string)($row['from_account'] ?? '');      // نمایندگی/حسابی که بنام می‌شود
  $to    = (string)($row['to_account'] ?? '');
  $cur   = (string)($row['send_currency'] ?? '');
  $amt   = (float)($row['send_amount'] ?? 0);
  $tcur  = (string)($row['rec_currency'] ?? '');
  $tamt  = (float)($row['rec_amount'] ?? 0);
  $note  = '';
  if ($new === 'cancelled')          $note = 'درک کنسلی حواله '.$num;
  elseif ($old === 'cancelled' && $new === 'pending') $note = 'برگشت از کنسل حواله '.$num.' (نااجرا)';
  elseif ($old === 'cancelled' && $new === 'done')    $note = 'از لغو به اجراشده — حواله '.$num;
  elseif ($new === 'pending')        $note = 'برگشت حواله '.$num.' به نااجرا';
  elseif ($new === 'done')           $note = 'اجرای حواله '.$num;
  try {
    $ins = db()->prepare("INSERT INTO hawala_status_log(htype,hid,hnum,agent_id,to_account,currency,amount,to_currency,to_amount,old_status,new_status,note,created_by,created_at)
      VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $ins->execute([$t, $id, $num, $agent, $to, $cur, $amt, $tcur, $tamt, $old, $new, $note, $by, date('Y-m-d H:i:s')]);
  } catch (Throwable $e) {}
  log_activity("Hawala $t #$id: $old -> $new ($note)", 'Hawala');
} else {
  log_activity("Hawala $t #$id (بدون تغییر وضعیت: $new)", 'Hawala');
}
header('Location: '.($_SERVER['HTTP_REFERER'] ?? '../index.php'));
echo '<script>history.back()</script>';
