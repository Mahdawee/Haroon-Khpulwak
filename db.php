<?php
declare(strict_types=1);

// ——— نسخهٔ ساختار دیتابیس: با هر تغییر ساختاری (جدول/ستون/ایندکس/میگریشن) این عدد را بالا ببر ———
//   speed gate: وقتی ساختار به‌روز است، ساخت/بازبینی همهٔ جدول‌ها و ایندکس‌ها در هر درخواست تکرار نمی‌شود.
const DB_SCHEMA_VERSION = 20260920;

function db(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;
  $pdo = new PDO('sqlite:' . DB_FILE);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->exec("PRAGMA journal_mode=WAL;");
  $pdo->exec("PRAGMA synchronous=NORMAL;");
  $pdo->exec("PRAGMA cache_size=-64000;");
  $pdo->exec("PRAGMA temp_store=MEMORY;");
  $pdo->exec("PRAGMA busy_timeout=5000;");
  return $pdo;
}

function db_init(): void {
  // مسیر سریع: ساختار به‌روز است ⇐ بدون ساخت/بازبینی مجدد جدول‌ها و ایندکس‌ها در هر درخواست
  $fast = false;
  try {
    $v = (int)db()->query('PRAGMA user_version')->fetchColumn();
    if ($v === DB_SCHEMA_VERSION && file_exists(DB_FILE)) {
      db()->query('SELECT 1 FROM settings LIMIT 1'); // اعتبارسنجی سریع وجود جدول محوری
      $fast = true;
    }
  } catch (Throwable $t) { $fast = false; }
  if ($fast) {
    db_auto_backup_daily();
    return;
  }

  $db = db();
  $schema = file_get_contents(BASE_DIR . '/schema.sql');
  $db->exec($schema);
  // seed currencies if empty
  $c = (int)$db->query("SELECT COUNT(*) FROM currencies")->fetchColumn();
  if ($c === 0) {
    $cur = [
      ['USD','دالر',68,'multiply'],
      ['PKR','کلدار',282.5,'divide'],
      ['AFN','افغانی',1,'divide'],
      ['TOMAN','تومان',62500,'divide'],
      ['AED','درهم',3.6,'divide'],
      ['EUR','یورو',1.06,'multiply'],
      ['SAR','ریال سعودی',3.6,'divide'],
      ['IQD','دینار',3.25,'divide'],
      ['TRY','لیره ترکیه',0,'multiply'],
      ['OMR','عمانی',0,'multiply'],
      ['SEK','کرون',0,'multiply'],
      ['BHD','بحرین',0,'multiply'],
      ['GBP','پوند',0,'multiply'],
      ['QAR','قطری',0,'multiply'],
      ['CAD','دالر کانادایی',0,'multiply'],
      ['CNY','ین چین',0,'multiply'],
      ['INR','هندی',0,'multiply'],
      ['SILVER','نقره',0,'multiply'],
    ];
    $st = $db->prepare("INSERT INTO currencies(code,name_fa,rate_to_usd,formula) VALUES(?,?,?,?)");
    foreach ($cur as $r) $st->execute($r);
  }
  $u = (int)$db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
  if ($u === 0) {
    $st = $db->prepare("INSERT INTO customers(id,code,firstname,lastname,phone,email,account_no,address,ctype,created_at) VALUES(?,?,?,?,?,?,?,?,?,?)");
    $st->execute(['CUS-COMPANY','1','حساب','شرکت','0700000000','','1000','کابل','general',date('Y-m-d H:i:s')]);
    $st->execute(['CUS-DIFF','498','تفاوت حساب های','مشتریان','','','','','general',date('Y-m-d H:i:s')]);
    // چند مشتری نمونه
    $samples = [
      ['CUS-3','3','جاوید','نیازی','0700111222','','1001','کابل','general'],
      ['CUS-34','34','اقبال','صراف','','','','','general'],
      ['CUS-BANK1','758','عزیزی','بانک','','','','','bank'],
      ['CUS-SARAF1','260','نعیم','گردیز صراف','','','','','sarafi'],
    ];
    foreach ($samples as $s) {
      $st->execute([$s[0],$s[1],$s[2],$s[3],$s[4],$s[5],$s[6]??'',$s[7]??'',$s[8],date('Y-m-d H:i:s')]);
    }
  }
  if (!file_exists(DATA_DIR.'/seeded.flag')) {
    @file_put_contents(DATA_DIR.'/seeded.flag', date('c'));
  }
  // seed default users (admin / manager / viewer)
  $u = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
  if ($u === 0) {
    $st = $db->prepare("INSERT INTO users(name,username,password,role) VALUES(?,?,?,?)");
    $st->execute(['مدیر سیستم','admin',password_hash('admin123',PASSWORD_DEFAULT),'admin']);
    $st->execute(['مدیر شعبه','manager',password_hash('manager123',PASSWORD_DEFAULT),'manager']);
    $st->execute(['بیننده','viewer',password_hash('viewer123',PASSWORD_DEFAULT),'viewer']);
  }
  db_migrate($db);
  db()->exec('PRAGMA user_version=' . DB_SCHEMA_VERSION); // ساختار به‌روز شد — دفعه بعد مسیر سریع
  db_auto_backup_daily(); // نسخهٔ خودکار روزانه (یک‌بار در روز، فقط درخواست‌های وب)
}

