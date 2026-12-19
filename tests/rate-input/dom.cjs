// تست DOM واقعی همه فرم‌های تبادله با کد نهایی — نسخه ۴:
// + اسکریپت واقعی صفحه ویرایش تبادله (استخراج از PHP) + حالت ویرایش حواله (ورودی/خروجی)
const fs = require('fs');
const path = require('path');
const root = path.resolve(__dirname, '../..');
const { JSDOM } = require('jsdom');
const CURS = '<option value=""></option><option value="USD">USD</option><option value="AFN">AFN</option><option value="EUR">EUR</option>';
const html = `<!DOCTYPE html><html><body>
<form id="exchangeForm">
  <select name="ex_type" id="exTypeSel"><option value="cash_exchange">cash</option><option value="account_exchange">acc</option><option value="client_to_client">c2c</option></select>
  <select name="sale_purchase" id="exSpSel"><option value="purchase">p</option><option value="sale">s</option></select>
  <select name="purchase_currency" id="exPurchaseCur">${CURS}</select>
  <select name="sale_currency" id="exSaleCur">${CURS}</select>
  <input name="purchase_amount" id="exPurchaseAmount"><input name="sale_amount" id="exSaleAmount">
  <input name="rate" id="exRate"><input type="hidden" name="formula" id="exFormula" value="multiply">
  <input name="daily_rate" id="exDailyRate"><input type="hidden" id="exRateDefault"><input type="hidden" id="exSaleDefault">
  <input type="hidden" id="exProfitStatus" value="neutral"><input type="hidden" id="exCalcInput" value="sale_amount">
  <input type="hidden" id="exEditId" value="">
  <input id="exSaleDefaultView"><input id="exProfitView"><span id="exProfitBadge"></span>
  <div id="exBuyAccCol"><select name="purchase_account" id="exBuySel"></select></div>
  <div id="exSaleAccCol"><select name="sale_account" id="exSaleSel"></select></div>
  <span id="exLockHint"></span><span id="exLockHint2"></span><small id="exTypeHint"></small>
  <span id="exBuyBal"></span><span id="exSaleBal"></span>
</form>
<form id="journalForm">
  <select name="account_id"><option value=""></option><option value="C1">1 comp</option><option value="CX">999 X</option></select>
  <input name="date"><input name="description">
  <select name="trans_type"><option value="debit">debit</option><option value="credit">credit</option></select>
  <select name="journal_type" id="jJournalType"><option value="simple">s</option><option value="exchange">e</option></select>
  <input name="rate" id="jRate"><input type="hidden" name="formula" id="jFormula" value="multiply">
  <div id="jExSides"><div id="jPaidBlock"><select name="paid_currency">${CURS}</select><input name="paid_amount" id="jPaidAmt"><span id="jPaidNum"></span><span id="jPaidTag"></span></div>
  <div id="jRecBlock"><select name="recieved_currency">${CURS}</select><input name="recieved_amount" id="jRecAmt"><span id="jRecNum"></span><span id="jRecTag"></span></div></div>
  <span id="jSideHint"></span><div class="je-simple"></div><div class="je-ex"></div>
</form>
<table id="journalStaging"></table><button id="journalAdd"></button>
<form id="sentForm">
  <input name="hawala_num" value="1"><input name="sender" value="Ali"><input name="receiver" value="Zaman">
  <select name="hawala_is_rate"><option value="simple">s</option><option value="exchange">e</option></select>
  <select name="send_currency">${CURS}</select>
  <input name="send_amount"><select name="rec_currency">${CURS}</select>
  <input name="rec_amount"><input name="rate"><input type="hidden" name="formula" id="sentFormula" value="multiply">
  <div class="hawala-ex-col d-none"></div><div class="ex-only d-none"></div><div class="hawala-simple-col"></div>
</form>
<table id="sentStaging"></table><span id="sentTotals"></span><span id="sentCount"></span><button id="sentAdd"></button>
<table id="recStaging"></table><span id="recTotals"></span><span id="recCount"></span><button id="recAdd"></button>
<form id="transForm"><input name="trans_num"><select name="currency">${CURS}</select><input name="amount"><select name="from_account"><option value="C1">1 comp</option><option value="CX">999 X</option></select><select name="to_account"><option value="C1">1 comp</option><option value="CX">999 X</option></select><input name="from_comm"><input name="to_comm"></form>
<select id="transGroupBy"><option value=""></option><option value="from_account"></option><option value="to_account"></option><option value="currency"></option></select>
<table id="transStaging"></table><span id="transDebitTotal"></span><span id="transCreditTotal"></span><button id="transAdd"></button>
<form id="recForm">
  <input name="hawala_num" value="1"><input name="sender" value="Ali"><input name="receiver" value="Zaman">
  <select name="from_account" id="recFromSel"><option value=""></option><option value="RP">rep</option></select>
  <select name="hawala_is_rate"><option value="simple">s</option><option value="exchange">e</option></select>
  <select name="send_currency">${CURS}</select>
  <input name="send_amount"><select name="rec_currency">${CURS}</select>
  <input name="rec_amount"><input name="rate"><input type="hidden" name="formula" id="recFormula" value="divide">
  <div class="hawala-ex-col d-none"></div><div class="ex-only d-none"></div><div class="hawala-simple-col"></div>
</form>
<form id="journalEditForm">
  <select name="trans_type"><option value="debit">d</option><option value="credit">c</option></select>
  <select name="journal_type" id="jeType"><option value="simple">s</option><option value="exchange">e</option></select>
  <div id="jeSimpleRow"></div>
  <div id="jeExchangeRow">
    <input name="rate" id="jeRate"><input type="hidden" name="formula" id="jeFormula" value="multiply">
    <div id="jeSides"><div id="jePaidBlock"><select name="paid_currency">${CURS}</select><input name="paid_amount" id="jePaidAmt"><span id="jePaidNum"></span><span id="jePaidTag"></span></div>
    <div id="jeRecBlock"><select name="recieved_currency">${CURS}</select><input name="recieved_amount" id="jeRecAmt"><span id="jeRecNum"></span><span id="jeRecTag"></span></div></div>
  </div>
  <input type="checkbox" id="jeMashkok"><input type="hidden" id="jeMashkokHidden"><input type="checkbox" id="jeComm"><input type="hidden" id="jeCommHidden">
</form>
<form id="exchangeEditForm">
  <select name="ex_type" id="exeType"><option value="cash_exchange">cash</option><option value="account_exchange">acc</option><option value="client_to_client">c2c</option></select>
  <select name="sale_purchase" id="exeSp"><option value="purchase">p</option><option value="sale">s</option></select>
  <select name="purchase_currency" id="exePCur">${CURS}</select>
  <select name="sale_currency" id="exeSCur">${CURS}</select>
  <input name="purchase_amount" id="exePAmt"><input name="sale_amount" id="exeSAmt">
  <input name="rate" id="exeRate"><input type="hidden" name="formula" id="exeFormula" value="multiply">
  <input name="daily_rate" id="exeDailyRate"><input type="hidden" id="exeRateDefault"><input type="hidden" id="exeSaleDefault">
  <input type="hidden" id="exeProfitStatus" value="neutral"><input type="hidden" id="exeCalcInput" value="sale_amount">
  <input id="exeSaleDefaultView"><input id="exeProfitView"><span id="exeProfitBadge"></span>
  <div id="exeBuyAccCol"><select name="purchase_account" id="exeBuySel"><option value="C1">1 comp</option><option value="CX">999 X</option></select></div>
  <div id="exeSaleAccCol"><select name="sale_account" id="exeSaleSel"><option value="C1">1 comp</option><option value="CX">999 X</option></select></div>
  <span id="exeLockHint"></span><small id="exeTypeHint"></small><span id="exeFormulaHint"></span>
  <span id="exeBuyBal"></span><span id="exeSaleBal"></span>
  <div id="exeCurWarn"></div>
</form>
<input type="hidden" id="sentEditId" value=""><input type="hidden" id="recEditId" value="">
</body></html>`;
const dom = new JSDOM(html, { url: 'http://localhost/', runScripts: 'outside-only' });
const { window } = dom;
window.APP = {
  lang: 'fa', today: '2026-09-19',
  currencies: [
    { code: 'USD', name_fa: 'دالر', rate_to_usd: 68, formula: 'multiply' },
    { code: 'AFN', name_fa: 'افغانی', rate_to_usd: 1, formula: 'divide' },
    { code: 'EUR', name_fa: 'یورو', rate_to_usd: 73.91304347826087, formula: 'multiply' },
  ],
  customers: [
    { id: 'C1', code: '1', firstname: 'حساب', lastname: 'شرکت', ctype: 'general' },
    { id: 'CX', code: '999', firstname: 'مشتری', lastname: 'ایکس', ctype: 'general' },
    { id: 'RP', code: '7', firstname: 'نمایندگی', lastname: 'کابل', ctype: 'rep' },
  ],
};
global.window = window; global.document = window.document; global.navigator = window.navigator;
window.eval(fs.readFileSync(path.join(root, 'assets/vendor/js/jquery-3.7.1.min.js'), 'utf8'));
const $ = window.jQuery;
window.$ = window.jQuery = $;
// استاب‌ها
$.fn.select2 = function () { return this; };
$.fn.modal = function () { return this; };
window.__swal = []; window.Swal = { fire: (o) => { window.__swal.push(String((o&&o.titleText)||(o&&o.title)||'')); return Promise.resolve({}); } };
window.bootstrap = { Modal: { getOrCreateInstance: () => ({ show: () => {} }) } };
$.getJSON = function (u, d, cb) { if (typeof cb === 'function') cb({ balance: 0, debit: 0, credit: 0 }); return { fail: function () {} }; };
// ماژول انتقال + سپس app.js نهایی داخل همین window (همان ترتیب footer)
window.eval(fs.readFileSync(path.join(root, 'assets/js/trans-num.js'), 'utf8'));
window.eval(fs.readFileSync(path.join(root, 'assets/js/app.js'), 'utf8'));
// اسکریپت واقعی صفحه ویرایش ژورنال — استخراج از فایل PHP نهایی (با استاب اکوهای PHP)
let jeScript = fs.readFileSync(path.join(root, 'pages/journal_edit.php'), 'utf8');
const mJE = jeScript.match(/<script>([\s\S]*?)<\/script>/);
if (!mJE) { console.log('NO JE SCRIPT FOUND'); process.exit(1); }
jeScript = mJE[1]
  .replace(/<\?=\s*\$ro\?'true':'false'\s*\?>/g, 'false')
  .replace(/<\?=\s*t\('([^']*)'\)\s*\?>/g, '$1');
