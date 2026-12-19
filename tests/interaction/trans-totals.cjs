// «Totals» داخل جدول معاملات — دقیقاً مثل سیستم مرجع mastersoft (عکس دومِ گفتگو):
//   ۱) ردیف Totals بلافاصله زیرِ همان ردیفِ دیتا (نه یک بخش جداگانه در پایان)
//   ۲) سمت بنام = مبلغ+کمیشن برد | سمت جمع = مبلغ+کمیشن رسید  (15,000+200→15,200 | 15,000+500→15,500)
//   ۳) نوار پایانی فقط دو عدد: توتل بنام / توتل جمع (مجموع همهٔ ردیف‌ها)
const {JSDOM}=require('jsdom'),fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
let n=0;const ck=(v,m)=>{assert.ok(v,m);n++};
const root=path.resolve(__dirname,'../..');
const html=`<form id="transForm" onsubmit="return false">
<input name="date" type="date" value=""><input name="trans_num" value="1">
<input name="from_comm" type="number"><input name="to_comm" type="number">
<select name="currency" class="cur-select"><option value="">—</option><option value="USD">دالر</option><option value="AFN">افغانی</option></select>
<input name="amount" type="number">
<select name="from_account" class="acc-select"><option value="">—</option><option value="C1">حساب شرکت</option><option value="CX">مشتری ایکس</option></select>
<select name="to_account" class="acc-select"><option value="">—</option><option value="C1">حساب شرکت</option><option value="CX">مشتری ایکس</option></select>
<input name="description"><input type="checkbox" name="mashkok" id="tMash">
<button id="transAdd" type="button"></button></form>
<select id="transGroupBy"><option value=""></option><option value="currency">ارز</option></select>
<table class="table"><tbody id="transStaging"></tbody></table>
<b id="transDebitTotal">0</b><b id="transCreditTotal">0</b>`;
const dom=new JSDOM(html,{url:'https://sarafi.test',runScripts:'outside-only'});
const w=dom.window,d=w.document;
w.Swal={fire:async o=>({isConfirmed:false})};
w.APP={lang:'fa',today:'2026-09-22',
  currencies:[{code:'USD',name_fa:'دالر'},{code:'AFN',name_fa:'افغانی'}],
  customers:[{id:'C1',code:'1',firstname:'حساب',lastname:'شرکت'},{id:'CX',code:'9',firstname:'مشتری',lastname:'ایکس'}]};
w.eval(fs.readFileSync(path.join(root,'assets/vendor/js/jquery-3.7.1.min.js'),'utf8'));
w.eval(fs.readFileSync(path.join(root,'assets/js/trans-num.js'),'utf8'));
w.eval(fs.readFileSync(path.join(root,'assets/js/app.js'),'utf8'));
const $=w.jQuery,f=d.querySelector('#transForm'),set=(k,v)=>{f.elements.namedItem(k).value=v;},nom=()=>f.elements.namedItem('trans_num');
const click=el=>el.dispatchEvent(new w.MouseEvent('click',{bubbles:true}));
let planned=2;
const stage=(cur,amt,fc,tc)=>{ set('currency',cur);set('amount',String(amt));set('from_account','CX');set('to_account','C1');
  set('from_comm',String(fc));set('to_comm',String(tc)); nom().value=String(planned++); click(f.querySelector('#transAdd')); };

// ۱) مثل مرجع: Totals بلافاصله زیر همان ردیف؛ 15,000|200|500 → 15,200 | 15,500
stage('USD',15000,200,500);
ck($('#transStaging tr').length===2,'each staged row is followed by its Totals row');
const data1=$('#transStaging tr').eq(0),tot1=$('#transStaging tr').eq(1);
ck(tot1.is('.trans-totals')&&data1.next()[0]===tot1[0],'Totals sits directly under its own row');
const t1=tot1.find('td');
ck(t1.eq(0).text().trim()==='Totals','label Totals in the first (rightmost) cell like the reference');
ck(t1.eq(3).text().trim()==='15,200','بنام side amount+کمیشن برد under مبلغ بنام column');
ck(t1.eq(6).text().trim()==='15,500','جمع side amount+کمیشن رسید under مبلغ جمع column');
ck($('#transStagingTotals').length===0,'no separate totals block at the table end');

// ۲) با چند ردیف: هر کدام Totals خودش را دارد؛ فوتر فقط دو عدد ساده مثل عکس مرجع
stage('AFN',150000,100,200);
ck($('#transStaging tr').length===4,'two rows, two Totals rows interleaved');
const t2=$('#transStaging tr').eq(3).find('td');
ck(t2.eq(3).text().trim()==='150,100'&&t2.eq(6).text().trim()==='150,200','AFN row totals 150,100 | 150,200');
ck($('#transDebitTotal').text()==='165,300','footer توتل بنام یک عدد ساده: 15,200+150,100');
ck($('#transCreditTotal').text()==='165,700','footer توتل جمع یک عدد ساده: 15,500+150,200');
ck(!$('#transDebitTotal').html().includes('<br>')&&$('#transStaging tr').filter('.trans-totals').length===2,'no multi-line stacked footer');

// ۳) خود عکس مرجع: ۴ ردیف ⇒ توتل بنام 173,150 | توتل جمع 173,500
while(d.querySelector('[data-tdel]')) click(d.querySelector('[data-tdel]'));
stage('USD',15000,200,500); stage('AFN',150000,100,200); stage('AFN',2500,250,100); stage('USD',5000,100,200);
ck($('#transDebitTotal').text()==='173,150','reference photo total بنام: 15200+150100+2750+5100');
ck($('#transCreditTotal').text()==='173,500','reference photo total جمع: 15500+150200+2600+5200');

// ۴) Totals با گروه‌بندی فعال هم زیر هر ردیف می‌ماند؛ جمع‌فرعی‌ها دست نخورده
$('#transGroupBy').val('currency').trigger('change');
ck($('#transStaging .trans-totals').length===4,'Totals row still under each row when grouped');
ck($('#transStaging .trans-group-head').length===2&&$('#transStaging .trans-subtotal').length===2,'group heads and subtotals intact');
ck($('#transDebitTotal').text()==='173,150','footer unchanged by grouping');

// ۵) خالی شدن لیست ⇒ بدون Totals و صفر
$('#transGroupBy').val('').trigger('change');
while(d.querySelector('[data-tdel]')) click(d.querySelector('[data-tdel]'));
ck($('#transStaging tr').length===0,'list fully empty');
ck($('#transDebitTotal').text()==='0'&&$('#transCreditTotal').text()==='0','footer resets to 0');
dom.window.close();
console.log(n+' trans totals row checks passed');
