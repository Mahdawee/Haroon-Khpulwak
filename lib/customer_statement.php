<?php
declare(strict_types=1);
require_once __DIR__.'/balance.php'; // journal_row_sides()/ledger_matrix()
// =====================================================================
// استیتمنت یک مشتری — عیناً ساختار mastersoft (rs/views/customers/statement.php)
//   • «تاپ کلید» = dropdown همه مشتریان (داینامیک از جدول customers → مشتری جدید هم می‌آید)
//   • واژه کلیدی / ترتیب / ماژول / نوعیت / واحد پول / از تاریخ / الی تاریخ + جستجو
//   • بنر مشتری: نام | واحد پول | تاریخ (شمسی | میلادی) | آدرس | ایمیل | موبایل
//   • نوار توتل جمع | مانده حساب | توتل بنام
//   • ردیف‌ها: مانده قبلی (Customer Opening Balance)، ژورنال، انتقالات،
//     حواله ارسالی، حواله دریافتی، تبادله، چک — با مانده حساب جاری
//   • ستون‌های ملاحظه شد (statement_marks) / Color / حذف
//   • پاورقی: جمله | معاملات نا اجرا | چک های نا اجرا
// =====================================================================

/** ستون‌های استیتمنت (نوع ردیف → لینک ماژول + نوع حذف) */
function cs_kinds(): array {
  return [
    'prev'     => ['label' => t('مانده قبلی'),    'link' => '',                     'del' => ''],
    'opening'  => ['label' => t('مانده قبلی'),    'link' => '',                     'del' => ''],
    'journal'  => ['label' => t('ژورنال'),        'link' => '?page=journal',         'del' => 'journal'],
    'trans'    => ['label' => t('انتقالات'),      'link' => '?page=transactions',    'del' => 'transaction'],
    'sent'     => ['label' => t('حواله ارسالی'),  'link' => '?page=sent_hawala',     'del' => 'sent'],
    'rec'      => ['label' => t('حواله دریافتی'), 'link' => '?page=recieved_hawala', 'del' => 'rec'],
    'exchange' => ['label' => t('تبادل'),         'link' => '?page=exchange',        'del' => 'exchange'],
    'cheque'   => ['label' => t('چک'),            'link' => '?page=cheques',         'del' => 'cheque'],
  ];
}
/** ماژول‌های قابل فیلتر (mastersoft: Journal / Exchange / Transaction / Cheque / Sent Hawala / Rec Hawala) */
function cs_modules(): array {
  return ['' => t('همه'), 'journal' => t('ژورنال'), 'exchange' => t('تبادل'), 'trans' => t('انتقالات'),
          'cheque' => t('چک'), 'sent' => t('حواله ارسالی'), 'rec' => t('حواله دریافتی')];
}
/** ارزی که مشتری در آن بیشترین فعالیت را دارد (ارز پیش‌فرض استیتمنت) */
function cs_default_currency(string $cid, array $currs): string {
  $codes = array_column($currs, 'code');
  if (!$codes) return '';
  $q = "SELECT currency, COUNT(*) n FROM (
          SELECT currency FROM journal_entries WHERE account_id=:c
          UNION ALL SELECT currency FROM transactions WHERE from_account=:c OR to_account=:c
          UNION ALL SELECT send_currency currency FROM sent_hawala WHERE from_account=:c OR to_account=:c
          UNION ALL SELECT send_currency FROM rec_hawala WHERE from_account=:c OR to_account=:c
          UNION ALL SELECT purchase_currency FROM exchanges WHERE purchase_account=:c OR sale_account=:c
          UNION ALL SELECT currency FROM cheques WHERE account_id=:c
        ) WHERE currency IS NOT NULL AND currency<>'' GROUP BY currency ORDER BY n DESC LIMIT 1";
  try { $st = db()->prepare($q); $st->execute([':c' => $cid]); $code = (string)($st->fetchColumn() ?: ''); if ($code !== '' && in_array($code, $codes, true)) return $code; } catch (Throwable $t) {}
  return (string)$codes[0];
}
/** جمع «معاملات نا اجرا» برای مشتری (با علامت: جمع مثبت / بنام منفی) */
function cs_pending_transactions(string $cid, string $cur): float {
  $sum = 0.0;
  try {
    $st = db()->prepare("SELECT from_account,to_account,amount FROM transactions WHERE status='pending' AND currency=? AND (from_account=? OR to_account=?)");
    $st->execute([$cur, $cid, $cid]);
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
      if (($r['to_account'] ?? '') === $cid)   $sum += (float)$r['amount'];
      if (($r['from_account'] ?? '') === $cid) $sum -= (float)$r['amount'];
    }
  } catch (Throwable $t) {}
  return $sum;
}
/** جمع «چک های نا اجرا» برای مشتری */
function cs_pending_cheques(string $cid, string $cur): float {
  try {
    $st = db()->prepare("SELECT COALESCE(SUM(amount),0) FROM cheques WHERE account_id=? AND currency=?");
    $st->execute([$cid, $cur]);
    return (float)$st->fetchColumn();
  } catch (Throwable $t) { return 0.0; }
}

/** رندر کامل صفحه استیتمنت مشتری (مastersoft customers/statement) */
/**
 * «مانده قبلی» = جمع همه حرکات قبل از تاریخ «از» (افتتاحیه + ماژول‌های انتخابی)
 * با SQL جمع می‌شود (نه لود ردیف‌ها) تا استیتمنت به سرور فشار نیاورد. خروجی: [credit, debit]
 */
