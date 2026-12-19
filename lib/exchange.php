<?php
// =====================================================================
// lib/exchange.php — منطق کامل «تبادله» بر اساس mastersoft
//   * نرخ بازار (Rate Default) از نرخ اسعار محاسبه می‌شود
//   * محاسبه خودکار مبلغ سمت مقابل با فارمول ضرب/تقسیم
//   * محاسبه «مفاد/نقص» + وضعیت (profit / loss / neutral)
//   * قانون حساب‌ها: نقد=شرکت | ازحساب=یک‌طرف شرکت | مشتری‌به‌مشتری=دو مشتری
// همه توابع خالص (pure) هستند تا هم پاپ‌آپ و هم API از یک منبع استفاده کنند.
// =====================================================================
declare(strict_types=1);

/** انواع تبادله — مثل mastersoft */
function ex_types(): array {
  return [
    'cash_exchange'     => 'نقده',
    'account_exchange'  => 'تبادله ازحساب',
    'client_to_client'  => 'مشتری‌به‌مشتری',
  ];
}
function ex_type_label(string $t): string {
  $m = ex_types();
  return $m[$t] ?? $t;
}

/** نوعیت معامله — خرید / فروش */
function ex_sale_purchases(): array {
  // buy_sell = مقدار قدیمی همین پروژه برای «خرید» (برای سازگاری داده‌های قبلی)
  return ['purchase' => 'خرید', 'sale' => 'فروش', 'buy_sell' => 'خرید'];
}
function ex_sp_label(string $t): string {
  $m = ex_sale_purchases();
  return $m[$t] ?? $t;
}

/** فارمول محاسبه — مثل mastersoft: ضرب / تقسیم */
function ex_formulas(): array {
  return ['multiply' => 'ضرب', 'divide' => 'تقسیم'];
}

/** نرخ و فارمول یک ارز از جدول currencies */
function ex_currency_rate(string $code): array {
  static $map = null;
  if ($map === null) {
    $map = [];
    try {
      foreach (currency_list() as $c) {
        $map[$c['code']] = ['rate' => (float)$c['rate_to_usd'], 'formula' => (string)($c['formula'] ?? 'multiply'), 'is_higher' => (int)($c['is_higher'] ?? 0)];
      }
    } catch (Throwable $t) {}
  }
  return $map[$code] ?? ['rate' => 0.0, 'formula' => 'multiply'];
}

/** مقدار یک ارز به واحد پایه (همان فرمول to_usd در balance.php) */
function ex_to_base(float $amount, float $rate, string $formula): float {
  if ($rate == 0.0) return 0.0;
  return $formula === 'multiply' ? $amount * $rate : $amount / $rate;
}

/** عکس ex_to_base: از واحد پایه به مقدار یک ارز */
function ex_from_base(float $base, float $rate, string $formula): float {
  if ($rate == 0.0) return 0.0;
  return $formula === 'multiply' ? $base / $rate : $base * $rate;
}

/** همه ارزها به‌صورت map (برای محاسبه ارزش هر ارز نسبت به واحد پایه) */
function ex_rates_map(): array {
  static $m = null;
  if ($m !== null) return $m;
  $m = [];
  try {
    foreach (currency_list() as $c) {
      $m[(string)$c['code']] = ['rate' => (float)$c['rate_to_usd'], 'formula' => (string)($c['formula'] ?? 'multiply'), 'is_higher' => (int)($c['is_higher'] ?? 0)];
    }
  } catch (Throwable $t) {}
  return $m;
}

/** ارز‌محور سیستم: از تنظیمات base_currency؛ عقب‌افتادن به تشخیص قدیمی (نرخ ۱ و نبودن فلگ بالاتر) */
function ex_base_code(): string {
  $saved = '';
  try { $saved = trim((string)db()->query("SELECT v FROM settings WHERE k='base_currency'")->fetchColumn()); } catch (Throwable $t) {}
  $map = ex_rates_map();
  if ($saved !== '' && isset($map[$saved])) return $saved;
  foreach ($map as $code => $c) {
    if (abs($c['rate'] - 1.0) < 0.0000001 && !($c['is_higher'] ?? ($c['formula'] === 'multiply'))) return (string)$code;
  }
  return 'AFN';
}

