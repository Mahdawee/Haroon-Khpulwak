</main>
</div>
<footer class="footer d-flex justify-content-between px-3 py-2">
  <span>2026©</span><span><?= e(APP_NAME) ?></span>
</footer>

<!-- Quick panel : ثبت معاملات (minimal) -->
<div class="offcanvas offcanvas-<?= app_dir()==='rtl'?'end':'start' ?> quick-minimal" id="quickPanel">
  <div class="offcanvas-header quick-minimal-header"><h6 class="mb-0"><?= t('ثبت معاملات') ?></h6><button class="popup-close" data-bs-dismiss="offcanvas">✕</button></div>
  <div class="offcanvas-body quick-minimal-body">
    <button class="quick-btn qb-journal" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#journalModal"><i class="fa fa-book-open"></i> <?= t('جمع و بنام') ?></button>
    <button class="quick-btn qb-exchange" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#exchangeModal"><i class="fa fa-exchange-alt"></i> <?= t('تبادله') ?></button>
    <button class="quick-btn qb-trans" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#transactionModal"><i class="fa fa-random"></i> <?= t('انتقالات') ?></button>
    <button class="quick-btn qb-cheque" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#chequeModal"><i class="fa fa-money-check"></i> <?= t('بررسی (چک)') ?></button>
    <button class="quick-btn qb-expense" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#expenseModal"><i class="fa fa-receipt"></i> <?= t('مصارف') ?></button>
    <button class="quick-btn qb-sent" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#sentHawalaModal"><i class="fa fa-paper-plane"></i> <?= t('حواله های ارسالی') ?></button>
    <button class="quick-btn qb-rec" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#recHawalaModal"><i class="fa fa-inbox"></i> <?= t('حواله های دریافتی') ?></button>
  </div>
</div>

