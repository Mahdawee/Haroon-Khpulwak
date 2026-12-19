<div class="d-flex justify-content-between align-items-center mb-2"><h3><?= t('چک ها') ?></h3>
<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#chequeModal"><?= t('＋ چک جدید') ?></button></div>
<div class="card"><div class="card-body table-responsive">
<table class="table table-bordered datatable"><thead><tr><th>#</th><th><?= t('تاریخ') ?></th><th><?= t('چک#') ?></th><th><?= t('حساب') ?></th><th><?= t('واحد') ?></th><th><?= t('مبلغ') ?></th><th><?= t('عمل') ?></th></tr></thead>
<tbody><?php foreach(db()->query("SELECT * FROM cheques ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC) as $r){ ?>
<tr><td><?= $r['id'] ?></td><td><?= fdate($r['date']) ?></td><td><?= e($r['cheque_num']) ?></td><td><?= e(account_label($r['account_id'])) ?></td><td><?= e($r['currency']) ?></td><td><?= fa_num($r['amount']) ?></td>
<td><a class="btn btn-sm btn-danger" href="api/delete.php?t=cheque&id=<?= $r['id'] ?>" data-confirm="<?= t('حذف؟') ?>"><?= t('حذف') ?></a></td></tr>
<?php } ?></tbody></table>
</div></div>
