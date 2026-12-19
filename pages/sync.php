<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('معلومات سینک کردن') ?></b></div>
<div class="list-card">
<h5 class="list-title mb-2"><?= t('معلومات سینک کردن') ?></h5>
<div class="table-responsive"><table class="table peach-table">
<thead><tr><th><?= t('جدول') ?></th><th><?= t('تعداد ردیف') ?></th></tr></thead>
<tbody>
<?php foreach(['customers'=>t('مشتریان'),'journal_entries'=>t('ژورنال'),'sent_hawala'=>t('ارسالی'),'rec_hawala'=>t('دریافتی'),'transactions'=>t('انتقالات'),'exchanges'=>t('تبادله'),'cheques'=>t('چک'),'expenses'=>t('مصارف')] as $t=>$n){
  try{ $c=db()->query("SELECT COUNT(*) FROM $t")->fetchColumn(); }catch(Throwable $e){ $c=0; }
  echo "<tr><td><b>$n</b></td><td>$c</td></tr>";
} ?>
</tbody></table></div>
<a class="btn-search text-decoration-none d-inline-block" href="api/export_json.php"><?= t('⬇ دانلود JSON (سینک)') ?></a>
</div>