/**
 * تعویض ارز‌محور: نرخ ذخیره‌شدهٔ همهٔ ارزها بازمقیاس می‌شود تا قیمت هر ارز
 * با محور جدید همان ارزش واقعی قبلی را داشته باشد (P_new(c) = P_old(c) / P_old(newBase)).
 * قرارداد ذخیره: بالاتر → نرخ=قیمت ۱ واحد به محور ؛ پایین‌تر → نرخ=چند واحد در ۱ واحد محور
 * (مثال پایین‌تر: «۶۸ افغانی در ۱ دالر» → ردیف AFN با محور USD نرخش ۶۸، بدون فلگ).
 */
function currency_set_base(string $newBase): bool {
  $db = db(); $newBase = strtoupper(trim($newBase));
  if ($newBase === '') return false;
  $all = $db->query("SELECT code,rate_to_usd,is_higher FROM currencies")->fetchAll(PDO::FETCH_ASSOC);
  $codes = array_column($all, 'code');
  if (!in_array($newBase, $codes, true)) return false;
  $old = '';
  try { $old = trim((string)$db->query("SELECT v FROM settings WHERE k='base_currency'")->fetchColumn()); } catch (Throwable $t) {}
  if ($old === '') { // عقب‌افتادن: ردیفی با نرخ ۱ و بدون فلگ
    foreach ($all as $c) { if (abs((float)$c['rate_to_usd'] - 1.0) < 1e-9 && !(int)$c['is_higher']) { $old = (string)$c['code']; break; } }
  }
  if ($old === '') $old = (string)($codes[0] ?? '');
  if ($old === $newBase) return true; // درخواست تکراری — داده‌ای عوض نشود
  $P = function (array $c) use ($old): float {
    if ((string)$c['code'] === $old) return 1.0;
    $r = (float)$c['rate_to_usd'];
    if ($r <= 0) return 0.0;
    return ((int)$c['is_higher'] === 1) ? $r : 1.0 / $r;
  };
  $row = null; foreach ($all as $c) { if ((string)$c['code'] === $newBase) { $row = $c; break; } }
  $pb = $row ? $P($row) : 0.0;
  if ($pb <= 0) return false;
  $upd = $db->prepare("UPDATE currencies SET is_higher=?, rate_to_usd=?, formula=? WHERE code=?");
  foreach ($all as $c) {
    $code = (string)$c['code'];
    if ($code === $newBase) { $upd->execute([0, 1, 'divide', $code]); continue; }
    $p = $P($c);
    if ($p <= 0) { $hi=(int)$c['is_higher']; $upd->execute([$hi, (float)$c['rate_to_usd'], $hi?'multiply':'divide', $code]); continue; }
    $nu = $p / $pb;
    $nu >= 1.0 ? $upd->execute([1, $nu, 'multiply', $code]) : $upd->execute([0, 1.0 / $nu, 'divide', $code]);
  }
  $db->exec("INSERT INTO settings(k,v) VALUES('base_currency',".$db->quote($newBase).") ON CONFLICT(k) DO UPDATE SET v=excluded.v");
  return true;
}

/**
 * ارزش ۱ واحد هر ارز به ارز‌محور — بر اساس فلگ «بالاتر از ارز‌محور»:
 *   is_higher=۱ → نرخ ذخیره‌شده خود قیمت است (۱ واحد = نرخ واحد محور)
 *   is_higher=۰ → نرخ = چند واحد این ارز در ۱ واحد محور → قیمت = ۱ ÷ نرخ
 * اگر نرخ ارز در جدول تعیین نشده باشد (۰) → ۰ برمی‌گردد (نرخ حدسی ساخته نمی‌شود).
 */
