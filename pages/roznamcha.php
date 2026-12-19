<?php
$f_from=$_GET['from']??''; $f_to=$_GET['to']??''; $f_q=trim($_GET['q']??''); $f_cur=$_GET['currency']??'';
$where=[]; $p=[];
if($f_from!==''){ $where[]="j.date>=?"; $p[]=$f_from; }
if($f_to!==''){ $where[]="j.date<=?"; $p[]=$f_to; }
if($f_cur!==''){ $where[]="j.currency=?"; $p[]=$f_cur; }
if($f_q!==''){ $where[]="(j.description LIKE ? OR c.firstname LIKE ? OR c.lastname LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
$sql="SELECT j.*, c.firstname, c.lastname FROM journal_entries j LEFT JOIN customers c ON c.id=j.account_id".($where?" WHERE ".implode(' AND ',$where):'')." ORDER BY j.id DESC LIMIT 5000";
$st=db()->prepare($sql); $st->execute($p);
$credit=[]; $debit=[];
foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
  $r['detail_text'] = transaction_detail('journal', $r); // before projecting to company cash side
  // سطر تبادل (حساب مشتری): جمع ⇒ مبلغ برد «آمد» به بخش جمع | بنام ⇒ مبلغ رسید «رفت» به بخش بنام
  // سطر تبادل با حساب خودِ شرکت (نقد صندوق): فقط طرفِ خروج نمایش داده می‌شود (مانند قبل)
  if(($r['journal_type']??'simple')==='exchange'){
    $cc = journal_company_cash($r);
    $jType = ((string)($r['trans_type']??'debit')==='credit') ? 'credit' : 'debit';
    $isCompRow = function_exists('company_account_id') && (string)($r['account_id']??'')===(string)company_account_id();
    if($jType==='credit' && !$isCompRow){
      if($cc['in_cur']==='' || (float)$cc['in_amt']==0.0) continue;
      if($f_cur!=='' && $f_cur!==$cc['in_cur']) continue;
      $r['currency']=$cc['in_cur']; $r['amount']=$cc['in_amt']; $r['trans_type']='credit'; $r['journal_type']='simple';
      $credit[]=$r; continue;
    }
    if($cc['out_cur']==='' || (float)$cc['out_amt']==0.0) continue;
    if($f_cur!=='' && $f_cur!==$cc['out_cur']) continue;
    $r['currency']=$cc['out_cur']; $r['amount']=$cc['out_amt']; $r['trans_type']='debit'; $r['journal_type']='simple';
    $debit[]=$r; continue;
  }
  if($r['trans_type']==='credit') $credit[]=$r; else $debit[]=$r;
}
$kToday=cash_sums_by_date(today());
$kYest=cash_sums_by_date(date('Y-m-d',strtotime('-1 day')));
$me=current_user()['name']??'وحیدالله';
function kish_cells($k){ return "<td>".fa_num($k['USD']??0)."</td><td>".fa_num($k['PKR']??0)."</td><td>".fa_num($k['AFN']??0)."</td>"; }
function roz_rows($rows,$me,$cls){
  $i=0; $s=['USD'=>0,'PKR'=>0,'AFN'=>0]; $h='';
  foreach($rows as $r){ $i++;
    $time=$r['created_at']?date('h:i:s A',strtotime($r['created_at'])):'';
    $sd=journal_row_sides($r); // ساده یک‌طرفه؛ سطر تبادل از قبل به طرفِ شرکت (خروج نقد) خلاصه شده است
    foreach([['c'=>$sd['d_cur'],'a'=>$sd['d_amt']],['c'=>$sd['c_cur'],'a'=>$sd['c_amt']]] as $part){
      if($part['c']!=='' && isset($s[$part['c']])) $s[$part['c']]+=(float)$part['a'];
    }
    $u=$usd=$pkr=$afn='';
    $put=function($cur,$amt) use(&$u,&$usd,&$pkr,&$afn){
      if($cur===''||(float)$amt==0.0) return; $v=fa_num($amt);
      if($cur==='USD') $usd=($usd!==''?$usd.' / ':'').$v;
      elseif($cur==='PKR') $pkr=($pkr!==''?$pkr.' / ':'').$v;
      elseif($cur==='AFN') $afn=($afn!==''?$afn.' / ':'').$v;
      else $u=($u!==''?$u.' / ':'').$v.' '.$cur;
    };
    $put($sd['d_cur'],$sd['d_amt']); $put($sd['c_cur'],$sd['c_amt']);
    $head = $r['detail_text'] ?? transaction_detail('journal', $r);
    $h.="<tr><td>$i</td><td><b>".fdate($r['date'])."</b><br><span class='time-badge'>am $time</span></td>"
      ."<td class='tx-detail'>".e($head)."</td>"
      ."<td class='$cls'>$usd</td><td>$pkr</td><td class='".($cls==='green'?'':'red')."'>$afn</td>"
      ."<td>".e($me)."</td><td class='no-print'><a class='text-danger' href='api/delete.php?t=".($r['dt']??'journal')."&id={$r['id']}' data-confirm='".t('حذف؟')."'>🗑</a></td></tr>";
  }
  return [$h,$s,$i];
}
// ---------- حرکات موثر روی دخل هم داخل همین دو جدول جمع/بنام می‌آید ----------
// آمد => بخش جمع | رفت => بخش بنام (همان منطق cash_sums)
try {
  // ۱) تبادله نقدی: خرید=آمد، فروش=رفت
  $w=[]; $p=[];
  if($f_from!==''){ $w[]="date>=?"; $p[]=$f_from; }
  if($f_to!==''){ $w[]="date<=?"; $p[]=$f_to; }
  if($f_cur!==''){ $w[]="(purchase_currency=? OR sale_currency=?)"; $p[]=$f_cur; $p[]=$f_cur; }
  if($f_q!==''){ $w[]="description LIKE ?"; $p[]='%'.$f_q.'%'; }
  $st=db()->prepare("SELECT * FROM exchanges WHERE ex_type='cash_exchange'".($w?" AND ".implode(' AND ',$w):'')." ORDER BY date,id"); $st->execute($p);
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    if($f_cur===''||$r['purchase_currency']===$f_cur)
      $credit[]=['trans_type'=>'credit','firstname'=>'','lastname'=>'','description'=>"تبادله خرید (نقد) ".account_label($r['purchase_account'])." ".($r['description']??''),'currency'=>$r['purchase_currency'],'amount'=>$r['purchase_amount'],'date'=>$r['date'],'created_at'=>$r['created_at'],'id'=>$r['id'],'dt'=>'exchange','detail_text'=>transaction_detail('exchange', $r)];
    if($f_cur===''||$r['sale_currency']===$f_cur)
      $debit[]=['trans_type'=>'debit','firstname'=>'','lastname'=>'','description'=>"تبادله فروش (نقد) ".account_label($r['sale_account'])." ".($r['description']??''),'currency'=>$r['sale_currency'],'amount'=>$r['sale_amount'],'date'=>$r['date'],'created_at'=>$r['created_at'],'id'=>$r['id'],'dt'=>'exchange','detail_text'=>transaction_detail('exchange', $r)];
  }
} catch (Throwable $t) {}
try {
  // ۲) حواله ارسالی نقد (لغونشده) = آمد
  $w=["sent_type='sent_hawala_cash'","status!='cancelled'"]; $p=[];
  if($f_from!==''){ $w[]="date>=?"; $p[]=$f_from; }
  if($f_to!==''){ $w[]="date<=?"; $p[]=$f_to; }
  if($f_cur!==''){ $w[]="send_currency=?"; $p[]=$f_cur; }
  if($f_q!==''){ $w[]="(sender LIKE ? OR receiver LIKE ? OR hawala_num LIKE ? OR description LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
  $st=db()->prepare("SELECT * FROM sent_hawala WHERE ".implode(' AND ',$w)." ORDER BY date,id"); $st->execute($p);
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    $credit[]=['trans_type'=>'credit','firstname'=>$r['sender'],'lastname'=>'→'.$r['receiver'],'description'=>"حواله ارسالی نقد #{$r['hawala_num']} ".($r['description']??''),'currency'=>$r['send_currency'],'amount'=>$r['send_amount'],'date'=>$r['date'],'created_at'=>$r['created_at'],'id'=>$r['id'],'dt'=>'sent','detail_text'=>transaction_detail('sent', $r)];
  }
} catch (Throwable $t) {}
try {
  // ۳) حواله دریافتی نقدِ اجراشده به شرکت = رفت
  $compRow=db()->query("SELECT id FROM customers WHERE code='1' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
  $comp=$compRow?$compRow['id']:'';
  $w=["rec_type='rec_hawala_without_account'","status='done'","to_account=?","to_account!=''"]; $p=[$comp];
  if($f_from!==''){ $w[]="COALESCE(NULLIF(execution_date,''),date)>=?"; $p[]=$f_from; }
  if($f_to!==''){ $w[]="COALESCE(NULLIF(execution_date,''),date)<=?"; $p[]=$f_to; }
  if($f_cur!==''){ $w[]="send_currency=?"; $p[]=$f_cur; }
  if($f_q!==''){ $w[]="(sender LIKE ? OR receiver LIKE ? OR hawala_num LIKE ? OR description LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
  $st=db()->prepare("SELECT * FROM rec_hawala WHERE ".implode(' AND ',$w)." ORDER BY date,id"); $st->execute($p);
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    $debit[]=['trans_type'=>'debit','firstname'=>$r['sender'],'lastname'=>'→'.$r['receiver'],'description'=>"حواله دریافتی نقد اجرا #{$r['hawala_num']} ".($r['description']??''),'currency'=>$r['send_currency'],'amount'=>$r['send_amount'],'date'=>rec_effective_execution_date($r),'created_at'=>($r['executed_at']?:$r['created_at']),'id'=>$r['id'],'dt'=>'rec','detail_text'=>transaction_detail('rec', $r)];
  }
} catch (Throwable $t) {}
try {
  // ۴) مصارف = رفت
  $w=[]; $p=[];
  if($f_from!==''){ $w[]="date>=?"; $p[]=$f_from; }
  if($f_to!==''){ $w[]="date<=?"; $p[]=$f_to; }
  if($f_cur!==''){ $w[]="(currency1=? OR currency2=?)"; $p[]=$f_cur; $p[]=$f_cur; }
  if($f_q!==''){ $w[]="(title LIKE ? OR category LIKE ? OR description LIKE ?)"; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; $p[]='%'.$f_q.'%'; }
  $st=db()->prepare("SELECT * FROM expenses".($w?" WHERE ".implode(' AND ',$w):'')." ORDER BY date,id"); $st->execute($p);
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    if(($f_cur===''||$r['currency1']===$f_cur) && (float)($r['amount1']??0))
      $debit[]=['trans_type'=>'debit','firstname'=>'','lastname'=>'','description'=>"مصرف: {$r['title']} ({$r['category']}) ".($r['description']??''),'currency'=>$r['currency1'],'amount'=>$r['amount1'],'date'=>$r['date'],'created_at'=>$r['created_at'],'id'=>$r['id'],'dt'=>'expense','detail_text'=>transaction_detail('expense', $r)];
    if(($f_cur===''||$r['currency2']===$f_cur) && (float)($r['amount2']??0))
      $debit[]=['trans_type'=>'debit','firstname'=>'','lastname'=>'','description'=>"مصرف: {$r['title']} ({$r['category']}) ".($r['description']??''),'currency'=>$r['currency2'],'amount'=>$r['amount2'],'date'=>$r['date'],'created_at'=>$r['created_at'],'id'=>$r['id'],'dt'=>'expense','detail_text'=>transaction_detail('expense', $r)];
  }
} catch (Throwable $t) {}
$byDateDesc=function($a,$b){ $c=strcmp((string)($b['date']??''),(string)($a['date']??'')); return $c!==0?$c:((int)$b['id']-(int)$a['id']); };
usort($credit,$byDateDesc); usort($debit,$byDateDesc);
[$hC,$sC,$nC]=roz_rows($credit,$me,'green');
[$hD,$sD,$nD]=roz_rows($debit,$me,'red');
?>
<div class="filter-card mb-2 no-print"><form class="row g-2" method="get">
<input type="hidden" name="page" value="<?= e($page) ?>">
<div class="col-md-2"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('تا تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('ارز') ?></label><select name="currency" class="form-select pill-input"><option value=""><?= t('همه') ?></option>
<?php foreach(currency_list() as $c){ $s=$f_cur===$c['code']?'selected':''; echo "<option value='{$c['code']}' $s>{$c['name_fa']}</option>"; } ?>
</select></div>
<div class="col-md-4"><label><?= t('شرح / نام صراف') ?></label><input name="q" value="<?= e($f_q) ?>" class="form-control pill-input" placeholder="<?= t('جستجو...') ?>"></div>
<div class="col-md-2 d-flex align-items-end gap-2"><button class="btn-search"><?= t('جستجو') ?></button><a href="?page=<?= e($page) ?>" class="btn-clear text-decoration-none"><?= t('پاک') ?></a></div>
</form></div>

<div class="list-card mb-2">
<div class="table-responsive">
<table class="table table-bordered mb-1"><thead><tr class="kish-purple"><th><?= t('واحد پول') ?></th><th><?= t('دالر') ?></th><th><?= t('کلدار') ?></th><th><?= t('افغانی') ?></th></tr></thead>
<tbody>
<tr class="kish-bar kish-purple"><td><?= t('موجودی کیش امروز') ?></td><?= kish_cells($kToday) ?></tr>
<tr class="kish-bar kish-red"><td><?= t('موجودی کیش دیروز') ?></td><?= kish_cells($kYest) ?></tr>
</tbody></table>
</div>
<div class="kish-bar kish-blue">000</div>
</div>

<div class="row g-2">
<div class="col-lg-6"><div class="list-card">
<div class="roznamcha-title"><?= t('بخش جمع') ?></div>
<div class="table-responsive"><table class="table roznamcha-table sticky-act">
<thead><tr><th>#</th><th><?= t('تاریخ') ?></th><th><?= t('تفصیلات') ?></th><th><?= t('دالر') ?></th><th><?= t('کلدار') ?></th><th><?= t('افغانی') ?></th><th><?= t('توسط') ?></th><th class="no-print"><?= t('حذف') ?></th></tr></thead>
<tbody><?= $hC ?></tbody>
<tfoot><tr class="totals-row"><td colspan="3" class="green"><?= t('جمله') ?> (<?= $nC ?>)</td><td class="green"><?= fa_num($sC['USD']) ?></td><td><?= fa_num($sC['PKR']) ?></td><td><?= fa_num($sC['AFN']) ?></td><td colspan="2"></td></tr></tfoot>
</table></div>
</div></div>
<div class="col-lg-6"><div class="list-card">
<div class="roznamcha-title"><?= t('بخش بنام') ?></div>
<div class="table-responsive"><table class="table roznamcha-table sticky-act">
<thead><tr><th>#</th><th><?= t('تاریخ') ?></th><th><?= t('تفصیلات') ?></th><th><?= t('دالر') ?></th><th><?= t('کلدار') ?></th><th><?= t('افغانی') ?></th><th><?= t('توسط') ?></th><th class="no-print"><?= t('حذف') ?></th></tr></thead>
<tbody><?= $hD ?></tbody>
<tfoot><tr class="totals-row"><td colspan="3" class="red"><?= t('جمله') ?> (<?= $nD ?>)</td><td><?= fa_num($sD['USD']) ?></td><td><?= fa_num($sD['PKR']) ?></td><td class="red"><?= fa_num($sD['AFN']) ?></td><td colspan="2"></td></tr></tfoot>
</table></div>
</div></div>
</div>
