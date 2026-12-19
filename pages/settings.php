<h3><?= t('تنظیمات سیستم') ?> (<?= t('اسعار') ?>، <?= t('تعین نرخ گل صبح') ?>)</h3>
<?php $lhImg = setting('letterhead_img',''); $lhTitle = setting('letterhead_title', APP_NAME); $lhSub = setting('letterhead_sub',''); $lhH = setting('letterhead_height','90'); ?>
<div class="card mb-3"><div class="card-body">
<h5 class="fw-bold mb-2"><?= t('سربرگ چاپ') ?> (Letterhead)</h5>
<p class="small text-muted"><?= t('این سربرگ بالای همه پرینت‌ها چاپ می‌شود.') ?></p>
<?php if($lhImg){ echo '<div class="mb-2 text-center"><img src="'.e($lhImg).'" style="max-width:100%;max-height:140px;border:1px solid #ddd;border-radius:8px" alt="letterhead"></div>'; } ?>
<?php if(is_admin()){ ?>
<form method="post" action="api/save_letterhead.php" enctype="multipart/form-data" class="row g-2">
<div class="col-md-4"><label class="small fw-bold"><?= t('عکس سربرگ') ?></label><input type="file" name="letterhead" accept=".jpg,.jpeg,.png,.webp,.gif" class="form-control"></div>
<div class="col-md-4"><label class="small fw-bold"><?= t('عنوان سربرگ') ?></label><input name="letterhead_title" value="<?= e($lhTitle) ?>" class="form-control" placeholder="<?= t('نام صرافی') ?>"></div>
<div class="col-md-4"><label class="small fw-bold"><?= t('زیرعنوان') ?></label><input name="letterhead_sub" value="<?= e($lhSub) ?>" class="form-control" placeholder="<?= t('تلفن، آدرس...') ?>"></div>
<div class="col-md-3"><label class="small fw-bold"><?= t('ارتفاع عکس در چاپ') ?> (px)</label><input name="letterhead_height" type="number" min="40" max="300" value="<?= e($lhH) ?>" class="form-control"></div>
<div class="col-md-9 d-flex align-items-end gap-2">
<button class="btn btn-success"><?= t('ذخیره سربرگ') ?></button>
<?php if($lhImg){ ?><button name="remove_img" value="1" class="btn btn-outline-danger" data-confirm="<?= t('حذف؟') ?>"><?= t('حذف عکس') ?></button><?php } ?>
</div>
</form>
<?php } else { echo '<div class="alert alert-info">فقط ادمین می‌تواند سربرگ را تغییر دهد.</div>'; } ?>
</div></div>
<div class="card"><div class="card-body table-responsive">
<form method="post" action="api/save_rates.php">
<table class="table table-bordered text-center"><thead><tr><th><?= t('ارز') ?></th><th><?= t('نام') ?></th><th><?= t('نرخ') ?></th><th><?= t('فارمول') ?></th></tr></thead>
<tbody>
<?php foreach(currency_list() as $c){ ?>
<tr><td><?= e($c['code']) ?></td><td><?= e($c['name_fa']) ?></td>
<td><input name="rate[<?= e($c['code']) ?>]" value="<?= e($c['rate_to_usd']) ?>" class="form-control" style="width:120px;margin:auto"></td>
<td><select name="formula[<?= e($c['code']) ?>]" class="form-select" style="width:120px;margin:auto"><option value="multiply" <?= $c['formula']==='multiply'?'selected':'' ?>><?= t('ضرب (*)') ?></option><option value="divide" <?= $c['formula']==='divide'?'selected':'' ?>><?= t('تقسیم (/)') ?></option></select></td></tr>
<?php } ?>
</tbody></table>
<button class="btn btn-success"><?= t('ذخیره نرخ ها') ?></button>
<a class="btn btn-dark" href="api/backup.php"><?= t('⬇ بکاپ دیتابیس') ?></a>
</form>
</div></div>