function ex_unit_in_base(string $code): float {
  $map = ex_rates_map();
  if ($code === '') return 0.0;
  if ($code === ex_base_code()) return 1.0;
  if (!isset($map[$code])) return 0.0;
  $c = $map[$code];
  if ($c['rate'] <= 0) return 0.0;
  $hi = (int)($c['is_higher'] ?? ($c['formula'] === 'multiply' ? 1 : 0)) === 1;
  return $hi ? $c['rate'] : 1.0 / $c['rate'];
}

/**
 * نسبت ارزش یک واحد «ارز خرید» به «ارز فروش»:
 *   ۱ واحد ارز خرید = ratio واحد ارز فروش
 * مبنای تعیین جهت فارمول (ضرب/تقسیم) و نرخ بازار است.
 */
function ex_ratio(string $purchase_cur, string $sale_cur): float {
  $p = ex_unit_in_base($purchase_cur);
  $s = ex_unit_in_base($sale_cur);
  if ($p <= 0.0 || $s <= 0.0) return 0.0;
  return $p / $s;
}

/**
 * نرخ بازار بین دو ارز = نسبت ارزش دو ارز، همیشه بزرگ‌تر یا مساوی ۱
 * (چون جهت فارمول با ex_auto_formula تعیین می‌شود، همین یک عدد برای هر دو جهت کافی است).
 * اگر نرخ یکی از ارزها در جدول تعیین نشده باشد → ۰ (نرخ را کاربر وارد می‌کند).
 */
function ex_market_rate(string $purchase_cur, string $sale_cur): float {
  $ratio = ex_ratio($purchase_cur, $sale_cur);
  if ($ratio <= 0.0) return 0.0;
  return round(max($ratio, 1.0 / $ratio), 6);
}

/**
 * جهت درست فارمول برای یک جفت ارز (تنها همین دو حالت منطقی است):
 *   ارز خرید قوی‌تر از ارز فروش  → multiply   (مبلغ فروش = مبلغ خرید × نرخ)
 *   ارز خرید ضعیف‌تر از ارز فروش → divide     (مبلغ فروش = مبلغ خرید ÷ نرخ)
 * نرخ در هر دو حالت همان ex_market_rate (بزرگ‌تر یا مساوی ۱) است؛
 * پس با فارمول درست، «تایپ مبلغ خرید» همیشه مستقیم به مبلغ فروش تبدیل می‌شود.
 */
function ex_auto_formula(string $purchase_cur, string $sale_cur): string {
  $ratio = ex_ratio($purchase_cur, $sale_cur);
  return ($ratio > 0.0 && $ratio < 1.0) ? 'divide' : 'multiply';
}

/**
 * فارمول واقعی که مبالغ ذخیره‌شده را بازتولید می‌کند (برای ردیف‌های قدیمی که
 * ستون formula آن‌ها با مبالغ هم‌خوان نیست). null = قابل تشخیص نیست.
 */
function ex_formula_from_amounts(float $purchase_amount, float $sale_amount, float $rate): ?string {
  if ($purchase_amount <= 0 || $sale_amount <= 0 || $rate <= 0) return null;
  $mul = abs($purchase_amount * $rate - $sale_amount);
  $div = abs($purchase_amount / $rate - $sale_amount);
  $tol = max($sale_amount * 0.005, 0.01); // تلورانس ۰.۵٪
  if ($mul <= $tol && $div > $tol) return 'multiply';
  if ($div <= $tol && $mul > $tol) return 'divide';
  return null;
}

/** فارمول انتخاب‌شده کاربر حفظ می‌شود؛ مبنا ممکن است خرید یا فروش باشد. */
function ex_row_formula(array $row): string {
  $formula = (string)($row['formula'] ?? '');
  if (isset(ex_formulas()[$formula])) return $formula;
  return ex_auto_formula((string)($row['purchase_currency'] ?? ''), (string)($row['sale_currency'] ?? ''));
}

