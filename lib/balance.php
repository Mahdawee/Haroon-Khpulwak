<?php
// balance helpers
require_once __DIR__.'/transaction_details.php';
function currency_list(): array {
  // ترتیب نمایش طبق sort_order صفحه اسعار (دالر بالا و...)
  static $cache = null;
  if ($cache !== null) return $cache;
  try {
    $cols = db()->query("PRAGMA table_info(currencies)")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $c) if ($c['name'] === 'sort_order') {
      $cache = db()->query("SELECT * FROM currencies ORDER BY sort_order, code")->fetchAll(PDO::FETCH_ASSOC);
      return $cache;
    }
  } catch (Throwable $t) {}
  $cache = db()->query("SELECT * FROM currencies ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
  return $cache;
}
function account_label($id): string {
  if ($id === null || $id === '') return '-';
  $id = (string)$id;
  static $map = []; // کش هر ریکوئست: جلوگیری از هزاران کوئری در لیست‌های سنگین
  if (array_key_exists($id, $map)) return $map[$id];
  $st=db()->prepare("SELECT code,firstname,lastname FROM customers WHERE id=?");
  $st->execute([$id]);
  $r=$st->fetch(PDO::FETCH_ASSOC);
  $map[$id] = $r ? ($r['code'].' ('.$r['firstname'].' '.$r['lastname'].')') : $id;
  return $map[$id];
}
// ---- منطق حواله‌ها (طبق تعریف کاربر) ----
// حواله ارسالی:
//   نقد (sent_hawala_cash): از=فقط شرکت، پول نقد به صرافی آمده => روی دخل/کیش اثر + بنام/جمع روی بلانس
//   حساب (sent_hawala_account): از=همه مشتریان، مشتری قرضدار => فقط بلانس، بدون دخل/کیش
// حواله دریافتی (پیش‌فرض نقده):
//   ثبت => pending + نماینده (از حساب) بنام/قرضدار (بدون اثر روی کیش)
//   اجرا (done): نقد + پاس به شرکت => پول نقد از دخل خارج می‌شود (کیش کم/منفی)؛ حساب (ازحساب) => بدون دخل/کیش
//   پاس به حساب دیگر => جمع به همان حساب، بدون دخل/کیش + نوعیت به ازحساب تغییر می‌کند
function hawala_ledger_for_account(string $id, string $cur=''): array {
  // برمی‌گرداند [debit, credit] برای یک حساب از حواله‌ها (لغوشده‌ها حساب نمی‌شود)
  $db=db(); $d=0; $c=0;
  if ($id==='') return [$d,$c];
  // ارسالی: از=بنام (send)، به=جمع (rec)
  try {
    $sql="SELECT from_account,to_account,send_currency,send_amount,rec_currency,rec_amount FROM sent_hawala WHERE status!='cancelled' AND (from_account=? OR to_account=?)";
    $p=[$id,$id];
    if($cur!==''){ /* ارزها متفاوت‌اند؛ در کوئری فیلتر نمی‌کنیم، در حلقه چک می‌کنیم */ }
    $st=$db->prepare($sql); $st->execute($p);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
      if(($r['from_account']??'')===$id && ($cur===''||($r['send_currency']??'')===$cur)) $d+=(float)($r['send_amount']??0);
      if(($r['to_account']??'')===$id && ($r['to_account']??'')!=='' && ($cur===''||($r['rec_currency']??'')===$cur)) $c+=(float)($r['rec_amount']??0);
    }
  } catch (Throwable $t) {}
  // دریافتی: از (نمایندگی)=بنام همیشه (pending و done)؛ به=جمع فقط وقتی done (اجرا/پاس شده)
  try {
    $sql="SELECT from_account,to_account,send_currency,send_amount,status FROM rec_hawala WHERE status!='cancelled' AND (from_account=? OR to_account=?)";
    $st=$db->prepare($sql); $st->execute([$id,$id]);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
      if(($r['from_account']??'')===$id && ($cur===''||($r['send_currency']??'')===$cur)) $d+=(float)($r['send_amount']??0);
      if(($r['status']??'')==='done' && ($r['to_account']??'')===$id && ($r['to_account']??'')!=='' && ($cur===''||($r['send_currency']??'')===$cur)) $c+=(float)($r['send_amount']??0);
    }
  } catch (Throwable $t) {}
  return [$d,$c];
}
// ---- منطق تبادله ----
// خریدار (purchase_account) ارز خرید را دریافت می‌کند => جمع/credit
// فروشنده (sale_account) ارز فروش را می‌دهد => بنام/debit
// نقد (cash_exchange): حساب‌ها شرکت + اثر روی دخل/کیش
// ازحساب (account_exchange): حساب‌های مشتری، بدون دخل — فقط بلانس
// مشتری‌به‌مشتری (client_to_client): دو حساب غیرشرکت، بدون دخل — فقط بلانس
/**
 * ★ منطق «تبادله ازحساب / مشتری‌به‌مشتری» — منبع واحد برای بیلانس/استیتمنت/ترازنامه:
 *   • نقده (cash_exchange): خرید روی حساب خریدار «جمع» ، فروش روی حساب فروشنده «بنام»
 *     (هر دو حسابِ شرکت است → شرکت: +ارزخرید / −ارزفروش)
 *   • ازحساب / مشتری‌به‌مشتری: معاوضه کامل دوطرفه —
 *       سمت خرید:  ارز خرید «جمع» + ارز فروش «بنام»
 *       سمت فروش:  ارز خرید «بنام» + ارز فروش «جمع»
 *     مثال (خرید ۱۰۰ دالر به نرخ ۶۴ از حساب مشتری، فروش ۶۴۰۰ افغانی):
 *       مشتری: بنام ۱۰۰ USD و جمع ۶۴۰۰ AFN | شرکت: جمع ۱۰۰ USD و بنام ۶۴۰۰ AFN
 * برمی‌گرداند: ['d_cur','d_amt','c_cur','c_amt'] (بنام/جمع همین حساب در این ردیف)
 */
