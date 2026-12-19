// Single-view replacement for the former wizard: all sections stay visible.
const {JSDOM}=require('jsdom'),fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
let n=0;const ck=(v,m)=>{assert.ok(v,m);n++;},tick=()=>new Promise(r=>setTimeout(r,0));
(async()=>{
const dom=new JSDOM(`<form id="recExecutionForm" data-editing="1" data-number="R1" data-amount="100 USD" novalidate><input name="csrf" value="token"><input name="id" value="1"><input name="version" value="revision"><section><input name="recipient_name" value="Receiver" required><input name="phone" required><input name="tazkira" required></section><section><select name="mode"><option value="cash">cash</option><option value="account">account</option></select><input name="execution_date" value="2024-01-03" required><div id="rxAccountWrap"><select name="to_account"><option value="">choose</option><option value="client">Client</option></select></div><p id="rxCashHint"></p></section><section><input type="file" name="photo"></section><input name="confirmed" type="checkbox" value="1" required><div id="rxError" hidden></div><button id="rxSubmit">save</button></form>`,{url:'https://sarafi.test',runScripts:'outside-only'});
const w=dom.window,d=w.document,f=d.querySelector('form'),field=k=>f.elements.namedItem(k);let choices=[],requests=[];
w.Swal={fire:async o=>{choices.push(o);return{isConfirmed:true};}};w.fetch=async(url,opts)=>{requests.push({url,opts});return{ok:false,json:async()=>({ok:false,message:'Stale revision'})};};
w.eval(fs.readFileSync(path.join(__dirname,'../../assets/js/rec-execute.js'),'utf8'));
ck([...f.querySelectorAll('section')].every(s=>!s.hidden),'all form sections visible together');ck(!d.querySelector('#rxSubmit').hidden,'save visible without navigating');
f.requestSubmit();ck(!choices.length,'identity required');field('phone').value='0700123456';field('tazkira').value='TZ';field('mode').value='account';field('mode').dispatchEvent(new w.Event('change'));f.requestSubmit();ck(!choices.length,'account destination required');
field('to_account').value='client';f.requestSubmit();ck(!choices.length,'explicit checkbox required');field('confirmed').checked=true;f.requestSubmit();await tick();
ck(requests.length===1&&requests[0].url==='api/update_rec_execution.php','edit posts only amendment endpoint');ck(choices[0].text.includes('پرداخت تازه ثبت نمی‌شود'),'confirmation explains no new payment');ck(requests[0].opts.body.get('version')==='revision'&&requests[0].opts.body.get('csrf')==='token','CSRF and version preserved');
ck(d.querySelector('#rxError').textContent==='Stale revision'&&!d.querySelector('#rxSubmit').disabled,'error keeps all fields editable');
ck([...f.querySelectorAll('section')].every(s=>!s.hidden),'validation/submission never hides sections');
dom.window.close();console.log(`${n} single-view execution form checks passed`);
})().catch(e=>{console.error(e);process.exit(1)});