/**
 * نرخ بازار در «جهت» درست برای یک فارمول مشخص.
 *   multiply → خروجی = ورودی × rate   → rate = ratio
 *   divide   → خروجی = ورودی ÷ rate   → rate = 1 / ratio
 */
function ex_market_rate_for_formula(string $purchase_cur, string $sale_cur, string $formula): float {
  $ratio = ex_ratio($purchase_cur, $sale_cur);
  if ($ratio <= 0.0) return 0.0;
  return $formula === 'divide' ? round(1.0 / $ratio, 6) : round($ratio, 6);
}

/** تبدیل «مبلغ خرید → مبلغ فروش» با نرخ و فارمول:
 *  multiply → خرید × نرخ   |   divide → خرید ÷ نرخ  */
function ex_convert(float $from_amount, float $rate, string $formula): float {
  if ($rate == 0.0) return 0.0;
  return $formula === 'divide' ? $from_amount / $rate : $from_amount * $rate;
}

/** تبدیل «مبلغ فروش → مبلغ خرید» (عکس ex_convert):
 *  multiply → فروش ÷ نرخ   |   divide → فروش × نرخ
 *  (قبلاً برای این جهت هم ex_convert استفاده می‌شد و نتیجه کاملاً غلط می‌شد) */
function ex_convert_back(float $sale_amount, float $rate, string $formula): float {
  if ($rate == 0.0) return 0.0;
  return $formula === 'divide' ? $sale_amount * $rate : $sale_amount / $rate;
}

/**
 * مبلغ فروش در نرخ بازار — عیناً mastersoft:
 *   multiply → purchase_amount × rate_default
 *   divide   → purchase_amount ÷ rate_default
 * و اگر کاربر مبلغ فروش را دستی وارد کرده باشد (calculation_input = purchase_amount):
 *   multiply → calculated_amount ÷ rate_default
 *   divide   → calculated_amount × rate_default
 */
function ex_market_sale_amount(float $purchase_amount, float $rate_default, string $formula, string $calculated_amount = '', float $rate = 0.0): float {
  $multiply = $formula !== 'divide';
  if ($rate_default <= 0) return 0.0;
  if ($calculated_amount === '') {
    return round($multiply ? $purchase_amount * $rate_default : $purchase_amount / $rate_default, 2);
  }
  if ($formula === 'multiply') {
    return $rate_default > 0 ? round((float)$calculated_amount / $rate_default, 2) : 0.0;
  }
  return round((float)$calculated_amount * $rate_default, 2);
}

/**
 * مفاد/نقص — عیناً منطق mastersoft:
 *   اختلاف مبلغ فروش واقعی با مبلغ فروش در نرخ بازار
 *   * اگر معامله با نرخ بازار انجام شده باشد → صفر و neutral
 *   * اختلاف تعیین می‌کند profit (مفاد) یا loss (نقص)
 * return [amount, status, color]
 */
function ex_profit(float $sale_amount, float $sale_amount_default, float $rate = 0.0, float $rate_default = 0.0, string $calculation_input = 'sale_amount'): array {
  // نرخ مساوی نرخ بازار → بی‌طرف (mastersoft: if(rate == rate_default) profit_loss = 0)
  if ($rate > 0 && $rate_default > 0 && abs($rate - $rate_default) < 0.000001) return [0.0, 'neutral', '#0000b4'];
  if (abs($sale_amount - $sale_amount_default) < 0.005) return [0.0, 'neutral', '#0000b4'];
  $diff = $sale_amount - $sale_amount_default;
  $purchase_side_input = ($calculation_input === 'sale_amount'); // کاربر مبلغ خرید را وارد کرده
  if ($diff > 0) {
    // مبلغ فروش بیشتر از نرخ بازار: اگر از سمت خرید محاسبه شده → مفاد، وگرنه نقص
    return $purchase_side_input ? [round($diff, 2), 'loss', 'red'] : [round($diff, 2), 'profit', 'green'];
  }
  return $purchase_side_input ? [round(-$diff, 2), 'profit', 'green'] : [round(-$diff, 2), 'loss', 'red'];
}

