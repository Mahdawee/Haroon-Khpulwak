/* Optional manual sharing. No automatic sends, no financial mutations. */
(function () {
  'use strict';
  function boot() {
    var bar = document.getElementById('waShareBar'), table = document.getElementById('sentTable'), dialog = document.getElementById('waShareDialog');
    if (!bar || !table || !dialog) return;
    table.parentNode.parentNode.insertBefore(bar, table.parentNode);
    var selected = new Set(), limit = Number(bar.dataset.limit)||50, activeIds = [], items = [], request = 0, controller;
    var text = dialog.querySelector('#waShareText'), mode = dialog.querySelector('#waShareMode'), approve = dialog.querySelector('[data-wa-approve]');
    var open = dialog.querySelector('[data-wa-open]'), notes = dialog.querySelector('[data-wa-notes]'), status = dialog.querySelector('[data-wa-status]'), copy = dialog.querySelector('[data-wa-copy]');
    var prev=dialog.querySelector('[data-wa-prev]'), next=dialog.querySelector('[data-wa-next]'), progress=dialog.querySelector('[data-wa-progress]');
    var lastCopied = '', loading = false;
    function notice(msg, type) { if(window.toast) window.toast(msg,type||'info'); else status.textContent=msg; }
    function rowInfo(row) {
      var link = row.querySelector('.edit-sent[data-edit]');
      if (!link) return null;
      try { var data = JSON.parse(link.dataset.edit); return {id:Number(data.id),number:String(data.hawala_num||''),cancelled:data.status==='cancelled'}; } catch (_) { return null; }
    }
    function updateBar() {
      bar.querySelector('[data-wa-count]').textContent = String(selected.size);
      bar.querySelector('[data-wa-preview]').disabled = selected.size === 0;
      bar.querySelector('[data-wa-selection]').textContent = selected.size ? selected.size+' حواله انتخاب شده؛ انتخاب‌های صفحات دیگر هم حفظ می‌شوند.' : 'برای ارسال تکی دکمهٔ واتسپ کنار حواله را بزنید؛ برای چندتایی چک‌بکس‌ها را انتخاب کنید.';
    }
    function decorate() {
      table.querySelectorAll('tbody tr').forEach(function(row){
        var info = rowInfo(row), actions = row.querySelector('.act-icons');
        if (!info || !actions) return;
        var controls = row.querySelector('.wa-row-controls');
        if (!controls) {
          controls = document.createElement('span'); controls.className='wa-row-controls no-print';
          var check = document.createElement('input'); check.type='checkbox'; check.dataset.waId=String(info.id); check.setAttribute('aria-label','انتخاب حواله '+info.number+' برای واتسپ');
          var button = document.createElement('button'); button.type='button'; button.dataset.waOne=String(info.id); button.textContent='واتسپ';
          check.disabled=button.disabled=info.cancelled; if(info.cancelled) button.title='حواله لغو شده است';
          controls.append(check,button); actions.appendChild(controls);
        }
        controls.querySelector('input').checked=selected.has(info.id); row.classList.toggle('wa-selected',selected.has(info.id));
      });
      updateBar();
    }
    table.addEventListener('change',function(e){
      if (!e.target.matches('[data-wa-id]')) return;
      var id=Number(e.target.dataset.waId);
      if (e.target.checked) {
        if(selected.size>=limit){e.target.checked=false;notice('حداکثر '+limit+' حواله در هر نوبت انتخاب کنید.','warning');return;}
        selected.add(id);
      } else selected.delete(id);
      decorate();
    });
    table.addEventListener('click',function(e){var b=e.target.closest('[data-wa-one]');if(b){e.preventDefault();preview([Number(b.dataset.waOne)]);}});
    bar.querySelector('[data-wa-page]').addEventListener('click',function(){
      table.querySelectorAll('tbody tr').forEach(function(row){var info=rowInfo(row);if(info&&!info.cancelled&&selected.size<limit)selected.add(info.id);});decorate();
    });
    bar.querySelector('[data-wa-clear]').addEventListener('click',function(){selected.clear();decorate();});
    bar.querySelector('[data-wa-preview]').addEventListener('click',function(){preview(Array.from(selected));});
    function updateLink() {
      var value=text.value.trim(), encoded=encodeURIComponent(value), long=encoded.length>7000;
      var enabled=!loading&&!!value&&approve.checked&&(!long||lastCopied===value);
      open.setAttribute('aria-disabled',String(!enabled));
      if(enabled) open.href=long?'https://web.whatsapp.com/':'https://wa.me/?text='+encoded; else open.removeAttribute('href');
      copy.disabled=loading||!value;
      prev.disabled=loading||Number(mode.value)<=0; next.disabled=loading||Number(mode.value)>=items.length-1;
      progress.textContent=loading?'':(items.length ? 'پیام '+(Number(mode.value)+1)+' از '+items.length : '');
      if(!loading) status.textContent=long ? 'متن طولانی است؛ ابتدا کاپی کنید، سپس واتسپ را باز کرده و متن را در گروه دلخواه پیست کنید.' : 'با بازکردن واتسپ، گروه را خودتان انتخاب و ارسال را تأیید می‌کنید.';
    }
    function chooseText() {
      text.value=(items[Number(mode.value)]||{}).text||'';
      approve.checked=false;lastCopied='';updateLink();
    }
    async function load() {
      var serial=++request;
      if(controller)controller.abort();controller=new AbortController();
      loading=true;items=[];mode.replaceChildren();text.value='';approve.checked=false;mode.disabled=notes.disabled=true;status.textContent='در حال آماده‌سازی متن…';updateLink();
      try {
        var response=await fetch('modules/whatsapp_share/api.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-Token':bar.dataset.token},body:JSON.stringify({ids:activeIds,include_note:notes.checked}),signal:controller.signal});
        var data=await response.json();
        if(!response.ok||!data.ok)throw new Error(data.message||'آماده‌سازی انجام نشد.');
        if(serial!==request||!dialog.open)return;
        items=data.items;
        mode.replaceChildren();
        items.forEach(function(item,i){mode.add(new Option('حواله '+item.number,String(i)));});
        mode.value='0';loading=false;mode.disabled=notes.disabled=false;chooseText();
      } catch(e) {
        if(e.name==='AbortError'||serial!==request)return;
        loading=false;mode.disabled=true;notes.disabled=false;updateLink();status.textContent=e.message||'خطای اتصال؛ دوباره کوشش کنید.';
      }
    }
    function preview(ids) {
      if(!ids.length)return;
      activeIds=ids;notes.checked=false;
      if(!dialog.open)dialog.showModal();
      load();
    }
    prev.addEventListener('click',function(){if(Number(mode.value)>0){mode.value=String(Number(mode.value)-1);chooseText();}});
    next.addEventListener('click',function(){if(Number(mode.value)<items.length-1){mode.value=String(Number(mode.value)+1);chooseText();}});
    mode.addEventListener('change',chooseText);notes.addEventListener('change',load);
    text.addEventListener('input',function(){if(items[Number(mode.value)])items[Number(mode.value)].text=text.value;approve.checked=false;updateLink();});approve.addEventListener('change',updateLink);
    dialog.querySelector('[data-wa-close]').addEventListener('click',function(){dialog.close();});
    dialog.addEventListener('close',function(){request++;if(controller)controller.abort();text.value='';items=[];lastCopied='';open.removeAttribute('href');});
    copy.addEventListener('click',async function(){
      var value=text.value.trim();if(!value)return;
      try {
        if(navigator.clipboard&&navigator.clipboard.writeText)await navigator.clipboard.writeText(value);
        else {text.focus();text.select();if(!document.execCommand('copy'))throw new Error();}
        lastCopied=value;updateLink();notice('متن کاپی شد؛ هنوز به واتسپ ارسال نشده است.','success');
      } catch(_){
        text.focus();text.select();
        if(document.execCommand && document.execCommand('copy')){lastCopied=value;updateLink();notice('متن کاپی شد؛ هنوز ارسال نشده است.','success');}
        else notice('متن را با Ctrl+C یا گزینهٔ کاپی بردارید.','warning');
      }
    });
    text.addEventListener('copy',function(){
      if(text.selectionStart===0 && text.selectionEnd===text.value.length){lastCopied=text.value.trim();updateLink();}
    });
    open.addEventListener('click',function(e){if(open.getAttribute('aria-disabled')==='true'){e.preventDefault();return;}status.textContent='واتسپ باز می‌شود؛ انتخاب گروه و ارسال نهایی با شماست. پس از ارسال، دکمهٔ «حوالهٔ بعدی» را بزنید. این سیستم تحویل پیام را تأیید نمی‌کند.';});
    if(window.jQuery)window.jQuery(table).on('draw.dt.waShare',decorate);
    decorate();
  }
  if(document.readyState==='complete')boot();else window.addEventListener('load',boot,{once:true});
})();
