<?php
require_once __DIR__.'/../config.php';
api_require_admin();
$db = db();
function lh_set(string $k, string $v): void {
  $st = db()->prepare("INSERT INTO settings(k,v) VALUES(?,?) ON CONFLICT(k) DO UPDATE SET v=excluded.v");
  try { $st->execute([$k, $v]); }
  catch (Throwable $t) {
    $del = db()->prepare("DELETE FROM settings WHERE k=?"); $del->execute([$k]);
    $ins = db()->prepare("INSERT INTO settings(k,v) VALUES(?,?)"); $ins->execute([$k, $v]);
  }
}
// حذف عکس
if (!empty($_POST['remove_img'])) {
  $old = setting('letterhead_img', '');
  if ($old !== '' && strpos($old, 'data/uploads/') === 0 && file_exists(BASE_DIR.'/'.$old)) @unlink(BASE_DIR.'/'.$old);
  lh_set('letterhead_img', '');
}
// آپلود عکس جدید
if (!empty($_FILES['letterhead']['tmp_name']) && (int)($_FILES['letterhead']['error'] ?? 1) === 0) {
  $size = (int)($_FILES['letterhead']['size'] ?? 0);
  $ext = strtolower(pathinfo($_FILES['letterhead']['name'] ?? '', PATHINFO_EXTENSION));
  if ($size > 0 && $size <= 5*1024*1024 && in_array($ext, ['jpg','jpeg','png','webp','gif'], true)) {
    $up = BASE_DIR.'/data/uploads';
    if (!is_dir($up)) @mkdir($up, 0777, true);
    // عکس قبلی با پسوند دیگر پاک شود
    $old = setting('letterhead_img', '');
    if ($old !== '' && strpos($old, 'data/uploads/letterhead') === 0 && file_exists(BASE_DIR.'/'.$old)) @unlink(BASE_DIR.'/'.$old);
    $dest = $up.'/letterhead.'.$ext;
    if (@move_uploaded_file($_FILES['letterhead']['tmp_name'], $dest)) {
      lh_set('letterhead_img', 'data/uploads/letterhead.'.$ext);
    }
  }
}
if (isset($_POST['letterhead_title'])) lh_set('letterhead_title', trim((string)$_POST['letterhead_title']));
if (isset($_POST['letterhead_sub'])) lh_set('letterhead_sub', trim((string)$_POST['letterhead_sub']));
$h = (int)($_POST['letterhead_height'] ?? 0);
if ($h >= 40 && $h <= 300) lh_set('letterhead_height', (string)$h);
log_activity('Letterhead updated', 'Settings');
header('Location: ../index.php?page=settings');
