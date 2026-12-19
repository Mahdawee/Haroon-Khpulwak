<?php
// =====================================================================
// Reports — بازسازی دقیق ماژول گزارشات پروژه mastersoft (Laravel)
// رپورت‌ها (?page=reports&sub=...):
//   customers / commissions / activities / mashkok / statement_all / commission_all /
//   daily_profit_loss (گزارش مفاد و نقص روزمره) / income_statement (انکم استیتمنت)
// منوی سایدبار و کارت‌ها = همان ۸ گزارش بخش «گزارشات» mastersoft
// بدون sub: کارت انتخاب گزارش (مثل منوی «گزارشات» mastersoft)
// =====================================================================
$sub = $_GET['sub'] ?? '';
// لینک «👁 استیتمنت» (customers / journal / balance_jama / customers_add) →
// استیتمنت همان مشتری، عیناً مثل mastersoft (customers/statement/{id})
if ($sub === '' && trim((string)($_GET['customer'] ?? '')) !== '') $sub = 'customer_statement';
$db = db();
$branches = $db->query("SELECT * FROM branches ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$f_branch = $_GET['branch'] ?? '';
$f_from = $_GET['from'] ?? '';
$f_to = $_GET['to'] ?? '';
$allCust = $db->query("SELECT * FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC);
$curs = currency_list();

// «لیست گزارشات» حذف شد (به درخواست کارفرما): بدون sub → اولین گزارش (ریدایرکت در index.php)
if ($sub === '') { return; }

// =====================================================================
// 1) گزارش مشتریان — عیناً مثل reports/customers.php در mastersoft
// =====================================================================
if ($sub === 'customers') {
  $type_h_k = $_GET['type_h_k'] ?? '';
  $w = []; $p = [];
  if ($type_h_k !== '') { $w[] = "type_h_k=?"; $p[] = $type_h_k; }
  $sql = "SELECT * FROM customers" . ($w ? " WHERE " . implode(' AND ', $w) : "") . " ORDER BY CAST(code AS INTEGER), code";
  $st = $db->prepare($sql); $st->execute($p);
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  $dangerLbl = ['low'=>t('کم'),'medium'=>t('متوسط'),'high'=>t('زیاد')];
  $cardLbl = ['tazkira'=>t('تذکره'),'passport'=>t('پاسپورت'),'license'=>t('اجازه نامه')];
  $hkLbl = ['hakiki'=>t('حقیقی'),'hokmy'=>t('حقومی')];
  $typeLbl = customer_types();
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('گزارش مشتریان') ?></b></div>
<div class="list-card mb-2 no-print"><form class="row g-2">
<input type="hidden" name="page" value="reports"><input type="hidden" name="sub" value="customers">
<div class="col-md-4"><label><?= t('فیلتر حقیقی/حقومی') ?></label>
<select name="type_h_k" class="form-select pill-input">
<option value=""><?= t('--انتخاب--') ?></option>
<option value="hakiki" <?= $type_h_k==='hakiki'?'selected':'' ?>><?= t('حقیقی') ?></option>
<option value="hokmy" <?= $type_h_k==='hokmy'?'selected':'' ?>><?= t('حقومی') ?></option>
</select></div>
<div class="col-md-2 d-flex align-items-end"><button class="btn-search"><?= t('جستجو') ?></button></div>
</form></div>
<div class="list-card">
<h1 class="text-center list-title"><?= t('گزارش مشتریان') ?></h1>
<div class="table-responsive"><table class="table table-bordered peach-table datatable">
<thead><tr class="text-center">
<th><?= t('نمبر') ?></th><th><?= t('حساب') ?></th><th><?= t('نام') ?></th><th><?= t('تخلص') ?></th>
<th><?= t('تماس') ?></th><th><?= t('درجه خطر') ?></th><th><?= t('انقضای KYC') ?></th><th><?= t('نوعیت') ?></th>
<th><?= t('نوع کارت') ?></th><th><?= t('شماره کارت') ?></th><th><?= t('منبع عاید') ?></th>
<th><?= t('عاید ماهانه') ?></th><th><?= t('هدف حساب') ?></th><th><?= t('ادرس') ?></th><th><?= t('نوع حساب') ?></th>
</tr></thead>
<tbody>
<?php $n=1; foreach($rows as $r){ ?>
<tr class="text-center">
<td><?= $n++ ?></td>
<td><b><?= e($r['code']) ?></b></td>
<td><?= e($r['firstname']) ?></td>
<td><?= e($r['lastname']) ?></td>
<td><?= e($r['phone']) ?></td>
<td><span class="status-pill <?= ($r['danger_grade']??'low')==='high'?'red':(($r['danger_grade']??'low')==='medium'?'orange':'green') ?>"><?= $dangerLbl[$r['danger_grade']??'low'] ?? '-' ?></span></td>
<td><?= e($r['kyc_expiry']??'') ?></td>
<td><?= $hkLbl[$r['type_h_k']??''] ?? '-' ?></td>
<td><?= $cardLbl[$r['card_type']??''] ?? '-' ?></td>
<td><?= e($r['card_number']??'') ?></td>
<td><?= e($r['source_of_income']??'') ?></td>
<td><?= e($r['monthly_income']??'') ?></td>
<td><?= e($r['goal_of_account']??'') ?></td>
<td><?= e($r['address']??'') ?></td>
<td><?= e($typeLbl[$r['ctype']??''] ?? ($r['ctype']??'')) ?></td>
</tr>
<?php } ?>
</tbody></table></div></div>
<?php return; }

// =====================================================================
// 2) گزارش کمیشن — عیناً مثل reports/commissions.php در mastersoft
// =====================================================================
if ($sub === 'commissions') {
  $rows = [];
  $st = $db->prepare("SELECT * FROM sent_hawala WHERE status!='cancelled' AND ((dr_comm!=0 AND dr_comm_cur!='') OR (cr_comm!=0 AND cr_comm_cur!='')) ORDER BY date,id"); $st->execute();
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
    if ((float)$r['dr_comm']) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'num'=>$r['hawala_num'],'module'=>t('حواله ارسالی'),'who'=>'DR '.t('کمیشن'),'sender'=>$r['sender'],'receiver'=>$r['receiver'],'cur'=>$r['dr_comm_cur'],'amount'=>(float)$r['dr_comm'],'desc'=>$r['description']];
    if ((float)$r['cr_comm']) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'num'=>$r['hawala_num'],'module'=>t('حواله ارسالی'),'who'=>'CR '.t('کمیشن'),'sender'=>$r['sender'],'receiver'=>$r['receiver'],'cur'=>$r['cr_comm_cur'],'amount'=>(float)$r['cr_comm'],'desc'=>$r['description']];
  }
  $st = $db->prepare("SELECT * FROM rec_hawala WHERE status!='cancelled' AND ((dr_comm!=0 AND dr_comm_cur!='') OR (cr_comm!=0 AND cr_comm_cur!='')) ORDER BY date,id"); $st->execute();
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
    if ((float)$r['dr_comm']) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'num'=>$r['hawala_num'],'module'=>t('حواله دریافتی'),'who'=>'DR '.t('کمیشن'),'sender'=>$r['sender'],'receiver'=>$r['receiver'],'cur'=>$r['dr_comm_cur'],'amount'=>(float)$r['dr_comm'],'desc'=>$r['description']];
    if ((float)$r['cr_comm']) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'num'=>$r['hawala_num'],'module'=>t('حواله دریافتی'),'who'=>'CR '.t('کمیشن'),'sender'=>$r['sender'],'receiver'=>$r['receiver'],'cur'=>$r['cr_comm_cur'],'amount'=>(float)$r['cr_comm'],'desc'=>$r['description']];
  }
  // کمیشن‌های انتقالات (برد/رسید — به ارز معامله، طرف شرکت)
  $st = $db->query("SELECT * FROM transactions WHERE from_comm!=0 OR to_comm!=0 ORDER BY date,id");
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
    if ((float)$r['from_comm']) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'num'=>$r['trans_num'],'module'=>t('انتقالات'),'who'=>t('کمیشن برد'),'sender'=>account_label($r['from_account']),'receiver'=>account_label($r['to_account']),'cur'=>$r['currency'],'amount'=>(float)$r['from_comm'],'desc'=>$r['description']];
    if ((float)$r['to_comm']) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'num'=>$r['trans_num'],'module'=>t('انتقالات'),'who'=>t('کمیشن رسید'),'sender'=>account_label($r['from_account']),'receiver'=>account_label($r['to_account']),'cur'=>$r['currency'],'amount'=>(float)$r['to_comm'],'desc'=>$r['description']];
  }
  if ($f_from !== '') $rows = array_values(array_filter($rows, fn($x) => $x['date'] >= $f_from));
  if ($f_to !== '')   $rows = array_values(array_filter($rows, fn($x) => $x['date'] <= $f_to));
  $totals = [];
  foreach ($rows as $x) $totals[$x['cur']] = ($totals[$x['cur']] ?? 0) + $x['amount'];
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('گزارش کمیشن') ?></b></div>
<div class="list-card mb-2 no-print"><form class="row g-2">
<input type="hidden" name="page" value="reports"><input type="hidden" name="sub" value="commissions">
<div class="col-md-3"><label><?= t('شعبه') ?></label>
<select name="branch" class="form-select pill-input"><option value=""><?= t('همه') ?></option>
<?php foreach($branches as $b){ $s=$f_branch==$b['id']?'selected':''; echo "<option value='{$b['id']}' $s>".e($b['name'])."</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-2 d-flex align-items-end"><button class="btn-search"><?= t('جستجو') ?></button></div>
</form></div>
<div class="list-card">
<h1 class="text-center list-title"><?= t('گزارش کمیشن') ?></h1>
<div class="row mb-2 text-center text-white fw-bold" style="background:#181c32;border-radius:6px;overflow:hidden">
<div class="col-md-4 p-2"><?= t('توتل کمیشن') ?> (CR): <b><?= fa_num(array_sum(array_map(fn($x)=>$x['amount'],array_filter($rows,fn($x)=>str_starts_with($x['who'],'CR'))))) ?></b></div>
<div class="col-md-4 p-2"><?= t('توتل کمیشن') ?> (DR): <b><?= fa_num(array_sum(array_map(fn($x)=>$x['amount'],array_filter($rows,fn($x)=>str_starts_with($x['who'],'DR'))))) ?></b></div>
<div class="col-md-4 p-2"><?= t('تعداد ریکورد') ?>: <b><?= count($rows) ?></b></div>
</div>
<div class="table-responsive"><table class="table table-bordered peach-table datatable">
<thead><tr class="text-center">
<th class="bg-warning"><?= t('نمبر') ?></th><th class="bg-warning"><?= t('تاریخ') ?></th><th class="bg-warning"><?= t('ماژول') ?></th>
<th class="bg-warning"><?= t('نمبر حواله') ?></th><th class="bg-warning"><?= t('فرستنده') ?></th><th class="bg-warning"><?= t('گیرنده') ?></th>
<th class="bg-warning"><?= t('جزئیات') ?></th><th class="bg-warning"><?= t('نوع') ?></th><th class="bg-warning"><?= t('مبلغ') ?></th>
</tr></thead>
<tbody>
<?php $n=1; foreach($rows as $x){ ?>
<tr class="text-center">
<td><?= $n++ ?></td>
<td><b><?= fdate($x['date']) ?></b><?= time_badge($x['ts']) ?></td>
<td><?= e($x['module']) ?></td>
<td><b><?= e($x['num']) ?></b></td>
<td><?= e($x['sender']) ?></td>
<td><?= e($x['receiver']) ?></td>
<td><?= e($x['desc']) ?></td>
<td><span class="badge <?= str_starts_with($x['who'],'CR')?'bg-success':'bg-danger' ?>"><?= e($x['who']) ?></span></td>
<td class="amt fw-bold"><?= fa_num($x['amount']) ?> <?= e($x['cur']) ?></td>
</tr>
<?php } ?>
</tbody>
<tfoot><tr class="totals-row"><td colspan="7"><?= t('جمع کمیشن به تفکیک ارز') ?></td><td colspan="2">
<?php foreach($totals as $c=>$v){ echo fa_num($v).' '.e($c).'<br>'; } ?>
</td></tr></tfoot>
</table></div></div>
<?php return; }

