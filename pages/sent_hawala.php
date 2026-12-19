<div class="crumbs"><?= t('حواله های ارسالی') ?> | <b><?= t('لیست') ?></b></div>
<?php
$f_q=trim($_GET['q']??''); $f_cur=$_GET['currency']??''; $f_acc=$_GET['account']??'';
$f_type=$_GET['type']??''; $f_from=$_GET['from']??''; $f_to=$_GET['to']??'';
$where=[]; $p=[];
if($f_from!==''){ $where[]="date>=?"; $p[]=$f_from; }
if($f_to!==''){ $where[]="date<=?"; $p[]=$f_to; }
if($f_cur!==''){ $where[]="send_currency=?"; $p[]=$f_cur; }
if($f_acc!==''){ $where[]="(from_account=? OR to_account=?)"; $p[]=$f_acc; $p[]=$f_acc; }
if($f_type==='simple'||$f_type==='exchange'){ $where[]="hawala_is_rate=?"; $p[]=$f_type; }
if($f_q!==''){ $where[]="(sender LIKE ? OR receiver LIKE ? OR hawala_num LIKE ? OR province LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
$sql="SELECT * FROM sent_hawala".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC LIMIT 5000";
$st=db()->prepare($sql); $st->execute($p); $rows=$st->fetchAll(PDO::FETCH_ASSOC);
$allCust=db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC);
$canWrite=(current_user()['role']??'')!=='viewer';
$expQ=http_build_query(array_filter(['t'=>'sent','from'=>$f_from,'to'=>$f_to,'currency'=>$f_cur,'account'=>$f_acc,'q'=>$f_q]));
?>
<div class="filter-card mb-3"><form method="get">
<input type="hidden" name="page" value="sent_hawala">
<div class="row g-2">
<div class="col-md-3"><label>Keyword</label><input name="q" value="<?= e($f_q) ?>" class="form-control pill-input" placeholder="Keyword"></div>
<div class="col-md-3"><label><?= t('ارسال ارز') ?></label><select name="currency" class="form-select pill-input"><option value="">--<?= t('تایپ کنید') ?>--</option>
<?php foreach(currency_list() as $c){ $s=$f_cur===$c['code']?'selected':''; echo "<option value='{$c['code']}' $s>{$c['name_fa']}</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('حساب') ?></label><select name="account" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<?php foreach($allCust as $c){ $s=$f_acc===$c['id']?'selected':''; echo "<option value='{$c['id']}' $s>{$c['code']} {$c['firstname']} {$c['lastname']}</option>"; } ?>
</select></div>
<div class="col-md-3"><label>Type</label><select name="type" class="form-select pill-input"><option value="">--<?= t('تایپ کنید') ?>--</option><option value="simple" <?= $f_type==='simple'?'selected':'' ?>><?= t('ساده') ?></option><option value="exchange" <?= $f_type==='exchange'?'selected':'' ?>><?= t('تبادله') ?></option></select></div>
<div class="col-md-3"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-6 d-flex align-items-end gap-2">
<button class="btn-search"><?= t('جستجو') ?></button>
<a href="?page=sent_hawala" class="btn-clear text-decoration-none"><?= t('پاک کردن فیلتر') ?></a>
</div>
</div>
</form></div>

<div class="list-card">
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
<h3 class="list-title"><?= t('لیست حواله های ارسال شده') ?></h3>
<div class="d-flex gap-2">
<button class="btn-new" data-bs-toggle="modal" data-bs-target="#sentHawalaModal"><?= t('ثبت جدید') ?> ⊕</button>
<button class="btn-cols" id="sentColsBtn"><?= t('تنظیم ستون‌ها') ?></button>
</div>
</div>
<?php cols_panel([t('تاریخ'),t('فرستنده'),t('گیرنده'),'From/Acc','To/Acc',t('نمبرحواله'),t('نوع'),t('مبلغ'),'Com',t('انجام')],'sentColsV2'); ?>
<div class="export-pills mb-2 no-print">
<button class="pill" data-sarafi-print data-print-title="لیست حواله های ارسال شده">Print</button>
<button class="pill" id="sentCopy">Copy</button>
<a class="pill text-decoration-none" href="api/export_csv.php?<?= $expQ ?>">Excel</a>
<a class="pill text-decoration-none" href="api/export_csv.php?<?= $expQ ?>">CSV</a>
<button class="pill" data-sarafi-print data-print-title="لیست حواله های ارسال شده">PDF</button>
</div>
<div class="alert alert-info py-1 small">نقد: از=فقط شرکت + کیش ✓ | حساب: از=همه مشتریان (قرضدار)، بدون کیش — هر دو روی بلانس اثر می‌کنند</div>
<div class="table-responsive"><table class="table peach-table datatable sticky-act" id="sentTable" data-cols-version="2">
<thead><tr><th><?= t('تاریخ') ?></th><th><?= t('فرستنده') ?></th><th><?= t('گیرنده') ?></th><th>From/Acc</th><th>To/Acc</th><th><?= t('نمبرحواله') ?></th><th>نوع</th><th><?= t('مبلغ') ?></th><th>Com</th><th class="no-print"><?= t('انجام') ?></th></tr></thead>
<tbody>
<?php foreach($rows as $r){
  $time=$r['created_at']?date('h:i:s A',strtotime($r['created_at'])):'';
  $com=(float)$r['dr_comm']+(float)$r['cr_comm'];
  $typeTx=($r['sent_type']??'sent_hawala_cash')==='sent_hawala_cash'?'نقد':'حساب';
  $typeCls=($r['sent_type']??'')==='sent_hawala_cash'?'green':'';
?>
<tr class="<?= $r['status']==='cancelled'?'bg-cancel-row':'' ?>"><td><b><?= fdate($r['date']) ?></b><br><span class="time-badge">🕐 <?= e($time) ?></span></td>
<td><?= e($r['sender']) ?></td><td><?= e($r['receiver']) ?></td>
<td><b><?= e(account_label($r['from_account'])) ?></b></td><td><b><?= e(account_label($r['to_account'])) ?></b></td>
<td><b><?= e($r['hawala_num']) ?></b><?php if($r['status']==='cancelled'){ ?><small class="d-block text-danger">لغوشده</small><?php } ?></td>
<td><span class="status-pill <?= $typeCls ?>"><?= $typeTx ?></span></td>
<td class="amt"><?= fa_num($r['send_amount']) ?> <small><?= e($r['send_currency']) ?></small></td>
<td class="amt"><?= fa_num($com) ?></td>
<td class="no-print"><div class="act-icons">
<?php if($canWrite){ ?><a class="edit edit-sent" title="<?= t('ویرایش') ?>" href="#" data-edit="<?= e(json_encode($r, JSON_UNESCAPED_UNICODE)) ?>">✎</a><?php } ?>
<?php if(($r['status']??'')==='cancelled'){ ?>
<a class="ok" title="<?= t('بازگرداندن حواله') ?>" href="api/hawala_status.php?t=sent&id=<?= $r['id'] ?>&s=pending" data-confirm="<?= t('لغو این حواله برداشته شود؟') ?>">↺</a>
<?php } else { ?>
<a class="no" title="<?= t('لغو') ?>" href="api/hawala_status.php?t=sent&id=<?= $r['id'] ?>&s=cancelled" data-confirm="<?= t('این حواله ارسالی لغو شود؟ مبلغ آن دوباره به حساب برمی‌گردد و در استیتمنت «درک کنسلی حواله» ثبت می‌گردد.') ?>">✕</a>
<?php } ?>
<a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=sent&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a>
</div></td></tr>
<?php } ?>
</tbody></table></div>
</div>
<script>
$(function(){
try{var _cs=['#sentTable','sentColsV2','sentColsBtn'];if(window.initColToggle){window.initColToggle(_cs[0],_cs[1],_cs[2]);}else{(window.__colsQueue=window.__colsQueue||[]).push(_cs);}}catch(e){}
try{
const tbl=listTable('#sentTable');
document.getElementById('sentCopy').onclick=()=>{
  let t='';tbl.rows({search:'applied'}).every(function(){t+=Array.from(this.data()).slice(0,9).map(x=>String(x).replace(/<[^>]*>/g,'').trim()).join('\t')+'\n';});
  navigator.clipboard.writeText(t).then(()=>toast('<?= t('کپی شد') ?>'));
};
}catch(e){}
});
</script>
<?php
$waShareMount = BASE_DIR.'/modules/whatsapp_share/mount.php';
if (is_file($waShareMount)) include $waShareMount;
?>
