<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('اسعار') ?></b></div>
<?php $isAdmin = is_admin(); ?>
<?php if(($_GET['err'] ?? '') === 'used'){ echo '<div class="alert alert-danger">'.t('این ارز در تراکنش‌ها استفاده شده و حذف ممکن نیست.').'</div>'; } ?>
<?php
$editCode = strtoupper(trim($_GET['edit'] ?? ''));
$editRow = null;
if($editCode !== ''){
  $st = db()->prepare("SELECT * FROM currencies WHERE code=?");
  $st->execute([$editCode]);
  $editRow = $st->fetch(PDO::FETCH_ASSOC);
}
?>
<div class="row">
<div class="col-md-4"><div class="list-card">
<h5 class="list-title mb-2"><?= t('ارز جدید') ?></h5>
<?php if($isAdmin){ ?>
<form method="post" action="api/save_currency.php">
<input name="code" class="form-control pill-input mb-2" placeholder="<?= t('کود (مثل EUR)') ?>" required>
<input name="name_fa" class="form-control pill-input mb-2" placeholder="<?= t('نام فارسی') ?>" required>
<input name="rate" type="number" step="any" class="form-control pill-input mb-2" placeholder="<?= t('نرخ به ارز محور') ?>">
<div class="form-check mb-2"><input type="checkbox" class="form-check-input" id="curHigher" name="is_higher" value="1"><label class="form-check-label" for="curHigher"><?= t('این ارز بالاتر از ارز ‌محور است') ?></label></div>
<button class="btn-search w-100"><?= t('ثبت') ?></button>
</form>
<?php } else { echo '<div class="alert alert-info">'.t('فقط ادمین می‌تواند ارز اضافه کند.').'</div>'; } ?>
</div>
<?php if($editRow && $isAdmin){ ?>
<div class="list-card mt-2">
<h5 class="list-title mb-2"><?= t('ویرایش ارز') ?> <?= e($editRow['code']) ?></h5>
<form method="post" action="api/update_currency.php">
<input type="hidden" name="code" value="<?= e($editRow['code']) ?>">
<div class="mb-2"><label class="small fw-bold"><?= t('کود (غیرقابل تغییر)') ?></label><input class="form-control pill-input" value="<?= e($editRow['code']) ?>" disabled></div>
<div class="mb-2"><label class="small fw-bold"><?= t('نام فارسی') ?></label><input name="name_fa" class="form-control pill-input" value="<?= e($editRow['name_fa']) ?>" required></div>
<div class="mb-2"><label class="small fw-bold"><?= t('نرخ به ارز محور') ?></label><input name="rate" type="number" step="any" class="form-control pill-input" value="<?= e($editRow['rate_to_usd']) ?>"></div>
<div class="form-check mb-2"><input type="checkbox" class="form-check-input" id="curHigherE" name="is_higher" value="1" <?= !empty($editRow['is_higher'])?'checked':'' ?>><label class="form-check-label" for="curHigherE"><?= t('این ارز بالاتر از ارز ‌محور است') ?></label></div>
<div class="d-flex gap-2"><button class="btn-search flex-grow-1"><?= t('ذخیره') ?></button><a href="?page=currencies" class="btn btn-secondary"><?= t('لغو') ?></a></div>
</form>
</div>
<?php } ?>
</div>
<div class="col-md-8"><div class="list-card">
<h5 class="list-title mb-2"><?= t('اسعار') ?> <small class="text-muted">— <?= t('راهنمای ترتیب اسعار') ?></small></h5>

<form method="post" action="api/save_rates.php">
<?php $baseCur = ex_base_code(); ?>
<?php if($isAdmin){ ?>
<div class="d-flex align-items-center gap-2 mb-2">
  <label class="fw-bold mb-0"><?= t('ارز ‌محور') ?>:</label>
  <select name="base_currency" class="form-select pill-input" style="max-width:180px">
    <?php foreach(currency_list() as $c){ ?><option value="<?= e($c['code']) ?>" <?= $c['code']===$baseCur?'selected':'' ?>><?= e($c['code'].' — '.$c['name_fa']) ?></option><?php } ?>
  </select>
  <small class="text-muted"><?= t('همهٔ گزارش‌ها و محاسبات به این ارز تبدیل می‌شوند') ?></small>
</div>
<?php } ?>
<div class="table-responsive">
<table class="table peach-table"><thead><tr><th><?= t('ترتیب') ?></th><th><?= t('کود') ?></th><th><?= t('نام') ?></th><th><?= t('نرخ به ارز محور') ?></th><th><?= t('بالای ارز‌محور؟') ?></th><?php if($isAdmin){ echo '<th>'.t('انجام').'</th>'; } ?></tr></thead>
<tbody>
<?php $i=0; foreach(currency_list() as $c){ $i++; ?>
<tr><td><b><?= $i ?></b></td><td><b><?= e($c['code']) ?></b></td><td><?= e($c['name_fa']) ?></td>
<td><?php if($isAdmin){ ?><input name="rate[<?= e($c['code']) ?>]" value="<?= e($c['rate_to_usd']) ?>" class="form-control pill-input" style="max-width:130px"><?php } else { echo e($c['rate_to_usd']); } ?></td>
<td><?php if($isAdmin){ ?><input type="checkbox" class="form-check-input" name="is_higher[<?= e($c['code']) ?>]" value="1" <?= !empty($c['is_higher'])?'checked':'' ?> title="<?= t('این ارز بالاتر از ارز ‌محور است') ?>"><?php } else { echo !empty($c['is_higher']) ? t('بلی') : t('نخیر'); } ?></td>
<?php if($isAdmin){ ?>
<td class="no-print"><div class="act-icons" style="display:flex;gap:6px">
<a title="<?= t('بالا') ?>" href="api/currency_order.php?code=<?= e($c['code']) ?>&dir=up">⬆</a>
<a title="<?= t('پایین') ?>" href="api/currency_order.php?code=<?= e($c['code']) ?>&dir=down">⬇</a>
<a class="edit" title="<?= t('ویرایش') ?>" href="?page=currencies&edit=<?= e($c['code']) ?>">✎</a>
<a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=currency&id=<?= e($c['code']) ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a>
</div></td>
<?php } ?>
</tr>
<?php } ?>
</tbody></table>
</div>
<?php if($isAdmin){ ?><button class="btn-search"><?= t('ذخیره نرخ‌ها') ?></button><?php } ?>
</form>
</div></div>
</div>
