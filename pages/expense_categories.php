<div class="crumbs"><?= t('مصارف') ?> | <b><?= t('شاخه های مصارف') ?></b></div>
<div class="row">
<div class="col-md-4"><div class="list-card">
<h5 class="list-title mb-2"><?= t('شاخه جدید') ?></h5>
<form method="post" action="api/save_category.php">
<div class="mb-2"><label class="fw-bold small"><?= t('نام شاخه') ?></label><input name="name" class="form-control pill-input" required></div>
<button class="btn-search w-100"><?= t('ثبت') ?></button>
</form>
</div></div>
<div class="col-md-8"><div class="list-card">
<h5 class="list-title mb-2"><?= t('شاخه های مصارف') ?></h5>
<div class="table-responsive">
<table class="table peach-table datatable sticky-act"><thead><tr><th>#</th><th><?= t('نام') ?></th><th><?= t('تعداد مصارف') ?></th><th class="no-print"><?= t('انجام') ?></th></tr></thead>
<tbody>
<?php foreach(db()->query("SELECT * FROM expense_categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC) as $r){
  $n=db()->prepare("SELECT COUNT(*) FROM expenses WHERE category=?"); $n->execute([$r['name']]); ?>
<tr><td><b><?= $r['id'] ?></b></td><td><b><?= e($r['name']) ?></b></td><td><?= $n->fetchColumn() ?></td>
<td class="no-print"><a class="btn btn-sm btn-danger" href="api/delete.php?t=expcat&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>"><?= t('حذف') ?></a></td></tr>
<?php } ?>
</tbody></table>
</div>
</div></div>
</div>
