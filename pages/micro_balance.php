<?php
// =====================================================================
// ترازنامه خورد — بازسازی دقیق balance/micro_balance_sheet.php در mastersoft
//  • سربرگ «بدهی‌ها» (۵ ستون: فرمول/نرخ/ارز/مبلغ/تبدیل) و «بستانکاری‌ها» (۳ ستون: ارز/مبلغ/تبدیل)
//  • سطر «حساب‌ها»: بنام (بدهی) و جمع (بستانکاری) مشتریان به تفکیک ارز
//  • سطر «نقد»: کیش صندوق (بدهی) و حواله‌ها (بستانکاری)
//  • رادیو فرمول (*) ضرب و (/) تقسیم + input نرخ — محاسبه زنده جاوااسکریپت
//  • جمع بدهی‌ها/بستانکاری‌ها + نوار «شما در مفاد/زیان هستید»
// =====================================================================
$db = db();
$curs = currency_list();
$curs = array_values(array_filter($curs, fn($c) => in_array($c['code'], ['USD','AFN','PKR','EUR','TOMAN','AED'])));
$company = company_account_id();

// بنام/جمع مشتریان (حساب‌ها) از opening + journal + حواله‌ها + تبادله + انتقالات
$accountD = []; $accountC = [];
foreach ($curs as $c) { $accountD[$c['code']] = 0.0; $accountC[$c['code']] = 0.0; }
foreach ($db->query("SELECT * FROM journal_entries")->fetchAll(PDO::FETCH_ASSOC) as $r) {
  if ($r['account_id'] === $company) continue; // حساب شرکت جزو حساب مشتریان نیست
  $sd = journal_sides_for_account($r, (string)$r['account_id'], $company); // تبادل: فقط طرف مشتری
  if (isset($accountD[$sd['d_cur']])) $accountD[$sd['d_cur']] += (float)$sd['d_amt'];
  if (isset($accountC[$sd['c_cur']])) $accountC[$sd['c_cur']] += (float)$sd['c_amt'];
}
// حواله ارسالی: از=بنام، به=جمع (جمع فقط وقتی «به حساب» دارد — rec_* همیشه پیش‌فرض send را می‌گیرد)
foreach ($db->query("SELECT send_currency,send_amount,rec_currency,rec_amount,to_account FROM sent_hawala WHERE status!='cancelled'")->fetchAll(PDO::FETCH_ASSOC) as $r) {
  if (isset($accountD[$r['send_currency']])) $accountD[$r['send_currency']] += (float)$r['send_amount'];
  if (!empty($r['to_account']) && !empty($r['rec_currency']) && isset($accountC[$r['rec_currency']])) $accountC[$r['rec_currency']] += (float)$r['rec_amount'];
}
// حواله دریافتی: نماینده بنام همیشه؛ جمع فقط done (و فقط وقتی «به حساب» دارد)
foreach ($db->query("SELECT send_currency,send_amount,status,to_account FROM rec_hawala WHERE status!='cancelled'")->fetchAll(PDO::FETCH_ASSOC) as $r) {
  if (isset($accountD[$r['send_currency']])) $accountD[$r['send_currency']] += (float)$r['send_amount'];
  if (($r['status']??'')==='done' && !empty($r['to_account']) && isset($accountC[$r['send_currency']])) $accountC[$r['send_currency']] += (float)$r['send_amount'];
}
// تبادله — با همان منطق «معاوضه دوطرفه» (منبع واحد: exchange_system_legs)
foreach ($db->query("SELECT * FROM exchanges")->fetchAll(PDO::FETCH_ASSOC) as $r) {
  foreach (exchange_system_legs($r) as $leg) {
    if (isset($accountC[$leg['cur']])) $accountC[$leg['cur']] += (float)$leg['c'];
    if (isset($accountD[$leg['cur']])) $accountD[$leg['cur']] += (float)$leg['d'];
  }
}
// نقد صندوق (کیش) و حواله (ارسالی نقد)
$cash = cash_sums();
$hawalaCash = [];
foreach ($curs as $c) $hawalaCash[$c['code']] = 0.0;
foreach ($db->query("SELECT send_currency,send_amount FROM sent_hawala WHERE sent_type='sent_hawala_cash' AND status!='cancelled'")->fetchAll(PDO::FETCH_ASSOC) as $r) {
  if (isset($hawalaCash[$r['send_currency']])) $hawalaCash[$r['send_currency']] += (float)$r['send_amount'];
}
// نرخ‌ها و فرمول‌ها (از currencies — micro_* مثل mastersoft در تنظیمات سیستم نگه داشته می‌شود)
$mRate = []; $mFormula = [];
foreach ($curs as $c) {
  $mRate[$c['code']] = (float)$c['rate_to_usd'];
  $mFormula[$c['code']] = $c['formula'] === 'multiply' ? 'multiply' : 'divide';
}
?>
<div class="crumbs"><?= t('تراز نامه') ?> | <b><?= t('ترازنامه خورد') ?></b></div>
<div class="list-card">
<h1 class="text-center list-title mb-2"><?= t('ترازنامه خورد') ?></h1>
<div class="table-responsive">
<table class="table table-bordered micro-table" id="microTable">
<thead>
<tr class="text-center">
  <th colspan="5" style="background:#ededed;font-size:17px"><?= t('بدهی‌ها') ?></th>
  <th colspan="3" style="background:#ededed;font-size:17px"><?= t('بستانکاری‌ها') ?></th>
</tr>
<tr class="text-center">
  <?php foreach(['',t('نرخ'),t('ارز'),t('مبلغ'),t('تبدیل شده')] as $h){ ?><th style="background:#f4f45d"><?= $h ?></th><?php } ?>
  <?php foreach([t('ارز'),t('مبلغ'),t('تبدیل شده')] as $h){ ?><th style="background:#f4f45d"><?= $h ?></th><?php } ?>
