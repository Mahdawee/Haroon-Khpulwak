<?php
// =====================================================================
// lib/reports.php — منطق گزارشات mastersoft برای پروژه SARAFI
//   • report_daily_profit_loss()  → گزارش مفاد و نقص روزمره
//        ساختار mastersoft: برای هر روز ۳ ردیف (سرمایه | نرخ | تبادله) + مفاد/نقص + تفاوت
//   • report_income_statement()   → صورت حساب مفاد ضرر (مدغم / انکم استیتمنت)
//        جدول درآمدها (تبادله + کمیشن) و جدول مصارف (به تفکیک شاخه) + مفاد خالص
// ارزهای فعال عیناً مثل pages/profit_loss.php همین پروژه.
// =====================================================================
declare(strict_types=1);
require_once __DIR__.'/balance.php'; // journal_row_sides()/ledger_matrix()

/** ارزهای فعال سیستم (همان لیست profit_loss.php) */
function report_currencies(): array {
  $out = [];
  foreach (currency_list() as $c) {
    if (in_array($c['code'], ['USD','AFN','PKR','EUR','TOMAN','AED'], true)) $out[] = $c;
  }
  return $out;
}

/** ردیف‌های دفتر کل با تاریخ — همان منابع ledger_sums() ولی تاریخ‌دار */
function report_ledger_rows(): array {
  $db = db();
  $rows = [];
  // موجودی افتتاحیه (قبل از هر تاریخ)
  try {
    foreach ($db->query("SELECT currency,debit,credit FROM opening_balances")->fetchAll(PDO::FETCH_ASSOC) as $r) {
      $rows[] = ['date' => '0000-01-01', 'cur' => (string)$r['currency'], 'd' => (float)$r['debit'], 'c' => (float)$r['credit']];
    }
  } catch (Throwable $t) {}
  // ژورنال: debit=بنام ، credit=جمع — با همان منطق «نوع ورودی» (منبع واحد: journal_sides_for_account)
  //   ساده: یک طرف روی حساب خودش | تبادل: طرف مشتری + طرف شرکت (جمع→برد شرکت ، بنام→کاسته از شرکت)
  try {
    $pushSide = function (array $sd, string $date) use (&$rows) {
      if ($sd['d_cur'] !== '' && $sd['d_amt']) $rows[] = ['date' => $date, 'cur' => $sd['d_cur'], 'd' => (float)$sd['d_amt'], 'c' => 0.0];
      if ($sd['c_cur'] !== '' && $sd['c_amt']) $rows[] = ['date' => $date, 'cur' => $sd['c_cur'], 'd' => 0.0, 'c' => (float)$sd['c_amt']];
    };
    foreach ($db->query("SELECT * FROM journal_entries")->fetchAll(PDO::FETCH_ASSOC) as $r) {
      $acc  = (string)($r['account_id'] ?? '');
      $pushSide(journal_sides_for_account($r, $acc), (string)$r['date']);
      if (($r['journal_type'] ?? 'simple') === 'exchange') {
        $comp = journal_company_id();
        if ($comp !== '' && $acc !== $comp) $pushSide(journal_sides_for_account($r, $comp), (string)$r['date']);
      }
    }
  } catch (Throwable $t) {}
  // حواله ارسالی: از=بنام ، به=جمع (جمع فقط وقتی «به حساب» دارد — وگرنه اعتبار شبح است)
  try {
    foreach ($db->query("SELECT date,send_currency,send_amount,rec_currency,rec_amount,to_account FROM sent_hawala WHERE status!='cancelled'")->fetchAll(PDO::FETCH_ASSOC) as $r) {
      if (!empty($r['send_currency'])) $rows[] = ['date' => (string)$r['date'], 'cur' => (string)$r['send_currency'], 'd' => (float)$r['send_amount'], 'c' => 0.0];
      if (!empty($r['to_account']) && !empty($r['rec_currency']))  $rows[] = ['date' => (string)$r['date'], 'cur' => (string)$r['rec_currency'], 'd' => 0.0, 'c' => (float)($r['rec_amount'] ?? 0)];
    }
  } catch (Throwable $t) {}
  // حواله دریافتی: نماینده همیشه بنام ، جمع فقط وقتی done
  try {
    foreach ($db->query("SELECT date,execution_date,send_currency,send_amount,status,to_account FROM rec_hawala WHERE status!='cancelled'")->fetchAll(PDO::FETCH_ASSOC) as $r) {
      if (empty($r['send_currency'])) continue;
      $done = ($r['status'] ?? '') === 'done' && !empty($r['to_account']);
      $rows[] = ['date' => (string)$r['date'], 'cur' => (string)$r['send_currency'], 'd' => (float)$r['send_amount'], 'c' => 0.0];
      if($done) $rows[]=['date'=>rec_effective_execution_date($r),'cur'=>(string)$r['send_currency'],'d'=>0.0,'c'=>(float)$r['send_amount']];
    }
  } catch (Throwable $t) {}
  // تبادله — با همان منطق «معاوضه دوطرفه» (منبع واحد: exchange_system_legs)
  try {
    foreach ($db->query("SELECT * FROM exchanges")->fetchAll(PDO::FETCH_ASSOC) as $r) {
      foreach (exchange_system_legs($r) as $leg) {
        $rows[] = ['date' => (string)$r['date'], 'cur' => (string)$leg['cur'], 'd' => (float)$leg['d'], 'c' => (float)$leg['c']];
      }
    }
  } catch (Throwable $t) {}
  // مصارف: خروج از صندوق (بنام)
  try {
    foreach ($db->query("SELECT date,currency1,amount1,currency2,amount2 FROM expenses")->fetchAll(PDO::FETCH_ASSOC) as $r) {
      if (!empty($r['currency1'])) $rows[] = ['date' => (string)$r['date'], 'cur' => (string)$r['currency1'], 'd' => (float)$r['amount1'], 'c' => 0.0];
      if (!empty($r['currency2'])) $rows[] = ['date' => (string)$r['date'], 'cur' => (string)$r['currency2'], 'd' => (float)$r['amount2'], 'c' => 0.0];
    }
  } catch (Throwable $t) {}
  return $rows;
}