function cs_prev_balance(string $cid, string $cur, string $before, string $mod = '', string $type = '', string $search = ''): array {
  $c = 0.0; $d = 0.0;
  $like = ($search !== '');
  $q = function (string $sql, array $p) use (&$c, &$d) {
    try {
      $st = db()->prepare($sql); $st->execute($p); $r = $st->fetch(PDO::FETCH_ASSOC) ?: [];
      $c += (float)($r['c'] ?? 0); $d += (float)($r['d'] ?? 0);
    } catch (Throwable $t) {}
  };
  $noFilter = ($mod === '' && $type === '' && $search === '');
  if ($noFilter) { // افتتاحیه فقط وقتی هیچ فیلتری فعال نیست (عیناً قواعد استیتمنت)
    // ★ فقط افتتاحیه‌ای که تاریخش قبل از «از تاریخ» است در مانده قبلی جمع می‌شود؛
    //   افتتاحیه‌ای که تاریخش داخل بازه باشد، در استیتمنت به تاریخ خودش ردیف می‌شود.
    $q("SELECT COALESCE(SUM(credit),0) c, COALESCE(SUM(debit),0) d FROM opening_balances WHERE customer_id=? AND currency=? AND (COALESCE(date,'')='' OR date<?)", [$cid, $cur, $before]);
  }
  if ($mod === '' || $mod === 'journal') {
    $q("SELECT COALESCE(SUM(CASE WHEN trans_type='credit' THEN amount ELSE 0 END),0) c, COALESCE(SUM(CASE WHEN trans_type='debit' THEN amount ELSE 0 END),0) d FROM journal_entries WHERE account_id=? AND currency=? AND COALESCE(journal_type,'simple')<>'exchange' AND date<?" . ($like ? " AND description LIKE ?" : ""),
       $like ? [$cid, $cur, $before, '%'.$search.'%'] : [$cid, $cur, $before]);
    // تبادل: طرف مطابق نوع ورودی (جمع→رسید، بنام→برد)؛ و اگر همین حساب، حساب شرکت باشد طرف مقابل
    $compId = journal_company_id();
    if ($compId !== '' && $cid === $compId) {
      // طرف مقابلِ تبادل مشتریان — همیشه «بنام» شرکت (مثل journal_sides_for_account):
      //   جمع → مبلغ برد | بنام → مبلغ رسید
      // جمع-تبادل: مبلغ برد روی شرکت «جمع» است (قاعدهٔ جدید) | بنام-تبادل: مبلغ رسید «بنام» شرکت
      $q("SELECT COALESCE(SUM(CASE WHEN trans_type='credit' AND paid_currency=? THEN paid_amount ELSE 0 END),0) c, COALESCE(SUM(CASE WHEN trans_type='debit' AND recieved_currency=? THEN recieved_amount ELSE 0 END),0) d FROM journal_entries WHERE journal_type='exchange' AND account_id<>? AND date<?" . ($like ? " AND description LIKE ?" : ""),
         $like ? [$cur, $cur, $cid, $before, '%'.$search.'%'] : [$cur, $cur, $cid, $before]);
      // ردیف‌های تبادل خود شرکت (نقد صندوق): هر دو طرف روی شرکت
      $q("SELECT COALESCE(SUM(CASE WHEN recieved_currency=? THEN recieved_amount ELSE 0 END),0) c, COALESCE(SUM(CASE WHEN paid_currency=? THEN paid_amount ELSE 0 END),0) d FROM journal_entries WHERE journal_type='exchange' AND account_id=? AND date<?" . ($like ? " AND description LIKE ?" : ""),
         $like ? [$cur, $cur, $cid, $before, '%'.$search.'%'] : [$cur, $cur, $cid, $before]);
    } else {
      $q("SELECT COALESCE(SUM(CASE WHEN trans_type='credit' AND recieved_currency=? THEN recieved_amount ELSE 0 END),0) c, COALESCE(SUM(CASE WHEN trans_type='debit' AND paid_currency=? THEN paid_amount ELSE 0 END),0) d FROM journal_entries WHERE journal_type='exchange' AND account_id=? AND date<?" . ($like ? " AND description LIKE ?" : ""),
         $like ? [$cur, $cur, $cid, $before, '%'.$search.'%'] : [$cur, $cur, $cid, $before]);
    }
  }
  if ($mod === '' || $mod === 'trans') {
    // اصل مبلغ + کمیشن‌های همان طرف (برد=بنام مشتری، رسید=جمع مشتری؛ هر دو به ارز معامله)
    $q("SELECT COALESCE(SUM(CASE WHEN to_account=? THEN amount ELSE 0 END)+SUM(CASE WHEN to_account=? THEN to_comm ELSE 0 END),0) c, COALESCE(SUM(CASE WHEN from_account=? THEN amount ELSE 0 END)+SUM(CASE WHEN from_account=? THEN from_comm ELSE 0 END),0) d FROM transactions WHERE currency=? AND (from_account=? OR to_account=?) AND date<?" . ($like ? " AND description LIKE ?" : ""),
       $like ? [$cid, $cid, $cid, $cid, $cur, $cid, $cid, $before, '%'.$search.'%'] : [$cid, $cid, $cid, $cid, $cur, $cid, $cid, $before]);
    $compForTrans = journal_company_id();
    if ($compForTrans !== '' && $cid === $compForTrans) {
      // طرف شرکتِ کمیشن‌ها: برد → جمع شرکت ؛ رسید → بنام شرکت
      $q("SELECT COALESCE(SUM(CASE WHEN from_account<>? THEN from_comm ELSE 0 END),0) c, COALESCE(SUM(CASE WHEN to_account<>? THEN to_comm ELSE 0 END),0) d FROM transactions WHERE currency=? AND date<?" . ($like ? " AND description LIKE ?" : ""),
         $like ? [$cid, $cid, $cur, $before, '%'.$search.'%'] : [$cid, $cid, $cur, $before]);
    }
  }
  if ($mod === '' || $mod === 'sent') {
    $q("SELECT COALESCE(SUM(CASE WHEN to_account=? AND rec_currency=? THEN rec_amount ELSE 0 END),0) c, COALESCE(SUM(CASE WHEN from_account=? AND send_currency=? THEN send_amount ELSE 0 END),0) d FROM sent_hawala WHERE status!='cancelled' AND (from_account=? OR to_account=?) AND date<?" . ($like ? " AND description LIKE ?" : ""),
       $like ? [$cid, $cur, $cid, $cur, $cid, $cid, $before, '%'.$search.'%'] : [$cid, $cur, $cid, $cur, $cid, $cid, $before]);
  }
  if ($mod === '' || $mod === 'rec') {
    $q("SELECT 0 c, COALESCE(SUM(send_amount),0) d FROM rec_hawala WHERE status!='cancelled' AND from_account=? AND send_currency=? AND date<?" . ($like ? " AND description LIKE ?" : ""),
       $like ? [$cid,$cur,$before,'%'.$search.'%'] : [$cid,$cur,$before]);
    $q("SELECT COALESCE(SUM(send_amount),0) c, 0 d FROM rec_hawala WHERE status='done' AND to_account=? AND send_currency=? AND COALESCE(NULLIF(execution_date,''),date)<?" . ($like ? " AND description LIKE ?" : ""),
       $like ? [$cid,$cur,$before,'%'.$search.'%'] : [$cid,$cur,$before]);
  }
  if ($mod === '' || $mod === 'exchange') {
    // تبادله — با همان منطق «معاوضه دوطرفه» (منبع واحد: exchange_sides_for_account)
    try {
      $st = db()->prepare("SELECT * FROM exchanges WHERE (purchase_account=? OR sale_account=?) AND date<?");
      $st->execute([$cid, $cid, $before]);
      foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        if ($like && stripos((string)($r['description'] ?? ''), $search) === false) continue;
        $sd = exchange_sides_for_account($r, $cid);
        if ($sd['c_cur'] !== '' && strtoupper($sd['c_cur']) === $cur) $c += (float)$sd['c_amt'];
        if ($sd['d_cur'] !== '' && strtoupper($sd['d_cur']) === $cur) $d += (float)$sd['d_amt'];
      }
    } catch (Throwable $t) {}
  }
  if ($type === 'debit')      $c = 0.0;   // نوعیت: فقط بنام
  elseif ($type === 'credit') $d = 0.0;   // نوعیت: فقط جمع
  return [$c, $d];
}

