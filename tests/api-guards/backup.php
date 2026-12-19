<?php
declare(strict_types=1);
// تست فانکشنل بک‌آپ خودکار: فایل نسخه واقعی و سالم ساخته شود + چرخش فقط n نسخه نگه دارد.
define('BASE_DIR', dirname(__DIR__, 2));
define('DB_FILE', sys_get_temp_dir().'/sarafi-backup-test.db');
define('DATA_DIR', sys_get_temp_dir().'/sarafi-backup-test-data');
define('APP_NAME', 'SARAFI TEST');
@unlink(DB_FILE); @unlink(DB_FILE.'-wal'); @unlink(DB_FILE.'-shm');
@mkdir(DATA_DIR, 0777, true);
require BASE_DIR.'/db.php';

$checks = 0;
function check($condition, $label) {
    global $checks;
    if (!$condition) { fwrite(STDERR, "FAIL: $label\n"); exit(1); }
    $checks++;
}

// ۱) دیتابیس واقعی + کمی دیتا، با WAL فعال
db()->exec('CREATE TABLE IF NOT EXISTS sample_rows(k TEXT)');
$st = db()->prepare('INSERT INTO sample_rows(k) VALUES(?)');
foreach (['گاو','مرغ'] as $r) $st->execute([$r]);
db()->exec('PRAGMA wal_checkpoint(FULL)');

// ۲) بک‌آپ VACUUM INTO ⇒ فایل مستقل و سالم
$path = db_backup_into('auto-2099-01-01.db');
check($path !== null && is_file($path), 'backup file created');
$copy = new PDO('sqlite:'.$path);
$rc = $copy->query('SELECT COUNT(*) FROM sample_rows')->fetchColumn();
check((int)$rc === 2, 'backup contains committed rows (WAL-safe content)');
$put = $copy->query('PRAGMA quick_check')->fetchColumn();
check($put === 'ok', 'backup file passes integrity check');
$copy = null;

// ۳) چرخش: ۱۵ نسخه ⇒ فقط ۱۲ تای آخر باقی
for ($i = 1; $i <= 15; $i++) {
    $p = db_backup_dir().'/auto-2099-02-'.str_pad((string)$i, 2, '0', STR_PAD_LEFT).'.db';
    file_put_contents($p, 'x');
}
db_backups_rotate('auto', 12);
$left = glob(db_backup_dir().'/auto-2099-02-*.db');
check(count($left) === 12, 'rotation keeps last 12');
sort($left);
check(str_ends_with(basename($left[0]), '-04.db'), 'oldest survivors are trimmed');
check(str_ends_with(basename(end($left)), '-15.db'), 'newest survivor stays');

// ۴) پاک‌سازی آزمایش
foreach (glob(db_backup_dir().'/*.db') as $f) @unlink($f);
@unlink(DB_FILE); @unlink(DB_FILE.'-wal'); @unlink(DB_FILE.'-shm');

echo "$checks backup checks passed\n";
