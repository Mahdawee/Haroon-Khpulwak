<div class="crumbs"><?= t('تراز نامه') ?> | <b><?= t('ترازنامه جمع/بنام') ?></b></div>
<?php
// =====================================================================
// ترازنامه جمع/بنام — عیناً مثل mastersoft (rs/views/balance/currency_balance.php)
//   • فیلترها: واحد پول | از حساب | الی حساب | مبلغ مثبت | مبلغ منفی | جستجو | چاپ
//   • جدول: # | حساب | جمع (credit) | بنام (debit) | بلانس   (هدر تیره، اعداد رنگی)
//   • پاورقی: توتال + نقد در دست (کیش + حواله‌های نااجرا)
//   • منطق: همان دفتر کل پروژه (ژورنال + موجودی قبلی + انتقالات + حواله ارسالی/دریافتی
//     + تبادله) به تفکیک ارز؛ حساب شرکت مثل mastersoft در ردیف‌ها نمی‌آید.
// =====================================================================
$db = db();
$currs = currency_list();
$f_cur = (string)($_GET['balance_currency'] ?? '');
if ($f_cur === '' && $currs) $f_cur = (string)$currs[0]['code'];
$f_from_acc = trim((string)($_GET['from_account'] ?? ''));
$f_to_acc   = trim((string)($_GET['to_account'] ?? ''));
$f_pos = trim((string)($_GET['positive_filter_amounts'] ?? ''));
$f_neg = trim((string)($_GET['negative_filter_amounts'] ?? ''));
$isFilter = ($f_pos !== '' || $f_neg !== '');
$posVal = (float)$f_pos; $negVal = (float)$f_neg;
$curName = $f_cur;
foreach ($currs as $c) { if ($c['code'] === $f_cur) { $curName = (string)$c['name_fa']; break; } }

