<div class="crumbs"><?= t('مصارف') ?> | <b><?= t('لیست') ?></b></div>
<?php
$f_q=trim($_GET['q']??''); $f_cat=$_GET['category']??''; $f_cur=$_GET['currency']??'';
$f_from=$_GET['from']??''; $f_to=$_GET['to']??'';
$where=[]; $p=[];
if($f_from!==''){ $where[]="date>=?"; $p[]=$f_from; }
if($f_to!==''){ $where[]="date<=?"; $p[]=$f_to; }
if($f_cat!==''){ $where[]="category=?"; $p[]=$f_cat; }
if($f_cur!==''){ $where[]="currency1=?"; $p[]=$f_cur; }
if($f_q!==''){ $where[]="(title LIKE ? OR description LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
$sql="SELECT * FROM expenses".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC LIMIT 5000";
$st=db()->prepare($sql); $st->execute($p); $rows=$st->fetchAll(PDO::FETCH_ASSOC);
$cats=db()->query("SELECT * FROM expense_categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$expQ=http_build_query(array_filter(['t'=>'expenses','from'=>$f_from,'to'=>$f_to,'q'=>$f_q]));
?>
<div class="filter-card mb-3"><form method="get">
<input type="hidden" name="page" value="expenses">
<div class="row g-2">
<div class="col-md-3"><label><?= t('واژه کلیدی') ?></label><input name="q" value="<?= e($f_q) ?>" class="form-control pill-input" placeholder="<?= t('واژه کلیدی') ?>"></div>
<div class="col-md-3"><label><?= t('شاخه') ?></label><select name="category" class="form-select pill-input"><option value="">-<?= t('تایپ کنید') ?>-</option>
<?php foreach($cats as $c){ $s=$f_cat===$c['name']?'selected':''; echo "<option $s>".e($c['name'])."</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('واحد پول') ?></label><select name="currency" class="form-select pill-input"><option value=""><?= t('همه') ?></option>
<?php foreach(currency_list() as $c){ $s=$f_cur===$c['code']?'selected':''; echo "<option value='{$c['code']}' $s>{$c['name_fa']}</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-12 d-flex gap-2"><button class="btn-search"><?= t('جستجو') ?></button><a href="?page=expenses" class="btn-clear text-decoration-none"><?= t('پاک') ?></a></div>
</div>
</form></div>

<div class="list-card">
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
<h3 class="list-title"><?= t('لیست مصارف') ?></h3>
<div class="d-flex gap-2">
<button class="btn-new" data-bs-toggle="modal" data-bs-target="#expenseModal"><?= t('ثبت جدید') ?> ⊕</button>
<button class="btn-cols" id="ex2ColsBtn"><?= t('تنظیم ستون‌ها') ?></button>
</div>
</div>
<?php cols_panel(['#Sr',t('تاریخ'),t('نام مصرف'),t('شاخه'),t('مبلغ'),t('جزئیات'),t('ذریعه'),t('انجام')],'ex2Cols'); ?>
<?php export_pills('api/export_csv.php?'.$expQ,'ex2Copy'); ?>
<div class="table-responsive"><table class="table peach-table datatable sticky-act" id="ex2Table">
<thead><tr><th><?= t('#Sr') ?></th><th><?= t('تاریخ') ?></th><th><?= t('نام مصرف') ?></th><th><?= t('شاخه') ?></th><th><?= t('مبلغ') ?></th><th><?= t('جزئیات') ?></th><th><?= t('ذریعه') ?></th><th class="no-print"><?= t('انجام') ?></th></tr></thead>
<tbody>
<?php foreach($rows as $r){ ?>
<tr><td><b><?= $r['id'] ?></b></td>
<td><b><?= fdate($r['date']) ?></b><?= time_badge($r['created_at']) ?></td>
<td><b><?= e($r['title']) ?></b></td><td><?= e($r['category']) ?></td>
<td class="amt"><?= fa_num($r['amount1']) ?> <small><?= e($r['currency1']) ?></small></td>
<td><?= e($r['description']) ?></td><td><?= e($r['created_by']?:'وحیدالله') ?></td>
<td class="no-print"><div class="act-icons">
<a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=expense&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a>
</div></td></tr>
<?php } ?>
</tbody></table></div>
</div>
<?php list_init_js('ex2Table','ex2Cols','ex2ColsBtn','ex2Copy',7); ?>
