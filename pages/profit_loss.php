<?php
// =====================================================================
// صورتحساب سود و زیان — بازسازی دقیق balance/profit_loss.php در mastersoft
//  • جعبه‌های بالای هر ارز (بلانس ارز ‌محور + نرخ قابل ویرایش + بلانس ارزی)
//  • جعبه جمع ارز ‌محور + جمع جداول
//  • جدول خرید/فروش هر ارز: خرید ارز/مبلغ/نرخ/مربع فروش | فروش ارز/مبلغ/نرخ/مربع خرید
//    + بلانس همه ارز + نرخ میانگین (قابل ویرایش) + بلانس ارز ‌محور + مفاد/زیان
// =====================================================================
$db = db();
$start_date = $_GET['from'] ?? '';
$end_date = $_GET['to'] ?? '';

$curs = currency_list();
$curs = array_values(array_filter($curs, fn($c) => in_array($c['code'], ['USD','AFN','PKR','EUR','TOMAN','AED']))); // ارزهای فعال سیستم

$baseCode = function_exists('ex_base_code') ? ex_base_code() : 'AFN';
$wd = []; $pd = [];
if ($start_date !== '') { $wd[] = "date>=?"; $pd[] = $start_date; }
if ($end_date !== '')   { $wd[] = "date<=?"; $pd[] = $end_date; }
$W = $wd ? (' WHERE ' . implode(' AND ', $wd)) : '';

// ---------- داده خرید/فروش هر ارز (عین منطق mastersoft) ----------
// برای ارز X: جدول «خرید» = معاملاتی که X خریداری شده؛ جدول «فروش» = معاملاتی که X فروخته شده
// در هر جدول: ستون مربع مقابل = همان ارز در طرف دیگر معامله
$exSt = $db->prepare("SELECT purchase_currency,purchase_amount,sale_currency,sale_amount,rate,formula FROM exchanges" . $W);
$exSt->execute($pd);
$exchanges = $exSt->fetchAll(PDO::FETCH_ASSOC);

$perCurrency = []; // code => ['p'=>[cur,amt,rate,opp], 's'=>[...], 'balance'=>net]
foreach ($curs as $c) {
  $perCurrency[$c['code']] = [
    'name' => $c['name_fa'],
    'p' => ['amt'=>0.0,'rate'=>0.0,'opp'=>[]],   // این ارز خریداری شده
    's' => ['amt'=>0.0,'rate'=>0.0,'opp'=>[]],   // این ارز فروخته شده
    'rate' => (float)$c['rate_to_usd'],
    'formula' => $c['formula'],
  ];
}
$rateOf = []; // برای نرخ میانگین: از خود رکورد تبادله
foreach ($exchanges as $r) {
  $pc = $r['purchase_currency']; $sc = $r['sale_currency'];
  $pa = (float)$r['purchase_amount']; $sa = (float)$r['sale_amount'];
  if (isset($perCurrency[$pc])) {
    $perCurrency[$pc]['p']['amt'] += $pa;
    $perCurrency[$pc]['p']['rate'] += (float)$r['rate'];
    $perCurrency[$pc]['p']['opp'][$sc] = ($perCurrency[$pc]['p']['opp'][$sc] ?? 0) + $sa;
  }
  if (isset($perCurrency[$sc])) {
    $perCurrency[$sc]['s']['amt'] += $sa;
    $perCurrency[$sc]['s']['rate'] += (float)$r['rate'];
    $perCurrency[$sc]['s']['opp'][$pc] = ($perCurrency[$sc]['s']['opp'][$pc] ?? 0) + $pa;
  }
}
// بلانس ارزی + نرخ میانگین هر ارز + بلانس ارز ‌محور
foreach ($perCurrency as $code => &$x) {
  $nOpp = count($x['p']['opp']) + count($x['s']['opp']);
  $x['avg_rate'] = $nOpp > 0
    ? (($x['p']['rate'] + $x['s']['rate']) / max(1, $nOpp))
    : ($code === $baseCode ? 1 : ($x['formula']==='divide' ? 0 : 0));
  if ($code === $baseCode) $x['avg_rate'] = 1;
  $x['all_balance'] = ($x['p']['amt'] - $x['s']['amt']); // خرید منهای فروش = موجودی این ارز
  $x['usd_balance'] = to_usd($x['all_balance'], $x['rate'], $x['formula']);
  // مفاد/زیان این ارز: مفاد ثبت‌شده تبادله‌ها + کمیشن + مصارف
  $x['profit_loss'] = 0;
  $st = $db->prepare("SELECT COALESCE(SUM(profit_loss),0) FROM exchanges" . ($W!=='' ? " AND" . str_replace('WHERE','',$W) : ''));
  break;
} unset($x);
$plSt = $db->prepare("SELECT COALESCE(SUM(profit_loss),0) FROM exchanges" . $W);
$plSt->execute($pd);
$total_ex_profit = (float)$plSt->fetchColumn();