// =====================================================================
// 3) گزارش فعالیت‌ها — عیناً مثل reports/activities.php در mastersoft
// =====================================================================
if ($sub === 'activities') {
  $f_mod = $_GET['module'] ?? 'all';
  $w = []; $p = [];
  if ($f_mod !== 'all' && $f_mod !== '') { $w[] = "type=?"; $p[] = $f_mod; }
  if ($f_from !== '') { $w[] = "date(created_at)>=?"; $p[] = $f_from; }
  if ($f_to !== '') { $w[] = "date(created_at)<=?"; $p[] = $f_to; }
  $st = $db->prepare("SELECT * FROM activities" . ($w ? " WHERE " . implode(' AND ', $w) : "") . " ORDER BY id DESC LIMIT 500");
  $st->execute($p); $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  $modLbl = ['all'=>t('همه'),'journal'=>t('ژورنال'),'exchange'=>t('تبادله'),'sent_Hawala'=>t('حواله ارسالی'),'received_hawala'=>t('حواله دریافتی'),'transaction'=>t('انتقالات'),'expenses'=>t('مصارف'),'cheques'=>t('چک‌ها'),'Delete'=>t('حذف'),'All'=>t('عمومی')];
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('گزارش فعالیت ها') ?></b></div>
<div class="list-card mb-2 no-print"><form class="row g-2">
<input type="hidden" name="page" value="reports"><input type="hidden" name="sub" value="activities">
<div class="col-md-3"><label><?= t('شعبه') ?></label>
<select name="branch" class="form-select pill-input"><option value=""><?= t('همه') ?></option>
<?php foreach($branches as $b){ $s=$f_branch==$b['id']?'selected':''; echo "<option value='{$b['id']}' $s>".e($b['name'])."</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('ماژول') ?></label>
<select name="module" class="form-select pill-input">
<?php foreach(['all','journal','exchange','sent_Hawala','received_hawala','transaction','expenses','cheques'] as $m){ $s=$f_mod===$m?'selected':''; echo "<option value='$m' $s>".e($modLbl[$m]??$m)."</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-2 d-flex align-items-end"><button class="btn-search"><?= t('جستجو') ?></button></div>
</form></div>
<div class="list-card">
<h1 class="text-center list-title"><?= t('گزارش فعالیت ها') ?></h1>
<div class="table-responsive"><table class="table table-bordered peach-table datatable">
<thead><tr class="text-center">
<th class="bg-warning"><?= t('نمبر') ?></th><th class="bg-warning"><?= t('تاریخ') ?></th><th class="bg-warning"><?= t('ماژول') ?></th>
<th class="bg-warning"><?= t('فعالیت') ?></th><th class="bg-warning"><?= t('جزئیات') ?></th><th class="bg-warning"><?= t('توسط') ?></th>
</tr></thead>
<tbody>
<?php $n=1; foreach($rows as $r){ ?>
<tr class="text-center">
<td><?= $n++ ?></td>
<td><b><?= fdate(substr($r['created_at'],0,10)) ?></b><?= time_badge($r['created_at']) ?></td>
<td><?= e($modLbl[$r['type']] ?? $r['type']) ?></td>
<td><?= e($r['type']) ?></td>
<td><?= e($r['text']) ?></td>
<td><?= e($r['created_by'] ?? '—') ?></td>
</tr>
<?php } ?>
</tbody></table></div></div>
<?php return; }

// =====================================================================
// 4) گزارش مشکوک — عیناً مثل reports/mashkok.php در mastersoft
// =====================================================================
if ($sub === 'mashkok') {
  $w = ["mashkok=1"]; $p = [];
  if ($f_from !== '') { $w[] = "date>=?"; $p[] = $f_from; }
  if ($f_to !== '') { $w[] = "date<=?"; $p[] = $f_to; }
  $st = $db->prepare("SELECT * FROM journal_entries WHERE " . implode(' AND ', $w) . " ORDER BY date,id");
  $st->execute($p); $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  $modName = fn($t) => $t === 'debit' ? t('بنام') : t('جمع');
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('گزارش مشکوک') ?></b></div>
<div class="list-card mb-2 no-print"><form class="row g-2">
<input type="hidden" name="page" value="reports"><input type="hidden" name="sub" value="mashkok">
<div class="col-md-3"><label><?= t('شعبه') ?></label>
<select name="branch" class="form-select pill-input"><option value=""><?= t('همه') ?></option>
<?php foreach($branches as $b){ $s=$f_branch==$b['id']?'selected':''; echo "<option value='{$b['id']}' $s>".e($b['name'])."</option>"; } ?>
</select></div>
<div class="col-md-3"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-2 d-flex align-items-end"><button class="btn-search"><?= t('جستجو') ?></button></div>
</form></div>
<div class="list-card">
<h1 class="text-center list-title"><?= t('گزارش مشکوک') ?></h1>
<div class="table-responsive"><table class="table table-bordered peach-table datatable">
<thead><tr class="text-center">
<th class="bg-warning"><?= t('نمبر') ?></th><th class="bg-warning"><?= t('تاریخ') ?></th><th class="bg-warning"><?= t('ماژول') ?></th>
<th class="bg-warning"><?= t('جزئیات') ?></th><th class="bg-warning"><?= t('مشتری') ?></th><th class="bg-warning"><?= t('بنام') ?></th><th class="bg-warning"><?= t('جمع') ?></th>
</tr></thead>
<tbody>
<?php $n=1; foreach($rows as $r){ ?>
<tr class="text-center">
<td><?= $n++ ?></td>
<td><b><?= fdate($r['date']) ?></b><?= time_badge($r['created_at']) ?></td>
<td><?= t('ژورنال') ?> (<?= $modName($r['trans_type']) ?>)</td>
<td><?= e($r['description']) ?></td>
<td><?= e(account_label($r['account_id'])) ?></td>
<td class="red amt"><?= $r['trans_type']==='debit'?fa_num($r['amount']).' '.e($r['currency']):'—' ?></td>
<td class="green amt"><?= $r['trans_type']==='credit'?fa_num($r['amount']).' '.e($r['currency']):'—' ?></td>
</tr>
<?php } ?>
</tbody></table></div></div>
<?php return; }

// =====================================================================
// 4.5) استیتمنت یک مشتری — عیناً مثل customers/statement در mastersoft
// =====================================================================
if ($sub === 'customer_statement') {
  if (function_exists('render_customer_statement')) { render_customer_statement(); }
  return;
}

// =====================================================================
// 5) استیتمنت همه مشتریان — عیناً مثل statement_all در mastersoft
//    (سطرها با استایل رنگی pending/transferred/passed)
// =====================================================================
if ($sub === 'statement_all') {
  $f_cur = $_GET['statement_currency'] ?? '';
  $f_module = $_GET['module'] ?? '';
  $f_type = $_GET['amount_type'] ?? '';
  $f_search = trim($_GET['_search'] ?? '');
  $order_type = $_GET['order_type'] ?? 'z_to_a'; // mastersoft: پیش‌فرض جدیدترین اول
  $rows = [];
  if ($f_module === '' || $f_module === 'Journal') {
    $st = $db->prepare("SELECT j.*,c.code cu_code,c.firstname,c.lastname FROM journal_entries j LEFT JOIN customers c ON c.id=j.account_id WHERE 1=1" .
      ($f_cur!==''?" AND j.currency=".$db->quote($f_cur):'') .
      ($f_type!==''&&in_array($f_type,['debit','credit'])?" AND j.trans_type=".$db->quote($f_type):'') .
      ($f_search!==''?" AND (j.description LIKE ".$db->quote('%'.$f_search.'%')." OR c.firstname LIKE ".$db->quote('%'.$f_search.'%')." OR c.code LIKE ".$db->quote('%'.$f_search.'%').")":'') .
      " ORDER BY j.date,j.id"); $st->execute();
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'module'=>t('ژورنال'),'cust'=>account_label($r['account_id']),'cur'=>$r['currency'],'d'=>(float)($r['trans_type']==='debit'?$r['amount']:0),'c'=>(float)($r['trans_type']==='credit'?$r['amount']:0),'desc'=>$r['description'],'cls'=>''];
  }
  if ($f_module === '' || $f_module === 'Transaction') {
    $st = $db->prepare("SELECT * FROM transactions WHERE 1=1" .
      ($f_cur!==''?" AND currency=".$db->quote($f_cur):'') .
      ($f_search!==''?" AND description LIKE ".$db->quote('%'.$f_search.'%'):'') .
      " ORDER BY date,id"); $st->execute();
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
      $cls = $r['status']==='pending' ? 'bg-pending-row' : '';
      $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'module'=>t('انتقالات'),'cust'=>account_label($r['from_account']).' → '.account_label($r['to_account']),'cur'=>$r['currency'],'d'=>(float)$r['amount'],'c'=>(float)$r['amount'],'desc'=>$r['description'],'cls'=>$cls];
    }
  }
  if ($f_module === '' || $f_module === 'Sent Hawala') {
    $st = $db->prepare("SELECT * FROM sent_hawala WHERE status!='cancelled'" .
      ($f_search!==''?" AND (sender LIKE ".$db->quote('%'.$f_search.'%')." OR receiver LIKE ".$db->quote('%'.$f_search.'%')." OR hawala_num LIKE ".$db->quote('%'.$f_search.'%').")":'') .
      " ORDER BY date,id"); $st->execute();
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
      if ($f_cur!=='' && $r['send_currency']!==$f_cur) continue;
      $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'module'=>t('حواله ارسالی'),'cust'=>account_label($r['from_account']),'cur'=>$r['send_currency'],'d'=>(float)$r['send_amount'],'c'=>0,'desc'=>'#'.$r['hawala_num'].' '.$r['sender'].' → '.$r['receiver'],'cls'=>''];
    }
  }
  if ($f_module === '' || $f_module === 'Rec Hawala') {
    $st = $db->prepare("SELECT * FROM rec_hawala WHERE status!='cancelled'" .
      ($f_search!==''?" AND (sender LIKE ".$db->quote('%'.$f_search.'%')." OR receiver LIKE ".$db->quote('%'.$f_search.'%')." OR hawala_num LIKE ".$db->quote('%'.$f_search.'%').")":'') .
      " ORDER BY date,id"); $st->execute();
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
      if ($f_cur!=='' && $r['send_currency']!==$f_cur) continue;
      $cls = $r['status']==='pending' ? 'bg-pending-row' : 'bg-passed-row';
      $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'module'=>t('حواله دریافتی'),'cust'=>account_label($r['from_account']),'cur'=>$r['send_currency'],'d'=>(float)$r['send_amount'],'c'=>0,'desc'=>'#'.$r['hawala_num'].' '.$r['sender'].' → '.$r['receiver'],'cls'=>$cls];
      if($r['status']==='done' && !empty($r['to_account'])) $rows[] = ['date'=>rec_effective_execution_date($r),'ts'=>($r['executed_at']?:$r['created_at']),'module'=>t('حواله دریافتی'),'cust'=>account_label($r['to_account']),'cur'=>$r['send_currency'],'d'=>0,'c'=>(($r['status']??'')==='done'?(float)$r['send_amount']:0),'desc'=>'#'.$r['hawala_num'].' '.$r['sender'].' → '.$r['receiver'],'cls'=>$cls];
    }
  }
  if ($f_module === '' || $f_module === 'Exchange') {
    $st = $db->prepare("SELECT * FROM exchanges WHERE 1=1" .
      ($f_search!==''?" AND description LIKE ".$db->quote('%'.$f_search.'%'):'') .
      " ORDER BY date,id"); $st->execute();
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
      // با همان منطق «معاوضه دوطرفه» (منبع واحد: exchange_sides_for_account):
      // نقده ۲ قید، ازحساب/مشتری‌به‌مشتری ۴ قید (هر سمت، هر دو ارز) + تفصیل نرخ
      $xd = t('تبادله').' #'.$r['id'].': '.t('خرید').' '.fa_num($r['purchase_amount']).' '.$r['purchase_currency'].' / '.t('فروش').' '.fa_num($r['sale_amount']).' '.$r['sale_currency'].' — '.t('نرخ').' '.(string)($r['rate'] ?? '');
      foreach (array_unique([(string)($r['purchase_account'] ?? ''), (string)($r['sale_account'] ?? '')]) as $xa) {
        if ($xa === '') continue;
        $xsd = exchange_sides_for_account($r, $xa);
        if ($xsd['c_cur'] !== '' && $xsd['c_amt'] != 0 && ($f_cur==='' || $xsd['c_cur']===$f_cur)) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'module'=>t('تبادله'),'cust'=>account_label($xa),'cur'=>$xsd['c_cur'],'d'=>0,'c'=>(float)$xsd['c_amt'],'desc'=>$xd,'cls'=>''];
        if ($xsd['d_cur'] !== '' && $xsd['d_amt'] != 0 && ($f_cur==='' || $xsd['d_cur']===$f_cur)) $rows[] = ['date'=>$r['date'],'ts'=>$r['created_at'],'module'=>t('تبادله'),'cust'=>account_label($xa),'cur'=>$xsd['d_cur'],'d'=>(float)$xsd['d_amt'],'c'=>0,'desc'=>$xd,'cls'=>''];
      }
    }
  }

  // ---- حواله‌های لغو‌شده: خط اصلی (لغو شده) + «درک کنسلی حواله …» (برگشت مبلغ به حساب) ----
  //      + یادداشت «برگشت از کنسل» بدون اثر روی جمع (جمع‌ها با بالانس مطابق می‌ماند)
  if ($f_module === '' || $f_module === 'Sent Hawala' || $f_module === 'Rec Hawala') {
    $log = [];
    try { $log = $db->query("SELECT * FROM hawala_status_log ORDER BY id")->fetchAll(PDO::FETCH_ASSOC); } catch (Throwable $t) { $log = []; }
    $latest = []; $undos = [];
    foreach ($log as $L) {
      $latest[$L['htype'].'#'.(int)$L['hid']] = $L;
      if ($L['new_status'] === 'pending' && $L['old_status'] === 'cancelled') $undos[] = $L;
    }
    $inRange = function (string $d) use ($f_from, $f_to): bool {
      if ($f_from !== '' && $d < $f_from) return false;
      if ($f_to !== '' && $d > $f_to) return false;
      return true;
    };
    foreach (['sent' => 'Sent Hawala', 'rec' => 'Rec Hawala'] as $ht => $mod) {
      if ($f_module !== '' && $f_module !== $mod) continue;
      $tbl = $ht === 'rec' ? 'rec_hawala' : 'sent_hawala';
      try { $stc = $db->query("SELECT * FROM $tbl WHERE status='cancelled' ORDER BY date,id"); } catch (Throwable $t) { continue; }
      foreach ($stc->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $num = (string)$r['hawala_num'];
        // جستجو: نمبر حواله / نام فرستنده و گیرنده / نام حساب (نمایندگی)
        $hit = function (string $acct) use ($f_search, $num, $r): bool {
          if ($f_search === '') return true;
          if (stripos($num.' '.($r['sender'] ?? '').' '.($r['receiver'] ?? ''), $f_search) !== false) return true;
          return stripos(account_label($acct), $f_search) !== false;
        };
        $L = $latest[$ht.'#'.(int)$r['id']] ?? null;
        $wasDone = (($L['old_status'] ?? '') === 'done');
        $when = $L ? substr((string)$L['created_at'], 0, 10) : (string)$r['date'];
        if (!$inRange($when)) continue;
        $ts = $L['created_at'] ?? ($r['created_at'] ?? '');
        $modTx = t($ht === 'rec' ? 'حواله دریافتی' : 'حواله ارسالی');
        $tag = ' — '.t('لغو شده').' ('.($wasDone ? t('اجرا شده بود') : t('نااجرا بود')).')';
        $acur = (string)$r['send_currency']; $aamt = (float)$r['send_amount'];
        $tcur = (string)($ht === 'rec' ? $r['send_currency'] : $r['rec_currency']);
        $tamt = (float)($ht === 'rec' ? $r['send_amount'] : $r['rec_amount']);
        $hadTo = ($ht === 'rec') ? $wasDone : true;
        if (($f_cur === '' || $acur === $f_cur) && $hit((string)$r['from_account'])) {
          $rows[] = ['date'=>$when,'ts'=>$ts,'module'=>$modTx,'cust'=>account_label($r['from_account']),'cur'=>$acur,'d'=>$aamt,'c'=>0,
                     'desc'=>'#'.$num.' '.$r['sender'].' → '.$r['receiver'].' | '.t('تاریخ حواله').': '.fdate($r['date']).$tag,'cls'=>'bg-cancel-row'];
        }
        if ($hadTo && !empty($r['to_account']) && ($f_cur === '' || $tcur === $f_cur) && $hit((string)$r['to_account'])) {
          $rows[] = ['date'=>$when,'ts'=>$ts,'module'=>$modTx,'cust'=>account_label($r['to_account']),'cur'=>$tcur,'d'=>0,'c'=>$tamt,
                     'desc'=>'#'.$num.' '.t('جمع به حساب').$tag,'cls'=>'bg-cancel-row'];
        }
        if (($f_cur === '' || $acur === $f_cur) && $hit((string)$r['from_account'])) {
          $rows[] = ['date'=>$when,'ts'=>$ts,'module'=>t('درک کنسلی'),'cust'=>account_label($r['from_account']),'cur'=>$acur,'d'=>0,'c'=>$aamt,
                     'desc'=>t('درک کنسلی حواله').' #'.$num.' — '.t('مبلغ دوباره به حساب جمع شد'),'cls'=>'bg-cancel-row'];
        }
        if ($hadTo && !empty($r['to_account']) && ($f_cur === '' || $tcur === $f_cur) && $hit((string)$r['to_account'])) {
          $rows[] = ['date'=>$when,'ts'=>$ts,'module'=>t('درک کنسلی'),'cust'=>account_label($r['to_account']),'cur'=>$tcur,'d'=>$tamt,'c'=>0,
                     'desc'=>t('درک کنسلی حواله').' #'.$num,'cls'=>'bg-cancel-row'];
        }
      }
    }
    foreach ($undos as $L) {
      $mod = $L['htype'] === 'rec' ? 'Rec Hawala' : 'Sent Hawala';
      if ($f_module !== '' && $f_module !== $mod) continue;
      if ($f_cur !== '' && (string)$L['currency'] !== $f_cur) continue;
      $when = substr((string)$L['created_at'], 0, 10);
      if (!$inRange($when)) continue;
      $rows[] = ['date'=>$when,'ts'=>$L['created_at'],'module'=>t('بازگشت از کنسل'),'cust'=>account_label($L['agent_id']),'cur'=>$L['currency'],'d'=>0,'c'=>0,
                 'desc'=>($L['note'] ?: (t('بازگشت از کنسل حواله').' #'.$L['hnum'])),'cls'=>'bg-cancel-row'];
    }
  }
  // فیلتر تاریخ (همان فیلتر بالای صفحه)
  if ($f_from !== '') $rows = array_values(array_filter($rows, fn($x) => (string)$x['date'] >= $f_from));
  if ($f_to !== '')   $rows = array_values(array_filter($rows, fn($x) => (string)$x['date'] <= $f_to));
  usort($rows, fn($a,$b) => [$b['date'],$b['ts']] <=> [$a['date'],$a['ts']]);
  if ($order_type === 'a_to_z') $rows = array_reverse($rows);
  $sumD=[]; $sumC=[]; $run=[];
  foreach ($rows as &$r) {
    $sumD[$r['cur']]=($sumD[$r['cur']]??0)+$r['d'];
    $sumC[$r['cur']]=($sumC[$r['cur']]??0)+$r['c'];
    $run[$r['cur']]=($run[$r['cur']]??0)+$r['c']-$r['d'];
    $r['bal']=$run[$r['cur']];
  } unset($r);
  $chip = function($arr){ $h=''; foreach($arr as $c=>$v){ if(abs($v)>0.004) $h.=fa_num($v).' '.e($c).'<br>'; } return $h ?: '0'; };
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('استیتمنت همه مشتریان') ?></b></div>
<div class="list-card mb-2 no-print"><form class="row g-2">
<input type="hidden" name="page" value="reports"><input type="hidden" name="sub" value="statement_all">
<div class="col-md-2"><label><?= t('مشتری (تاپ کلید)') ?></label>
<select class="form-select pill-input" onchange="if(this.value)location.href='?page=reports&customer='+encodeURIComponent(this.value)">
<option value=""><?= t('همه مشتریان') ?></option>
<?php foreach ($allCust as $c) { echo "<option value='".e($c['id'])."'>".e($c['code'].' '.$c['firstname'].' '.$c['lastname'])."</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('واژه کلیدی') ?></label><input name="_search" value="<?= e($f_search) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('ترتیب') ?></label>
<select name="order_type" class="form-select pill-input">
<option value="z_to_a" <?= $order_type==='z_to_a'?'selected':'' ?>><?= t('جدید به قدیم') ?></option>
<option value="a_to_z" <?= $order_type==='a_to_z'?'selected':'' ?>><?= t('قدیم به جدید') ?></option>
</select></div>
<div class="col-md-2"><label><?= t('ماژول') ?></label>
<select name="module" class="form-select pill-input">
<option value=""><?= t('همه') ?></option>
<?php foreach(['Journal'=>'ژورنال','Exchange'=>'تبادله','Transaction'=>'انتقالات','Sent Hawala'=>'حواله ارسالی','Rec Hawala'=>'حواله دریافتی'] as $k=>$v){ $s=$f_module===$k?'selected':''; echo "<option value='$k' $s>".t($v)."</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('نوعیت') ?></label>
<select name="amount_type" class="form-select pill-input">
<option value=""><?= t('همه') ?></option>
<option value="debit" <?= $f_type==='debit'?'selected':'' ?>><?= t('بنام') ?></option>
<option value="credit" <?= $f_type==='credit'?'selected':'' ?>><?= t('جمع') ?></option>
</select></div>
<div class="col-md-2"><label><?= t('ارز') ?></label>
<select name="statement_currency" class="form-select pill-input"><option value=""><?= t('همه') ?></option>
<?php foreach($curs as $c){ $s=$f_cur===$c['code']?'selected':''; echo "<option value='{$c['code']}' $s>".e($c['name_fa'])."</option>"; } ?>
</select></div>
<div class="col-md-1"><label><?= t('از') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-1"><label><?= t('الی') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
</form></div>
<div class="list-card">
<div class="row mb-2 text-center text-white fw-bold" style="background:#181c32;border-radius:6px;overflow:hidden">
<div class="col-md-4 p-2"><?= t('توتل جمع') ?>: <?= $chip($sumC) ?></div>
<div class="col-md-4 p-2"><?= t('مانده حساب') ?>: <?= $chip($run) ?></div>
<div class="col-md-4 p-2"><?= t('توتل بنام') ?>: <?= $chip($sumD) ?></div>
</div>
<div class="table-responsive"><table class="table table-bordered peach-table datatable">
<thead><tr class="text-center">
<th class="bg-dark text-white"><?= t('نمبر') ?></th><th class="bg-dark text-white"><?= t('تاریخ') ?></th><th class="bg-dark text-white"><?= t('ماژول') ?></th>
<th class="bg-dark text-white"><?= t('حساب') ?></th><th class="bg-dark text-white"><?= t('جزئیات') ?></th>
<th class="bg-dark text-white"><?= t('جمع') ?></th><th class="bg-dark text-white"><?= t('بنام') ?></th><th class="bg-dark text-white"><?= t('مانده حساب') ?></th>
</tr></thead>
<tbody>
<?php $n=1; foreach($rows as $r){ ?>
<tr class="text-center <?= $r['cls'] ?>">
<td><?= $n++ ?></td>
<td><b><?= fdate($r['date']) ?></b><?= time_badge($r['ts']) ?></td>
<td><?= e($r['module']) ?></td>
<td><?= e($r['cust']) ?></td>
<td><?= e($r['desc']) ?></td>
<td class="green amt"><?= $r['c']?fa_num($r['c']).' '.e($r['cur']):'—' ?></td>
<td class="red amt"><?= $r['d']?fa_num($r['d']).' '.e($r['cur']):'—' ?></td>
<td class="amt fw-bold <?= $r['bal']<0?'red':'green' ?>"><?= fa_num($r['bal']).' '.e($r['cur']) ?></td>
</tr>
<?php } ?>
</tbody>
<tfoot><tr class="totals-row"><td colspan="4"><?= t('توتل') ?></td><td></td><td class="green"><?= $chip($sumC) ?></td><td class="red"><?= $chip($sumD) ?></td><td><?= $chip($run) ?></td></tr></tfoot>
</table></div></div>
<?php return; }

// =====================================================================
// 6) استیتمنت کمیشن‌ها — جمع کمیشن به تفکیک ارز/ماژول (mastersoft)
// =====================================================================
if ($sub === 'commission_all') {
  $totals = []; $rows = [];
  $st = $db->prepare("SELECT * FROM sent_hawala WHERE status!='cancelled'"); $st->execute();
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
    if ((float)$r['cr_comm']) { $totals[$r['cr_comm_cur']] = ($totals[$r['cr_comm_cur']]??0) + (float)$r['cr_comm']; $rows[]=['m'=>t('حواله ارسالی'),'num'=>$r['hawala_num'],'cur'=>$r['cr_comm_cur'],'a'=>(float)$r['cr_comm'],'k'=>'CR']; }
    if ((float)$r['dr_comm']) { $totals[$r['dr_comm_cur']] = ($totals[$r['dr_comm_cur']]??0) + (float)$r['dr_comm']; $rows[]=['m'=>t('حواله ارسالی'),'num'=>$r['hawala_num'],'cur'=>$r['dr_comm_cur'],'a'=>(float)$r['dr_comm'],'k'=>'DR']; }
  }
  $st = $db->prepare("SELECT * FROM rec_hawala WHERE status!='cancelled'"); $st->execute();
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
    if ((float)$r['cr_comm']) { $totals[$r['cr_comm_cur']] = ($totals[$r['cr_comm_cur']]??0) + (float)$r['cr_comm']; $rows[]=['m'=>t('حواله دریافتی'),'num'=>$r['hawala_num'],'cur'=>$r['cr_comm_cur'],'a'=>(float)$r['cr_comm'],'k'=>'CR']; }
    if ((float)$r['dr_comm']) { $totals[$r['dr_comm_cur']] = ($totals[$r['dr_comm_cur']]??0) + (float)$r['dr_comm']; $rows[]=['m'=>t('حواله دریافتی'),'num'=>$r['hawala_num'],'cur'=>$r['dr_comm_cur'],'a'=>(float)$r['dr_comm'],'k'=>'DR']; }
  }
  usort($rows, fn($a,$b) => $b['a'] <=> $a['a']);
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('استیتمنت کمیشن ها') ?></b></div>
<div class="list-card">
<h1 class="text-center list-title"><?= t('استیتمنت کمیشن ها') ?></h1>
<div class="row mb-2 text-center text-white fw-bold" style="background:#181c32;border-radius:6px;overflow:hidden">
<div class="col-md-12 p-2"><?= t('جمع کمیشن به تفکیک ارز') ?>:
<?php foreach($totals as $c=>$v){ echo ' <span class="badge bg-warning text-dark ms-1">'.fa_num($v).' '.e($c).'</span>'; } ?>
</div></div>
<div class="table-responsive"><table class="table table-bordered peach-table datatable">
<thead><tr class="text-center">
<th><?= t('نمبر') ?></th><th><?= t('ماژول') ?></th><th><?= t('نمبر حواله') ?></th><th><?= t('نوع') ?></th><th><?= t('ارز') ?></th><th><?= t('مبلغ') ?></th>
</tr></thead>
<tbody>
<?php $n=1; foreach($rows as $r){ ?>
<tr class="text-center">
<td><?= $n++ ?></td><td><?= e($r['m']) ?></td><td><b><?= e($r['num']) ?></b></td>
<td><span class="badge <?= $r['k']==='CR'?'bg-success':'bg-danger' ?>"><?= $r['k'] ?></span></td>
<td><?= e($r['cur']) ?></td><td class="amt fw-bold"><?= fa_num($r['a']) ?></td>
</tr>
<?php } ?>
</tbody></table></div></div>
<?php return; }

