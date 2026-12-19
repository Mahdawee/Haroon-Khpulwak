const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {JSDOM} = require('jsdom');
const root = path.resolve(__dirname, '../..');
const source = fs.readFileSync(path.join(root,'assets/js/datepicker.js'),'utf8');
let checks = 0;
function check(value, expected, note){assert.deepEqual(value,expected,note); checks++;}
async function setup(type='miladi', lang='fa'){
 const dom = new JSDOM(`<!doctype html><html lang="${lang}"><body><form id="f"><label for="date">Date</label><input type="date" id="date" name="date" value="2026-09-19" required><input type="date" id="range" name="range" value="2024-02-20" min="2024-02-10" max="2024-02-25"><input type="date" id="readonly" readonly value="2026-09-19"><input type="date" id="disabled" disabled></form><div class="modal"><input type="date" id="modalDate" name="date" value="2026-09-19"></div><button id="outside">Outside</button></body></html>`,{runScripts:'outside-only',pretendToBeVisual:true});
 const w=dom.window;
 w.SARAFI_CAL={type};
 w.eval(fs.readFileSync(path.join(root,'assets/vendor/js/jquery-3.7.1.min.js'),'utf8'));
 w.eval(source);
 w.document.dispatchEvent(new w.Event('DOMContentLoaded'));
 return dom;
}
(async()=>{
 for(const lang of ['fa','en','ps']){
  const dom=await setup('miladi',lang), w=dom.window, d=w.document, $=w.jQuery;
  const vis=d.querySelector('#date'), hid=d.querySelector('[name=date]');
  const event=(el,name)=>el.dispatchEvent(new w.Event(name,{bubbles:true}));
  check(d.querySelector('#sarafiDp'),null,'popup is lazy');
  check(vis.value,'2026-09-19','Gregorian display');
  check(hid.value,'2026-09-19','unchanged ISO submission');
  check(vis.required,true,'required retained');
  check(d.querySelector('#readonly').readOnly,true,'readonly retained');
  d.querySelector('#readonly').focus(); check(d.querySelector('#sarafiDp'),null,'readonly cannot open');
  vis.focus(); let pop=d.querySelector('#sarafiDp');
  check(pop.hidden,false,'focus opens');
  check(pop.querySelectorAll('.sdp-day').length,30,'September length');
  check(pop.querySelectorAll('.sdp-blank').length,3,'September 2026 starts Tuesday');
  const day=pop.querySelector('[data-d="19"]'); vis.click();
  check(pop.querySelector('[data-d="19"]'),day,'focus/click does not render twice');
  const yearOption=pop.querySelector('[data-year] option');
  pop.querySelector('[data-nav="1"]').click();
  check(pop.querySelectorAll('.sdp-day').length,31,'October length');
  check(pop.querySelector('[data-year] option'),yearOption,'year options reused');
  let count=0; $(hid).on('change.test',()=>count++);
  pop.querySelector('[data-d="5"]').click();
  check(hid.value,'2026-10-05','day selection serializes ISO');
  check(count,1,'one change per selection, not duplicated via jQuery');
  check(pop.hidden,true,'selection closes without focus reopening');
  check(d.activeElement,vis,'focus returned to input');
  check(new w.FormData(d.querySelector('#f')).get('date'),'2026-10-05','form submits selected date');
  vis.value='۲۰۲۴/۰۲/۲۹';event(vis,'change');check(hid.value,'2024-02-29','Persian digits and leap day');
  vis.value='2023-02-29';event(vis,'change');check(vis.validity.valid,false,'invalid leap day blocked');
  vis.value='1900-02-29';event(vis,'change');check(vis.validity.valid,false,'century 1900 not leap');
  vis.value='2000-02-29';event(vis,'change');check(hid.value,'2000-02-29','century 2000 leap');
  vis.value='31-12-2026';event(vis,'change');check(hid.value,'2026-12-31','manual day-first entry');
  vis.click();pop.querySelector('[data-nav="1"]').click();check(pop.querySelector('[data-year]').value,'2027','year rollover');
  pop.querySelector('[data-close]').click();check(pop.hidden,true,'close button');
  vis.click();vis.dispatchEvent(new w.KeyboardEvent('keydown',{key:'ArrowDown',bubbles:true}));
  check(d.activeElement.classList.contains('sdp-day'),true,'keyboard enters days');
  d.activeElement.dispatchEvent(new w.KeyboardEvent('keydown',{key:'ArrowUp',bubbles:true}));
  check(d.activeElement.dataset.d,'24','keyboard moves one week');
  d.activeElement.dispatchEvent(new w.KeyboardEvent('keydown',{key:'Escape',bubbles:true}));check(pop.hidden,true,'Escape closes');
  vis.click();pop.querySelector('[data-clear]').click();check(hid.value,'','clear date');check(vis.validity.valid,false,'required empty remains invalid');
  vis.click();pop.querySelector('[data-today]').click();
  const now=new w.Date();check(hid.value,`${now.getFullYear()}-${String(now.getMonth()+1).padStart(2,'0')}-${String(now.getDate()).padStart(2,'0')}`,'today uses local date');
  d.querySelector('#outside').focus();$(hid).val('2025-01-02').trigger('change');check(vis.value,'2025-01-02','programmatic edit sync');
  d.querySelector('#f').reset();await new Promise(r=>w.setTimeout(r,5));check(vis.value,'2026-09-19','reset original date');check(hid.value,'2026-09-19','reset hidden original');
  const range=d.querySelector('#range');range.focus();check(pop.querySelector('[data-d="9"]').disabled,true,'min enforced');check(pop.querySelector('[data-d="26"]').disabled,true,'max enforced');
  range.value='2024-02-29';event(range,'change');check(range.validity.valid,false,'typed range enforced');
  const modal=d.querySelector('#modalDate');modal.focus();check(pop.parentElement.className,'modal','popup stays inside modal focus trap');
  d.querySelector('#outside').focus();check(pop.hidden,true,'tabbing outside closes');
  w.SarafiDatepicker.refresh();check(d.querySelectorAll('[data-dp-visible]').length,5,'refresh idempotent');check(d.querySelectorAll('.sarafi-dp').length,1,'single reused popup');
  dom.window.close();
 }
 for(const [type,display] of [['shamsi','1405/06/28'],['qamari','1448/04/06']]){
  const dom=await setup(type),w=dom.window,d=w.document,vis=d.querySelector('#date');
  // Round-trip the current calendar instead of assuming a lunar sighting convention.
  if(type==='shamsi') check(vis.value,display,'Shamsi regression');
  const original=vis.value;vis.focus();d.querySelector('.sdp-day.sel').click();check(d.querySelector('[name=date]').value,'2026-09-19',type+' calendar roundtrip');check(vis.value,original,type+' display unchanged');
  dom.window.close();
 }
 console.log(`${checks} datepicker checks passed`);
})().catch(e=>{console.error(e);process.exit(1);});
