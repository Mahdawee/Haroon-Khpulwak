<?php
require_once __DIR__.'/../config.php';
api_require_write();
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
function rec_undo_reply(int $code,array $data):void{http_response_code($code);echo json_encode($data,JSON_UNESCAPED_UNICODE);exit;}
if(($_SERVER['REQUEST_METHOD']??'')!=='POST'){header('Allow: POST');rec_undo_reply(405,['ok'=>false,'message'=>'روش درخواست نامعتبر است.']);}
$token=$_POST['csrf']??null;
if(!is_string($token)||empty($_SESSION['rec_execute_csrf'])||!hash_equals($_SESSION['rec_execute_csrf'],$token))rec_undo_reply(403,['ok'=>false,'message'=>'صفحه را تازه کنید و دوباره کوشش کنید.']);
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if(!$id)rec_undo_reply(422,['ok'=>false,'message'=>'حواله معتبر انتخاب کنید.']);
require_once BASE_DIR.'/lib/rec_undo.php';
try{
  undo_rec_execution(db(),$id,$_POST,(string)(current_user()['name']??''));
  log_activity('Rec Hawala Undo #'.$id,'Hawala');
  rec_undo_reply(200,['ok'=>true,'message'=>'اجرا برگشت؛ اسناد اجرا پاک و حواله نااجرا شد.']);
}catch(OutOfBoundsException $e){rec_undo_reply(404,['ok'=>false,'message'=>$e->getMessage()]);}
catch(DomainException $e){rec_undo_reply(409,['ok'=>false,'message'=>$e->getMessage()]);}
catch(InvalidArgumentException $e){rec_undo_reply(422,['ok'=>false,'message'=>$e->getMessage()]);}
catch(Throwable $e){error_log('Received execution undo failed: '.$e->getMessage());rec_undo_reply(500,['ok'=>false,'message'=>'برگشت اجرا انجام نشد؛ هیچ تغییر ناقصی ثبت نشد.']);}
