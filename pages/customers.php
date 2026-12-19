<div class="crumbs"><?= t('مشتریان') ?> | <b><?= t('لیست') ?></b></div>
<?php
$type = $_GET['type']??'';
$where = $type? "WHERE ctype=".db()->quote($type):'';
$hl = $_GET['highlight']??'';
$rows=db()->query("SELECT * FROM customers $where ORDER BY CAST(code AS INTEGER), code LIMIT 10000")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php
$deleteMessages = [
  'used' => 'در حساب این مشتری معاملاتی وجود دارد که باید قبل از حذف حساب حذف شود.',
  'company' => 'حساب شرکت قابل حذف نیست.',
  'configured' => 'این مشتری به عنوان حساب خرج تنظیم شده است؛ ابتدا حساب خرج را تغییر دهید.',
  'not_found' => 'حساب مشتری پیدا نشد.',
  'error' => 'بررسی حساب مشتری انجام نشد؛ برای حفاظت از معاملات، حساب حذف نشد.',
  'deleted' => 'حساب مشتری با موفقیت حذف شد.',
];
$deleteResult = (string)($_GET['delete_result'] ?? '');
if (isset($deleteMessages[$deleteResult])) { ?>
<div <?= $deleteResult === 'deleted' ? 'data-toast="success" data-toast-params="delete_result"' : 'data-toast="warning" data-toast-keep data-toast-params="delete_result"' ?> class="alert <?= $deleteResult === 'deleted' ? 'alert-success' : 'alert-warning' ?>" role="alert"><?= e(t($deleteMessages[$deleteResult])) ?></div>
<?php } ?>
<div class="list-card">
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
<h3 class="list-title"><?= t('فهرست مشتریان') ?><?= $type?' ('.e($type).')':'' ?></h3>
<div class="d-flex gap-2">
<a class="btn-new text-decoration-none" href="?page=customers_add"><?= t('ثبت مشتری جدید') ?> ⊕</a>
<button class="btn-cols" id="cuColsBtn"><?= t('تنظیم ستون‌ها') ?></button>
</div>
</div>
<?php cols_panel([t('اشماره'),t('نام'),t('نام خانوادگی'),t('موبایل #'),t('حساب'),t('نوعیت'),t('ادرس ا'),t('استیتمنت'),t('اسکن ششت'),'By',t('عمل')],'cuCols'); ?>
<?php export_pills('api/export_csv.php?t=customers','cuCopy'); ?>
<div class="mb-2 d-flex gap-2 flex-wrap no-print">
<a class="pill text-decoration-none" href="?page=customers"><?= t('همه') ?></a>
<?php foreach(customer_types() as $k=>$tn){ echo "<a class='pill text-decoration-none' href='?page=customers&type=".e($k)."' style='".($type===$k?'background:#14b8a6;color:#fff':'')."'>".e($tn)."</a>"; } ?>
</div>
<style>table.teal-table thead th{background:#14b8a6!important;color:#fff!important;font-weight:900;font-size:14px;border:1px solid #0d9488!important}table.teal-table tbody td{border:1px solid #eee!important;font-size:13px;vertical-align:middle}</style>
<div class="table-responsive"><table class="table teal-table datatable sticky-act" id="cuTable">
<thead><tr><th><?= t('اشماره') ?></th><th><?= t('نام') ?></th><th><?= t('نام خانوادگی') ?></th><th><?= t('موبایل #') ?></th><th><?= t('حساب') ?></th><th><?= t('نوعیت') ?></th><th><?= t('ادرس ا') ?></th><th><?= t('استیتمنت') ?></th><th><?= t('اسکن ششت') ?></th><th>By</th><th class="no-print"><?= t('عمل') ?></th></tr></thead>
<tbody>
<?php $i=0; foreach($rows as $r){ $i++; ?>
<tr style="<?= $hl===$r['id']?'background:#fff3cd':'' ?>">
<td><b><?= $i ?></b></td><td><?= e($r['firstname']) ?></td><td><?= e($r['lastname']) ?></td>
<td><?= e($r['phone']) ?></td><td><b><?= e($r['code']) ?></b></td><td><span class="status-pill"><?= e(customer_type_label($r['ctype']??'general')) ?></span></td><td><?= e($r['address']) ?></td>
<td><a title="<?= t('استیتمنت') ?>" href="?page=reports&customer=<?= e($r['id']) ?>">👁</a></td>
<td><?= $r['photo']?"<a title='".t('اسکن ششت')."' href='".e($r['photo'])."' target='_blank'>👁</a>":'—' ?></td>
<td><?= e($r['created_by']?:'وحیدالله') ?></td>
<td class="no-print"><div class="act-icons">
<a class="edit" title="<?= t('بلانس') ?>" href="#" onclick="openBalanceModal('<?= e($r['id']) ?>');return false;">⚖</a>
<a class="edit" title="<?= t('استیتمنت') ?>" href="?page=reports&customer=<?= e($r['id']) ?>">👁</a>
<a class="edit" title="<?= t('ویرایش') ?>" href="?page=customers_add&edit=<?= e($r['id']) ?>">✎</a>
<a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=customer&id=<?= e($r['id']) ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a>
</div></td></tr>
<?php } ?>
</tbody></table></div>
</div>
<?php list_init_js('cuTable','cuCols','cuColsBtn','cuCopy',9); ?>
