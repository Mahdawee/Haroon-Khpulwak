<?php
declare(strict_types=1);
// تست فانکشنل ناحیهٔ زمانی: app_tz/app_apply_timezone باید همهٔ date()ها را فل بدهد.
define('BASE_DIR', dirname(__DIR__, 2));
define('DB_FILE', ':memory:');
define('DATA_DIR', sys_get_temp_dir());
define('APP_NAME', 'SARAFI TEST');
require BASE_DIR.'/db.php';
db_init(); // جدول‌ها (از جمله settings) ساخته شود — real SQLite schema/migrations in memory

$checks = 0;
function check($condition, $label) {
    global $checks;
    if (!$condition) { fwrite(STDERR, "FAIL: $label\n"); exit(1); }
    $checks++;
}

db()->exec("INSERT INTO settings(k,v) VALUES('time_zone','UTC')");
$ts = gmmktime(12, 0, 0, 6, 15, 2026); // دوشنبه 15 جوزا 2026 ساعت 12:00 UTC ثابت

// ۱) پیش‌فرض: UTC
check(app_tz() === 'UTC', 'default timezone is UTC');
app_apply_timezone();
check(date('H:i', $ts) === '12:00', 'UTC rendering 12:00');

// ۲) کابل: UTC+4:30
db()->exec("UPDATE settings SET v='Asia/Kabul' WHERE k='time_zone'");
app_apply_timezone();
check(app_tz() === 'Asia/Kabul', 'Kabul selected from settings');
check(date('H:i', $ts) === '16:30', 'same instant rendered as 16:30 Kabul time');
check(date('Y-m-d H:i', $ts) === '2026-06-15 16:30', 'date part follows too');

// ۳) ناحیهٔ دیگر (کایت غریبی برای اثبات عمومیت)
db()->exec("UPDATE settings SET v='Asia/Tokyo' WHERE k='time_zone'");
app_apply_timezone();
check(date('H:i', $ts) === '21:00', 'Tokyo UTC+9 renders 21:00');

// ۴) ناحیهٔ نامعتبر ⇒ برگشت امن به UTC (برنامه خراب نمی‌شود)
db()->exec("UPDATE settings SET v='Mars/Olympus' WHERE k='time_zone'");
app_apply_timezone();
check(app_tz() === 'UTC', 'invalid zone falls back to UTC');
check(date('H:i', $ts) === '12:00', 'fallback keeps UTC rendering');

// ۵) پاک‌سازی: ناحیهٔ پیش‌فرض محیط آزمون برطرف می‌ماند
date_default_timezone_set('UTC');
echo "$checks timezone checks passed\n";
