<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('نماینده گان') ?></b></div>
<div class="row">
<div class="col-md-4"><div class="list-card">
<h5 class="list-title mb-2"><?= t('نماینده جدید') ?></h5>
<form method="post" action="api/save_simple.php">
<input type="hidden" name="t" value="agents">
<input name="name" class="form-control pill-input mb-2" placeholder="<?= t('نام') ?>" required>
<input name="phone" class="form-control pill-input mb-2" placeholder="<?= t('تلیفون') ?>">
<input name="commission" type="number" step="any" class="form-control pill-input mb-2" placeholder="<?= t('کمیشن') ?>">
<button class="btn-search w-100"><?= t('ثبت') ?></button>
</form>
</div></div>
<div class="col-md-8"><div class="list-card">
<div class="table-responsive">
<table class="table peach-table datatable sticky-act"><thead><tr><th>#</th><th><?= t('نام') ?></th><th><?= t('تلیفون') ?></th><th><?= t('کمیشن') ?></th><th class="no-print"><?= t('انجام') ?></th></tr></thead>
<tbody>
<?php foreach(db()->query("SELECT * FROM agents ORDER BY id")->fetchAll(PDO::FETCH_ASSOC) as $r){ ?>
<tr><td><b><?= $r['id'] ?></b></td><td><b><?= e($r['name']) ?></b></td><td><?= e($r['phone']) ?></td><td><?= e($r['commission']) ?></td>
<td class="no-print"><a class="btn btn-sm btn-danger" href="api/delete.php?t=agent&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>"><?= t('حذف') ?></a></td></tr>
<?php } ?>
</tbody></table>
</div>
</div></div>
</div>
