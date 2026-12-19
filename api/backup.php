<?php
require_once __DIR__.'/../config.php';
// Full backups now include private identity/receipt documents: administrators only.
api_require_admin();
$tmp=tempnam(sys_get_temp_dir(),'sarafi-backup-');
if($tmp===false){http_response_code(500);exit('Backup unavailable');}
try {
  // A consistent SQLite snapshot includes committed WAL pages and document BLOBs.
  db()->exec('VACUUM INTO '.db()->quote($tmp));
  header('Content-Type: application/octet-stream');
  header('Cache-Control: private, no-store');
  header('X-Content-Type-Options: nosniff');
  header('Content-Disposition: attachment; filename="sarafi-backup-'.date('Ymd-His').'.db"');
  header('Content-Length: '.filesize($tmp));
  readfile($tmp);
} catch(Throwable $e) {http_response_code(500);echo 'Backup unavailable';}
finally {@unlink($tmp);}
