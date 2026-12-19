<?php
// آیا این نمبر قبلاً ثبت شده؟ (حواله دریافتی هر نمایندگی / ارسالی / معامله / کود مشتری)
require_once __DIR__.'/../config.php';
api_require_login();
header('Content-Type: application/json; charset=utf-8');
$t = $_GET['t'] ?? '';
$dup = false; $next = null;
try {
  if ($t === 'rec') {
    $from = $_GET['from'] ?? ''; $num = trim((string)($_GET['num'] ?? ''));
    if ($num !== '' && $from !== '') {
      $st = db()->prepare("SELECT COUNT(*) FROM rec_hawala WHERE hawala_num=? AND from_account=?");
      $st->execute([$num,$from]); $dup = ((int)$st->fetchColumn()) > 0;
    }
  } elseif ($t === 'sent') {
    $num = trim((string)($_GET['num'] ?? ''));
    $to = $_GET['to'] ?? '';
    if ($num !== '') {
      if ($to !== '') {
        // نمبرحواله هر نمایندگی جداگانه است
        $st = db()->prepare("SELECT COUNT(*) FROM sent_hawala WHERE hawala_num=? AND to_account=?");
        $st->execute([$num,$to]);
      } else {
        $st = db()->prepare("SELECT COUNT(*) FROM sent_hawala WHERE hawala_num=?");
        $st->execute([$num]);
      }
      $dup = ((int)$st->fetchColumn()) > 0;
    }
  } elseif ($t === 'trans') {
    $num = trim((string)($_GET['num'] ?? ''));
    if ($num !== '') {
      $st = db()->prepare("SELECT COUNT(*) FROM transactions WHERE trans_num=?");
      $st->execute([$num]); $dup = ((int)$st->fetchColumn()) > 0;
    }
  } elseif ($t === 'customer') {
    $code = trim((string)($_GET['code'] ?? ''));
    $except = $_GET['except'] ?? '';
    if ($code !== '') $dup = customer_code_exists($code, (string)$except);
    if ($dup) $next = (int)next_customer_code();
  } else { http_response_code(400); echo json_encode(['ok'=>false]); exit; }
} catch (Throwable $e) {}
echo json_encode(['ok'=>true,'dup'=>$dup,'next'=>$next], JSON_UNESCAPED_UNICODE);