/** برچسب وضعیت مفاد/نقص */
function ex_profit_label(string $status): string {
  return ['profit' => 'مفاد', 'loss' => 'نقص', 'neutral' => 'بی‌طرف'][$status] ?? $status;
}

/**
 * سمتی که باید به حساب شرکت قفل شود (قانون mastersoft):
 *   نقد            → هر دو شرکت
 *   ازحساب + خرید  → خرید=شرکت ، فروش=مشتری
 *   ازحساب + فروش  → فروش=شرکت  ، خرید=مشتری
 *   مشتری‌به‌مشتری  → هیچ‌کدام (هر دو مشتری)
 * return 'purchase' | 'sale' | ''
 */
function ex_locked_side(string $ex_type, string $sale_purchase): string {
  if ($ex_type === 'cash_exchange') return 'both';
  if ($ex_type === 'account_exchange') return $sale_purchase === 'sale' ? 'sale' : 'purchase';
  return '';
}

/**
 * نرمال‌سازی حساب‌ها طبق قانون mastersoft:
 *   نقد            → هر دو حساب، حساب شرکت (صندوق/دخل) — ثابت
 *   ازحساب + خرید  → خرید=شرکت (قفل) ، فروش=مشتری (قابل انتخاب)
 *   ازحساب + فروش  → فروش=شرکت (قفل) ، خرید=مشتری (قابل انتخاب)
 *   مشتری‌به‌مشتری  → هر دو مشتری (هیچ‌وقت شرکت نمی‌شود)
 * رفتار مِهاجرت: اگر طرف مشتری روی سمت قفل‌شده نشسته باشد (داده‌ی قدیمی با قاعدهٔ
 * وارونه)، به طرف مقابل منتقل می‌شود تا معامله بدون طرف مقابل ذخیره/ویرایش نشود.
 */
function ex_normalize_accounts(string $ex_type, string $sale_purchase, string $pacc, string $sacc, ?string $company = null): array {
  // $company معمولاً از company_account_id() می‌آید؛ در migration اولیه (قبل از تعریف آن
  // تابع) می‌توان حساب شرکت را مستقیم پاس داد تا همین قاعدهٔ واحد استفاده شود.
  if ($company === null) $company = function_exists('company_account_id') ? company_account_id() : '';
  if ($ex_type === 'cash_exchange') {
    // نقد = صندوق/دخل شرکت — هر دو حساب ثابت حساب شرکت هستند (منطق mastersoft)
    if ($company !== '') return [$company, $company];
    return [$pacc, $sacc];
  }
  if ($ex_type === 'account_exchange' && $company !== '') {
    $locked = ex_locked_side($ex_type, $sale_purchase);
    // سمت قفل‌شده همیشه حساب شرکت است (مثل UI: mastersoft «یک‌طرف شرکت»)
    // ★ نکته مهم: اگر ردیف با قاعدهٔ وارونه ذخیره شده باشد (مشتری روی سمت قفل و
    //   شرکت/خالی روی طرف مقابل)، حساب مشتری «جابه‌جا» می‌شود نه اینکه پاک شود؛
    //   پس ویرایش ردیف‌های قدیمی هیچ‌وقت طرف مقابل معامله را گم نمی‌کند.
    if ($locked === 'purchase') {
      if ($pacc !== '' && $pacc !== $company && ($sacc === '' || $sacc === $company)) $sacc = $pacc;
      $pacc = $company;
      if ($sacc === $company) $sacc = '';
    } elseif ($locked === 'sale') {
      if ($sacc !== '' && $sacc !== $company && ($pacc === '' || $pacc === $company)) $pacc = $sacc;
      $sacc = $company;
      if ($pacc === $company) $pacc = '';
    }
  }
  return [$pacc, $sacc];
}

