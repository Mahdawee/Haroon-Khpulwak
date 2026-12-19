<?php
// جستجوی مشتری برای دراپ‌داون سایدبار — همهٔ مشتریان موجود همیشه در لیست هستند
// (بدون تایپ: همه | با تایپ: فیلتر روی نام/کود/شماره تماس/شماره حساب/نام کامل)
require_once __DIR__.'/../config.php';
api_require_login();
header('Content-Type: application/json; charset=utf-8');

$q = trim((string)($_GET['q'] ?? ''));
$cap = (int)($_GET['limit'] ?? 3000);
if ($cap <= 0 || $cap > 20000) $cap = 3000;

$db = db();

// فیلدهای جستجو: کود | نام | تخلص | نام کامل | شماره تماس | شماره حساب
$fields = "code LIKE ? ESCAPE '\\' OR firstname LIKE ? ESCAPE '\\' OR lastname LIKE ? ESCAPE '\\'"
        . " OR (firstname || ' ' || IFNULL(lastname,'')) LIKE ? ESCAPE '\\'"
        . " OR IFNULL(phone,'') LIKE ? ESCAPE '\\' OR IFNULL(account_no,'') LIKE ? ESCAPE '\\'";

$total = 0;
$rows  = [];
try {
  if ($q === '') {
    $total = (int)$db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    $rows  = $db->query("SELECT id, code, firstname, lastname FROM customers ORDER BY CAST(code AS INTEGER), code LIMIT $cap")->fetchAll(PDO::FETCH_ASSOC);
  } else {
    // کاراکترهای ویژه LIKE (% _ \) بی‌اثر می‌شوند تا جستجو دقیق بماند
    $esc = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
    $like = '%' . $esc . '%';
    $p = array_fill(0, 6, $like);
    $stc = $db->prepare("SELECT COUNT(*) FROM customers WHERE $fields");
    $stc->execute($p);
    $total = (int)$stc->fetchColumn();
    $st = $db->prepare("SELECT id, code, firstname, lastname FROM customers WHERE $fields ORDER BY CAST(code AS INTEGER), code LIMIT $cap");
    $st->execute($p);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  }
} catch (Throwable $t) {
  // اگر ستون‌های جانبی نبودند، فقط با فیلدهای اصلی جستجو می‌کنیم
  $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
  if ($q === '') {
    $rows = $db->query("SELECT id, code, firstname, lastname FROM customers ORDER BY CAST(code AS INTEGER), code LIMIT $cap")->fetchAll(PDO::FETCH_ASSOC);
  } else {
    $st = $db->prepare("SELECT id, code, firstname, lastname FROM customers WHERE code LIKE ? ESCAPE '\\' OR firstname LIKE ? ESCAPE '\\' OR lastname LIKE ? ESCAPE '\\' ORDER BY CAST(code AS INTEGER), code LIMIT $cap");
    $st->execute([$like, $like, $like]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  }
  $total = count($rows);
}

$out = ['results' => [], 'total' => $total, 'shown' => count($rows), 'truncated' => ($total > count($rows))];
foreach ($rows as $r) {
  $out['results'][] = [
    'id'   => $r['id'],
    'text' => $r['code'] . ' (' . trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')) . ')',
  ];
}
echo json_encode($out, JSON_UNESCAPED_UNICODE);
