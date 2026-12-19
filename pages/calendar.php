<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('تقویم') ?></b></div>
<div class="list-card mb-3" style="max-width:720px">
<h5 class="list-title mb-2"><?= t('تقویم سیستم') ?></h5>
<p class="small text-muted"><?= t('تاریخ امروز در هر سه تقویم') ?>:</p>
<div class="row g-2 mb-3 text-center">
<?php
$today = date('Y-m-d');
[$jy,$jm,$jd] = g2j((int)date('Y'),(int)date('m'),(int)date('d'));
[$hy,$hm,$hd] = g2h((int)date('Y'),(int)date('m'),(int)date('d'));
$sm = shamsi_months(); $hmn = hijri_months();
$cards = [
  'shamsi' => [t('هجری شمسی'), "$jd {$sm[$jm]} $jy"],
  'qamari' => [t('هجری قمری'), "$hd {$hmn[$hm]} $hy"],
  'miladi' => [t('میلادی'), date('d F Y')],
];
foreach ($cards as $k => [$label, $val]) {
  $active = sys_calendar() === $k;
  echo '<div class="col-md-4"><div class="card '.($active?'border-success':'').'" style="'.($active?'border-width:2px':'').'"><div class="card-body">'
    .'<div class="fw-bold">'.$label.'</div><div class="fs-5 fw-bold">'.e($val).'</div>'
    .($active?'<span class="badge bg-success">✓ '.t('امروز').'</span>':'').'</div></div></div>';
}
?>
</div>
<?php if(is_admin()){ ?>
<form method="post" action="api/save_setting.php" class="row g-2">
<input type="hidden" name="k" value="calendar">
<div class="col-md-8"><select name="v" class="form-select pill-input">
<option value="shamsi" <?= sys_calendar()==='shamsi'?'selected':'' ?>><?= t('هجری شمسی') ?></option>
<option value="qamari" <?= sys_calendar()==='qamari'?'selected':'' ?>><?= t('هجری قمری') ?></option>
<option value="miladi" <?= sys_calendar()==='miladi'?'selected':'' ?>><?= t('میلادی') ?></option>
</select></div>
<div class="col-md-4"><button class="btn-search w-100"><?= t('ذخیره تقویم') ?></button></div>
</form>
<?php } else { echo '<div class="alert alert-info">'.t('فقط ادمین می‌تواند تنظیمات را تغییر دهد.').'</div>'; } ?>
</div>
<div class="list-card mb-3" style="max-width:720px">
<h5 class="list-title mb-2"><?= t('ناحیهٔ زمانی (Time Zone)') ?></h5>
<p class="small text-muted mb-2"><?= t('همهٔ معاملات، ساعت‌های روزنامه و تاریخِ ثبت ردیف‌های جدید نظر به ناحیهٔ انتخاب‌شده اعمال می‌شود.') ?></p>
<?php
// منبع واحد ناحیهٔ جاری: app_tz() (نبود/نادرست ⇒ UTC)
$tzCur = app_tz();
$tzZones = [
  'Asia/Kabul'   => t('کابل، افغانستان'),
  'Asia/Tehran'  => t('تهران، ایران'),
  'Asia/Karachi' => t('کراچی، پاکستان'),
  'Asia/Dubai'   => t('دوبی، امارات'),
  'Asia/Istanbul'=> t('استانبول، ترکیه'),
  'Asia/Riyadh'  => t('ریاض، عربستان'),
  'Asia/Jakarta' => t('جاکارتا، اندونزی'),
  'Europe/London'=> t('لندن، برتانیا'),
  'Europe/Berlin'=> t('برلین، جرمنی'),
  'America/New_York' => t('نیویارک، امریکا'),
  'UTC'          => 'UTC ('.t('زمان جهانی').')',
];
if (!isset($tzZones[$tzCur])) $tzZones = [$tzCur => $tzCur] + $tzZones; // ناحیهٔ ذخیره‌شدهٔ خارج از لیست هم دیده شود
$tzNow = new DateTimeImmutable('now', new DateTimeZone($tzCur));
$tzOff = $tzNow->format('P'); // مثل +04:30
?>
<div class="alert alert-light border mb-3 d-flex justify-content-between flex-wrap gap-2">
  <span><?= t('هنو ناحیهٔ فعلی:') ?> <b><?= e($tzCur) ?></b> (<?= e($tzOff) ?>)</span>
  <span><?= t('وقت جاری در همان ناحیه:') ?> <b><?= e($tzNow->format('H:i — Y-m-d')) ?></b></span>
</div>
<?php if(is_admin()){ ?>
<form method="post" action="api/save_setting.php" class="row g-2">
<input type="hidden" name="k" value="time_zone">
<div class="col-md-8"><select name="v" class="form-select pill-input">
<?php foreach ($tzZones as $code => $label) {
  echo '<option value="'.e($code).'"'.($tzCur===$code?' selected':'').'>'.e($label).'</option>';
} ?>
</select></div>
<div class="col-md-4"><button class="btn-search w-100"><?= t('ذخیره ناحیهٔ زمانی') ?></button></div>
</form>
<?php } else { echo '<div class="alert alert-info">'.t('فقط ادمین می‌تواند تنظیمات را تغییر دهد.').'</div>'; } ?>
</div>
<div class="list-card">
<div id="cal"></div>
<script src="assets/vendor/js/fullcalendar.global.min.js"></script>
<script>document.addEventListener('DOMContentLoaded',()=>{new FullCalendar.Calendar(document.getElementById('cal'),{initialView:'dayGridMonth',locale:'<?= app_lang()==='en'?'en':'fa' ?>',direction:'<?= app_dir() ?>',events:'api/calendar_events.php',height:600}).render();});</script>
</div>