// =====================================================================
// 7) گزارش مفاد و نقص روزمره — عیناً مثل reports/daily_profit_loss.php mastersoft
//    هر روز یک جدول ۳ ردیفی: سرمایه | نرخ | تبادله  +  مفاد/نقص + تفاوت
// =====================================================================
if ($sub === 'daily_profit_loss') {
  $f_search = trim($_GET['_search'] ?? '');
  $to   = $f_to   !== '' ? $f_to   : today();
  $from = $f_from !== '' ? $f_from : date('Y-m-d', strtotime($to.' -6 days'));
  $rpt = report_daily_profit_loss($from, $to, $f_search);
  $codes = [];
  foreach (report_currencies() as $c) $codes[$c['code']] = $c['name_fa'];
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('گزارش مفاد و نقص روزمره') ?></b></div>
<div class="list-card mb-2 no-print"><form class="row g-2">
<input type="hidden" name="page" value="reports"><input type="hidden" name="sub" value="daily_profit_loss">
<div class="col-md-3"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($from) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($to) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('واژه کلیدی') ?></label><input name="_search" value="<?= e($f_search) ?>" class="form-control pill-input"></div>
<div class="col-md-2 d-flex align-items-end"><button class="btn-search"><?= t('جستجو') ?></button></div>
</form></div>
<?php export_pills('api/export_csv.php?t=exchange&from='.urlencode($from).'&to='.urlencode($to),'dplCopy'); ?>
<div class="list-card">
<h1 class="text-center list-title"><?= t('گزارش مفاد و نقص روزمره') ?></h1>
<?php if(!$rpt){ ?>
<div class="alert alert-info text-center m-2"><?= t('در این بازه هیچ معامله‌ای ثبت نشده است') ?></div>
<?php } ?>
<?php foreach($rpt as $row){ ?>
<div class="table-responsive">
<table class="table table-bordered peach-table mb-1">
<tr class="text-center ms-thead">
<th></th>
<th><?= t('تاریخ') ?></th>
<?php foreach($codes as $code=>$nm){ ?><th><?= e($nm) ?></th><?php } ?>
<th><?= t('مفاد/نقص') ?></th>
<th><?= t('تفاوت') ?></th>
</tr>
<tr class="text-center">
<th style="background:#f9d6dc!important"><?= t('سرمایه') ?></th>
<th style="background:#f9d6dc!important"><b><?= fdate($row['event_date']) ?></b></th>
<?php foreach($codes as $code=>$nm){ ?>
<th style="background:#f9d6dc!important"><?= fa_num($row['amounts'][$code] ?? 0) ?></th>
<?php } ?>
<th rowspan="3" style="vertical-align:middle;font-weight:900" class="<?= $row['profit_loss']<0?'red':'green' ?>"><?= fa_num($row['profit_loss']) ?></th>
<th rowspan="3" style="vertical-align:middle;font-weight:900" class="<?= $row['difference']<0?'red':'green' ?>"><?= fa_num($row['difference']) ?></th>
</tr>
<tr class="text-center">
<th style="background:#cdd1ef!important"><?= t('نرخ') ?></th>
<th style="background:#cdd1ef!important"></th>
<?php foreach($codes as $code=>$nm){ ?>
<th style="background:#cdd1ef!important"><?= e($row['rates'][$code] ?? 0) ?></th>
<?php } ?>
</tr>
<tr class="text-center">
<th style="background:#efefcd!important"><?= t('تبادله') ?></th>
<th style="background:#efefcd!important"></th>
<?php foreach($codes as $code=>$nm){ ?>
<th style="background:#efefcd!important"><?= fa_num($row['amounts_converted'][$code] ?? 0) ?></th>
<?php } ?>
</tr>
</table>
</div>
<?php } ?>
<div class="row mt-2 text-center text-white fw-bold" style="background:#181c32;border-radius:6px;overflow:hidden">
<div class="col-md-4 p-2"><?= t('جمع مفاد/نقص بازه') ?>: <b><?= fa_num(array_sum(array_column($rpt,'profit_loss'))) ?></b></div>
<div class="col-md-4 p-2"><?= t('تعداد روزها') ?>: <b><?= count($rpt) ?></b></div>
<div class="col-md-4 p-2"><?= t('آخرین تفاوت') ?>: <b><?= fa_num(count($rpt)?end($rpt)['difference']:0) ?></b></div>
</div>
</div>
<?php return; }

