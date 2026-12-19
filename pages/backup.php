<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('ایمپورت/ایکسپورت بکپ') ?></b></div>
<div class="row">
<div class="col-md-6"><div class="list-card">
<h5 class="list-title mb-2"><?= t('دانلود بکپ') ?></h5>
<p class="text-muted small"><?= t('فایل کامل دیتابیس دانلود می‌شود.') ?></p>
<a class="btn-search text-decoration-none d-inline-block" href="api/backup.php"><?= t('دانلود بکپ') ?></a>
<a class="btn-clear text-decoration-none d-inline-block" href="api/export_json.php"><?= t('⬇ دانلود JSON (سینک)') ?></a>
<h5 class="list-title mt-4 mb-2"><?= t('بکپ‌های قبلی') ?></h5>
<ul><?php foreach(glob(BASE_DIR.'/data/backups/*.db')?:[] as $f){ echo '<li>'.e(basename($f)).' ('.round(filesize($f)/1024).' KB)</li>'; } ?></ul>
</div></div>
<div class="col-md-6"><div class="list-card">
<h5 class="list-title mb-2"><?= t('بازگردانی بکپ') ?></h5>
<p class="text-danger small">⚠️ <?= t('دیتای فعلی اول کاپی گرفته می‌شود، بعد جایگزین می‌گردد.') ?></p>
<form method="post" action="api/restore.php" enctype="multipart/form-data">
<input type="file" name="backup" accept=".db" class="form-control pill-input mb-2" required>
<button class="btn-search w-100" data-confirm="<?= t('مطمئن هستید؟ دیتای فعلی جایگزین می‌شود') ?>"><?= t('بازگردانی') ?></button>
</form>
<h5 class="list-title mt-4 mb-2 text-danger"><?= t('صفر کردن دیتا') ?></h5>
<p class="text-danger small">⚠️ <?= t('همه معاملات، حواله‌ها، مشتریان و فعالیت‌ها حذف می‌شود (کاربرها، اسعار و تنظیمات می‌ماند). قبلش بکپ خودکار گرفته می‌شود.') ?></p>
<form method="post" action="api/reset_data.php">
<input type="hidden" name="confirm" value="RESET">
<button class="btn btn-danger rounded-pill w-100" data-confirm="<?= t('مطمئن هستید؟ همه دیتا صفر می‌شود (قابل بازگشت نیست)') ?>"><?= t('صفر کردن دیتا') ?></button>
</form>
</div></div>
</div>
