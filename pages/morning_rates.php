<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('تعین نرخ گل صبح') ?></b></div>
<div class="row">
<div class="col-md-4"><div class="list-card">
<h5 class="list-title mb-2"><?= t('نرخ جدید صبح') ?></h5>
<form method="post" action="api/save_morning_rate.php">
<div class="mb-2"><label class="fw-bold small"><?= t('تاریخ') ?></label><input type="date" name="date" value="<?= today() ?>" class="form-control pill-input"></div>
<div class="mb-2"><label class="fw-bold small"><?= t('ارز') ?></label><select name="currency" class="form-select pill-input">
<?php foreach(currency_list() as $c){ echo "<option value='{$c['code']}'>{$c['name_fa']}</option>"; } ?>
</select></div>
<div class="mb-2"><label class="fw-bold small"><?= t('نرخ') ?></label><input name="rate" type="number" step="any" class="form-control pill-input" required></div>
<button class="btn-search w-100"><?= t('ثبت') ?></button>
</form>
</div></div>
<div class="col-md-8"><div class="list-card">
<h5 class="list-title mb-2"><?= t('نرخ‌های ثبت‌شده') ?></h5>
<div class="table-responsive">
<table class="table peach-table datatable"><thead><tr><th><?= t('تاریخ') ?></th><th><?= t('ارز') ?></th><th><?= t('نرخ') ?></th></tr></thead>
<tbody>
<?php foreach(db()->query("SELECT * FROM morning_rates ORDER BY date DESC,id DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC) as $r){ ?>
<tr><td><b><?= fdate($r['date']) ?></b></td><td><?= e($r['currency']) ?></td><td class="amt"><b><?= e($r['rate']) ?></b></td></tr>
<?php } ?>
</tbody></table>
</div>
</div></div>
</div>
