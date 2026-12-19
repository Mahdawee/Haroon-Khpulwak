<?php
// Identity documents are deliberately unavailable to read-only users.
if (!can_write()) { echo '<div class="alert alert-warning">دسترسی به مشخصات هویتی فقط برای کاربران مجاز اجرا است.</div>'; return; }
require_once BASE_DIR.'/lib/rec_execution.php';
require_once BASE_DIR.'/lib/rec_receipt.php';
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$st=db()->prepare('SELECT * FROM rec_hawala WHERE id=?');$st->execute([$id?:0]);$r=$st->fetch(PDO::FETCH_ASSOC);
if (!$r) {echo '<div class="alert alert-warning">حواله یافت نشد.</div>';return;}
if (empty($_SESSION['rec_execute_csrf'])) $_SESSION['rec_execute_csrf']=bin2hex(random_bytes(32));
$pending=$r['status']==='pending';$company=company_account_id();
$accounts=db()->query('SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER),code')->fetchAll(PDO::FETCH_ASSOC);
$st=db()->prepare('SELECT * FROM rec_executions WHERE hawala_id=? ORDER BY id DESC');$st->execute([$id]);$history=$st->fetchAll(PDO::FETCH_ASSOC);
$editing=$r['status']==='done' && ($_GET['edit']??'')==='1';
$showForm=$pending||$editing;
$active=rec_active_execution(db(),$r);
$value=static fn($key,$fallback='')=>$active[$key]??$fallback;
$currentFiles=[];
if($active){$st=db()->prepare('SELECT id,kind,size FROM rec_execution_files WHERE execution_id=?');$st->execute([$active['id']]);foreach($st->fetchAll(PDO::FETCH_ASSOC) as $file)$currentFiles[$file['kind']]=$file;}
$mode=$r['rec_type']==='rec_hawala_with_account'?'account':'cash';
?>
<link rel="stylesheet" href="assets/css/rec-execute.css?v=<?= filemtime(BASE_DIR.'/assets/css/rec-execute.css') ?>">
<div class="rec-execution-page">
<div class="rec-exec-heading"><div><div class="crumbs">حواله‌های دریافتی / <?= $editing?'ویرایش مشخصات اجرا':($pending?'اجرای تکی':'جزئیات اجرا') ?></div><h1>حواله <?= e($r['hawala_num']) ?></h1><p><?= $editing?'اصلاح مشخصات و تاریخ؛ این عملیات حواله را دوباره اجرا نمی‌کند.':'تاریخ ثبت محفوظ می‌ماند؛ مبلغ و نرخ اینجا تغییر نمی‌کند.' ?></p></div><div class="d-flex gap-2 flex-wrap no-print"><?php if(!$pending){ ?><a class="btn btn-outline-primary" target="_blank" rel="noopener" href="?page=rec_execute_print&amp;id=<?= (int)$id ?>&amp;print=1">چاپ سند</a><?php } ?><?php if($r['status']==='done'&&!$editing){ ?><a class="btn btn-primary" href="?page=rec_execute&amp;id=<?= (int)$id ?>&amp;edit=1">ویرایش مشخصات اجرا</a><?php } ?><a href="?page=recieved_hawala" class="btn btn-outline-secondary">بازگشت به لیست</a></div></div>
<?php if (!empty($_GET['saved'])) { ?><div data-toast="success" data-toast-params="saved" class="alert alert-success">مشخصات اجرا با موفقیت ثبت شد.</div><?php } ?>
<div class="list-card rec-exec-summary rec-compact-summary">
<div><small>مبلغ حواله</small><strong dir="ltr"><?= e(fa_num($r['send_amount']).' '.$r['send_currency']) ?></strong></div>
<div><small>تاریخ دریافت / ثبت</small><strong><?= e(fdate($r['date'])) ?></strong></div>
<div><small>تاریخ اجرا</small><strong><?= !empty($r['execution_date'])?e(fdate($r['execution_date'])):($pending?'هنوز اجرا نشده':'ثبت نشده') ?></strong></div>
<div><small>وضعیت فعلی</small><strong><?= $pending?'نااجرا':($r['status']==='done'?'اجراشده':'لغوشده') ?></strong></div>
<div><small>فرستنده</small><span><?= e($r['sender']) ?></span></div><div><small>گیرندهٔ درج‌شده در حواله</small><span><?= e($r['receiver']) ?></span></div>
<div><small>نمایندگی</small><span><?= e(account_label($r['from_account'])) ?></span></div><div><small>نوع ثبت‌شده</small><span><?= $mode==='cash'?'نقده':'ازحساب' ?></span></div>
<?php if ($r['hawala_is_rate']==='exchange') { ?><div><small>معادل ثبت‌شده (اطلاعاتی)</small><span><?= e(fa_num($r['rec_amount']).' '.$r['rec_currency']) ?></span></div><?php } ?>
</div>
<?php if ($showForm) { ?>
<form id="recExecutionForm" action="<?= $editing?'api/update_rec_execution.php':'api/execute_rec.php' ?>" novalidate data-editing="<?= $editing?'1':'0' ?>" method="post" enctype="multipart/form-data" data-number="<?= e($r['hawala_num']) ?>" data-amount="<?= e(fa_num($r['send_amount']).' '.$r['send_currency']) ?>">
<input type="hidden" name="csrf" value="<?= e($_SESSION['rec_execute_csrf']) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><input type="hidden" name="version" value="<?= e(rec_execution_version($r)) ?>">
<div class="rec-form-grid">
<section class="list-card rec-identity" id="rxIdentity"><h2>مشخصات تحویل‌گیرنده <small>* اجباری</small></h2>
<div class="row g-2">
<div class="col-6"><label for="rxName">نام کامل تحویل‌گیرنده <b>*</b></label><input id="rxName" name="recipient_name" class="form-control" maxlength="150" required value="<?= e($value('recipient_name',$r['receiver'])) ?>" autocomplete="off"></div>
<div class="col-6"><label for="rxFather">نام پدر (اختیاری)</label><input id="rxFather" name="father_name" value="<?= e($value('father_name')) ?>" class="form-control" maxlength="150" autocomplete="off"></div>
<div class="col-6"><label for="rxPhone">شماره تلفون <b>*</b></label><input type="tel" id="rxPhone" name="phone" value="<?= e($value('phone')) ?>" class="form-control" maxlength="40" required dir="ltr" placeholder="+93…" autocomplete="off"></div>
<div class="col-6"><label for="rxTazkira">نمبر تذکره <b>*</b></label><input id="rxTazkira" name="tazkira" value="<?= e($value('tazkira')) ?>" class="form-control" maxlength="100" required autocomplete="off"></div>
<div class="col-12"><label for="rxAddress">آدرس (اختیاری)</label><input id="rxAddress" name="address" value="<?= e($value('address')) ?>" class="form-control" maxlength="500" autocomplete="off"></div>
</div></section>
<section class="list-card rec-payment" id="rxPayment"><h2>مشخصات اجرا</h2><div class="row g-2">
<div class="col-6"><label for="rxMode">نوع اجرا <b>*</b></label><select name="mode" id="rxMode" class="form-select" data-own="1" required><option value="cash" <?= $mode==='cash'?'selected':'' ?>>نقد — پرداخت از کیش شرکت</option><option value="account" <?= $mode==='account'?'selected':'' ?>>ازحساب — جمع به حساب مشتری</option></select></div>
<div class="col-6"><label for="rxDate">تاریخ اجرا <b>*</b></label><input type="date" id="rxDate" name="execution_date" class="form-control" required value="<?= e($editing?($r['execution_date']??''):today()) ?>" min="<?= e(rec_valid_date((string)$r['date'])?$r['date']:'') ?>" max="<?= e(today()) ?>"></div>
<div class="col-12" id="rxAccountWrap" <?= $mode==='cash'?'hidden':'' ?>><label for="rxAccount">حساب مشتری مقصد <b>*</b></label><select name="to_account" id="rxAccount" class="form-select" <?= $mode==='account'?'required':'disabled' ?>><option value="">حساب مشتری را انتخاب کنید</option><?php foreach($accounts as $a){ if(($a['id']===$company && !($editing && $mode==='account' && $r['to_account']===$company)) || $a['id']===$r['from_account'])continue; ?><option value="<?= e($a['id']) ?>" <?= $r['to_account']===$a['id']?'selected':'' ?>><?= e($a['code'].' — '.trim($a['firstname'].' '.$a['lastname'])) ?></option><?php } ?></select></div>
<div class="col-12"><p class="rec-exec-hint" id="rxCashHint" <?= $mode==='account'?'hidden':'' ?>><?= $editing?'تغییر نوع یا حساب مقصد، اثر مالی موجود را اصلاح می‌کند؛ پرداخت تازه‌ای ثبت نمی‌شود.':'نقد: کسر از کیش شرکت. ازحساب: جمع به حساب مقصد، بدون اثر کیش.' ?></p></div>
<div class="col-12"><label for="rxNotes">ملاحظات / دلیل تحویل به نماینده</label><textarea id="rxNotes" name="notes" class="form-control" rows="2" maxlength="1500"><?= e($value('notes')) ?></textarea></div>
</div></section>
<section class="list-card rec-attachments" id="rxAttachments"><h2>ضمایم <small>اختیاری</small></h2><p class="text-muted small">JPG/PNG/WebP؛ PDF برای اسناد. هر فایل تا ۲MB، مجموع تا ۱۰MB.</p><div class="row g-2">
<?php foreach(rec_document_slots() as $key=>$label){ ?><div class="col-6"><label for="rxFile-<?= e($key) ?>"><?= e($label) ?></label><?php if(isset($currentFiles[$key])){ ?><a class="rx-existing" href="api/rec_document.php?id=<?= (int)$currentFiles[$key]['id'] ?>">سند موجود ↗</a><?php } ?><input id="rxFile-<?= e($key) ?>" type="file" name="<?= e($key) ?>" class="form-control" accept="image/jpeg,image/png,image/webp<?= $key==='photo'?'':',application/pdf' ?>"></div><?php } ?>
</div><p class="small text-muted rx-help mb-0">فایل خالی: حفظ سند قبلی. اثر انگشت فقط ضمیمه است؛ اسناد خصوصی‌اند.</p></section>
</div>
<div class="rec-exec-submit no-print"><div id="rxError" class="alert alert-danger" role="alert" hidden></div><div class="rx-controls"><label class="rx-confirm"><input type="checkbox" name="confirmed" value="1" required> هویت، مبلغ، حساب مقصد و تاریخ را بررسی کرده‌ام.</label><button type="submit" class="btn btn-primary" id="rxSubmit"><?= $editing?'ذخیرهٔ اصلاحات اجرا':'تأیید و اجرای حواله' ?></button></div></div>
</form>
<script defer src="assets/js/rec-execute.js?v=<?= filemtime(BASE_DIR.'/assets/js/rec-execute.js') ?>"></script>
<?php } else { ?>
<section class="list-card"><h2>مشخصات فعلی اجرا</h2><?php if(!$active){ ?><p class="text-muted small">مشخصات هویتی این اجرا تکمیل نشده است؛ با «ویرایش مشخصات اجرا» آن را اضافه کنید.</p><?php } ?>
<dl class="rec-exec-summary"><?php foreach(rec_receipt_fields($r,$active) as $label=>$text){ ?><div><dt><?= e($label) ?></dt><dd><?= e($text?:'—') ?></dd></div><?php } ?></dl>
<?php if($active && $active['notes']!==''){ ?><p class="rec-exec-notes"><?= e($active['notes']) ?></p><?php } ?>
<div class="d-flex gap-2 flex-wrap"><?php foreach($currentFiles as $file){ ?><a href="api/rec_document.php?id=<?= (int)$file['id'] ?>"><?= e(rec_document_slots()[$file['kind']]) ?> ↗</a><?php } ?></div></section>
<?php } ?>
<?php if(!$showForm && $history){ ?><details class="rec-history no-print"><summary>سوابق اجرا و اصلاحات (<?= count($history) ?>)</summary>
<?php foreach($history as $entry){ $snapshot=json_decode($entry['snapshot'],true)?:[]; $st=db()->prepare('SELECT id,kind,size FROM rec_execution_files WHERE execution_id=? ORDER BY id');$st->execute([$entry['id']]);$files=$st->fetchAll(PDO::FETCH_ASSOC); ?>
<section class="list-card rec-exec-history"><h2><?= ($entry['event']??'execute')==='edit'?'اصلاح سند':'سند اجرا' ?> #<?= (int)$entry['id'] ?></h2><p class="text-muted small">این مشخصات، سابقهٔ اجرای ثبت‌شده است؛ وضعیت فعلی حواله در بالای صفحه نمایش داده می‌شود.</p><dl class="rec-exec-summary">
<?php foreach(['نمبر حواله'=>$snapshot['hawala_num']??'','تاریخ ثبت'=>fdate($snapshot['date']??''),'تاریخ اجرا'=>fdate($entry['execution_date']),'مبلغ اجرا'=>fa_num($snapshot['send_amount']??0).' '.($snapshot['send_currency']??''),'نوع اجرا'=>$entry['mode']==='cash'?'نقد':'ازحساب','حساب مقصد'=>account_label($entry['to_account']),'نام تحویل‌گیرنده'=>$entry['recipient_name'],'نام پدر'=>$entry['father_name'],'تلفون'=>$entry['phone'],'نمبر تذکره'=>$entry['tazkira'],'آدرس'=>$entry['address'],'ثبت‌کننده'=>$entry['created_by'],'زمان ثبت اجرا'=>$entry['created_at']] as $label=>$value){ ?><div><dt><?= e($label) ?></dt><dd><?= e($value?:'—') ?></dd></div><?php } ?>
</dl><?php if($entry['notes']!==''){ ?><p class="rec-exec-notes"><?= e($entry['notes']) ?></p><?php } ?>
<div class="d-flex gap-2 flex-wrap no-print"><?php foreach($files as $file){ ?><a class="btn btn-sm btn-outline-primary" href="api/rec_document.php?id=<?= (int)$file['id'] ?>"><?= e(rec_document_slots()[$file['kind']]??'سند') ?> · <?= (int)ceil($file['size']/1024) ?> KB</a><?php } ?></div>
</section><?php } ?></details><?php } ?>
</div>