/** اعتبارسنجی — پیام خطای فارسی یا null (قوانین هر ۳ حالت: نقد / ازحساب / مشتری‌به‌مشتری) */
function ex_validate(array $in): ?string {
  $ex_type = (string)($in['ex_type'] ?? 'cash_exchange');
  if (!isset(ex_types()[$ex_type])) return 'نوع تبادله نامعتبر است';
  if (trim((string)($in['purchase_currency'] ?? '')) === '' || trim((string)($in['sale_currency'] ?? '')) === '') {
    return 'ارز خرید و ارز فروش ضروری است';
  }
  if ($in['purchase_currency'] === $in['sale_currency']) return 'هر دو ارز نباید یکسان باشد';
  $pa = (float)($in['purchase_amount'] ?? 0);
  $sa = (float)($in['sale_amount'] ?? 0);
  if ($pa <= 0 && $sa <= 0) return 'مبلغ خرید یا مبلغ فروش ضروری است';
  $rate = (float)($in['rate'] ?? 0);
  if ($rate < 0) return 'نرخ نامعتبر است';
  $company = function_exists('company_account_id') ? company_account_id() : '';
  $pacc = (string)($in['purchase_account'] ?? '');
  $sacc = (string)($in['sale_account'] ?? '');
  if ($ex_type === 'client_to_client') {
    if ($pacc === '' || $sacc === '') return 'مشتری‌به‌مشتری: حساب خرید و حساب فروش هر دو ضروری است';
    if ($pacc === $sacc) return 'مشتری‌به‌مشتری: حساب خرید و حساب فروش نباید یکی باشد';
    if ($company !== '' && ($pacc === $company || $sacc === $company)) {
      return 'مشتری‌به‌مشتری شرکت را شامل نمی‌شود؛ از نوع «تبادله ازحساب» استفاده کنید';
    }
  }
  if ($ex_type === 'account_exchange') {
    // ازحساب: یک طرف شرکت (صندوق) و طرف دیگر مشتری
    if ($pacc !== '' && $sacc !== '' && $pacc === $sacc) {
      return 'در «تبادله ازحساب» یک طرف حساب شرکت و طرف دیگر حساب مشتری باشد';
    }
    $locked = ex_locked_side($ex_type, (string)($in['sale_purchase'] ?? 'purchase'));
    if ($locked === 'purchase' && $sacc === '') return 'حساب فروش (طرف مشتری) را انتخاب کنید';
    if ($locked === 'sale' && $pacc === '')     return 'حساب خرید (طرف مشتری) را انتخاب کنید';
    if ($locked === 'purchase' && $sacc === $company) return 'حساب فروش (طرف مشتری) را انتخاب کنید';
    if ($locked === 'sale' && $pacc === $company)     return 'حساب خرید (طرف مشتری) را انتخاب کنید';
  }
  // نقد: هر دو حساب پیش‌فرض صندوق شرکت هستند؛ انتخاب دستی (حتی یکسان) مجاز است
  return null;
}

/**
 * محاسبه کامل یک ردیف تبادله — پایه‌ی ذخیره در API.
 * ورودی: آرایه‌ی فیلدهای فرم. خروجی: آرایه‌ی آماده‌ی INSERT.
 * ترتیب محاسبه عیناً مثل mastersoft:
 *   نرخ بازار = MAX(sale_rate/purchase_rate , purchase_rate/sale_rate)
 *   مبلغ سمت مقابل = مبلغ وارد‌شده ×/÷ نرخ (طبق فارمول ضرب/تقسیم)
 *   مبلغ بازار = purchase_amount ×/÷ نرخ بازار  (یا معکوس آن اگر سمت فروش وارد شده)
 *   مفاد/نقص = اختلاف مبلغ فروش با مبلغ بازار + وضعیت
 */