<?php
$currencies = function_exists('currency_list') ? currency_list() : db()->query("SELECT * FROM currencies ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
$customers = db()->query("SELECT * FROM customers ORDER BY CAST(code AS INTEGER), code")->fetchAll(PDO::FETCH_ASSOC);
$exp_cats = db()->query("SELECT * FROM expense_categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include BASE_DIR.'/partials/modals.php'; ?>

<script>
window.APP = {
  base: '<?= function_exists("ex_base_code") ? e(ex_base_code()) : "" ?>',
  currencies: <?= json_encode($currencies, JSON_UNESCAPED_UNICODE) ?>,
  customers: <?= json_encode($customers, JSON_UNESCAPED_UNICODE) ?>,
  today: '<?= today() ?>',
  role: '<?= e(current_user()['role'] ?? 'viewer') ?>',
  lang: '<?= app_lang() ?>',
  letterhead: <?= json_encode(['img'=>setting('letterhead_img',''),'title'=>setting('letterhead_title',APP_NAME),'sub'=>setting('letterhead_sub',''),'height'=>(int)setting('letterhead_height','90')?:90], JSON_UNESCAPED_UNICODE) ?>
};
</script>
<script src="assets/js/trans-num.js?v=<?= @filemtime(BASE_DIR.'/assets/js/trans-num.js') ?: 20260920 ?>"></script>
<script src="assets/js/app.js?v=<?= @filemtime(BASE_DIR.'/assets/js/app.js') ?: 20260915 ?>"></script>
<script src="assets/js/responsive.js?v=<?= @filemtime(BASE_DIR.'/assets/js/responsive.js') ?: 20260915 ?>"></script>
<script>
/* Balance popup مستقل — overlay بدون Bootstrap (vanilla, v20260915p) */
(function(){
  function fmt(n){ n=Number(n||0); return n.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2}); }
  function esc(s){ return String(s==null?'':s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
  // فقط backdropهای سرگردان را پاک کن؛ اگر مودال Bootstrap بازی است به هیچ‌چیز دست نزن
  function cleanStrayBackdrops(){
    try{
      if(document.querySelector('.modal.show')) return;
      document.querySelectorAll('.modal-backdrop').forEach(function(b){ b.remove(); });
      document.body.classList.remove('modal-open');
    }catch(e){}
  }
  function showBal(){
    var el=document.getElementById('balanceModal');
    if(!el){ alert('پاپ‌آپ بیلانس در صفحه یافت نشد'); return false; }
    cleanStrayBackdrops();
    el.classList.add('open');
    try{ el.style.setProperty('display','flex','important'); }catch(e){ el.style.display='flex'; }
    document.body.style.overflow='hidden';
    // خودآزمایی: اگر چیزی نمایش را بلاک کرده باشد، همان لحظه خبر بده
    try{
      if(window.getComputedStyle(el).display==='none'){
        alert('مرورگر نمایش پاپ‌آپ را بلاک کرد. لطفاً اکستنشن مسدودکننده (AdBlock) را برای این سایت خاموش کنید.');
        return false;
      }
    }catch(e){}
    return true;
  }
  window.closeBalanceModal=function(){
    var el=document.getElementById('balanceModal');
    if(!el) return;
    el.classList.remove('open');
    try{ el.style.setProperty('display','none','important'); }catch(e){ el.style.display='none'; }
    // overflow را فقط وقتی آزاد کن که مودال Bootstrap بازی نباشد
    try{ if(!document.querySelector('.modal.show')) document.body.style.overflow=''; }catch(e){ document.body.style.overflow=''; }
    cleanStrayBackdrops();
  };
  window.openBalanceModal=function(id){
    if(!id){ alert('مشتری یافت نشد'); return; }
    var nameEl=document.getElementById('balCustName');
    var tb=document.getElementById('balRows');
    var modal=document.getElementById('balanceModal');
    if(!modal||!tb){ alert('پاپ‌آپ بیلانس یافت نشد'); return; }
    // نام فوری از APP (اگر موجود بود)
    var quick=id;
    try{
      var list=(window.APP&&window.APP.customers)||[];
      for(var i=0;i<list.length;i++){ if(String(list[i].id)===String(id)){ quick=(list[i].code||'')+' ('+((list[i].firstname||'')+' '+(list[i].lastname||'')).trim()+')'; break; } }
    }catch(e){}
    if(nameEl) nameEl.textContent=quick;
    tb.innerHTML='<tr><td colspan="5" style="text-align:center;color:#888;padding:16px">در حال بارگذاری بیلانس...</td></tr>';
    try{ modal.setAttribute('data-cid',id); if(window.jQuery) window.jQuery(modal).data('cid',id); }catch(e){}
    showBal();
    fetch('api/account_balance.php?id='+encodeURIComponent(id),{credentials:'same-origin'})
      .then(function(r){ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); })
      .then(function(r){
        if(!r||!r.ok) throw new Error('bad response');
        if(nameEl) nameEl.textContent=r.label||quick;
        var h='';
        (r.rows||[]).forEach(function(row){
          var cls=(Number(row.net)<0)?'red':'green';
          h+='<tr class="bal-row" data-cur="'+esc(row.code)+'">'
            +'<td><span class="cur-pill">'+esc(row.name)+'</span></td>'
            +'<td class="'+cls+'" style="font-weight:900">'+fmt(row.net)+'</td>'
            +'<td>'+esc(row.rate)+'</td>'
            +'<td style="font-weight:900">'+fmt(row.usd)+'</td>'
            +'<td><button type="button" class="bal-stmt" data-cur="'+esc(row.code)+'" title="استیتمنت">👁</button></td></tr>';
        });
        if(typeof r.total_usd!=='undefined'){
          var tc=(Number(r.total_usd)<0)?'red':'green';
          h+='<tr class="bal-row" data-cur=""><td>کل موجودی دالر</td><td class="'+tc+'" style="font-weight:900">'+fmt(r.total_usd)+'</td><td></td><td></td>'
            +'<td><button type="button" class="bal-stmt" data-cur="" title="استیتمنت کامل">👁</button></td></tr>';
        }
        tb.innerHTML=h||'<tr><td colspan="5" style="text-align:center;padding:16px">دیتایی نیست</td></tr>';
      })
      .catch(function(err){
        if(window.console) console.error(err);
        var msg='خطا در گرفتن بیلانس';
        if(err && err.message && err.message.indexOf('401')>=0) msg='دسترسی غیرمجاز — دوباره لاگین کنید';
        tb.innerHTML='<tr><td colspan="5" style="text-align:center;color:red;padding:16px">'+esc(msg)+'</td></tr>';
      });
  };
  // مسیر واحد و مطمئن انتخاب مشتری از جستجو (موس و کیبورد هر دو همین را صدا می‌زنند)
  window.selectCustSearch=function(id){
    if(!id) return;
    try{
      if(window.bootstrap && bootstrap.Dropdown){
        var btn=document.querySelector('#custSearchWrap .cust-search-btn');
        var dd=btn?bootstrap.Dropdown.getInstance(btn):null;
        if(dd) dd.hide();
      }
    }catch(err){}
    try{
      var menu=document.querySelector('#custSearchWrap .dropdown-menu');
      if(menu) menu.classList.remove('show');
      var tbtn=document.querySelector('#custSearchWrap .cust-search-btn');
      if(tbtn) tbtn.setAttribute('aria-expanded','false');
      var inp=document.getElementById('custSearchInput');
      if(inp){ inp.value=''; try{ inp.blur(); }catch(e){} }
      var box=document.getElementById('custSearchResults');
      if(box) box.innerHTML='';
    }catch(err2){}
    window.openBalanceModal(id);
  };
  // کلیک روی نتیجه جستجو — vanilla تا حتی با کش قدیمی app.js هم کار کند
  document.addEventListener('click',function(e){
    // فقط دکمه 👁 استیتمنت داخل پاپ‌آپ بیلانس به گزارش می‌رود (کلیک روی ردیف نه)
    var stmt=e.target && e.target.closest ? e.target.closest('.bal-stmt') : null;
    if(stmt){
      e.preventDefault(); e.stopPropagation();
      var m=document.getElementById('balanceModal');
      var cid=(m && m.getAttribute('data-cid')) || '';
      var cur=stmt.getAttribute('data-cur') || '';
      if(!cid) return;
      var url='?page=reports&customer='+encodeURIComponent(cid);
      if(cur) url+='&currency='+encodeURIComponent(cur);
      window.open(url,'_blank');
      return;
    }
    var item=e.target && e.target.closest ? e.target.closest('.cust-search-item') : null;
    if(item){
      e.preventDefault(); e.stopPropagation();
      window.selectCustSearch(item.getAttribute('data-id'));
      return;
    }
    var bb=e.target && e.target.closest ? e.target.closest('.bal-btn') : null;
    if(bb){
      e.preventDefault();
      window.openBalanceModal(bb.getAttribute('data-id'));
      return;
    }
    // کلیک روی پس‌زمینه تاریک = بستن
    if(e.target && e.target.id==='balanceModal'){ window.closeBalanceModal(); }
  });
  // دکمه‌های پنل «ثبت معاملات»: اول پنل کامل بسته شود بعد مودال باز شود تا backdropها قاطی نشوند
  // (capture تا قبل از data-api خود Bootstrap اجرا شود)
  document.addEventListener('click',function(e){
    var q=e.target && e.target.closest ? e.target.closest('.quick-btn[data-bs-target]') : null;
    if(!q) return;
    e.preventDefault();
    if(e.stopPropagation) e.stopPropagation();
    var target=q.getAttribute('data-bs-target');
    var qp=document.getElementById('quickPanel');
    var openModal=function(){
      try{
        var m=target?document.querySelector(target):null;
        if(m && window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(m).show();
      }catch(err){}
    };
    try{
      if(qp && qp.classList.contains('show') && window.bootstrap && bootstrap.Offcanvas){
        var inst=bootstrap.Offcanvas.getInstance(qp)||bootstrap.Offcanvas.getOrCreateInstance(qp);
        var done=false;
        var go=function(){ if(done) return; done=true; openModal(); };
        qp.addEventListener('hidden.bs.offcanvas',go,{once:true});
        inst.hide();
        setTimeout(go,700);
      } else { openModal(); }
    }catch(err){ openModal(); }
  },true);
  document.addEventListener('keydown',function(e){
    if(e.key==='Escape'){ try{ window.closeBalanceModal(); }catch(err){} }
  });
  // وقتی هر مودال Bootstrap باز می‌شود، overlay بیلانس را اول ببند تا دو سیستم با هم نجنگند
  document.addEventListener('show.bs.modal',function(){ try{ window.closeBalanceModal(); }catch(err){} });
})();
</script>
</body>
</html>
