<?php
require_once __DIR__.'/../config.php';
// KYC documents are for authorized writers, not viewer accounts.
api_require_write();
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; sandbox");
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$id) {http_response_code(404);exit;}
$st=db()->prepare('SELECT f.* FROM rec_execution_files f JOIN rec_executions e ON e.id=f.execution_id JOIN rec_hawala r ON r.id=e.hawala_id WHERE f.id=?');$st->execute([$id]);$f=$st->fetch(PDO::FETCH_ASSOC);
if (!$f) {http_response_code(404);exit;}
$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','application/pdf'=>'pdf'][$f['mime']]??null;
if (!$ext) {http_response_code(404);exit;}
header('Content-Type: '.$f['mime']);
header('Content-Disposition: attachment; filename="receipt-document-'.(int)$id.'.'.$ext.'"');
header('Content-Length: '.(int)$f['size']);
echo $f['content'];