$comDate = ($start_date!=='' ? ' AND date>='.$db->quote($start_date) : '') . ($end_date!=='' ? ' AND date<='.$db->quote($end_date) : '');
$comSt = $db->prepare(
  "SELECT cr_comm_cur c, SUM(cr_comm) s FROM sent_hawala WHERE status!='cancelled' $comDate GROUP BY cr_comm_cur ".
  "UNION ALL SELECT dr_comm_cur, SUM(dr_comm) FROM sent_hawala WHERE status!='cancelled' $comDate GROUP BY dr_comm_cur ".
  "UNION ALL SELECT cr_comm_cur, SUM(cr_comm) FROM rec_hawala WHERE status!='cancelled' $comDate GROUP BY cr_comm_cur ".
  "UNION ALL SELECT dr_comm_cur, SUM(dr_comm) FROM rec_hawala WHERE status!='cancelled' $comDate GROUP BY dr_comm_cur ".
  // کمیشن انتقالات: برد و رسید به ارز خود معامله (قاعدهٔ تصویب‌شدهٔ جدید)
  "UNION ALL SELECT currency, SUM(from_comm) FROM transactions WHERE 1=1 $comDate GROUP BY currency ".
  "UNION ALL SELECT currency, SUM(to_comm) FROM transactions WHERE 1=1 $comDate GROUP BY currency"
);
$comSt->execute();
$comTotals = [];
foreach ($comSt->fetchAll(PDO::FETCH_ASSOC) as $r) { if(!$r['c']) continue; $comTotals[$r['c']] = ($comTotals[$r['c']]??0) + (float)$r['s']; }

$expSt = $db->prepare("SELECT currency1 c, SUM(amount1) s FROM expenses" . ($start_date!==''||$end_date!=='' ? ' WHERE ' . trim(implode(' AND ', array_filter([$start_date!==''?"date>=".$db->quote($start_date):'', $end_date!==''?"date<=".$db->quote($end_date):'']))) : '') . " GROUP BY currency1");
$expSt->execute();
$expTotals = [];
foreach ($expSt->fetchAll(PDO::FETCH_ASSOC) as $r) { if(!$r['c']) continue; $expTotals[$r['c']] = (float)$r['s']; }

// مفاد/زیان هر ارز = مفاد تبادله (به ارز ثبت‌شده) + کمیشن همان ارز − مصارف همان ارز
$plByCur = [];
foreach ($exchanges as $r) {
  if (empty($r['purchase_currency'])) continue;
  $plByCur[$r['purchase_currency']] = ($plByCur[$r['purchase_currency']] ?? 0) + (float)($r['profit_loss'] ?? 0);
}
foreach ($perCurrency as $code => &$x) {
  $x['profit_loss'] = ($plByCur[$code] ?? 0) + ($comTotals[$code] ?? 0) - ($expTotals[$code] ?? 0);
  $x['usd_pl'] = to_usd((float)$x['profit_loss'], $x['rate'], $x['formula']);
  $x['avg_rate'] = (float)($x['avg_rate'] ?? 0);
  $x['usd_balance'] = (float)($x['usd_balance'] ?? 0);
  $x['all_balance'] = (float)($x['all_balance'] ?? 0);
  $x['p']['amt'] = (float)($x['p']['amt'] ?? 0);
  $x['s']['amt'] = (float)($x['s']['amt'] ?? 0);
} unset($x);