function render_customer_statement(): void {
  $db = db();
  $cid   = (string)($_GET['customer'] ?? '');
  $f_search = trim((string)($_GET['_search'] ?? ''));
  $f_mod = (string)($_GET['module'] ?? '');
  $f_type = (string)($_GET['amount_type'] ?? '');
  $f_from = (string)($_GET['from'] ?? '');
  $f_to   = (string)($_GET['to'] ?? '');
  // پیش‌فرض: فقط دو ماه اخیر (تا در آینده به سرور فشار نیاید) | 👁 = نمایش همه معاملات
  $f_all = ((string)($_GET['all'] ?? '') === '1');
  if ($f_all) { $f_from = ''; $f_to = ''; }
  elseif ($f_from === '' && $f_to === '') { $f_from = date('Y-m-d', strtotime('-2 months')); $f_to = date('Y-m-d'); }
  $winActive = ($f_from !== ''); // ردیف «مانده قبلی» لازم است
  $order_type = (string)($_GET['order_type'] ?? 'a_to_z');
  // «واحد پول» هم از فورم استیتمنت (statement_currency) و هم از لینک 👁 پاپ‌آپ بیلانس (currency) می‌آید
  $cur = strtoupper((string)($_GET['statement_currency'] ?? ($_GET['currency'] ?? '')));
  $canWrite = (current_user()['role'] ?? '') !== 'viewer';
  $currs = currency_list();
  $allCust = $db->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC);
  $cust = null;
  if ($cid !== '') {
    $st = $db->prepare("SELECT * FROM customers WHERE id=?");
    $st->execute([$cid]);
    $cust = $st->fetch(PDO::FETCH_ASSOC) ?: null;
  }
  if (!$cust && $allCust) { $cid = (string)$allCust[0]['id']; $st = $db->prepare("SELECT * FROM customers WHERE id=?"); $st->execute([$cid]); $cust = $st->fetch(PDO::FETCH_ASSOC) ?: null; }
  if ($cur === '' && $cust) $cur = cs_default_currency($cid, $currs);
  if ($cur === '' && $currs) $cur = (string)$currs[0]['code'];
  $curName = $cur;
  foreach ($currs as $c) { if ($c['code'] === $cur) { $curName = (string)$c['name_fa']; break; } }

  // ---------- فیلترها ----------
  $kindFilter = $f_mod;
  $kindOf = function (array $r) use ($kindFilter, $f_search, $f_type): bool {
    if ($r['kind'] === 'prev') return true;   // ردیف «مانده قبلی» همیشه می‌ماند تا بیلانس جور در بیاید
    if ($kindFilter !== '' && $r['kind'] !== $kindFilter) return false;
    if ($f_search !== '' && stripos((string)$r['desc'].' '.cs_kinds()[$r['kind']]['label'], $f_search) === false) return false;
    if ($f_type === 'debit'  && (float)$r['d'] <= 0) return false;
    if ($f_type === 'credit' && (float)$r['c'] <= 0) return false;
    return true;
  };
  $inRange = function (string $d) use ($f_from, $f_to): bool {
    if ($f_from !== '' && $d < $f_from) return false;
    if ($f_to   !== '' && $d > $f_to)   return false;
    return true;
  };

  // ---------- جمع ردیف‌ها ----------
  $rows = [];
  if ($cust) {
    // 1) مانده قبلی / موجودی قبلی (Customer Opening Balance) — به تاریخ ثبت‌شدهٔ خودش
    try {
      $st = $db->prepare("SELECT MIN(id) id,COALESCE(SUM(credit),0) cr,COALESCE(SUM(debit),0) d,COALESCE(MIN(NULLIF(COALESCE(date,''),'')),'') dt FROM opening_balances WHERE customer_id=? AND currency=?");
      $st->execute([$cid, $cur]);
      $ob = $st->fetch(PDO::FETCH_ASSOC);
      if ($ob && ((float)$ob['cr'] != 0 || (float)$ob['d'] != 0)) {
        // تاریخ موجودی قبلی؛ اگر خالی باشد (داده‌های قدیمی) مثل قبل قدیمی‌ترین ردیف حساب می‌شود
        $obDate = trim((string)($ob['dt'] ?? '')) !== '' ? (string)$ob['dt'] : '1900-01-01';
        $rows[] = ['date' => $obDate, 'ts' => '', 'desc' => transaction_detail('opening', ['customer_id'=>$cid,'currency'=>$cur,'debit'=>$ob['d'],'credit'=>$ob['cr']]), 'kind' => 'opening',
                   'id' => (int)$ob['id'], 'c' => (float)$ob['cr'], 'd' => (float)$ob['d'], 'pend' => false, 'info' => 0.0];
      }
    } catch (Throwable $t) {}
    $dq = ''; $dqP = [];
    if ($f_from !== '') { $dq .= ' AND date>=?'; $dqP[] = $f_from; }
    if ($f_to   !== '') { $dq .= ' AND date<=?'; $dqP[] = $f_to; }
    // 2) ژورنال
    try {
      $compId = journal_company_id();
      $jList = [];
      $st = $db->prepare("SELECT * FROM journal_entries WHERE account_id=?".$dq);
      $st->execute(array_merge([$cid], $dqP));
      $jList = $st->fetchAll(PDO::FETCH_ASSOC);
      if ($compId !== '' && $cid === $compId) { // استیتمنت حساب شرکت: طرف مقابلِ تبادل مشتریان
        $st = $db->prepare("SELECT * FROM journal_entries WHERE journal_type='exchange' AND account_id<>?".$dq);
        $st->execute(array_merge([$compId], $dqP));
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) $jList[] = $r;
      }
      foreach ($jList as $r) {
        // ★ فقط طرف همین حساب در این ردیف نوشته می‌شود (تبادل: مشتری یک طرف، شرکت طرف مقابل)
        $sd = journal_sides_for_account($r, $cid, $compId);
        $isEx = ((string)($r['journal_type'] ?? 'simple') === 'exchange');
        $c = ($sd['c_cur'] === $cur) ? (float)$sd['c_amt'] : 0.0;
        $d = ($sd['d_cur'] === $cur) ? (float)$sd['d_amt'] : 0.0;
        if ($c == 0.0 && $d == 0.0) continue; // این ارز در این قید نیست
        $desc = transaction_detail('journal', $r);
        $rows[] = ['date' => (string)$r['date'], 'ts' => (string)($r['created_at'] ?? ''), 'desc' => $desc,
                   'kind' => 'journal', 'id' => (int)$r['id'], 'c' => $c, 'd' => $d,
                   'pend' => false, 'info' => 0.0];
      }
    } catch (Throwable $t) {}
    // 3) انتقالات حساب (از=بنام، به=جمع؛ نااجرا = ردیف رنگی)
    try {
      $st = $db->prepare("SELECT * FROM transactions WHERE currency=? AND (from_account=? OR to_account=?)".$dq);
      $st->execute(array_merge([$cur, $cid, $cid], $dqP));
      foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $c = (($r['to_account'] ?? '') === $cid) ? (float)$r['amount'] : 0.0;
        $d = (($r['from_account'] ?? '') === $cid) ? (float)$r['amount'] : 0.0;
        $rows[] = ['date' => (string)$r['date'], 'ts' => (string)($r['created_at'] ?? ''),
                   'desc' => transaction_detail('transaction', $r),
                   'kind' => 'trans', 'id' => (int)$r['id'], 'c' => $c, 'd' => $d,
                   'pend' => ($r['status'] ?? '') === 'pending', 'info' => 0.0];
        // ردیف‌های جدا کمیشن با نمبر معامله (برد=بنام حساب بنام + جمع شرکت ؛ رسید=جمع حساب جمع + بنام شرکت)
        $compId = journal_company_id();
        if ((float)($r['from_comm'] ?? 0) != 0) {
          if (($r['from_account'] ?? '') === $cid) $rows[] = ['date'=>(string)$r['date'],'ts'=>(string)($r['created_at']??''),'desc'=>transaction_detail('trans_dr_comm',$r),'kind'=>'trans','id'=>(int)$r['id'],'c'=>0.0,'d'=>(float)$r['from_comm'],'pend'=>($r['status']??'')==='pending','info'=>0.0];
          if ($compId !== '' && $cid === $compId) $rows[] = ['date'=>(string)$r['date'],'ts'=>(string)($r['created_at']??''),'desc'=>transaction_detail('trans_dr_comm',$r),'kind'=>'trans','id'=>(int)$r['id'],'c'=>(float)$r['from_comm'],'d'=>0.0,'pend'=>false,'info'=>0.0];
        }
        if ((float)($r['to_comm'] ?? 0) != 0) {
          if (($r['to_account'] ?? '') === $cid) $rows[] = ['date'=>(string)$r['date'],'ts'=>(string)($r['created_at']??''),'desc'=>transaction_detail('trans_cr_comm',$r),'kind'=>'trans','id'=>(int)$r['id'],'c'=>(float)$r['to_comm'],'d'=>0.0,'pend'=>($r['status']??'')==='pending','info'=>0.0];
          if ($compId !== '' && $cid === $compId) $rows[] = ['date'=>(string)$r['date'],'ts'=>(string)($r['created_at']??''),'desc'=>transaction_detail('trans_cr_comm',$r),'kind'=>'trans','id'=>(int)$r['id'],'c'=>0.0,'d'=>(float)$r['to_comm'],'pend'=>false,'info'=>0.0];
        }
      }
      // حساب شرکت: تفصیل کمیشن تمام انتقالاتی که خود شرکت طرفش نیست (برد=جمع شرکت، رسید=بنام شرکت)
      $compRow = journal_company_id();
      if ($compRow !== '' && $cid === $compRow) {
        $stc = $db->prepare("SELECT * FROM transactions WHERE (COALESCE(from_comm,0)!=0 OR COALESCE(to_comm,0)!=0) AND COALESCE(from_account,'')<>? AND COALESCE(to_account,'')<>? AND currency=?".$dq);
        $stc->execute(array_merge([$cid, $cid, $cur], $dqP));
        foreach ($stc->fetchAll(PDO::FETCH_ASSOC) as $r) {
          if ((float)$r['from_comm'] != 0) $rows[] = ['date'=>(string)$r['date'],'ts'=>(string)($r['created_at']??''),'desc'=>transaction_detail('trans_dr_comm',$r),'kind'=>'trans','id'=>(int)$r['id'],'c'=>(float)$r['from_comm'],'d'=>0.0,'pend'=>false,'info'=>0.0];
          if ((float)$r['to_comm'] != 0) $rows[] = ['date'=>(string)$r['date'],'ts'=>(string)($r['created_at']??''),'desc'=>transaction_detail('trans_cr_comm',$r),'kind'=>'trans','id'=>(int)$r['id'],'c'=>0.0,'d'=>(float)$r['to_comm'],'pend'=>false,'info'=>0.0];
        }
      }
    } catch (Throwable $t) {}
    // 4) حواله ارسالی (از=بنام send، به=جمع rec؛ لغوشده نه)
    try {
      $st = $db->prepare("SELECT * FROM sent_hawala WHERE status!='cancelled' AND (from_account=? OR to_account=?)".$dq);
      $st->execute(array_merge([$cid, $cid], $dqP));
      foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $c = 0.0; $d = 0.0;
        if (($r['from_account'] ?? '') === $cid && strtoupper((string)$r['send_currency']) === $cur) $d += (float)$r['send_amount'];
        if (($r['to_account'] ?? '') === $cid && ($r['to_account'] ?? '') !== '' && strtoupper((string)($r['rec_currency'] ?? '')) === $cur) $c += (float)($r['rec_amount'] ?? 0);
        if ($c == 0.0 && $d == 0.0) continue;
        $rows[] = ['date' => (string)$r['date'], 'ts' => (string)($r['created_at'] ?? ''),
                   'desc' => transaction_detail('sent', $r),
                   'kind' => 'sent', 'id' => (int)$r['id'], 'c' => $c, 'd' => $d, 'pend' => false, 'info' => 0.0];
      }
    } catch (Throwable $t) {}
    // 5) حواله دریافتی (از/نمایندگی=بنام همیشه؛ به=جمع فقط وقتی اجرا شده)
    try {
      $recDq=str_replace('date',"COALESCE(NULLIF(execution_date,''),date)",$dq);
      $st=$db->prepare("SELECT *,date leg_date,'d' leg FROM rec_hawala WHERE status!='cancelled' AND UPPER(send_currency)=? AND from_account=?".$dq.
        " UNION ALL SELECT *,COALESCE(NULLIF(execution_date,''),date) leg_date,'c' leg FROM rec_hawala WHERE status='done' AND UPPER(send_currency)=? AND to_account=?".$recDq);
      $st->execute(array_merge([$cur,$cid],$dqP,[$cur,$cid],$dqP));
      foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $amount=(float)$r['send_amount'];if($amount==0.0)continue;
        $credit=$r['leg']==='c';
        $rows[] = ['date'=>(string)$r['leg_date'],'ts'=>(string)($credit?($r['executed_at']?:$r['created_at']):$r['created_at']),
          'desc'=>transaction_detail('rec',$r),'kind'=>'rec','id'=>(int)$r['id'],'c'=>$credit?$amount:0.0,'d'=>$credit?0.0:$amount,
          'pend'=>$r['status']==='pending','info'=>0.0];
      }
    } catch (Throwable $t) {}
    // 6) تبادله — با همان منطق «معاوضه دوطرفه» (منبع واحد: exchange_sides_for_account)
    //    ازحساب/مشتری‌به‌مشتری: هر سمت هر دو قید (بنام ارز داده‌شده + جمع ارز گرفته‌شده)
    //    مثال خرید ۱۰۰ دالر به نرخ ۶۴ از مشتری: مشتری بنام ۱۰۰ USD و جمع ۶۴۰۰ AFN | شرکت برعکس
    try {
      $st = $db->prepare("SELECT * FROM exchanges WHERE (purchase_account=? OR sale_account=?)".$dq);
      $st->execute(array_merge([$cid, $cid], $dqP));
      foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $sd = exchange_sides_for_account($r, $cid);
        $c = (strtoupper($sd['c_cur']) === $cur) ? (float)$sd['c_amt'] : 0.0;
        $d = (strtoupper($sd['d_cur']) === $cur) ? (float)$sd['d_amt'] : 0.0;
        if ($c == 0.0 && $d == 0.0) continue;
        $xd = transaction_detail('exchange', $r);
        $rows[] = ['date' => (string)$r['date'], 'ts' => (string)($r['created_at'] ?? ''),
                   'desc' => $xd,
                   'kind' => 'exchange', 'id' => (int)$r['id'], 'c' => $c, 'd' => $d, 'pend' => false, 'info' => 0.0];
      }
    } catch (Throwable $t) {}
    // 7) چک ها (اطلاعاتی — در جمع/بنام اثر ندارد، در پاورقی «چک های نا اجرا» جمع می‌شود)
    try {
      $st = $db->prepare("SELECT * FROM cheques WHERE account_id=? AND currency=?".$dq);
      $st->execute(array_merge([$cid, $cur], $dqP));
      foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $rows[] = ['date' => (string)$r['date'], 'ts' => (string)($r['created_at'] ?? ''),
                   'desc' => transaction_detail('cheque', $r),
                   'kind' => 'cheque', 'id' => (int)$r['id'], 'c' => 0.0, 'd' => 0.0, 'pend' => false, 'info' => (float)$r['amount']];
      }
    } catch (Throwable $t) {}
  }
  // ---------- ردیف «مانده قبلی» (مجموعه بیلانس مخفی) ----------
  // وقتی فیلتر تاریخ فعال است، همه حرکات قبل از «از تاریخ» با SQL جمع می‌شوند و به‌صورت یک سطر می‌آیند
  // تا مانده حساب و بیلانس دقیقاً جور در بیاید (بدون لود کردن ردیف‌های قدیمی = فشار نیامدن به سرور).
  if ($winActive) {
    [$pc, $pd] = cs_prev_balance($cid, $cur, $f_from, $f_mod, $f_type, $f_search);
    // ★ افتتاحیهٔ قدیمی‌تر از «از تاریخ» داخل «مانده قبلی» جمع شده است؛ اما افتتاحیه‌ای که
    //   تاریخش داخل بازه باشد باید به تاریخ خودش ردیف شود (همان تاریخی که کاربر ثبت کرده).
    $rows = array_values(array_filter($rows, fn($r) => $r['kind'] !== 'opening' || (string)$r['date'] >= $f_from));
    array_unshift($rows, [
      'date' => date('Y-m-d', strtotime($f_from.' -1 day')), 'ts' => '',
      'desc' => t('مانده قبلی').' — '.t('جمع معاملات قبل از').' '.fdate($f_from),
      'kind' => 'prev', 'id' => 0, 'c' => $pc, 'd' => $pd, 'pend' => false, 'info' => 0.0,
    ]);
  }
  // فیلتر زمان + ماژول/نوعیت/واژه کلیدی
  // ردیف «مانده قبلی» همیشه می‌ماند (mastersoft: در حالت فیلتر مخفی می‌شود ولی جمع‌ها درست می‌ماند)؛
  // ردیف «موجودی قبلی» هم مثل بقیه ردیف‌ها تاریخ خودش را دارد و با همان تاریخ فیلتر می‌شود.
  $rows = array_values(array_filter($rows, fn($r) => $r['kind'] === 'prev' ? true : $inRange((string)$r['date'])));
  if ($f_mod !== '' || $f_type !== '' || $f_search !== '') $rows = array_values(array_filter($rows, fn($r) => $r['kind'] === 'prev' ? true : ($r['kind'] === 'opening' ? ($f_mod === '' && $f_type === '' && $f_search === '') : true)));
  $rowsF = array_values(array_filter($rows, $kindOf));
  // مرتب‌سازی زمانی + مانده حساب جاری (همیشه از قدیم به جدید محاسبه می‌شود)
  usort($rowsF, function ($a, $b) {
    $c = strcmp((string)$a['date'], (string)$b['date']);
    if ($c !== 0) return $c;
    return strcmp((string)$a['ts'], (string)$b['ts']);
  });
  $bal = 0.0; $sumC = 0.0; $sumD = 0.0;
  foreach ($rowsF as &$r) { $sumC += (float)$r['c']; $sumD += (float)$r['d']; $bal += (float)$r['c'] - (float)$r['d']; $r['bal'] = $bal; }
  unset($r);
  $disp = $order_type === 'z_to_a' ? array_reverse($rowsF) : $rowsF;
  $pendTx = $cust ? cs_pending_transactions($cid, $cur) : 0.0;
  $pendCh = $cust ? cs_pending_cheques($cid, $cur) : 0.0;
  // ملاحظه شد / رنگ ردیف
  $marks = [];
  try {
    $st = $db->prepare("SELECT kind,ref_id,seen,color FROM statement_marks WHERE customer_id=?");
    $st->execute([$cid]);
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $m) $marks[$m['kind'].'#'.(int)$m['ref_id']] = $m;
  } catch (Throwable $t) {}
  $kinds = cs_kinds();
  $opts = ['page' => 'reports', 'customer' => $cid, 'statement_currency' => $cur, 'order_type' => $order_type,
           'module' => $f_mod, 'amount_type' => $f_type, '_search' => $f_search, 'from' => $f_from, 'to' => $f_to];
  $allUrl  = '?page=reports&customer='.urlencode($cid).'&statement_currency='.urlencode($cur).($f_all ? '' : '&all=1');
  $allHint = $f_all ? t('نمایش دو ماه اخیر') : t('نمایش همه معاملات');
