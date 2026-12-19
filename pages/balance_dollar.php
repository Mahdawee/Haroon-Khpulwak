<div class="crumbs"><?= t('تراز نامه') ?> | <b><?= t('موجودی بر اساس ارز ‌محور') ?></b></div>
<div class="list-card"><h3 class="list-title mb-2"><?= t('موجودی بر اساس ارز ‌محور') ?></h3>
<div class="table-responsive"><table class="table peach-table datatable">
<thead><tr><th><?= t('ارز') ?></th><th><?= t('نرخ') ?></th><th><?= t('بنام (قرض)') ?></th><th><?= t('جمع (طلب)') ?></th><th><?= t('بلانس') ?></th><th><?= t('معادل ارز ‌محور') ?></th></tr></thead>
<tbody>
<?php $L=ledger_sums(); $t=0; foreach(currency_list() as $c){ $d=$L[$c['code']]['debit']; $cr=$L[$c['code']]['credit']; $b=$cr-$d; $u=to_usd($b,(float)$c['rate_to_usd'],$c['formula']); $t+=$u; ?>
<tr><td><b><?= e($c['name_fa']) ?></b></td><td><?= e($c['rate_to_usd']) ?> (<?= $c['formula']==='multiply'?'*':'/' ?>)</td>
<td class="amt red"><?= fa_num($d) ?></td><td class="amt green"><?= fa_num($cr) ?></td><td class="amt"><?= fa_num($b) ?></td><td class="amt"><b><?= fa_num($u) ?></b></td></tr>
<?php } ?>
</tbody>
<tfoot><tr class="totals-row"><td colspan="5"><?= t('مجموع معادل ارز ‌محور') ?></td><td><?= fa_num($t) ?></td></tr></tfoot>
</table></div></div>