// جعبه‌های بالا: بلانس ارز ‌محور هر ارز (موجودی ارزی × نرخ) — عین mastersoft
$usdBoxTotals = 0.0; $sectionTotals = 0.0;
foreach ($perCurrency as $code => $x) {
  $usdBoxTotals += (float)($x['usd_balance'] ?? 0);
  $sectionTotals += (float)($x['usd_balance'] ?? 0);
}
function plc(float $v): string { return $v < 0 ? '#c0392b' : '#1e7e34'; } // رنگ متن مثبت/منفی
?>
<div class="crumbs"><?= t('تراز نامه') ?> | <b><?= t('صورتحساب سود و زیان') ?></b></div>

<form class="no-print mb-2" method="get"><input type="hidden" name="page" value="profit_loss">
<div class="list-card row g-2 align-items-end p-2">
<div class="col-md-4"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($start_date) ?>" class="form-control pill-input"></div>
<div class="col-md-4"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($end_date) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><button class="btn-search w-100"><?= t('جستجو') ?></button></div>
<div class="col-md-2"><button type="button" class="btn btn-light w-100" data-sarafi-print data-print-title="<?= t('صورتحساب سود و زیان') ?>">🖨 <?= t('چاپ') ?></button></div>
</div></form>

<h1 class="text-center list-title mb-2"><?= t('صورتحساب سود و زیان') ?></h1>

<!-- ===== جعبه‌های بالای صفحه (بلانس ارز ‌محور هر ارز + جمع) ===== -->
<div class="table-responsive mb-2"><table style="width:100%" class="pl-boxes-table"><tr>
<td style="width:70%;border:none;padding:0">
<div class="d-flex flex-wrap gap-2">
<?php foreach ($perCurrency as $code => $x) { ?>
  <table class="pl-top-box" data-code="<?= e($code) ?>" style="width:170px;border-collapse:collapse">
    <tr><td colspan="2" class="pl-usd-amt" style="background:#eadeba;border:2px solid #000;text-align:center;font-weight:900;color:<?= plc((float)($x['usd_balance'] ?? 0)) ?>"><?= number_format((float)($x['usd_balance'] ?? 0),2) ?></td></tr>
    <tr><td colspan="2" style="background:#fff;border:2px solid #000;text-align:center;font-weight:700"><?= e($x['name']) ?></td></tr>
    <tr>
      <td style="width:50%;background:#b3eaef;border:2px solid #000"><input type="text" class="pl-rate form-control form-control-sm" style="border:none;background:transparent;text-align:center" data-code="<?= e($code) ?>" value="<?= number_format($x['avg_rate'],4) ?>"></td>
      <td class="pl-cur-amt" style="width:50%;background:#b3eaef;border:2px solid #000;text-align:center;font-weight:900;color:<?= plc((float)($x['all_balance'] ?? 0)) ?>"><?= number_format((float)($x['all_balance'] ?? 0),2) ?></td>
    </tr>
  </table>
<?php } ?>
</div>
</td>
<td style="width:30%;border:none;padding:0">
<table style="width:100%;border-collapse:collapse">
<tr><td style="background:#ffdc71;border:2px solid #000;font-weight:900"><?= t('جمع بلانس ارز ‌محور') ?></td><td style="background:#e6dfdf;border:2px solid #000;text-align:center;font-weight:900;color:<?= plc($usdBoxTotals) ?>"><?= number_format($usdBoxTotals,2) ?></td></tr>
<tr style="height:14px"><td style="border:2px solid #000"></td><td style="border:2px solid #000"></td></tr>
<tr><td style="background:#ffdc71;border:2px solid #000;font-weight:900"><?= t('جمع جداول') ?></td><td id="all_balance" style="background:#e6dfdf;border:2px solid #000;text-align:center;font-weight:900;color:<?= plc($sectionTotals) ?>"><?= number_format($sectionTotals,2) ?></td></tr>
</table>
</td>
</tr></table></div>

