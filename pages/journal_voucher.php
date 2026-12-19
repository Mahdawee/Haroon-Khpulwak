<?php
// =====================================================================
// فاکتور بنام / جمع  (برگه رسید چاپ) — عیناً مثل mastersoft rs/views/journal/voucher.php
//   • دکمه چاپ + لوگو/سربرگ (مثل بقیه اسناد چاپی سیستم) + نام مشتری + تاریخ شمسی | میلادی
//   • جدول: نوع معامله | واحد پول | مبلغ | تفصیلات   (تبادل: ارز برد/مبلغ برد/ارز رسید/مبلغ رسید/نرخ)
//   • شماره های موبایل + امضای مشتری / امضای شرکت
// =====================================================================
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT j.* FROM journal_entries j WHERE j.id=?");
$st->execute([$id]);
$j = $st->fetch(PDO::FETCH_ASSOC);
if (!$j) { echo '<div class="p-4 text-center">'.t('ورودی یافت نشد').'</div>'; return; }
$cust = db()->prepare("SELECT code,firstname,lastname,phone FROM customers WHERE id=?");
$cust->execute([$j['account_id']]);
$cu = $cust->fetch(PDO::FETCH_ASSOC) ?: ['code'=>'','firstname'=>'','lastname'=>'','phone'=>''];
$jt = (string)($j['journal_type'] ?? 'simple'); if ($jt === '') $jt = 'simple';
$typeDebit = ((string)$j['trans_type'] === 'debit');
$sym = function (string $code): string {
  foreach (currency_list() as $c) { if ((string)$c['code'] === $code) return (string)$c['name_fa']; }
  return $code;
};
$amount = (float)$j['amount'];
$paidCur = (string)($j['paid_currency'] ?? '');  $paidAmt = (float)($j['paid_amount'] ?? 0);
$recCur  = (string)($j['recieved_currency'] ?? ''); $recAmt = (float)($j['recieved_amount'] ?? 0);
if ($jt === 'simple') { // مثل mastersoft: در ساده از نوع ورودی خوانده می‌شود
  if ($typeDebit) { $paidCur = (string)$j['currency']; $paidAmt = $amount; }
  else            { $recCur  = (string)$j['currency']; $recAmt  = $amount; }
}
$simpleCur = $typeDebit ? $paidCur : $recCur;
$simpleAmt = $typeDebit ? $paidAmt : $recAmt;
$lhImg = setting('letterhead_img',''); $lhTitle = setting('letterhead_title',APP_NAME); $lhSub = setting('letterhead_sub','');
$lhH = (int)setting('letterhead_height','90') ?: 90;
$phone = trim((string)($cu['phone'] ?? ''));
if ($phone === '') $phone = trim((string)setting('company_phone',''));
$created = (string)($j['created_at'] ?? '');
$timePart = '';
if ($created !== '' && strtotime($created)) $timePart = ' '.date('h:i:s A', strtotime($created));
?>
<!DOCTYPE html>
<html lang="<?= app_lang() ?>" dir="<?= app_dir() ?>">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= t('فاکتور بنام / جمع') ?> #<?= (int)$j['id'] ?></title>
<?php if (app_dir()==='rtl') { ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.rtl.min.css">
<?php } else { ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.min.css">
<?php } ?>
<link rel="stylesheet" href="assets/vendor/css/fonts.css?v=<?= @filemtime(BASE_DIR.'/assets/vendor/css/fonts.css') ?: 20260919 ?>">
<style>
*{font-family:<?= app_font() ?>}
body{background:#fff;color:#000}
.v-head{text-align:center;border-bottom:3px double #000;padding:8px 8px 12px;margin-bottom:14px}
.v-head img{max-height:<?= $lhH ?>px;margin-bottom:6px}
.v-head h2{font-weight:900;text-decoration:underline;margin:4px 0}
.v-head .sub{font-size:15px;font-weight:600}
h5.v-title{font-weight:900;text-decoration:underline;text-align:center;margin:10px 0 14px}
table.v{width:100%;border-collapse:collapse;margin-bottom:12px}
table.v td{border:2px solid #000;padding:8px;font-size:16px}
table.v td.k{width:38%;font-weight:800;background:#f4f4f4}
.v-sign{display:flex;justify-content:space-between;margin-top:48px;font-weight:800}
.v-foot{text-align:center;margin-top:34px;font-weight:700}
.v-mob{text-align:center;font-weight:800;margin-top:16px}
@media print{ .no-print{display:none!important} body{padding:0} table.v td{font-size:15px} }
</style>
</head>
<body class="p-4">
<div class="no-print text-end mb-2">
<button class="btn btn-sm btn-dark" onclick="window.print()">🖨 <?= t('چاپ') ?></button>
<a class="btn btn-sm btn-secondary" href="?page=journal_edit&id=<?= (int)$j['id'] ?>">✎ <?= t('ویرایش') ?></a>
<a class="btn btn-sm btn-secondary" href="?page=journal">← <?= t('لیست روزنامه') ?></a>
</div>

<div class="v-head">
<?php if ($lhImg) { ?><img src="<?= e($lhImg) ?>" alt=""><?php } ?>
<h2><?= e($lhTitle) ?></h2>
<?php if ($lhSub) { ?><div class="sub"><?= e($lhSub) ?></div><?php } ?>
</div>

<div class="d-flex justify-content-between flex-wrap mb-2">
<div><strong><?= t('نام مشتری') ?>:</strong> <?= e(trim($cu['firstname'].' '.$cu['lastname'])) ?> <?= e($cu['code']) ?></div>
<div><strong><?= t('تاریخ') ?>:</strong> <?= e(fdate($j['date'])) ?> | <?= e($j['date']) ?><?= e($timePart) ?></div>
</div>
<div class="mb-2"><strong><?= t('سریال') ?>:</strong> <?= (int)$j['id'] ?></div>

<h5 class="v-title"><?= t('فاکتور بنام / جمع') ?></h5>
<table class="v">
<tr><td class="k"><?= t('نوع معامله') ?></td><td><strong><?= $typeDebit ? t('بنام') : t('جمع') ?></strong></td></tr>
<?php if ($jt === 'simple') { ?>
<tr><td class="k"><?= t('واحد پول') ?></td><td><strong><?= e($sym($simpleCur)) ?></strong></td></tr>
<tr><td class="k"><?= t('مبلغ') ?></td><td><strong><?= e($sym($simpleCur)) ?> <?= fa_num($simpleAmt) ?></strong></td></tr>
<?php } else { ?>
<tr><td class="k"><?= t('ارز برد') ?></td><td><strong><?= e($sym($paidCur)) ?></strong></td></tr>
<tr><td class="k"><?= t('مبلغ برد') ?></td><td><strong><?= e($sym($paidCur)) ?> <?= fa_num($paidAmt) ?></strong></td></tr>
<tr><td class="k"><?= t('ارز رسید') ?></td><td><strong><?= e($sym($recCur)) ?></strong></td></tr>
<tr><td class="k"><?= t('مبلغ رسید') ?></td><td><strong><?= e($sym($recCur)) ?> <?= fa_num($recAmt) ?></strong></td></tr>
<tr><td class="k"><?= t('نرخ') ?></td><td><strong><?= e((float)($j['rate'] ?? 0) ?: '') ?></strong></td></tr>
<?php } ?>
<tr><td class="k"><?= t('تفصیلات') ?></td><td><strong><?= e($j['description']) ?: '—' ?></strong></td></tr>
<?php if (jflag($j['mashkok'] ?? 0) || jflag($j['comm'] ?? 0)) { ?>
<tr><td class="k"><?= t('علامت') ?></td><td><strong>
<?= jflag($j['mashkok'] ?? 0) ? t('همین معامله مشکوک است؟') : '' ?>
<?= jflag($j['comm'] ?? 0) ? ' — '.t('همین معامله مربوط کمیشن است؟') : '' ?>
</strong></td></tr>
<?php } ?>
</table>

<div class="v-mob"><?= t('شماره های موبایل') ?>: <?= e($phone ?: '...............................') ?></div>
<div class="v-sign"><div><?= t('امضای مشتری') ?> ______________</div><div><?= t('امضای شرکت') ?> ______________</div></div>
<div class="v-foot"><?= e(APP_NAME) ?></div>
</body>
</html>
