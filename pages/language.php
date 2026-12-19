<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('زبان') ?></b></div>
<div class="list-card" style="max-width:500px">
<h5 class="list-title mb-2"><?= t('زبان سیستم') ?></h5>
<form method="post" action="api/save_setting.php">
<input type="hidden" name="k" value="language">
<select name="v" class="form-select pill-input mb-2">
<option value="fa" <?= setting('language')==='fa'?'selected':'' ?>><?= t('فارسی') ?> (دری)</option>
<option value="ps" <?= setting('language')==='ps'?'selected':'' ?>><?= t('پشتو') ?> (پښتو)</option>
<option value="en" <?= setting('language')==='en'?'selected':'' ?>><?= t('انگلیسی') ?> (English)</option>
</select>
<button class="btn-search"><?= t('ذخیره') ?></button>
</form>
</div>