<?php $i=1; foreach ($perCurrency as $code => $x) {
  $usdBal = (float)($x['usd_balance'] ?? 0);
  $plVal  = (float)($x['profit_loss'] ?? 0);
?>
<!-- ===== جدول خرید/فروش این ارز ===== -->
<table class="table table-bordered pr-table mb-0" style="border-bottom:18px solid #000">
  <tr>
    <td colspan="4" style="border:2px solid #000;font-weight:900;color:#000;background:#bec2f5;font-size:17px"><?= t('خرید') ?>&nbsp;<?= e($x['name']) ?></td>
    <td colspan="3" style="border:2px solid #000;font-weight:900;color:#000;background:#ffe76f;font-size:17px"><?= t('فروش') ?>&nbsp;<?= e($x['name']) ?></td>
    <td rowspan="2" style="border:2px solid #000;background:#ffa45b;font-weight:900"><?= t('بلانس همه ارز') ?></td>
    <td rowspan="2" style="border:2px solid #000;background:#ffa45b;font-weight:900"><?= t('نرخ میانگین') ?></td>
    <td rowspan="2" style="border:2px solid #000;background:#ffa45b;font-weight:900"><?= e($x['name']) ?>&nbsp;<?= t('بلانس ارز ‌محور') ?></td>
    <td rowspan="2" style="border:2px solid #000;background:#ffa45b;font-weight:900"><?= t('مفاد / زیان') ?></td>
  </tr>
  <tr>
    <td style="border:2px solid #000;background:#ffa45b;font-weight:700"><?= t('ارز خرید') ?></td>
    <td style="border:2px solid #000;background:#ffa45b;font-weight:700"><?= t('مبلغ خرید') ?></td>
    <td style="border:2px solid #000;background:#ffa45b;font-weight:700"><?= t('نرخ') ?></td>
    <td style="border:2px solid #000;background:#ffa45b;font-weight:700"><?= t('مربع فروش') ?></td>
    <td style="border:2px solid #000;background:#ffa45b;font-weight:700"><?= t('ارز فروش') ?></td>
    <td style="border:2px solid #000;background:#ffa45b;font-weight:700"><?= t('مبلغ فروش') ?></td>
    <td style="border:2px solid #000;background:#ffa45b;font-weight:700"><?= t('مربع خرید') ?></td>
  </tr>
  <?php
  // ردیف‌ها: هر ارز مقابل که با این ارز معامله شده
  $oppCodes = array_unique(array_merge(array_keys($x['p']['opp']), array_keys($x['s']['opp'])));
  $nameOf = fn($c) => isset($perCurrency[$c]) ? $perCurrency[$c]['name'] : $c;
  $pTot = 0; $sTot = 0; $totUsd = 0; $totPl = 0;
  ?>
  <?php foreach ($oppCodes as $opp) {
    $pAmt = (float)($x['p']['opp'][$opp] ?? 0); // این ارز خریداری شد در برابر opp (مربع فروش = opp)
    $sAmt = (float)($x['s']['opp'][$opp] ?? 0); // این ارز فروخته شد در برابر opp (مربع خرید = opp)
    $totUsd += to_usd(($pAmt - $sAmt), $x['rate'], $x['formula']);
  ?>
  <tr style="text-align:center">
    <td style="border:2px solid #000;font-size:12px"><?= e($nameOf($opp)) ?></td>
    <td style="border:2px solid #000;font-size:12px;font-weight:900;color:<?= plc($pAmt) ?>"><?= number_format($pAmt,2) ?></td>
    <td style="border:2px solid #000;font-size:12px"><?= number_format($x['avg_rate'],2) ?></td>
    <td style="border:2px solid #000;font-size:12px;color:<?= plc($sAmt) ?>"><?= number_format($sAmt,2) ?></td>
    <td style="border:2px solid #000;font-size:12px"><?= e($nameOf($opp)) ?></td>
    <td style="border:2px solid #000;font-size:12px;font-weight:900;color:<?= plc($sAmt) ?>"><?= number_format($sAmt,2) ?></td>
    <td style="border:2px solid #000;font-size:12px;color:<?= plc($pAmt) ?>"><?= number_format($pAmt,2) ?></td>
    <td style="border:2px solid #000;font-size:12px;color:<?= plc(($pAmt??0) - ($sAmt??0)) ?>"><?= number_format(($pAmt??0) - ($sAmt??0),2) ?></td>
    <td style="border:2px solid #000;font-size:12px"><?= number_format($x['avg_rate'] ?? 0,4) ?></td>
    <td style="border:2px solid #000;font-size:12px;color:<?= plc(to_usd(($pAmt??0)-($sAmt??0), $x['rate'], $x['formula'])) ?>"><?= number_format(to_usd(($pAmt??0)-($sAmt??0), $x['rate'], $x['formula']),2) ?></td>
    <td style="border:2px solid #000;font-size:12px;color:<?= plc($plVal) ?>"><?= number_format($plVal,2) ?></td>
  </tr>
  <?php } if (!count($oppCodes)) { ?>
  <tr style="text-align:center"><td colspan="11" style="border:2px solid #000" class="text-muted"><?= t('معامله‌ای ثبت نشده') ?></td></tr>
  <?php } ?>
  <tr style="text-align:center">
    <td style="border:2px solid #000"></td>
    <td style="border:2px solid #000;background:#fff0c3;font-weight:900;color:<?= plc((float)($x['p']['amt'] ?? 0)) ?>"><?= number_format((float)($x['p']['amt'] ?? 0),2) ?></td>
    <td style="border:2px solid #000"></td><td style="border:2px solid #000"></td>
    <td style="border:2px solid #000"></td>
    <td style="border:2px solid #000;background:#fff0c3;font-weight:900;color:<?= plc((float)($x['s']['amt'] ?? 0)) ?>"><?= number_format((float)($x['s']['amt'] ?? 0),2) ?></td>
    <td style="border:2px solid #000"></td><td style="border:2px solid #000"></td><td style="border:2px solid #000"></td>
    <td style="border:2px solid #000;background:#fff0c3;font-weight:900;color:<?= plc((float)($x['usd_balance'] ?? 0)) ?>"><?= number_format((float)($x['usd_balance'] ?? 0),2) ?></td>
    <td style="border:2px solid #000;background:#fff0c3;font-weight:900;color:<?= plc((float)($x['profit_loss'] ?? 0)) ?>"><?= number_format((float)($x['profit_loss'] ?? 0),2) ?></td>
  </tr>
</table>
<?php $i++; } ?>

