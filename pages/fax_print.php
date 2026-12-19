<?php
// clean print layout (no sidebar) — index.php includes this directly
$kind = ($_GET['kind']??'rec')==='sent'?'sent':'rec';
$table = $kind==='sent'?'sent_hawala':'rec_hawala';
$ids = $_GET['ids'] ?? [];
if ($ids) {
  $ph = implode(',', array_fill(0,count($ids),'?'));
  $st = db()->prepare("SELECT * FROM $table WHERE id IN ($ph) ORDER BY date,id");
  $st->execute(array_values($ids));
} else {
  $st = db()->query("SELECT * FROM $table ORDER BY date DESC,id DESC LIMIT 100");
}
$rows = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="<?= app_lang() ?>" dir="<?= app_dir() ?>">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= t('فکس حواله — چاپ') ?></title>
<?php if(app_dir()==='rtl'){ ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.rtl.min.css">
<?php } else { ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.min.css">
<?php } ?>
<link rel="stylesheet" href="assets/vendor/css/fonts.css?v=<?= @filemtime(BASE_DIR.'/assets/vendor/css/fonts.css') ?: 20260919 ?>">
<style>
*{font-family:<?= app_font() ?>} body{background:#fff}
.fax-head{text-align:center;border-bottom:3px double #000;padding:10px;margin-bottom:12px}
table{width:100%;border-collapse:collapse} th,td{border:1px solid #000;padding:6px;font-size:13px;text-align:center}
.sign{display:flex;justify-content:space-between;margin-top:40px}
@media print{ .no-print{display:none!important} }
@media (max-width:768px){ table th,table td{font-size:11px;padding:4px} .fax-table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch} }
</style>
</head>
<body class="p-3">
<div class="fax-head">
<h3><?= e(APP_NAME) ?></h3>
<h5><?= t('فکس حواله‌های') ?> <?= $kind==='sent'?t('ارسالی'):t('دریافتی') ?> — <?= t('تاریخ') ?> <?= today() ?></h5>
</div>
<div class="fax-table-wrap"><table>
<thead><tr><th>#</th><th><?= t('نمبرحواله') ?></th><th><?= t('تاریخ') ?></th><th><?= t('فرستنده') ?></th><th><?= t('گیرنده') ?></th><th><?= t('مبلغ ارسال') ?></th><th><?= t('مبلغ تبادله') ?></th><th><?= t('نرخ') ?></th><th><?= t('ولایت') ?></th></tr></thead>
<tbody>
<?php $i=0; $tot=[]; foreach($rows as $r){ $i++; $tot[$r['send_currency']] = ($tot[$r['send_currency']]??0)+(float)$r['send_amount']; ?>
<tr><td><?= $i ?></td><td><?= e($r['hawala_num']) ?></td><td><?= fdate($r['date']) ?></td><td><?= e($r['sender']) ?></td><td><?= e($r['receiver']) ?></td>
<td><?= fa_num($r['send_amount']) ?> <?= e($r['send_currency']) ?></td>
<td><?= fa_num($r['rec_amount']) ?> <?= e($r['rec_currency']) ?></td>
<td><?= e($r['rate']) ?></td><td><?= e($r['province']) ?></td></tr>
<?php } ?>
</tbody>
</table></div>
<p class="mt-2 fw-bold"><?= t('مجموع:') ?>
<?php foreach($tot as $c=>$v){ echo fa_num($v).' '.$c.' &nbsp; '; } ?>
(<?= count($rows) ?> <?= t('حواله') ?>)
</p>
<div class="sign"><div><?= t('امضای فرستنده:') ?> ............</div><div><?= t('امضای مسئول:') ?> ............</div><div><?= t('مهر شرکت') ?></div></div>
<div class="no-print text-center mt-3"><button class="btn btn-dark" onclick="window.print()"><?= t('🖨 چاپ') ?></button></div>
</body>
</html>