function exchange_sides_for_account(array $r, string $accId): array {
  $none = ['d_cur'=>'', 'd_amt'=>0.0, 'c_cur'=>'', 'c_amt'=>0.0];
  if ($accId === '') return $none;
  $t  = (string)($r['ex_type'] ?? 'cash_exchange');
  $pc = (string)($r['purchase_currency'] ?? ''); $pa = (float)($r['purchase_amount'] ?? 0);
  $sc = (string)($r['sale_currency'] ?? '');     $sa = (float)($r['sale_amount'] ?? 0);
  $pacc = (string)($r['purchase_account'] ?? ''); $sacc = (string)($r['sale_account'] ?? '');
  $isP = ($pacc !== '' && $pacc === $accId);
  $isS = ($sacc !== '' && $sacc === $accId);
  if (!$isP && !$isS) return $none;
  if ($t === 'cash_exchange' || $pacc === $sacc) {
    // نقده (یا هر دو سمت یک حساب): هر طرف فقط همان یک قید
    $out = $none;
    if ($isP && $pc !== '' && $pa != 0) { $out['c_cur'] = $pc; $out['c_amt'] = $pa; }
    if ($isS && $sc !== '' && $sa != 0) { $out['d_cur'] = $sc; $out['d_amt'] = $sa; }
    return $out;
  }
  // ازحساب / مشتری‌به‌مشتری: هر سمت، هر دو قید معاوضه
  $out = $none;
  if ($isP && !$isS) {
    if ($pc !== '' && $pa != 0) { $out['c_cur'] = $pc; $out['c_amt'] = $pa; }
    if ($sc !== '' && $sa != 0) { $out['d_cur'] = $sc; $out['d_amt'] = $sa; }
  } elseif ($isS && !$isP) {
    if ($pc !== '' && $pa != 0) { $out['d_cur'] = $pc; $out['d_amt'] = $pa; }
    if ($sc !== '' && $sa != 0) { $out['c_cur'] = $sc; $out['c_amt'] = $sa; }
  }
  return $out;
}

/**
 * قیدهای یک ردیف تبادله در سطح کل سیستم (مجموع هر دو حساب) —
 * برای ledger_sums و گزارش‌های سراسری تا با جمع حساب‌ها جور بمانند.
 * برمی‌گرداند لیست ['cur','d','c'].
 */
function exchange_system_legs(array $r): array {
  $t  = (string)($r['ex_type'] ?? 'cash_exchange');
  $pc = (string)($r['purchase_currency'] ?? ''); $pa = (float)($r['purchase_amount'] ?? 0);
  $sc = (string)($r['sale_currency'] ?? '');     $sa = (float)($r['sale_amount'] ?? 0);
  $pacc = (string)($r['purchase_account'] ?? ''); $sacc = (string)($r['sale_account'] ?? '');
  $legs = [];
  if ($t === 'cash_exchange' || $pacc === $sacc) {
    if ($pacc !== '' && $pc !== '' && $pa != 0) $legs[] = ['cur'=>$pc, 'd'=>0.0, 'c'=>$pa];
    if ($sacc !== '' && $sc !== '' && $sa != 0) $legs[] = ['cur'=>$sc, 'd'=>$sa,  'c'=>0.0];
    return $legs;
  }
  if ($pacc !== '') {
    if ($pc !== '' && $pa != 0) $legs[] = ['cur'=>$pc, 'd'=>0.0, 'c'=>$pa];
    if ($sc !== '' && $sa != 0) $legs[] = ['cur'=>$sc, 'd'=>$sa,  'c'=>0.0];
  }
  if ($sacc !== '') {
    if ($pc !== '' && $pa != 0) $legs[] = ['cur'=>$pc, 'd'=>$pa,  'c'=>0.0];
    if ($sc !== '' && $sa != 0) $legs[] = ['cur'=>$sc, 'd'=>0.0,  'c'=>$sa];
  }
  return $legs;
}

function exchange_ledger_for_account(string $id, string $cur=''): array {
  $db=db(); $d=0; $c=0;
  if ($id==='') return [$d,$c];
  try {
    $st=$db->prepare("SELECT * FROM exchanges WHERE (purchase_account=? OR sale_account=?)");
    $st->execute([$id,$id]);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
      $sd = exchange_sides_for_account($r, $id);
      if ($sd['d_cur'] !== '' && $sd['d_amt'] != 0 && ($cur==='' || $sd['d_cur']===$cur)) $d += $sd['d_amt'];
      if ($sd['c_cur'] !== '' && $sd['c_amt'] != 0 && ($cur==='' || $sd['c_cur']===$cur)) $c += $sd['c_amt'];
    }
  } catch (Throwable $t) {}
  return [$d,$c];
}
/**
 * یک ردیف روزنامچه را به دو طرفش تبدیل می‌کند (عیناً مثل mastersoft):
 *   ساده  → برد (debit) = بنام | رسید (credit) = جمع
 *   تبادل → ارز برد/مبلغ برد = بنام ، ارز رسید/مبلغ رسید = جمع  (هر دو طرف در یک قید)
 */
