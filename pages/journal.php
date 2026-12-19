<div class="crumbs"><?= t('روزنامچه') ?> | <b><?= t('لیست') ?></b></div>
<?php
// =====================================================================
// لیست روزنامچه (رسید/برد) — عیناً مثل mastersoft (rs/views/journal/view.php)
//   • فیلترها: واحد پول | تایپ کنید | از تاریخ | الی تاریخ | به ترتیب | جستجو
//   • ستون‌ها: شماره | تاریخ | نوع معامله | حساب | نرخ | جمع | بنام | شرح | توسط | انجام
//   • رنگ ردیف‌ها مثل mastersoft: بردگی/بنام = صورتی، رسیدگی/جمع = فیروزه‌ای
//   • ردیف «تفصیل» = جمع هر ارز در همان فیلتر
//   • انجام: ✎ ویرایش (چشم نیست) | 🖨 فاکتور بنام/جمع | 🗑 حذف
// =====================================================================
$f_q=trim($_GET['q']??''); $f_cur=$_GET['currency']??''; $f_type=$_GET['type']??'';
$f_acc=$_GET['account']??''; $f_from=$_GET['from']??''; $f_to=$_GET['to']??''; $f_sort=$_GET['sort']??'new';
$where=[]; $p=[];
if($f_from!==''){ $where[]="j.date>=?"; $p[]=$f_from; }
if($f_to!==''){ $where[]="j.date<=?"; $p[]=$f_to; }
if($f_type==='debit'||$f_type==='credit'){ $where[]="j.trans_type=?"; $p[]=$f_type; }
if($f_acc!==''){ $where[]="j.account_id=?"; $p[]=$f_acc; }
if($f_cur!==''){ $where[]="(j.currency=? OR j.paid_currency=? OR j.recieved_currency=?)"; $p[]=$f_cur; $p[]=$f_cur; $p[]=$f_cur; }
if($f_q!==''){ $where[]="(j.description LIKE ? OR j.id LIKE ? OR c.firstname LIKE ? OR c.lastname LIKE ? OR c.code LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
$order="j.id DESC";
if($f_sort==='old') $order="j.id ASC";
elseif($f_sort==='az') $order="c.firstname ASC, c.lastname ASC";
elseif($f_sort==='za') $order="c.firstname DESC, c.lastname DESC";
elseif($f_sort==='hi') $order="j.amount DESC";
elseif($f_sort==='lo') $order="j.amount ASC";
$sql="SELECT j.*, c.firstname, c.lastname, c.code FROM journal_entries j LEFT JOIN customers c ON c.id=j.account_id".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY $order LIMIT 5000";
$st=db()->prepare($sql); $st->execute($p); $rows=$st->fetchAll(PDO::FETCH_ASSOC);
$allCust=db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC);
$expQ=http_build_query(array_filter(['t'=>'journal','from'=>$f_from,'to'=>$f_to,'type'=>$f_type,'currency'=>$f_cur,'account'=>$f_acc,'q'=>$f_q]));
$curName=[]; foreach(currency_list() as $c){ $curName[$c['code']]=(string)$c['name_fa']; }
$cName=function(string $code) use($curName){ return $curName[$code] ?? $code; };
// تفصیل: جمع هر ارز در همان فیلتر (بنام/جمع)
$totC=[]; $totD=[];
foreach($rows as $r){
  $s=journal_row_sides($r);
  if($s['c_cur']!=='' && $s['c_amt']){ $totC[$s['c_cur']]=($totC[$s['c_cur']]??0)+$s['c_amt']; }
  if($s['d_cur']!=='' && $s['d_amt']){ $totD[$s['d_cur']]=($totD[$s['d_cur']]??0)+$s['d_amt']; }
}
ksort($totC); ksort($totD);
$totText=function(array $t) use($cName){ if(!$t) return '0.00'; $o=[]; foreach($t as $c=>$v){ $o[]=$cName($c).' '.fa_num($v); } return implode(' | ',$o); };
if(isset($_GET['updated'])) { ?><div data-toast="success" data-toast-params="updated" class="alert alert-success py-2"><?= t('اطلاعات ورودی با موفقیت به روز شد.') ?></div><?php } ?>
<div class="filter-card mb-3"><form method="get">
<input type="hidden" name="page" value="journal">
<div class="row g-2">
<div class="col-md-3"><label><?= t('جستجو') ?></label><input name="q" value="<?= e($f_q) ?>" class="form-control pill-input" placeholder="<?= t('جستجو..') ?>"></div>
<div class="col-md-3"><label><?= t('واحد پول') ?></label><select name="currency" class="form-select pill-input"><option value="">-<?= t('انتخاب کنید') ?>-</option>
<?php foreach(currency_list() as $c){ $s=$f_cur===$c['code']?'selected':''; echo "<option value='{$c['code']}' $s>{$c['name_fa']}</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('تایپ کنید') ?></label><select name="type" class="form-select pill-input"><option value="">-<?= t('انتخاب کنید') ?>-</option><option value="debit" <?= $f_type==='debit'?'selected':'' ?>><?= t('بنام') ?></option><option value="credit" <?= $f_type==='credit'?'selected':'' ?>><?= t('جمع') ?></option></select></div>
<div class="col-md-3"><label><?= t('حساب') ?></label><select name="account" class="form-select pill-input"><option value="">-<?= t('انتخاب کنید') ?>-</option>
<?php foreach($allCust as $c){ $s=$f_acc===$c['id']?'selected':''; echo "<option value='{$c['id']}' $s>{$c['code']} {$c['firstname']} {$c['lastname']}</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('به ترتیب') ?></label><select name="sort" class="form-select pill-input">
<option value="new" <?= $f_sort==='new'?'selected':'' ?>><?= t('جدید به قدیم') ?></option>
<option value="old" <?= $f_sort==='old'?'selected':'' ?>><?= t('قدیم به جدید') ?></option>
<option value="az" <?= $f_sort==='az'?'selected':'' ?>><?= t('الف به ی') ?></option>
<option value="za" <?= $f_sort==='za'?'selected':'' ?>><?= t('ی به الف') ?></option>
<option value="hi" <?= $f_sort==='hi'?'selected':'' ?>><?= t('مبلغ زیاد به کم') ?></option>
<option value="lo" <?= $f_sort==='lo'?'selected':'' ?>><?= t('مبلغ کم به زیاد') ?></option>
</select></div>
<div class="col-md-3 d-flex align-items-end gap-2"><button class="btn-search"><?= t('جستجو') ?></button><a href="?page=journal" class="btn-clear text-decoration-none"><?= t('پاک') ?></a></div>
</div>
</form></div>

<div class="list-card">
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
<h3 class="list-title"><?= t('لیست روزنامه') ?></h3>
<div class="d-flex gap-2">
<button class="btn-new" data-bs-toggle="modal" data-bs-target="#journalModal"><?= t('جدید') ?> ⊕</button>
<button class="btn-cols" id="jColsBtn"><?= t('تنظیم ستون‌ها') ?></button>
</div>
</div>
<?php cols_panel(['#Sr',t('تاریخ'),t('نوع معامله'),t('حساب'),t('نرخ'),t('جمع'),t('بنام'),t('شرح'),t('توسط'),t('انجام')],'jCols'); ?>
<?php export_pills('api/export_csv.php?'.$expQ,'jCopy'); ?>
<div class="table-responsive"><table class="table table-bordered datatable sticky-act" id="jTable">
<thead><tr>
<th><?= t('#Sr') ?></th><th><?= t('تاریخ') ?></th><th><?= t('نوع معامله') ?></th><th><?= t('حساب') ?></th>
<th><?= t('نرخ') ?></th><th><?= t('جمع') ?></th><th><?= t('بنام') ?></th><th><?= t('شرح') ?></th><th><?= t('توسط') ?></th><th class="no-print"><?= t('انجام') ?></th>
</tr></thead>
<tbody>
<?php $sr=0; foreach($rows as $r){ $sr++;
  $s=journal_row_sides($r);
  $isDebit=((string)$r['trans_type']==='debit');
  $cls=$isDebit?'bg-debit-row':'bg-credit-row';
  $accTxt=trim((string)$r['code'].' ('.trim(($r['firstname']??'').' '.($r['lastname']??'')).')');
  $rate=(float)($r['rate']??0);
?>
<tr class="<?= $cls ?>">
<td><b><?= $sr ?></b><div class="small text-muted">#<?= (int)$r['id'] ?></div></td>
<td><b><?= fdate($r['date']) ?></b><?= time_badge($r['created_at']) ?></td>
<td><b><?= $isDebit?t('بنام'):t('جمع') ?></b><?php if(($r['journal_type']??'simple')==='exchange'){ ?><div class="small"><?= t('تبادل') ?></div><?php } ?></td>
<td><b><?= e($accTxt) ?></b></td>
<td><?= $rate?e($rate):'—' ?></td>
<td class="amt"><?= $s['c_cur']!==''&&$s['c_amt'] ? e($cName($s['c_cur'])).' '.fa_num($s['c_amt']) : '0.00' ?></td>
<td class="amt"><?= $s['d_cur']!==''&&$s['d_amt'] ? e($cName($s['d_cur'])).' '.fa_num($s['d_amt']) : '0.00' ?></td>
<td class="tx-detail"><?= e($r['description']) ?><?= jflag($r['mashkok']??0)?' ⚠️':'' ?><?= jflag($r['comm']??0)?' 💰':'' ?></td>
<td class="small"><?= e($r['created_by'] ?? '') ?></td>
<td class="no-print"><div class="act-icons">
<?php if(can_write()){ ?><a class="edit" title="<?= t('ویرایش') ?>" href="?page=journal_edit&id=<?= (int)$r['id'] ?>">✎</a><?php } ?>
<a class="edit" title="<?= t('فاکتور بنام / جمع') ?>" target="_blank" href="?page=journal_voucher&id=<?= (int)$r['id'] ?>">🖨</a>
<?php if(can_write()){ ?><a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=journal&id=<?= (int)$r['id'] ?>" data-confirm="<?= t('حذف شود؟') ?>">🗑</a><?php } ?>
</div></td></tr>
<?php } ?>
</tbody>
<tfoot><tr class="totals-row">
<td colspan="5"><b><?= t('تفصیل') ?></b></td>
<td class="amt"><b><?= e($totText($totC)) ?></b></td>
<td class="amt"><b><?= e($totText($totD)) ?></b></td>
<td colspan="3"></td>
</tr></tfoot>
</table></div>
</div>
<?php list_init_js('jTable','jCols','jColsBtn','jCopy',9); ?>