<!-- ===== جمع کل مفاد/زیان (کمیشن + مفاد تبادله − مصارف) ===== -->
<div class="list-card mt-3">
<h5 class="list-title"><?= t('خلاصه مفاد و زیان کل') ?></h5>
<div class="table-responsive"><table class="table table-bordered peach-table">
<thead><tr><th><?= t('ارز') ?></th><th><?= t('مفاد تبادله') ?></th><th><?= t('عاید کمیشن') ?></th><th><?= t('مصارف') ?></th><th><?= t('خالص') ?></th><th><?= t('معادل ارز ‌محور') ?></th></tr></thead>
<tbody>
<?php $grand=0; foreach($perCurrency as $code=>$x){ $grand += (float)($x['usd_pl'] ?? 0); ?>
<tr class="text-center">
<td><b><?= e($x['name']) ?></b></td>
<td class="amt"><?= fa_num($plByCur[$code]??0) ?></td>
<td class="amt green"><?= fa_num($comTotals[$code]??0) ?></td>
<td class="amt red"><?= fa_num($expTotals[$code]??0) ?></td>
<td class="amt <?= ($x['profit_loss']??0)<0?'red':'green' ?> fw-bold"><?= fa_num($x['profit_loss']??0) ?></td>
<td class="amt fw-bold"><?= fa_num($x['usd_pl']??0) ?></td>
</tr>
<?php } ?>
</tbody>
<tfoot><tr class="totals-row"><td colspan="5"><?= t('مجموع معادل ارز ‌محور (مفاد خالص)') ?></td><td class="<?= $grand<0?'red':'green' ?> fw-bold"><?= fa_num($grand) ?></td></tr></tfoot>
</table></div>
</div>
<script>
$(function(){
  // ویرایش نرخ جعبه‌ها: بلانس ارز ‌محور = بلانس ارزی × نرخ (یا ÷) — زنده
  $(document).on('input','.pl-rate',function(){
    var box=$(this).closest('.pl-top-box');
    var curAmt=parseFloat(String(box.find('.pl-cur-amt').text()).replace(/,/g,''))||0;
    var rate=parseFloat($(this).val())||0;
    var usd=rate? (curAmt*rate):0; // ساده: نرخ مستقیم
    box.find('.pl-usd-amt').text(usd.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}));
  });
});
</script>
