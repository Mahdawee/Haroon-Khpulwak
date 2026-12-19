<div class="crumbs"><?= t('مشتریان') ?> | <b><?= isset($_GET['edit'])?t('ویرایش'):t('جدید') ?></b></div>
<?php
$edit=null; $opmap=[]; $opdt=[];
if(!empty($_GET['edit'])){
  $st=db()->prepare("SELECT * FROM customers WHERE id=?"); $st->execute([$_GET['edit']]); $edit=$st->fetch(PDO::FETCH_ASSOC);
  // موجودی‌های قبلی + تاریخی که هر ارز در آن ثبت شده (فقط برای نمایش — ورودی تاریخ نداریم)
  try{
    $st2=db()->prepare("SELECT currency,debit,credit,COALESCE(date,'') dt FROM opening_balances WHERE customer_id=? ORDER BY id");
    $st2->execute([$_GET['edit']]);
    foreach($st2->fetchAll(PDO::FETCH_ASSOC) as $b){
      $opmap[$b['currency']]=['debit'=>$b['debit'],'credit'=>$b['credit']];
      if(trim((string)$b['dt'])!=='') $opdt[$b['currency']]=(string)$b['dt'];
    }
  }catch(Throwable $t){
    $st2=db()->prepare("SELECT currency,debit,credit FROM opening_balances WHERE customer_id=?"); $st2->execute([$_GET['edit']]);
    foreach($st2->fetchAll(PDO::FETCH_ASSOC) as $b){ $opmap[$b['currency']]=['debit'=>$b['debit'],'credit'=>$b['credit']]; }
  }
}
$v=fn($k,$d='')=>e($edit[$k]??$d);
// نمبر که در فورم دیده می‌شود: ثبت جدید = نمبر مسلسل خودکار | ویرایش = همان نمبر هنگام ثبت
$codeShown = $edit ? trim((string)($edit['code'] ?? '')) : next_customer_code();
if ($codeShown === '') $codeShown = next_customer_code();
$currs=currency_list();
?>
<?php if(!empty($_GET['saved'])){ ?><div data-toast="success" data-toast-params="saved,created,code" class="alert alert-success fw-bold py-2"><?= t('تغییرات ذخیره شد — همین صفحه باز ماند') ?></div><?php } ?>
<?php if(!empty($_GET['created'])){ ?><div data-toast="success" data-toast-params="saved,created,code" class="alert alert-success fw-bold py-2">✓ <?= t('مشتری جدید ثبت شد') ?><?= !empty($_GET['code']) ? ' ('.t('نمبر').' '.e($_GET['code']).')' : '' ?> — <?= t('فورم تازه برای ثبت مشتری بعدی آماده است') ?></div><?php } ?>
<?php if(!empty($_GET['errmsg'])){ echo '<div data-toast="error" data-toast-keep data-toast-params="errmsg" class="alert alert-danger fw-bold">'.e($_GET['errmsg']).'</div>'; } ?>
<div class="list-card">
<form method="post" action="api/save_customer_full.php" enctype="multipart/form-data" id="customerFullForm">
<?php if($edit){ echo '<input type="hidden" name="id" value="'.e($edit['id']).'">'; } ?>
<div class="row g-2">
<div class="col-md-3"><label class="fw-bold small"><?= t('نام') ?></label><input name="firstname" value="<?= $v('firstname') ?>" class="form-control pill-input" required></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('نام خانوادگی') ?></label><input name="lastname" value="<?= $v('lastname') ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('شماره تماس') ?></label><input name="phone" value="<?= $v('phone') ?>" class="form-control pill-input text-end" placeholder="7x xxx xxxx 93+"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('ایمیل') ?></label><input name="email" value="<?= $v('email') ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('حساب') ?> (<?= $edit ? t('همان نمبر ثبت‌شده — قابل تغییر نیست') : t('مسلسل — خودکار') ?>)</label>
  <input name="account_no" id="custAccountNo" value="<?= e($codeShown) ?>" class="form-control pill-input fw-bold" readonly <?= $edit?'':'data-auto-next="1"' ?>></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('ادرس مشتری') ?></label><input name="address" value="<?= $v('address') ?>" class="form-control pill-input"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('نوعیت مشتری') ?></label><select name="ctype" class="form-select pill-input">
