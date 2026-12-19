<?php
require_once __DIR__.'/../config.php';
api_require_write();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function rec_execute_reply(int $code, array $data): void {
  http_response_code($code);echo json_encode($data,JSON_UNESCAPED_UNICODE);exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {header('Allow: POST');rec_execute_reply(405,['ok'=>false,'message'=>'روش درخواست نامعتبر است.']);}
if ((int)($_SERVER['CONTENT_LENGTH']??0)>12*1024*1024 || (!$_POST && (int)($_SERVER['CONTENT_LENGTH']??0)>0)) rec_execute_reply(413,['ok'=>false,'message'=>'حجم درخواست بیش از حد مجاز سرور است؛ فایل‌ها را کوچک‌تر یا تنظیمات آپلود PHP را بررسی کنید.']);
$token=$_POST['csrf'] ?? '';
if (!is_string($token) || empty($_SESSION['rec_execute_csrf']) || !hash_equals($_SESSION['rec_execute_csrf'],$token)) rec_execute_reply(403,['ok'=>false,'message'=>'صفحه را تازه کنید و دوباره کوشش کنید.']);
$id=filter_var($_POST['id'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$id) rec_execute_reply(422,['ok'=>false,'message'=>'حواله و حساب مقصد را مشخص کنید.']);
require_once BASE_DIR.'/lib/rec_execution.php';
try {
  $files=rec_read_uploads($_FILES??[]);
  $executionId=execute_pending_rec(db(),$id,$_POST,$files,(string)(current_user()['name'] ?? ''));
  log_activity('Rec Hawala Execute #'.$id,'Hawala');
  rec_execute_reply(200,['ok'=>true,'message'=>'حواله با مشخصات تحویل‌گیرنده اجرا شد.','execution_id'=>$executionId,'url'=>'index.php?page=rec_execute&id='.$id.'&saved=1']);
} catch (OutOfBoundsException $e) {rec_execute_reply(404,['ok'=>false,'message'=>$e->getMessage()]);}
catch (DomainException $e) {rec_execute_reply(409,['ok'=>false,'message'=>$e->getMessage()]);}
catch (InvalidArgumentException $e) {rec_execute_reply(422,['ok'=>false,'message'=>$e->getMessage()]);}
catch (Throwable $e) {error_log('Received hawala execution failed: '.$e->getMessage());rec_execute_reply(500,['ok'=>false,'message'=>'اجرای حواله انجام نشد؛ دوباره کوشش کنید.']);}