/** علامت‌های ژورنال (مشکوک/کمیشن): هم '1' و هم 'yes' را می‌پذیرد */
function jflag($v): bool {
  if (is_bool($v)) return $v;
  return in_array(strtolower(trim((string)$v)), ['1','yes','true','on'], true);
}

function journal_row_sides(array $r): array {
  $jt = (string)($r['journal_type'] ?? 'simple');
  if ($jt === 'exchange') {
    return [
      'd_cur' => (string)($r['paid_currency'] ?? ''),   'd_amt' => (float)($r['paid_amount'] ?? 0),
      'c_cur' => (string)($r['recieved_currency'] ?? ''), 'c_amt' => (float)($r['recieved_amount'] ?? 0),
      'rate'  => (float)($r['rate'] ?? 0), 'type' => (string)($r['trans_type'] ?? 'debit'),
    ];
  }
  $cur = (string)($r['currency'] ?? ''); $amt = (float)($r['amount'] ?? 0);
  if (($r['trans_type'] ?? '') === 'credit') {
    return ['d_cur'=>'', 'd_amt'=>0.0, 'c_cur'=>$cur, 'c_amt'=>$amt, 'rate'=>0.0, 'type'=>'credit'];
  }
  return ['d_cur'=>$cur, 'd_amt'=>$amt, 'c_cur'=>'', 'c_amt'=>0.0, 'rate'=>0.0, 'type'=>'debit'];
}

/** حساب شرکت (برای طرف مقابل ژورنال تبادل) */
function journal_company_id(): string {
  return function_exists('company_account_id') ? (string)company_account_id() : '';
}

/**
 * ★ منطق «نوع ورودی» در ژورنال (تبادل) — یک منبع واحد برای استیتمنت/بیلانس/ترازنامه:
 *   • ساده: فقط همان یک طرف روی حساب انتخابی.
 *   • تبادل با حساب مشتری:
 *       جمع  → مبلغ رسید (ارز رسید) روی حساب مشتری «جمع» می‌شود
 *              و مبلغ برد (ارز برد) روی حساب شرکت «بنام» (از شرکت کاسته می‌شود)
 *       بنام → مبلغ برد (ارز برد) از حساب مشتری «بنام» (کاسته) می‌شود
 *              و مبلغ رسید (ارز رسید) از حساب شرکت «بنام» (کاسته) می‌شود
 *     یعنی در هر دو حالت طرفِ حساب شرکت «بنام/کاسته» است — همان قانون mastersoft
 *     که کاربر صریحاً خواسته (برد به شرکت و روزنامچه / رسید از شرکت کاسته).
 *   • تبادل با حساب خودِ شرکت (نقد صندوق): هر دو طرف روی شرکت.
 */
function journal_sides_for_account(array $r, string $accId, ?string $companyId = null): array {
  $jt = (string)($r['journal_type'] ?? 'simple');
  if ($jt !== 'exchange') return journal_row_sides($r);
  $companyId = $companyId === null ? journal_company_id() : $companyId;
  $rowAcc = (string)($r['account_id'] ?? '');
  $type   = ((string)($r['trans_type'] ?? 'debit') === 'credit') ? 'credit' : 'debit';
  $rate   = (float)($r['rate'] ?? 0);
  $paidCur = (string)($r['paid_currency'] ?? '');     $paidAmt = (float)($r['paid_amount'] ?? 0);
  $recCur  = (string)($r['recieved_currency'] ?? ''); $recAmt  = (float)($r['recieved_amount'] ?? 0);
  $credit = ['d_cur'=>'', 'd_amt'=>0.0, 'c_cur'=>$recCur, 'c_amt'=>$recAmt, 'rate'=>$rate, 'type'=>'credit'];
  $debit  = ['d_cur'=>$paidCur, 'd_amt'=>$paidAmt, 'c_cur'=>'', 'c_amt'=>0.0, 'rate'=>$rate, 'type'=>'debit'];
  $none   = ['d_cur'=>'', 'd_amt'=>0.0, 'c_cur'=>'', 'c_amt'=>0.0, 'rate'=>$rate, 'type'=>$type];
  $isCompRow = ($companyId !== '' && $rowAcc === $companyId);
  $selfComp  = ($companyId !== '' && $accId === $companyId);
  if ($isCompRow && $selfComp) return journal_row_sides($r);   // نقد صندوق: هر دو طرف روی شرکت
  if ($selfComp) {
    // قاعدهٔ تبادل در جمع‌وبنام (متن تصویب‌شدهٔ صراف):
    //   جمع-تبادل → مبلغ برد به حساب شرکت «جمع» می‌شود | بنام-تبادل → مبلغ رسید از شرکت «کم» می‌شود
    return ($type === 'credit')
      ? ['d_cur'=>'', 'd_amt'=>0.0, 'c_cur'=>$paidCur, 'c_amt'=>$paidAmt, 'rate'=>$rate, 'type'=>'credit']
      : ['d_cur'=>$recCur, 'd_amt'=>$recAmt, 'c_cur'=>'', 'c_amt'=>0.0, 'rate'=>$rate, 'type'=>'debit'];
  }
  if ($rowAcc !== $accId) return $none;
  return ($type === 'credit') ? $credit : $debit;                   // طرف مطابق نوع ورودی روی مشتری
}

