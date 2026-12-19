/* SARAFI app.js — multi-entry staging for journal/transaction/sent/rec */
(function($){
"use strict";
const S = window.APP || {currencies:[],customers:[],today:''};
// مرتب‌سازی عددی مشتریان بر اساس کود حساب: 1،2،3...999،1000 (نه 1،10،100...)
try{
  if(Array.isArray(S.customers)){
    S.customers.sort((a,b)=>{
      const na=parseInt(a&&a.code,10), nb=parseInt(b&&b.code,10);
      const aNum=!isNaN(na), bNum=!isNaN(nb);
      if(aNum&&bNum){ if(na!==nb) return na-nb; }
      else if(aNum!==bNum){ return aNum?-1:1; }
      return String(a&&a.code||'').localeCompare(String(b&&b.code||''),undefined,{numeric:true});
    });
  }
}catch(e){}
const staging = {journal:[], trans:[], sent:[], rec:[]};
// ---- mini i18n (fa base, ps/en overrides) ----
const APP_LANG = S.lang || 'fa';
const TX = {
'به لیست اضافه شد':{ps:'لړلیک ته اضافه شو',en:'Added to list'},
'ثبت شد':{ps:'ثبت شو',en:'Saved'},
'خطا در ثبت':{ps:'په ثبت کې تېروتنه',en:'Save error'},
'خطا':{ps:'تېروتنه',en:'Error'},
'لیست خالی است':{ps:'لړلیک تش دی',en:'List is empty'},
'حساب، واحد پول و مبلغ ضروری است':{ps:'حساب، د پیسو واحد او مبلغ اړین دي',en:'Account, currency and amount are required'},
'واحد، مبلغ، بنام و جمع ضروری است':{ps:'واحد، مبلغ، بنام او جمع اړین دي',en:'Currency, amount and accounts are required'},
'ارز و مبلغ ارسالی ضروری است':{ps:'استولو اسعار او مبلغ اړین دي',en:'Send currency and amount are required'},
'ارز تبادله ضروری است':{ps:'د تبادلې اسعار اړین دي',en:'Exchange currency is required'},
'ارز و مبلغ دریافتی ضروری است':{ps:'ترلاسه کېدونکي اسعار او مبلغ اړین دي',en:'Receive currency and amount are required'},
'ارزها و مبلغ خرید ضروری است':{ps:'اسعار او د اخیستو مبلغ اړین دي',en:'Currencies and buy amount are required'},
'هر دو ارز نباید یکسان باشد':{ps:'دواړه اسعار باید یو شان نه وي',en:'Currencies must differ'},
'تبادله ثبت شد':{ps:'تبادله ثبت شوه',en:'Exchange saved'},
'نقد: صندوق شرکت (پیش‌فرض) — حساب خرید/فروش دستی قابل تغییر + دخل ✓':{ps:'نغد: د شرکت صندوق (پیش‌فرض) — د اخیستو/پلور حساب په لاس بدلیدلی شي + دخل ✓',en:'Cash: company safe (default) — buy/sell account can be changed manually + cash ✓'},
'ازحساب: یک‌طرف شرکت، طرف دیگر مشتری':{ps:'له حسابه: یو اړخ شرکت، بل اړخ پیرودونکی',en:'From account: one side company, other side customer'},
'مشتری‌به‌مشتری: دو مشتری، بدون شرکت':{ps:'پیرودونکی په پیرودونکی: دوه پیرودونکي، پرته له شرکت',en:'Client to client: two customers, no company'},
'شرکت (ثابت)':{ps:'شرکت (ثابت)',en:'Company (fixed)'},
'حساب فروش (طرف مشتری) را انتخاب کنید':{ps:'د پلور حساب (د مراجع اړخ) وټاکئ',en:'Select the sale account (customer side)'},
'حساب خرید (طرف مشتری) را انتخاب کنید':{ps:'د پېر حساب (د مراجع اړخ) وټاکئ',en:'Select the purchase account (customer side)'},
'حساب خرید و فروش نباید یکی باشد':{ps:'د پېر او پلور حساب باید یو شان نه وي',en:'Purchase and sale accounts must differ'},
'انتخاب حساب مشتری':{ps:'د مراجع حساب وټاکئ',en:'Select customer account'},
'نمایش':{ps:'ښودل',en:'Showing'},
'مشتری':{ps:'مراجع',en:'customers'},
'برای دیدن بقیه تایپ کنید':{ps:'د نورو لیدلو لپاره ولیکئ',en:'type to see the rest'},
'نقد: هر دو حساب: شرکت (دخل)':{ps:'نغد: دواړه حسابونه: شرکت (دخل)',en:'Cash: both accounts = Company (cash box)'},
'نقد: هر دو حساب = شرکت (صندوق/دخل) ✓':{ps:'نغد: دواړه حسابونه = شرکت (صندوق/دخل) ✓',en:'Cash: both accounts = Company (cash box) ✓'},
'مبلغ فروش = مبلغ خرید × نرخ':{ps:'د پلور مبلغ = د پېر مبلغ × نرخ',en:'Sale amount = purchase amount × rate'},
'مبلغ فروش = مبلغ خرید ÷ نرخ':{ps:'د پلور مبلغ = د پېر مبلغ ÷ نرخ',en:'Sale amount = purchase amount ÷ rate'},
'مبلغ فروش = مبلغ خرید × نرخ':{ps:'د پلور مبلغ = د اخیستو مبلغ × بیه',en:'Sale amount = buy amount × rate'},
'مبلغ فروش = مبلغ خرید ÷ نرخ':{ps:'د پلور مبلغ = د اخیستو مبلغ ÷ بیه',en:'Sale amount = buy amount ÷ rate'},
'حساب فروش (طرف مشتری) را انتخاب کنید':{ps:'د پلور حساب (د پیرودونکي اړخ) وټاکئ',en:'Select the sale account (customer side)'},
'حساب خرید (طرف مشتری) را انتخاب کنید':{ps:'د اخیستو حساب (د پیرودونکي اړخ) وټاکئ',en:'Select the buy account (customer side)'},
'مشتری ثبت شد':{ps:'پیرودونکی ثبت شو',en:'Customer saved'},
'نام ضروری است':{ps:'نوم اړین دی',en:'Name is required'},
'نام، واحد و مبلغ ضروری است':{ps:'نوم، واحد او مبلغ اړین دي',en:'Name, currency and amount are required'},
'مصرف ثبت شد':{ps:'لګښت ثبت شو',en:'Expense saved'},
'چک ثبت شد':{ps:'چېک ثبت شو',en:'Cheque saved'},
'Add شد':{ps:'اضافه شو',en:'Added'},
'یافت نشد':{ps:'ونه موندل شو',en:'Not found'},
'خطا در جستجو':{ps:'په پلټنه کې تېروتنه',en:'Search error'},
'فقط خواندن':{ps:'یوازې لوستل',en:'Read-only'},
'کلیک برای استیتمنت':{ps:'د سټېټمېنټ لپاره کلیک',en:'Click for statement'},
'کلیک برای استیتمنت کامل':{ps:'د بشپړ سټېټمېنټ لپاره کلیک',en:'Click for full statement'},
'جدولی برای چاپ یافت نشد':{ps:'د چاپ لپاره جدول ونه موندل شو',en:'No table found to print'},
'کپی شد':{ps:'کاپي شو',en:'Copied'},
'حساب، واحد و مبلغ ضروری است':{ps:'حساب، واحد او مبلغ اړین دي',en:'Account, currency and amount are required'},
'کل موجودی دالر':{ps:'ټول ډالري موجودي',en:'Total in USD'},
'بلانس حساب: ':{ps:'د حساب بیلانس: ',en:'Account balance: '},
'کرنسی':{ps:'اسعار',en:'Currency'},
'بلانس':{ps:'بیلانس',en:'Balance'},
'نرخ':{ps:'بیه',en:'Rate'},
'تبادله بلانس':{ps:'د تبادلې بیلانس',en:'Exchange balance'},
'بله':{ps:'هو',en:'Yes'},
'لغو':{ps:'لغوه',en:'Cancel'},
'ویرایش':{ps:'سمون',en:'Edit'},
'ثبت':{ps:'ثبت',en:'Save'},
'متوجه شدم':{ps:'پوه شوم',en:'Got it'},
'این نمبر قبلاً ثبت شده است':{ps:'دا نمبر مخکې ثبت شوی دی',en:'This number is already registered'}
};
function T(s){ if(APP_LANG==='fa'||!TX[s]) return s; return TX[s][APP_LANG]||s; }
window.T = T; // اسکریپت‌های درون صفحات (صفحه ویرایش تبادله و...) هم از ترجمه استفاده می‌کنند

function curName(code){ const c=(S.currencies||[]).find(x=>x.code===code); return c?c.name_fa:code; }
function accName(id){ const c=(S.customers||[]).find(x=>x.id===id); return c?((c.code||'')+' '+(c.firstname||'')+' '+(c.lastname||'')):id; }
function toast(msg, icon, options){
  if(window.SarafiNotify) return window.SarafiNotify.show(msg, icon||'success', options);
  Swal.fire({toast:true,position:'top-start',timer:4500,showConfirmButton:false,titleText:msg,icon:icon||'success'});
}
// پاپ‌آپ مینیمال اخطار با کلید «متوجه شدم» (برای حساب یکسان، نمبر تکراری، ارز یکسان)
window.toast = toast;
window.warnPopup = function(msg){
  Swal.fire({
    title:msg, icon:'warning', confirmButtonText:T('متوجه شدم'),
    confirmButtonColor:'#e11d48',
    customClass:{popup:'swal-min',confirmButton:'swal-btn-ok'}
  });
};
// جهت تبدیل (ضرب/تقسیم) انتخابی نیست — اتوماتیک از فلگ ارز‌ها می‌آید و در هیچ فورمی نمایش داده نمی‌شود.

function formData(form){ const o={}; $(form).serializeArray().forEach(x=>o[x.name]=x.value);
  $(form).find('input[type=checkbox]').each(function(){ o[this.name]=this.checked?1:0; }); return o; }

// پل کوچک سازگاری — Bootstrap 5 پلاگین jQuery ندارد، ولی کد سیستم از $().modal() استفاده می‌کند
// (بدون این پل، «ثبت» بعد از ذخیره هنگام بستن مودال خطا می‌داد و صفحه نو نمی‌شد)
(function($){
  const bridge = function(apiName, fnName){
    $.fn[fnName] = function(action){
      return this.each(function(){
        const B = window.bootstrap && window.bootstrap[apiName];
        if(!B) return;
        const inst = B.getInstance(this) || B.getOrCreateInstance(this);
        if(typeof action === 'string' && typeof inst[action] === 'function') inst[action]();
      });
    };
  };
  if(!$.fn.modal)     bridge('Modal','modal');
  if(!$.fn.offcanvas) bridge('Offcanvas','offcanvas');
  if(!$.fn.dropdown)  bridge('Dropdown','dropdown');
})(jQuery);
// searchable dropdowns (Select2): click shows all, typing 1-2 letters filters
// ★ بهینگی: اگر لیست/مقدار/قفل‌بودن عوض نشده باشد، دیگر destroy+init نمی‌کنیم
//   (قبلاً هر بار select2 از نو ساخته می‌شد؛ هم کند بود هم وضعیت قفل را کهنه نگه می‌داشت).
function s2Sig(sel){
  const o = sel.options || [];
  return o.length + '|' + (o[0] ? o[0].value : '') + '|' + (o[o.length-1] ? o[o.length-1].value : '') + '|'
    + String(sel.value||'') + '|' + (sel.disabled ? '1' : '0') + '|' + (sel.closest('.modal') ? 'm' : 'b');
}
function searchable(sel, force){
  const $s = (sel instanceof $) ? sel : $(sel);
  if(!$s.length || !$s.is('select')) return;
  const sig = s2Sig(sel);
  const inited = $s.hasClass('select2-hidden-accessible');
  // فقط وقتی لازم است از نو ساخته می‌شود: تغییر لیست/مقدار/قفل — وگرنه یک sync سبک
  if(inited && !force && sel.dataset.s2sig === sig){
    try{ $s.trigger('change.select2'); }catch(e){}
    return;
  }
  try{ if(inited) $s.select2('destroy'); }catch(e){}
  const modal = $s.closest('.modal')[0];
  const hasEmpty = $s.find('option[value=""]').length > 0;
  try{
    $s.select2({
      theme:'bootstrap-5',
      width:'100%',
      dir:document.documentElement.dir||'rtl',
      minimumResultsForSearch:0,
      allowClear:hasEmpty,
      dropdownParent:modal?$(modal):$(document.body),
      language:{ noResults:function(){ return T('یافت نشد'); } }
    });
    const $c=$s.next('.select2-container');
    if($s.hasClass('pill-input')) $c.addClass('s2-pill');
    if($s.hasClass('custom-bg-input')) $c.addClass('s2-cbg');
    try{ sel.dataset.s2sig = sig; }catch(e){}
  }catch(e){}
}
function searchableAll(){
  document.querySelectorAll('main select, .modal select').forEach(function(sel){
    if(sel.closest('.dataTables_wrapper')) return;
    if(sel.dataset && sel.dataset.own==='1') return;   // صفحه خودش لیست/قواعد را می‌سازد (ویرایش تبادله)
    searchable(sel);
  });
}
// populate selects
function companyId(){ const c=(S.customers||[]).find(x=>String(x.code)==='1'); return c?c.id:''; }
function accLabel(c){ const n=((c.firstname||'')+' '+(c.lastname||'')).trim(); return `${c.code} (${n})${c.ctype?' ['+c.ctype+']':''}`; }
function accOption(c){ return `<option value="${c.id}">${accLabel(c)}</option>`; }
const ACC_EMPTY_LABEL = () => '— '+T('انتخاب حساب مشتری')+' —';
/**
 * ساخت/به‌روزرسانی لیست حساب‌ها — یک منبع مشترک برای پاپ‌آپ ثبت و صفحه ویرایش تبادله.
 * opts: {locked:bool, allowForeign:bool, emptyLabel:string}
 *   locked=true  → سلکت واقعاً غیرفعال می‌شود و *پس از* قفل، select2 از نو ساخته می‌شود
 *                  (تجربهٔ واقعی: set disabled بعد از init، ظاهر select2 را قفل نمی‌کند؛
 *                   پس ترتیب درست = ساخت لیست → مقدار → disabled → searchable)
 *   allowForeign=true → مقدار قدیمی که در فیلتر نیست حفظ می‌شود (حواله‌جات/دیتای قدیمی)
 * فراخوانی قدیمی setAccOptions(sel,list,keep,strict) هم پشتیبانی می‌شود.
 */
function setAccOptions(sel, list, keepVal, opts){
  if(!sel) return;
  const o = (typeof opts === 'boolean') ? {allowForeign: !opts} : (opts || {});
  const allowForeign = (o.allowForeign === undefined) ? true : !!o.allowForeign;
  const emptyLabel = o.emptyLabel || ACC_EMPTY_LABEL();
  const cur = (keepVal !== undefined && keepVal !== null) ? String(keepVal) : String(sel.value||'');
  const has = v => Array.prototype.some.call(sel.options, op => op.value === v);
  const sig = (o.locked?'L':'F') + '|' + (list||[]).map(c=>c.id).join(',') + '|' + emptyLabel + '|' + (allowForeign?'F':'S');
  if(sel.dataset.accSig !== sig){                       // لیست عوض شده → بازسازی (نه هر بار)
    sel.innerHTML = '<option value="">'+emptyLabel+'</option>' + (list||[]).map(accOption).join('');
    // مقدار قدیمی خارج از فهرست: فقط وقتی اجازه هست (حواله‌جات) — سمت قفل‌شده/مشتری‌به‌مشتری نه
    if(allowForeign && cur && !has(cur)){
      const c=(S.customers||[]).find(x=>String(x.id)===cur);
      if(c) sel.innerHTML += accOption(c);
    }
    sel.dataset.accSig = sig;
  }
  if(cur && has(cur)) sel.value = cur;
  const wasLocked = (sel.dataset.accLocked === '1');
  if(o.locked !== undefined){ sel.disabled = !!o.locked; sel.dataset.accLocked = o.locked ? '1' : '0'; }  // ★ قبل از searchable
  // تغییر وضعیت قفل → بازسازی قطعی select2 تا ظاهر/کلیک با حالت واقعی هم‌خوان باشد
  searchable(sel, (o.locked !== undefined && wasLocked !== !!o.locked));
}
function refreshSentFrom(){
  const sel=document.getElementById('sentFromSel'); if(!sel) return;
  const type=($('#sentTypeSel').val()||'sent_hawala_cash');
  const cur=sel.value;
  if(type==='sent_hawala_cash'){
    // نقد: فقط شرکت
    const comp=(S.customers||[]).filter(c=>String(c.code)==='1');
    setAccOptions(sel, comp.length?comp:(S.customers||[]).slice(0,1), cur||companyId());
    if(!sel.value && comp.length) sel.value=comp[0].id;
    try{ $(sel).trigger('change.select2'); }catch(e){}
  } else {
    // حساب: همه مشتریان
    setAccOptions(sel, S.customers||[], cur);
  }
}
function refreshRecFrom(keepVal){
  const sel=document.getElementById('recFromSel'); if(!sel) return;
  // فقط نمایندگی حواله‌جات — بدون استثنا (ردیف قدیمی با مقدار قبلی نمایش داده می‌شود)
  const reps=(S.customers||[]).filter(c=>(c.ctype||'')==='rep');
  setAccOptions(sel, reps, keepVal!==undefined?keepVal:sel.value);
}
// «به کجا» در حواله ارسالی: فقط نمایندگی حواله‌جات (ctype=rep)
function refreshSentTo(keepVal){
  const sel=document.getElementById('sentToSel'); if(!sel) return;
  const reps=(S.customers||[]).filter(c=>(c.ctype||'')==='rep');
  setAccOptions(sel, reps, keepVal!==undefined?keepVal:sel.value);
  const hint=document.getElementById('sentToHint');
  if(hint) hint.textContent = reps.length
    ? 'فقط نمایندگی حواله‌جات — نمبرحواله هر نمایندگی جداگانه'
    : 'هیچ نمایندگی حواله‌جات موجود نیست؛ اول یک مشتری با نوعیت «نمایندگی حواله‌جات» بسازید';
}
function fillSelects(){
  document.querySelectorAll('select.cur-select').forEach(sel=>{
    const allowEmpty = sel.classList.contains('allow-empty');
    const cur = sel.value;
    sel.innerHTML = (allowEmpty?'<option value="">--انتخاب--</option>':'') +
      S.currencies.map(c=>`<option value="${c.code}">${c.name_fa}</option>`).join('');
    if(cur) sel.value = cur;
    searchable(sel);
  });
  document.querySelectorAll('select.acc-select').forEach(sel=>{
    if(sel.id==='sentFromSel'||sel.id==='recFromSel'||sel.id==='sentToSel') return; // جدا فیلتر می‌شوند
    if(sel.dataset.own==='1') return;  // صفحه خودش لیست حساب‌ها را می‌سازد (ویرایش تبادله)
    const cur = sel.value;
    sel.innerHTML = '<option value="">Select</option>' +
      S.customers.map(c=>`<option value="${c.id}">${c.code} (${c.firstname} ${c.lastname||''})</option>`).join('');
    if(cur) sel.value = cur;
    searchable(sel);
  });
  try{ refreshSentFrom(); }catch(e){}
  try{ refreshRecFrom(); }catch(e){}
  try{ refreshSentTo(); }catch(e){}
  // دراپ‌داون نام فرستنده/گیرنده حواله‌ها: مشتریان موجود، انتخاب با کلیک (تایپ آزاد هم مجاز است)
  try{
    const dl=document.getElementById('custNames');
    if(dl){
      dl.innerHTML='';
      (S.customers||[]).forEach(function(c){
        const n=(((c.firstname||'')+' '+(c.lastname||'')).trim());
        if(n!==''){ const o=document.createElement('option'); o.value=n; dl.appendChild(o); }
      });
    }
  }catch(e){}
}

// ★ نمبرها فقط عدد قبول می‌کند — حروف/فاصله/اضافات همان لحظه تایپ/چسبان پاک می‌شود
// (نمبر حواله ارسالی/دریافتی + نمبر معامله + ویرایش نمبر روی ردیف‌های لیست)
$(document).on('input', '[name=hawala_num], [name=trans_num], .stg-num', function(){
  const v = String(this.value||'');
  const d = v.replace(/[^0-9]/g, '');
  if (v !== d) this.value = d;
});
// تور پیشگیری: اگر به هر دلیل مقدار غیرعددی به ثبت برسد، بلاک شود (بدون پیام اضافی — فیلد خودش جلو می‌گیرد)
function sarafiNumOk(v){ const s=String(v||'').trim(); return s==='' || /^[0-9]+$/.test(s); }
function sarafiNumToast(){ toast(T('نمبر فقط عدد باشد'),'error'); }

// ---------- JOURNAL ----------
function renderJournal(){
  const tb = $('#journalStaging'); tb.empty();
  staging.journal.forEach((r,i)=>{
    const ex = (r.journal_type==='exchange');
    const cur = ex ? (r.trans_type==='credit' ? r.recieved_currency : r.paid_currency) : r.currency;
    const amt = ex ? (r.trans_type==='credit' ? r.recieved_amount : r.paid_amount) : r.amount;
    tb.append(`<tr><td>${r.trans_type==='debit'?'بنام':'جمع'}${ex?' ('+T('تبادل')+')':''}</td><td>${accName(r.account_id)}</td><td>${curName(cur)}</td><td>${amt}</td>`
      +`<td>${ex?(r.rate||''):''}</td><td>${ex?curName(r.paid_currency):''}</td><td>${ex?r.paid_amount:''}</td>`
      +`<td>${ex?curName(r.recieved_currency):''}</td><td>${ex?r.recieved_amount:''}</td><td>${r.description||''}</td>`
      +`<td><button class="btn btn-sm btn-danger" data-jdel="${i}">حذف</button></td></tr>`);
  });
}
$(document).on('click','[data-jdel]',function(){ staging.journal.splice(+$(this).data('jdel'),1); renderJournal(); });
$(document).on('click','#journalAdd',function(){
  const o = formData('#journalForm');
  if(!o.account_id){ toast(T('حساب ضروری است'),'error'); return; }
  if(o.journal_type==='exchange'){
    // طرفِ نوع ورودی ورودیِ کاربر است؛ طرف دیگر از نرخ محاسبه می‌شود
    if(o.trans_type==='credit'){
      if(!+o.recieved_amount || !o.recieved_currency){ toast(T('مبلغ رسید و ارز رسید ضروری است'),'error'); return; }
      // مثل sarafiJCompute: ضرب → برد = رسید ÷ نرخ | تقسیم → برد = رسید × نرخ
      if(!+o.paid_amount) o.paid_amount = sarafiJRound(($('#jFormula').val()==='divide') ? ((+o.recieved_amount)*(+$('#jRate').val()||0)) : ((+o.recieved_amount)/(+$('#jRate').val()||1)));
    } else {
      if(!+o.paid_amount || !o.paid_currency){ toast(T('مبلغ برد و ارز برد ضروری است'),'error'); return; }
      if(!+o.recieved_amount) o.recieved_amount = sarafiJRound(($('#jFormula').val()==='divide') ? ((+o.paid_amount)/(+$('#jRate').val()||1)) : ((+o.paid_amount)*(+$('#jRate').val()||0)));
    }
    if(!o.paid_currency||!o.recieved_currency||!+o.paid_amount||!+o.recieved_amount){ toast(T('ارز برد، مبلغ برد، ارز رسید و مبلغ رسید ضروری است'),'error'); return; }
    if(o.paid_currency===o.recieved_currency){ toast(T('در تبادل، ارز برد و ارز رسید نباید یکی باشد'),'error'); return; }
    if(!+o.rate) o.rate = +$('#jRate').val()||0;
  } else {
    if(!o.currency||!+o.amount){ toast(T('حساب، واحد پول و مبلغ ضروری است'),'error'); return; }
  }
  o.date = o.date || S.today;
  staging.journal.push(o); renderJournal(); toast(T('به لیست اضافه شد'));
  ['amount','paid_amount','recieved_amount','description','rate'].forEach(f=>$('#journalForm [name='+f+']').val(''));
  sarafiJLastSide=''; sarafiJPaintSides(); sarafiJMaybeAutofill();   // نرخ ردیف بعدی از جفت ارز نگه‌داشته‌شده
});
$(document).on('click','#journalSave',function(){
  if(!staging.journal.length){ toast(T('لیست خالی است'),'error'); return; }
  $.ajax({url:'api/save_journal.php',method:'POST',contentType:'application/json',data:JSON.stringify({rows:staging.journal}),
    success(res){ toast(T('ثبت شد')+' ('+res.inserted+')','success',{nextPage:true}); staging.journal=[]; renderJournal(); $('#journalModal').modal('hide'); setTimeout(()=>location.reload(),600); },
    error(){ toast(T('خطا در ثبت'),'error'); }});
});

// نوع ورودی روزنامچه: ساده / تبادل (مثل mastersoft) + محاسبه خودکار با نرخ
// ★ ترتیب فیلدها با «تایپ کردن» عوض می‌شود:
//   جمع  → مبلغ رسید در نخست (ورودی) و مبلغ برد محاسبه خودکار
//   بنام → مبلغ برد در نخست (ورودی) و مبلغ رسید محاسبه خودکار
function sarafiJRound(v){ return Math.round((+v||0)*100)/100; }
function sarafiJType(){ return $('#journalForm [name=trans_type]').val()==='credit' ? 'credit' : 'debit'; }
// ★ منطق «هر طرف که تایپ شد همان مبنا است» — مثل تبادله: آخرین فیلدی که کاربر در آن
//   تایپ کرد ورودی است و طرف مقابل با نرخ ×/÷ می‌شود. پیش‌فرض (قبل از تایپ) جهت نوع ورودی است.
let sarafiJLastSide = '';   // 'paid' | 'rec' | ''
function sarafiJInputSide(){
  if(sarafiJLastSide==='paid'||sarafiJLastSide==='rec') return sarafiJLastSide;
  return sarafiJType()==='credit' ? 'rec' : 'paid';
}
function sarafiJPaintSides(){
  const inp = sarafiJInputSide();
  $('#jPaidAmt').prop('readonly', false);
  $('#jRecAmt').prop('readonly', false);
  $('#jPaidTag').text(inp==='paid' ? '('+T('ورودی')+')' : '('+T('محاسبه خودکار')+')');
  $('#jRecTag').text(inp==='rec' ? '('+T('ورودی')+')' : '('+T('محاسبه خودکار')+')');
}
function sarafiJSideOrder(){
  const credit = sarafiJType()==='credit';
  const row = document.getElementById('jExSides');
  if(!row) return;
  const paid = document.getElementById('jPaidBlock'), rec = document.getElementById('jRecBlock');
  if(credit){ row.appendChild(rec); row.appendChild(paid); }   // رسید اول
  else      { row.appendChild(paid); row.appendChild(rec); }   // برد اول
  // شمارهٔ طرف‌ها + هایلایت طرفِ نخست تا ترتیب (نخست/دوم) قابل دیدن باشد
  const first = credit ? rec : paid, second = credit ? paid : rec;
  if(first)  first.classList.add('ex-first');
  if(second) second.classList.remove('ex-first');
  $('#jPaidNum').text(credit ? '۲' : '۱');
  $('#jRecNum').text(credit ? '۱' : '۲');
  sarafiJPaintSides();   // هر دو طرف قابل تایپ است؛ طرف مبنا با برچسب (ورودی) مشخص می‌شود
  $('#jSideHint').text(credit
    ? T('جمع: مبلغ رسید روی حساب مشتری (جمع) و مبلغ برد از حساب شرکت (بنام) کاسته می‌شود.')
    : T('بنام: مبلغ برد روی حساب مشتری (بنام) و مبلغ رسید از حساب شرکت (بنام) کاسته می‌شود.'));
}
function sarafiJCompute(){
  sarafiJPaintSides();
  const r = +$('#jRate').val()||0;
  if(!r) return;
  const mult = $('#jFormula').val()!=='divide';
  // مبنای عدد ورودی: تایپ رسید → برد با جهت معکوس formula محاسبه می‌شود (و بالعکس)
  if(sarafiJInputSide()==='rec'){   // ورودی: رسید → برد = رسید ÷|× نرخ (معکوس formula)
    const a = +$('#jRecAmt').val()||0; if(!a) return;
    $('#jPaidAmt').val(sarafiJRound(mult ? (a/r) : (a*r)));
  } else {                          // ورودی: برد → رسید = برد ×|÷ نرخ (جهت خود formula)
    const a = +$('#jPaidAmt').val()||0; if(!a) return;
    $('#jRecAmt').val(sarafiJRound(mult ? (a*r) : (a/r)));
  }
}
// ★ نرخ اول‌بار از سیستم (نرخ بازار جفت ارز + جهت درست فارمول)؛ دستی عوض شد دیگر دست‌کاری نمی‌شود
//   force=true (جفت ارز عوض شد) → همیشه تازه‌سازی، چون نرخ/فارمول قبلی مال جفت قبلی بود
//   force=false (باز شدن/بعد از ثبت) → فقط اگر نرخ خالی است
function sarafiJMaybeAutofill(force){
  const f=$('#journalForm');
  const pc=f.find('[name=paid_currency]').val()||'', rc=f.find('[name=recieved_currency]').val()||'';
  if(!(pc&&rc&&pc!==rc)) return;
  if(!force && String($('#jRate').val()||'').trim()!=='') return;   // دستی پر شده — دست نزن
  const m = (typeof exMarketRate==='function') ? exMarketRate(pc,rc) : 0;
  if(m>0){ $('#jRate').val(m); $('#jFormula').val(exAutoFormula(pc,rc)); }
  else if(force){ $('#jRate').val(''); }   // جفت جدید نرخ بازاری ندارد — کهنه نماند، کاربر دستی می‌زند
}
$(document).on('change','#jJournalType',function(){
  const ex = $(this).val()==='exchange';
  $('#journalForm .je-simple').toggle(!ex);
  $('#journalForm .je-ex').toggle(ex);
  if(ex){ sarafiJLastSide=''; sarafiJSideOrder(); }
});
// ترتیب طرف‌ها در همهٔ نقاط ورود اعمال می‌شود: تغییر تایپ، باز شدن پاپ‌آپ، و بار اول صفحه
$(document).on('change input select2:select select2:unselect','#journalForm [name=trans_type]',function(){
  sarafiJLastSide='';
  sarafiJSideOrder();
  sarafiJCompute();
});
$(document).on('shown.bs.modal','#journalModal',function(){ sarafiJLastSide=''; sarafiJSideOrder(); sarafiJMaybeAutofill(); });
// ★ هر طرف که تایپ شد همان مبنا است؛ نرخ/فارمول فقط طرف غیرمبنا را دوباره حساب می‌کنند
$(document).on('input change','#jPaidAmt',function(){ sarafiJLastSide='paid'; sarafiJCompute(); });
$(document).on('input change','#jRecAmt',function(){ sarafiJLastSide='rec'; sarafiJCompute(); });
$(document).on('input change','#jRate,#jFormula',function(){ sarafiJCompute(); });
// ارز عوض شد → جفت جدید است: نرخ+فارمول همیشه تازه‌سازی شود (کهنهٔ جفت قبلی نماند)، بعد محاسبه
$(document).on('change','#journalForm [name=paid_currency],#journalForm [name=recieved_currency]',function(){
  sarafiJMaybeAutofill(true); sarafiJCompute();
});
window.sarafiJSideOrder = sarafiJSideOrder; window.sarafiJCompute = sarafiJCompute;
$(function(){ sarafiJSideOrder(); });   // بار اول: ترتیب بر اساس تایپ جاری (پیش‌فرض بنام: برد در نخست)

// توابع محاسبه تبادله برای صفحه «ویرایش تبادله» (همان منطق پاپ‌آپ — یک منبع واحد)
window.SarafiEX = {
  marketRate: exMarketRate, ratio: exRatio, autoFormula: exAutoFormula, convert: exConvert,
  marketSaleAmount: exMarketSaleAmount, profit: exProfitCalc, compute: exCompute,
  lockedSide: exLockedSideFor, typeHint: exTypeHintText, companyId: companyId, normAccounts: exNormAccounts,
  fmt: numFmt, cur: exCurObj, hint: exComputeHint, searchable: searchable,
  // ★ قوانین حساب‌ها: یک موتور مشترک برای پاپ‌آپ ثبت و صفحهٔ ویرایش تبادله
  accRules: exAccRules, balances: exBalancesFor, validateAccounts: exAccValidate,
  saveValidate: exSaveValidate, normalizeAndValidate: exNormalizeAndValidate,
  setAccOptions: setAccOptions, accOption: accOption, rulesHint: exRulesHint, accCfg: exAccCfg,
  calc: exCalcFor, profitPaint: exProfitPaintFor, profitInside: exProfitCalc
};

// ---------- TRANSACTION ----------
// سطر دادهٔ یک انتقال در جدول ثبت (ستون کمیشن‌ها: برد=به حساب بنام، رسید=به حساب جمع)
function transRowHtml(r,i){
  return `<tr><td>${r.trans_num}</td><td>${curName(r.currency)}</td><td>${accName(r.from_account)}</td><td>${r.amount}</td><td>${r.from_comm||0}</td><td>${accName(r.to_account)}</td><td>${r.amount}</td><td>${r.to_comm||0}</td><td><button class="btn btn-sm btn-danger" data-tdel="${i}">حذف</button></td></tr>`;
}
// رندر دوره‌ای: گروه‌بندی اختیاری + جمع‌فرعی هر ارز زیر هر گروه (منطق خالص در TransNum)
// فرمت اعداد مثل mastersoft: جداکنندهٔ هزارگان، بدون اعشار اجباری
function transFmt(v){ return (+v||0).toLocaleString('en-US',{maximumFractionDigits:2}); }
// ردیف Totals درست زیر همان ردیف (مثل سیستم مرجع mastersoft): لیبل «Totals» سمت راست و
// دو جمع زیر ستون‌های خودشان — سمت بنام = مبلغ+کمیشن برد، سمت جمع = مبلغ+کمیشن رسید
function transTotalsRowHtml(r){
  const d=(+r.amount||0)+(+r.from_comm||0), c=(+r.amount||0)+(+r.to_comm||0);
  return `<tr class="trans-totals"><td>Totals</td><td></td><td></td><td class="trans-total-num">${transFmt(d)}</td><td></td><td></td><td class="trans-total-num">${transFmt(c)}</td><td colspan="2" class="no-print"></td></tr>`;
}
function renderTrans(){
  const tb=$('#transStaging'); tb.empty();
  const gby=$('#transGroupBy').val()||'';
  const groups=(window.TransNum||{group:function(rows){return [{name:'',rows:rows}];}}).group(staging.trans,gby||null,function(k,r){
    return gby==='currency' ? curName(k) : accName(k);
  });
  groups.forEach(g=>{
    const showHead=!!gby;
    if(showHead) tb.append(`<tr class="table-secondary trans-group-head"><td colspan="9" class="fw-bold">${escAttr(g.name||'—')}</td></tr>`);
    g.rows.forEach(r=>{ const i=staging.trans.indexOf(r); tb.append(transRowHtml(r,i)); tb.append(transTotalsRowHtml(r)); });
    if(showHead){
      const subs=(window.TransNum||{subtotals:function(){return {};}}).subtotals(g.rows);
      Object.keys(subs).forEach(cur=>{
        const s=subs[cur];
        tb.append(`<tr class="trans-subtotal fw-bold" style="background:#fff7d6">
          <td colspan="3">${T('جمع‌فرعی')} — ${curName(cur)}</td>
          <td>${+s.amount.toFixed(2)}</td><td>${+s.from_comm.toFixed(2)}</td>
          <td></td><td>${+s.amount.toFixed(2)}</td><td>${+s.to_comm.toFixed(2)}</td>
          <td class="no-print"></td></tr>`);
      });
    }
  });
  // ✦ نوار پایانی مثل سیستم مرجع: فقط دو عدد — توتل بنام = Σ(مبلغ+کمیشن برد)، توتل جمع = Σ(مبلغ+کمیشن رسید)
  let gD=0,gC=0;
  staging.trans.forEach(r=>{
    gD+=(+r.amount||0)+(+r.from_comm||0);
    gC+=(+r.amount||0)+(+r.to_comm||0);
  });
  $('#transDebitTotal').text(staging.trans.length?transFmt(gD):'0');
  $('#transCreditTotal').text(staging.trans.length?transFmt(gC):'0');
}
$(document).on('change','#transGroupBy',function(){ renderTrans(); });
$(document).on('click','[data-tdel]',function(){ staging.trans.splice(+$(this).data('tdel'),1); renderTrans(); });
$(document).on('click','#transAdd',function(){
  const o=formData('#transForm');
  if(!o.currency||!o.amount||!o.from_account||!o.to_account){ toast(T('واحد، مبلغ، بنام و جمع ضروری است'),'error'); return; }
  if(o.from_account===o.to_account){ warnPopup('بنام و جمع نباید یک حساب باشد'); return; }
  o.date=o.date||S.today;
  // قاعدهٔ کاربر: نمبر معامله تکراری مجاز است (بدون بلاک)؛ فقط پیشنهاد خودکار +۱
  transEnsureNumber(function(){
    o.trans_num = String($('#transForm [name=trans_num]').val()||'');
    if(!sarafiNumOk(o.trans_num)){ sarafiNumToast(); return; }
    staging.trans.push(o); renderTrans(); toast(T('به لیست اضافه شد')); bumpTransNumber();
  });
});
// با افزودن هر ردیف به لیست، نمبر بعدی یک واحد زیاد می‌شود (پیشوند/صفرها حفظ) — TransNum.bump
function bumpTransNumber(){
  const el=$('#transForm [name=trans_num]'); if(!el.length) return;
  el.val((window.TransNum||{bump:function(v){return v;}}).bump(el.val()));
}
$(document).on('click','#transSave',function(){
  if(!staging.trans.length){ toast(T('لیست خالی است'),'error'); return; }
  $.ajax({url:'api/save_transactions.php',method:'POST',contentType:'application/json',data:JSON.stringify({rows:staging.trans}),
    success(res){ toast(T('ثبت شد')+' ('+res.inserted+')','success',{nextPage:true}); staging.trans=[]; renderTrans(); $('#transactionModal').modal('hide'); setTimeout(()=>location.reload(),600); },
    error(xhr){ let msg=T('خطا'); try{ const j=JSON.parse(xhr.responseText||'{}'); if(j.message) msg=j.message; }catch(e){} toast(msg,'error'); }});
});

// ---------- SENT ----------
function renderSent(){
  const tb=$('#sentStaging'); tb.empty();
  staging.sent.forEach((r,i)=>{
    const ex=(r.hawala_is_rate==='exchange');
    tb.append(`<tr><td class="text-nowrap">${r.date||''}</td><td class="text-nowrap"><input class="form-control form-control-sm stg-num" data-k="sent" data-row="${i}" value="${escAttr(r.hawala_num)}"></td><td class="text-nowrap">${hawalaTypeBadge(r.hawala_is_rate)}</td><td>${r.sender||''}</td><td>${r.receiver||''}</td><td class="text-nowrap">${hawalaMoney(r.send_amount,r.send_currency)}</td><td class="text-nowrap">${ex?hawalaMoney(r.rate,''):hawalaDash()}</td><td class="text-nowrap">${ex?hawalaMoney(r.rec_amount,r.rec_currency):hawalaDash()}</td><td>${accName(r.from_account)}</td><td>${accName(r.to_account)}</td><td class="no-print text-nowrap"><button class="btn btn-sm btn-danger" data-sdel="${i}">حذف</button></td></tr>`);});
  $('#sentTotals').text(hawalaTotals(staging.sent,'send_amount','send_currency'));
  $('#sentCount').text(staging.sent.length);
}
$(document).on('click','[data-sdel]',function(){ staging.sent.splice(+$(this).data('sdel'),1); renderSent(); });
$(document).on('change','#sentTypeSel',function(){ refreshSentFrom(); });
$(document).on('shown.bs.modal','#sentHawalaModal',function(){ refreshSentFrom(); refreshSentTo(); hawalaRateMode('#sentForm', !!hawalaEditId($('#sentForm'))); });
$(document).on('shown.bs.modal','#recHawalaModal',function(){ refreshRecFrom(); hawalaRateMode('#recForm', !!hawalaEditId($('#recForm'))); });
// ---- نمبرهای مسلسل: هر نمایندگی نمبرحواله جداگانه دارد ----
// ارسالی: کلید = «به کجا» | دریافتی: کلید = «از نمایندگی»
function hawalaAgentField(kind){ return kind==='rec' ? 'from_account' : 'to_account'; }
function hawalaAgentSel(kind){ return kind==='rec' ? '#recFromSel' : '#sentToSel'; }
function hawalaFormSel(kind){ return kind==='rec' ? '#recForm' : '#sentForm'; }
function hawalaEditSel(kind){ return kind==='rec' ? '#recEditId' : '#sentEditId'; }
function hawalaStage(kind){ return kind==='rec' ? staging.rec : staging.sent; }
function hawalaAgent(kind){ return String($(hawalaAgentSel(kind)).val()||''); }
// بخش عددی انتهایی نمبرحواله: '22' → 22 | 'R-2026-0010' → 10
function hawalaTailNum(v){
  const m=String(v==null?'':v).trim().match(/^(.*?)(\d+)$/);
  return m ? {pre:m[1], num:parseInt(m[2],10), pad:m[2].length} : null;
}
// یک واحد جلو بردن با حفظ قالب: '22'→'23' | 'R-2026-0010'→'R-2026-0011'
function hawalaBumpLabel(v){
  const t=hawalaTailNum(v);
  if(!t) return String(v==null?'':v);
  const nx=String(t.num+1);
  return t.pre ? t.pre+nx.padStart(Math.max(t.pad,nx.length),'0') : nx;
}
function hawalaNext(kind, cb){
  const f=hawalaAgentField(kind), a=hawalaAgent(kind);
  const params = kind==='rec' ? {t:'rec',from:a} : {t:'sent',to:a};
  $.getJSON('api/next_number.php', params, function(r){
    let num=(r&&r.ok&&+r.next>0)?+r.next:1;
    let label=(r&&r.ok&&r.next_label)?String(r.next_label):String(num);
    // آخرین نمبر همان نمایندگی در جدول ثبت (staging) هم در نظر گرفته می‌شود
    hawalaStage(kind).forEach(function(x){
      if(String(x[f]||'')!==a) return;
      const t=hawalaTailNum(x.hawala_num);
      if(t && t.num+1>num){ num=t.num+1; label=hawalaBumpLabel(x.hawala_num); }
    });
    cb({num:num, label:label});
  }).fail(function(){ cb(null); });
}
function fillHawalaNumber(kind){
  const es=hawalaEditSel(kind);
  if($(es).val()) return;                 // حالت ویرایش — نمبر ذخیره‌شده دست نمی‌خورد
  hawalaNext(kind, function(info){
    if(info===null||$(es).val()) return;
    $(hawalaFormSel(kind)+' [name=hawala_num]').val(info.label);
  });
}
// ★ نمبر خالی قابل ثبت نیست: اگر فیلد خالی بود، با همان قانونِ «آخرین نمبر همان نمایندگی +۱»
//   (با احتکار ردیف‌های لیست staging) پر می‌شود و عملیات ادامه می‌یابد
function hawalaEnsureNumber(kind, proceed){
  // Add همیشه برای ردیف جدید است (ویرایش با دکمهٔ Save انجام می‌شود)
  const inp = $(hawalaFormSel(kind) + ' [name=hawala_num]');
  if (!inp.length || String(inp.val()||'').trim() !== '') return proceed();
  hawalaNext(kind, function(info){
    if (info !== null) { inp.val(info.label); proceed(); }
    else { toast(T('نمبر حواله ضروری است'),'error'); }
  });
}
// همان قاعده برای نمبر معامله
function transEnsureNumber(proceed){
  const el = $('#transForm [name=trans_num]');
  if (!el.length || String(el.val()||'').trim() !== '') return proceed();
  $.getJSON('api/next_number.php', {t:'trans'}, function(r){
    if (r && r.ok && +r.next > 0) { el.val(String(r.next)); proceed(); }
    else { toast(T('نمبر معامله ضروری است'),'error'); }
  }).fail(function(){ toast(T('نمبر معامله ضروری است'),'error'); });
}

// بعد از Add: نمبرحواله یک واحد اضافه می‌شود (و از آخرین نمبر لیست عقب نمی‌ماند)
function bumpHawalaNumber(kind){
  const es=hawalaEditSel(kind); if($(es).val()) return;
  const inp=$(hawalaFormSel(kind)+' [name=hawala_num]');
  const v=String(inp.val()||'').trim();
  if(v!=='') inp.val(hawalaBumpLabel(v));   // '21'→'22' | 'R-2026-0010'→'R-2026-0011'
  syncHawalaNumber(kind);
}
function syncHawalaNumber(kind){
  const es=hawalaEditSel(kind); if($(es).val()) return;
  const inp=$(hawalaFormSel(kind)+' [name=hawala_num]');
  hawalaNext(kind, function(info){
    if(info===null||$(es).val()) return;
    const t=hawalaTailNum(inp.val());
    if(!t || info.num>t.num) inp.val(info.label);   // از آخرین نمبر لیست/نمایندگی عقب نماند
  });
}
// با تغییر نمایندگی: نمبرحواله همان نمایندگی می‌آید
$(document).on('change','#sentToSel',function(){ fillHawalaNumber('sent'); });
$(document).on('change','#recFromSel',function(){ fillHawalaNumber('rec'); });

// ---- شماره‌گذاری بقیه فرم‌ها ----
function fillNextNumber(formSel, editSel, inputName, params){
  if(editSel && $(editSel).val()) return; // حالت ویرایش — دست نزن
  $.getJSON('api/next_number.php', params, function(r){
    if(!(r && r.ok && r.next)) return;
    if(editSel && $(editSel).val()) return;
    $(formSel+' [name='+inputName+']').val(r.next);
  });
}
$(document).on('shown.bs.modal','#recHawalaModal',function(){
  fillHawalaNumber('rec');
});
$(document).on('shown.bs.modal','#sentHawalaModal',function(){
  fillHawalaNumber('sent');
});
$(document).on('shown.bs.modal','#transactionModal',function(){
  fillNextNumber('#transForm',null,'trans_num',{t:'trans'});
});
$(document).on('click','#sentAdd',function(){
  hawalaRateMode('#sentForm');
  const o=formData('#sentForm');
  if(!o.send_currency||!o.send_amount){ toast(T('ارز و مبلغ ارسالی ضروری است'),'error'); return; }
  if((o.sender||'')===''||(o.receiver||'')===''){ toast(T('نام فرستنده و نام گیرنده ضروری است'),'error'); return; }
  if(!sarafiNumOk(o.hawala_num)){ sarafiNumToast(); return; }
  if(o.hawala_is_rate==='exchange'&&(!o.rec_currency)){ toast(T('ارز تبادله ضروری است'),'error'); return; }
  if(o.hawala_is_rate==='exchange'&&o.rec_currency===o.send_currency){ toast(T('ارز ارسال و ارز تبادله نباید یکی باشد'),'error'); return; }
  if((o.sent_type||'sent_hawala_cash')==='sent_hawala_cash'){
    // نقد: فقط شرکت
    o.from_account=companyId();
    if(!o.from_account){ toast('حساب شرکت (کود 1) یافت نشد','error'); return; }
  } else {
    if(!o.from_account){ toast('از کجا (مشتری) را انتخاب کنید','error'); return; }
  }
  if(o.from_account&&o.to_account&&o.from_account===o.to_account){ warnPopup('از کجا و به کجا نباید یک حساب باشد'); return; }
  o.date=o.date||S.today;
  hawalaEnsureNumber('sent', function(){
    o.hawala_num = String($('#sentForm [name=hawala_num]').val()||'');
    if(!sarafiNumOk(o.hawala_num)){ sarafiNumToast(); return; }
    pushSentUnique(o, function(){ bumpHawalaNumber('sent'); });
  });});
function pushSentUnique(o, done){
  const hn=String(o.hawala_num||'').trim();
  const ag=String(o.to_account||'');
  const pushed=function(){ staging.sent.push(o); renderSent(); toast(T('Add شد')); if(done) done(); };
  if(hn===''){ pushed(); return; }
  if(staging.sent.some(x=>String(x.hawala_num||'').trim()===hn&&String(x.to_account||'')===ag)){ warnPopup(T('این نمبر قبلاً ثبت شده است')+' ('+hn+')'); return; }
  $.getJSON('api/check_duplicate.php',{t:'sent',num:hn,to:ag},function(r){
    if(r&&r.dup){ warnPopup(T('این نمبر قبلاً ثبت شده است')+' ('+hn+')'); return; }
    pushed();
  }).fail(pushed);
}
$(document).on('click','#sentSave',function(){
  const eid=$('#sentEditId').val();
  if(eid){
    const o=formData('#sentForm'); o.id=eid;
    if(!o.send_currency||!o.send_amount){ toast(T('ارز و مبلغ ارسالی ضروری است'),'error'); return; }
    if((o.sender||'')===''||(o.receiver||'')===''){ toast(T('نام فرستنده و نام گیرنده ضروری است'),'error'); return; }
    if(!sarafiNumOk(o.hawala_num)){ sarafiNumToast(); return; }
    $.post('api/update_sent.php',o,function(){ toast(T('ثبت شد'),'success',{nextPage:true}); $('#sentHawalaModal').modal('hide'); setTimeout(()=>location.reload(),600); }).fail(function(){ toast(T('خطا'),'error'); });
    return;
  }
  if(!staging.sent.length){ toast(T('لیست خالی است'),'error'); return; }
  $.ajax({url:'api/save_sent.php',method:'POST',contentType:'application/json',data:JSON.stringify({rows:staging.sent}),
    success(res){ toast(T('ثبت شد')+' ('+res.inserted+')','success',{nextPage:true}); staging.sent=[]; renderSent(); $('#sentHawalaModal').modal('hide'); setTimeout(()=>location.reload(),600); },
    error(xhr){ let msg=T('خطا'); try{ const j=JSON.parse(xhr.responseText||'{}'); if(j.message) msg=j.message; }catch(e){} toast(msg,'error'); }});
});

// ---------- SENT / REC EDIT MODE ----------
// ★ محافظ پرکردن برنامه‌ای: هنگام باز شدن ویرایش، تریگرهای change/select2 نباید اتوفیل/محاسبه/آینه را اجرا کنند.
//   عمل واقعی کاربر در حالت ویرایش (تایپ/تعویض ارز/تعویض حالت) کاملاً محاسبه می‌شود — فقط پرکردن خودکار سرکوب می‌شود.
let hawalaFillGuard = 0;
function fillHawalaForm(formSel, d){
  const f=$(formSel);
  f.removeData('hlast');   // مبنای تازه برای هر ردیف
  hawalaFillGuard++;
  try{
  // اول نوع‌ها تا فیلتر حساب درست شود، بعد بقیه
  if(d.sent_type!==undefined) f.find('[name=sent_type]').val(String(d.sent_type));
  try{ refreshSentFrom(); }catch(e){}
  // «به کجا»/«از نمایندگی» ردیف، حتی اگر نمایندگی نباشد، در لیست بماند (دیتای قدیمی)
  try{ refreshSentTo(d.to_account!==undefined?String(d.to_account):undefined); }catch(e){}
  try{ refreshRecFrom(d.from_account!==undefined?String(d.from_account):undefined); }catch(e){}
  f.find('[name]').each(function(){
    const n=this.name;
    if(n==='id') return;
    if(d[n]!==undefined&&d[n]!==null) $(this).val(String(d[n]));
  });
  f.find('select[name=hawala_is_rate]').trigger('change');
  try{ f.find('select').each(function(){ searchable(this); }); }catch(e){}
  }finally{ hawalaFillGuard--; }
}
function resetSentModal(){ const f=$('#sentForm'); if(f.length&&f[0]) f[0].reset(); f.removeData('hlast'); hawalaRateMode('#sentForm'); $('#sentEditId').val(''); $('#sentAdd').show(); $('#sentStagingWrap').show(); $('#sentSave').text(T('ثبت')); }
function resetRecModal(){ const f=$('#recForm'); if(f.length&&f[0]) f[0].reset(); f.removeData('hlast'); hawalaRateMode('#recForm'); $('#recEditId').val(''); $('#recAdd').show(); $('#recStagingWrap').show(); $('#recSave').text(T('ثبت')); }
window.openSentEdit=function(d){
  if(!d) return;
  $('#sentEditId').val(d.id||'');   // ★ اول حالت ویرایش (ذخیره با update می‌رود)؛ محافظت از مقادیر ذخیره‌شده با hawalaFillGuard است
  fillHawalaForm('#sentForm',d);
  $('#sentAdd').hide(); $('#sentStagingWrap').hide();
  $('#sentSave').text(T('ویرایش')+' ✓');
  bootstrap.Modal.getOrCreateInstance(document.getElementById('sentHawalaModal')).show();
};
window.openRecEdit=function(d){
  if(!d) return;
  $('#recEditId').val(d.id||'');   // ★ اول حالت ویرایش (ذخیره با update می‌رود)؛ محافظت از مقادیر ذخیره‌شده با hawalaFillGuard است
  fillHawalaForm('#recForm',d);
  $('#recAdd').hide(); $('#recStagingWrap').hide();
  $('#recSave').text(T('ویرایش')+' ✓');
  bootstrap.Modal.getOrCreateInstance(document.getElementById('recHawalaModal')).show();
};
$(document).on('click','.edit-sent',function(e){ e.preventDefault(); window.openSentEdit($(this).data('edit')); });
$(document).on('click','.edit-rec',function(e){ e.preventDefault(); window.openRecEdit($(this).data('edit')); });
$(document).on('hidden.bs.modal','#sentHawalaModal',resetSentModal);
$(document).on('hidden.bs.modal','#recHawalaModal',resetRecModal);

// ---------- RECEIVED ----------
function renderRec(){
  const tb=$('#recStaging'); tb.empty();
  staging.rec.forEach((r,i)=>{
    const ex=(r.hawala_is_rate==='exchange');
    tb.append(`<tr><td class="text-nowrap">${r.date||''}</td><td class="text-nowrap"><input class="form-control form-control-sm stg-num" data-k="rec" data-row="${i}" value="${escAttr(r.hawala_num)}"></td><td class="text-nowrap">${hawalaTypeBadge(r.hawala_is_rate)}</td><td>${r.sender||''}</td><td>${r.receiver||''}</td><td class="text-nowrap">${hawalaMoney(r.send_amount,r.send_currency)}</td><td class="text-nowrap">${ex?hawalaMoney(r.rate,''):hawalaDash()}</td><td class="text-nowrap">${ex?hawalaMoney(r.rec_amount,r.rec_currency):hawalaDash()}</td><td>${accName(r.from_account)}</td><td>${accName(r.to_account)}</td><td class="text-nowrap">${hawalaMoney(r.dr_comm,r.dr_comm_cur||r.send_currency)}</td><td class="no-print text-nowrap"><button class="btn btn-sm btn-danger" data-rdel="${i}">حذف</button></td></tr>`);});
  $('#recTotals').text(hawalaTotals(staging.rec,'send_amount','send_currency'));
  $('#recCount').text(staging.rec.length);
}
$(document).on('click','[data-rdel]',function(){ staging.rec.splice(+$(this).data('rdel'),1); renderRec(); });
$(document).on('click','#recAdd',function(){
  hawalaRateMode('#recForm');
  const o=formData('#recForm');
  if(!o.send_currency||!o.send_amount){ toast(T('ارز و مبلغ دریافتی ضروری است'),'error'); return; }
  if((o.sender||'')===''||(o.receiver||'')===''){ toast(T('نام فرستنده و نام گیرنده ضروری است'),'error'); return; }
  if(!o.from_account){ toast('از نمایندگی را انتخاب کنید (فقط نمایندگی حواله‌جات)','error'); return; }
  // اعتبار محلی: فقط نمایندگی حواله‌جات — بدون استثنا
  const rf=(S.customers||[]).find(c=>c.id===o.from_account);
  if(!rf||(rf.ctype||'')!=='rep'){ toast('از نمایندگی فقط نمایندگی حواله‌جات انتخاب شود؛ اول یک مشتری با این نوعیت بسازید','error'); return; }
  if(o.to_account&&o.to_account===o.from_account){ warnPopup('از نمایندگی و به حساب نباید یکی باشد'); return; }
  if(o.hawala_is_rate==='exchange'&&o.rec_currency&&o.rec_currency===o.send_currency){ toast(T('ارز دریافت و ارز تبادله نباید یکی باشد'),'error'); return; }
  o.date=o.date||S.today;
  hawalaEnsureNumber('rec', function(){
    o.hawala_num = String($('#recForm [name=hawala_num]').val()||'');
    if(!sarafiNumOk(o.hawala_num)){ sarafiNumToast(); return; }
    pushRecUnique(o, function(){ bumpHawalaNumber('rec'); });
  });
});
function pushRecUnique(o, done){
  const hn=String(o.hawala_num||'').trim();
  const pushed=function(){ staging.rec.push(o); renderRec(); toast(T('Add شد')); if(done) done(); };
  if(hn===''){ pushed(); return; }
  if(staging.rec.some(x=>String(x.hawala_num||'').trim()===hn&&(x.from_account||'')===(o.from_account||''))){ warnPopup(T('این نمبر قبلاً ثبت شده است')+' ('+hn+')'); return; }
  $.getJSON('api/check_duplicate.php',{t:'rec',from:o.from_account||'',num:hn},function(r){
    if(r&&r.dup){ warnPopup(T('این نمبر قبلاً ثبت شده است')+' ('+hn+')'); return; }
    pushed();
  }).fail(pushed);
}
$(document).on('click','#recSave',function(){
  const eid=$('#recEditId').val();
  if(eid){
    const o=formData('#recForm'); o.id=eid;
    if(!o.send_currency||!o.send_amount){ toast(T('ارز و مبلغ دریافتی ضروری است'),'error'); return; }
    if((o.sender||'')===''||(o.receiver||'')===''){ toast(T('نام فرستنده و نام گیرنده ضروری است'),'error'); return; }
    if(!sarafiNumOk(o.hawala_num)){ sarafiNumToast(); return; }
    $.post('api/update_rec.php',o,function(){ toast(T('ثبت شد'),'success',{nextPage:true}); $('#recHawalaModal').modal('hide'); setTimeout(()=>location.reload(),600); }).fail(function(){ toast(T('خطا'),'error'); });
    return;
  }
  if(!staging.rec.length){ toast(T('لیست خالی است'),'error'); return; }
  $.ajax({url:'api/save_rec.php',method:'POST',contentType:'application/json',data:JSON.stringify({rows:staging.rec}),
    success(res){ toast(T('ثبت شد')+' ('+res.inserted+')','success',{nextPage:true}); staging.rec=[]; renderRec(); $('#recHawalaModal').modal('hide'); setTimeout(()=>location.reload(),600); },
    error(xhr){
      let msg=T('خطا');
      try{ const j=JSON.parse(xhr.responseText||'{}'); if(j.message) msg=j.message; }catch(e){}
      toast(msg,'error');
    }});
});

// ---------- single forms ----------
// ===== تبادله (EXCHANGE) — منطق کامل، عیناً مثل mastersoft =====
// نرخ بازار = MAX(نرخ‌فروش/نرخ‌خرید , نرخ‌خرید/نرخ‌فروش)  |  مبلغ مقابل = ورودی ×/÷ نرخ
// مبلغ بازار = مبلغ‌خرید ×/÷ نرخ بازار  |  مفاد/نقص = اخنلاف مبلغ فروش با مبلغ بازار
function exCurObj(code){ return (S.currencies||[]).find(x=>String(x.code)===String(code))||null; }
function exCurRate(code){ const c=exCurObj(code); const r=c?(+c.rate_to_usd||0):0; return r||1; }
// ارز‌محور سیستم: از settings (تزریق APP.base)؛ عقب‌افتادن به تشخیص قدیمی
function exBaseCode(){
  if(S.base){ const rows=S.currencies||[]; if(rows.some(c=>String(c.code)===String(S.base))) return String(S.base); }
  const rows=S.currencies||[];
  for(let i=0;i<rows.length;i++){
    const c=rows[i];
    const high=(c.is_higher!=null)?(+c.is_higher===1):(c.formula==='multiply');
    if(Math.abs((+c.rate_to_usd||0)-1)<1e-9 && !high) return String(c.code);
  }
  return 'AFN';
}
// فلگ «بالاتر از ارز‌محور» (برای ردیف‌های خیلی قدیمی بدون ستون جدید از formula می‌آید)
function exIsHigh(c){ return (c&&c.is_higher!=null)?(+c.is_higher===1):(c&&c.formula==='multiply'); }
// ارزش ۱ واحد هر ارز به ارز‌محور: بالاتر→خود نرخ ؛ پایین‌تر→۱÷نرخ
// اگر نرخ ارز در جدول تعیین نشده باشد (۰) → ۰ برمی‌گردد (نرخ حدسی ساخته نمی‌شود)
function exUnitInBase(code){
  code=String(code||''); if(!code) return 0;
  if(code===exBaseCode()) return 1;
  const c=exCurObj(code); if(!c) return 0;
  const r=+c.rate_to_usd||0; if(!(r>0)) return 0;
  return exIsHigh(c) ? r : (1/r);
}
// عقب‌افتادن سازگاری: قیمت USD به ارز‌محور (جاهای قدیمی که هنوز صدا می‌زنند)
function exUsdInBase(){ return exUnitInBase('USD')||1; }
// نسبت ارزش یک واحد ارز خرید به ارز فروش (۱ واحد خرید = ratio واحد فروش)
function exRatio(pc,sc){
  const p=exUnitInBase(pc), s=exUnitInBase(sc);
  if(!(p>0)||!(s>0)) return 0;
  return p/s;
}
function exMarketRate(pc,sc){
  const r=exRatio(pc,sc);
  if(!(r>0)) return 0;
  return +(Math.max(r,1/r)).toFixed(6);
}
// جهت درست فارمول برای یک جفت ارز: خرید قوی‌تر → ضرب ، خرید ضعیف‌تر → تقسیم
// (نرخ همیشه بزرگ‌تر یا مساوی ۱ است؛ پس با جهت درست، تایپ مبلغ خرید مستقیم به مبلغ فروش تبدیل می‌شود)
function exAutoFormula(pc,sc){ const r=exRatio(pc,sc); return (r>0 && r<1) ? 'divide' : 'multiply'; }
// مبلغ خرید → مبلغ فروش:  multiply → خرید×نرخ  |  divide → خرید÷نرخ
function exConvert(amount,rate,formula){
  if(!rate) return 0;
  return (formula==='divide') ? (amount/rate) : (amount*rate);
}
// مبلغ فروش → مبلغ خرید (عکس عملیات): multiply → فروش÷نرخ | divide → فروش×نرخ
function exConvertBack(amount,rate,formula){
  if(!rate) return 0;
  return (formula==='divide') ? (amount*rate) : (amount/rate);
}
function exRound2(n){ return Math.round((+n||0)*100)/100; }
// مبلغ بازار: multiply → از×نرخ بازار ، divide → از÷نرخ بازار ؛ در حالت مبلغ‌فروش‌محور معکوس آن
function exMarketSaleAmount(pa, rateDefault, formula, calculated, hasCalculated){
  if(!rateDefault) return 0;
  if(!hasCalculated) return exRound2(formula==='multiply' ? pa*rateDefault : pa/rateDefault);
  return exRound2(formula==='multiply' ? (calculated/rateDefault) : (calculated*rateDefault));
}
// محاسبه زنده‌ی مفاد/نقص با همان قانون علامت mastersoft
function exProfitCalc(sa, saleDefault, rate, rateDefault, calcInput){
  let pl=0, status='neutral', color='#0000b4';
  if(rate===rateDefault){ return {pl:0,status:'neutral',color:'#0000b4'}; }
  if(sa===saleDefault){ return {pl:0,status:'neutral',color:'#0000b4'}; }
  if(calcInput==='sale_amount'){         // کاربر مبلغ خرید را وارد کرده
    if(sa<saleDefault){ pl=saleDefault-sa; color='green'; status='profit'; }
    if(sa>saleDefault){ pl=sa-saleDefault; color='red';   status='loss';   }
  }else{                                  // کاربر مبلغ فروش را وارد کرده
    if(sa<saleDefault){ pl=saleDefault-sa; color='red';   status='loss';   }
    if(sa>saleDefault){ pl=sa-saleDefault; color='green'; status='profit'; }
  }
  return {pl:exRound2(pl),status:status,color:color};
}
/**
 * ---- هسته‌ی مشترک محاسبه تبادله (یک منبع واحد برای پاپ‌آپ و صفحه ویرایش) ----
 * ورودی (st):
 *   pc,sc            ارز خرید و ارز فروش
 *   pa,sa            مبلغ خرید و مبلغ فروش (رشته یا عدد)
 *   rate             نرخ معامله (خالی = صفر = عدم محاسبه؛ فقط با rateRefresh از بازار پر می‌شود)
 *   rateDefault      نرخ بازار / D-Rate (فقط با dailyRefresh از بازار پر می‌شود)
 *   formula          'multiply' | 'divide'
 *   calcInput        سمتی که کاربر تایپ کرده: 'sale_amount' = مبلغ خرید | 'purchase_amount' = مبلغ فروش
 *   forceInput       اگر بدهید، calcInput را مجبور می‌کند (همان لحظه‌ی تایپ)
 *   rateRefresh      نرخ را از نرخ بازار پر کن (ارز عوض شد / رکورد جدید / نرخ خالی)
 *   dailyRefresh     نرخ بازار (D/Rate) را از نرخ بازار پر کن
 *   formulaRefresh   جهت فارمول را خودکار تعیین کن (ارز عوض شد / رکورد جدید)
 * خروجی: {pc,sc,market,formula,calcInput,rate,rateDefault,pa,sa,saleDefault,pl,status,color}
 */
function exCompute(st){
  st = st || {};
  const pc = String(st.pc||''), sc = String(st.sc||'');
  const pair = !!(pc && sc && pc!==sc);
  const market = pair ? exMarketRate(pc,sc) : 0;
  let formula = (st.formula==='divide') ? 'divide' : 'multiply';
  if(pair && st.formulaRefresh) formula = exAutoFormula(pc,sc);
  let calcInput = (st.calcInput==='purchase_amount') ? 'purchase_amount' : 'sale_amount';
  if(st.forceInput) calcInput = st.forceInput;
  let rate = +st.rate||0, rateDefault = +st.rateDefault||0;
  if(pair){
    // ★ نرخ بازار فقط وقتی اعمال می‌شود که بیرق تازه‌سازی روشن باشد (ارز عوض شد / رکورد جدید).
    //   فیلد خالی = نرخ صفر = عدم محاسبه (نه بازگشت پنهانی به نرخ بازار) — مقدار دستی/خالی کاربر مقدس است.
    if(st.rateRefresh) rate = market;
    if(st.dailyRefresh) rateDefault = market;   // نرخ بازار (D/Rate)
  }
  let pa = +st.pa||0, sa = +st.sa||0;
  // مبنای عدد ورودی: طرف تایپ‌شده حفظ می‌شود؛ طرف دیگر با جهت معکوسِ formula محاسبه می‌شود
  // multiply: فروش = خرید × نرخ | بنابراین تایپ فروش → خرید = فروش ÷ نرخ (و بالعکس با divide)
  if(calcInput==='sale_amount'){ if(pa>0 && rate>0) sa = exRound2(exConvert(pa,rate,formula)); }
  else                         { if(sa>0 && rate>0) pa = exRound2(exConvertBack(sa,rate,formula)); }
  let saleDefault = 0;
  if(rateDefault>0){
    saleDefault = (calcInput==='sale_amount')
      ? exMarketSaleAmount(pa, rateDefault, formula, 0, false)
      : exMarketSaleAmount(0, rateDefault, formula, pa, true);
  }
  const pr = exProfitCalc(sa, saleDefault, rate, rateDefault, calcInput);
  return {pc:pc,sc:sc,market:market,formula:formula,calcInput:calcInput,rate:rate,
    rateDefault:rateDefault,pa:pa,sa:sa,saleDefault:saleDefault,pl:pr.pl,status:pr.status,color:pr.color};
}
// رنگ و برچسب مفاد/نقص — مشترک بین پاپ‌آپ ثبت و صفحهٔ ویرایش
function exProfitPaintFor(cfg){
  cfg = cfg || exAccCfg();
  const pick = id => (id && id.nodeType) ? id : (id ? document.getElementById(id) : null);
  const stNode=pick(cfg.profitStatus);
  const st=(stNode&&stNode.value)||'neutral';
  const lab={profit:'مفاد',loss:'نقص',neutral:'بی‌طرف'}[st]||'بی‌طرف';
  const cls={profit:'bg-success',loss:'bg-danger',neutral:'bg-secondary'}[st]||'bg-secondary';
  const badg=pick(cfg.profitBadge);
  if(badg){ badg.className='badge '+cls; badg.textContent=T(lab); }
  const pv=pick(cfg.profitView);
  if(pv) pv.style.color = st==='profit'?'green':(st==='loss'?'red':'#0000b4');
}
function exProfitPaint(){ exProfitPaintFor(exAccCfg()); }
// فیلد سمت مقابل = فیلدی که سیستم محاسبه می‌کند (mastersoft: calculation_input)
// نرخ/نرخ‌بازار/فارمول: هر کدام تا وقتی کاربر دستی عوض نکرده باشد از نرخ اسعار می‌آید
let exRateRefresh=true, exDailyRefresh=true, exFormulaRefresh=true;
function exFormFlags(reset){
  if(reset){ exRateRefresh=true; exDailyRefresh=true; exFormulaRefresh=true; }
}
function exCalcFor(cfg, forceInput, flags){
  cfg = cfg || exAccCfg(); flags = flags || {};
  const pick = id => (id && id.nodeType) ? id : (id ? document.getElementById(id) : null);
  const get = id => { const n=pick(id); return n ? n.value : ''; };
  const set = (id,v) => { const n=pick(id); if(n) n.value = v; };
  const pc=get(cfg.pcur), sc=get(cfg.scur);
  // ارز یکسان یا خالی → نرخ/فارمول دست‌نخورده (خطا در ثبت گرفته می‌شود)
  const pair=!!(pc&&sc&&pc!==sc);
  const o=exCompute({
    pc:pc, sc:sc,
    pa:get(cfg.pamt), sa:get(cfg.samt),
    rate:get(cfg.rate), rateDefault:get(cfg.rateDefault),
    formula:get(cfg.formula), calcInput:get(cfg.calcInput),
    forceInput:forceInput,
    rateRefresh:pair&&!!flags.rateRefresh, dailyRefresh:pair&&!!flags.dailyRefresh, formulaRefresh:pair&&!!flags.formulaRefresh
  });
  if(pair) set(cfg.formula, o.formula);   // مخفی — رابط نمایشی جهت ندارد
  // ★ نرخ معامله: فقط وقتی از سیستم پر/پاک می‌شود که بیرق تازه‌سازی روشن باشد
  //   (ارز عوض شد / رکورد جدید / نرخ ذخیره خالی). در غیر این صورت مقدار دستی کاربر —
  //   حتی خالی — دست‌نخورده می‌ماند: نه به نرخ بازار برمی‌گردد، نه هنگام تایپ اعشار (.) بازنویسی و پاک می‌شود.
  if(pair && flags.rateRefresh) set(cfg.rate, o.rate>0 ? o.rate : '');
  // نرخ بازار: hidden همیشه با محاسبه سینک می‌شود (تا fallback سرور کهنه نماند)؛
  // فیلد قابل‌مشاهده (D/Rate) فقط با بیرق تازه‌سازی — تا تایپ دستی/اعشاری خراب نشود.
  set(cfg.rateDefault, o.rateDefault>0 ? o.rateDefault : 0);
  if(pair && flags.dailyRefresh) set(cfg.dailyRate, o.rateDefault>0 ? o.rateDefault : '');
  set(cfg.calcInput, o.calcInput);
  // فقط سمت محاسبه‌شده (طرف مقابل تایپ کاربر) نوشته می‌شود
  if(o.calcInput==='sale_amount'){ if(o.pa>0 && o.rate>0) set(cfg.samt, o.sa); }
  else                           { if(o.sa>0 && o.rate>0) set(cfg.pamt, o.pa); }
  set(cfg.saleDefault, o.saleDefault);
  const dv=pick(cfg.saleDefaultView); if(dv) dv.value = numFmt(o.saleDefault);
  set(cfg.profitStatus, o.status);
  const pv=pick(cfg.profitView);
  if(pv){ pv.value = numFmt(o.pl); pv.style.color = o.color; }
  exProfitPaintFor(cfg);
  const h2=pick(cfg.hint2); if(h2) h2.textContent = exComputeHint(pair, o.formula, o.calcInput);
  return o;
}
function exCalc(forceInput){
  const o = exCalcFor(exAccCfg(), forceInput, {rateRefresh:exRateRefresh, dailyRefresh:exDailyRefresh, formulaRefresh:exFormulaRefresh});
  exRateRefresh=false; exDailyRefresh=false; exFormulaRefresh=false;
  return o;
}
// راهنمای کوچک: چطور محاسبه می‌شود — بر اساس طرفی که کاربر تایپ کرده (مبنا)
function exComputeHint(pair, formula, calcInput){
  if(!pair) return '';
  const saleBase = (calcInput==='purchase_amount');   // کاربر مبلغ فروش را تایپ کرده → خرید محاسبه می‌شود
  if(formula==='multiply') return saleBase ? T('مبلغ خرید = مبلغ فروش × نرخ') : T('مبلغ فروش = مبلغ خرید × نرخ');
  return saleBase ? T('مبلغ خرید = مبلغ فروش ÷ نرخ') : T('مبلغ فروش = مبلغ خرید ÷ نرخ');
}
// ---- حساب‌ها: قانون mastersoft (نقد = هر دو شرکت | ازحساب = یک‌طرف شرکت | مشتری‌به‌مشتری = دو مشتری) ----
function exLockedSide(){
  const t=$('#exTypeSel').val()||'cash_exchange';
  const sp=$('#exSpSel').val()||'purchase';
  return exLockedSideFor(t, sp);
}
function exLockedSideFor(type, sp){
  if(type==='cash_exchange') return 'both';                   // نقد = صندوق/دخل شرکت → هر دو حساب شرکت (ثابت)
  if(type==='account_exchange') return (sp==='sale') ? 'sale' : 'purchase';
  return '';                                                  // مشتری‌به‌مشتری: هر دو مشتری
}
// نرمال‌سازی حساب‌ها — همان قاعدهٔ سرور (lib/exchange.php → ex_normalize_accounts)
// ★ طرف مقابل گم نمی‌شود: اگر ردیف قدیمی مشتری را روی سمت قفل داشته باشد،
//   مشتری به سمت آزاد منتقل می‌شود (نه پاک).
function exNormAccounts(type, sp, pacc, sacc){
  const comp=companyId();
  let pa=String(pacc==null?'':pacc), sa=String(sacc==null?'':sacc);
  if(!comp) return [pa,sa];
  if(type==='cash_exchange') return [comp,comp];
  if(type==='account_exchange'){
    if((sp==='sale'?'sale':'purchase')==='purchase'){
      if(pa!=='' && pa!==comp && (sa==='' || sa===comp)) sa=pa;
      pa=comp;
      if(sa===comp) sa='';
    }else{
      if(sa!=='' && sa!==comp && (pa==='' || pa===comp)) pa=sa;
      sa=comp;
      if(pa===comp) pa='';
    }
  }
  return [pa,sa];
}
function exTypeHintText(type){
  if(type==='cash_exchange') return T('نقد: هر دو حساب = شرکت (صندوق/دخل) ✓');
  if(type==='account_exchange') return T('ازحساب: یک‌طرف شرکت، طرف دیگر مشتری');
  return T('مشتری‌به‌مشتری: دو مشتری، بدون شرکت');
}
// ============================================================================
// موتور مشترک «حساب‌ها و قوانین تبادله» — یک منبع واحد برای پاپ‌آپ ثبت و صفحهٔ ویرایش
// (صفحهٔ ویرایش با همین تابع کار می‌کند: SarafiEX.accRules(cfg, keep))
//   نقد            → هر دو حساب = حساب شرکت (صندوق/دخل)، قفل
//   ازحساب + خرید  → حساب خرید = شرکت (قفل) | حساب فروش = مشتری (آزاد)
//   ازحساب + فروش  → حساب فروش = شرکت (قفل) | حساب خرید = مشتری (آزاد)
//   مشتری‌به‌مشتری  → هر دو آزاد، فقط مشتریان (شرکت هرگز گزینه نیست)، بدون انتخاب خودکار
// با عوض‌شدن خرید↔فروش یا نوعیت، حساب مشتری «جابه‌جا» می‌شود نه پاک (exNormAccounts).
// ============================================================================
function exAccCfg(){                       // cfg پاپ‌آپ ثبت (پیش‌فرض) — کامل: حساب‌ها + محاسبه + بیلانس
  return {
    type:'exTypeSel', sp:'exSpSel', buy:'exBuySel', sale:'exSaleSel',
    colBuy:'exBuyAccCol', colSale:'exSaleAccCol',
    hint:'exLockHint', typeHint:'exTypeHint', hint2:'exLockHint2',
    pcur:'exPurchaseCur', scur:'exSaleCur', buyBal:'exBuyBal', saleBal:'exSaleBal',
    pamt:'exPurchaseAmount', samt:'exSaleAmount', rate:'exRate',
    rateDefault:'exRateDefault', dailyRate:'exDailyRate', formula:'exFormula',
    calcInput:'exCalcInput', profitStatus:'exProfitStatus', profitView:'exProfitView',
    profitBadge:'exProfitBadge', saleDefault:'exSaleDefault', saleDefaultView:'exSaleDefaultView'
  };
}
function exRulesHint(type, lock, buyVal, saleVal){   // متن راهنمای قفل — مشترک بین پاپ‌آپ و صفحهٔ ویرایش
  const parts=[];
  if(lock==='both') parts.push('🔒 '+T('نقد: هر دو حساب: شرکت (دخل)'));
  else if(lock) parts.push('🔒 '+T('حساب سمت '+(lock==='purchase'?'خرید':'فروش'))+': '+T('شرکت (ثابت)'));
  // ★ سمت آزاد را صریح «قابل تغییر» اعلام می‌کنیم تا هیچ ابهامی بین قفل و آزاد نماند
  if(lock==='purchase') parts.push('✎ '+T('حساب فروش: طرف مشتری (قابل تغییر)')+(saleVal?'':' — '+T('حساب مشتری را انتخاب کنید')));
  if(lock==='sale')     parts.push('✎ '+T('حساب خرید: طرف مشتری (قابل تغییر)')+(buyVal?'':' — '+T('حساب مشتری را انتخاب کنید')));
  if(type==='client_to_client'){
    parts.push('✎ '+T('هر دو حساب: مشتری (قابل تغییر)'));
    if(buyVal && saleVal && buyVal===saleVal) parts.push(T('حساب خرید و فروش نباید یکی باشد'));
  }
  return parts.join(' — ');
}
function exAccRules(cfg, keep){
  cfg = cfg || exAccCfg();
  const pick = id => (id && id.nodeType) ? id : (id ? document.getElementById(id) : null);
  const typeSel=pick(cfg.type), spSel=pick(cfg.sp), buy=pick(cfg.buy), sale=pick(cfg.sale);
  if(!typeSel||!spSel||!buy||!sale) return;
  const type=typeSel.value||'cash_exchange', sp=spSel.value||'purchase';
  const comp=companyId();
  const all=(S.customers||[]);
  const only=all.filter(c=>String(c.code)==='1');      // حساب شرکت (صندوق/دخل)
  const rest=all.filter(c=>String(c.code)!=='1');      // مشتریان واقعی
  const lock=exLockedSideFor(type, sp);                // '' | 'purchase' | 'sale' | 'both'
  // ★ مقدارهای فعلی با نرمال‌سازی نگه داشته می‌شوند: با عوض‌شدن سمت قفل (خرید↔فروش)،
  //   حساب مشتری از سمت قبلی به سمت آزاد «جابه‌جا» می‌شود نه اینکه پاک شود.
  const kp = keep ? exNormAccounts(type, sp, buy.value, sale.value) : ['',''];
  let kBuy=kp[0]||'', kSale=kp[1]||'';
  if(type==='cash_exchange'){ kBuy=comp; kSale=comp; }                        // نقد = صندوق شرکت
  else if(type==='client_to_client'){                                        // مبم: شرکت هرگز
    if(kBuy===comp) kBuy=''; if(kSale===comp) kSale='';
    if(kBuy && kBuy===kSale) kSale='';
  }else{
    if(lock==='purchase'){ kBuy=comp; if(kSale===comp) kSale=''; }
    if(lock==='sale'){ kSale=comp; if(kBuy===comp) kBuy=''; }
  }
  const buyList = (type==='client_to_client') ? rest : ((lock==='purchase'||lock==='both') ? only : rest);
  const saleList= (type==='client_to_client') ? rest : ((lock==='sale'    ||lock==='both') ? only : rest);
  const lockBuy = (lock==='both'||lock==='purchase'), lockSale = (lock==='both'||lock==='sale');
  // لیست → مقدار → disabled → select2 (ترتیب مهم: قفل باید قبل از ساخت select2 اعمال شود)
  setAccOptions(buy,  buyList,  kBuy,  {locked:lockBuy,  allowForeign:false});
  setAccOptions(sale, saleList, kSale, {locked:lockSale, allowForeign:false});
  if(lockBuy  && comp && buy.value!==comp)  buy.value=comp;
  if(lockSale && comp && sale.value!==comp) sale.value=comp;
  if(!lockBuy  && buy.value===comp)  buy.value='';       // طرف مشتری: شرکت مجاز نیست
  if(!lockSale && sale.value===comp) sale.value='';
  if(type==='client_to_client' && buy.value && buy.value===sale.value) sale.value='';
  const colBuy=pick(cfg.colBuy), colSale=pick(cfg.colSale);
  if(colBuy)  colBuy.classList.toggle('pointer-none', lockBuy);
  if(colSale) colSale.classList.toggle('pointer-none', lockSale);
  searchable(buy); searchable(sale);                     // هم‌گام‌سازی نهایی با حالت قفل
  const hint=pick(cfg.hint);
  if(hint){
    const parts=[];
    if(cfg.note) parts.push(cfg.note);
    const rh=exRulesHint(type, lock, buy.value, sale.value);
    if(rh) parts.push(rh);
    hint.textContent = parts.join(' — ');
  }
  const th=pick(cfg.typeHint); if(th) th.textContent = exTypeHintText(type);
  exBalancesFor(cfg);
}
function exApplyAccountRules(keep){ exAccRules(exAccCfg(), keep); }
// بیلانس زندهٔ دو حساب در دو ارز — برای هر دو فرم (پاپ‌آپ/ویرایش)
function exBalancesFor(cfg){
  cfg = cfg || exAccCfg();
  const pick = id => (id && id.nodeType) ? id : (id ? document.getElementById(id) : null);
  const buy=pick(cfg.buy), sale=pick(cfg.sale);
  const bBuy=pick(cfg.buyBal), bSale=pick(cfg.saleBal);
  if(!bBuy && !bSale) return;                            // صفحه‌ای که بیلانس ندارد → هیچ درخواستی نمی‌فرستیم
  const put=function(node,txt){ if(!node) return; if(node.tagName==='INPUT') node.value=txt; else node.textContent=txt; };
  const pc=pick(cfg.pcur) ? pick(cfg.pcur).value : '', sc=pick(cfg.scur) ? pick(cfg.scur).value : '';
  if(buy && buy.value && pc){ $.getJSON('api/account_balance.php',{id:buy.value,currency:pc},function(r){ put(bBuy,numFmt(r.balance)+' '+curName(pc)); }); }
  else put(bBuy,'—');
  if(sale && sale.value && sc){ $.getJSON('api/account_balance.php',{id:sale.value,currency:sc},function(r){ put(bSale,numFmt(r.balance)+' '+curName(sc)); }); }
  else put(bSale,'—');
}
function exBalances(){ exBalancesFor(exAccCfg()); }
// اعتبارسنجی قوانین حساب‌ها — همان چیزی که سرور (ex_validate) هم چک می‌کند
// خروجی: null (بی‌ایراد) یا {msg, kind:'error'|'warn'}
function exAccValidate(o){
  o = o || {};
  const comp=companyId();
  const type=String(o.ex_type||'cash_exchange');
  const pacc=String(o.purchase_account==null?'':o.purchase_account);
  const sacc=String(o.sale_account==null?'':o.sale_account);
  if(type==='cash_exchange') return null;                // سرور هر دو را حساب شرکت می‌کند
  if(type==='client_to_client'){
    if(!pacc||!sacc)                            return {msg:T('مشتری‌به‌مشتری: حساب خرید و فروش هر دو ضروری است'), kind:'error'};
    if(pacc===sacc)                             return {msg:T('مشتری‌به‌مشتری: حساب خرید و فروش نباید یکی باشد'), kind:'warn'};
    if(comp&&(pacc===comp||sacc===comp))        return {msg:T('مشتری‌به‌مشتری شرکت را شامل نمی‌شود؛ از نوع «ازحساب» استفاده کنید'), kind:'warn'};
    return null;
  }
  const lock=exLockedSideFor(type, String(o.sale_purchase||'purchase'));
  if(lock==='purchase' && (!sacc||sacc===comp)) return {msg:T('حساب فروش (طرف مشتری) را انتخاب کنید'), kind:'error'};
  if(lock==='sale'     && (!pacc||pacc===comp)) return {msg:T('حساب خرید (طرف مشتری) را انتخاب کنید'), kind:'error'};
  if(pacc&&sacc&&pacc===sacc)                   return {msg:T('در «ازحساب» یک طرف شرکت و طرف دیگر مشتری باشد'), kind:'warn'};
  return null;
}
// چک‌های عمومی فرم پیش از ثبت — همان پیام‌های پاپ‌آپ ثبت، برای صفحهٔ ویرایش هم
// خروجی: null یا {msg, kind:'error'|'warn'}
function exSaveValidate(o){
  o = o || {};
  if(!String(o.purchase_currency||'').trim() || !String(o.sale_currency||'').trim())
    return {msg:T('ارز خرید و ارز فروش ضروری است'), kind:'error'};
  if(String(o.purchase_currency)===String(o.sale_currency))
    return {msg:T('هر دو ارز نباید یکسان باشد'), kind:'warn'};
  if(!(+o.purchase_amount>0) && !(+o.sale_amount>0))
    return {msg:T('مبلغ خرید یا مبلغ فروش ضروری است'), kind:'error'};
  return null;
}
// نرمال‌سازی حساب‌ها با قاعدهٔ همان حالت + اعتبارسنجی قواعد حساب‌ها (یک منبع مشترک)
function exNormalizeAndValidate(o){
  o = o || {};
  const na = exNormAccounts(String(o.ex_type||'cash_exchange'), (o.sale_purchase==='sale')?'sale':'purchase',
                            o.purchase_account, o.sale_account);
  o.purchase_account = na[0]; o.sale_account = na[1];
  return exAccValidate(o);
}
function exFormReset(){
  const f=$('#exchangeForm'); if(!f.length) return;
  exFormFlags(true);
  f[0].reset();
  f.find('#exEditId').val(''); f.find('#exRateDefault').val('');
  f.find('#exSaleDefault').val(''); f.find('#exProfitStatus').val('neutral');
  f.find('#exCalcInput').val('sale_amount');
  f.find('#exRate').val(''); f.find('#exDailyRate').val('');
  $('#exBuyBal,#exSaleBal').text('—'); $('#exSaleDefaultView').val('0.00');
  $('#exProfitView').val('0.00');
  exApplyAccountRules(false); exCalc('sale_amount'); exProfitPaint();
}
$(document).on('click','#exchangeSave',function(){
  const form=$('#exchangeForm')[0];
  const o=formData('#exchangeForm');
  const exType=o.ex_type||'cash_exchange';
  const comp=companyId();
  // ★ همان اعتبارسنجی مشترک پاپ‌آپ/صفحهٔ ویرایش (یک منبع: app.js) — اول فرم، بعد قواعد حساب‌ها
  let _v=exSaveValidate(o);
  if(!_v) _v=exNormalizeAndValidate(o);           // حساب‌ها هم نرمال و هم اعتبارسنجی می‌شوند
  if(_v){ if(_v.kind==='warn') warnPopup(_v.msg); else toast(_v.msg,'error'); return; }
  if(exType==='cash_exchange' && comp){ o.purchase_account=comp; o.sale_account=comp; }
  const fd=new FormData(form);
  Object.keys(o).forEach(function(k){ if(fd.get(k)===null) fd.append(k,o[k]); });
  $.ajax({url:'api/save_exchange.php',method:'POST',data:fd,processData:false,contentType:false,
    success(r){
      toast(T('تبادله ثبت شد'),'success',{nextPage:true});
      $('#exchangeModal').modal('hide');
      const isEdit=!!(+o.id>0);
      setTimeout(function(){
        // ویرایش → همان صفحه بماند (لیست نو می‌شود) | جدید → به فهرست تبادله
        if(isEdit&&location.search.indexOf('page=exchange')>=0) location.href=location.pathname+location.search.replace(/[?&]q=[^&]*/,'').replace(/[?&]$/,'');
        else if(isEdit) location.reload();
        else location.href='?page=exchange';
      },500);
    },
    error(xhr){ let msg=(+o.id>0)?T('ویرایش انجام نشد'):T('خطا'); try{ const j=JSON.parse(xhr.responseText||'{}'); if(j.message) msg=j.message; }catch(e){} toast(msg,'error'); }});
});
// رویدادها
$(document).on('change','#exTypeSel',function(){ exApplyAccountRules(true); exCalc(); });
$(document).on('change','#exSpSel',function(){ exApplyAccountRules(true); exCalc(); });   // با تغییر خرید↔فروش، طرف مقابل جابه‌جا می‌شود نه پاک
$(document).on('change','#exPurchaseCur,#exSaleCur',function(){
  // کاربر ارز را عوض کرد → نرخ + نرخ بازار (D/Rate) + جهت فارمول دوباره از نرخ اسعار
  exRateRefresh=true; exDailyRefresh=true; exFormulaRefresh=true;
  const f=$('#exchangeForm');
  const pc=f.find('#exPurchaseCur').val(), sc=f.find('#exSaleCur').val();
  if(pc&&sc&&pc===sc){ if(exCurWarned!==pc){ exCurWarned=pc; warnPopup(T('هر دو ارز نباید یکسان باشد')); } }
  else exCurWarned='';
  exApplyAccountRules(true); exCalc();
});
$(document).on('change','#exFormula',function(){ exFormulaRefresh=false; exCalc(); });
$(document).on('input','#exPurchaseAmount',function(){ exCalc('sale_amount'); });
$(document).on('input','#exSaleAmount',function(){ exCalc('purchase_amount'); });
$(document).on('input','#exRate',function(){ exRateRefresh=false; exCalc(); });
$(document).on('input','#exDailyRate',function(){
  exDailyRefresh=false; exRateRefresh=false;
  const f=$('#exchangeForm');
  $('#exRateDefault').val(+f.find('#exDailyRate').val()||0);
  exCalc();
});
// حساب عوض شد → دوباره قواعد + بیلانس (همان کاری که صفحهٔ ویرایش انجام می‌دهد)
$(document).on('change','#exBuySel,#exSaleSel',function(){ exApplyAccountRules(true); });
$(document).on('click','#exResetBtn',function(){ exFormReset(); });
$(document).on('shown.bs.modal','#exchangeModal',function(){
  exApplyAccountRules(true);
  if(!$('#exEditId').val()) exCalc(); // بازشدن ویرایش، عمل محاسباتی کاربر نیست
});
$(document).on('hidden.bs.modal','#exchangeModal',function(){
  const f=$('#exchangeForm'); if(f.length&&f.find('#exEditId').val()==='') exFormReset();
});
// اخطار فوری ارز یکسان — همان لحظه انتخاب
let exCurWarned='';
// پرکردن فورم در حالت ویرایش (pages/exchange.php?q=<id> یا کلیک ✎ در لیست)
function exFillFrom(data){
  if(!data) return;
  const f=$('#exchangeForm'); if(!f.length) return;
  const set=function(sel,val){ f.find(sel).val(val===undefined||val===null?'':val); };
  const storedFormula=(data.formula==='divide')?'divide':(data.formula==='multiply'?'multiply':'');
  const storedRate=+data.rate||0;
  const storedDaily=+data.rate_field_default||+data.daily_rate||0;
  const pc=String(data.purchase_currency||''), sc=String(data.sale_currency||'');
  // فارمول انتخاب‌شده کاربر بر جهت جفت ارز/حدس از مبالغ اولویت دارد.
  const formula=storedFormula||exAutoFormula(pc,sc);
  // نرخ: رکورد ذخیره‌شده دست‌نخورده می‌ماند؛ فقط اگر خالی بود از نرخ بازار پر می‌شود
  exFormFlags(false);
  exRateRefresh=(storedRate<=0); exDailyRefresh=(storedDaily<=0); exFormulaRefresh=false;
  set('#exEditId',data.id);
  set('#exTypeSel',data.ex_type||'cash_exchange');
  const _sp=(data.sale_purchase==='sale')?'sale':'purchase'; // buy_sell (قدیمی) = خرید
  set('#exSpSel',_sp);
  set('#exFormula',formula);
  set('#exPurchaseCur',data.purchase_currency);
  set('#exSaleCur',data.sale_currency);
  set('#exPurchaseAmount',data.purchase_amount);
  set('#exSaleAmount',data.sale_amount);
  set('#exRate',storedRate||'');
  set('#exRateDefault',storedDaily||0);
  set('#exSaleDefault',data.sale_amount_default||0);
  set('#exDailyRate',storedDaily||0);
  set('#exCalcInput',data.calculation_input||'sale_amount');
  set('#exProfitStatus',data.profit_status||'neutral');
  f.find('[name=description]').val(data.description||'');
  f.find('[name=date]').val(data.date||S.today).trigger('change'); // change → سینک نمایش تقویم (datepicker)
  f.find('[name=doc]').val('');
  // حساب‌ها: اول قواعد نوع تبادله، بعد مقدار ذخیره‌شده — با نرمال‌سازی که طرف مقابل را حفظ می‌کند
  // (ردیف‌های قدیمی که مشتری روی سمت شرکت ذخیره شده‌اند، مشتری‌شان گم نمی‌شود)
  const _na = exNormAccounts(String(data.ex_type||'cash_exchange'), _sp, data.purchase_account, data.sale_account);
  exApplyAccountRules(false);
  set('#exBuySel',_na[0]); set('#exSaleSel',_na[1]);
  exApplyAccountRules(true);                       // مقدارهای ذخیره‌شده را در لیست نگه دار
  try{ $('#exBuySel,#exSaleSel').trigger('change.select2'); }catch(e){}
  $('#exSaleDefaultView').val(numFmt(+data.sale_amount_default||0));
  $('#exProfitView').val(numFmt(+data.profit_loss||0));
  exBalances(); exProfitPaint(); // مقادیر ذخیره‌شده فقط با عمل کاربر دوباره حساب می‌شوند
}
// این توابع از اسکریپت‌های درون صفحات (کلیک ✎ / ویرایش عمیق) صدا زده می‌شوند
window.exFillFrom = exFillFrom;
window.exFormReset = exFormReset;

$(document).on('click','#chequeSave',function(){
  const o=formData('#chequeForm');
  if(!o.account_id||!o.currency||!o.amount){ toast(T('حساب، واحد و مبلغ ضروری است'),'error'); return; }
  $.post('api/save_cheque.php', o, function(){ toast(T('چک ثبت شد'),'success',{nextPage:true}); $('#chequeModal').modal('hide'); setTimeout(()=>location.reload(),600); }).fail(()=>toast(T('خطا'),'error'));
});
$(document).on('click','#expenseSave',function(){
  const o=formData('#expenseForm');
  if(!o.title||!o.currency1||!o.amount1){ toast(T('نام، واحد و مبلغ ضروری است'),'error'); return; }
  $.post('api/save_expense.php', o, function(){ toast(T('مصرف ثبت شد'),'success',{nextPage:true}); $('#expenseModal').modal('hide'); setTimeout(()=>location.reload(),600); }).fail(()=>toast(T('خطا'),'error'));
});
$(document).on('click','#customerQuickSave',function(){
  const o=formData('#customerQuickForm');
  if(!o.firstname){ toast(T('نام ضروری است'),'error'); return; }
  $.post('api/save_customer.php', o, function(res){ toast(T('مشتری ثبت شد')); $('#customerModal').modal('hide'); if(res&&res.customer){ S.customers.push(res.customer); fillSelects(); } }).fail(function(xhr){
    let msg=T('خطا');
    try{ const j=JSON.parse(xhr.responseText||'{}'); if(j.message) msg=j.message; else if(j.error) msg=msg+': '+j.error; }catch(e){}
    if(xhr.status===403) msg=T('فقط خواندن');
    if(xhr.status===409) warnPopup(msg); else toast(msg,'error');
  });
});
// ---- ثبت سریع مشتری داخل پاپ‌آپ جمع/بنام (بدون بستن مودال، بدون مودال تودرتو) ----
function refreshJournalQuickNext(){
  $.getJSON('api/next_number.php',{t:'customer'},function(r){
    if(r&&r.ok&&r.next){ try{ $('#jqAccountNo').attr('placeholder',r.next); }catch(e){} }
  });
}
$(document).on('click','#journalQuickCustToggle',function(){
  const p=$('#journalQuickCustPanel');
  p.toggle();
  if(p.is(':visible')){ refreshJournalQuickNext(); $('#jqFirstname').trigger('focus'); }
});
$(document).on('click','#journalQuickCustCancel',function(){
  $('#journalQuickCustPanel').hide();
});
$(document).on('click','#journalQuickCustSave',function(){
  const btn=this;
  const o={
    firstname:($('#jqFirstname').val()||'').trim(),
    lastname:($('#jqLastname').val()||'').trim(),
    phone:($('#jqPhone').val()||'').trim(),
    address:($('#jqAddress').val()||'').trim(),
    account_no:($('#jqAccountNo').val()||'').trim(),
    ctype:$('#jqCtype').val()||'general'
  };
  if(!o.firstname){ toast(T('نام ضروری است'),'error'); $('#jqFirstname').trigger('focus'); return; }
  // نمبر تکراری؟ مثل فرم کامل: اخطار + جایگزینی با نمبر آزاد، بدون ثبت
  if(o.account_no!==''){
    const $b0=$(btn); $b0.prop('disabled',true);
    $.getJSON('api/check_duplicate.php',{t:'customer',code:o.account_no},function(r){
      $b0.prop('disabled',false);
      if(r&&r.dup){
        if(r.next) $('#jqAccountNo').val(r.next);
        warnPopup(T('این نمبر قبلاً ثبت شده است')+' ('+o.account_no+')');
        return;
      }
      submitJournalQuickCust(btn,o);
    }).fail(function(){ $b0.prop('disabled',false); submitJournalQuickCust(btn,o); });
    return;
  }
  submitJournalQuickCust(btn,o);
});
function submitJournalQuickCust(btn,o){
  const $b=$(btn); $b.prop('disabled',true);
  $.post('api/save_customer.php', o, function(res){
    $b.prop('disabled',false);
    if(res&&res.customer){
      // ۱) حافظه محلی + همه سلکت‌های حساب (ساختار موجود، بدون اختلال)
      S.customers.push(res.customer);
      try{ fillSelects(); }catch(e){}
      // ۲) انتخاب خودکار مشتری جدید در فیلد «حساب» همین فرم + رفرش بیلانس زنده
      const sel=$('#journalForm [name=account_id]');
      if(sel.length){
        // اگر به هر دلیل در لیست نبود، دستی اضافه کن (دیتای قدیمی/کش)
        if(![...sel[0].options].some(op=>op.value===res.customer.id)){
          const lbl=(res.customer.code||'')+' '+(res.customer.firstname||'')+' '+(res.customer.lastname||'')+(res.customer.ctype?' ['+res.customer.ctype+']':'');
          sel.append(new Option(lbl, res.customer.id));
        }
        sel.val(res.customer.id);
        try{ sel.trigger('change'); }catch(e){}
        try{ sel.trigger('change.select2'); }catch(e){}
      }
      // ۳) تمیزکاری پنل ولی مودال باز می‌ماند تا جمع/بنام ادامه یابد
      $('#jqFirstname').val(''); $('#jqLastname').val(''); $('#jqPhone').val(''); $('#jqAddress').val('');
      $('#jqAccountNo').val(''); $('#jqCtype').val('general');
      try{ $('#jqCtype').trigger('change.select2'); }catch(e){}
      $('#journalQuickCustPanel').hide();
      try{ refreshJournalQuickNext(); }catch(e){}
      toast(T('مشتری ثبت شد')+' ('+(res.customer.code||'')+')');
    } else { toast(T('خطا'),'error'); }
  }).fail(function(xhr){
    $b.prop('disabled',false);
    let msg=T('خطا'), next=null;
    try{ const j=JSON.parse(xhr.responseText||'{}'); if(j.message) msg=j.message; else if(j.error) msg=msg+': '+j.error; const m=String(j.message||'').match(/(\d+)\s*$/); if(m) next=m[1]; }catch(e){}
    if(xhr.status===403) msg=T('فقط خواندن');
    if(xhr.status===409){ if(next) $('#jqAccountNo').val(next); warnPopup(msg); return; }
    toast(msg,'error');
  });
}
// فرم ثبت مشتری کامل: کود تکراری => پاپ‌آپ مینیمال + جایگزینی با نمبر آزاد
$(document).on('submit','form[action="api/save_customer_full.php"]',function(e){
  const f=this;
  const codeEl=f.querySelector('[name=account_no]');
  const code=codeEl?codeEl.value.trim():'';
  const idEl=f.querySelector('[name=id]');
  const except=idEl?idEl.value:'';
  if(!code) return; // خالی: سرور خودش نمبر مسلسل می‌دهد
  e.preventDefault();
  $.getJSON('api/check_duplicate.php',{t:'customer',code:code,except:except},function(r){
    if(r&&r.dup){
      if(codeEl&&r.next) codeEl.value=r.next;
      warnPopup(T('این نمبر قبلاً ثبت شده است')+' ('+code+')');
      return;
    }
    f.submit();
  }).fail(function(){ f.submit(); });
});

// ---------- تبادله/ساده: نمایش یا پنهان‌کردن بلوک «مبلغ تبادله شده برای اجرا نمودن» ----------
//  ساده  => بلوک تبادله پنهان می‌شود و بلوک مبلغ ارسالی تمام‌عرض می‌شود (مثل mastersoft)
//  تبادله => بلوک تبادله (ارز/مبلغ/نرخ/فارمول) دوباره در همان فرم ظاهر می‌شود
function hawalaMode(f){ return f.find('select[name=hawala_is_rate]').val()||'simple'; }
function hawalaEditId(f){
  const id=f.attr('id')||'';
  if(id==='recForm') return $('#recEditId').val()||'';
  if(id==='sentForm') return $('#sentEditId').val()||'';
  return '';
}
function hawalaRateMode(form, skipMirror){
  const f=(form instanceof $)?form:$(form);
  if(!f.length) return;
  const ex=(hawalaMode(f)==='exchange');
  f.find('.hawala-ex-col').toggleClass('d-none',!ex);      // کل بلوک مبلغ تبادله شده
  f.find('.ex-only').toggleClass('d-none',!ex);            // نرخ + فارمول
  f.find('.hawala-simple-col').toggleClass('col-md-12',!ex).toggleClass('col-md-6',ex);
  if(!ex && !skipMirror) hawalaMirrorSimple(f);
}
// در حالت «ساده» مبلغ دریافتی = مبلغ ارسالی (همان قاعده mastersoft)
// ★ فقط وقتی مقدار واقعاً فرق دارد نوشته/تریگر می‌شود تا حلقه بی‌نهایت change رخ ندهد
function hawalaMirrorSimple(f){
  if(hawalaFillGuard>0) return;   // پرکردن برنامه‌ای (باز شدن ویرایش): مقادیر ذخیره‌شده دست‌کاری نمی‌شود
  const cur=f.find('[name=send_currency]').val()||'';
  const rc=f.find('[name=rec_currency]');
  if(rc.val()!==cur) rc.val(cur).trigger('change.select2');
  const sv=f.find('[name=send_amount]').val()||'';
  const ra=f.find('[name=rec_amount]');
  if(ra.val()!==sv) ra.val(sv);
}
// ★ منطق «هر طرف که تایپ شد همان مبنا است» — مثل تبادله (فقط حالت تبادله؛ ساده همان آینه است)
//   f.data('hlast') = آخرین طرف تایپ‌شده ('send' | 'rec')؛ پیش‌فرض 'send'
function hawalaLastSide(f, set){
  if(set!==undefined) f.data('hlast', set);
  const v=f.data('hlast');
  return (v==='rec'||v==='send') ? v : 'send';
}
function hawalaCompute(f){
  f=(f instanceof $)?f:$(f);
  if(!f.length||!f.find('select[name=hawala_is_rate]').length) return;
  if(hawalaFillGuard>0) return;   // پرکردن برنامه‌ای — ولی تایپ کاربر در حالت ویرایش محاسبه می‌شود
  if(hawalaMode(f)!=='exchange'){ hawalaMirrorSimple(f); return; }
  const r=+f.find('[name=rate]').val()||0; if(!r) return;
  const mult=(f.find('[name=formula]').val()||'multiply')!=='divide';
  if(hawalaLastSide(f)==='rec'){                    // ورودی: دریافتی → ارسالی معکوس
    const a=+f.find('[name=rec_amount]').val()||0; if(!a) return;
    f.find('[name=send_amount]').val((mult ? (a/r) : (a*r)).toFixed(2));
  } else {                                          // ورودی: ارسالی → دریافتی
    const s=+f.find('[name=send_amount]').val()||0; if(!s) return;
    f.find('[name=rec_amount]').val((mult ? (s*r) : (s/r)).toFixed(2));
  }
}
// ★ نرخ اول‌بار از سیستم (نرخ بازار جفت ارز + جهت درست فارمول)؛ دستی عوض شد دیگر دست‌کاری نمی‌شود
//   force=true (جفت ارز عوض شد) → همیشه تازه‌سازی، چون نرخ/فارمول قبلی مال جفت قبلی بود
//   force=false (تغییر حالت ساده/تبادله) → فقط اگر نرخ خالی است
function hawalaMaybeAutofill(f, force){
  f=(f instanceof $)?f:$(f);
  if(!f.length||!f.find('select[name=hawala_is_rate]').length) return;
  if(hawalaFillGuard>0||hawalaMode(f)!=='exchange') return;
  const sc=f.find('[name=send_currency]').val()||'', rc=f.find('[name=rec_currency]').val()||'';
  if(!(sc&&rc&&sc!==rc)) return;
  if(!force && String(f.find('[name=rate]').val()||'').trim()!=='') return;   // دستی پر شده — دست نزن
  const m=(typeof exMarketRate==='function') ? exMarketRate(sc,rc) : 0;
  if(m>0){ f.find('[name=rate]').val(m); f.find('[name=formula]').val(exAutoFormula(sc,rc)); }
  else if(force){ f.find('[name=rate]').val(''); }   // جفت جدید نرخ بازاری ندارد — کهنه نماند، کاربر دستی می‌زند
}
function hawalaDash(){ return '<span class="text-muted">—</span>'; }
function escAttr(v){ return String(v==null?'':v).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
// تغییر دستی نمبرحواله داخل جدول ثبت: مدل + بررسی تکراری + نمبر بعدی فرم
$(document).on('change','.stg-num',function(){
  const k=$(this).data('k')==='rec' ? 'rec' : 'sent';
  const i=+$(this).data('row'); const list=hawalaStage(k);
  if(!list[i]) return;
  const v=String($(this).val()||'').trim();
  list[i].hawala_num=v;
  const af=hawalaAgentField(k), agent=String(list[i][af]||'');
  if(v!==''){
    const inStage=list.some((x,j)=>j!==i && String(x.hawala_num||'').trim()===v && String(x[af]||'')===agent);
    if(inStage){ warnPopup(T('این نمبر قبلاً ثبت شده است')+' ('+v+')'); }
    else{
      const p = k==='rec' ? {t:'rec',num:v,from:agent} : {t:'sent',num:v,to:agent};
      $.getJSON('api/check_duplicate.php',p,function(r){ if(r&&r.dup) warnPopup(T('این نمبر قبلاً ثبت شده است')+' ('+v+')'); });
    }
    if(!$(hawalaEditSel(k)).val()){
      $(hawalaFormSel(k)+' [name=hawala_num]').val(hawalaBumpLabel(v));
    }
  }
  syncHawalaNumber(k);
});
function hawalaTypeBadge(mode){
  return mode==='exchange'
    ? '<span class="badge bg-info text-dark">'+T('تبادله')+'</span>'
    : '<span class="badge bg-secondary">'+T('ساده')+'</span>';
}
function hawalaTotals(list,amtKey,curKey){
  const m={};
  list.forEach(function(r){ const c=String(r[curKey]||'').trim(); const a=Number(r[amtKey]); if(!c||!a) return; m[c]=(m[c]||0)+a; });
  const keys=Object.keys(m);
  return keys.length? keys.map(function(c){ return numFmt(m[c])+' '+curName(c); }).join(' + ') : '—';
}
function hawalaMoney(v,cur){
  if(v===''||v===null||v===undefined) return hawalaDash();
  const n=Number(v); if(isNaN(n)) return hawalaDash();
  return numFmt(n)+(cur?(' '+curName(cur)):'');
}
$(document).on('change','select[name=hawala_is_rate]',function(){ const f=$(this).closest('form'); f.removeData('hlast'); hawalaRateMode(f); hawalaMaybeAutofill(f); hawalaCompute(f); });
$(document).on('change','[name=send_currency],[name=rec_currency]',function(){
  const f=$(this).closest('form');
  if(!f.find('select[name=hawala_is_rate]').length) return;
  if(hawalaMode(f)!=='exchange'){ hawalaMirrorSimple(f); return; }
  hawalaMaybeAutofill(f, true); hawalaCompute(f);   // جفت جدید → نرخ+فارمول همیشه تازه‌سازی شود
});
$(document).on('change','[name=formula]',function(){
  const f=$(this).closest('form');
  if(!f.find('select[name=hawala_is_rate]').length) return;
  hawalaCompute(f);
});
$(document).on('input','input[name=send_amount]',function(){
  const f=$(this).closest('form');
  if(!f.find('select[name=hawala_is_rate]').length) return;
  if(hawalaMode(f)!=='exchange'){ hawalaMirrorSimple(f); return; }
  hawalaLastSide(f,'send'); hawalaCompute(f);
});
$(document).on('input','input[name=rec_amount]',function(){
  const f=$(this).closest('form');
  if(!f.find('select[name=hawala_is_rate]').length||hawalaMode(f)!=='exchange') return;
  hawalaLastSide(f,'rec'); hawalaCompute(f);
});
$(document).on('input','input[name=rate]',function(){
  const f=$(this).closest('form');
  if(!f.find('select[name=hawala_is_rate]').length) return;
  if(hawalaMode(f)!=='exchange'){ hawalaMirrorSimple(f); return; }
  hawalaCompute(f);   // نرخ عوض شد → طرف غیرمبنا دوباره حساب می‌شود (نرخ دستی بازنویسی نمی‌شود)
});

// live balances (موجودی حساب بنام/جمع)
function numFmt(n){ return Number(n||0).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}); }
function loadBal(id, cur, dSel, cSel){
  if(!id||!cur){ $(dSel).text('—'); $(cSel).text('—'); return; }
  $.getJSON('api/account_balance.php',{id:id,currency:cur},function(r){
    $(dSel).text(numFmt(r.debit)); $(cSel).text(numFmt(r.credit));
  });
}
$(document).on('change','#journalForm [name=account_id], #journalForm [name=currency]',function(){
  loadBal($('#journalForm [name=account_id]').val(), $('#journalForm [name=currency]').val(), '#jDebitBal', '#jCreditBal');
});
$(document).on('change','#transForm [name=from_account], #transForm [name=to_account], #transForm [name=currency]',function(){
  const cur=$('#transForm [name=currency]').val();
  const from=$('#transForm [name=from_account]').val();
  if(from&&cur){ $.getJSON('api/account_balance.php',{id:from,currency:cur},function(r){ $('#tFromBal').text(numFmt(r.debit)); }); }
  else $('#tFromBal').text('—');
  const to=$('#transForm [name=to_account]').val();
  if(to&&cur){ $.getJSON('api/account_balance.php',{id:to,currency:cur},function(r){ $('#tToBal').text(numFmt(r.credit)); }); }
  else $('#tToBal').text('—');
});
// sidebar submenu
$(document).on('click','.sidebar .sub > a',function(e){ e.preventDefault(); $(this).parent().toggleClass('open'); });
$(document).on('click','#sidebarToggle',function(){ $('#sidebar').toggleClass('show'); });

// ---- DataTables: single init, everywhere (fixes "Cannot reinitialise") ----
window.DTOPTS = {pageLength:25, order:[], deferRender:true, language:{url:'assets/vendor/i18n/'+(APP_LANG==='en'?'en-GB':'fa')+'.json'}};
window.listTable = function(sel){ return $(sel).DataTable($.extend({retrieve:true}, window.DTOPTS)); };
// ---- Set Columns (تنظیم ستون‌ها) — بدون حلقه، بدون polling، ماندگار ----
// نکته مهم: قبلاً apply() خودش draw() می‌زد و هندلر draw.dt هم apply() را صدا می‌زد
//           → حلقهٔ بی‌پایان و هنگ شدن صفحه. اینجا با «نگهبان بازگشتی» و کش امضا حل شده.
window.initColToggle = function(tableSel, panelId, btnId){
  const panel = panelId ? document.getElementById(panelId) : null;
  if (!panel || !tableSel) return null;
  if (panel.__colsCtl) return panel.__colsCtl;                       // یک‌بار سیم‌کشی (idempotent)
  const boxes = Array.prototype.slice.call(panel.querySelectorAll('[data-col]'));
  if (!boxes.length) return null;
  panel.dataset.colsReady = '1';

  const colsVersion = document.querySelector(tableSel)?.dataset.colsVersion || '';
  const key = 'sarafi.cols.' + tableSel + (colsVersion ? '.v'+colsVersion : '');
  let busy  = false;        // ★ رفع هنگ: draw.dt → apply → draw → draw.dt
  let last  = '';           // امضای آخرین حالت اعمال‌شده (کار تکراری صفر)
  let painted = '';         // 'dt' | 'dom' | '' — مسیر فعلی اعمال

  function dtApi(){
    try { return ($.fn.DataTable && $.fn.DataTable.isDataTable(tableSel)) ? $(tableSel).DataTable({retrieve:true}) : null; } catch(e){ return null; }
  }
  function state(){ const s = {}; boxes.forEach(function(cb){ s[+cb.dataset.col] = cb.checked; }); return s; }
  // مسیر بدون DataTables: پاک‌کردن استایل‌های درون‌خطی همان ستون‌ها
  function clearInline(tbl, s){
    const rows = tbl.rows;
    for (let r = 0; r < rows.length; r++) { const cells = rows[r].cells;
      for (const k in s) { const c = cells[+k]; if (c && c.style.display) c.style.display = ''; }
    }
  }
  // مسیر بدون DataTables: مخفی/نمایش با دسترسی بومی rows/cells (سریع‌تر از querySelectorAll)
  function paintDom(tbl, s){
    const rows = tbl.rows;
    for (let r = 0; r < rows.length; r++) { const cells = rows[r].cells;
      for (const k in s) { const c = cells[+k]; if (c) c.style.display = s[k] ? '' : 'none'; }
    }
  }
  function apply(save){
    if (busy) return;                                  // ★ از بازگشت بی‌پایان جلوگیری می‌کند
    busy = true;
    try {
      const s   = state();
      const sig = JSON.stringify(s);
      const a   = dtApi();
      const mode = a ? 'dt' : 'dom';
      if (sig === last && mode === painted) return;     // تغییری نیست → صفر کار (کارایی)
      const tbl = document.querySelector(tableSel);
      if (a) {
        const n = a.columns().count();
        Object.keys(s).forEach(function(k){
          const i = +k;
          if (i < n) { try { a.column(i).visible(!!s[k], false); } catch(e){} }
        });
        if (painted === 'dom' && tbl) clearInline(tbl, s);   // پاک‌کردن آثار مسیر DOM
        try { a.columns.adjust(); } catch(e){}
        try { a.draw(false); } catch(e){}                    // busy=true → هندلر draw.dt فوراً برمی‌گردد
      } else if (tbl) {
        paintDom(tbl, s);
      }
      painted = mode; last = sig;
      if (save !== false) { try { localStorage.setItem(key, JSON.stringify(s)); } catch(e){} }
    } finally { busy = false; }
  }
  function loadPrefs(){
    let s = null;
    try { s = JSON.parse(localStorage.getItem(key) || 'null'); } catch(e){}
    if (!s || typeof s !== 'object') return;
    boxes.forEach(function(cb){ const i = +cb.dataset.col; if (i in s) cb.checked = !!s[i]; });
  }
  function toggle(ev){
    if (ev) ev.preventDefault();
    const open = (panel.style.display === 'none' || !panel.style.display);
    panel.style.display = open ? 'block' : 'none';
    if (open) { try { panel.scrollIntoView({block:'nearest'}); } catch(e){} }
  }

  // دکمه‌های پنل: همه / پیش‌فرض / بستن
  panel.addEventListener('click', function(ev){
    const b = ev.target && ev.target.closest ? ev.target.closest('[data-cols-action]') : null;
    if (!b) return;
    ev.preventDefault(); ev.stopPropagation();
    const act = b.getAttribute('data-cols-action');
    if (act === 'close') { panel.style.display = 'none'; return; }
    boxes.forEach(function(cb){ cb.checked = true; });
    apply(act !== 'reset');
    if (act === 'reset') { try { localStorage.removeItem(key); } catch(e){} }
  });
  // تغییر چک‌باکس‌ها — یک listener (delegation) روی خود پنل
  panel.addEventListener('change', function(ev){
    if (ev.target && ev.target.closest && ev.target.closest('[data-col]')) apply();
  });
  // دکمهٔ «تنظیم ستون‌ها»
  const btn = btnId ? document.getElementById(btnId) : null;
  if (btn && !btn.__colsBound) { btn.__colsBound = true; btn.addEventListener('click', toggle); }
  // همگام‌سازی با DataTables — یک‌بار (init یا اولین draw). بعد از آن مسیر داغ «صفر کار» است:
  // خود DataTables حالت مخفی ستون‌ها را در رسم‌های بعدی نگه می‌دارد، پس جستجو/مرتب‌سازی/صفحه‌بندی
  // هیچ سرباری از این پنل نمی‌گیرند (فقط یک مقایسهٔ بولین، بدون خواندن DOM/state).
  let synced = false;
  function onDTEvent(){
    if (synced) return;                       // ★ مسیر داغ: هزینهٔ ناچیز، بدون کار
    if (!dtApi()) return;                     // هنوز DataTables ساخته نشده
    synced = true;
    painted = ''; last = '';                  // حالت قبلی (DOM) بی‌اعتبار شود → یک‌بار همگام‌سازی
    apply(false);
  }
  try { $(tableSel).on('init.dt draw.dt', onDTEvent); } catch(e){}
  // همگام‌سازی دستی (یک‌بار، از ready بخش app.js فراخوانی می‌شود)
  function sync(){ synced = true; painted = ''; last = ''; apply(false); }
  // اعمال حالت ذخیره‌شده (یک‌بار)
  loadPrefs();
  apply(false);
  panel.__colsCtl = { apply: apply, state: state, toggle: toggle, sync: sync };
  return panel.__colsCtl;
};

// ---- Balance popup: overlay مستقل (بدون Bootstrap) ----
function cleanStrayBackdrops(){
  try{
    if(document.querySelector('.modal.show')) return; // مودال Bootstrap باز است — دست نزن
    document.querySelectorAll('.modal-backdrop').forEach(function(b){ b.remove(); });
    document.body.classList.remove('modal-open');
  }catch(e){}
}
function showBalanceModalEl(){
  var el = document.getElementById('balanceModal');
  if(!el) { toast(T('یافت نشد'),'error'); return false; }
  cleanStrayBackdrops();
  el.classList.add('open');
  try{ el.style.setProperty('display','flex','important'); }catch(e){ el.style.display='flex'; }
  document.body.style.overflow='hidden';
  return true;
}
window.closeBalanceModal = window.closeBalanceModal || function(){
  var el=document.getElementById('balanceModal');
  if(!el) return;
  el.classList.remove('open');
  try{ el.style.setProperty('display','none','important'); }catch(e){ el.style.display='none'; }
  try{ if(!document.querySelector('.modal.show')) document.body.style.overflow=''; }catch(e){ document.body.style.overflow=''; }
  cleanStrayBackdrops();
};
window.openBalanceModal = function(id){
  if(!id){ toast(T('یافت نشد'),'error'); return; }
  // ۱) فوراً پاپ‌آپ را با حالت loading نشان بده تا کاربر حس نکند چیزی نشد
  var dispName = id;
  try{ dispName = accName(id); }catch(e){}
  $('#balCustName').text(dispName||id);
  $('#balRows').html('<tr><td colspan="5" class="text-center text-muted py-3">در حال بارگذاری بیلانس...</td></tr>');
  $('#balanceModal').data('cid',id);
  try{ document.getElementById('balanceModal').setAttribute('data-cid',id); }catch(e){}
  showBalanceModalEl();
  // ۲) بعد بیلانس تازه را بگیر و داخل همان پاپ‌آپ پر کن
  $.getJSON('api/account_balance.php',{id:id})
  .done(function(r){
    if(!r||!r.ok){ $('#balRows').html('<tr><td colspan="5" class="text-center text-danger py-3">'+T('خطا در جستجو')+'</td></tr>'); return; }
    var dispName2 = r.label || $('#balCustName').text();
    $('#balCustName').text(dispName2);
    const tb=$('#balRows'); tb.empty();
    (r.rows||[]).forEach(function(row){
      tb.append(`<tr class="bal-row" data-cur="${row.code}"><td><span class="cur-pill">${row.name}</span></td><td class="${row.net<0?'red':'green'} fw-bold">${numFmt(row.net)}</td><td>${row.rate}</td><td class="fw-bold">${numFmt(row.usd)}</td><td><button type="button" class="bal-stmt" data-cur="${row.code}" title="استیتمنت">👁</button></td></tr>`);
    });
    if(typeof r.total_usd !== 'undefined'){
      tb.append(`<tr class="bal-row bal-total" data-cur=""><td>${T('کل موجودی دالر')}</td><td class="${r.total_usd<0?'red':'green'} fw-bold">${numFmt(r.total_usd)}</td><td></td><td></td><td><button type="button" class="bal-stmt" data-cur="" title="استیتمنت کامل">👁</button></td></tr>`);
    }
    // overlay مستقل همیشه باز می‌ماند؛ نیازی به بازکردن دوباره نیست
  })
  .fail(function(xhr){
    let msg=T('خطا در جستجو');
    try{ const j=JSON.parse(xhr.responseText||'{}'); if(j.error) msg=msg+': '+j.error; }catch(e){}
    if(xhr.status===401||xhr.status===403) msg=T('فقط خواندن');
    $('#balRows').html('<tr><td colspan="5" class="text-center text-danger py-3">'+msg+'</td></tr>');
    toast(msg,'error');
  });
};
function accNameFn(id){ try{ return accName(id); }catch(e){ return id; } }
function openCustomerStatement(id, cur){
  let url='?page=reports&customer='+encodeURIComponent(id);
  if(cur) url+='&currency='+encodeURIComponent(cur);
  window.open(url,'_blank');
}
$(document).on('click','.bal-stmt',function(e){
  e.preventDefault(); e.stopPropagation();
  const modal=$('#balanceModal');
  const id=modal.data('cid') || modal.attr('data-cid') || '';
  const cur=$(this).data('cur') ?? $(this).attr('data-cur') ?? '';
  if(!id) return;
  openCustomerStatement(id, cur);
});
$(document).on('click','.bal-btn',function(e){ e.preventDefault(); openBalanceModal($(this).data('id')); });
// ---- چاپ جدولی با سربرگ صرافی (فقط جدول مربوطه + سربرگ تنظیمات) ----
function lhEscape(s){ return String(s==null?'':s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function letterheadHTML(){
  const lh=((window.APP||{}).letterhead)||{};
  let inner='';
  if(lh.img) inner+='<img src="'+lhEscape(lh.img)+'" style="max-width:100%;height:'+((+lh.height)||90)+'px;object-fit:contain" alt="">';
  if(lh.title) inner+='<h2>'+lhEscape(lh.title)+'</h2>';
  if(lh.sub) inner+='<p>'+lhEscape(lh.sub)+'</p>';
  return inner?'<div class="lh">'+inner+'</div>':'';
}
function printDoc(printTitle, headHTML, bodyHTML){
  const css='body{font-family:Tahoma,Arial;margin:18px;color:#111}.lh{text-align:center;border-bottom:3px double #333;padding-bottom:8px;margin-bottom:10px}.lh h2{margin:6px 0 2px;font-size:20px}.lh p{margin:0;color:#555;font-size:12px}.meta{display:flex;justify-content:space-between;font-size:12px;margin:8px 0;font-weight:bold}table{width:100%;border-collapse:collapse;font-size:12px}th,td{border:1px solid #555;padding:5px 6px;text-align:center}thead th{background:#f0f0f0}.sign{display:flex;justify-content:space-between;margin-top:44px;font-size:13px}';
  const w=window.open('','_blank');
  w.document.write('<html dir="rtl"><head><meta charset="utf-8"><title>'+lhEscape(printTitle||'print')+'</title><style>'+css+'</style></head><body>'
    +letterheadHTML()
    +'<div class="meta"><span>'+lhEscape(printTitle||'')+'</span><span>'+new Date().toLocaleDateString()+'</span></div>'
    +headHTML+bodyHTML
    +'<div class="sign"><span>امضا: ....................</span><span>مهر: ....................</span></div>'
    +'<scr'+'ipt>window.focus();window.print()</scr'+'ipt></body></html>');
  w.document.close();
}
window.sarafiPrint = function(tableSel, printTitle){
  let tbl = tableSel ? document.querySelector(tableSel) : null;
  if(!tbl){
    const btn = document.activeElement;
    const card = btn && btn.closest ? btn.closest('.list-card,.card') : null;
    tbl = (card && card.querySelector('table')) || document.querySelector('main table');
  }
  if(!tbl){ toast(T('جدولی برای چاپ یافت نشد'),'error'); return; }
  const clone = tbl.cloneNode(true);
  clone.querySelectorAll('.no-print').forEach(function(el){ el.remove(); });
  clone.querySelectorAll('input[type=checkbox],input[type=color]').forEach(function(el){ el.remove(); });
  const thead = clone.querySelector('thead') ? '<table><thead>'+clone.querySelector('thead').innerHTML+'</thead>' : '<table>';
  const tbody = clone.querySelector('tbody') ? '<tbody>'+clone.querySelector('tbody').innerHTML+'</tbody></table>' : '</table>';
  printDoc(printTitle||document.title, '', thead+tbody);
};
$(document).on('click','[data-sarafi-print]',function(e){
  e.preventDefault();
  window.sarafiPrint($(this).attr('data-print-table')||'', $(this).attr('data-print-title')||document.title);
});
window.printBalance = function(){
  const name=$('#balCustName').text();
  // ستون پنجم (دکمه استیتمنت) در چاپ نمی‌آید — فقط ۴ ستون اصلی
  let rows=''; document.querySelectorAll('#balRows tr').forEach(function(tr){
    const tds=tr.querySelectorAll('td'); let html='';
    for(let i=0;i<tds.length && i<4;i++){ html+='<td>'+tds[i].innerHTML.replace(/<button[^>]*>|<\/button>/g,'')+'</td>'; }
    if(html) rows+='<tr>'+html+'</tr>';
  });
  printDoc(T('بلانس حساب: ')+name, '', '<table><thead><tr><th>'+T('کرنسی')+'</th><th>'+T('بلانس')+'</th><th>'+T('نرخ')+'</th><th>'+T('تبادله بلانس')+'</th></tr></thead><tbody>'+rows+'</tbody></table>');
};
// ---- cute minimal confirm popup (replaces browser confirm) ----
// میان‌بُر ذخیرهٔ سریع: F2 یا Ctrl+S ⇒ ثبتِ مودالِ باز، در غیر آن دکمهٔ ثبت نمایانِ صفحه
$(document).on('keydown', function(e){
  const isSaveKey = (e.key === 'F2') || ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S'));
  if (!isSaveKey) return;
  let $btn = $();
  const $modal = $('.modal.show').last();
  if ($modal.length) $btn = $modal.find('.btn-submit-all:visible').first();
  if (!$btn.length && $modal.length) $btn = $modal.find('#journalSave:visible, #transSave:visible, #sentSave:visible, #recSave:visible, #exchangeSave:visible, #chequeSave:visible, #expenseSave:visible, #customerQuickSave:visible').first();
  if (!$btn.length) $btn = $('.btn-submit-all:visible').first();
  if (!$btn.length || $btn.prop('disabled')) return;
  e.preventDefault();
  $btn.trigger('click');
});
$(document).on('click','[data-confirm]',function(e){
  e.preventDefault();
  e.stopPropagation();
  const el=this;
  const msg=$(el).attr('data-confirm')||'?';
  Swal.fire({
    title:msg, icon:'warning', showCancelButton:true,
    confirmButtonText:T('بله'), cancelButtonText:T('لغو'),
    confirmButtonColor:'#e11d48', cancelButtonColor:'#e5e7eb',
    reverseButtons:true, focusCancel:true,
    customClass:{popup:'swal-min',confirmButton:'swal-btn-ok',cancelButton:'swal-btn-no'}
  }).then(function(r){
    if(!r.isConfirmed) return;
    if(el.tagName==='BUTTON'&&el.type==='submit'){
      const f=$(el).closest('form')[0];
      if(f){
        if(el.name){ const h=document.createElement('input'); h.type='hidden'; h.name=el.name; h.value=(el.value||'1'); f.appendChild(h); }
        f.submit();
      }
    } else if(el.href){ window.location.href=el.href; }
  });
});

// datatables
$(function(){
  fillSelects();
  searchableAll();
  // re-apply when any modal opens (keeps search working after DOM updates)
  $(document).on('shown.bs.modal','.modal',function(){ $(this).find('select').each(function(){ searchable(this); }); });
  // viewer = read-only: disable all save/add buttons
  if((S.role||'')==='viewer'){
    ['#journalAdd','#journalSave','#transAdd','#transSave','#sentAdd','#sentSave','#recAdd','#recSave','#exchangeSave','#chequeSave','#expenseSave','#customerQuickSave','#journalQuickCustSave','#journalQuickCustToggle'].forEach(s=>$(s).prop('disabled',true).attr('title',T('فقط خواندن')));
  }
  try{ $('.datatable').each(function(){ if(!$.fn.DataTable.isDataTable(this)) $(this).DataTable(window.DTOPTS); }); }catch(e){}
  // پنل «تنظیم ستون‌ها»: تخلیهٔ صف + اتصال خودکار (مستقل از ترتیب بار شدن اسکریپت‌ها) — یک‌بار، هزینهٔ ناچیز
  try{
    (window.__colsQueue||[]).forEach(function(a){ window.initColToggle(a[0],a[1],a[2]); });
    window.__colsQueue=[];
    document.querySelectorAll('.cols-panel').forEach(function(p){
      if(p.dataset.colsReady){                       // از قبل سیم‌کشی شده → یک‌بار همگام‌سازی با DataTables
        try{ if(p.__colsCtl && p.__colsCtl.sync) p.__colsCtl.sync(); }catch(e){}
        return;
      }
      var card=p.closest('.list-card, .filter-card, .card')||document;
      var tbl=card.querySelector('table.datatable')||card.querySelector('table[id]')||card.querySelector('table');
      if(!tbl||!tbl.id) return;
      var b=card.querySelector('.btn-cols[id]');
      window.initColToggle('#'+tbl.id, p.id, b?b.id:'');
    });
  }catch(e){}
  // quick search → لیست مشتریان → پاپاپ بلانس (بدون Select2)
  // رفتار: با کلیک/باز شدن دراپ‌داون بدون تایپ هم لیست نمایش داده شود، با تایپ فیلتر شود
  let custSearchTimer=null;
  function fetchCustSearch(q){
    $.getJSON('api/customers_search.php',{q:q||''})
      .done(function(d){ renderCustResults((d&&d.results)||[], d||{}); })
      .fail(function(){ $('#custSearchResults').html('<div class="list-group-item">'+T('خطا در جستجو')+'</div>'); });
  }
  // هایلایت کیبوردی نتایج جستجو (↑ ↓ Enter Esc)
  let custSearchActive=-1;
  function renderCustResults(list, meta){
    const box=$('#custSearchResults'); box.empty();
    custSearchActive=-1;
    meta=meta||{};
    if(!list.length){ box.append('<div class="list-group-item">'+T('یافت نشد')+'</div>'); return; }
    // همهٔ مشتریان موجود نمایش داده می‌شوند (سقف قبلیِ ۲۰ برداشته شد)
    list.forEach(function(r){
      // .text() برای فرار خودکار کاراکترهای خاص + بایند مستقیم کلیک (بدون اتکا به delegation)
      const b=$('<button type="button" class="list-group-item list-group-item-action cust-search-item"></button>').attr('data-id',r.id).text(r.text);
      b.on('click',function(ev){ ev.preventDefault(); ev.stopPropagation(); custPick(r.id); });
      box.append(b);
    });
    // شمارندهٔ مشتریان (غیرقابل کلیک) تا معلوم باشد چند نفر در لیست است
    const total=Number(meta.total||list.length), shown=Number(meta.shown||list.length);
    let cnt=T('نمایش')+' '+shown.toLocaleString('en-US')+' / '+total.toLocaleString('en-US')+' '+T('مشتری');
    if(meta.truncated) cnt+=' — '+T('برای دیدن بقیه تایپ کنید');
    box.prepend($('<div class="cust-search-count small px-2 py-1"></div>').text(cnt));
    // آیتم اول از قبل هایلایت تا با Enter مستقیم باز شود
    custSearchActive=0; markCustActive();
  }
  // انتخاب نهایی مشتری: یک مسیر واحد برای موس و کیبورد
  function custPick(id){
    if(!id) return;
    try{ if(typeof window.selectCustSearch==='function'){ window.selectCustSearch(id); return; } }catch(e){}
    try{ if(typeof window.openBalanceModal==='function'){ window.openBalanceModal(id); return; } }catch(e){}
    toast(T('خطا'),'error');
  }
  function markCustActive(){
    const items=$('#custSearchResults .cust-search-item');
    items.removeClass('active');
    if(custSearchActive>=0 && custSearchActive<items.length){
      const el=items.eq(custSearchActive).addClass('active').get(0);
      try{ if(el) el.scrollIntoView({block:'nearest'}); }catch(e){}
    }
  }
  $(document).on('keydown','#custSearchInput',function(e){
    const items=$('#custSearchResults .cust-search-item');
    if(!items.length) return;
    if(e.key==='ArrowDown'){ e.preventDefault(); custSearchActive=(custSearchActive+1)%items.length; markCustActive(); }
    else if(e.key==='ArrowUp'){ e.preventDefault(); custSearchActive=(custSearchActive-1+items.length)%items.length; markCustActive(); }
    else if(e.key==='Enter'){
      e.preventDefault(); e.stopPropagation();
      const btn=items.get(custSearchActive>=0?custSearchActive:0);
      if(btn) custPick(btn.getAttribute('data-id')); // مستقیم، بدون اتکا به شبیه‌سازی کلیک
    }
    else if(e.key==='Escape'){ custSearchActive=-1; $('#custSearchResults').empty(); }
  });
  $(document).on('mouseenter','.cust-search-item',function(){
    custSearchActive=$('#custSearchResults .cust-search-item').index(this);
    markCustActive();
  });
  $(document).on('input','#custSearchInput',function(){
    const q=$(this).val();
    clearTimeout(custSearchTimer);
    custSearchTimer=setTimeout(function(){
      fetchCustSearch(q);
    },250);
  });
  // نمایش لیست با کلیک، بدون نیاز به تایپ
  $(document).on('shown.bs.dropdown','#custSearchWrap',function(){
    $('#custSearchInput').trigger('focus');
    // هر بار باز شدن → لیست تازه (شامل مشتریان تازه ثبت‌شده)
    fetchCustSearch($('#custSearchInput').val()||'');
  });
  $(document).on('focus','#custSearchInput',function(){
    if(!$('#custSearchResults').children().length){
      fetchCustSearch($(this).val()||'');
    }
  });
  $(document).on('click','#custSearchWrap .cust-search-btn',function(){
    setTimeout(function(){
      if(!$('#custSearchResults').children().length){
        fetchCustSearch($('#custSearchInput').val()||'');
      }
    },50);
  });
  // NOTE: کلیک جستجو فقط توسط اسکریپت مستقل footer (vanilla) مدیریت می‌شود تا دوبار باز نشود.
  // بستن overlay مستقل بیلانس
  $(document).on('click','#balanceModal .popup-close',function(){
    try{ if(typeof window.closeBalanceModal==='function') window.closeBalanceModal(); }catch(e){}
  });
});
})(jQuery);