/** نرخ یک ارز در یک روز — نرخ گل صبح اگر ثبت شده باشد، وگرنه نرخ جدول اسعار */
function report_day_rate(string $cur, string $date): float {
  static $cache = [];
  $k = $cur.'|'.$date;
  if (array_key_exists($k, $cache)) return $cache[$k];
  $rate = 0.0;
  try {
    $st = db()->prepare("SELECT rate FROM morning_rates WHERE currency=? AND date=? ORDER BY id DESC LIMIT 1");
    $st->execute([$cur, $date]);
    $rate = (float)($st->fetchColumn() ?: 0);
  } catch (Throwable $t) {}
  if ($rate <= 0) {
    foreach (currency_list() as $c) { if ($c['code'] === $cur) { $rate = (float)$c['rate_to_usd']; break; } }
  }
  return $cache[$k] = $rate;
}

/**
 * داده گزارش مفاد و نقص روزمره — عیناً ساختار mastersoft:
 *   هر روز: amounts (سرمایه به تفکیک ارز) | rates (نرخ) | amounts_converted (تبادله) | profit_loss | difference
 * difference = مفاد امروز − مفاد روز قبل (دقیقاً فرمول mastersoft)
 */
function report_daily_profit_loss(string $from, string $to, string $search = ''): array {
  $db = db();
  $curs = report_currencies();
  $codes = array_map(fn($c) => $c['code'], $curs);
  $rateOf = [];
  foreach ($curs as $c) $rateOf[$c['code']] = ['rate' => (float)$c['rate_to_usd'], 'formula' => (string)$c['formula']];

  // ---- سرمایه (equity) تا هر روز: یک پاس روی کل دفتر کل ----
  $running = [];
  $rows = report_ledger_rows();
  usort($rows, fn($a, $b) => strcmp($a['date'], $b['date']));
  $equityByDay = [];

  // ---- تبادله هر روز: حجم + مفاد/نقص ----
  $exByDay = [];
  $sql = "SELECT date,purchase_currency,purchase_amount,sale_currency,sale_amount,profit_loss,profit_status FROM exchanges WHERE date>=? AND date<=?";
  $p = [$from, $to];
  if ($search !== '') { $sql .= " AND description LIKE ?"; $p[] = '%'.$search.'%'; }
  $st = $db->prepare($sql); $st->execute($p);
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
    $d = (string)$r['date'];
    if (!isset($exByDay[$d])) $exByDay[$d] = ['vol' => [], 'pl' => 0.0];
    $pc = (string)$r['purchase_currency']; $sc = (string)$r['sale_currency'];
    if ($pc !== '') $exByDay[$d]['vol'][$pc] = ($exByDay[$d]['vol'][$pc] ?? 0) + (float)$r['purchase_amount'];
    if ($sc !== '') $exByDay[$d]['vol'][$sc] = ($exByDay[$d]['vol'][$sc] ?? 0) + (float)$r['sale_amount'];
    // مفاد/نقص روز به واحد مشترک (طبق نرخ همان روز)
    $pst = (string)($r['profit_status'] ?? '');
    if ($pst === '') $pst = ((float)$r['profit_loss']) > 0 ? 'profit' : 'neutral';
    $sign = $pst === 'loss' ? -1.0 : ($pst === 'profit' ? 1.0 : 0.0);
    $plCur = $sc !== '' ? $sc : $pc;
    $rr = $rateOf[$plCur] ?? null;
    $plVal = $sign * (float)$r['profit_loss'];
    if ($rr) $plVal = ($rr['formula'] === 'divide' && $rr['rate'] > 0) ? $plVal / $rr['rate'] : $plVal * ($rr['rate'] ?: 1);
    $exByDay[$d]['pl'] += $plVal;
  }

  // ---- روزهای گزارش: هر روزی که فعالیت دارد ----
  $dates = [];
  foreach ($rows as $r) { $d = (string)$r['date']; if ($d >= $from && $d <= $to && $d !== '0000-01-01') $dates[$d] = true; }
  foreach (array_keys($exByDay) as $d) $dates[$d] = true;
  $dates = array_keys($dates); sort($dates);

  // محاسبه سرمایه پایان هر روز (cumulative، مرتب بر اساس تاریخ)
  $i = 0; $n = count($rows);
  foreach ($dates as $d) {
    while ($i < $n && strcmp((string)$rows[$i]['date'], $d) <= 0) {
      $cur = (string)$rows[$i]['cur'];
      if (!isset($running[$cur])) $running[$cur] = 0.0;
      $running[$cur] += (float)$rows[$i]['c'] - (float)$rows[$i]['d'];
      $i++;
    }
    $amounts = [];
    foreach ($codes as $code) $amounts[$code] = round($running[$code] ?? 0, 2);
    $equityByDay[$d] = $amounts;
  }

  // ---- ساخت ردیف‌های گزارش + تفاوت (mastersoft) ----
  $out = []; $prevPl = 0.0; $first = true;
  foreach ($dates as $d) {
    $rates = []; $conv = [];
    foreach ($codes as $code) {
      $rates[$code] = report_day_rate($code, $d);
      $vol = (float)($exByDay[$d]['vol'][$code] ?? 0);
      // حجم تبادله به واحد مشترک (طبق نرخ و فارمول همان ارز)
      $rr = $rateOf[$code] ?? null;
      $conv[$code] = round($vol, 2);
    }
    $pl = round((float)($exByDay[$d]['pl'] ?? 0), 2);
    $difference = $first ? 0.0 : round($pl - $prevPl, 2);
    $out[] = [
      'event_date' => $d,
      'amounts' => $equityByDay[$d] ?? array_fill_keys($codes, 0),
      'rates' => $rates,
      'amounts_converted' => $conv,
      'profit_loss' => $pl,
      'difference' => $difference,
    ];
    $prevPl = $pl; $first = false;
  }
  return $out;
}

