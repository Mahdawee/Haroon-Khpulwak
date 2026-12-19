const {JSDOM}=require('jsdom'),fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
const tick=()=>new Promise(r=>setTimeout(r,0));let n=0;const ck=(v,m)=>{assert.ok(v,m);n++;};
(async()=>{
const dom=new JSDOM('<form><a href="#" data-rec-undo="1" data-number="R1" data-amount="100 USD" data-origin-known="1" data-version="version" data-csrf="token">Undo</a></form>',{url:'https://sarafi.test',runScripts:'outside-only'}),w=dom.window,button=w.document.querySelector('a');let dialogs=[],resolve,requests=[];
w.Swal={fire:opts=>{dialogs.push(opts);return new Promise(r=>resolve=r);}};
w.fetch=async(url,opts)=>{requests.push({url,opts});return{ok:false,json:async()=>({ok:false,message:'Changed row'})};};
w.eval(fs.readFileSync(path.join(__dirname,'../../assets/js/rec-undo.js'),'utf8'));
button.click();ck(dialogs.length===1&&!requests.length,'click warns, never changes state');ck(dialogs[0].icon==='warning'&&dialogs[0].focusCancel&&dialogs[0].input==='text','serious typed confirmation, safe default');ck(dialogs[0].text.includes('نسخه‌های قبلی')&&dialogs[0].text.includes('بکپ'),'warns about history deletion and backups');ck(dialogs[0].inputValidator('bad')&&!dialogs[0].inputValidator('R1'),'exact hawala number required');
button.click();ck(dialogs.length===1,'duplicate click locked');resolve({isConfirmed:false});await tick();ck(!requests.length&&!button.hasAttribute('aria-disabled'),'cancel does not POST');
button.click();resolve({isConfirmed:true,value:'R1'});await tick();ck(requests[0].url==='api/undo_rec_execution.php'&&requests[0].opts.method==='POST','separate POST route');const data=requests[0].opts.body;ck(data.get('csrf')==='token'&&data.get('version')==='version'&&data.get('confirmed')==='1','CSRF/stale/explicit confirmation sent');ck(dialogs.at(-1).text==='Changed row','server error shown, no redirect');resolve({});await tick();
button.dataset.originKnown='0';button.click();ck(dialogs.at(-1).text.includes('اجرای قدیمی'),'unknown legacy origin disclosed');resolve({isConfirmed:true});await tick();ck(requests.at(-1).opts.body.get('legacy_confirmed')==='1','legacy fallback separately acknowledged');resolve({});await tick();
dom.window.close();console.log(`${n} destructive undo UI checks passed`);
})().catch(e=>{console.error(e);process.exit(1)});
