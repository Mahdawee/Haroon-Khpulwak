<div class="crumbs"><?= t('تنظیمات سیستم') ?> | <b><?= t('حساب خرج') ?></b></div>
<div class="list-card" style="max-width:500px">
<h5 class="list-title mb-2"><?= t('حساب خرج (مصارف از کدام حساب کم شود)') ?></h5>
<form method="post" action="api/save_setting.php">
<input type="hidden" name="k" value="expense_account">
<select name="v" class="form-select pill-input mb-2">
<?php $cur=setting('expense_account'); foreach(db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC) as $c){ $s=$cur===$c['id']?'selected':''; echo "<option value='{$c['id']}' $s>{$c['code']} {$c['firstname']} {$c['lastname']}</option>"; } ?>
</select>
<button class="btn-search"><?= t('ذخیره') ?></button>
</form>
</div>
