<h3><?= t('انتقالات دیتا حواله ها') ?> (CSV <?= t('ایمپورت') ?>)</h3>
<?php if(isset($_GET['imported'])){ echo '<div data-toast="'.(!empty($_GET['errors'])?'warning':'success').'" data-toast-params="imported,errors" class="alert alert-success">✅ '.t('وارد شد:').' '.(int)$_GET['imported'].' '.t('ردیف').(!empty($_GET['errors'])?' | ⚠️ '.t('خطا:').' '.(int)$_GET['errors']:'').'</div>'; }
if(!empty($_GET['errmsg'])){ echo '<div data-toast="warning" data-toast-keep data-toast-params="errmsg" class="alert alert-warning">'.e($_GET['errmsg']).'</div>'; } ?>
<div class="row">
<?php
$cards=[
 'customers'=>'مشتریان (firstname,lastname,phone,email,account_no,address,ctype,currency,debit,credit)',
 'journal'=>'ژورنال (date,trans_type,account,currency,amount,description)',
 'sent'=>'حواله ارسالی (date,hawala_num,send_currency,send_amount,rec_currency,rec_amount,rate,sender,receiver,from,to)',
 'rec'=>'حواله دریافتی (همان ستون‌های ارسالی)',
 'transactions'=>'انتقالات (date,trans_num,currency,amount,from,to,description)',
];
foreach($cards as $k=>$d){
?>
<div class="col-md-4 mb-3"><div class="card"><div class="card-body">
<h5><?= e(['customers'=>t('مشتریان'),'journal'=>t('ژورنال'),'sent'=>t('ارسالی'),'rec'=>t('دریافتی'),'transactions'=>t('انتقالات')][$k]) ?></h5>
<small class="text-muted"><?= e($d) ?></small>
<form method="post" action="api/import.php" enctype="multipart/form-data" class="mt-2">
<input type="hidden" name="type" value="<?= $k ?>">
<input type="file" name="csv" accept=".csv" class="form-control mb-2" required>
<button class="btn btn-primary w-100"><?= t('ایمپورت') ?></button>
<a href="samples/<?= $k ?>.csv" class="btn btn-link w-100">⬇ <?= t('نمونه CSV') ?></a>
</form>
</div></div></div>
<?php } ?>
</div>
<div class="alert alert-info"><?= t('نکته ایمپورت') ?></div>
