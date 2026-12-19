/* Small, offline notification stack. Does not replace confirmation dialogs. */
(function () {
  'use strict';
  var stack, cards = [], key = 'sarafi:notice:' + location.pathname.replace(/[^/]*$/, '');
  var labels = {
    fa: {success:'انجام شد', error:'عملیات انجام نشد', warning:'توجه', info:'اطلاع', close:'بستن پیام'},
    ps: {success:'بشپړ شو', error:'عملیات ترسره نه شول', warning:'پاملرنه', info:'خبرتیا', close:'پیغام تړل'},
    en: {success:'Done', error:'Could not complete', warning:'Attention', info:'Notice', close:'Dismiss notification'}
  }[document.documentElement.lang] || {success:'انجام شد', error:'عملیات انجام نشد', warning:'توجه', info:'اطلاع', close:'بستن پیام'};
  function show(message, type, options) {
    options = options || {};
    type = ['success','error','warning','info'].indexOf(type) >= 0 ? type : 'success';
    message = String(message == null ? '' : message).trim();
    if (!message) return;
    if (!document.body) { document.addEventListener('DOMContentLoaded', function () { show(message,type,options); }, {once:true}); return; }
    if (!stack) {
      stack = document.createElement('div'); stack.className = 'sarafi-notices';
      stack.setAttribute('aria-label', labels.info); document.body.appendChild(stack);
    }
    // Native dialogs live above every z-index; keep feedback visible inside them too.
    var dialogs = document.querySelectorAll('dialog[open]');
    var host = dialogs.length ? dialogs[dialogs.length - 1] : document.body;
    if (stack.parentNode !== host) host.appendChild(stack);
    if (options.nextPage) {
      try { sessionStorage.setItem(key, JSON.stringify({message:message,type:type,at:Date.now()})); } catch (_) {}
    }
    var card = document.createElement('div'); card.className = 'sarafi-notice notice-' + type;
    card.setAttribute('role', type === 'error' ? 'alert' : 'status'); card.setAttribute('aria-atomic','true');
    var icon = document.createElement('span'); icon.className = 'notice-icon'; icon.setAttribute('aria-hidden','true');
    icon.textContent = {success:'✓',error:'!',warning:'!',info:'i'}[type];
    var body = document.createElement('div'); body.className = 'notice-body';
    var title = document.createElement('strong'); title.textContent = labels[type];
    var text = document.createElement('p'); text.textContent = message; body.append(title,text);
    var close = document.createElement('button'); close.type = 'button'; close.className = 'notice-close';
    close.textContent = '×'; close.setAttribute('aria-label',labels.close);
    card.append(icon,body,close); stack.appendChild(card);
    var remaining = options.duration == null ? (type === 'success' ? 4500 : 7500) : options.duration;
    var timer, start, removed = false, hovered = false, focused = false;
    function remove() { if (removed) return; removed = true; clearTimeout(timer); card.remove(); cards = cards.filter(function(c){return c !== remove;}); }
    function pause() { clearTimeout(timer); if (start) remaining = Math.max(0,remaining-(Date.now()-start)); start = 0; }
    function resume() { if (removed || hovered || focused || options.duration === 0) return; start = Date.now(); timer = setTimeout(remove,remaining); }
    close.addEventListener('click', remove);
    card.addEventListener('mouseenter',function(){hovered=true;pause();});
    card.addEventListener('mouseleave',function(){hovered=false;resume();});
    card.addEventListener('focusin',function(){focused=true;pause();});
    card.addEventListener('focusout',function(e){if(!card.contains(e.relatedTarget)){focused=false;resume();}});
    cards.push(remove); if (cards.length > 4) cards[0](); resume();
    return {close:remove,element:card};
  }
  function boot() {
    var feedback = Array.from(document.querySelectorAll('[data-toast]'));
    var pending = null;
    try { pending = JSON.parse(sessionStorage.getItem(key)||'null'); sessionStorage.removeItem(key); } catch (_) {}
    feedback.forEach(function(el){
      show(el.textContent,el.dataset.toast || 'success'); if(!el.hasAttribute('data-toast-keep')) el.hidden = true;
    });
    if (!feedback.length && pending && Date.now()-pending.at < 15000 && Date.now() >= pending.at) show(pending.message,pending.type);
    if (feedback.length) {
      try {
        var url = new URL(location.href);
        feedback.forEach(function(el){ (el.dataset.toastParams||'').split(',').filter(Boolean).forEach(function(p){url.searchParams.delete(p);}); });
        history.replaceState(history.state,'',url.pathname+url.search+url.hash);
      } catch (_) {}
    }
  }
  document.addEventListener('close',function(e){
    if(stack && e.target.tagName === 'DIALOG' && e.target.contains(stack)) document.body.appendChild(stack);
  },true);
  window.SarafiNotify = {show:show};
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',boot,{once:true}); else boot();
})();
