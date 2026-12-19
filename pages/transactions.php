<div class="crumbs"><?= t('تراکنش های حساب') ?> | <b><?= t('لیست') ?></b></div>
<?php
$f_q=trim($_GET['q']??''); $f_cur=$_GET['currency']??''; $f_acc=$_GET['account']??'';
$f_from=$_GET['from']??''; $f_to=$_GET['to']??'';
$where=[]; $p=[];
if($f_from!==''){ $where[]="date>=?"; $p[]=$f_from; }
if($f_to!==''){ $where[]="date<=?"; $p[]=$f_to; }
if($f_acc!==''){ $where[]="(from_account=? OR to_account=?)"; $p[]=$f_acc; $p[]=$f_acc; }
if($f_cur!==''){ $where[]="currency=?"; $p[]=$f_cur; }
if($f_q!==''){ $where[]="(description LIKE ? OR trans_num LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
$sql="SELECT * FROM transactions".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC LIMIT 5000";
$st=db()->prepare($sql); $st->execute($p); $rows=$st->fetchAll(PDO::FETCH_ASSOC);
$allCust=db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC);
$expQ=http_build_query(array_filter(['t'=>'transactions','from'=>$f_from,'to'=>$f_to,'currency'=>$f_cur,'account'=>$f_acc,'q'=>$f_q]));
?>
<div class="filter-card mb-3"><form method="get">
<input type="hidden" name="page" value="transactions">
<div class="row g-2">
<div class="col-md-1"><button class="btn-search w-100 mt-4"><?= t('جستجو') ?></button></div>
<div class="col-md-2"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('حساب') ?></label><select name="account" class="form-select pill-input"><option value="">--<?= t('تایپ کنید') ?>--</option>
<?php foreach($allCust as $c){ $s=$f_acc===$c['id']?'selected':''; echo "<option value='{$c['id']}' $s>{$c['code']} {$c['firstname']} {$c['lastname']}</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('واحد پول') ?></label><select name="currency" class="form-select pill-input"><option value="">--<?= t('تایپ کنید') ?>--</option>
<?php foreach(currency_list() as $c){ $s=$f_cur===$c['code']?'selected':''; echo "<option value='{$c['code']}' $s>{$c['name_fa']}</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('جستجو') ?></label><input name="q" value="<?= e($f_q) ?>" class="form-control pill-input" placeholder="<?= t('جستجو') ?>"></div>
</div>
</form></div>

<div class="list-card">
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
<div><button class="btn-cols" id="trColsBtn"><?= t('تنظیم ستون‌ها') ?></button></div>
<button class="btn-new" data-bs-toggle="modal" data-bs-target="#transactionModal"><?= t('ثبت جدید') ?> ⊕</button>
</div>
<?php cols_panel(['#',t('تاریخ'),t('معامله #'),t('حساب بنام'),t('حساب جمع'),t('مبلغ بنام'),t('مبلغ جمع'),t('جزئیات'),t('وضعیت'),t('به ذریعه'),t('انجام')],'trCols'); ?>
<?php export_pills('api/export_csv.php?'.$expQ,'trCopy'); ?>
<div class="table-responsive"><table class="table peach-table datatable sticky-act" id="trTable">
<thead><tr><th>#</th><th><?= t('تاریخ') ?></th><th><?= t('معامله #') ?></th><th><?= t('حساب بنام') ?></th><th><?= t('حساب جمع') ?></th><th><?= t('مبلغ بنام') ?></th><th><?= t('مبلغ جمع') ?></th><th><?= t('جزئیات') ?></th><th><?= t('وضعیت') ?></th><th><?= t('به ذریعه') ?></th><th class="no-print"><?= t('انجام') ?></th></tr></thead>
<tbody>
<?php foreach($rows as $r){ ?>
<tr><td><b><?= $r['id'] ?></b></td>
<td><b><?= fdate($r['date']) ?></b><?= time_badge($r['created_at']) ?></td>
<td><b><?= e($r['trans_num']) ?></b></td>
<td><b><?= e(account_label($r['from_account'])) ?></b></td>
<td><b><?= e(account_label($r['to_account'])) ?></b></td>
<td class="amt red"><?= fa_num($r['amount']) ?> <small><?= e($r['currency']) ?></small></td>
<td class="amt green"><?= fa_num($r['amount']) ?> <small><?= e($r['currency']) ?></small></td>
<td><?= e($r['description']) ?></td>
<td><?= ($r['status']??'pending')==='done'?'<span class="status-pill green">✓</span>':'<span class="red fw-bold">✕</span>' ?></td>
<td><?= e($r['created_by']?:'وحیدالله') ?></td>
<td class="no-print"><div class="act-icons">
<a class="ok" title="<?= t('تایید') ?>" href="api/transaction_status.php?id=<?= $r['id'] ?>&s=done">✓</a>
<a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=transaction&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a>
<a class="edit" title="<?= t('ویرایش') ?>" href="?page=transactions&q=<?= $r['id'] ?>">✎</a>
</div></td></tr>
<?php } ?>
</tbody></table></div>
</div>
<?php list_init_js('trTable','trCols','trColsBtn','trCopy',10); ?>