/**
 * ★ اثر نقدی یک سطر روزنامچه روی دخل/کیش شرکت (cash) — منبع واحد برای cash_sums_by_date()
 * و «روزنامچهٔ» روزانه:
 *   • ساده: بنام = خروج نقد (رفت) ، جمع = ورود نقد (آمد)
 *   • تبادل (حساب مشتری): جمع → ورود مبلغ برد (مشتری پول را به صندوق می‌دهد) ، بنام → خروج مبلغ رسید (صندوق پول را دراز می‌کند)
 *   • تبادل با حساب خود شرکت (نقد صندوق): ورود مبلغ رسید ، خروج مبلغ برد
 * return ['in_cur','in_amt','out_cur','out_amt']
 */
function journal_company_cash(array $r): array {
  $jt = (string)($r['journal_type'] ?? 'simple');
  if ($jt !== 'exchange') {
    $sd = journal_row_sides($r);
    return ['in_cur'=>$sd['c_cur'], 'in_amt'=>(float)$sd['c_amt'], 'out_cur'=>$sd['d_cur'], 'out_amt'=>(float)$sd['d_amt']];
  }
  $paidCur = (string)($r['paid_currency'] ?? '');     $paidAmt = (float)($r['paid_amount'] ?? 0);
  $recCur  = (string)($r['recieved_currency'] ?? ''); $recAmt  = (float)($r['recieved_amount'] ?? 0);
  $type    = ((string)($r['trans_type'] ?? 'debit') === 'credit') ? 'credit' : 'debit';
  $comp    = journal_company_id();
  if ($comp !== '' && (string)($r['account_id'] ?? '') === $comp) {
    // نقد صندوق: هر دو طرف شرکت — ورود ارز رسید، خروج ارز برد
    return ['in_cur'=>$recCur, 'in_amt'=>$recAmt, 'out_cur'=>$paidCur, 'out_amt'=>$paidAmt];
  }
  // حساب مشتری: جمع-تبادل ⇒ مبلغ برد = آمد نقد به دخل | بنام-تبادل ⇒ مبلغ رسید = رفت نقد از دخل
  if ($type === 'credit') return ['in_cur'=>$paidCur, 'in_amt'=>$paidAmt, 'out_cur'=>'', 'out_amt'=>0.0];
  return ['in_cur'=>'', 'in_amt'=>0.0, 'out_cur'=>$recCur, 'out_amt'=>$recAmt];
}

/** همه ورودی‌های ژورنال یک حساب (اختیاری: یک ارز) به تفکیک دو طرف بنام/جمع */
function journal_ledger_for_account(string $accId, ?string $cur = null): array {
  $out = [];
  $companyId = journal_company_id();
  $rows = [];
  try {
    $st = db()->prepare("SELECT * FROM journal_entries WHERE account_id=?");
    $st->execute([$accId]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  } catch (Throwable $t) {}
  if ($companyId !== '' && $accId === $companyId) { // طرف مقابلِ سطرهای تبادلِ مشتریان روی شرکت
    try {
      $st = db()->prepare("SELECT * FROM journal_entries WHERE journal_type='exchange' AND account_id<>?");
      $st->execute([$companyId]);
      foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) $rows[] = $r;
    } catch (Throwable $t) {}
  }
  foreach ($rows as $r) {
    $sd = journal_sides_for_account($r, $accId, $companyId);
    if ($sd['d_cur'] !== '' && $sd['d_amt'] != 0 && ($cur === null || $sd['d_cur'] === $cur)) $out[$sd['d_cur']]['d'] = ($out[$sd['d_cur']]['d'] ?? 0) + $sd['d_amt'];
    if ($sd['c_cur'] !== '' && $sd['c_amt'] != 0 && ($cur === null || $sd['c_cur'] === $cur)) $out[$sd['c_cur']]['c'] = ($out[$sd['c_cur']]['c'] ?? 0) + $sd['c_amt'];
  }
  return $out;
}

/** ردیف‌های ژورنال (تبادل) جداگانه: بنام = ارز برد ، جمع = ارز رسید */
function exchange_journal_rows(): array {
  try { return db()->query("SELECT * FROM journal_entries WHERE journal_type='exchange'")->fetchAll(PDO::FETCH_ASSOC); }
  catch (Throwable $t) { return []; }
}

/**
 * ماتریس دفتر کل: [account_id][currency] = ['d' => بنام, 'cr' => جمع]
 * منابع: ژورنال (ساده یک‌طرفه + تبادل دوطرفه: ارز برد=بنام، ارز رسید=جمع)
 *         + موجودی قبلی + انتقالات (از=بنام، به=جمع)
 *         + حواله ارسالی (از=بنام، به=جمع) + حواله دریافتی (نماینده=بنام، اجراشده=جمع)
 *         + تبادله: نقده (خریدار=جمع، فروشنده=بنام) + ازحساب/مشتری‌به‌مشتری (هر سمت هر دو قید)
 * $cur = null → همه ارزها؛ وگرنه فقط همان ارز.
 */