// =====================================================================
// 8) صورت حساب مفاد ضرر (مدغم / انکم استیتمنت) — عیناً مثل reports/income_statement.php
// =====================================================================
if ($sub === 'income_statement') {
  $to   = $f_to   !== '' ? $f_to   : today();
  $from = $f_from !== '' ? $f_from : date('Y-m-01');
  $is = report_income_statement($from, $to);
  $codes = [];
  foreach (report_currencies() as $c) $codes[$c['code']] = $c['name_fa'];
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('گزارش مفاد و ضرر (انکم استیتمنت)') ?></b></div>
<div class="list-card mb-2 no-print"><form class="row g-2">
<input type="hidden" name="page" value="reports"><input type="hidden" name="sub" value="income_statement">
<div class="col-md-3"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($from) ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($to) ?>" class="form-control pill-input"></div>
<div class="col-md-2 d-flex align-items-end"><button class="btn-search"><?= t('جستجو') ?></button></div>
<div class="col-md-2 d-flex align-items-end"><button type="button" class="btn-cols w-100" data-sarafi-print><?= t('چاپ') ?> 🖨</button></div>
</form></div>
<div class="list-card">
<h1 class="text-center list-title"><?= t('درآمدها') ?></h1>
<div class="table-responsive"><table class="table table-bordered peach-table">
<thead><tr class="text-center">
<th style="width:60px"><?= t('نمبر') ?></th><th style="width:340px"><?= t('جزئیات') ?></th>
<?php foreach($codes as $code=>$nm){ ?><th><?= e($nm) ?></th><?php } ?>
</tr></thead>
<tbody>
<tr class="text-center">
<td>1</td><td><?= t('درآمد تبادله') ?></td>
<?php foreach($codes as $code=>$nm){ ?><td><?= fa_num($is['exchange'][$code] ?? 0) ?></td><?php } ?>
</tr>
<tr class="text-center">
<td>2</td><td><?= t('درآمد کمیشن') ?></td>
<?php foreach($codes as $code=>$nm){ ?><td><?= fa_num($is['commission'][$code] ?? 0) ?></td><?php } ?>
</tr>
<tr class="text-center fw-bold">
<td colspan="2" style="background:#efeeee!important"><?= t('جمع درآمدها') ?></td>
<?php foreach($codes as $code=>$nm){ ?><td style="background:#37c73c!important;color:#fff"><?= fa_num($is['income_total'][$code] ?? 0) ?></td><?php } ?>
</tr>
</tbody></table></div>

<h1 class="text-center list-title"><?= t('مصارف') ?></h1>
<div class="table-responsive"><table class="table table-bordered peach-table">
<thead><tr class="text-center">
<th style="width:60px"><?= t('نمبر') ?></th><th style="width:340px"><?= t('جزئیات') ?></th>
<?php foreach($codes as $code=>$nm){ ?><th><?= e($nm) ?></th><?php } ?>
</tr></thead>
<tbody>
<?php $sr=1; foreach($is['expense_categories'] as $cat=>$vals){ $nm=$is['cat_names'][$cat] ?? $cat; ?>
<tr class="text-center">
<td><?= $sr++ ?></td><td><?= e($nm) ?></td>
<?php foreach($codes as $code=>$k){ ?><td><?= fa_num($vals[$code] ?? 0) ?></td><?php } ?>
</tr>
<?php } ?>
<?php if(!$is['expense_categories']){ ?><tr class="text-center"><td colspan="<?= count($codes)+2 ?>"><?= t('مصرفی ثبت نشده') ?></td></tr><?php } ?>
<tr class="text-center fw-bold">
<td colspan="2" style="background:#efeeee!important"><?= t('جمع مصارف') ?></td>
<?php foreach($codes as $code=>$nm){ ?><td style="background:#ff9776!important;color:#fff"><?= fa_num($is['expense_total'][$code] ?? 0) ?></td><?php } ?>
</tr>
</tbody></table></div>

<div class="table-responsive"><table class="table table-bordered peach-table">
<tr class="text-center">
<td rowspan="2" style="width:190px;background:#f1ffe0!important;vertical-align:middle;font-weight:900"><?= t('مفاد خالص / ضرر') ?></td>
<?php foreach($codes as $code=>$nm){ ?><td style="background:#f1ffe0!important;font-weight:800"><?= e($nm) ?></td><?php } ?>
</tr>
<tr class="text-center">
<?php foreach($codes as $code=>$nm){ $v=(float)($is['net'][$code] ?? 0); ?>
<td style="background:#f1ffe0!important;font-weight:900" class="<?= $v<0?'red':'green' ?>"><?= fa_num($v) ?></td>
<?php } ?>
</tr>
</table></div>

<div class="row mt-3 text-center small">
<div class="col-md-4"><?= t('چاپ توسط') ?>: <b><?= e(current_user()['name'] ?? '') ?></b></div>
<div class="col-md-4"><?= t('تاریخ چاپ') ?>: <b><?= fdate(today()) ?></b></div>
<div class="col-md-4"><?= t('ساعت چاپ') ?>: <b><?= date('h:i:s A') ?></b></div>
</div>
<div class="row mt-4 text-center fw-bold">
<div class="col-md-6"><?= t('امضای مسئول') ?> ______________</div>
<div class="col-md-6"><?= t('امضای مدیر') ?> ______________</div>
</div>
</div>
<?php return; }
