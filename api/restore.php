<?php
require_once __DIR__.'/../config.php';
api_require_admin();
// بازگردانی بکپ (فایل فعلی اول کاپی می‌شود)
if(!empty($_FILES['backup']['tmp_name'])){
  // نسخهٔ اضطراری سازگار (WAL-safe): کاپی خامی فایل اصلی با WAL دیتای تازه را گم می‌کرد
  db_backup_precaution('pre-restore');
  if(@move_uploaded_file($_FILES['backup']['tmp_name'],DB_FILE.'.new')){
    @rename(DB_FILE.'.new',DB_FILE);
    log_activity('DB Restored','Settings');
  }
}
header('Location: ../index.php?page=backup');
