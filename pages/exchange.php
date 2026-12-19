<?php
// تبادله — لیست (بازسازی مطابق mastersoft: view.php)
// ستون‌ها: # | تاریخ | نوع معامله | نرخ معامله | خرید حساب | مبلغ خرید | فروش.حساب | مبلغ فروش |
//          نرخ بازار | مفاد/نقص | سند | جزئیات | ذریعه | انجام دادن
$f_q=trim($_GET['q']??''); $f_cur=$_GET['currency']??''; $f_sale=$_GET['sale_cur']??'';
$f_pacc=$_GET['pacc']??''; $f_sacc=$_GET['sacc']??''; $f_type=$_GET['type']??'';
$f_sp=$_GET['sp']??''; $f_from=$_GET['from']??''; $f_to=$_GET['to']??'';
// سازگاری: اگر type یکی از انواع تبادله باشد = فیلتر نوعیت (رفتار قبلی)، وگرنه فروش/خرید (mastersoft)
if($f_type==='cash_exchange'||$f_type==='account_exchange'||$f_type==='client_to_client'){ $f_extype=$f_type; $f_type=''; }
else { $f_extype=$_GET['extype']??''; if(in_array($f_type,['purchase','sale'],true)) $f_sp=$f_sp?:$f_type; }
$where=[]; $p=[];
if($f_from!==''){ $where[]="date>=?"; $p[]=$f_from; }
if($f_to!==''){ $where[]="date<=?"; $p[]=$f_to; }
if($f_cur!==''){ $where[]="purchase_currency=?"; $p[]=$f_cur; }
if($f_sale!==''){ $where[]="sale_currency=?"; $p[]=$f_sale; }
if($f_pacc!==''){ $where[]="purchase_account=?"; $p[]=$f_pacc; }
if($f_sacc!==''){ $where[]="sale_account=?"; $p[]=$f_sacc; }
if($f_sp==='purchase'){ $where[]="(sale_purchase='purchase' OR sale_purchase='buy_sell')"; }
elseif($f_sp!==''){ $where[]="sale_purchase=?"; $p[]=$f_sp; }
if(in_array($f_extype,['cash_exchange','account_exchange','client_to_client'],true)){ $where[]="ex_type=?"; $p[]=$f_extype; }
if($f_q!==''){ $where[]="(description LIKE ? OR id LIKE ? OR purchase_currency LIKE ? OR sale_currency LIKE ?)"; array_push($p,'%'.$f_q.'%','%'.$f_q.'%','%'.$f_q.'%','%'.$f_q.'%'); }
$sql="SELECT * FROM exchanges".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY id DESC LIMIT 5000";
$st=db()->prepare($sql); $st->execute($p); $rows=$st->fetchAll(PDO::FETCH_ASSOC);
$allCust=db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC);
$expQ=http_build_query(array_filter(['t'=>'exchange','from'=>$f_from,'to'=>$f_to,'currency'=>$f_cur,'sale_cur'=>$f_sale,'pacc'=>$f_pacc,'sacc'=>$f_sacc,'type'=>$f_extype,'sp'=>$f_sp,'q'=>$f_q]));
// جمع‌ها به تفکیک ارز (mastersoft: مجموع مبلغ خرید، مجموع مبلغ فروش، مفاد - نقص)
$buyTot=[]; $saleTot=[]; $plTot=[];
$plLabel=function(string $st): string { return ['profit'=>'مفاد','loss'=>'نقص','neutral'=>'بی‌طرف'][$st] ?? 'بی‌طرف'; };
$plColor=function(string $st): string { return $st==='profit'?'green':($st==='loss'?'red':'#0000b4'); };
foreach($rows as $r){
  $pc=(string)$r['purchase_currency']; $sc=(string)$r['sale_currency'];
  if($pc!=='') $buyTot[$pc]=($buyTot[$pc]??0)+(float)$r['purchase_amount'];
  if($sc!=='') $saleTot[$sc]=($saleTot[$sc]??0)+(float)$r['sale_amount'];
  $pst=(string)($r['profit_status'] ?? '');
  if($pst===''){ $pst=((float)$r['profit_loss'])>0?'profit':'neutral'; }
  $key=$sc!==''?$sc:$pc;
  if($pst==='profit'){ $plTot[$key]['p']=($plTot[$key]['p']??0)+(float)$r['profit_loss']; }
  elseif($pst==='loss'){ $plTot[$key]['l']=($plTot[$key]['l']??0)+(float)$r['profit_loss']; }
}
// ردیف ویرایش برای deep-link (?q=<id>)
$editRow=null;
if($f_q!=='' && ctype_digit($f_q)){
  foreach($rows as $r){ if((string)$r['id']===$f_q){ $editRow=$r; break; } }
  if(!$editRow){ $st2=db()->prepare("SELECT * FROM exchanges WHERE id=?"); $st2->execute([$f_q]); $editRow=$st2->fetch(PDO::FETCH_ASSOC)?:null; }
}
$exEditJson = function(array $r): string {
  return e(json_encode([
    'id'=>(int)$r['id'],'date'=>$r['date'],'ex_type'=>$r['ex_type'],'sale_purchase'=>$r['sale_purchase']??'purchase',
    'formula'=>$r['formula']??'multiply','purchase_currency'=>$r['purchase_currency'],'sale_currency'=>$r['sale_currency'],
    'purchase_amount'=>$r['purchase_amount'],'sale_amount'=>$r['sale_amount'],'rate'=>$r['rate'],
    'rate_field_default'=>$r['rate_field_default']??0,'daily_rate'=>$r['daily_rate']??0,
    'sale_amount_default'=>$r['sale_amount_default']??0,'profit_status'=>$r['profit_status']??'neutral',
    'calculation_input'=>$r['calculation_input']??'sale_amount','purchase_account'=>$r['purchase_account'],
    'sale_account'=>$r['sale_account'],'description'=>$r['description']??'',
  ], JSON_UNESCAPED_UNICODE));
};
?>
<div class="crumbs"><?= t('تبادله') ?> | <b><?= t('لیست') ?></b></div>
<div class="filter-card mb-3"><form method="get">
<input type="hidden" name="page" value="exchange">
<div class="row g-2">
<div class="col-md-3"><label><?= t('جستجو') ?></label><input name="q" value="<?= e($f_q) ?>" class="form-control pill-input" placeholder="<?= t('جستجو') ?>"></div>
<div class="col-md-3"><label><?= t('پول خالص') ?></label><select name="currency" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<?php foreach(currency_list() as $c){ $s=$f_cur===$c['code']?'selected':''; echo "<option value='".e($c['code'])."' $s>".e($c['name_fa'])."</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('فروش.ارز') ?></label><select name="sale_cur" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<?php foreach(currency_list() as $c){ $s=$f_sale===$c['code']?'selected':''; echo "<option value='".e($c['code'])."' $s>".e($c['name_fa'])."</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('خرید .حساب') ?></label><select name="pacc" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<?php foreach($allCust as $c){ $s=$f_pacc===$c['id']?'selected':''; echo "<option value='".e($c['id'])."' $s>".e($c['code'])." ".e($c['firstname'])." ".e($c['lastname'])."</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('فروش ازحساب') ?></label><select name="sacc" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<?php foreach($allCust as $c){ $s=$f_sacc===$c['id']?'selected':''; echo "<option value='".e($c['id'])."' $s>".e($c['code'])." ".e($c['firstname'])." ".e($c['lastname'])."</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('نوع معامله') ?></label><select name="sp" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<option value="purchase" <?= $f_sp==='purchase'?'selected':'' ?>><?= t('خرید') ?></option>
<option value="sale" <?= $f_sp==='sale'?'selected':'' ?>><?= t('فروش') ?></option></select></div>
<div class="col-md-3"><label><?= t('نوعیت تبادله') ?></label><select name="extype" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<option value="cash_exchange" <?= $f_extype==='cash_exchange'?'selected':'' ?>><?= t('نقده') ?></option>
<option value="account_exchange" <?= $f_extype==='account_exchange'?'selected':'' ?>><?= t('تبادله ازحساب') ?></option>
<option value="client_to_client" <?= $f_extype==='client_to_client'?'selected':'' ?>><?= t('مشتری‌به‌مشتری') ?></option></select></div>
<div class="col-md-3"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-12"><button class="btn-search w-100"><?= t('جستجو') ?></button></div>
</div>
</form></div>

<?php if (isset($_GET['updated']) || isset($_GET['saved'])) { ?>
<div data-toast="success" data-toast-params="saved,updated" class="alert alert-success py-2"><?= isset($_GET['updated']) ? t('تبادله با موفقیت به روز شد.') : t('تبادله ثبت شد') ?></div>
<?php } ?>

<div class="list-card">
<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
<h3 class="list-title"><?= t('لیست تبادل') ?></h3>
<div class="d-flex gap-2">
<button class="btn-new" data-bs-toggle="modal" data-bs-target="#exchangeModal" id="exNewBtn"><?= t('افزودن جدید') ?> ⊕</button>
<button class="btn-cols" id="exColsBtn"><?= t('تنظیم ستون‌ها') ?></button>
</div>
</div>
<?php cols_panel(['#',t('تاریخ'),t('نوع معامله'),t('خرید حساب'),t('مبلغ خرید'),t('فروش.حساب'),t('مبلغ فروش'),t('نرخ بازار'),t('نرخ معامله'),t('مبلغ فروش پیش‌فرض'),t('مفاد/نقص'),t('سند'),t('جزئیات'),t('ذریعه'),t('انجام دادن')],'exCols'); ?>
<?php export_pills('api/export_csv.php?'.$expQ,'exCopy'); ?>
<div class="table-responsive"><table class="table peach-table datatable sticky-act" id="exTable">
<thead class="ms-thead"><tr class="text-center"><th>#</th><th><?= t('تاریخ') ?></th><th><?= t('نوع معامله') ?></th><th><?= t('خرید حساب') ?></th><th><?= t('مبلغ خرید') ?></th><th><?= t('فروش.حساب') ?></th><th><?= t('مبلغ فروش') ?></th><th><?= t('نرخ بازار') ?></th><th><?= t('نرخ معامله') ?></th><th><?= t('مبلغ فروش پیش‌فرض') ?></th><th><?= t('مفاد/نقص') ?> <small class="text-muted">(<?= t('به ارز فروش') ?>)</small></th><th><?= t('سند') ?></th><th><?= t('جزئیات') ?></th><th><?= t('ذریعه') ?></th><th class="no-print"><?= t('انجام دادن') ?></th></tr></thead>
<tbody>
<?php foreach($rows as $r){
  $t=$r['ex_type']??'cash_exchange';
  $typeLab = $t==='account_exchange'? t('ازحساب') : ($t==='client_to_client'? t('مشتری‌به‌مشتری') : t('نقده'));
  $typeCls = $t==='account_exchange'? 'account' : ($t==='client_to_client'? 'c2c' : 'cash');
  $dr = (float)($r['rate_field_default']??0) ?: ((float)($r['daily_rate']??0) ?: (float)$r['rate']);
  $pst = (string)($r['profit_status']??'');
  if($pst===''){ $pst = ((float)$r['profit_loss'])>0 ? 'profit' : 'neutral'; }
  // فارمول انتخاب‌شده کاربر؛ از جهت جفت ارز یا مبالغ دوباره حدس نزن
  $formula = function_exists('ex_row_formula') ? ex_row_formula($r) : (string)($r['formula'] ?? 'multiply');
  // حساب خرید/فروش واقعی ردیف (نقد = پیش‌فرض شرکت، ولی اگر دستی انتخاب شده باشد همان نمایش داده می‌شود)
  $buyAcc  = (string)($r['purchase_account'] ?: company_account_id());
  $saleAcc = (string)($r['sale_account'] ?: company_account_id());
  // مبلغ فروش در نرخ بازار: اگر ذخیره نشده باشد با همان تابع سیستم محاسبه می‌شود (نه حدس)
  $sad = (float)($r['sale_amount_default'] ?? 0);
  if($sad <= 0){
    if((float)$r['purchase_amount'] > 0 && $dr > 0){
      $sad = ex_market_sale_amount((float)$r['purchase_amount'], $dr, $formula);
    } else { $sad = (float)$r['sale_amount']; }
  }
?>
<tr class="text-center">
<td><b><?= $r['id'] ?></b></td>
<td><b><?= fdate($r['date']) ?></b><?= time_badge($r['created_at']) ?></td>
<td><span class="type-pill <?= $typeCls ?>"><?= e($typeLab) ?></span></td>
<td><b><?= e(account_label($buyAcc)) ?></b></td>
<td class="amt"><b><?= e($r['purchase_currency']) ?></b> <?= fa_num($r['purchase_amount']) ?></td>
<td><b><?= e(account_label($saleAcc)) ?></b><?= $formula==='divide' ? ' <small class="text-muted">(÷)</small>' : ' <small class="text-muted">(×)</small>' ?></td>
<td class="amt"><b><?= e($r['sale_currency']) ?></b> <?= fa_num($r['sale_amount']) ?></td>
<td><b><?= e($dr) ?></b></td>
<td><?= e($r['rate']) ?></td>
<td class="amt"><b><?= e($r['sale_currency']) ?></b> <?= fa_num($sad) ?></td>
<td class="amt" style="color:<?= $plColor($pst) ?>;font-weight:700"><?= e($r['sale_currency'] ?: $r['purchase_currency']) ?> <?= fa_num($r['profit_loss']) ?> <small>(<?= e($plLabel($pst)) ?>)</small></td>
<td><?php if(!empty($r['doc'])){ ?><a class="badge bg-info text-dark text-decoration-none" href="<?= e($r['doc']) ?>" target="_blank">👁</a> <a class="badge bg-secondary text-decoration-none" href="<?= e($r['doc']) ?>" download>⤓</a><?php } else { ?><span class="badge bg-warning text-dark"><?= t('اسناد') ?></span><?php } ?></td>
<td><?= e($r['description']) ?></td>
<td><?= e($r['created_by']?:'') ?></td>
<td class="no-print"><div class="act-icons">
<a class="edit" title="<?= t('ویرایش') ?>" href="?page=exchange_edit&id=<?= (int)$r['id'] ?>">✎</a>
<a class="del" title="<?= t('حذف') ?>" href="api/delete.php?t=exchange&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a>
<a class="voucher" title="<?= t('سند') ?>" href="?page=exchange_print&id=<?= $r['id'] ?>" target="_blank">👁</a>
</div></td></tr>
<?php } ?>
</tbody>
<tfoot>
<tr class="totals-row text-center">
<td><?= count($rows) ?></td>
<td><?= t('جمله') ?></td>
<td></td>
<td></td>
<td><b><?php foreach($buyTot as $c=>$v){ echo e($c).' '.fa_num($v).'<br>'; } ?></b></td>
<td></td>
<td><b><?php foreach($saleTot as $c=>$v){ echo e($c).' '.fa_num($v).'<br>'; } ?></b></td>
<td></td>
<td></td>
<td></td>
<td><b><?php foreach($plTot as $c=>$v){ $net=($v['p']??0)-($v['l']??0); echo e($c).' '.fa_num($net).'<br>'; } ?></b></td>
<td></td><td></td><td></td><td></td>
</tr>
</tfoot>
</table></div>
</div>
<?php list_init_js('exTable','exCols','exColsBtn','exCopy',15); ?>
<script>
$(function(){
  // ویرایش: پُر کردن فورم از دیتای ردیف (بدون رفرش)
  $(document).on('click','.edit-ex',function(e){
    e.preventDefault();
    try{ exFillFrom($(this).data('edit')); $('#exchangeModal').modal('show'); }catch(err){ location.href=$(this).attr('href'); }
  });
  $('#exNewBtn').on('click',function(){ try{ exFormReset(); }catch(e){} });
<?php if($editRow){ ?>
  try{ exFillFrom(<?= json_encode([
    'id'=>(int)$editRow['id'],'date'=>$editRow['date'],'ex_type'=>$editRow['ex_type'],'sale_purchase'=>$editRow['sale_purchase']??'purchase',
    'formula'=>$editRow['formula']??'multiply','purchase_currency'=>$editRow['purchase_currency'],'sale_currency'=>$editRow['sale_currency'],
    'purchase_amount'=>$editRow['purchase_amount'],'sale_amount'=>$editRow['sale_amount'],'rate'=>$editRow['rate'],
    'rate_field_default'=>$editRow['rate_field_default']??0,'daily_rate'=>$editRow['daily_rate']??0,
    'sale_amount_default'=>$editRow['sale_amount_default']??0,'profit_status'=>$editRow['profit_status']??'neutral',
    'calculation_input'=>$editRow['calculation_input']??'sale_amount','purchase_account'=>$editRow['purchase_account'],
    'sale_account'=>$editRow['sale_account'],'description'=>$editRow['description']??'',
  ], JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>); $('#exchangeModal').modal('show'); }catch(e){}
<?php } ?>
});
</script>
