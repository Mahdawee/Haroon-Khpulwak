<?php
$ledger = ledger_sums();
$cash = cash_sums();
$pending = pending_sums('rec_hawala');
$currs = currency_list();
function kpi_card($title,$vals,$color=''){
  echo '<div class="col-md-3 mb-3"><div class="card card-kpi"><div class="card-body"><div class="kpi-title mb-2">'.$title.'</div>';
  foreach($vals as $v){ echo '<div class="fw-bold" style="color:'.$color.'">'.fa_num($v[0]).' <small class="text-muted">'.$v[1].'</small></div>'; }
  echo '</div></div></div>';
}
?>
<div class="row">
<?php
$cashVals=[]; $debitVals=[]; $creditVals=[]; $pendVals=[];
foreach($currs as $c){ $code=$c['code'];
  $cashVals[] = [$cash[$code]??0, $c['name_fa']];
  $debitVals[] = [$ledger[$code]['debit']??0, $c['name_fa']];
  $creditVals[] = [$ledger[$code]['credit']??0, $c['name_fa']];
  $pendVals[] = [$pending[$code]??0, $c['name_fa']];
}
kpi_card(t('دخل/کیش'),$cashVals);
kpi_card(t('توتل قرض بر مردم'),$debitVals,'red');
kpi_card(t('توتل طلب مردم'),$creditVals,'green');
kpi_card(t('حواله های نااجرا'),$pendVals);
?>
</div>

<div class="card mt-2"><div class="card-body">
<h3 class="text-center"><?= t('موجودی عمومی بلانس شیت عمومی') ?></h3>
<div class="table-responsive"><table class="table table-bordered text-center">
<thead><tr><th colspan="3" class="red"><?= t('بلانس بنام/قرض بر مردم') ?></th><th colspan="3" class="green"><?= t('بلانس جمع/طلب مردم') ?></th></tr>
<tr><th><?= t('نرخ') ?></th><th><?= t('ارز/کرنسی') ?></th><th><?= t('مبلغ') ?></th><th><?= t('ارز/کرنسی') ?></th><th><?= t('مبلغ') ?></th><th><?= t('مبلغ به ارز ‌محور') ?></th></tr></thead>
<tbody>
<?php $td=0;$tc=0; foreach($currs as $c){ $code=$c['code']; $d=$ledger[$code]['debit']; $cr=$ledger[$code]['credit'];
$usdD=to_usd($d,$c['rate_to_usd'],$c['formula']); $usdC=to_usd($cr,$c['rate_to_usd'],$c['formula']); $td+=$usdD; $tc+=$usdC; ?>
<tr><td><input class="form-control form-control-sm" style="width:80px" value="<?= e($c['rate_to_usd']) ?>" data-rate="<?= e($code) ?>"></td>
<td><?= t('مشتریان - ') ?><?= e($c['name_fa']) ?></td><td class="red"><?= fa_num($d) ?></td>
<td><?= t('مشتریان - ') ?><?= e($c['name_fa']) ?></td><td class="green"><?= fa_num($cr) ?></td>
<td><?= fa_num($usdC-$usdD) ?></td></tr>
<?php } ?>
<tr class="table-secondary fw-bold"><td colspan="2" class="red"><?= t('توتل قرض بر مردم') ?></td><td class="red"><?= fa_num($td) ?></td><td class="green"><?= t('توتل طلب مردم') ?></td><td colspan="2" class="green"><?= fa_num($tc) ?></td></tr>
</tbody></table></div>
<div class="text-center mt-3"><div class="p-2 text-white fw-bold" style="width:50%;margin:auto;background:<?= ($tc-$td)>=0?'green':'red' ?>"><?= ($tc-$td)>=0?t('بلانس فعلی شما در مفاد هستید:'):t('بلانس فعلی شما در نقصان هستید: ') ?> <?= fa_num($tc-$td) ?></div></div>
</div></div>

<div class="row mt-3">
<div class="col-md-9"><div class="card"><div class="card-body">
<h5><?= t('تفاوت دیروز و امروز (دخل)') ?></h5>
<div class="row">
<div class="col-md-4"><h6 class="kpi-title"><?= t('دخل دیروز') ?></h6><?php foreach($currs as $c){ echo '<div>'.fa_num($cash[$c['code']]??0).' <small>'.$c['name_fa'].'</small></div>'; } ?></div>
<div class="col-md-4"><h6 class="kpi-title"><?= t('دخل امروز') ?></h6><?php foreach($currs as $c){ echo '<div>'.fa_num($cash[$c['code']]??0).' <small>'.$c['name_fa'].'</small></div>'; } ?></div>
<div class="col-md-4"><h6 class="kpi-title"><?= t('تفاوت') ?></h6><?php foreach($currs as $c){ echo '<div>0 <small>'.$c['name_fa'].'</small></div>'; } ?></div>
</div>
</div></div></div>
<div class="col-md-3"><div class="card"><div class="card-body">
<h5><?= t('فعالیت ها') ?></h5>
<div style="max-height:400px;overflow:auto">
<?php foreach(db()->query("SELECT * FROM activities ORDER BY id DESC LIMIT 30")->fetchAll(PDO::FETCH_ASSOC) as $a){ ?>
<div class="border-bottom py-1"><small><?= e($a['text']) ?></small><br><small class="text-muted"><?= e($a['created_at']) ?></small></div>
<?php } ?>
</div>
</div></div></div>
</div>