if (jeScript.includes('<?')) { console.log('UNSTUBBED PHP ECHO IN JE SCRIPT'); process.exit(1); }
// مقادیر ذخیره‌شده ردیف ژورنال (بنام، USD→AFN، ۱۰۰ → ۶۸۰۰ @ ۶۸) — قبل از اجرای اسکریپت صفحه
$('#journalEditForm [name=trans_type]').val('debit');
$('#jeType').val('exchange');
$('#jeRate').val('68'); $('#jeFormula').val('multiply');
$('#journalEditForm [name=paid_currency]').val('USD'); $('#jePaidAmt').val('100');
$('#journalEditForm [name=recieved_currency]').val('AFN'); $('#jeRecAmt').val('6800');
window.eval(jeScript);
// اسکریپت واقعی صفحه ویرایش تبادله — استخراج از فایل PHP نهایی
let xeScript = fs.readFileSync(path.join(root, 'pages/exchange_edit.php'), 'utf8');
const mXE = xeScript.match(/<script>([\s\S]*?)<\/script>/);
if (!mXE) { console.log('NO XE SCRIPT FOUND'); process.exit(1); }
xeScript = mXE[1].replace(/<\?=\s*\$accFixed\s*\?\s*'true'\s*:\s*'false'\s*\?>/g, 'false');
if (xeScript.includes('<?')) { console.log('UNSTUBBED PHP ECHO IN XE SCRIPT'); process.exit(1); }
// ردیف ذخیره‌شده تبادله: نقد، خرید ۱۰۰ USD @ ۶۸ → فروش ۶۸۰۰ AFN — قبل از ready
$('#exeType').val('cash_exchange'); $('#exeSp').val('purchase');
$('#exePCur').val('USD'); $('#exePAmt').val('100');
$('#exeSCur').val('AFN'); $('#exeSAmt').val('6800');
$('#exeRate').val('68'); $('#exeDailyRate').val('68'); $('#exeFormula').val('multiply');
$('#exeRateDefault').val('68'); $('#exeCalcInput').val('purchase_amount');
$('#exeBuySel').val('C1'); $('#exeSaleSel').val('C1');
window.eval(xeScript);