</tr>
</thead>
<tbody>
<?php // ---------- سطر حساب‌ها (بنام/جمع مشتریان) ----------
foreach ($curs as $c) { $code=$c['code']; ?>
<tr class="text-center micro-row" data-kind="accounts" data-cur="<?= e($code) ?>">
  <td style="background:#e5ced6;font-weight:900"><input type="hidden" class="micro-formula" value="<?= $mFormula[$code] ?>"></td>
  <td style="background:#e5ced6;font-weight:900"><input type="text" class="micro-rate form-control form-control-sm" style="width:80px;text-align:center" value="<?= number_format($mRate[$code],4) ?>"></td>
  <td style="background:#e5ced6;font-weight:900"><?= t('حساب') ?> - <?= e($c['name_fa']) ?></td>
  <td style="background:#e5ced6;font-weight:900" class="micro-debits"><?= fa_num($accountD[$code]) ?></td>
  <td style="background:#e5ced6;font-weight:900" class="exchange_debits"></td>
  <td style="background:#e5ced6;font-weight:900"><?= t('حساب') ?> - <?= e($c['name_fa']) ?></td>
  <td style="background:#e5ced6;font-weight:900" class="micro-credits"><?= fa_num($accountC[$code]) ?></td>
  <td style="background:#e5ced6;font-weight:900" class="exchange_credits"></td>
</tr>
<?php } ?>
<?php // ---------- سطر نقد (کیش صندوق / حواله‌ها) ----------
foreach ($curs as $c) { $code=$c['code']; $_cash=$cash[$code]??0; $_hw=$hawalaCash[$code]??0; ?>
<tr class="text-center micro-row" data-kind="cash" data-cur="<?= e($code) ?>">
  <td style="background:#cbe5ac;font-weight:900"><?php $cf = $mFormula[$code]; ?><input type="hidden" class="micro-formula" value="<?= $cf ?>"></td>
  <td style="background:#cbe5ac;font-weight:900"><input type="text" class="micro-rate form-control form-control-sm" style="width:80px;text-align:center" value="<?= number_format($mRate[$code],4) ?>"></td>
  <td style="background:#cbe5ac;font-weight:900"><?= t('نقد') ?> - <?= e($c['name_fa']) ?></td>
  <td style="background:#cbe5ac;font-weight:900" class="micro-debits"><?= fa_num($_cash) ?></td>
  <td style="background:#cbe5ac;font-weight:900" class="exchange_debits"></td>
  <td style="background:#cbe5ac;font-weight:900"><?= t('حواله') ?> - <?= e($c['name_fa']) ?></td>
  <td style="background:#cbe5ac;font-weight:900" class="micro-credits"><?= fa_num($_hw) ?></td>
  <td style="background:#cbe5ac;font-weight:900" class="exchange_credits"></td>
</tr>
<?php } ?>
<tr class="text-center">
  <td colspan="2" style="background:#ededed;font-weight:900;font-size:15px"><?= t('جمع بدهی‌ها') ?></td>
  <td colspan="3" style="background:#ededed;font-weight:900;font-size:15px" class="total_debits_td">—</td>
  <td style="background:#ededed;font-weight:900;font-size:15px"><?= t('جمع بستانکاری‌ها') ?></td>
  <td colspan="2" style="background:#ededed;font-weight:900;font-size:15px" class="total_credits_td">—</td>
</tr>
</tbody>
</table>
</div>
<div class="row mt-4 mb-2">
  <div class="col-md-12 text-center">
    <div class="p-2 mx-auto" style="width:50%;background:#37474f;border-radius:10px">
      <span class="profit-loss-text" style="font-size:20px;color:#fff;font-weight:900"></span>&nbsp;&nbsp;
      <span class="balance" style="font-size:20px;color:#fff;font-weight:700"></span>
    </div>
  </div>
</div>
</div>
<script>
// محاسبه زنده ترازنامه خورد — مثل mastersoft
function microCalc(){
  var totalDebits=0, totalCredits=0;
  $('#microTable .micro-row').each(function(){
    var row=$(this);
    var d=parseFloat(String(row.find('.micro-debits').text()).replace(/,/g,''))||0;
    var c=parseFloat(String(row.find('.micro-credits').text()).replace(/,/g,''))||0;
    var rate=parseFloat(row.find('.micro-rate').val())||0;
    var f=row.find('.micro-formula').val()||'multiply';
    var ed=(rate&&d)?(f==='multiply'?d*rate:d/rate):0;
    var ec=(rate&&c)?(f==='multiply'?c*rate:c/rate):0;
    row.find('.exchange_debits').text(ed?ed.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}):'');
    row.find('.exchange_credits').text(ec?ec.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}):'');
    totalDebits+=ed; totalCredits+=ec;
  });
  $('#microTable .total_debits_td').text(totalDebits.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}));
  $('#microTable .total_credits_td').text(totalCredits.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}));
  var bal=totalDebits-totalCredits;
  var txt=bal>=0 ? ($('#microTable').data('profit-text')||'شما در مفاد هستید') : ($('#microTable').data('loss-text')||'شما در زیان هستید');
  $('.profit-loss-text').text(txt);
  $('.balance').text(Math.abs(bal).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}));
  $('.balance').css('color', bal>=0?'#8ef58e':'#ffb3b3');
}
$(function(){
  $('#microTable').data('profit-text','<?= t('شما در مفاد هستید') ?>');
  $('#microTable').data('loss-text','<?= t('شما در زیان هستید') ?>');
  microCalc();
  $(document).on('input change','.micro-rate',microCalc);
});
</script>
