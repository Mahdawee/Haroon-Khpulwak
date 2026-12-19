// Guard the approved same-currency rules across all three places + staging behaviours.
// Static analysis mirrors tests/startup/check-bat.mjs — API endpoints call exit(), so they
// cannot be unit-invoked in-process; shape and placement are verified here, behaviour in
// tests/rate-input/dom.cjs (UI) and tests/customer-details/run.php (ledger).
import assert from 'node:assert/strict';
import fs from 'node:fs';
let n = 0;
const ok = (cond, msg) => { assert(cond, msg); n++; };
const read = (f) => fs.readFileSync(f, 'utf8');

// --- journal exchange: same paid/received currency rejected server-side (case-insensitive) ---
const lj = read('api/save_journal.php');
ok(lj.includes("'same-currency'"), 'save_journal returns same-currency error code');
ok(/strtoupper\(\$paidCur\)\s*===\s*strtoupper\(\$recCur\)/.test(lj), 'save_journal compares paid/received case-insensitively');
ok(lj.indexOf('same-currency') < lj.indexOf('->execute(['), 'save_journal guard runs before any insert');

// --- hawala exchange mode: send vs exchange currency rejected server-side ---
for (const [f, msg] of [['api/save_sent.php','ارز ارسال و ارز تبادله'],['api/save_rec.php','ارز دریافت و ارز تبادله']]) {
  const s = read(f);
  ok(s.includes("hawala_is_rate'] ?? '') === 'exchange'"), f + ' guard only applies to exchange mode');
  ok(/strtoupper\(\(string\)\$r\['send_currency'\]\) === strtoupper\(\(string\)\$r\['rec_currency'\]\)/.test(s), f + ' compares send/received case-insensitively');
  ok(s.includes(msg), f + ' has the approved Persian message');
}

// --- exchange module (تبادله) was already guarded — keep it that way ---
const ex = read('api/save_exchange.php') + read('lib/exchange.php');
ok(/نباید یکسان باشد/.test(ex), 'exchange module keeps its existing same-currency validation');

// --- UI guards mirror the server rules at add time (journal, sent, rec) ---
const js = read('assets/js/app.js');
ok(js.includes('o.paid_currency===o.recieved_currency'), 'journal mirror blocks equal paid/received');
ok(js.includes("o.rec_currency===o.send_currency"), 'hawala mirror blocks equal send/exchange currency');
ok(js.includes('ارز ارسال و ارز تبادله نباید یکی باشد') && js.includes('ارز دریافت و ارز تبادله نباید یکی باشد'), 'hawala mirror messages present');

// --- trans_num: duplicates allowed at staging (rule 8) ---
ok(!js.includes('function pushTransUnique'), 'duplicate-blocking staging helper removed for transactions');
ok(js.includes('function bumpTransNumber') && js.includes('TransNum'), 'auto +1 suggestion helper uses the TransNum module');
ok(/padStart\(m\[2\]\.length,\s*'0'\)/.test(read('assets/js/trans-num.js')), 'bump preserves zero-padding (TransNum module)');

// --- trans commissions post to the ledger both sides + company (rule 7) ---
const bal = read('lib/balance.php');
ok(/SUM\(from_comm\) fc,SUM\(to_comm\) tc FROM transactions GROUP BY from_account,to_account,currency/.test(bal), 'ledger_matrix aggregates per-transaction commissions');
ok((bal.match(/\['from_comm'\].*\(float\)\$r\['from_comm'\]/s) || bal.includes("(float)$r['from_comm']")), 'commission amounts are floats in ledger legs');
ok(bal.includes("+(float)$r['from_comm']+(float)$r['to_comm']"), 'ledger_sums keeps commissions on both system sides');

