<div class="crumbs"><?= t('تراز نامه') ?> | <b><?= t('ترازنامه عمومی') ?></b></div>
<?php
$f_q=trim($_GET['q']??''); $f_acc=$_GET['account']??''; $f_cur=$_GET['currency']??'';
$f_mode=$_GET['mode']??'net'; $f_show=($_GET['show_hidden']??'')!=='';
$currs=$f_cur?array_values(array_filter(currency_list(),fn($c)=>$c['code']===$f_cur)):currency_list();
// تجمیع انبوه به منطق mastersoft (لجر کامل همه ماژول‌ها، نه فقط ژورنال):
// ژورنال + موجودی قبلی + انتقالات (از=بنام، به=جمع)
// + حواله ارسالی (لغوشده نه: از/send=بنام، به/rec=جمع)
// + حواله دریافتی (لغوشده نه: نماینده/از=بنام همیشه؛ به=جمع فقط وقتی done)
// + تبادله (فروشنده/sale=بنام، خریدار/purchase=جمع)
$mat = ledger_matrix(); // ماتریس دفتر کل (lib/balance.php) — همه ماژول‌ها + ژورنال تبادل دوطرفه
// ترازنامه عمومی = بیلانس همه مشتریان + شرکت؛ هر دو باید دیده و محاسبه شوند.
// حساب شرکت (کود 1) در نمای کامل جدا و همیشه قابل دیدن است تا بیلانسش گم نشود.
$compId=company_account_id();
$isFull=($f_acc===''&&$f_q===''); // نمای کامل بدون فلتر حساب/جستجو
$cw=[]; $cp=[];
if($f_acc!==''){ $cw[]="id=?"; $cp[]=$f_acc; }
if($f_q!==''){ $cw[]="(firstname LIKE ? OR lastname LIKE ? OR code LIKE ?)"; $cp[]='%'.$f_q.'%'; $cp[]='%'.$f_q.'%'; $cp[]='%'.$f_q.'%'; }
if(!$f_show){ $cw[]="hide_balance=0"; }
$cust=db()->prepare("SELECT * FROM customers".($cw?" WHERE ".implode(' AND ',$cw):'')." ORDER BY CAST(code AS INTEGER),code LIMIT 3000");
$cust->execute($cp); $cust=$cust->fetchAll(PDO::FETCH_ASSOC);
// تعدیلات مثبت/منفی هر ارز
$adjP=[]; $adjM=[];
foreach(currency_list() as $c){ $adjP[$c['code']]=(float)setting('adj_plus_'.$c['code'],'0'); $adjM[$c['code']]=(float)setting('adj_minus_'.$c['code'],'0'); }
$val=function($cr,$d) use($f_mode){ return $f_mode==='debit'?$d:($f_mode==='credit'?$cr:$cr-$d); };
$fmt=function($v,$cur){ $neg=$v<0; return "<span class='".($neg?'red':'green')."'>".fa_num(abs($v)).($neg?'-':'')." $cur</span>"; };
?>
<div class="filter-card mb-2 no-print"><form class="row g-2" method="get">
<input type="hidden" name="page" value="balance">
<div class="col-md-2"><label><?= t('جستجو') ?></label><input name="q" value="<?= e($f_q) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('مشتریان') ?></label><select name="account" class="form-select pill-input"><option value="">--<?= t('انتخاب') ?>--</option>
<?php foreach(db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC) as $c){ $s=$f_acc===$c['id']?'selected':''; echo "<option value='{$c['id']}' $s>{$c['code']} {$c['firstname']} {$c['lastname']}</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('ارز') ?></label><select name="currency" class="form-select pill-input"><option value=""><?= t('همه ارزها') ?></option>
<?php foreach(currency_list() as $c){ $s=$f_cur===$c['code']?'selected':''; echo "<option value='{$c['code']}' $s>{$c['name_fa']}</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('نوعیت معامله') ?></label><select name="mode" class="form-select pill-input"><option value="net" <?= $f_mode==='net'?'selected':'' ?>><?= t('همه') ?></option><option value="debit" <?= $f_mode==='debit'?'selected':'' ?>><?= t('بنام') ?></option><option value="credit" <?= $f_mode==='credit'?'selected':'' ?>><?= t('جمع') ?></option></select></div>
<div class="col-md-3 d-flex align-items-end gap-2 flex-wrap">
<button class="btn-search"><?= t('جستجو') ?></button>
<a href="?page=balance<?= $f_show?'':'&show_hidden=1' ?><?= $f_q?'&q='.urlencode($f_q):'' ?>" class="btn btn-dark rounded-pill"><?= t('نمایش و پنهان') ?></a>
<button type="button" class="btn btn-light rounded-pill" data-sarafi-print data-print-table="#balTable" data-print-title="<?= t('ترازنامه عمومی') ?>">🖨</button>
</div>
</form></div>

<h3 class="text-center fw-bold my-2"><?= t('ترازنامه عمومی') ?></h3>
<form method="post" action="api/save_adjust.php" class="no-print">
<div class="list-card mb-2"><div class="row g-2">
<?php foreach(array_slice(currency_list(),0,12) as $c){ ?>
<div class="col-md-2"><label class="fw-bold small">+ <?= e($c['name_fa']) ?></label>
<input name="plus[<?= e($c['code']) ?>]" value="<?= $adjP[$c['code']] ?>" class="form-control pill-input mb-1" placeholder="<?= t('مثبت') ?>">
<input name="minus[<?= e($c['code']) ?>]" value="<?= $adjM[$c['code']] ?>" class="form-control pill-input" placeholder="<?= t('منفی') ?>"></div>
<?php } ?>
</div>
<button class="btn btn-dark rounded-pill w-100 mt-2"><?= t('اعمال محدودیت') ?></button>
</div>
</form>

<div class="list-card"><div class="table-responsive">
<table class="table roznamcha-table datatable" id="balTable">
<thead><tr><th>#</th><th class="no-print"><?= t('پنهان') ?></th><th><?= t('حساب') ?></th><?php foreach($currs as $c){ echo '<th>'.e($c['name_fa']).'</th>'; } ?></tr></thead>
<tbody>
<?php $i=0; $codes=array_column($currs,'code');
$tots=array_fill_keys($codes,0);       // مجموع مشتریان (بدون شرکت) در نمای کامل؛ در نمای فلتردار = مجموع ردیف‌های نمایش‌داده‌شده
$compNets=array_fill_keys($codes,0);   // بیلانس شرکت به تفکیک ارز
$totD=array_fill_keys($codes,0); $totC=array_fill_keys($codes,0); // بنام/جمع عمومی (مشتریان + شرکت)
foreach($cust as $cu){
  $isComp=($compId!==''&&$cu['id']===$compId);
  if($isComp&&$isFull) continue; // شرکت در نمای کامل جدا و پایین می‌آید تا همیشه دیده شود
  $has=false; foreach($currs as $c){ $v=$val($mat[$cu['id']][$c['code']]['cr']??0,$mat[$cu['id']][$c['code']]['d']??0); if(abs($v)>0.004) $has=true; }
  if(!$has&&$isFull) continue;
  $i++;
?>
<tr<?= ($cu['hide_balance']||$isComp)?" style='".($cu['hide_balance']?"opacity:.5;":'').($isComp?"background:#e0f2fe;":'')."'":'' ?>><td><b><?= $i ?></b></td>
<td class="no-print"><a href="api/hide_account.php?id=<?= e($cu['id']) ?>&hide=<?= $cu['hide_balance']?0:1 ?>" title="<?= t('پنهان/نمایش') ?>">✕</a></td>
<td><b><?= e($cu['code'].' '.$cu['firstname'].' '.$cu['lastname']) ?></b><?= $isComp?' <span class="badge bg-primary">'.t('شرکت').'</span>':'' ?></td>
<?php foreach($currs as $c){ $v=$val($mat[$cu['id']][$c['code']]['cr']??0,$mat[$cu['id']][$c['code']]['d']??0); $tots[$c['code']]+=$v; if($v<-0.004) $totD[$c['code']]+=$v; if($v>0.004) $totC[$c['code']]+=$v; echo '<td>'.$fmt($v,$c['name_fa']).'</td>'; } ?>
</tr>
<?php }
$compRow=null;
if($isFull&&$compId!==''){
  $stC=db()->prepare("SELECT * FROM customers WHERE id=?"); $stC->execute([$compId]); $compRow=$stC->fetch(PDO::FETCH_ASSOC);
}
if($compRow){
  $i++;
?>
<tr style="background:#e0f2fe"><td><b><?= $i ?></b></td>
<td class="no-print"><a href="api/hide_account.php?id=<?= e($compRow['id']) ?>&hide=<?= $compRow['hide_balance']?0:1 ?>" title="<?= t('پنهان/نمایش') ?>">✕</a></td>
<td><b><?= e($compRow['code'].' '.$compRow['firstname'].' '.$compRow['lastname']) ?></b> <span class="badge bg-primary"><?= t('شرکت') ?></span></td>
<?php foreach($currs as $c){ $v=$val($mat[$compRow['id']][$c['code']]['cr']??0,$mat[$compRow['id']][$c['code']]['d']??0); $compNets[$c['code']]=$v; if($v<-0.004) $totD[$c['code']]+=$v; if($v>0.004) $totC[$c['code']]+=$v; echo '<td>'.$fmt($v,$c['name_fa']).'</td>'; } ?>
</tr>
<?php } ?>
</tbody>
<?php
// فوترها: نااجرا و کیش سراسری‌اند؛ ایکویتی = کیش − مجموع مشتریان (فرمول mastersoft)
$pend=pending_sums('rec_hawala'); $safe=cash_sums();
?>
<tfoot>
<?php if($isFull){ ?>
<tr class="totals-row"><td colspan="3"><?= t('مجموع مشتریان (با تعدیل)') ?></td>
<?php foreach($currs as $c){ $t=$tots[$c['code']]+$adjP[$c['code']]-$adjM[$c['code']]; echo '<td>'.$fmt($t,$c['name_fa']).'</td>'; } ?>
</tr>
<tr><td colspan="3" class="fw-bold" style="background:#e0f2fe"><?= t('بیلانس شرکت') ?></td>
<?php foreach($currs as $c){ echo '<td>'.$fmt($compNets[$c['code']],$c['name_fa']).'</td>'; } ?>
</tr>
<tr class="totals-row"><td colspan="3"><?= t('مجموع عمومی (مشتریان با تعدیل + شرکت)') ?></td>
<?php foreach($currs as $c){ $t=$tots[$c['code']]+$adjP[$c['code']]-$adjM[$c['code']]+$compNets[$c['code']]; echo '<td>'.$fmt($t,$c['name_fa']).'</td>'; } ?>
</tr>
<?php } else { ?>
<tr class="totals-row"><td colspan="3"><?= t('مجموع نمایش‌داده‌شده (با تعدیل)') ?></td>
<?php foreach($currs as $c){ $t=$tots[$c['code']]+$adjP[$c['code']]-$adjM[$c['code']]; echo '<td>'.$fmt($t,$c['name_fa']).'</td>'; } ?>
</tr>
<?php } ?>
<tr><td colspan="3" class="red fw-bold"><?= t('توتل بنام (قرض بر مردم)') ?></td>
<?php foreach($currs as $c){ echo '<td>'.$fmt($totD[$c['code']],$c['name_fa']).'</td>'; } ?>
</tr>
<tr><td colspan="3" class="green fw-bold"><?= t('توتل جمع (طلب مردم)') ?></td>
<?php foreach($currs as $c){ echo '<td>'.$fmt($totC[$c['code']],$c['name_fa']).'</td>'; } ?>
</tr>
<tr><td colspan="3" class="fw-bold"><?= t('حواله‌های نااجرا (pending)') ?></td>
<?php foreach($currs as $c){ echo '<td>'.$fmt($pend[$c['code']]??0,$c['name_fa']).'</td>'; } ?>
</tr>
<tr><td colspan="3" class="fw-bold"><?= t('جمع + نااجرا') ?></td>
<?php foreach($currs as $c){ echo '<td>'.$fmt(($totC[$c['code']]??0)+($pend[$c['code']]??0),$c['name_fa']).'</td>'; } ?>
</tr>
<tr><td colspan="3" class="fw-bold"><?= t('کیش/نقد (دخل)') ?></td>
<?php foreach($currs as $c){ echo '<td>'.$fmt($safe[$c['code']]??0,$c['name_fa']).'</td>'; } ?>
</tr>
<?php if($isFull){ ?>
<tr class="totals-row"><td colspan="3"><?= t('ایکویتی (کیش − مجموع مشتریان با تعدیل)') ?></td>
<?php foreach($currs as $c){ $t=$tots[$c['code']]+$adjP[$c['code']]-$adjM[$c['code']]; echo '<td>'.$fmt(($safe[$c['code']]??0)-$t,$c['name_fa']).'</td>'; } ?>
</tr>
<?php } ?>
</tfoot>
</table>
</div></div>