function ex_prepare(array $in): array {
  $ex_type        = (string)($in['ex_type'] ?? 'cash_exchange');
  $sale_purchase  = (string)($in['sale_purchase'] ?? 'purchase');
  $pcur           = (string)($in['purchase_currency'] ?? '');
  $scur           = (string)($in['sale_currency'] ?? '');
  $pa             = (float)($in['purchase_amount'] ?? 0);
  $sa             = (float)($in['sale_amount'] ?? 0);
  $rate           = (float)($in['rate'] ?? 0);
  $formula        = (string)($in['formula'] ?? '');
  if (!isset(ex_formulas()[$formula])) $formula = ex_auto_formula($pcur, $scur);
  $calculation_input = (string)($in['calculation_input'] ?? '');
  if (!in_array($calculation_input, ['purchase_amount', 'sale_amount'], true)) {
    $calculation_input = $pa > 0 ? 'sale_amount' : 'purchase_amount';
  }

  // نرخ بازار (نرخ روز) — اگر کلاینت نداده باشد از نرخ اسعار حساب می‌شود
  $rate_default = (float)($in['rate_field_default'] ?? 0);
  if ($rate_default <= 0) $rate_default = (float)($in['daily_rate'] ?? 0);
  if ($rate_default <= 0) $rate_default = ex_market_rate($pcur, $scur);
  $rate_default = round($rate_default, 6);

  // اگر نرخ توسط کاربر وارد نشده باشد → نرخ بازار (mastersoft نرخ را auto-fill می‌کند)
  if ($rate <= 0) $rate = $rate_default;

  // هر دو مبلغِ ارسال‌شده همان مقادیر نمایش‌داده‌شده در فرم‌اند (مثل ژورنال).
  // در ویرایش بدون تغییر نیز مبالغ قدیمی را دوباره محاسبه نکن.
  // فقط طرف خالی با همان فارمولِ انتخاب‌شده از طرف پر محاسبه می‌شود، نه معکوس.
  if ($sa <= 0 && $pa > 0 && $rate > 0) {
    $sa = round(ex_convert($pa, $rate, $formula), 2);
  } elseif ($pa <= 0 && $sa > 0 && $rate > 0) {
    $pa = round(ex_convert($sa, $rate, $formula), 2);
  }

  // مبلغ بازار — پایه‌ی مفاد/نقص (عیناً mastersoft: در حالت فروش‌محور از مبلغ خرید محاسبه‌شده)
  if ($calculation_input === 'sale_amount') {
    $sale_default = ex_market_sale_amount($pa, $rate_default, $formula);
  } else {
    $sale_default = ex_market_sale_amount(0, $rate_default, $formula, (string)$pa);
  }
  if ($sale_default <= 0 && $sa > 0) $sale_default = $sa;

  [$pl, $status] = ex_profit($sa, $sale_default, $rate, $rate_default, $calculation_input);

  [$pacc, $sacc] = ex_normalize_accounts($ex_type, $sale_purchase,
    (string)($in['purchase_account'] ?? ''), (string)($in['sale_account'] ?? ''));

  return [
    'date'               => (string)($in['date'] ?? today()),
    'ex_type'            => $ex_type,
    'sale_purchase'      => isset(ex_sale_purchases()[$sale_purchase]) ? $sale_purchase : 'purchase',
    'purchase_currency'  => $pcur,
    'purchase_amount'    => $pa,
    'sale_currency'      => $scur,
    'sale_amount'        => $sa,
    'rate'               => $rate,
    'formula'            => $formula,
    'purchase_account'   => $pacc,
    'sale_account'       => $sacc,
    'description'        => (string)($in['description'] ?? ''),
    'profit_loss'        => $pl,
    'daily_rate'         => $rate_default,
    'rate_field_default' => $rate_default,
    'sale_amount_default'=> $sale_default,
    'profit_status'      => $status,
    'calculation_input'  => $calculation_input,
    'debit_type'         => (string)($in['debit_type'] ?? ''),
    'lilam'              => (string)($in['lilam'] ?? 'no'),
  ];
}
