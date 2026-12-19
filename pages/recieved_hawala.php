<div class="crumbs"><?= t('حواله دریافتی') ?> | <b><?= t('لیست حواله های دریافتی') ?></b></div>
<?php
require_once BASE_DIR.'/lib/rec_undo.php';
if(empty($_SESSION['rec_execute_csrf']))$_SESSION['rec_execute_csrf']=bin2hex(random_bytes(32));
$f_q=trim($_GET['q']??''); $f_st=$_GET['fstatus']??($_GET['status']??'');
$f_acc=$_GET['account']??''; $f_type=$_GET['type']??'';
$f_from=$_GET['from']??''; $f_to=$_GET['to']??'';
$dateField=($_GET['date_field']??'registration')==='execution'?'execution':'registration';
$dateColumn=$dateField==='execution'?'execution_date':'date';
$where=[]; $p=[];
if($f_from!==''){ $where[]="$dateColumn>=?"; $p[]=$f_from; }
if($f_to!==''){ $where[]="$dateColumn<=?"; $p[]=$f_to; }
if($f_st!==''){ $where[]="status=?"; $p[]=$f_st; }
if($f_acc!==''){ $where[]="to_account=?"; $p[]=$f_acc; }
if($f_type==='cash'||$f_type==='account'){ $where[]="rec_type=?"; $p[]=$f_type==='cash'?'rec_hawala_without_account':'rec_hawala_with_account'; }
if($f_q!==''){ $where[]="(sender LIKE ? OR receiver LIKE ? OR hawala_num LIKE ? OR province LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
$sql="SELECT * FROM rec_hawala".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC LIMIT 5000";
$st=db()->prepare($sql); $st->execute($p); $rows=$st->fetchAll(PDO::FETCH_ASSOC);
$allCust=db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC);
$canWrite=(current_user()['role']??'')!=='viewer';
$expQ=http_build_query(array_filter(['t'=>'rec','date_field'=>$dateField,'from'=>$f_from,'to'=>$f_to,'fstatus'=>$f_st,'account'=>$f_acc,'q'=>$f_q]));
?>
<div class="filter-card mb-3"><form method="get">
<input type="hidden" name="page" value="recieved_hawala">
<div class="row g-2">
<div class="col-md-3"><label><?= t('واژه کلیدی') ?></label><input name="q" value="<?= e($f_q) ?>" class="form-control pill-input" placeholder="<?= t('واژه کلیدی') ?>"></div>
<div class="col-md-3"><label><?= t('وضعیت') ?></label><select name="fstatus" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<?php foreach(['pending'=>t('نااجرا'),'done'=>t('اجراشده'),'cancelled'=>t('لغوشده')] as $k=>$v){ $s=$f_st===$k?'selected':''; echo "<option value='$k' $s>$v</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('حساب') ?></label><select name="account" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<?php foreach($allCust as $c){ $s=$f_acc===$c['id']?'selected':''; echo "<option value='{$c['id']}' $s>{$c['code']} {$c['firstname']} {$c['lastname']}</option>"; } ?>
</select></div>
<div class="col-md-3"><label>مبنای تاریخ</label><select class="form-select pill-input" name="date_field"><option value="registration" <?= $dateField==='registration'?'selected':'' ?>>تاریخ ثبت / دریافت</option><option value="execution" <?= $dateField==='execution'?'selected':'' ?>>تاریخ اجرا</option></select></div>
<div class="col-md-3"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('نوع') ?></label><select name="type" class="form-select pill-input"><option value=""><?= t('انتخاب') ?></option><option value="cash" <?= $f_type==='cash'?'selected':'' ?>><?= t('نقده') ?></option><option value="account" <?= $f_type==='account'?'selected':'' ?>><?= t('ازحساب') ?></option></select></div>
<div class="col-md-6 d-flex align-items-end"><button class="btn-search"><?= t('جستجو') ?></button></div>
</div>
</form></div>

<div class="list-card">
<form method="post" action="api/pass_hawala.php" id="passForm">
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
<h3 class="list-title"><?= t('لیست حواله های دریافتی') ?></h3>
<div class="d-flex gap-2 flex-wrap">
<button type="button" class="btn-cols" data-sarafi-print data-print-table="#recTable" data-print-title="<?= t('لیست حواله های دریافتی') ?>"><?= t('چاپ کردن لیست') ?></button>
<button type="button" class="btn-cols" id="recColsBtn"><?= t('تنظیم ستون ها') ?></button>
<button type="button" class="btn-new" data-bs-toggle="modal" data-bs-target="#recHawalaModal"><?= t('ثبت جدید') ?> ⊕</button>
</div>
</div>
<div class="alert alert-info py-1 small">ثبت=pending + نماینده قرضدار (بدون کیش) | پاس به <b>شرکت</b>=نقد اجرا، پول از دخل خارج می‌شود (کیش −، فقط نقده) | پاس به <b>حساب دیگر</b>=جمع بدون کیش + نوعیت به <b>ازحساب</b> تغییر می‌کند</div>
<div class="d-flex align-items-center gap-3 mb-2 flex-wrap">
<button type="submit" class="btn-pass" data-confirm="<?= t('حواله‌های انتخاب‌شده پاس شود؟') ?>"><?= t('پاس') ?></button>
<div class="flex-grow-1" style="min-width:250px"><label class="fw-bold small"><?= t('پاس به حساب:') ?> (شرکت=نقد/کیش، غیرشرکت=جمع بدون کیش + ازحساب)</label>
<select name="pass_to" class="form-select pill-input" required><option value="">--انتخاب--</option>
<?php $compId=company_account_id(); foreach($allCust as $c){ $isComp=$c['id']===$compId?' [شرکت/نقد]':''; echo "<option value='{$c['id']}'>{$c['code']} {$c['firstname']} {$c['lastname']}$isComp</option>"; } ?>
</select></div>
</div>
<?php cols_panel(['✓',t('تاریخ ثبت'),t('تاریخ اجرا'),t('حواله#'),t('فرستنده'),t('گیرنده'),t('ازنمایندگی'),t('نوع'),t('مبلغ'),t('وضعیت'),t('حساب'),t('انجام')],'recCols'); ?>
<div class="export-pills mb-2 no-print">
<button type="button" class="pill" data-sarafi-print data-print-title="لیست حواله های دریافتی">Print</button>
<button type="button" class="pill" id="recCopy">Copy</button>
<a class="pill text-decoration-none" href="api/export_csv.php?<?= $expQ ?>">Excel</a>
<a class="pill text-decoration-none" href="api/export_csv.php?<?= $expQ ?>">CSV</a>
<button type="button" class="pill" data-sarafi-print data-print-title="لیست حواله های دریافتی">PDF</button>
</div>
<div class="table-responsive"><table class="table peach-table datatable sticky-act" id="recTable">
<thead><tr><th class="no-print"><input type="checkbox" id="recAll"></th><th><?= t('تاریخ ثبت') ?></th><th><?= t('تاریخ اجرا') ?></th><th><?= t('حواله#') ?></th><th><?= t('فرستنده') ?></th><th><?= t('گیرنده') ?></th><th><?= t('ازنمایندگی') ?></th><th>نوع</th><th><?= t('مبلغ') ?></th><th><?= t('وضعیت') ?></th><th><?= t('حساب') ?></th><th class="no-print"><?= t('انجام') ?></th></tr></thead>
<tbody>
<?php foreach($rows as $r){
  $time=$r['created_at']?date('h:i:s A',strtotime($r['created_at'])):'';
  $stTx=$r['status']==='done'?t('اجرا'):($r['status']==='cancelled'?t('لغو'):t('نااجرا'));
  $stCls=$r['status']==='cancelled'?'red':($r['status']==='pending'?'':'green');
  $typeTx=($r['rec_type']??'rec_hawala_without_account')==='rec_hawala_without_account'?'نقده':'ازحساب';
  $isPending=($r['status']??'')==='pending';
?>
<tr class="recv-row"><td class="no-print"><?php if($isPending){ ?><input type="checkbox" name="ids[]" value="<?= $r['id'] ?>" class="rec-check"><?php } else { ?><span class="text-muted">—</span><?php } ?></td>
<td><b><?= fdate($r['date']) ?></b><br><span class="time-badge">🕐 <?= e($time) ?></span></td>
<td><?= !empty($r['execution_date']) ? e(fdate($r['execution_date'])) : '—' ?></td>
<td><b><?= e($r['hawala_num']) ?></b></td><td><?= e($r['sender']) ?></td><td><?= e($r['receiver']) ?></td>
<td><b><?= e(account_label($r['from_account'])) ?></b></td>
<td><span class="status-pill"><?= $typeTx ?></span></td>
<td class="amt"><?= fa_num($r['send_amount']) ?> <small><?= e($r['send_currency']) ?></small></td>
<td><?php if ($isPending && $canWrite) { ?>
<a class="status-pill text-decoration-none" data-rec-execute="<?= (int)$r['id'] ?>" href="?page=rec_execute&amp;id=<?= (int)$r['id'] ?>" title="ثبت مشخصات و اجرای تکی"><?= $stTx ?></a>
<?php } else { ?><span class="status-pill <?= $stCls ?>"><?= $stTx ?></span><?php } ?></td>
<td><?= e(account_label($r['to_account'])) ?></td>
<td class="no-print"><div class="act-icons">
<?php if($canWrite){ ?><a class="ok" title="سند و جزئیات اجرا" href="?page=rec_execute&amp;id=<?= (int)$r['id'] ?>">▤</a><a class="edit edit-rec" title="ویرایش عمومی حواله" href="#" data-edit="<?= e(json_encode($r, JSON_UNESCAPED_UNICODE)) ?>">✎</a><?php } ?>
<?php if($canWrite && $r['status']==='done'){ ?><a class="edit rec-execution-edit" title="ویرایش مشخصات اجرا" aria-label="ویرایش مشخصات اجرا" href="?page=rec_execute&amp;id=<?= (int)$r['id'] ?>&amp;edit=1">✎ اجرا</a><?php } ?>
<?php if($canWrite && $r['status']==='done'){ ?>
<a class="no" href="#" title="لغو اجرا / برگشت به نااجرا (Undo)" aria-label="لغو اجرا (Undo)" data-rec-undo="<?= (int)$r['id'] ?>" data-number="<?= e($r['hawala_num']?:('#'.$r['id'])) ?>" data-amount="<?= e(fa_num($r['send_amount']).' '.$r['send_currency']) ?>" data-version="<?= e(rec_execution_version($r)) ?>" data-csrf="<?= e($_SESSION['rec_execute_csrf']) ?>" data-origin-known="<?= rec_execution_origin(db(),$r)?'1':'0' ?>">↶</a>
<?php } ?>
<a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=rec&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a>
</div></td></tr>
<?php } ?>
</tbody></table></div>
</form>
</div>
<script>
$(function(){
try{var _cs=['#recTable','recCols','recColsBtn'];if(window.initColToggle){window.initColToggle(_cs[0],_cs[1],_cs[2]);}else{(window.__colsQueue=window.__colsQueue||[]).push(_cs);}}catch(e){}
try{
const tbl=listTable('#recTable');
document.getElementById('recAll').onchange=e=>document.querySelectorAll('.rec-check').forEach(c=>c.checked=e.target.checked);
document.getElementById('recCopy').onclick=()=>{
  let t='';tbl.rows({search:'applied'}).every(function(){t+=Array.from(this.data()).slice(1,11).map(x=>String(x).replace(/<[^>]*>/g,'').trim()).join('\t')+'\n';});
  navigator.clipboard.writeText(t).then(()=>toast('<?= t('کپی شد') ?>'));
};
}catch(e){}
});
</script>

<script defer src="assets/js/rec-undo.js?v=<?= filemtime(BASE_DIR.'/assets/js/rec-undo.js') ?>"></script>