?>
<div class="crumbs"><?= t('گزارشات') ?> | <b><?= t('استیتمنت مشتری') ?></b><?= $cust ? ' — '.e($cust['code'].' '.$cust['firstname'].' '.$cust['lastname']) : '' ?></div>

<div class="filter-card mb-2 no-print"><form class="row g-2" method="get">
<input type="hidden" name="page" value="reports">
<input type="hidden" name="customer" value="<?= e($cid) ?>">
<?php if ($f_all) { ?><input type="hidden" name="all" value="1"><?php } ?>
<div class="col-md-3"><label><?= t('تاپ کلید (مشتری)') ?></label>
<select name="customer" class="form-select pill-input" onchange="this.form.submit()">
<?php foreach ($allCust as $c) { $s = ((string)$c['id'] === $cid) ? 'selected' : ''; echo "<option value='".e($c['id'])."' $s>".e($c['code'].' '.$c['firstname'].' '.$c['lastname'])."</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('واژه کلیدی') ?></label><input name="_search" value="<?= e($f_search) ?>" class="form-control pill-input" placeholder="<?= t('واژه کلیدی') ?>"></div>
<div class="col-md-2"><label><?= t('ترتیب') ?></label><select name="order_type" class="form-select pill-input">
<option value="z_to_a" <?= $order_type === 'z_to_a' ? 'selected' : '' ?>><?= t('جدید به قدیم') ?></option>
<option value="a_to_z" <?= $order_type === 'a_to_z' ? 'selected' : '' ?>><?= t('قدیم به جدید') ?></option>
</select></div>
<div class="col-md-2"><label><?= t('ماژول') ?></label><select name="module" class="form-select pill-input">
<?php foreach (cs_modules() as $k => $lbl) { $s = ($f_mod === $k) ? 'selected' : ''; echo "<option value='".e($k)."' $s>".e($lbl)."</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('نوعیت') ?></label><select name="amount_type" class="form-select pill-input">
<option value=""><?= t('همه') ?></option>
<option value="debit" <?= $f_type === 'debit' ? 'selected' : '' ?>><?= t('بنام') ?></option>
<option value="credit" <?= $f_type === 'credit' ? 'selected' : '' ?>><?= t('جمع') ?></option>
</select></div>
<div class="col-md-2"><label><?= t('واحد پول') ?></label><select name="statement_currency" class="form-select pill-input">
<?php foreach ($currs as $c) { $s = ($c['code'] === $cur) ? 'selected' : ''; echo "<option value='".e($c['code'])."' $s>".e($c['name_fa'])."</option>"; } ?>
</select></div>
<div class="col-md-2"><label><?= t('از تاریخ') ?></label><input type="date" name="from" value="<?= e($f_from) ?>" class="form-control pill-input"></div>
<div class="col-md-2"><label><?= t('الی تاریخ') ?></label><input type="date" name="to" value="<?= e($f_to) ?>" class="form-control pill-input"></div>
<div class="col-md-2 d-flex align-items-end gap-2">
<button class="btn-search"><?= t('جستجو') ?></button>
<button type="button" class="btn btn-light rounded-pill" data-sarafi-print data-print-table="#custStmtTable" data-print-title="<?= t('استیتمنت مشتری') ?>">🖨</button>
<a class="btn btn-light rounded-pill<?= $f_all ? ' border border-primary' : '' ?>" href="<?= e($allUrl) ?>" title="<?= e($allHint) ?>">👁</a>
</div>
</form></div>

<?php if ($cust) { ?>
<div class="list-card mb-2">
<table style="width:100%"><tr>
<td style="width:33.33%"><strong style="font-size:20px"><?= e($cust['firstname'].' '.$cust['lastname']) ?></strong></td>
<td style="width:33.33%"><strong><?= t('واحد پول') ?>:</strong> <?= e($curName) ?></td>
<td style="width:33.33%"><strong><?= t('تاریخ') ?>:</strong> <?= e(fdate(date('Y-m-d'))) ?> | <?= e(date('Y-m-d')) ?></td>
</tr><tr>
<td><strong><?= t('آدرس') ?>:</strong> <?= e($cust['address'] ?? '') ?></td>
<td><strong><?= t('اپیل ادریس') ?>:</strong> <?= e($cust['email'] ?? '') ?></td>
<td><strong><?= t('موبایل') ?>:</strong> <?= e($cust['phone'] ?? '') ?></td>
</tr></table>
</div>
<?php } ?>

<div class="row mb-2 text-center text-white fw-bold" style="background:#181c32;border-radius:6px;overflow:hidden">
<div class="col-md-4 p-2"><?= t('توتل جمع') ?>: <span id="stmtCredit"><?= fa_num($sumC) ?></span> <?= e($cur) ?></div>
<div class="col-md-4 p-2"><?= t('مانده حساب') ?>: <span id="stmtBalance"><?= fa_num($bal) ?></span> <?= e($cur) ?></div>
<div class="col-md-4 p-2"><?= t('توتل بنام') ?>: <span id="stmtDebit"><?= fa_num($sumD) ?></span> <?= e($cur) ?></div>
</div>

<div class="list-card">
<div class="table-responsive"><table class="table table-bordered peach-table" id="custStmtTable">
<thead><tr class="text-center">
<th class="bg-dark text-white">#</th>
<th class="bg-dark text-white"><?= t('تاریخ') ?></th>
<th class="bg-dark text-white"><?= t('ماژول') ?></th>
<th class="bg-dark text-white"><?= t('جزئیات') ?></th>
<th class="bg-dark text-white"><?= t('جمع') ?></th>
<th class="bg-dark text-white"><?= t('بنام') ?></th>
<th class="bg-dark text-white"><?= t('مانده حساب') ?></th>
<th class="bg-dark text-white no-print"><?= t('ملاحظه شد') ?></th>
<th class="bg-dark text-white no-print">Color</th>
<th class="bg-dark text-white no-print"><?= t('حذف') ?></th>
</tr></thead>
<tbody>
<?php if (!$disp) { ?>
<tr><td colspan="10" class="text-center text-muted"><?= t('معلوماتی نیست') ?></td></tr>
<?php } ?>
<?php $n = 1; foreach ($disp as $r) {
  $k = $kinds[$r['kind']] ?? ['label' => $r['kind'], 'link' => '', 'del' => ''];
  $m = $marks[$r['kind'].'#'.(int)$r['id']] ?? null;
  $bg = trim((string)($m['color'] ?? ''));
  $b = (float)$r['bal'];
?>
<tr class="<?= $r['pend'] ? 'bg-pending-row' : '' ?>" <?= $bg !== '' && $bg !== '#ffffff' ? 'style="background:'.e($bg).' !important"' : '' ?>>
<td><?php if ($k['link'] !== '') { ?><a target="_blank" href="<?= e($k['link']) ?>"><?= $n ?></a><?php } else { echo $n; } $n++; ?></td>
<td><b><?= e(fdate($r['date'])) ?></b><?= time_badge($r['ts']) ?></td>
<td><?= e($k['label']) ?><?= $r['pend'] ? ' <span class="badge bg-warning text-dark">'.t('نا اجرا').'</span>' : '' ?></td>
<td class="tx-detail"><?= e($r['desc']) ?></td>
<td class="green amt"><?= $r['c'] ? fa_num($r['c']).' '.e($cur) : ($r['info'] ? fa_num($r['info']).' '.e($cur) : '—') ?></td>
<td class="red amt"><?= $r['d'] ? fa_num($r['d']).' '.e($cur) : '—' ?></td>
<td class="amt fw-bold <?= $b < 0 ? 'red' : 'green' ?>"><?= fa_num($b).' '.e($cur) ?></td>
<td class="no-print text-center"><?php if ($canWrite && (int)$r['id'] > 0) { ?><input type="checkbox" class="stmt-seen" data-kind="<?= e($r['kind']) ?>" data-id="<?= (int)$r['id'] ?>" data-cust="<?= e($cid) ?>" <?= !empty($m['seen']) ? 'checked' : '' ?>><?php } ?></td>
<td class="no-print text-center"><?php if ($canWrite && (int)$r['id'] > 0) { ?><input type="color" class="stmt-color" style="width:40px" data-kind="<?= e($r['kind']) ?>" data-id="<?= (int)$r['id'] ?>" data-cust="<?= e($cid) ?>" value="<?= e($bg !== '' ? $bg : '#ffffff') ?>"><?php } ?></td>
<td class="no-print text-center"><?php if ($canWrite && $k['del'] !== '' && (int)$r['id'] > 0) { ?><a class="del" title="<?= t('حذف؟') ?>" href="api/delete.php?t=<?= e($k['del']) ?>&id=<?= (int)$r['id'] ?>" data-confirm="<?= t('حذف؟') ?>">🗑</a><?php } ?></td>
</tr>
<?php } ?>
</tbody>
<tfoot>
<tr class="totals-row text-center">
<td colspan="4"><?= t('جمله') ?></td>
<td class="green"><?= fa_num($sumC) ?> <?= e($cur) ?></td>
<td class="red"><?= fa_num($sumD) ?> <?= e($cur) ?></td>
<td class="fw-bold"><?= fa_num($bal) ?> <?= e($cur) ?></td>
<td colspan="3"></td>
</tr>
<tr class="text-center">
<td colspan="4" class="fw-bold" style="color:#9a2409"><?= t('معاملات نا اجرا') ?></td>
<td></td><td></td>
<td class="fw-bold" style="color:#9a2409"><?= fa_num($pendTx) ?> <?= e($cur) ?></td>
<td colspan="3"></td>
</tr>
<tr class="text-center">
<td colspan="4" class="fw-bold"><?= t('چک های نا اجرا') ?></td>
<td></td><td></td>
<td class="fw-bold <?= $pendCh < 0 ? 'red' : 'green' ?>"><?= fa_num($pendCh) ?> <?= e($cur) ?></td>
<td colspan="3"></td>
</tr>
</tfoot>
</table></div>
<?php if ($winActive) { ?><div class="small text-muted mt-2"><?= t('نمایش معاملات از') ?> <b><?= e(fdate($f_from)) ?></b> <?= t('الی') ?> <b><?= e(fdate($f_to)) ?></b> — <?= t('برای دیدن همه معاملات دکمه 👁 را بزنید') ?></div><?php } ?>
<div class="small text-muted mt-2"><?= t('تعداد ردیف') ?>: <b><?= count($disp) ?></b> — <?= t('ملاحظه شد') ?> / Color <?= t('مثل mastersoft') ?></div>
</div>

<?php if ($canWrite) { ?>
<script>
// ملاحظه شد + رنگ ردیف (statement_marks) — عیناً mastersoft
(function(){
  function post(o){
    var b=new URLSearchParams(); for(var k in o) b.append(k,o[k]);
    return fetch('api/mark_statement.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:b});
  }
  document.addEventListener('change',function(e){
    var t=e.target;
    if(t.classList && t.classList.contains('stmt-seen')){
      post({kind:t.dataset.kind,id:t.dataset.id,customer:t.dataset.cust,seen:t.checked?1:0});
    }
    if(t.classList && t.classList.contains('stmt-color')){
      post({kind:t.dataset.kind,id:t.dataset.id,customer:t.dataset.cust,color:t.value});
      var tr=t.closest('tr'); if(tr) tr.style.background=t.value;
    }
  });
})();
</script>
<?php } ?>
<?php } // end function
