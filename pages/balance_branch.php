<div class="crumbs"><?= t('تراز نامه') ?> | <b><?= t('ترازنامه نمایندگی ها') ?></b></div>
<div class="list-card"><h3 class="list-title mb-2"><?= t('ترازنامه نمایندگی ها') ?> (<?= t('نمایندگی / نوع') ?>)</h3>
<div class="table-responsive"><table class="table peach-table datatable">
<thead><tr><th><?= t('نمایندگی / نوع') ?></th><th><?= t('ارز') ?></th><th><?= t('بنام') ?></th><th><?= t('جمع') ?></th><th><?= t('بلانس') ?></th><th><?= t('معادل ارز ‌محور') ?></th></tr></thead>
<tbody>
<?php
$types=customer_types();
foreach($types as $tp=>$tn){
  foreach(currency_list() as $c){
    $d=0; $cr=0;
    // ژورنال (تبادل: طرف مطابق نوع ورودی روی مشتری؛ طرف مقابل روی شرکت)
    $jq=db()->prepare("SELECT j.* FROM journal_entries j JOIN customers cu ON cu.id=j.account_id WHERE cu.ctype=?");
    $jq->execute([$tp]);
    foreach($jq->fetchAll(PDO::FETCH_ASSOC) as $jr){
      $sd=journal_sides_for_account($jr, (string)$jr['account_id']); // تبادل: فقط طرف همان مشتری
      if($sd['d_cur']===$c['code']) $d+=(float)$sd['d_amt'];
      if($sd['c_cur']===$c['code']) $cr+=(float)$sd['c_amt'];
    }
    $st2=db()->prepare("SELECT COALESCE(SUM(o.debit),0) d, COALESCE(SUM(o.credit),0) cr FROM opening_balances o JOIN customers cu ON cu.id=o.customer_id WHERE cu.ctype=? AND o.currency=?");
    $st2->execute([$tp,$c['code']]); $r2=$st2->fetch(PDO::FETCH_ASSOC); $d+=(float)$r2['d']; $cr+=(float)$r2['cr'];
    $st3=db()->prepare("SELECT COALESCE(SUM(CASE WHEN t.from_account=cu.id THEN t.amount ELSE 0 END),0) d, COALESCE(SUM(CASE WHEN t.to_account=cu.id THEN t.amount ELSE 0 END),0) cr FROM transactions t JOIN customers cu ON (cu.id=t.from_account OR cu.id=t.to_account) WHERE cu.ctype=? AND t.currency=?");
    try { $st3->execute([$tp,$c['code']]); $r3=$st3->fetch(PDO::FETCH_ASSOC); $d+=(float)$r3['d']; $cr+=(float)$r3['cr']; } catch (Throwable $t) {}
    // حواله‌ها: ارسالی (از=بنام/به=جمع) + دریافتی (نماینده=بنام/اجرا=جمع)
    try {
      $q=db()->prepare("SELECT COALESCE(SUM(s.send_amount),0) d FROM sent_hawala s JOIN customers cu ON cu.id=s.from_account WHERE cu.ctype=? AND s.send_currency=? AND s.status!='cancelled'");
      $q->execute([$tp,$c['code']]); $d+=(float)$q->fetchColumn();
      $q=db()->prepare("SELECT COALESCE(SUM(s.rec_amount),0) cr FROM sent_hawala s JOIN customers cu ON cu.id=s.to_account WHERE cu.ctype=? AND s.rec_currency=? AND s.status!='cancelled' AND s.to_account!=''");
      $q->execute([$tp,$c['code']]); $cr+=(float)$q->fetchColumn();
      $q=db()->prepare("SELECT COALESCE(SUM(s.send_amount),0) d FROM rec_hawala s JOIN customers cu ON cu.id=s.from_account WHERE cu.ctype=? AND s.send_currency=? AND s.status!='cancelled'");
      $q->execute([$tp,$c['code']]); $d+=(float)$q->fetchColumn();
      $q=db()->prepare("SELECT COALESCE(SUM(s.send_amount),0) cr FROM rec_hawala s JOIN customers cu ON cu.id=s.to_account WHERE cu.ctype=? AND s.send_currency=? AND s.status='done' AND s.to_account!=''");
      $q->execute([$tp,$c['code']]); $cr+=(float)$q->fetchColumn();
    } catch (Throwable $t) {}
    if(!$d&&!$cr) continue;
    $u=to_usd($cr-$d,(float)$c['rate_to_usd'],$c['formula']);
?>
<tr><td><b><?= e($tn) ?></b></td><td><?= e($c['name_fa']) ?></td>
<td class="amt red"><?= fa_num($d) ?></td><td class="amt green"><?= fa_num($cr) ?></td>
<td class="amt"><?= fa_num($cr-$d) ?></td><td class="amt"><b><?= fa_num($u) ?></b></td></tr>
<?php }} ?>
</tbody></table></div></div>