// ---------- جمع/بنام هر حساب در ارز انتخابی ----------
$mat = ledger_matrix($f_cur); // جمع/بنام هر حساب در ارز انتخابی (lib/balance.php)
$compId = function_exists('company_account_id') ? company_account_id() : '';
$codeNum = function (string $code): float { return (float)preg_replace('/[^0-9.]/', '', $code); };
$rows = [];
foreach ($db->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code LIMIT 5000")->fetchAll(PDO::FETCH_ASSOC) as $cu) {
  if ($compId !== '' && $cu['id'] === $compId) continue;   // مثل mastersoft: حساب شرکت در این لیست نمی‌آید
  $cr = (float)($mat[$cu['id']][$f_cur]['cr'] ?? 0);
  $d  = (float)($mat[$cu['id']][$f_cur]['d']  ?? 0);
  $bal = $cr - $d;
  if (abs($bal) < 0.005) continue;                        // فقط حساب‌های با بلانس غیر صفر
  if ($isFilter) {                                        // فیلتر مبلغ مثبت/منفی (عیناً mastersoft)
    if ($bal >= 0) { if ($bal < $posVal) continue; }
    else          { if ($bal > $negVal) continue; }
  }
  if ($f_from_acc !== '' && $codeNum((string)$cu['code']) < $codeNum($f_from_acc)) continue;
  if ($f_to_acc !== ''   && $codeNum((string)$cu['code']) > $codeNum($f_to_acc))   continue;
  $rows[] = ['id' => $cu['id'], 'code' => $cu['code'], 'name' => trim($cu['firstname'].' '.$cu['lastname']), 'cr' => $cr, 'd' => $d, 'bal' => $bal];
}
$totC = array_sum(array_column($rows, 'cr'));
$totD = array_sum(array_column($rows, 'd'));
$totB = array_sum(array_column($rows, 'bal'));
// نقد در دست = کیش + حواله‌های نااجرا (mastersoft: safe + hawala)
$safe = cash_sums(); $pend = pending_sums('rec_hawala');
$cash = (float)($safe[$f_cur] ?? 0) + (float)($pend[$f_cur] ?? 0);
$fmt = function (float $v): string {
  $neg = $v < 0;
  return "<span class='" . ($neg ? 'red' : 'green') . "'>" . fa_num(abs($v)) . ($neg ? '-' : '') . '</span>';
};
?>
<div class="filter-card mb-2 no-print"><form class="row g-2" method="get">
<input type="hidden" name="page" value="balance_jama">
<div class="col-md-2"><label><?= t('واحد پول') ?></label><select name="balance_currency" class="form-select pill-input">
<?php foreach ($currs as $c) { $s = ($c['code'] === $f_cur) ? 'selected' : ''; echo "<option value='".e($c['code'])."' $s>".e($c['name_fa'])."</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('از حساب') ?></label><input name="from_account" value="<?= e($f_from_acc) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('الی حساب') ?></label><input name="to_account" value="<?= e($f_to_acc) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('مبلغ مثبت') ?></label><input name="positive_filter_amounts" value="<?= e($f_pos) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('مبلغ منفی') ?></label><input name="negative_filter_amounts" value="<?= e($f_neg) ?>" class="form-control pill-input"></div>
<div class="col-md-2 d-flex align-items-end gap-2">
<button class="btn-search"><?= t('جستجو') ?></button>
<button type="button" class="btn btn-light rounded-pill" data-sarafi-print data-print-table="#jamaTable" data-print-title="<?= t('ترازنامه جمع/بنام') ?>">🖨</button>
</div>
</form></div>

<h3 class="text-center fw-bold my-2"><?= t('ترازنامه جمع/بنام') ?> — <?= e($curName) ?></h3>

<div class="list-card">
<div class="table-responsive"><table class="table table-bordered peach-table" id="jamaTable">
<thead><tr class="text-center">
<th style="background:#181c32;color:#fff"><?= t('#') ?></th>
<th style="background:#181c32;color:#fff"><?= t('حساب') ?></th>
<th style="background:#181c32;color:#fff"><?= t('جمع') ?></th>
<th style="background:#181c32;color:#fff"><?= t('بنام') ?></th>
<th style="background:#181c32;color:#fff"><?= t('بلانس') ?></th>
</tr></thead>
<tbody>
<?php if (!$rows) { ?>
<tr><td colspan="5" class="text-center text-muted"><?= t('معلوماتی نیست') ?></td></tr>
<?php } ?>
<?php foreach ($rows as $i => $r) { ?>
<tr class="text-center">
<td><?= $i + 1 ?></td>
<td class="fw-bold"><a class="text-dark text-decoration-none" target="_blank" href="?page=reports&customer=<?= e($r['id']) ?>" title="<?= t('استیتمنت مشتری') ?>"><?= e($r['code'].' ('.$r['name'].')') ?></a></td>
<td class="amt"><?= $fmt($r['cr']) ?> <small><?= e($f_cur) ?></small></td>
<td class="amt"><?= $fmt($r['d']) ?> <small><?= e($f_cur) ?></small></td>
<td class="amt fw-bold"><?= $fmt($r['bal']) ?> <small><?= e($f_cur) ?></small></td>
</tr>
<?php } ?>
<tr class="totals-row text-center">
<td></td>
<td class="fw-bold"><?= t('توتال') ?></td>
<td class="amt"><?= $fmt($totC) ?> <small><?= e($f_cur) ?></small></td>
<td class="amt"><?= $fmt($totD) ?> <small><?= e($f_cur) ?></small></td>
<td class="amt fw-bold"><?= $fmt($totB) ?> <small><?= e($f_cur) ?></small></td>
</tr>
<tr class="text-center">
<td></td>
<td class="fw-bold"><?= t('نقد در دست') ?></td>
<td></td><td></td>
<td class="amt fw-bold <?= $cash < 0 ? 'red' : 'green' ?>"><?= fa_num(abs($cash)).($cash < 0 ? '-' : '') ?> <small><?= e($f_cur) ?></small></td>
</tr>
</tbody>
</table></div>
<div class="small text-muted mt-2"><?= t('کیش (دخل)') ?>: <?= fa_num((float)($safe[$f_cur] ?? 0)) ?> + <?= t('حواله‌های نااجرا') ?>: <?= fa_num((float)($pend[$f_cur] ?? 0)) ?> = <b><?= t('نقد در دست') ?></b> <?= fa_num($cash) ?> <?= e($f_cur) ?></div>
<div class="small text-muted"><?= t('تعداد حساب') ?>: <b><?= count($rows) ?></b></div>
</div>