let fails = 0;
const t = (name, cond, extra = '') => { console.log(`[${cond ? 'OK' : 'FAIL'}] ${name}${extra ? ' — ' + extra : ''}`); if (!cond) fails++; };
const setSel = (sel, v) => { $(sel).val(v).trigger('change'); };
const type = (sel, v) => { $(sel).val(v).trigger('input'); };   // شبیه‌سازی تایپ کامل
const typeChars = (sel, chars) => { let cur = ''; for (const ch of chars) { cur += ch; $(sel).val(cur).trigger('input'); } };

setTimeout(() => {  // بعد از ready
  try {
    // ===== EXCHANGE (popup) =====
    setSel('#exPurchaseCur', 'USD'); setSel('#exSaleCur', 'AFN');
    t('E1 autofill rate=68', $('#exRate').val() === '68', 'got ' + $('#exRate').val());
    type('#exPurchaseAmount', '100');
    t('E2 pa=100 -> sa=6800', $('#exSaleAmount').val() === '6800', 'got ' + $('#exSaleAmount').val());
    type('#exSaleAmount', '6400');
    t('E3 sa=6400 (AFN typed) -> pa=94.12 (divides into USD)', $('#exPurchaseAmount').val() === '94.12', 'got ' + $('#exPurchaseAmount').val());
    type('#exRate', '');
    t('E4 cleared rate stays empty', $('#exRate').val() === '', 'got ' + $('#exRate').val());
    typeChars('#exRate', '64.54');
    t('E5 decimal 64.54 types fully', $('#exRate').val() === '64.54', 'got ' + $('#exRate').val());
    type('#exPurchaseAmount', '100');
    t('E6 100 x 64.54 = 6454', $('#exSaleAmount').val() === '6454', 'got ' + $('#exSaleAmount').val());
    // دستیِ کهنه + عوض شدن جفت → تازه‌سازی از بازار
    type('#exRate', '70'); setSel('#exFormula', 'multiply');
    setSel('#exSaleCur', 'EUR');
    t('E7 pair->USD/EUR refreshes rate=1.086957 formula=divide',
      $('#exRate').val() === '1.086957' && $('#exFormula').val() === 'divide',
      `rate=${$('#exRate').val()} f=${$('#exFormula').val()}`);
    type('#exPurchaseAmount', '100');
    t('E7b 100/1.086957 = 92', $('#exSaleAmount').val() === '92', 'got ' + $('#exSaleAmount').val());
    setSel('#exSaleCur', 'AFN');
    typeChars('#exPurchaseAmount', '100');
    t('E8 char-typing pa=100 -> sa=6800', $('#exSaleAmount').val() === '6800', 'got ' + $('#exSaleAmount').val());
    // ===== JOURNAL (modal) =====
    $('#journalForm [name=trans_type]').val('debit');
    setSel('#jJournalType', 'exchange');
    $('#journalForm [name=paid_currency]').val('USD').trigger('change');
    $('#journalForm [name=recieved_currency]').val('AFN').trigger('change');
    t('J1 autofill rate=68 formula=multiply', $('#jRate').val() === '68' && $('#jFormula').val() === 'multiply', `rate=${$('#jRate').val()} f=${$('#jFormula').val()}`);
    type('#jPaidAmt', '100');
    t('J2 paid=100 -> rec=6800', $('#jRecAmt').val() === '6800', 'got ' + $('#jRecAmt').val());
    type('#jRecAmt', '7000');
    t('J3 rec=7000 (AFN typed) -> paid=102.94 (divides into USD)', $('#jPaidAmt').val() === '102.94', 'got ' + $('#jPaidAmt').val());
    $('#journalForm [name=trans_type]').val('credit').trigger('change');
    type('#jRecAmt', '6400');
    t('J4 credit: rec=6400 -> paid=94.12 (divides into USD)', $('#jPaidAmt').val() === '94.12', 'got ' + $('#jPaidAmt').val());
    // ★ سناریوی کهنه: دستی ۷۰/ضرب + عوض شدن جفت → باید از بازار تازه شود
    type('#jRate', '70'); setSel('#jFormula', 'multiply');
    $('#journalForm [name=recieved_currency]').val('EUR').trigger('change');
    t('J5 pair->USD/EUR refreshes rate=1.086957 formula=divide',
      $('#jRate').val() === '1.086957' && $('#jFormula').val() === 'divide',
      `rate=${$('#jRate').val()} f=${$('#jFormula').val()}`);
    type('#jPaidAmt', '100');
    t('J6 paid USD 100 -> rec EUR 92', $('#jRecAmt').val() === '92', 'got ' + $('#jRecAmt').val());
    $('#journalForm [name=recieved_currency]').val('AFN').trigger('change');
    typeChars('#jPaidAmt', '6800');
    t('J7 char-typing paid=6800 -> rec=462400', $('#jRecAmt').val() === '462400', 'got ' + $('#jRecAmt').val());
    // ===== HAWALA SENT =====
    setSel('#sentForm select[name=hawala_is_rate]', 'exchange');
    $('#sentForm [name=send_currency]').val('USD').trigger('change');
    $('#sentForm [name=rec_currency]').val('AFN').trigger('change');
    t('H1 autofill rate=68', $('#sentForm [name=rate]').val() === '68', 'got ' + $('#sentForm [name=rate]').val());
    type('#sentForm [name=send_amount]', '100');
    t('H2 send=100 -> rec=6800.00', $('#sentForm [name=rec_amount]').val() === '6800.00', 'got ' + $('#sentForm [name=rec_amount]').val());
    type('#sentForm [name=rec_amount]', '7000');
    t('H3 rec=7000 -> send=102.94', $('#sentForm [name=send_amount]').val() === '102.94', 'got ' + $('#sentForm [name=send_amount]').val());
    // ★ سناریوی کهنه در حواله
    type('#sentForm [name=rate]', '70'); setSel('#sentForm [name=formula]', 'multiply');
    type('#sentForm [name=send_amount]', '100');
    t('H4 manual 70 in effect: rec=7000.00', $('#sentForm [name=rec_amount]').val() === '7000.00', 'got ' + $('#sentForm [name=rec_amount]').val());
    $('#sentForm [name=rec_currency]').val('EUR').trigger('change');
    t('H5 pair->USD/EUR refreshes rate=1.086957 formula=divide',
      $('#sentForm [name=rate]').val() === '1.086957' && $('#sentForm [name=formula]').val() === 'divide',
      `rate=${$('#sentForm [name=rate]').val()} f=${$('#sentForm [name=formula]').val()}`);
    type('#sentForm [name=send_amount]', '100');
    t('H6 send USD 100 -> rec EUR 92.00', $('#sentForm [name=rec_amount]').val() === '92.00', 'got ' + $('#sentForm [name=rec_amount]').val());
    $('#sentForm [name=rec_currency]').val('AFN').trigger('change');
    typeChars('#sentForm [name=send_amount]', '100');
    t('H7 char-typing send=100 -> rec=6800.00', $('#sentForm [name=rec_amount]').val() === '6800.00', 'got ' + $('#sentForm [name=rec_amount]').val());
    setSel('#sentForm select[name=hawala_is_rate]', 'simple');
    type('#sentForm [name=send_amount]', '50');
    t('H8 simple mirror rec=50', $('#sentForm [name=rec_amount]').val() === '50', 'got ' + $('#sentForm [name=rec_amount]').val());
    // ===== HAWALA REC =====
    setSel('#recForm select[name=hawala_is_rate]', 'exchange');
    $('#recForm [name=send_currency]').val('USD').trigger('change');
    $('#recForm [name=rec_currency]').val('AFN').trigger('change');
    t('R1 recForm autofill rate=68', $('#recForm [name=rate]').val() === '68', 'got ' + $('#recForm [name=rate]').val());
    type('#recForm [name=rec_amount]', '6800');
    t('R2 recForm rec=6800 -> send=100.00', $('#recForm [name=send_amount]').val() === '100.00', 'got ' + $('#recForm [name=send_amount]').val());
    // ===== JOURNAL EDIT PAGE (real script from PHP) =====
    t('JE1 stored values sacred on load + both editable + paid tag',
      $('#jePaidAmt').val() === '100' && $('#jeRecAmt').val() === '6800' && $('#jeRate').val() === '68'
      && $('#jePaidAmt').prop('readOnly') === false && $('#jeRecAmt').prop('readOnly') === false
      && $('#jePaidTag').text() === '(ورودی)',
      `paid=${$('#jePaidAmt').val()} rec=${$('#jeRecAmt').val()} rate=${$('#jeRate').val()} tag=${$('#jePaidTag').text()}`);
    type('#jeRecAmt', '7000');
    t('JE2 type rec=7000 -> paid=102.94 (divides into USD)', $('#jePaidAmt').val() === '102.94', 'got ' + $('#jePaidAmt').val());
    type('#jePaidAmt', '100');
    t('JE3 type paid=100 -> rec=6800', $('#jeRecAmt').val() === '6800', 'got ' + $('#jeRecAmt').val());
    $('#journalEditForm [name=trans_type]').val('credit').trigger('change');
    type('#jeRecAmt', '6400');
    t('JE4 credit: rec first + rec=6400 -> paid=94.12 (divides into USD)',
      $('#jeSides').children().first().attr('id') === 'jeRecBlock' && $('#jePaidAmt').val() === '94.12',
      `first=${$('#jeSides').children().first().attr('id')} paid=${$('#jePaidAmt').val()}`);
    type('#jeRate', '70'); setSel('#jeFormula', 'multiply');
    $('#journalEditForm [name=recieved_currency]').val('EUR').trigger('change');
    t('JE5 pair->USD/EUR refreshes rate=1.086957 formula=divide',
      $('#jeRate').val() === '1.086957' && $('#jeFormula').val() === 'divide',
      `rate=${$('#jeRate').val()} f=${$('#jeFormula').val()}`);
    type('#jePaidAmt', '100');
    t('JE5b paid USD 100 -> rec EUR 92', $('#jeRecAmt').val() === '92', 'got ' + $('#jeRecAmt').val());
    setSel('#jeFormula', 'multiply');
    t('JE6 formula->multiply: rec=108.7', $('#jeRecAmt').val() === '108.7', 'got ' + $('#jeRecAmt').val());
    // ===== EXCHANGE EDIT PAGE (real script from PHP) =====
    t('XE1 stored values sacred on load',
      $('#exePAmt').val() === '100' && $('#exeSAmt').val() === '6800' && $('#exeRate').val() === '68' && $('#exeFormula').val() === 'multiply',
      `pa=${$('#exePAmt').val()} sa=${$('#exeSAmt').val()} rate=${$('#exeRate').val()}`);
    type('#exeSAmt', '6400');
    t('XE2 type sa=6400 (AFN typed) -> pa=94.12 (divides into USD)', $('#exePAmt').val() === '94.12', 'got ' + $('#exePAmt').val());
    type('#exePAmt', '200');
    t('XE3 type pa=200 -> sa=13600', $('#exeSAmt').val() === '13600', 'got ' + $('#exeSAmt').val());
    type('#exeRate', '70'); setSel('#exeFormula', 'multiply');
    setSel('#exeSCur', 'EUR');
    t('XE4 pair->USD/EUR refreshes rate=1.086957 formula=divide',
      $('#exeRate').val() === '1.086957' && $('#exeFormula').val() === 'divide',
      `rate=${$('#exeRate').val()} f=${$('#exeFormula').val()}`);
    t('XE4b sa recomputed 200/1.086957=184', $('#exeSAmt').val() === '184', 'got ' + $('#exeSAmt').val());
    type('#exePAmt', '100');
    t('XE4c pa=100 -> sa=92', $('#exeSAmt').val() === '92', 'got ' + $('#exeSAmt').val());
    type('#exeDailyRate', '70');
    t('XE5 manual daily: rate untouched + rateDefault=70',
      $('#exeRate').val() === '1.086957' && $('#exeRateDefault').val() === '70',
      `rate=${$('#exeRate').val()} rd=${$('#exeRateDefault').val()}`);
    // ===== HAWALA EDIT MODE (real openSentEdit/openRecEdit) =====
    window.openSentEdit({ id: '7', hawala_is_rate: 'exchange', send_currency: 'USD', send_amount: '100', rec_currency: 'AFN', rec_amount: '6800', rate: '68', formula: 'multiply' });
    t('HE1 edit-open keeps stored values',
      $('#sentEditId').val() === '7' && $('#sentForm [name=send_amount]').val() === '100' && $('#sentForm [name=rec_amount]').val() === '6800' && $('#sentForm [name=rate]').val() === '68',
      `send=${$('#sentForm [name=send_amount]').val()} rec=${$('#sentForm [name=rec_amount]').val()} rate=${$('#sentForm [name=rate]').val()}`);
    type('#sentForm [name=rec_amount]', '7000');
    t('HE2 edit: type rec=7000 -> send=102.94', $('#sentForm [name=send_amount]').val() === '102.94', 'got ' + $('#sentForm [name=send_amount]').val());
    type('#sentForm [name=send_amount]', '100');
    t('HE3 edit: type send=100 -> rec=6800.00', $('#sentForm [name=rec_amount]').val() === '6800.00', 'got ' + $('#sentForm [name=rec_amount]').val());
    $('#sentForm [name=rec_currency]').val('EUR').trigger('change');
    t('HE4 edit pair->USD/EUR refreshes rate=1.086957 formula=divide',
      $('#sentForm [name=rate]').val() === '1.086957' && $('#sentForm [name=formula]').val() === 'divide',
      `rate=${$('#sentForm [name=rate]').val()} f=${$('#sentForm [name=formula]').val()}`);
    type('#sentForm [name=send_amount]', '100');
    t('HE4b edit: send USD 100 -> rec EUR 92.00', $('#sentForm [name=rec_amount]').val() === '92.00', 'got ' + $('#sentForm [name=rec_amount]').val());
    setSel('#sentForm select[name=hawala_is_rate]', 'simple');
    type('#sentForm [name=send_amount]', '50');
    t('HE5 edit simple: mirror rec=50 cur=USD',
      $('#sentForm [name=rec_amount]').val() === '50' && $('#sentForm [name=rec_currency]').val() === 'USD',
      `rec=${$('#sentForm [name=rec_amount]').val()} cur=${$('#sentForm [name=rec_currency]').val()}`);
    window.openRecEdit({ id: '9', hawala_is_rate: 'exchange', send_currency: 'USD', send_amount: '200', rec_currency: 'AFN', rec_amount: '13600', rate: '68', formula: 'multiply' });
    t('HE6 rec-edit-open keeps stored values',
      $('#recEditId').val() === '9' && $('#recForm [name=send_amount]').val() === '200' && $('#recForm [name=rec_amount]').val() === '13600',
      `send=${$('#recForm [name=send_amount]').val()} rec=${$('#recForm [name=rec_amount]').val()}`);
    type('#recForm [name=rec_amount]', '6800');
    t('HE6b rec-edit: type rec=6800 -> send=100.00', $('#recForm [name=send_amount]').val() === '100.00', 'got ' + $('#recForm [name=send_amount]').val());
    window.exFillFrom({id:12, ex_type:'cash_exchange', sale_purchase:'purchase',
      purchase_currency:'USD', sale_currency:'AFN', purchase_amount:6800, sale_amount:100,
      rate:68, daily_rate:68, formula:'multiply', calculation_input:'purchase_amount'});
    t('popup edit preserves stored formula and amounts', $('#exFormula').val()==='multiply' && $('#exPurchaseAmount').val()==='6800' && $('#exSaleAmount').val()==='100');
    window.exFillFrom({id:13, ex_type:'cash_exchange', sale_purchase:'purchase',
      purchase_currency:'USD', sale_currency:'AFN', purchase_amount:94.12, sale_amount:6400,
      rate:68, daily_rate:68, formula:'multiply', calculation_input:'purchase_amount'});
    t('popup edit preserves legacy inverse amounts until user acts', $('#exPurchaseAmount').val()==='94.12' && $('#exSaleAmount').val()==='6400');
    // Four requested screens: BOTH sides use the selected operator, never its inverse.
    const screens = [
      {name:'exchange create', a:'#exPurchaseAmount', b:'#exSaleAmount', rate:'#exRate', formula:'#exFormula', hint:'#exLockHint2'},
      {name:'exchange edit', a:'#exePAmt', b:'#exeSAmt', rate:'#exeRate', formula:'#exeFormula', hint:'#exeFormulaHint'},
      {name:'journal create', a:'#jPaidAmt', b:'#jRecAmt', rate:'#jRate', formula:'#jFormula', kind:'#journalForm [name=trans_type]'},
      {name:'journal edit', a:'#jePaidAmt', b:'#jeRecAmt', rate:'#jeRate', formula:'#jeFormula', kind:'#journalEditForm [name=trans_type]'}
    ];
    for(const screen of screens){
      for(const kind of (screen.kind ? ['debit','credit'] : ['exchange'])){
        if(screen.kind) setSel(screen.kind, kind);
        type(screen.rate, '68');
        for(const formula of ['multiply','divide']){
          setSel(screen.formula, formula);
          for(const [base, output] of [[screen.a,screen.b],[screen.b,screen.a]]){
            const input = formula==='multiply' ? '100' : '6800';
            const expected = base===screen.a
              ? (formula==='multiply' ? 6800 : 100)
              : (formula==='multiply' ? +(100/68).toFixed(2) : +(6800*68).toFixed(2));
            typeChars(base, input);
            t(`${screen.name}/${kind}/${formula}/${base}`, $(base).val()===input && +$(output).val()===expected, 'got '+$(output).val()+' want '+expected);
            if(screen.hint){
              t(`${screen.name} hint matches operator`, $(screen.hint).text().includes(formula==='multiply' ? '×' : '÷'));
            }
            // Rate/formula changes must keep the last typed side as the base.
            type(screen.rate, '34');
            const changed = base===screen.a
              ? (formula==='multiply' ? 3400 : 200)
              : (formula==='multiply' ? +(100/34).toFixed(2) : +(6800*34).toFixed(2));
            t(`${screen.name} rate change preserves base`, $(base).val()===input && +$(output).val()===changed, 'got '+$(output).val()+' want '+changed);
            type(screen.rate, '68');
          }
        }
        type(screen.rate, '64.54');
        setSel(screen.formula, 'multiply');
        type(screen.b, '12.50');
        t(`${screen.name} decimal base stays untouched`, $(screen.b).val()==='12.50' && +$(screen.a).val()===0.19);
        setSel(screen.formula, 'divide');
        t(`${screen.name} formula change uses last input`, $(screen.b).val()==='12.50' && +$(screen.a).val()===806.75);
      }
    }

  // ---------- (۸/۹) trans staging: نمبر تکراری مجاز + افزایش خودکار پشت‌هم ----------
  $('#transForm [name=currency]').val('USD'); $('#transForm [name=amount]').val('50');
  $('#transForm [name=from_account]').val('C1'); $('#transForm [name=to_account]').val('CX');
  $('#transForm [name=trans_num]').val('0009');
  window.__swal = [];
  $('#transAdd').click();
  t('trans row staged', $('#transStaging tr').length === 2); // data + Totals row under it
  t('trans number bumps +1 keeping zero-pad', $('#transForm [name=trans_num]').val() === '0010');
  t('no bad-data toast for numeric number', !window.__swal.some(m => m.includes('اطلاعات نامطلوب')));
  $('#transAdd').click();
  t('duplicate trans number staged without blocking', $('#transStaging tr').length === 4);
  t('no duplicate warning fires for trans', !window.__swal.some(m => m.includes('قبلاً ثبت')));
  $('#transForm [name=trans_num]').val('5');
  $('#transAdd').click();
  t('plain number bumps too', $('#transForm [name=trans_num]').val() === '6');

  // ---------- (۲) همان ارز در سه جا: ورودی تبادل ژورنال + حواله ارسالی ----------
  $('#journalForm [name=account_id]').val('CX');
  $('#jJournalType').val('exchange');
  $('#journalForm [name=trans_type]').val('credit');
  $('#journalForm [name=recieved_currency]').val('AFN'); $('#jRecAmt').val('100');
  $('#journalForm [name=paid_currency]').val('AFN');
  $('#jRate').val('1'); $('#jFormula').val('multiply');
  const stagedJ = $('#journalStaging tr').length;
  window.__swal = [];
  $('#journalAdd').click();
  t('journal exchange same currency blocked at staging', $('#journalStaging tr').length === stagedJ);
  t('journal same-currency message shown', window.__swal.some(m => m.includes('یکی')));
  $('#journalForm [name=paid_currency]').val('USD'); $('#jPaidAmt').val('');
  $('#journalAdd').click();
  t('journal exchange with distinct currencies stages', $('#journalStaging tr').length === stagedJ + 1);

  $('#sentForm [name=send_currency]').val('USD'); $('#sentForm [name=send_amount]').val('100');
  $('#sentForm [name=hawala_is_rate]').val('exchange').trigger('change');
  $('#sentForm [name=rec_currency]').val('USD');
  window.__swal = [];
  $('#sentAdd').click();
  t('sent exchange same currency blocked at staging', $('#sentStaging tr').length === 0);
  t('sent same-currency message shown', window.__swal.some(m => m.includes('ارز ارسال و ارز تبادله نباید یکی')));
  $('#sentForm [name=rec_currency]').val('AFN');
  $('#sentAdd').click();
  t('sent exchange with distinct currencies stages', $('#sentStaging tr').length === 1);

  // ---------- (۱۲) نام‌ها: فقط خالی‌بودن ممنوع (space قبول می‌شود) + نمبر همان لحظه فقط رقم ----------
  $('#sentForm [name=hawala_num]').val('2').trigger('input');
  $('#sentForm [name=sender]').val('   ');   // یک کاراکتر مثل space — پذیرفته می‌شود
  window.__swal = [];
  $('#sentAdd').click();
  t('space-only sender accepted', $('#sentStaging tr').length === 2);
  t('no name-required toast for space', !window.__swal.some(m => m.includes('نام فرستنده')));
  $('#sentForm [name=sender]').val('');      // کاملاً خالی — رد
  window.__swal = [];
  $('#sentAdd').click();
  t('empty sender blocked', $('#sentStaging tr').length === 2);
  t('name-required message shown on empty', window.__swal.some(m => m.includes('نام فرستنده و نام گیرنده')));
  $('#sentForm [name=sender]').val('Ali');
  // نمبر: حروف/فاصله/اضافات همان لحظه پاک می‌شود — توست لازم نیست
  $('#sentForm [name=hawala_num]').val('5A B').trigger('input');
  t('letters/spaces stripped while typing', $('#sentForm [name=hawala_num]').val() === '5');
  window.__swal = [];
  $('#sentAdd').click();
  t('cleaned numeric number stages', $('#sentStaging tr').length === 3);
  t('no bad-number toast needed', !window.__swal.some(m => m.includes('عدد') || m.includes('نامطلوب')));
  // ارقام غیرلاتین هم بدون سر و صدا حذف می‌شوند
  $('#sentForm [name=hawala_num]').val('١٢٣').trigger('input');
  t('non-latin digits stripped live', $('#sentForm [name=hawala_num]').val() === '');
  // معامله: همان فیلتر زنده
  $('#transForm [name=trans_num]').val('A-72').trigger('input');
  t('trans number filter live', $('#transForm [name=trans_num]').val() === '72');
  // تصمیم نهایی سرور باقی است: نمبر پاک‌شده به لیست می‌نشیند
  $('#transForm [name=currency]').val('USD'); $('#transForm [name=amount]').val('9');
  $('#transForm [name=from_account]').val('C1'); $('#transForm [name=to_account]').val('CX');
  const transStagedBefore = $('#transStaging tr').length;
  window.__swal = [];
  $('#transAdd').click();
  t('trans row stages with cleaned number', $('#transStaging tr').length === transStagedBefore + 2); // ردیف + Totals


  // ---------- (۵) سلکتور فارمول حذف — جهت اتوماتیک از فلگ ارز‌ها ----------
  t('formula selector removed from exchange form', $('#exchangeForm select[name=formula]').length === 0 && $('#exFormula').is('input[type=hidden]'));
  t('formula selector removed from journal form', $('#journalForm select[name=formula]').length === 0 && $('#jFormula').is('input[type=hidden]'));
  t('formula selector removed from hawala forms', $('#sentForm select[name=formula]').length === 0 && $('#recForm select[name=formula]').length === 0);
  t('formula selector removed from edit forms', $('#journalEditForm select[name=formula]').length === 0 && $('#exchangeEditForm select[name=formula]').length === 0);
  // تغییر فلگ → جهت پنهان همان لحظه از فلگ می‌آید (دست کاربر لازم نیست)
  const eurRow = window.APP.currencies.find(c => c.code === 'EUR');
  eurRow.is_higher = 0; eurRow.rate_to_usd = 1.54; eurRow.formula = 'divide';
  $('#exPurchaseCur').val('USD').trigger('change');
  $('#exSaleCur').val('EUR').trigger('change');
  t('auto direction: higher purchase → multiply', $('#exFormula').val() === 'multiply', 'got ' + $('#exFormula').val());
  $('#exPurchaseCur').val('EUR').trigger('change');
  $('#exSaleCur').val('USD').trigger('change');
  t('auto direction: lower purchase → divide', $('#exFormula').val() === 'divide', 'got ' + $('#exFormula').val());
  t('no visible direction badge anywhere (forms are flag-driven and quiet)', $('[data-fview]').length === 0);
  eurRow.is_higher = 1; eurRow.rate_to_usd = 73.91304347826087; eurRow.formula = 'multiply';


  // ---------- (۹) گروه به اساس — رندر گروه‌ها + جمع‌فرعی ارزی ----------
  $('#transForm [name=currency]').val('AFN'); $('#transForm [name=amount]').val('6800');
  $('#transForm [name=from_account]').val('CX'); $('#transForm [name=to_account]').val('C1');
  $('#transAdd').click();
  $('#transForm [name=currency]').val('USD'); $('#transForm [name=amount]').val('10');
  $('#transForm [name=from_account]').val('C1'); $('#transForm [name=to_account]').val('CX');
  $('#transForm [name=from_comm]').val('2'); $('#transForm [name=to_comm]').val('3');
  $('#transAdd').click();
  $('#transGroupBy').val('from_account').trigger('change');
  t('group headers per from_account appear', $('#transStaging .trans-group-head').length === 2);
  t('currency subtotal row under each group', $('#transStaging .trans-subtotal').length === 2);
  t('group subtotal adds commissions of its own rows', $('#transStaging .trans-subtotal').eq(0).find('td').eq(2).text().trim() === '2'
      && $('#transStaging .trans-subtotal').eq(0).find('td').eq(5).text().trim() === '3');
  t('other group subtotal has no phantom commission', $('#transStaging .trans-subtotal').eq(1).find('td').eq(2).text().trim() === '0');
  $('#transGroupBy').val('currency').trigger('change');
  t('group by currency yields USD+AFN subtotals', $('#transStaging .trans-subtotal').length === 2
      && $('#transStaging .trans-subtotal').eq(0).find('td').eq(1).text().trim() !== $('#transStaging .trans-subtotal').eq(1).find('td').eq(1).text().trim());
  $('#transGroupBy').val('').trigger('change');
  t('clearing the selector restores the flat list', $('.trans-group-head').length === 0 && $('#transStaging tr').length === 12); // ۶ ردیف + ۶ Totals

  // ---------- (۱۳) نمبر خالی قابل ثبت نیست — خودکار «آخرین نمبر +۱» ریخته می‌شود ----------
  $('#sentEditId').val(''); $('#recEditId').val('');   // تست‌های قبلی حالت ویرایش مانده‌اند — خلاص می‌شود (مانند Add واقعی ردیف جدید)
  // حواله ارسالی: فیلد را خالی می‌کنیم؛ با زدن Add باید «آخرین نمبر همین نماینده +۱» بنشیند
  $('#sentForm [name=hawala_num]').val('').trigger('input');
  const sentRowsB = $('#sentStaging tr').length;
  window.__swal = [];
  $('#sentAdd').click();
  t('empty sent number auto-filled (last+1 on the staged list)=6 then bumps', $('#sentForm [name=hawala_num]').val() === '7');
  t('row staged with auto number', $('#sentStaging tr').length === sentRowsB + 1);
  // حواله دریافتی: یک ردیف با نمبر ۱۲ می‌سازیم، بعد نمبر را خالی می‌کنیم ⇒ با آخرین نمبر لیست خودش پر شود
  $('#recForm [name=send_currency]').val('USD'); $('#recForm [name=send_amount]').val('10');
  $('#recForm [name=from_account]').val('RP');
  $('#recForm [name=hawala_num]').val('12').trigger('input');
  $('#recAdd').click();
  t('rec setup row with number 12 staged', $('#recStaging tr').length === 1);
  $('#recForm [name=hawala_num]').val('').trigger('input');
  const reRowsB = $('#recStaging tr').length;
  $('#recAdd').click();
  t('empty rec number auto-filled (last+1 = 13) then bumps', $('#recForm [name=hawala_num]').val() === '14');
  t('rec row staged with auto number', $('#recStaging tr').length === reRowsB + 1);
  // معامله: وقتی سرویس شماره‌دهی جواب ندهد ⇒ بلاک + پیام «ضروری است»
  $('#transForm [name=currency]').val('USD'); $('#transForm [name=amount]').val('9');
  $('#transForm [name=from_account]').val('C1'); $('#transForm [name=to_account]').val('CX');
  $('#transForm [name=trans_num]').val('').trigger('input');
  const trRowsB = $('#transStaging tr').length;
  window.__swal = [];
  $('#transAdd').click();
  t('empty trans number blocked without auto source', $('#transStaging tr').length === trRowsB);
  t('number-required toast shown', window.__swal.some(m => m.includes('نمبر معامله ضروری است')));
  // وقتی سرویس نمبر بعدی می‌دهد ⇒ همان می‌نشیند و ثبت می‌شود
  const oldGj = $.getJSON;
  $.getJSON = function(u, d, cb){ cb({ ok:true, next:42 }); return { fail:function(){} }; };
  window.__swal = [];
  $('#transAdd').click();
  t('trans assigned next number from service (42) then bumps to 43', $('#transForm [name=trans_num]').val() === '43');
  t('trans row staged with the service number', Array.from($('#transStaging tr')).some(tr=>tr.textContent.includes('42')));
  t('trans staged after auto-number', $('#transStaging tr').length === trRowsB + 2);
  $.getJSON = oldGj;


  // ---------- قانون مبنای عدد ورودی با محور USD (سناریوی واقعی کاربر) ----------
  window.APP.base = 'USD';
  const usdRow = window.APP.currencies.find(c => c.code === 'USD');
  const afnRow = window.APP.currencies.find(c => c.code === 'AFN');
  const old = { base: window.APP.base, u: { ...usdRow }, a: { ...afnRow } };
  usdRow.rate_to_usd = 1; usdRow.is_higher = 0; usdRow.formula = 'divide';
  afnRow.rate_to_usd = 68; afnRow.is_higher = 0; afnRow.formula = 'divide';
  $('#exPurchaseCur').val('USD').trigger('change');
  $('#exSaleCur').val('AFN').trigger('change');
  $('#exRate').val('68').trigger('input');
  typedAfn = null;
  $('#exPurchaseAmount').val('').trigger('input');
  $('#exSaleAmount').val('6800').trigger('input');
  t('pivot=USD: typed AFN (below pivot) divides into USD field', $('#exSaleAmount').val() === '6800' && +$('#exPurchaseAmount').val() === 100,
      'got pa=' + $('#exPurchaseAmount').val());
  $('#exSaleAmount').val('').trigger('input');
  $('#exPurchaseAmount').val('100').trigger('input');
  t('pivot=USD: typed USD multiplies into AFN field', +$('#exSaleAmount').val() === 6800,
      'got sa=' + $('#exSaleAmount').val());
  usdRow.rate_to_usd = old.u.rate_to_usd; usdRow.is_higher = old.u.is_higher; usdRow.formula = old.u.formula;
  afnRow.rate_to_usd = old.a.rate_to_usd; afnRow.is_higher = old.a.is_higher; afnRow.formula = old.a.formula;
  window.APP.base = '';

  } catch (e) { console.log('EXCEPTION: ' + (e && e.stack || e)); fails++; }
  console.log('FAILS:', fails);
  process.exit(fails ? 1 : 0);
}, 300);
