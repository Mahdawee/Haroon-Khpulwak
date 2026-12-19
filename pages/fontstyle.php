<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('تنظیم سایز فونت و رنگ') ?></b></div>
<div class="list-card" style="max-width:500px">
<h5 class="list-title mb-2"><?= t('تنظیم سایز فونت و رنگ') ?></h5>
<form method="post" action="api/save_setting.php">
<input type="hidden" name="k" value="font_size">
<div class="mb-2"><label class="fw-bold small"><?= t('سایز فونت (px)') ?></label><input name="v" type="number" value="<?= e(setting('font_size','14')) ?>" class="form-control pill-input"></div>
<button class="btn-search"><?= t('ذخیره سایز') ?></button>
</form>
<form method="post" action="api/save_setting.php" class="mt-3">
<input type="hidden" name="k" value="theme_color">
<div class="mb-2"><label class="fw-bold small"><?= t('رنگ اصلی') ?></label><input name="v" type="color" value="<?= e(setting('theme_color','#29b6f6')) ?>" class="form-control pill-input" style="height:45px"></div>
<button class="btn-search"><?= t('ذخیره رنگ') ?></button>
</form>
</div>