function ledger_matrix(?string $cur = null): array {
  $db = db();
  $mat = [];
  $add = function ($a, $c, $d, $cr) use (&$mat, $cur) {
    if ($a === '' || $a === null || $c === '' || $c === null) return;
    if ($cur !== null && (string)$c !== (string)$cur) return;
    $mat[$a][$c]['cr'] = ($mat[$a][$c]['cr'] ?? 0) + (float)$cr;
    $mat[$a][$c]['d']  = ($mat[$a][$c]['d']  ?? 0) + (float)$d;
  };
  $rows = function (string $sql) use ($db): array {
    try { return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC); } catch (Throwable $t) { return []; }
  };
  // ژورنال ساده (تبادل جدا حساب می‌شود تا دو بار شمرده نشود)
  foreach ($rows("SELECT account_id a,currency c,SUM(CASE WHEN trans_type='credit' THEN amount ELSE 0 END) cr,SUM(CASE WHEN trans_type='debit' THEN amount ELSE 0 END) d FROM journal_entries WHERE COALESCE(journal_type,'simple')<>'exchange' GROUP BY account_id,currency") as $r) $add($r['a'], $r['c'], $r['d'], $r['cr']);
  // ژورنال تبادل — مثل journal_sides_for_account():
  //   حساب مشتری: جمع → ارز/مبلغ رسید | بنام → ارز/مبلغ برد
  //   حساب شرکت : طرف مقابل همان سطر (جمع → برد ، بنام → رسید) + دو طرف سطرهایی که حساب خود شرکت است
  $comp = journal_company_id();
  $exq = function (string $sql, array $p) use ($db): array {
    try { $st = $db->prepare($sql); $st->execute($p); return $st->fetchAll(PDO::FETCH_ASSOC); } catch (Throwable $t) { return []; }
  };
  if ($comp === '') {
    // بدون حساب شرکت: مثل قبل، هر دو طرف روی همان حساب
    foreach ($rows("SELECT account_id a,paid_currency c,SUM(paid_amount) s FROM journal_entries WHERE journal_type='exchange' AND COALESCE(paid_currency,'')<>'' GROUP BY account_id,paid_currency") as $r) $add($r['a'], $r['c'], $r['s'], 0);
    foreach ($rows("SELECT account_id a,recieved_currency c,SUM(recieved_amount) s FROM journal_entries WHERE journal_type='exchange' AND COALESCE(recieved_currency,'')<>'' GROUP BY account_id,recieved_currency") as $r) $add($r['a'], $r['c'], 0, $r['s']);
  } else {
    // مشتری‌ها (تبادل)
    foreach ($exq("SELECT account_id a,recieved_currency c,SUM(recieved_amount) s FROM journal_entries WHERE journal_type='exchange' AND trans_type='credit' AND account_id<>? AND COALESCE(recieved_currency,'')<>'' GROUP BY account_id,recieved_currency", [$comp]) as $r) $add($r['a'], $r['c'], 0, $r['s']);
    foreach ($exq("SELECT account_id a,paid_currency c,SUM(paid_amount) s FROM journal_entries WHERE journal_type='exchange' AND trans_type='debit' AND account_id<>? AND COALESCE(paid_currency,'')<>'' GROUP BY account_id,paid_currency", [$comp]) as $r) $add($r['a'], $r['c'], $r['s'], 0);
    // حساب شرکت: طرف مقابل — جمع-تبادل: مبلغ برد «جمع» می‌شود (قاعدهٔ تصویب‌شدهٔ جدید)
    foreach ($exq("SELECT paid_currency c,SUM(paid_amount) s FROM journal_entries WHERE journal_type='exchange' AND trans_type='credit' AND account_id<>? AND COALESCE(paid_currency,'')<>'' GROUP BY paid_currency", [$comp]) as $r) $add($comp, $r['c'], 0, $r['s']);
    // بنام: طبق قانون جدید، «مبلغ رسید» از حساب شرکت کاسته می‌شود (بنام، نه جمع)
    foreach ($exq("SELECT recieved_currency c,SUM(recieved_amount) s FROM journal_entries WHERE journal_type='exchange' AND trans_type='debit' AND account_id<>? AND COALESCE(recieved_currency,'')<>'' GROUP BY recieved_currency", [$comp]) as $r) $add($comp, $r['c'], $r['s'], 0);
    // حساب شرکت به‌عنوان حساب خودِ سطر (نقد صندوق): هر دو طرف
    foreach ($exq("SELECT paid_currency c,SUM(paid_amount) s FROM journal_entries WHERE journal_type='exchange' AND account_id=? AND COALESCE(paid_currency,'')<>'' GROUP BY paid_currency", [$comp]) as $r) $add($comp, $r['c'], $r['s'], 0);
    foreach ($exq("SELECT recieved_currency c,SUM(recieved_amount) s FROM journal_entries WHERE journal_type='exchange' AND account_id=? AND COALESCE(recieved_currency,'')<>'' GROUP BY recieved_currency", [$comp]) as $r) $add($comp, $r['c'], 0, $r['s']);
  }
  foreach ($rows("SELECT customer_id a,currency c,SUM(credit) cr,SUM(debit) d FROM opening_balances GROUP BY customer_id,currency") as $r) $add($r['a'], $r['c'], $r['d'], $r['cr']);
  foreach ($rows("SELECT from_account a,currency c,SUM(amount) s FROM transactions WHERE from_account!='' GROUP BY from_account,currency") as $r) $add($r['a'], $r['c'], $r['s'], 0);
  foreach ($rows("SELECT to_account a,currency c,SUM(amount) s FROM transactions WHERE to_account!='' GROUP BY to_account,currency") as $r) $add($r['a'], $r['c'], 0, $r['s']);
  // کمیشن انتقالات (قاعدهٔ تصویب‌شده): برد → شرکت+ و بنام مشتری− ؛ رسید → جمع مشتری+ و شرکت−
  // ارز کمیشن = ارز خود معامله. طرف شرکت = حساب شرکت (code=1).
  $tcomp = journal_company_id();
  if ($tcomp !== '') {
    foreach ($rows("SELECT from_account a,to_account b,currency c,SUM(from_comm) fc,SUM(to_comm) tc FROM transactions GROUP BY from_account,to_account,currency") as $r) {
      if ((float)$r['fc'] != 0) { $add($r['a'], $r['c'], (float)$r['fc'], 0); $add($tcomp, $r['c'], 0, (float)$r['fc']); }
      if ((float)$r['tc'] != 0) { $add($r['b'], $r['c'], 0, (float)$r['tc']); $add($tcomp, $r['c'], (float)$r['tc'], 0); }
    }
  }
  foreach ($rows("SELECT from_account a,send_currency c,SUM(send_amount) s FROM sent_hawala WHERE status!='cancelled' AND from_account!='' GROUP BY from_account,send_currency") as $r) $add($r['a'], $r['c'], $r['s'], 0);
  foreach ($rows("SELECT to_account a,rec_currency c,SUM(rec_amount) s FROM sent_hawala WHERE status!='cancelled' AND to_account!='' AND COALESCE(rec_currency,'')<>'' GROUP BY to_account,rec_currency") as $r) $add($r['a'], $r['c'], 0, $r['s']);
  foreach ($rows("SELECT from_account a,send_currency c,SUM(send_amount) s FROM rec_hawala WHERE status!='cancelled' AND from_account!='' GROUP BY from_account,send_currency") as $r) $add($r['a'], $r['c'], $r['s'], 0);
  foreach ($rows("SELECT to_account a,send_currency c,SUM(send_amount) s FROM rec_hawala WHERE status='done' AND to_account!='' GROUP BY to_account,send_currency") as $r) $add($r['a'], $r['c'], 0, $r['s']);
  // تبادله — با همان منطق «معاوضه دوطرفه» (منبع واحد: exchange_sides_for_account):
  //   نقده: خرید=جمع/فروش=بنام | ازحساب/مشتری‌به‌مشتری: هر سمت هر دو قید
  foreach ($rows("SELECT * FROM exchanges WHERE purchase_account!='' OR sale_account!=''") as $r) {
    foreach (array_unique([(string)($r['purchase_account'] ?? ''), (string)($r['sale_account'] ?? '')]) as $a) {
      if ($a === '') continue;
      $sd = exchange_sides_for_account($r, $a);
      if ($sd['d_cur'] !== '' && $sd['d_amt'] != 0) $add($a, $sd['d_cur'], $sd['d_amt'], 0);
      if ($sd['c_cur'] !== '' && $sd['c_amt'] != 0) $add($a, $sd['c_cur'], 0, $sd['c_amt']);
    }
  }
  return $mat;
}
// returns [cur => ['debit'=>x,'credit'=>y]] from journal+transactions+opening+hawala
function ledger_sums(): array {
  $db=db(); $out=[];
  foreach(currency_list() as $c) $out[$c['code']]=['debit'=>0,'credit'=>0,'name'=>$c['name_fa'],'rate'=>$c['rate_to_usd'],'formula'=>$c['formula']];
  foreach($db->query("SELECT currency,debit,credit FROM opening_balances")->fetchAll(PDO::FETCH_ASSOC) as $r){
    if(!isset($out[$r['currency']])) continue;
    $out[$r['currency']]['debit']+=(float)$r['debit']; $out[$r['currency']]['credit']+=(float)$r['credit'];
  }
  // ژورنال ساده (تبادل جدا حساب می‌شود تا طرف مقابل شرکت هم شمرده شود — مثل ledger_matrix)
  foreach($db->query("SELECT currency,trans_type,amount FROM journal_entries WHERE COALESCE(journal_type,'simple')<>'exchange'")->fetchAll(PDO::FETCH_ASSOC) as $r){
    if(!isset($out[$r['currency']])) continue;
    if($r['trans_type']==='debit') $out[$r['currency']]['debit']+=(float)$r['amount'];
    else $out[$r['currency']]['credit']+=(float)$r['amount'];
  }
  // ژورنال تبادل — هر دو طرف: مشتری + طرف مقابل شرکت + ردیف‌های خود شرکت (مثل ledger_matrix)
  try {
    $lsComp = journal_company_id();
    $lsq = function (string $sql, array $p) use ($db): array {
      try { $st = $db->prepare($sql); $st->execute($p); return $st->fetchAll(PDO::FETCH_ASSOC); } catch (Throwable $t) { return []; }
    };
    if ($lsComp === '') {
      foreach ($db->query("SELECT paid_currency c,SUM(paid_amount) s FROM journal_entries WHERE journal_type='exchange' AND COALESCE(paid_currency,'')<>'' GROUP BY paid_currency")->fetchAll(PDO::FETCH_ASSOC) as $r) { if (isset($out[$r['c']])) $out[$r['c']]['debit'] += (float)$r['s']; }
      foreach ($db->query("SELECT recieved_currency c,SUM(recieved_amount) s FROM journal_entries WHERE journal_type='exchange' AND COALESCE(recieved_currency,'')<>'' GROUP BY recieved_currency")->fetchAll(PDO::FETCH_ASSOC) as $r) { if (isset($out[$r['c']])) $out[$r['c']]['credit'] += (float)$r['s']; }
    } else {
      // مشتری‌ها: جمع→رسید=طلب | بنام→برد=بنام
      foreach ($lsq("SELECT recieved_currency c,SUM(recieved_amount) s FROM journal_entries WHERE journal_type='exchange' AND trans_type='credit' AND account_id<>? AND COALESCE(recieved_currency,'')<>'' GROUP BY recieved_currency", [$lsComp]) as $r) { if (isset($out[$r['c']])) $out[$r['c']]['credit'] += (float)$r['s']; }
      foreach ($lsq("SELECT paid_currency c,SUM(paid_amount) s FROM journal_entries WHERE journal_type='exchange' AND trans_type='debit' AND account_id<>? AND COALESCE(paid_currency,'')<>'' GROUP BY paid_currency", [$lsComp]) as $r) { if (isset($out[$r['c']])) $out[$r['c']]['debit'] += (float)$r['s']; }
      // شرکت طرف مقابل: جمع→برد «جمع» می‌شود (قاعدهٔ جدید) | بنام→رسید کاسته می‌شود
      foreach ($lsq("SELECT paid_currency c,SUM(paid_amount) s FROM journal_entries WHERE journal_type='exchange' AND trans_type='credit' AND account_id<>? AND COALESCE(paid_currency,'')<>'' GROUP BY paid_currency", [$lsComp]) as $r) { if (isset($out[$r['c']])) $out[$r['c']]['credit'] += (float)$r['s']; }
      foreach ($lsq("SELECT recieved_currency c,SUM(recieved_amount) s FROM journal_entries WHERE journal_type='exchange' AND trans_type='debit' AND account_id<>? AND COALESCE(recieved_currency,'')<>'' GROUP BY recieved_currency", [$lsComp]) as $r) { if (isset($out[$r['c']])) $out[$r['c']]['debit'] += (float)$r['s']; }
      // خود شرکت (نقد صندوق): هر دو طرف
      foreach ($lsq("SELECT paid_currency c,SUM(paid_amount) s FROM journal_entries WHERE journal_type='exchange' AND account_id=? AND COALESCE(paid_currency,'')<>'' GROUP BY paid_currency", [$lsComp]) as $r) { if (isset($out[$r['c']])) $out[$r['c']]['debit'] += (float)$r['s']; }
      foreach ($lsq("SELECT recieved_currency c,SUM(recieved_amount) s FROM journal_entries WHERE journal_type='exchange' AND account_id=? AND COALESCE(recieved_currency,'')<>'' GROUP BY recieved_currency", [$lsComp]) as $r) { if (isset($out[$r['c']])) $out[$r['c']]['credit'] += (float)$r['s']; }
    }
  } catch (Throwable $t) {}
  // transactions: from_account = بنام(debit), to_account = جمع(credit)
  foreach($db->query("SELECT currency,amount,from_comm,to_comm FROM transactions")->fetchAll(PDO::FETCH_ASSOC) as $r){
    if(!isset($out[$r['currency']])) continue;
    $out[$r['currency']]['debit']+=(float)$r['amount']+(float)$r['from_comm']+(float)$r['to_comm'];
    $out[$r['currency']]['credit']+=(float)$r['amount']+(float)$r['from_comm']+(float)$r['to_comm'];
    // کمیشن‌ها: برد (مشتری−/شرکت+) و رسید (مشتری+/شرکت−) در توتال سیستم هر بار یک بنام و یک جمع می‌سازند
  }
  // حواله ارسالی (هر دو نوع روی بلانس اثر): از=بنام، به=جمع
  // ★ جمع فقط وقتی «به حساب» دارد — rec_* همیشه پیش‌فرض send را می‌گیرد پس بدون این چک، اعتبار شبح (به هیچ حسابی) شمرده می‌شد
  try {
    foreach($db->query("SELECT send_currency,send_amount,rec_currency,rec_amount,to_account FROM sent_hawala WHERE status!='cancelled'")->fetchAll(PDO::FETCH_ASSOC) as $r){
      if(isset($out[$r['send_currency']])) $out[$r['send_currency']]['debit']+=(float)$r['send_amount'];
      if(!empty($r['to_account']) && !empty($r['rec_currency']) && isset($out[$r['rec_currency']])) $out[$r['rec_currency']]['credit']+=(float)($r['rec_amount']??0);
    }
  } catch (Throwable $t) {}
  // حواله دریافتی: نماینده همیشه بنام؛ جمع فقط وقتی done
  try {
    foreach($db->query("SELECT send_currency,send_amount,status,to_account FROM rec_hawala WHERE status!='cancelled'")->fetchAll(PDO::FETCH_ASSOC) as $r){
      if(isset($out[$r['send_currency']])) $out[$r['send_currency']]['debit']+=(float)$r['send_amount'];
      if(($r['status']??'')==='done' && !empty($r['to_account']) && isset($out[$r['send_currency']])) $out[$r['send_currency']]['credit']+=(float)$r['send_amount'];
    }
  } catch (Throwable $t) {}
  // تبادله (هر ۳ نوع روی بلانس) — با همان منطق «معاوضه دوطرفه» (منبع واحد: exchange_system_legs):
  //   نقده ۲ قید | ازحساب/مشتری‌به‌مشتری ۴ قید (هر سمت، هر دو ارز — مثل mastersoft)
  try {
    foreach($db->query("SELECT * FROM exchanges")->fetchAll(PDO::FETCH_ASSOC) as $r){
      foreach (exchange_system_legs($r) as $leg) {
        if(!empty($leg['cur']) && isset($out[$leg['cur']])){
          $out[$leg['cur']]['debit'] += (float)$leg['d'];
          $out[$leg['cur']]['credit'] += (float)$leg['c'];
        }
      }
    }
  } catch (Throwable $t) {}
  return $out;
}
function pending_sums(string $table): array {
  $db=db(); $out=[];
  foreach(currency_list() as $c) $out[$c['code']]=0;
  $col = $table==='sent_hawala' ? 'send_currency,send_amount' : 'send_currency,send_amount';
  foreach($db->query("SELECT $col FROM $table WHERE status='pending'")->fetchAll(PDO::FETCH_ASSOC) as $r){
    if(isset($out[$r['send_currency']])) $out[$r['send_currency']]+=(float)$r['send_amount'];
  }
  return $out;
}
// Preserve historical report behavior only for legacy rows whose execution date is unknown.
function rec_effective_execution_date(array $r): string {
  return trim((string)($r['execution_date']??''))!=='' ? (string)$r['execution_date'] : (string)($r['date']??'');
}
function cash_sums(): array {
  return cash_sums_by_date('');
}
function cash_sums_by_date(string $date): array {
  // دخل/کیش:
  //  + تبادله‌های نقدی (cash_exchange) - مصارف نقدی
  //  + حواله ارسالی نقد (sent_hawala_cash، لغوشده نه): پول نقد به صرافی آمده
  //  − حواله دریافتی نقد اجرا شده به شرکت (rec نقد + done + to=شرکت): پول از دخل خارج و به گیرنده پرداخت می‌شود
  //  تبادله فقط اگر نقد (cash_exchange) روی دخل اثر دارد؛ ازحساب و مشتری‌به‌مشتری فقط بلانس
  //  حواله حساب (ارسالی/دریافتی) روی دخل/کیش اثر ندارد — فقط بلانس
  $db=db(); $out=[];
  foreach(currency_list() as $c) $out[$c['code']]=0;
  $sql="SELECT purchase_currency,purchase_amount,sale_currency,sale_amount FROM exchanges WHERE ex_type='cash_exchange'";
  $p=[];
  if($date!==''){ $sql.=" AND date=?"; $p[]=$date; }
  $st=$db->prepare($sql); $st->execute($p);
  foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
    if(isset($out[$r['purchase_currency']])) $out[$r['purchase_currency']]+=(float)$r['purchase_amount'];
    if(isset($out[$r['sale_currency']])) $out[$r['sale_currency']]-=(float)$r['sale_amount'];
  }
  // حواله ارسالی نقد => افزایش کیش (پول نقد آورده شده و حواله شده)
  try {
    $sql="SELECT send_currency,send_amount FROM sent_hawala WHERE sent_type='sent_hawala_cash' AND status!='cancelled'";
    $p=[];
    if($date!==''){ $sql.=" AND date=?"; $p[]=$date; }
    $st=$db->prepare($sql); $st->execute($p);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
      if(isset($out[$r['send_currency']])) $out[$r['send_currency']]+=(float)$r['send_amount'];
    }
  } catch (Throwable $t) {}
  // حواله دریافتی نقد که به شرکت پاس/اجرا شده => خروج نقد از کیش (پرداخت به گیرنده)
  try {
    $comp='';
    try { $row=$db->query("SELECT id FROM customers WHERE code='1' LIMIT 1")->fetch(PDO::FETCH_ASSOC); $comp=$row?$row['id']:''; } catch (Throwable $t) {}
    $sql="SELECT send_currency,send_amount FROM rec_hawala WHERE rec_type='rec_hawala_without_account' AND status='done' AND to_account=? AND to_account!=''";
    $p=[$comp];
    if($date!==''){ $sql.=" AND COALESCE(NULLIF(execution_date,''),date)=?"; $p[]=$date; }
    $st=$db->prepare($sql); $st->execute($p);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
      if(isset($out[$r['send_currency']])) $out[$r['send_currency']]-=(float)$r['send_amount'];
    }
  } catch (Throwable $t) {}
  // روزنامچه (ژورنال): اثر نقدی روی دخل/کیش شرکت (منبع واحد: journal_company_cash)
  //  ساده: بنام=خروج ، جمع=ورود | تبادل: طرفِ شرکت (جمع→برد ، بنام→رسید) خروج نقد است
  try {
    $sql="SELECT * FROM journal_entries";
    $p=[];
    if($date!==''){ $sql.=" WHERE date=?"; $p[]=$date; }
    $st=$db->prepare($sql); $st->execute($p);
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $r){
      $c=journal_company_cash($r);
      if(!empty($c['out_cur']) && isset($out[$c['out_cur']])) $out[$c['out_cur']]-=(float)$c['out_amt'];
      if(!empty($c['in_cur'])  && isset($out[$c['in_cur']]))  $out[$c['in_cur']] +=(float)$c['in_amt'];
    }
  } catch (Throwable $t) {}
  // مصارف = خروج نقدی از کیش
  try {
    $sql2="SELECT currency1,amount1,currency2,amount2 FROM expenses";
    $p2=[];
    if($date!==''){ $sql2.=" WHERE date=?"; $p2[]=$date; }
    $st2=$db->prepare($sql2); $st2->execute($p2);
    foreach($st2->fetchAll(PDO::FETCH_ASSOC) as $r){
      if(!empty($r['currency1']) && isset($out[$r['currency1']])) $out[$r['currency1']]-=(float)$r['amount1'];
      if(!empty($r['currency2']) && isset($out[$r['currency2']])) $out[$r['currency2']]-=(float)$r['amount2'];
    }
  } catch (Throwable $t) {}
  return $out;
}
function to_usd(float $amount, float $rate, string $formula): float {
  if(!$rate) return 0;
  return $formula==='multiply' ? $amount*$rate : $amount/$rate;
}
