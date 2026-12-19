<div class="crumbs"><?= t('حواله') ?> | <b><?= t('حواله های لغو شده') ?></b></div>
<?php
$canWrite=(current_user()['role']??'')!=='viewer';
// آخرین تغییر وضعیت هر حواله (برای نمایش سند کنسلی)
$logs=[];
try{ foreach(db()->query("SELECT * FROM hawala_status_log ORDER BY id")->fetchAll(PDO::FETCH_ASSOC) as $L){ $logs[$L['htype'].'#'.(int)$L['hid']]=$L; } }catch(Throwable $t){}
$rows=db()->query("SELECT 'sent' k,id,date,hawala_num,sender,receiver,send_amount,send_currency cur,from_account,to_account FROM sent_hawala WHERE status='cancelled'
                   UNION ALL
                   SELECT 'rec',id,date,hawala_num,sender,receiver,send_amount,send_currency,from_account,to_account FROM rec_hawala WHERE status='cancelled'
                   ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="alert alert-info py-2 small">
<b><?= t('لغو حواله یعنی:') ?></b> <?= t('مبلغی که نمایندگی حواله‌جات را قرضدار کرده بود دوباره به حساب نمایندگی جمع می‌شود و در استیتمنت به عنوان «درک کنسلی حواله ...» ثبت می‌گردد.') ?>
&nbsp;|&nbsp; <b><?= t('بازگرداندن لغو (Undo cancel):') ?></b> <?= t('حواله لغو شده دوباره به حالت «نااجرا / pending» برمی‌گردد.') ?>
</div>
<div class="list-card">
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
<h3 class="list-title"><?= t('حواله های لغو شده') ?></h3>
<button type="button" class="btn-cols" data-sarafi-print data-print-table="#cancelTable" data-print-title="<?= t('حواله های لغو شده') ?>"><?= t('چاپ کردن لیست') ?></button>
</div>
<div class="table-responsive"><table class="table table-bordered peach-table datatable sticky-act" id="cancelTable">
<thead><tr><th><?= t('نوع') ?></th><th><?= t('تاریخ') ?></th><th>#</th><th><?= t('فرستنده') ?></th><th><?= t('گیرنده') ?></th><th><?= t('مبلغ') ?></th><th><?= t('حساب / نمایندگی') ?></th><th><?= t('سند کنسلی') ?></th><th class="no-print"><?= t('انجام دادن') ?></th></tr></thead>
<tbody>
<?php foreach($rows as $r){
  $isRec=$r['k']==='rec';
  $L=$logs[$r['k'].'#'.(int)$r['id']]??null;
  $acct=$isRec?($r['from_account']??''):($r['to_account']??'');
  $cls=$r['k']==='rec'?'red':'';
  $oldTx=$L? (($L['old_status']==='done')?t('اجرا شده بود'):t('نااجرا بود')) : '';
?>
<tr class="bg-cancel-row">
<td><span class="status-pill <?= $cls ?>"><?= t($r['k']==='rec'?'دریافتی':'ارسالی') ?></span></td>
<td><b><?= fdate($r['date']) ?></b></td>
<td><b><?= e($r['hawala_num']) ?></b></td>
<td><?= e($r['sender']) ?></td><td><?= e($r['receiver']) ?></td>
<td class="amt"><?= fa_num($r['send_amount']) ?> <small><?= e($r['cur']) ?></small></td>
<td><b><?= e(account_label($acct)) ?></b></td>
<td class="small"><?= e($L['note']??'—') ?><?= $oldTx?' <span class="text-muted">('.$oldTx.')</span>':'' ?></td>
<td class="no-print"><div class="act-icons">
<?php if($canWrite){ ?>
<a class="ok" title="<?= t('بازگرداندن لغو (Undo cancel) — برگشت به نااجرا') ?>" href="api/hawala_status.php?t=<?= $r['k'] ?>&id=<?= (int)$r['id'] ?>&s=pending" data-confirm="<?= t('این حواله لغو شده دوباره به حالت نااجرا (pending) برگردد؟') ?>">↺</a>
<a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=<?= $r['k'] ?>&id=<?= (int)$r['id'] ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a>
<?php } ?>
</div></td></tr>
<?php } ?>
</tbody></table></div>
<div class="small text-muted mt-2"><?= t('تعداد:') ?> <b><?= count($rows) ?></b></div>
</div>
