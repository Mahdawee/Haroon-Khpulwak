<?php
// =====================================================================
// برگ رسید تبادله (برگه چاپ) — عیناً چیدمان mastersoft rs/views/exchange/voucher.php
//   Close/Print | سربرگ | حساب شرکت + مشتری + تاریخ (شمسی | میلادی + وقت)
//   جدول: نوع معامله | خرید ارز | مبلغ خرید | ارز فروش | نرخ | مبلغ فروش | جزئیات (+ یادداشت)
//   شماره تلفن ها | امضای مشتری | امضای شرکت
// =====================================================================
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT * FROM exchanges WHERE id=?");
$st->execute([$id]);
$x = $st->fetch(PDO::FETCH_ASSOC);
if (!$x) { echo '<div class="p-4 text-center">'.t('تبادله یافت نشد').'</div>'; return; }
$t   = (string)$x['ex_type'];
$spL = (string)($x['sale_purchase'] ?? 'purchase');
$sym = function (string $code): string {
  foreach (currency_list() as $c) { if ((string)$c['code'] === $code) return (string)$c['name_fa']; }
  return $code;
};
// مشتری: هر طرف معامله که «حساب شرکت» نباشد (نقده = صندوق شرکت → خالی مثل mastersoft)
$comp0 = company_account_id();
$custs = [];
foreach (array_unique([(string)$x['purchase_account'], (string)$x['sale_account']]) as $a) {
  if ($a === '' || $a === $comp0) continue;
  $cs = db()->prepare("SELECT code,firstname,lastname,phone FROM customers WHERE id=?");
  $cs->execute([$a]);
  if ($r2 = $cs->fetch(PDO::FETCH_ASSOC)) $custs[] = $r2;
}
$custRow = $custs[0] ?? null;
$custText = [];
foreach ($custs as $r2) $custText[] = $r2['code'].' ('.trim($r2['firstname'].' '.$r2['lastname']).')';
$custText = implode(' / ', $custText);
$compId  = company_account_id();
$compCode = '';
$cq = db()->prepare("SELECT code FROM customers WHERE id=?"); $cq->execute([$compId]);
$compCode = (string)($cq->fetchColumn() ?: $compId);
$phone = trim((string)($custRow['phone'] ?? ''));
$lhImg = setting('letterhead_img',''); $lhTitle = setting('letterhead_title',APP_NAME); $lhSub = setting('letterhead_sub','');
$lhH = (int)setting('letterhead_height','90') ?: 90;
$created = (string)($x['created_at'] ?? '');
$timePart = ($created !== '' && strtotime($created)) ? ' '.date('h:i:s A', strtotime($created)) : '';
$gDate = ($created !== '' && strtotime($created)) ? date('Y-m-d', strtotime($created)) : (string)$x['date'];
$compName = trim((string)setting('company_name','')) ?: $lhTitle;
?>
<!DOCTYPE html>
<html lang="<?= app_lang() ?>" dir="<?= app_dir() ?>">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= t('برگ رسید تبادله') ?> #<?= (int)$x['id'] ?></title>
<?php if (app_dir()==='rtl') { ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.rtl.min.css">
<?php } else { ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.min.css">
<?php } ?>
<link rel="stylesheet" href="assets/vendor/css/fonts.css?v=<?= @filemtime(BASE_DIR.'/assets/vendor/css/fonts.css') ?: 20260919 ?>">
<style>
*{font-family:<?= app_font() ?>}
body{background:#fff;color:#000}
.v-head{text-align:center;border-bottom:3px double #000;padding:8px 8px 12px;margin-bottom:10px}
.v-head img{max-height:<?= $lhH ?>px;margin-bottom:6px;width:100%;object-fit:contain}
.v-head h2{font-weight:900;text-decoration:underline;margin:4px 0}
.v-head .sub{font-size:15px;font-weight:600}
h5.v-title{font-weight:900;text-decoration:underline;text-align:center;margin:12px 0 14px}
table.v{width:100%;border-collapse:collapse;margin-bottom:10px}
table.v td{border:2px solid #000;padding:7px;font-size:16px}
table.v td.k{width:45%;font-weight:800;text-decoration:underline}
.v-info{width:100%;margin-bottom:4px;font-weight:800}
.v-mob{text-align:center;font-weight:800;margin-top:14px}
.v-note{color:#666;font-weight:600}
.v-sign{display:flex;justify-content:space-between;margin-top:46px;font-weight:800}
.v-foot{text-align:center;margin-top:32px;font-weight:700}
@media print{ .no-print{display:none!important} body{padding:0} table.v td{font-size:15px} }
</style>
</head>
<body class="p-4">
<div class="no-print d-flex gap-2 mb-3">
<button class="btn btn-sm btn-danger" onclick="window.close()"><?= t('بستن') ?></button>
<button class="btn btn-sm btn-warning fw-bold" onclick="window.print()"><?= t('چاپ') ?></button>
<a class="btn btn-sm btn-secondary" href="?page=exchange_edit&id=<?= (int)$x['id'] ?>">✎ <?= t('ویرایش') ?></a>
</div>

<div class="v-head">
<?php if ($lhImg) { ?><img src="<?= e($lhImg) ?>" alt=""><?php } else { ?><h2><?= e($lhTitle) ?></h2><?php } ?>
<?php if ($lhSub) { ?><div class="sub"><?= e($lhSub) ?></div><?php } ?>
</div>

<table class="v-info"><tr>
<td><?= t('حساب شرکت') ?> <?= e($compCode) ?></td>
<td class="text-center"><?= t('مشتری') ?>: <?= e($custText) ?></td>
<td class="text-end"><?= t('تاریخ') ?>: <?= e(fdate($x['date'])) ?> | <?= e($gDate) ?><?= e($timePart) ?></td>
</tr></table>

<h5 class="v-title"><?= t('نوع معامله') ?></h5>

<table class="v">
<tr><td class="k"><?= t('نوع معامله') ?></td><td><strong><?= e(ex_type_label($t)) ?></strong></td></tr>
<tr><td class="k"><?= t('خرید ارز') ?></td><td><strong><?= e($sym((string)$x['purchase_currency'])) ?></strong></td></tr>
<tr><td class="k"><?= t('مبلغ خرید') ?></td><td><strong><?= e($sym((string)$x['purchase_currency'])) ?> <?= fa_num($x['purchase_amount']) ?></strong></td></tr>
<tr><td class="k"><?= t('ارز فروش') ?></td><td><strong><?= e($sym((string)$x['sale_currency'])) ?></strong></td></tr>
<tr><td class="k"><?= t('نرخ') ?></td><td><strong><?= e((string)$x['rate']) ?></strong></td></tr>
<tr><td class="k"><?= t('مبلغ فروش') ?></td><td><strong><?= e($sym((string)$x['sale_currency'])) ?> <?= fa_num($x['sale_amount']) ?></strong></td></tr>
<tr><td class="k"><?= t('جزئیات') ?></td><td><strong><?= e((string)$x['description']) ?></strong></td></tr>
<tr><td class="k"></td><td class="v-note"><?= t('یادداشت را در اینجا بنویسید') ?></td></tr>
</table>

<div class="v-mob"><?= t('شماره تلفن ها') ?> <?= e($phone !== '' ? $phone : '- -') ?></div>
<div class="v-sign"><div><?= t('امضای مشتری') ?>: ______________</div><div><?= t('امضای شرکت') ?>: ______________</div></div>
<div class="v-foot"><?= e($compName) ?></div>
</body>
</html>
