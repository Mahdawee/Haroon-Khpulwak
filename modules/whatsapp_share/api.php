<?php
// Internal, authenticated, read-only preview API. NEVER sends to WhatsApp.
require_once dirname(__DIR__,2).'/config.php';
api_require_write(); // same operator roles as the sent-hawala actions
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$options = require __DIR__.'/config.php';
function wa_reply(int $status, array $body): void {
  http_response_code($status); echo json_encode($body,JSON_UNESCAPED_UNICODE); exit;
}
if (!$options['enabled']) wa_reply(404,['ok'=>false,'message'=>'قابلیت اشتراک واتسپ خاموش است.']);
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Allow: POST'); wa_reply(405,['ok'=>false,'message'=>'روش درخواست نامعتبر است.']); }
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!is_string($token) || empty($_SESSION['wa_share_csrf']) || !hash_equals($_SESSION['wa_share_csrf'],$token)) wa_reply(403,['ok'=>false,'message'=>'صفحه را تازه کنید و دوباره کوشش کنید.']);
$raw = file_get_contents('php://input',false,null,0,8193);
if (strlen($raw)>8192) wa_reply(413,['ok'=>false,'message'=>'درخواست بیش از حد بزرگ است.']);
require_once __DIR__.'/service.php';
try {
  $input = json_decode($raw,true,16,JSON_THROW_ON_ERROR);
  if (!is_array($input)) throw new InvalidArgumentException('درخواست نامعتبر است.');
  $ids = wa_share_ids($input['ids'] ?? null, (int)$options['max_batch']);
  $preview = wa_share_preview(db(),$ids,($input['include_note'] ?? false) === true);
  wa_reply(200,['ok'=>true]+$preview);
} catch (InvalidArgumentException | JsonException $e) {
  wa_reply(422,['ok'=>false,'message'=>$e instanceof JsonException ? 'درخواست نامعتبر است.' : $e->getMessage()]);
} catch (Throwable $e) {
  error_log('WhatsApp preview failed: '.$e->getMessage());
  wa_reply(500,['ok'=>false,'message'=>'آماده‌سازی متن انجام نشد؛ دوباره کوشش کنید.']);
}
