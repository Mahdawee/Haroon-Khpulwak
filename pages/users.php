<div class="d-flex justify-content-between align-items-center mb-2"><h3><?= t('یوزرها') ?> (<?= t('فقط ادمین') ?>)</h3></div>
<div class="row">
<div class="col-md-4"><div class="card"><div class="card-body">
<h5><?= t('یوزر جدید') ?></h5>
<form method="post" action="api/save_user.php">
<div class="mb-2"><label><?= t('نام') ?></label><input name="name" class="form-control custom-bg-input" required></div>
<div class="mb-2"><label><?= t('نام کاربری') ?></label><input name="username" class="form-control custom-bg-input" required></div>
<div class="mb-2"><label><?= t('رمز') ?></label><input name="password" type="password" class="form-control custom-bg-input" required></div>
<div class="mb-2"><label><?= t('نقش') ?></label><select name="role" class="form-select custom-bg-input">
<option value="admin"><?= t('ادمین (همه‌کاره)') ?></option>
<option value="manager"><?= t('مدیر (ثبت بدون تنظیمات)') ?></option>
<option value="viewer"><?= t('بیننده (فقط خواندن)') ?></option>
</select></div>
<button class="btn btn-success w-100"><?= t('ثبت') ?></button>
</form>
</div></div></div>
<div class="col-md-8"><div class="card"><div class="card-body table-responsive">
<table class="table table-bordered datatable"><thead><tr><th>#</th><th><?= t('نام') ?></th><th><?= t('کاربری') ?></th><th><?= t('نقش') ?></th><th><?= t('عمل') ?></th></tr></thead>
<tbody>
<?php foreach(db()->query("SELECT * FROM users ORDER BY id")->fetchAll(PDO::FETCH_ASSOC) as $r){ ?>
<tr><td><?= $r['id'] ?></td><td><?= e($r['name']) ?></td><td><?= e($r['username']) ?></td>
<td><span class="badge bg-<?= $r['role']==='admin'?'danger':($r['role']==='manager'?'primary':'secondary') ?>"><?= e($r['role']) ?></span></td>
<td><?php if($r['username']!=='admin'){ ?><a class="btn btn-sm btn-danger" href="api/delete.php?t=user&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>"><?= t('حذف') ?></a><?php } ?></td></tr>
<?php } ?>
</tbody></table>
</div></div></div>
</div>