<?php foreach(customer_types() as $k=>$t){ $s=($edit['ctype']??'general')===$k?'selected':''; echo "<option value='$k' $s>".e($t)."</option>"; } ?>
</select></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('دسترسی به حساب خود میدهید؟') ?></label><select name="self_access" class="form-select pill-input"><option value="no" <?= ($edit['self_access']??'no')==='no'?'selected':'' ?>><?= t('نه') ?></option><option value="yes" <?= ($edit['self_access']??'')==='yes'?'selected':'' ?>><?= t('بله') ?></option></select></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('نام کاربری') ?></label><input name="cust_username" value="<?= $v('cust_username') ?>" class="form-control pill-input text-center"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('رمز عبور') ?></label><input name="cust_password" type="password" class="form-control pill-input text-center" placeholder="••••••••"></div>
<div class="col-md-6"><label class="fw-bold small"><?= t('لینک استیتمنت') ?></label><input class="form-control pill-input fw-bold text-center" readonly value="<?= $edit?('index.php?page=reports&customer='.$edit['id']):'index.php?page=customers' ?>"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('اپلود فایل') ?></label><input name="upload_file" type="file" class="form-control pill-input"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('عکس مشتری') ?></label><input name="photo" type="file" class="form-control pill-input"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('کپی تذکره') ?></label><input name="tazkira_copy" type="file" class="form-control pill-input"></div>
<div class="col-md-3"><label class="fw-bold small"><?= t('کپی امضا') ?></label><input name="sign_copy" type="file" class="form-control pill-input"></div>
</div>
<h5 class="fw-bold mt-4 mb-2"><?= t('موجودی قبلی برای انتقال حساب ها از کتاب به کامپیوتر') ?></h5>
<div class="row g-2">
<div class="col-md-12"><small class="text-muted"><?= t('هر عددی که اینجا می‌نویسید و ثبت می‌کنید، در تاریخ همان روز در حساب مشتری (بیلانس/استیتمنت) جمع یا بنام می‌شود — اگر بعداً عدد را تغییر دهید، تاریخ همان روزِ تغییر نشان داده می‌شود.') ?></small></div>
<?php foreach($currs as $c){
  $d=$opmap[$c['code']]['debit']??''; $cr=$opmap[$c['code']]['credit']??'';
  $dt=$opdt[$c['code']]??'';
  $cap=$dt!=='' ? '<small class="text-muted">'.t('ثبت‌شده در').' '.e(fdate($dt)).'</small>' : '';
  echo "<div class='col-md-3'><label class='fw-bold small'>{$c['name_fa']} ".t('بنام')."</label><input name='debit[{$c['code']}]' value='$d' type='number' step='any' class='form-control pill-input' placeholder='".t('بنام')."'>$cap</div>";
  echo "<div class='col-md-3'><label class='fw-bold small'>{$c['name_fa']} ".t('جمع')."</label><input name='credit[{$c['code']}]' value='$cr' type='number' step='any' class='form-control pill-input' placeholder='".t('جمع')."'>$cap</div>";
} ?>
</div>
<div class="d-flex gap-2 mt-3">
<button class="btn-search"><?= t('ثبت') ?> ✓</button>
<?php /* برگشت = خروج از صفحه؛ لغو = پاک کردن تغییرات همین فورم (بعد از ثبت، صفحه باز می‌ماند) */ ?>
<a href="?page=customers" class="btn-clear text-decoration-none"><?= t('برگشت') ?> ↩</a>
<button type="reset" class="btn-clear"><?= t('لغو') ?> ✕</button>
</div>
</form>
</div>
<script>
// نمبر حساب = عدد بعد از آخرین حساب موجود (تازه از سرور)؛ تکراری در ثبت رد می‌شود
(function(){
  var el = document.getElementById('custAccountNo');
  if(!el || el.getAttribute('data-auto-next')!=='1') return;
  var initial = el.value;
  fetch('api/next_number.php?t=customer',{credentials:'same-origin'})
    .then(function(r){ return r.json(); })
    .then(function(j){
      if(j && j.ok && j.next){
        // فقط اگر کاربر هنوز دستی چیزی ننوشته (مقدار همان مقدار اولیه است) تازه کن
        if(el.value === initial) el.value = j.next;
        el.placeholder = j.next;
      }
    }).catch(function(){});
})();
</script>