// افزودن ستون در صورت نبود + جدول‌های جدید (بدون از دست رفتن دیتا)
function db_add_col(PDO $db, string $table, string $col, string $def): void {
  $cols = $db->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC);
  foreach ($cols as $c) if ($c['name'] === $col) return;
  $db->exec("ALTER TABLE $table ADD COLUMN $col $def");
}

function db_migrate(PDO $db): void {
  // created_by برای ردیابی «ذریعه/توسط»
  foreach (['journal_entries','transactions','sent_hawala','rec_hawala','exchanges','cheques','expenses'] as $t) {
    db_add_col($db, $t, 'created_by', "TEXT DEFAULT ''");
  }
  // تبادله: نرخ روزانه + سند + حساب‌ها از قبل هستند
  db_add_col($db, 'exchanges', 'daily_rate', 'REAL DEFAULT 0');
  db_add_col($db, 'exchanges', 'doc', "TEXT DEFAULT ''");
  // تبادله — فیلدهای mastersoft (نرخ بازار، مبلغ بازار، وضعیت مفاد/نقص، ...)
  db_add_col($db, 'exchanges', 'rate_field_default', 'REAL DEFAULT 0');
  db_add_col($db, 'exchanges', 'sale_amount_default', 'REAL DEFAULT 0');
  db_add_col($db, 'exchanges', 'profit_status', "TEXT DEFAULT 'neutral'");
  db_add_col($db, 'exchanges', 'calculation_input', "TEXT DEFAULT ''");
  db_add_col($db, 'exchanges', 'debit_type', "TEXT DEFAULT ''");
  db_add_col($db, 'exchanges', 'lilam', "TEXT DEFAULT 'no'");
  // پرکردن ردیف‌های قبلی (idempotent): وضعیت مفاد/نقص از روی مبلغ + نرخ بازار از نرخ روزانه/نرخ
  try {
    $db->exec("UPDATE exchanges SET profit_status = CASE WHEN profit_loss>0 THEN 'profit' WHEN profit_loss<0 THEN 'loss' ELSE 'neutral' END WHERE profit_status IS NULL OR profit_status='' OR (profit_status='neutral' AND profit_loss<>0 AND (calculation_input IS NULL OR calculation_input=''))");
    $db->exec("UPDATE exchanges SET rate_field_default = CASE WHEN daily_rate>0 THEN daily_rate ELSE rate END WHERE (rate_field_default IS NULL OR rate_field_default=0)");
    $db->exec("UPDATE exchanges SET calculation_input='sale_amount' WHERE calculation_input IS NULL OR calculation_input=''");
  } catch (Throwable $t) {}
  // ---- اصلاح یک‌بار‌برای‌همیشه ردیف‌های تبادله‌ی قدیمی ----
  // مشکل: ستون formula (ضرب/تقسیم) در ردیف‌های نمونه/قدیمی برعکس ذخیره شده بود
  //        (مثلاً USD→AFN با divide در حالی که مبلغ فروش = خرید × نرخ بود)؛
  //        نتیجه: در ویرایش، تایپ مبلغ خرید تقسیم می‌کرد نه ضرب.
  // راه‌حل: جهت درست از جفت ارز + تایید با خود مبالغ ذخیره‌شده، و پرکردن مبلغ بازار.
  try {
    $db->exec("CREATE TABLE IF NOT EXISTS settings(k TEXT PRIMARY KEY, v TEXT DEFAULT '')");
    $fix_done = (string)$db->query("SELECT v FROM settings WHERE k='mig_ex_formula'")->fetchColumn();
    if ($fix_done !== '1') {
      $rates = [];
      foreach ($db->query("SELECT code, rate_to_usd FROM currencies")->fetchAll(PDO::FETCH_ASSOC) as $c) {
        $rates[(string)$c['code']] = ((float)$c['rate_to_usd']) ?: 1.0;
      }
      $rows = $db->query("SELECT id,purchase_currency,purchase_amount,sale_currency,sale_amount,rate,formula,rate_field_default,daily_rate,sale_amount_default,profit_loss,profit_status,calculation_input FROM exchanges")->fetchAll(PDO::FETCH_ASSOC);
      $upd = $db->prepare("UPDATE exchanges SET formula=?, rate_field_default=?, daily_rate=?, sale_amount_default=?, profit_loss=?, profit_status=? WHERE id=?");
      foreach ($rows as $r) {
        $pc = (string)$r['purchase_currency']; $sc = (string)$r['sale_currency'];
        $pa = (float)$r['purchase_amount'];    $sa = (float)$r['sale_amount'];  $rt = (float)$r['rate'];
        $pr = $rates[$pc] ?? 1.0;              $sr = $rates[$sc] ?? 1.0;
        $ratio = $sr > 0 ? $pr / $sr : 0.0;
        // جهت درست جفت ارز: ارز خرید قوی‌تر → ضرب ، ضعیف‌تر → تقسیم
        $f0 = (string)$r['formula'];
        $formula = $ratio > 0
          ? ($ratio >= 1.0 ? 'multiply' : 'divide')
          : (($f0 === 'multiply' || $f0 === 'divide') ? $f0 : 'multiply');
        // اگر خود مبالغ جهت دیگری را قطعی تایید می‌کنند، همان مبنا است
        if ($pa > 0 && $sa > 0 && $rt > 0) {
          $mul = abs($pa * $rt - $sa); $div = abs($pa / $rt - $sa);
          $tol = max($sa * 0.005, 0.01);
          if ($mul <= $tol && $div > $tol) $formula = 'multiply';
          elseif ($div <= $tol && $mul > $tol) $formula = 'divide';
        }
        // نرخ بازار (D/Rate): مقدار موجود، وگرنه نرخ خود معامله
        $rd = (float)$r['rate_field_default'] ?: ((float)$r['daily_rate'] ?: $rt);
        // مبلغ فروش در نرخ بازار (اگر خالی است از مبلغ خرید محاسبه می‌شود)
        $sad = (float)$r['sale_amount_default'];
        $calc_sad = false;
        if ($sad <= 0 && $pa > 0 && $rd > 0) {
          $sad = round($formula === 'divide' ? ($pa / $rd) : ($pa * $rd), 2);
          $calc_sad = true;
        }
        // مفاد/نقص: اگر معامله با نرخ بازار بسته شده باشد → بی‌طرف (قانون خود سیستم)
        $pl = (float)$r['profit_loss']; $st = (string)$r['profit_status'];
        if ($rd > 0 && $rt > 0 && abs($rt - $rd) < 0.000001) { $pl = 0.0; $st = 'neutral'; }
        elseif ($calc_sad && $sad > 0 && $sa > 0) {
          $diff = $sa - $sad;
          if (abs($diff) < 0.005) { $pl = 0.0; $st = 'neutral'; }
          elseif ($diff > 0) { $pl = round($diff, 2); $st = 'loss'; }
          else               { $pl = round(-$diff, 2); $st = 'profit'; }
        }
        $upd->execute([$formula, $rd ?: 0, $rd ?: 0, $sad ?: 0, $pl, $st ?: 'neutral', (int)$r['id']]);
      }
      $db->prepare("INSERT OR REPLACE INTO settings(k,v) VALUES('mig_ex_formula','1')")->execute();
    }
  } catch (Throwable $t) {}
  // ---- اصلاح یک‌بار‌برای‌همیشه «حساب‌های تبادله» طبق قاعده‌ی هر حالت ----
  // قاعده (مثل mastersoft): نقد = هر دو حساب شرکت | ازحساب = یک‌طرف شرکت و طرف دیگر
  //   مشتری (خرید → حساب خرید=شرکت، فروش → حساب فروش=شرکت) | مشتری‌به‌مشتری = دو مشتری.
  // ردیف‌های قدیمی/نمونه با قاعده‌ی وارونه ذخیره شده بودند؛ در ویرایش، سمت شرکت ثابت
  // می‌شد و طرف مقابل (مشتری) از فرم می‌افتاد. اینجا حساب‌ها جابه‌جا (نه پاک) می‌شوند.
  try {
    $db->exec("CREATE TABLE IF NOT EXISTS settings(k TEXT PRIMARY KEY, v TEXT DEFAULT '')");
    $acc_done = (string)$db->query("SELECT v FROM settings WHERE k='mig_ex_accounts'")->fetchColumn();
    if ($acc_done !== '1') {
      // حساب شرکت: همین‌جا با SQL (تابع company_account_id در این مرحله از بوت تعریف نشده است)
      $comp = (string)($db->query("SELECT id FROM customers WHERE code='1' LIMIT 1")->fetchColumn() ?: '');
      if ($comp !== '') {
        require_once __DIR__ . '/lib/exchange.php';   // قاعدهٔ واحد حساب‌ها (ex_normalize_accounts)
        $up = $db->prepare("UPDATE exchanges SET purchase_account=?, sale_account=? WHERE id=?");
        foreach ($db->query("SELECT id,ex_type,sale_purchase,purchase_account,sale_account FROM exchanges")->fetchAll(PDO::FETCH_ASSOC) as $r) {
          $tx = (string)$r['ex_type'];
          $sp = ((string)$r['sale_purchase'] === 'sale') ? 'sale' : 'purchase';
          $pa = (string)$r['purchase_account']; $sa = (string)$r['sale_account'];
          [$npa, $nsa] = ex_normalize_accounts($tx, $sp, $pa, $sa, $comp);
          if ($tx === 'client_to_client') {   // مشتری‌به‌مشتری: حساب شرکت جای ندارد
            if ($npa === $comp) $npa = '';
            if ($nsa === $comp) $nsa = '';
          }
          if ($npa !== $pa || $nsa !== $sa) $up->execute([$npa, $nsa, (int)$r['id']]);
        }
      }
      $db->prepare("INSERT OR REPLACE INTO settings(k,v) VALUES('mig_ex_accounts','1')")->execute();
    }
  } catch (Throwable $t) {}
  // انتقالات: وضعیت
  db_add_col($db, 'transactions', 'status', "TEXT DEFAULT 'pending'");
  db_add_col($db, 'transactions', 'from_comm', 'REAL DEFAULT 0');
  db_add_col($db, 'transactions', 'to_comm', 'REAL DEFAULT 0');
  // ---------- ارز‌محور + فلگ «بالاتر از ارز‌محور» (is_higher) ----------
  db_add_col($db, 'currencies', 'is_higher', 'INTEGER DEFAULT 0');
  try { $db->exec("CREATE TABLE IF NOT EXISTS settings(k TEXT PRIMARY KEY, v TEXT DEFAULT '')"); } catch (Throwable $t) {}
  $pivotDone = (string)$db->query("SELECT v FROM settings WHERE k='mig_pivot_rates'")->fetchColumn();
  if ($pivotDone !== '1') {
    // نرخ‌های ذخیره‌شده (قرارداد قدیمی: ریلی USD) به قرارداد ارز‌محور تبدیل می‌شوند:
    //   بالاتر (is_higher=۱) → نرخ = قیمت ۱ واحد به ارز‌محور ؛ پایین‌تر → نرخ = چند واحد در ۱ واحد محور
    try {
      $rows = $db->query("SELECT code,rate_to_usd,formula FROM currencies ORDER BY rowid")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $t) { $rows = []; }
    $base = '';
    foreach ($rows as $c) { if (abs((float)$c['rate_to_usd'] - 1.0) < 1e-9 && (string)$c['formula'] === 'divide') { $base = (string)$c['code']; break; } }
    if ($base === '' && $rows) $base = (string)$rows[0]['code'];
    $usdUnit = 1.0; // ارزش قدیمی ۱ واحد USD به ارز‌محور (ریلی قدیمی)
    foreach ($rows as $c) {
      if ((string)$c['code'] === 'USD') {
        $r = (float)$c['rate_to_usd'];
        $usdUnit = ($r > 0) ? ((string)$c['formula'] === 'divide' ? 1.0 / $r : $r) : 1.0;
      }
    }
    $upd = $db->prepare("UPDATE currencies SET is_higher=?, rate_to_usd=?, formula=? WHERE code=?");
    foreach ($rows as $c) {
      $code = (string)$c['code'];
      if ($code === $base) { $upd->execute([0, 1, 'divide', $code]); continue; }
      $r = (float)$c['rate_to_usd']; $f = (string)$c['formula'];
      if ($r <= 0) { $upd->execute([$f === 'multiply' ? 1 : 0, $r, $f === 'multiply' ? 'multiply' : 'divide', $code]); continue; }
      // ارزش قدیمی ۱ واحد این ارز به ارز‌محور (قرارداد ریلی USD — فقط همین یک‌بار خوانده می‌شود)
      $unit = ($code === 'USD') ? $usdUnit : (($f === 'multiply') ? $r * $usdUnit : $usdUnit / $r);
      if ($unit >= 1.0) { $upd->execute([1, $unit, 'multiply', $code]); }
      else              { $upd->execute([0, 1.0 / $unit, 'divide', $code]); }
    }
    if ($base !== '') {
      $db->exec("INSERT INTO settings(k,v) VALUES('base_currency',".$db->quote($base).") ON CONFLICT(k) DO NOTHING");
    }
    $db->exec("INSERT INTO settings(k,v) VALUES('mig_pivot_rates','1') ON CONFLICT(k) DO UPDATE SET v='1'");
  }
  // ردیف خود ارز‌محور همیشه خنثی است (نرخ ۱، بدون فلگ، formula=divide) — 
  // ترمیم خودکار حالت‌های شکستهٔ سوءیچ‌های قبلی؛ کاملاً idempotent و امن.
  try {
    $bc = trim((string)$db->query("SELECT v FROM settings WHERE k='base_currency'")->fetchColumn());
    if ($bc !== '') {
      $db->prepare("UPDATE currencies SET is_higher=0, rate_to_usd=1, formula='divide' WHERE code=? AND (is_higher<>0 OR ABS(rate_to_usd-1)>0.0000001 OR formula<>'divide')")->execute([$bc]);
    }
  } catch (Throwable $t) {}
  // Two dates: registration remains date; unknown legacy execution dates remain empty.
  $newExecutionPointer=!in_array('execution_record_id',array_column($db->query('PRAGMA table_info(rec_hawala)')->fetchAll(PDO::FETCH_ASSOC),'name'),true);
  db_add_col($db,'rec_hawala','execution_record_id','INTEGER DEFAULT 0');
  db_add_col($db,'rec_hawala','execution_generation','INTEGER NOT NULL DEFAULT 0');
  // A cancelled/restored/re-passed checkbox execution can have identical values
  // and timestamps. A monotonic lifecycle token still invalidates old edit forms.
  $db->exec("CREATE TRIGGER IF NOT EXISTS rec_execution_generation_change AFTER UPDATE OF status ON rec_hawala
    WHEN NEW.status IS NOT OLD.status
    BEGIN UPDATE rec_hawala SET execution_generation=COALESCE(OLD.execution_generation,0)+1 WHERE id=NEW.id; END");
  db_add_col($db, 'rec_hawala', 'execution_date', "TEXT DEFAULT ''");
  db_add_col($db, 'rec_hawala', 'executed_at', "TEXT DEFAULT ''");
  $db->exec("CREATE INDEX IF NOT EXISTS idx_rec_execution_date ON rec_hawala(execution_date)");
  $db->exec("CREATE TABLE IF NOT EXISTS rec_executions(
    id INTEGER PRIMARY KEY AUTOINCREMENT, hawala_id INTEGER NOT NULL,
    execution_date TEXT NOT NULL, mode TEXT NOT NULL, to_account TEXT NOT NULL,
    recipient_name TEXT NOT NULL, phone TEXT NOT NULL, tazkira TEXT NOT NULL,
    father_name TEXT DEFAULT '', address TEXT DEFAULT '', notes TEXT DEFAULT '',
    snapshot TEXT NOT NULL, created_by TEXT NOT NULL, created_at TEXT NOT NULL)");
  $db->exec("CREATE INDEX IF NOT EXISTS idx_rec_execution_hawala ON rec_executions(hawala_id,id)");
  $db->exec("CREATE TABLE IF NOT EXISTS rec_execution_files(
    id INTEGER PRIMARY KEY AUTOINCREMENT, execution_id INTEGER NOT NULL,
    kind TEXT NOT NULL, mime TEXT NOT NULL, size INTEGER NOT NULL,
    sha256 TEXT NOT NULL, content BLOB NOT NULL, UNIQUE(execution_id,kind))");
  db_add_col($db,'rec_executions','event',"TEXT DEFAULT 'execute'");
  db_add_col($db,'rec_executions','previous_id','INTEGER DEFAULT 0');
  if($newExecutionPointer) $db->exec("UPDATE rec_hawala SET execution_record_id=COALESCE((SELECT MAX(e.id) FROM rec_executions e WHERE e.hawala_id=rec_hawala.id AND e.created_at=rec_hawala.executed_at AND e.execution_date=rec_hawala.execution_date),0) WHERE status='done'");
  $db->exec("CREATE TRIGGER IF NOT EXISTS rec_execution_pointer_reset AFTER UPDATE OF status ON rec_hawala
    WHEN NEW.status='pending' AND OLD.status<>'pending'
    BEGIN UPDATE rec_hawala SET execution_record_id=0 WHERE id=NEW.id; END");
  // Capture the two fields execution may overwrite, including unchanged bulk SQL.
  $db->exec("CREATE TABLE IF NOT EXISTS rec_execution_origin(hawala_id INTEGER PRIMARY KEY, rec_type TEXT NOT NULL, to_account TEXT NOT NULL)");
  $db->exec("CREATE TRIGGER IF NOT EXISTS rec_execution_capture_origin BEFORE UPDATE OF status ON rec_hawala
    WHEN OLD.status='pending' AND NEW.status='done'
    BEGIN INSERT OR REPLACE INTO rec_execution_origin(hawala_id,rec_type,to_account) VALUES(OLD.id,COALESCE(OLD.rec_type,'rec_hawala_without_account'),COALESCE(OLD.to_account,'')); END");
  $db->exec("CREATE TRIGGER IF NOT EXISTS rec_execution_origin_cleanup AFTER DELETE ON rec_hawala
    BEGIN DELETE FROM rec_execution_origin WHERE hawala_id=OLD.id; END");
  // Capture future executions through the existing bulk pass/status SQL without changing its workflow.
  $db->exec("CREATE TRIGGER IF NOT EXISTS rec_execution_date_default AFTER UPDATE OF status ON rec_hawala
    WHEN NEW.status='done' AND OLD.status<>'done' AND COALESCE(NEW.execution_date,'')=''
    BEGIN UPDATE rec_hawala SET execution_date=date('now','localtime'), executed_at=datetime('now','localtime') WHERE id=NEW.id; END");
  $db->exec("CREATE TRIGGER IF NOT EXISTS rec_execution_date_reset AFTER UPDATE OF status ON rec_hawala
    WHEN NEW.status='pending' AND OLD.status<>'pending'
    BEGIN UPDATE rec_hawala SET execution_date='',executed_at='' WHERE id=NEW.id; END");
  // Explicit deletion/reset of a hawala also removes its private documents (no orphan/ID reuse).
  $db->exec("CREATE TRIGGER IF NOT EXISTS rec_execution_cleanup AFTER DELETE ON rec_hawala
    BEGIN DELETE FROM rec_execution_files WHERE execution_id IN (SELECT id FROM rec_executions WHERE hawala_id=OLD.id);
    DELETE FROM rec_executions WHERE hawala_id=OLD.id; END");
  // مشتریان: دسترسی آنلاین + مدارک
  foreach (['cust_username'=>"TEXT DEFAULT ''",'cust_password'=>"TEXT DEFAULT ''",'self_access'=>"TEXT DEFAULT 'no'",'photo'=>"TEXT DEFAULT ''",'tazkira_copy'=>"TEXT DEFAULT ''",'sign_copy'=>"TEXT DEFAULT ''",'upload_file'=>"TEXT DEFAULT ''"] as $col=>$def) {
    db_add_col($db, 'customers', $col, $def);
  }
  // موجودی بنام/جمع موجود است (opening_balances) + تاریخ موجودی قبلی
  // (همان تاریخی که در بیلانس/استیتمنت مشتری ثبت می‌شود — انتقال حساب از کتاب به کامپیوتر)
  db_add_col($db, 'opening_balances', 'date', "TEXT DEFAULT ''");
  $db->exec("CREATE TABLE IF NOT EXISTS settings(k TEXT PRIMARY KEY, v TEXT DEFAULT '')");
  $db->exec("CREATE TABLE IF NOT EXISTS channels(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT)");
  $db->exec("CREATE TABLE IF NOT EXISTS branches(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT DEFAULT '', address TEXT DEFAULT '')");
  $db->exec("CREATE TABLE IF NOT EXISTS partners(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT DEFAULT '', share REAL DEFAULT 0)");
  $db->exec("CREATE TABLE IF NOT EXISTS agents(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT DEFAULT '', commission REAL DEFAULT 0)");
  $db->exec("CREATE TABLE IF NOT EXISTS expense_categories(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT)");
  $db->exec("CREATE TABLE IF NOT EXISTS morning_rates(id INTEGER PRIMARY KEY AUTOINCREMENT, date TEXT, currency TEXT, rate REAL, created_at TEXT)");
  // ژورنال (رسید/برد) مثل mastersoft: نوع ورودی (ساده/تبادل)، نرخ، ارز/مبلغ برد و رسید
  foreach (['journal_type'=>"TEXT DEFAULT 'simple'", 'rate'=>'REAL DEFAULT 0',
            'formula'=>"TEXT DEFAULT 'multiply'",
            'paid_currency'=>"TEXT DEFAULT ''", 'paid_amount'=>'REAL DEFAULT 0',
            'recieved_currency'=>"TEXT DEFAULT ''", 'recieved_amount'=>'REAL DEFAULT 0'] as $col=>$def) {
    db_add_col($db, 'journal_entries', $col, $def);
  }
  // حواله: چینل
  db_add_col($db, 'sent_hawala', 'channel_id', 'INTEGER DEFAULT 0');
  db_add_col($db, 'rec_hawala', 'channel_id', 'INTEGER DEFAULT 0');
  db_add_col($db, 'customers', 'created_by', "TEXT DEFAULT ''");
  db_add_col($db, 'customers', 'hide_balance', 'INTEGER DEFAULT 0');
  // گزارشات: نوعیت حقیقی/حقومی + درجه خطر + انقضای KYC + کارت + منبع عاید (طبق mastersoft)
  foreach (['type_h_k'=>"TEXT DEFAULT ''",'danger_grade'=>"TEXT DEFAULT 'low'",'kyc_expiry'=>"TEXT DEFAULT ''",'card_type'=>"TEXT DEFAULT ''",'card_number'=>"TEXT DEFAULT ''",'source_of_income'=>"TEXT DEFAULT ''",'monthly_income'=>"TEXT DEFAULT ''",'goal_of_account'=>"TEXT DEFAULT ''"] as $col=>$def) {
    db_add_col($db, 'customers', $col, $def);
  }
  $db->exec("CREATE TABLE IF NOT EXISTS statement_marks(kind TEXT, ref_id INTEGER, customer_id TEXT, seen INTEGER DEFAULT 0, color TEXT DEFAULT '', PRIMARY KEY(kind,ref_id))");
  // گزارش تغییر وضعیت حواله (لغو / بازگرداندن لغو / اجرا) — برای «درک کنسلی» در استیتمنت
  $db->exec("CREATE TABLE IF NOT EXISTS hawala_status_log(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    htype TEXT DEFAULT '', hid INTEGER DEFAULT 0, hnum TEXT DEFAULT '',
    agent_id TEXT DEFAULT '', to_account TEXT DEFAULT '',
    currency TEXT DEFAULT '', amount REAL DEFAULT 0,
    to_currency TEXT DEFAULT '', to_amount REAL DEFAULT 0,
    old_status TEXT DEFAULT '', new_status TEXT DEFAULT '',
    note TEXT DEFAULT '', created_by TEXT DEFAULT '', created_at TEXT DEFAULT '')");
  // سید پیش‌فرض شاخه‌های مصارف
  if ((int)$db->query("SELECT COUNT(*) FROM expense_categories")->fetchColumn() === 0) {
    $db->exec("INSERT INTO expense_categories(name) VALUES('معاشات'),('مصارف متفرقه'),('برق'),('انترنت'),('کرایه'),('اداری')");
  }
  if ((int)$db->query("SELECT COUNT(*) FROM channels")->fetchColumn() === 0) {
    $db->exec("INSERT INTO channels(name) VALUES('کابل'),('قندهار'),('هرات'),('دوبی')");
  }
  $def = ['font_size'=>'14','theme_color'=>'#29b6f6','language'=>'fa','expense_account'=>'','calendar'=>'shamsi','letterhead_title'=>APP_NAME,'letterhead_sub'=>'','letterhead_img'=>'','letterhead_height'=>'90'];
  foreach ($def as $k=>$v) {
    $st=$db->prepare("INSERT OR IGNORE INTO settings(k,v) VALUES(?,?)"); $st->execute([$k,$v]);
  }
  // ایندکس‌ها برای بار سنگین (بدون تغییر رفتار، فقط سرعت)
  foreach ([
    "CREATE INDEX IF NOT EXISTS idx_j_acc_cur ON journal_entries(account_id,currency)",
    "CREATE INDEX IF NOT EXISTS idx_j_date ON journal_entries(date)",
    "CREATE INDEX IF NOT EXISTS idx_t_from ON transactions(from_account,currency)",
    "CREATE INDEX IF NOT EXISTS idx_t_to ON transactions(to_account,currency)",
    "CREATE INDEX IF NOT EXISTS idx_t_date ON transactions(date)",
    "CREATE INDEX IF NOT EXISTS idx_t_status ON transactions(status)",
    "CREATE INDEX IF NOT EXISTS idx_op_cust ON opening_balances(customer_id,currency)",
    "CREATE INDEX IF NOT EXISTS idx_ex_date ON exchanges(date)",
    "CREATE INDEX IF NOT EXISTS idx_ex_type ON exchanges(ex_type)",
    "CREATE INDEX IF NOT EXISTS idx_ex_cur ON exchanges(purchase_currency,sale_currency)",
    "CREATE INDEX IF NOT EXISTS idx_sent_st ON sent_hawala(status,date)",
    "CREATE INDEX IF NOT EXISTS idx_rec_st ON rec_hawala(status,date)",
    "CREATE INDEX IF NOT EXISTS idx_chq_acc ON cheques(account_id)",
    "CREATE INDEX IF NOT EXISTS idx_ex_purchase_acc ON exchanges(purchase_account)",
    "CREATE INDEX IF NOT EXISTS idx_ex_sale_acc ON exchanges(sale_account)",
    "CREATE INDEX IF NOT EXISTS idx_sent_from_acc ON sent_hawala(from_account)",
    "CREATE INDEX IF NOT EXISTS idx_sent_to_acc ON sent_hawala(to_account)",
    "CREATE INDEX IF NOT EXISTS idx_rec_from_acc ON rec_hawala(from_account)",
    "CREATE INDEX IF NOT EXISTS idx_rec_to_acc ON rec_hawala(to_account)",
    "CREATE INDEX IF NOT EXISTS idx_exp_date ON expenses(date)",
    "CREATE INDEX IF NOT EXISTS idx_marks_cust ON statement_marks(customer_id)",
    "CREATE INDEX IF NOT EXISTS idx_mr_date ON morning_rates(date)",
  ] as $q) { try { $db->exec($q); } catch (Throwable $t) {} }
  // ---- مایگریشن انواع مشتری به ۵ نوع ثابت ----
  try {
    // قدیمی‌ها: sarafi->shop ، temp->general ، هر چیز دیگر -> general
    $db->exec("UPDATE customers SET ctype='shop' WHERE ctype='sarafi'");
    $db->exec("UPDATE customers SET ctype='general' WHERE ctype='temp'");
    $db->exec("UPDATE customers SET ctype='general' WHERE ctype NOT IN ('general','shop','rep','bank','project')");
  } catch (Throwable $t) {}
  // اسعار: ترتیب نمایش (sort_order) — دالر بالا، بقیه قابل جابه‌جایی از صفحه اسعار
  db_add_col($db, 'currencies', 'sort_order', 'INTEGER DEFAULT 0');
  try {
    $n = (int)$db->query("SELECT COUNT(*) FROM currencies WHERE sort_order != 0")->fetchColumn();
    if ($n === 0) {
      // مقداردهی اولیه طبق ترتیب دلخواه: دالر اول، بعد افغانی، کلدار، تومان...
      $preferred = ['USD','AFN','PKR','TOMAN','EUR','AED','SAR','IQD','TRY','OMR','SEK','BHD','GBP','QAR','CAD','CNY','INR','SILVER'];
      $i = 10;
      foreach ($preferred as $code) {
        $db->prepare("UPDATE currencies SET sort_order=? WHERE code=?")->execute([$i, $code]);
        $i += 10;
      }
      // هر ارز جدید/جامانده که هنوز صفر است، آخر لیست
      $max = (int)$db->query("SELECT COALESCE(MAX(sort_order),0) FROM currencies")->fetchColumn();
      foreach ($db->query("SELECT code FROM currencies WHERE sort_order=0 ORDER BY code")->fetchAll(PDO::FETCH_COLUMN) as $code) {
        $max += 10;
        $db->prepare("UPDATE currencies SET sort_order=? WHERE code=?")->execute([$max, $code]);
      }
    }
  } catch (Throwable $t) {}
}

function setting(string $k, string $d=''): string {
  try { $v=db()->query("SELECT v FROM settings WHERE k=".db()->quote($k))->fetchColumn(); return $v===false?$d:(string)$v; }
  catch(Throwable $t){ return $d; }
}

// ---------------------------------------------------------------------------
// ناحیهٔ زمانی سیستم (تنظیمات تقویم): همهٔ strtotime/date()ها نظر به این ناحیه اعمال می‌شود
// — تاریخ‌های ثبت ردیف‌ها (created_at)، ساعت‌های روزنامه، و «امروز»
function app_tz(): string {
  static $valid = null;
  if ($valid === null) { $valid = timezone_identifiers_list(); }
  $z = setting('time_zone', '');
  return ($z !== '' && in_array($z, $valid, true)) ? $z : 'UTC';
}
function app_apply_timezone(): void {
  date_default_timezone_set(app_tz());
}

// ---------------------------------------------------------------------------
// بک‌آپ‌های خودکار — همیشه با VACUUM INTO (سازگار با WAL؛ نسخهٔ ناسازگار نمی‌گیریم).
//  • روزانه یک نسخهٔ خودکار   : data/backups/auto-YYYY-MM-DD.db      (۱۲ نسخهٔ اخیر)
//  • پیش از import و restore  : data/backups/pre-import-*.db        (۶ نسخهٔ اخیر)
// ---------------------------------------------------------------------------
function db_backup_dir(): string {
  $dir = DATA_DIR . '/backups';
  if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
  return $dir;
}

// ساختن فایل بک‌آپ با نام دقیق: برگشت مسیر کامل فایل در صورت موفقیت، در غیر آن null
function db_backup_into(string $filename): ?string {
  $path = db_backup_dir() . '/' . $filename;
  @unlink($path);
  try {
    db()->exec('VACUUM INTO ' . db()->quote($path));
    return is_file($path) ? $path : null;
  } catch (Throwable $t) { return null; }
}

// چرخش: فقط $keep تا از تازه‌ترین بک‌آپ‌های پیشوند داده‌شده نگه‌داری شود (اسامی تاریخ‌تابل)
function db_backups_rotate(string $prefix, int $keep): void {
  $files = glob(db_backup_dir() . '/' . $prefix . '-*.db') ?: [];
  rsort($files);
  foreach (array_slice($files, max(1, $keep)) as $f) { @unlink($f); }
}

// روزانه: فقط یک‌بار در روز و فقط درخواست‌های وب (عدم اجرا در CLI/تست‌ها)
function db_auto_backup_daily(): void {
  if (PHP_SAPI === 'cli') return;
  $target = db_backup_dir() . '/auto-' . date('Y-m-d') . '.db';
  if (is_file($target)) return;
  if (db_backup_into(basename($target)) !== null) {
    db()->exec('PRAGMA wal_checkpoint(TRUNCATE)'); // تمیزکاری روزانهٔ WAL — فایل اصلی جمع‌وجور می‌ماند
  }
  db_backups_rotate('auto', 12);
}

// احتیاط پیش از عملیات خطرناک دیتایی (import / restore)
function db_backup_precaution(string $prefix): ?string {
  if (PHP_SAPI === 'cli') return null; // تست‌ها: تابع مستقیم db_backup_into قابل استفاده است
  $p = db_backup_into($prefix . '-' . date('Ymd-His') . '.db');
  db_backups_rotate($prefix, 6);
  return $p;
}