/**
 * داده صورت حساب مفاد ضرر (مدغم) — عیناً mastersoft:
 *   درآمدها: ۱) درآمد تبادله  ۲) درآمد کمیشن  → جمع درآمد
 *   مصارف: مجموع هر شاخه مصارف به تفکیک ارز   → جمع مصارف
 *   مفاد خالص = جمع درآمد − جمع مصارف
 */
function report_income_statement(string $from, string $to): array {
  $db = db();
  $curs = report_currencies();
  $codes = array_map(fn($c) => $c['code'], $curs);
  $zero = function() use ($codes) { $a = []; foreach ($codes as $c) $a[$c] = 0.0; return $a; };

  $incomeExchange = $zero();
  $incomeCommission = $zero();
  $expenses = []; $expenseTotals = $zero(); $incomeTotals = $zero();

  // ---- درآمد تبادله: مفاد − نقص به تفکیک ارز ----
  $sql = "SELECT sale_currency sc,purchase_currency pc,profit_loss,profit_status FROM exchanges WHERE 1=1";
  $p = [];
  if ($from !== '') { $sql .= " AND date>=?"; $p[] = $from; }
  if ($to !== '')   { $sql .= " AND date<=?"; $p[] = $to; }
  $st = $db->prepare($sql); $st->execute($p);
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
    $cur = (string)($r['sc'] ?: $r['pc']);
    if (!isset($incomeExchange[$cur])) continue;
    $pst = (string)($r['profit_status'] ?? '');
    if ($pst === '') $pst = ((float)$r['profit_loss']) > 0 ? 'profit' : 'neutral';
    $sign = $pst === 'loss' ? -1.0 : ($pst === 'profit' ? 1.0 : 0.0);
    $incomeExchange[$cur] += $sign * (float)$r['profit_loss'];
  }
  // ---- درآمد کمیشن: مجموع کمیشن CR/DR حواله‌ها (مثل profit_loss.php) ----
  foreach (['sent_hawala', 'rec_hawala'] as $tbl) {
    $sql = "SELECT cr_comm_cur cc,SUM(cr_comm) sc, dr_comm_cur dc,SUM(dr_comm) sd FROM $tbl WHERE status!='cancelled'";
    $p = [];
    if ($from !== '') { $sql .= " AND date>=?"; $p[] = $from; }
    if ($to !== '')   { $sql .= " AND date<=?"; $p[] = $to; }
    $sql .= " GROUP BY cr_comm_cur, dr_comm_cur";
    $st = $db->prepare($sql); $st->execute($p);
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
      $cc = (string)$r['cc']; $dc = (string)$r['dc'];
      if (isset($incomeCommission[$cc])) $incomeCommission[$cc] += (float)$r['sc'];
      if (isset($incomeCommission[$dc])) $incomeCommission[$dc] += (float)$r['sd'];
    }
  }
  // ---- مصارف: به تفکیک شاخه (category) و ارز ----
  $sql = "SELECT COALESCE(NULLIF(category,''),'other') cat, currency1 c1, SUM(amount1) a1, currency2 c2, SUM(amount2) a2 FROM expenses WHERE 1=1";
  $p = [];
  if ($from !== '') { $sql .= " AND date>=?"; $p[] = $from; }
  if ($to !== '')   { $sql .= " AND date<=?"; $p[] = $to; }
  $sql .= " GROUP BY cat, currency1, currency2";
  $st = $db->prepare($sql); $st->execute($p);
  $catNames = [];
  try { foreach ($db->query("SELECT name FROM expense_categories")->fetchAll(PDO::FETCH_ASSOC) as $c) $catNames[strtolower($c['name'])] = $c['name']; } catch (Throwable $t) {}
  foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
    $cat = (string)$r['cat'];
    if (!isset($expenses[$cat])) $expenses[$cat] = $zero();
    foreach ([[(string)$r['c1'], (float)$r['a1']], [(string)$r['c2'], (float)$r['a2']]] as [$cur, $amt]) {
      if ($cur === '' || $amt == 0.0) continue;
      if (isset($expenses[$cat][$cur])) $expenses[$cat][$cur] += $amt;
      if (isset($expenseTotals[$cur])) $expenseTotals[$cur] += $amt;
    }
  }
  foreach ($codes as $c) $incomeTotals[$c] = $incomeExchange[$c] + $incomeCommission[$c];
  $net = [];
  foreach ($codes as $c) $net[$c] = $incomeTotals[$c] - $expenseTotals[$c];
  return [
    'exchange' => $incomeExchange,
    'commission' => $incomeCommission,
    'income_total' => $incomeTotals,
    'expense_categories' => $expenses,
    'expense_total' => $expenseTotals,
    'net' => $net,
    'cat_names' => $catNames,
  ];
}
