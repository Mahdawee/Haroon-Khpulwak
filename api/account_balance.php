<?php
// موجودی حساب: تکی (بنام/جمع) یا کامل همه ارزها برای پاپاپ بلانس
require_once __DIR__.'/../config.php';
api_require_login();
require_once BASE_DIR.'/lib/balance.php';
header('Content-Type: application/json; charset=utf-8');
$id = $_GET['id'] ?? '';
$cur = $_GET['currency'] ?? '';
$db = db();
$debit = 0; $credit = 0;
if ($id !== '' && $cur !== '') {
  $st = $db->prepare("SELECT COALESCE(SUM(debit),0) d, COALESCE(SUM(credit),0) c FROM opening_balances WHERE customer_id=? AND currency=?");
  $st->execute([$id,$cur]); $r = $st->fetch(PDO::FETCH_ASSOC); $debit+=(float)$r['d']; $credit+=(float)$r['c'];
  // ژورنال: ساده یک‌طرفه؛ تبادل = طرف مطابق نوع ورودی روی همین حساب، طرف مقابل روی شرکت
  $jl = journal_ledger_for_account($id,$cur);
  $debit += (float)($jl[$cur]['d'] ?? 0); $credit += (float)($jl[$cur]['c'] ?? 0);
  $st = $db->prepare("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE from_account=? AND currency=?");
  $st->execute([$id,$cur]); $debit += (float)$st->fetchColumn();
  $st = $db->prepare("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE to_account=? AND currency=?");
  $st->execute([$id,$cur]); $credit += (float)$st->fetchColumn();
  // حواله‌ها روی بلانس اثر می‌گذارند (هر دو نوع ارسالی + دریافتی)
  if (function_exists('hawala_ledger_for_account')) {
    [$hd,$hc] = hawala_ledger_for_account($id,$cur);
    $debit += $hd; $credit += $hc;
  }
  // تبادله‌ها روی بلانس اثر می‌گذارند (هر ۳ نوع: فروشنده=بنام، خریدار=جمع)
  if (function_exists('exchange_ledger_for_account')) {
    [$ed,$ec] = exchange_ledger_for_account($id,$cur);
    $debit += $ed; $credit += $ec;
  }
}
$out=['ok'=>true,'debit'=>$debit,'credit'=>$credit,'balance'=>$credit-$debit];
// حالت کامل: بلانس همه ارزها + نرخ + معادل دالری
if ($id !== '' && $cur === '') {
  $st=db()->prepare("SELECT code,firstname,lastname FROM customers WHERE id=?"); $st->execute([$id]);
  $c=$st->fetch(PDO::FETCH_ASSOC);
  $out['label']=$c?($c['code'].' ('.trim($c['firstname'].' '.$c['lastname']).')'):$id;
  $nets=[];
  $acc=function($sql,$p) use(&$nets,$db){ $st=$db->prepare($sql); $st->execute($p);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){ $nets[$r['currency']]=($nets[$r['currency']]??0)+(float)$r['v']; } };
  $acc("SELECT currency,SUM(credit-debit) v FROM opening_balances WHERE customer_id=? GROUP BY currency",[$id]);
  // ژورنال با منطق «نوع ورودی»: مشتری یک طرف، حساب شرکت طرف مقابل (journal_sides_for_account)
  foreach (journal_ledger_for_account($id) as $cc=>$vv) {
    $nets[$cc] = ($nets[$cc] ?? 0) + (float)($vv['c'] ?? 0) - (float)($vv['d'] ?? 0);
  }
  $acc("SELECT currency,SUM(amount) v FROM transactions WHERE to_account=? GROUP BY currency",[$id]);
  $acc("SELECT currency,SUM(-amount) v FROM transactions WHERE from_account=? GROUP BY currency",[$id]);
  // حواله‌ها (همه ارزها): ارسالی از=بنام/به=جمع، دریافتی نماینده=بنام/اجرا شده=جمع
  try {
    $st=$db->prepare("SELECT send_currency c,SUM(-send_amount) v FROM sent_hawala WHERE from_account=? AND status!='cancelled' GROUP BY send_currency"); $st->execute([$id]);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){ $nets[$r['c']]=($nets[$r['c']]??0)+(float)$r['v']; }
    $st=$db->prepare("SELECT rec_currency c,SUM(rec_amount) v FROM sent_hawala WHERE to_account=? AND to_account!='' AND status!='cancelled' GROUP BY rec_currency"); $st->execute([$id]);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){ if(!empty($r['c'])) $nets[$r['c']]=($nets[$r['c']]??0)+(float)$r['v']; }
    $st=$db->prepare("SELECT send_currency c,SUM(-send_amount) v FROM rec_hawala WHERE from_account=? AND status!='cancelled' GROUP BY send_currency"); $st->execute([$id]);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){ $nets[$r['c']]=($nets[$r['c']]??0)+(float)$r['v']; }
    $st=$db->prepare("SELECT send_currency c,SUM(send_amount) v FROM rec_hawala WHERE to_account=? AND to_account!='' AND status='done' GROUP BY send_currency"); $st->execute([$id]);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){ $nets[$r['c']]=($nets[$r['c']]??0)+(float)$r['v']; }
    // تبادله (هر ۳ نوع) — با همان منطق «معاوضه دوطرفه» (منبع واحد: exchange_sides_for_account)
    $st=$db->prepare("SELECT * FROM exchanges WHERE purchase_account=? OR sale_account=?"); $st->execute([$id,$id]);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
      $sd = exchange_sides_for_account($r, $id);
      if ($sd['d_cur'] !== '' && $sd['d_amt'] != 0) $nets[$sd['d_cur']] = ($nets[$sd['d_cur']] ?? 0) - (float)$sd['d_amt'];
      if ($sd['c_cur'] !== '' && $sd['c_amt'] != 0) $nets[$sd['c_cur']] = ($nets[$sd['c_cur']] ?? 0) + (float)$sd['c_amt'];
    }
  } catch (Throwable $t) {}
  $rows=[];
  $totalUsd=0;
  foreach(currency_list() as $cc){
    $net=$nets[$cc['code']]??0;
    $usd=to_usd($net,(float)$cc['rate_to_usd'],$cc['formula']);
    $totalUsd+=$usd;
    // مثل سیستم اصلی: همه ارزها نمایش داده شود حتی با بلانس صفر
    $rows[]=['code'=>$cc['code'],'name'=>$cc['name_fa'],'net'=>$net,'rate'=>$cc['rate_to_usd'],'usd'=>$usd];
  }
  $out['rows']=$rows;
  $out['total_usd']=$totalUsd;
}
echo json_encode($out, JSON_UNESCAPED_UNICODE);