// --- journal exchange new ledger rule (rule 2): company credit leg receives+, company debit leg pays- ---
ok(bal.includes("$add($comp, $r['c'], 0, $r['s'])"), 'company paid leg credited on جمع‌تبادل');
const sides = bal.match(/function journal_sides_for_account[\s\S]*?\n}/);
ok(sides && sides[0].includes("'c_cur'=>$paidCur"), 'account-statement company side flips to credit(paid) on credit exchange');

// --- statement rows for commissions must carry the transaction number ---
const det = read('lib/transaction_details.php');
ok(det.includes("'trans_dr_comm'") && det.includes("'trans_cr_comm'"), 'commission detail kinds exist');
ok(/معامله\'.\' #\'\.\$num/.test(det.replace(/\s+/g,' ')) || det.includes("detail_label('معامله').' #'.$num"), 'transfer detail names the transaction number');

// --- opening balances no longer block deletion (rule 1) ---
const guard = read('lib/customer_guard.php');
ok(!/customer_transaction_references[\s\S]*?return \[[^\]]*opening_balances/.test(guard), 'opening_balances out of blocking references');
ok(guard.includes("DELETE FROM opening_balances WHERE customer_id=?"), 'opening rows deleted with the customer');



// --- formula selectors are gone everywhere; direction is automatic from the flag ---
for (const f of ['partials/modals.php', 'pages/journal_edit.php', 'pages/exchange_edit.php']) {
  const fsrc = read(f);
  ok(!/<select name="formula"/.test(fsrc), f + ' has no formula <select>');
  ok(/type="hidden" name="formula"/.test(fsrc), f + ' keeps a hidden formula input for the mirrors');
}
ok(!/type="radio"[^>]*micro-formula/.test(read('pages/micro_balance.php')), 'micro balance radios replaced by flag-derived symbol');


ok(!js.includes("paintFormulaViews"), 'direction painter removed again (no visible direction UI)');
ok(!js.includes("f.find('select[name=formula]')"), 'no select-formula queries left in mirrors');



// --- transactions staging: group-by selector + per-currency subtotals (rule 9) ---
ok(fs.existsSync('assets/js/trans-num.js'), 'TransNum module exists');
const foot = read('partials/footer.php');
ok(foot.indexOf('trans-num.js') > -1 && foot.indexOf('trans-num.js') < foot.indexOf('assets/js/app.js'), 'TransNum loads before app.js');
ok(read('partials/modals.php').includes('id="transGroupBy"'), 'group-by selector present on transactions staging');
ok(/TransNum&&|window\.TransNum/.test(js) && js.includes('trans-subtotal'), 'renderTrans groups and renders per-currency subtotal rows');
ok(js.includes('track') || js.includes('staging.trans.indexOf'), 'delete buttons keep the original row index while grouped');
// --- transactions Totals (mastersoft photo rule): Totals UNDER EACH ROW | بنام = amount+from_comm | جمع = amount+to_comm ---
ok(!read('partials/modals.php').includes('transStagingTotals'), 'no separate totals tfoot — Totals must follow each own row');
ok(js.includes('function transTotalsRowHtml'), 'per-row Totals renderer exists');
ok(/tb\.append\(transRowHtml\(r,i\)\);\s*tb\.append\(transTotalsRowHtml\(r\)\)/.test(js), 'Totals row renders directly under its own staged row');
ok(js.includes('function transFmt')&&js.includes("'en-US'")&&js.includes('maximumFractionDigits:2'), 'totals use comma-grouped formatting without forced decimals');
const flat=js.replace(/\s+/g,'');
ok(flat.includes('(+r.amount||0)+(+r.from_comm||0)'), 'debit side includes from_comm');
ok(flat.includes('(+r.amount||0)+(+r.to_comm||0)'), 'credit side includes to_comm');
ok(!js.includes("join('<br>')"), 'footer strip shows one simple total per side (mastersoft photo), not stacked lines');
ok(js.includes('trans-totals') && read('assets/css/style.css').includes('.trans-totals'), 'Totals row style class wired');
ok(fs.existsSync('tests/interaction/trans-totals.cjs') && read('tests/interaction/package.json').includes('trans-totals.cjs'), 'Totals interaction test registered');



// --- exchange profit/loss keeps its sale-currency unit visible (user's rule) ---
ok(read('pages/exchange.php').includes('به ارز فروش'), 'exchange list names the profit currency');
ok(read('pages/exchange_edit.php').includes('به ارز فروش'), 'exchange edit names the profit currency');
// --- pivot switch must ignore the stale raw rate/flag values of the same submit ---
const sr = read('api/save_rates.php');
ok(sr.indexOf('currency_set_base($base)') < sr.indexOf("foreach(($_POST['rate']"), 'switch runs before raw rate handling');
ok(sr.includes('$switched'), 'raw rates are skipped entirely when the pivot just changed');



// --- typed-value basis: the OTHER side always gets the INVERSE operation ---
ok(js.includes("pa = exRound2(exConvertBack(sa,rate,formula))"), 'exchange mirror inverts on the typed-sale path');
ok(/\$\('#jPaidAmt'\)\.val\(sarafiJRound\(mult \? \(a\/r\) : \(a\*r\)\)\)/.test(js), 'journal mirror rec-typed divides (pay-side inverse)');
ok(js.includes("sarafiJRound(mult ? (a*r) : (a/r))"), 'journal mirror paid-typed keeps forward (receive-side)');
const je = read('pages/journal_edit.php');
ok(je.includes("mult? a/rate : a*rate"), 'journal edit mirror rec-typed divides');
ok(je.includes("mult? b*rate : b/rate"), 'journal edit mirror paid-typed forward');
ok(js.includes("(mult ? (a/r) : (a*r)).toFixed(2)"), 'hawala exchange mirror rec-typed divides');
ok(js.includes("(mult ? (s*r) : (s/r)).toFixed(2)"), 'hawala exchange mirror send-typed forward');

// --- auto backup: daily VACUUM INTO + rotation snapshots, wired into boot/import/restore ---
const db = read('db.php');
ok(db.includes('function db_auto_backup_daily()'), 'daily auto-backup function exists');
ok(db.includes("'VACUUM INTO '"), 'snapshots use WAL-safe VACUUM INTO');
ok(db.includes("db_backups_rotate('auto', 12)"), 'auto backups rotate to 12');
ok(db.includes('/auto-') && db.includes("date('Y-m-d')"), 'daily snapshot is dated once per day');
ok(/db_migrate\(\$db\);[\s\S]{0,200}?db_auto_backup_daily\(\);/.test(db), 'auto-backup runs right after migrations version-stamp on boot');
ok(db.includes("PHP_SAPI === 'cli'"), 'backup helpers skip CLI/test runs');
const imp = read('api/import.php');
ok(imp.includes("db_backup_precaution('pre-import')"), 'import takes a pre-import precaution snapshot');
const res = read('api/restore.php');
ok(res.includes("db_backup_precaution('pre-restore')"), 'restore takes a pre-restore precaution snapshot');
ok(!res.includes('@copy(DB_FILE'), 'restore no longer raw-copies the live DB (WAL-unsafe)');

// --- quick save hotkey: F2 / Ctrl+S clicks the visible primary save button ---
ok(js.includes("e.key === 'F2'"), 'F2 save hotkey wired');
ok(js.includes("e.key === 's' || e.key === 'S'"), 'Ctrl+S save hotkey wired');
ok(js.includes('.btn-submit-all:visible') && js.includes('.modal.show'), 'hotkey targets the open modal primary save');

// --- backup suite exists for the sandbox runner ---
ok(fs.existsSync('tests/api-guards/backup.php'), 'functional backup test file exists');

// --- schema version gate: heavy init runs once, fast path afterwards ---
ok(db.includes('const DB_SCHEMA_VERSION'), 'schema version constant exists');
ok(db.includes("PRAGMA user_version="), 'schema version is stamped after full init');
ok(db.includes("PRAGMA user_version"), 'fast path reads user_version');
ok(/if \(\$fast\) \{\s*db_auto_backup_daily\(\);\s*return;/.test(db), 'fast path still backs up daily then skips heavy init');
ok(db.includes('PRAGMA wal_checkpoint(TRUNCATE)'), 'daily WAL truncation keeps the main file compact');

// --- conditional heavy assets + dead moment.js removed ---
const hdr = read('partials/header.php');
ok(hdr.includes('$page_needs_dt'), 'header computes the DataTables flag');
ok(hdr.includes('page_needs_dt') && !hdr.includes('assets/vendor/js/moment.min.js'), 'moment.js no longer loaded');
ok(!hdr.includes('src="assets/vendor/js/jquery.dataTables.min.js">') || hdr.includes('page_needs_dt') && hdr.indexOf('jquery.dataTables.min.js') > hdr.indexOf('$page_needs_dt'), 'DataTables scripts are conditional');
const dtpList = hdr.match(/\$dt_pages = \[([^\]]+)\]/);
ok(!dtpList || !(dtpList[1].includes("'settings'") && dtpList[1].includes("'dashboard'")), 'light pages are not in the DataTables allowlist');

// --- exchange journal (تبادل در جمع/بنام) direction: customer-exchange credit = cash IN (مبلغ برد آمد) ---
const bl = read('lib/balance.php');
ok(/if \(\$type === 'credit'\) return \['in_cur'=>\$paidCur, 'in_amt'=>\$paidAmt, 'out_cur'=>'', 'out_amt'=>0\.0\];/.test(bl),
  'journal_company_cash: جمع-تبادل ⇒ مبلغ برد ورود نقد');
ok(/return \['in_cur'=>'', 'in_amt'=>0\.0, 'out_cur'=>\$recCur, 'out_amt'=>\$recAmt\];/.test(bl),
  'journal_company_cash: بنام-تبادل ⇒ مبلغ رسید خروج نقد');
ok(!/if \(\$type === 'credit'\) return \['in_cur'=>'', 'in_amt'=>0\.0, 'out_cur'=>\$paidCur/.test(bl),
  'old wrong rule (paid out on credit) is gone');
const rz = read('pages/roznamcha.php');
ok(rz.includes("$jType==='credit' && !$isCompRow") && rz.includes("$credit[]=$r; continue;"),
  'roznamcha routes credit-exchange paid leg into the جمع list');

// --- hawala names required (completely empty rejected; a single character — even space — is accepted) ---
for (const f of ['api/save_sent.php', 'api/save_rec.php', 'api/update_sent.php', 'api/update_rec.php']) {
  const s = read(f);
  ok(s.includes("'name-required'"), f + ' rejects fully-empty sender/receiver (422)');
  ok(s.includes("['sender'] ?? '') === ''") || s.includes("$_POST[$nf] === ''"), f + ' accepts single-character names (no trim-reject)');
  ok(!s.includes("trim((string)($r['sender'] ?? '')"), f + ' space-only names are NOT rejected');
}
// --- number fields: live input filter (digits kept, junk stripped while typing) + 422 backstop with «اطلاعات نامطلوب» ---
ok(js.includes("[name=hawala_num], [name=trans_num], .stg-num"), 'live digit filter bound to all number fields');
ok(js.includes("replace(/[^0-9]/g, '')"), 'live filter keeps only digits');
ok(js.includes("function sarafiNumOk"), 'silent backstop validation helper kept');
for (const [f, field] of [['api/save_sent.php', 'hawala_num'], ['api/save_rec.php', 'hawala_num'],
  ['api/update_sent.php', 'hawala_num'], ['api/update_rec.php', 'hawala_num'], ['api/save_transactions.php', 'trans_num']]) {
  const s = read(f);
  ok(s.includes(field + "'] ?? ''") || s.includes(field + "'])"), f + ' references ' + field);
  ok(/preg_match\('\/\^\[0-9\]\+\$\/'/.test(s), f + ' enforces digits-only (Latin digits) for ' + field);
  ok(s.includes('اطلاعات نامطلوب (Unprocessable Data)'), f + ' server backstop replies with the sanctioned bad-data message');
  ok(s.includes('422'), f + ' answers 422 Unprocessable Content');
}
// --- client mirrors: required-name check (empty only) at all add/edit paths ---
const nameChecks = (js.match(/نام فرستنده و نام گیرنده ضروری است/g) || []).length;
ok(nameChecks >= 4, 'name-required applied in sent/rec add + edit paths (found ' + nameChecks + ')');
const emptyNameChecks = (js.match(/\(o\.sender\|\|''\)===''/g) || []).length;
ok(emptyNameChecks >= 4, 'client checks empty-only (not trimmed) at all paths (found ' + emptyNameChecks + ')');

// --- numbers are REQUIRED (never saved empty): client auto-restores «last+1» before continuing ---
ok(js.includes('function hawalaEnsureNumber') && js.includes('hawalaNext(kind'), 'hawala add-path auto-fills last+1 per rep when the number is empty');
ok(js.includes('function transEnsureNumber'), 'transaction add-path auto-fills next number when empty');
ok(js.includes('نمبر حواله ضروری است') && js.includes('نمبر معامله ضروری است'), 'client number-required messages wired');
const ensureCalls = (js.match(/hawalaEnsureNumber\('(sent|rec)',/g) || []).length;
ok(ensureCalls === 2, 'both sent and rec add-paths run the number guarantee (found ' + ensureCalls + ')');
// --- server: 422 for empty numbers on create + edit endpoints ---
for (const [f, msg] of [['api/save_sent.php', 'نمبر حواله ضروری است'], ['api/save_rec.php', 'نمبر حواله ضروری است'],
  ['api/update_sent.php', 'نمبر حواله ضروری است'], ['api/update_rec.php', 'نمبر حواله ضروری است'], ['api/save_transactions.php', 'نمبر معامله ضروری است']]) {
  const s = read(f);
  ok(s.includes("'number-required'"), f + ' rejects empty number (422 number-required)');
  ok(s.includes(msg), f + ' replies with the approved required-number message');
}
// --- HTML hard validation mirrors the rule ---
const mds = read('partials/modals.php');
ok(/name="hawala_num"[\s\S]{0,160}?required/g && (mds.match(/name="hawala_num"[\s\S]{0,200}?required/g) || []).length === 2, 'both hawala number inputs are required in HTML');
ok(/name="trans_num"[\s\S]{0,200}?required/.test(mds), 'transaction number input is required in HTML');

// --- timezone setting: applied at boot, selectable in the calendar settings ---
ok(db.includes('function app_tz()') && db.includes('timezone_identifiers_list()'), 'app_tz resolves a valid stored timezone');
ok(db.includes('function app_apply_timezone()') && db.includes('date_default_timezone_set(app_tz())'), 'timezone application helper exists');
const cfg = read('config.php');
ok(/db_init\(\);\s*\n?[^}]*?app_apply_timezone\(\);/.test(cfg) || cfg.indexOf('app_apply_timezone()') > cfg.indexOf('db_init()'), 'config applies timezone right after boot init');
const cal = read('pages/calendar.php');
ok(cal.includes("name=\"k\" value=\"time_zone\""), 'calendar settings posts to the time_zone key');
ok(cal.includes("'Asia/Kabul'"), 'Kabul is an offered timezone');
ok(cal.includes('app_tz()'), 'calendar page shows the current effective zone');
ok(fs.existsSync('tests/api-guards/timezone.php'), 'functional timezone test file exists');

console.log('OK api-guards checks:', n);
