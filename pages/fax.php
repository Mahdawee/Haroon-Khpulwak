<h3><?= t('فکس') ?> — <?= t('حواله های دریافتی') ?>/<?= t('ارسالی') ?> (<?= t('چاپ') ?>)</h3>
<div class="card mb-2"><div class="card-body">
<form class="row g-2" method="get">
<input type="hidden" name="page" value="fax">
<div class="col-md-2"><label><?= t('نوع') ?></label><select name="kind" class="form-select"><option value="rec" <?= ($_GET['kind']??'rec')==='rec'?'selected':'' ?>><?= t('دریافتی') ?></option><option value="sent" <?= ($_GET['kind']??'')==='sent'?'selected':'' ?>><?= t('ارسالی') ?></option></select></div>
<div class="col-md-2"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($_GET['from']??'') ?>" class="form-control"></div>
<div class="col-md-2"><label><?= t('تا تاریخ') ?></label><input type="date" name="to" value="<?= e($_GET['to']??'') ?>" class="form-control"></div>
<div class="col-md-2"><label><?= t('وضعیت') ?></label><select name="status" class="form-select"><option value=""><?= t('همه') ?></option>
<?php foreach(['pending'=>t('نااجرا'),'done'=>t('اجراشده'),'cancelled'=>t('لغوشده')] as $k=>$v){ $s=($_GET['status']??'')===$k?'selected':''; echo "<option value='$k' $s>$v</option>"; } ?>
</select></div>
<div class="col-md-2 mt-4"><button class="btn btn-primary"><?= t('فلتر') ?></button></div>
<div class="col-md-2 mt-4 d-grid"><button type="submit" form="faxPrintForm" formaction="index.php" class="btn btn-dark">🖨 <?= t('چاپ انتخاب‌شده') ?></button></div>
</form>
</div></div>
<div class="card"><div class="card-body table-responsive">
<form id="faxPrintForm" method="get" action="index.php" target="_blank">
<input type="hidden" name="page" value="fax_print">
<input type="hidden" name="kind" value="<?= e($_GET['kind']??'rec') ?>">
<table class="table table-bordered datatable">
<thead><tr><th><input type="checkbox" id="faxAll"></th><th>#<?= t('حواله#') ?></th><th><?= t('تاریخ') ?></th><th><?= t('فرستنده') ?></th><th><?= t('گیرنده') ?></th><th><?= t('مبلغ') ?></th><th><?= t('وضعیت') ?></th></tr></thead>
<tbody>
<?php
$kind = ($_GET['kind']??'rec')==='sent'?'sent':'rec';
$table = $kind==='sent'?'sent_hawala':'rec_hawala';
$where=[]; $p=[];
if(!empty($_GET['from'])){ $where[]="date>=?"; $p[]=$_GET['from']; }
if(!empty($_GET['to'])){ $where[]="date<=?"; $p[]=$_GET['to']; }
if(!empty($_GET['status'])){ $where[]="status=?"; $p[]=$_GET['status']; }
$sql="SELECT * FROM $table".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY date DESC,id DESC LIMIT 2000";
$st=db()->prepare($sql); $st->execute($p);
foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){ ?>
<tr><td><input type="checkbox" name="ids[]" value="<?= $r['id'] ?>" class="fax-check"></td>
<td><?= e($r['hawala_num']) ?></td><td><?= fdate($r['date']) ?></td><td><?= e($r['sender']) ?></td><td><?= e($r['receiver']) ?></td>
<td><?= fa_num($r['send_amount']) ?> <?= e($r['send_currency']) ?></td>
<td><?= e($r['status']) ?></td></tr>
<?php } ?>
</tbody></table>
</form>
</div></div>
<script>document.getElementById('faxAll')?.addEventListener('change',e=>document.querySelectorAll('.fax-check').forEach(c=>c.checked=e.target.checked));</script>
