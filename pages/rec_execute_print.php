<?php
if(!can_write()){http_response_code(403);exit('دسترسی به سند اجرا مجاز نیست.');}
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');
require_once BASE_DIR.'/lib/rec_execution.php';
require_once BASE_DIR.'/lib/rec_receipt.php';
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$s=db()->prepare('SELECT * FROM rec_hawala WHERE id=?');$s->execute([$id?:0]);$r=$s->fetch(PDO::FETCH_ASSOC);
if(!$r){http_response_code(404);exit('حواله یافت نشد.');}
$entry=rec_active_execution(db(),$r);
?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>سند اجرای حواله <?= e($r['hawala_num']) ?></title><link rel="stylesheet" href="assets/vendor/css/fonts.css">
<style>body{font-family:Vazirmatn,Tahoma,sans-serif;color:#172334;margin:24px auto;max-width:850px;padding:0 18px}header{text-align:center;border-bottom:2px solid #172334;margin-bottom:20px}h1{font-size:22px}h2{font-size:18px}table{width:100%;border-collapse:collapse;font-size:13px}td,th{border:1px solid #b8c2ce;padding:8px;text-align:right;overflow-wrap:anywhere}th{width:30%;background:#f3f5f8}.notes{white-space:pre-wrap;overflow-wrap:anywhere}.signatures{display:flex;justify-content:space-between;margin-top:65px}.actions{display:flex;gap:16px;margin:15px 0}button{padding:10px 26px;cursor:pointer}.status{font-weight:bold}.meta{font-size:12px;color:#555}@page{size:A4;margin:16mm}@media print{.actions{display:none}body{margin:0;padding:0;max-width:none}tr{break-inside:avoid}header{break-after:avoid}.signatures{break-inside:avoid}}</style></head><body>
<div class="actions"><button type="button" onclick="window.print()">چاپ سند</button><a href="?page=rec_execute&amp;id=<?= (int)$id ?>">بازگشت به جزئیات</a></div>
<header><h1><?= e(APP_NAME) ?></h1><h2>سند اجرای حوالهٔ دریافتی <?= e($r['hawala_num']) ?></h2><p class="status">وضعیت فعلی: <?= $r['status']==='done'?'اجراشده':($r['status']==='cancelled'?'لغوشده — این سند تأیید پرداخت فعال نیست':'نااجرا — پیش‌نویس، نه تأیید پرداخت') ?></p></header>
<table><tbody><?php foreach(rec_receipt_fields($r,$entry) as $label=>$value){ ?><tr><th><?= e($label) ?></th><td><?= e($value?:'—') ?></td></tr><?php } ?></tbody></table>
<?php if($entry){ ?><p class="notes"><?= e($entry['notes']) ?></p><p class="meta">ثبت‌کنندهٔ مشخصات: <?= e($entry['created_by']) ?> · <?= e($entry['created_at']) ?> · نسخهٔ سند #<?= (int)$entry['id'] ?></p><?php } else { ?><p class="meta">مشخصات تکمیلی تحویل‌گیرنده ثبت نشده است.</p><?php } ?>
<div class="signatures"><span>امضا / اثر انگشت تحویل‌گیرنده: ……………</span><span>امضا و مهر صرافی: ……………</span></div>
<?php if(($_GET['print']??'')==='1'){ ?><script>window.addEventListener('load',function(){document.fonts.ready.then(function(){window.print();});});</script><?php } ?>
</body></html>
