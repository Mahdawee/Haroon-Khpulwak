<div class="crumbs"><a href="?page=exchange" class="text-decoration-none"><?= t('تبادله') ?></a> | <b><?= t('ویرایش') ?></b></div>
<?php
// =====================================================================
// ویرایش تبادله — چیدمان mastersoft (rs/views/exchange/edit.php)
//   حساب/نقد؟ | نوعیت معامله | تاریخ || خرید ارز | مبلغ خرید | ارز فروش
//   مبلغ فروش | فارمول | نرخ معامله || نرخ بازار (D/Rate) | مفاد/نقص | مبلغ فروش در نرخ بازار
//   حساب خرید | حساب فروش | جزئیات | سند
// محاسبه زنده با هسته مشترک app.js (window.SarafiEX) اجرا می‌شود؛
// یعنی «تایپ مبلغ خرید» طبق جهت فارمول مستقیم ضرب/تقسیم می‌شود.
// قوانین حساب‌ها (عیناً mastersoft — تست‌شده با اجرای واقعی کد آن):
//   نقد            → هر دو حساب = حساب شرکت (صندوق/دخل) و غیرقابل تغییر
//   ازحساب + خرید  → حساب خرید = شرکت (قفل) و حساب فروش = مشتری (قابل تغییر)
//   ازحساب + فروش  → حساب فروش = شرکت (قفل) و حساب خرید = مشتری (قابل تغییر)
//   مشتری‌به‌مشتری  → هر دو حساب قابل تغییر، فقط مشتری (شرکت هرگز در لیست نیست)
// ردیف‌های قدیمی که وارونه ذخیره شده‌اند با ex_normalize_accounts هم‌خوان می‌شوند
// (طرف مقابل معامله حفظ می‌شود و در فرم گم نمی‌شود).
// =====================================================================
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT * FROM exchanges WHERE id=?");
$st->execute([$id]);
$x = $st->fetch(PDO::FETCH_ASSOC);
if (!$x) { echo '<div class="filter-card text-center">'.t('تبادله یافت نشد').'</div>'; return; }
if (!can_write()) { echo '<div class="alert alert-warning py-2">'.t('فقط خواندن').'</div>'; }
$err = trim((string)($_GET['err'] ?? ''));
$t   = (string)$x['ex_type'];
$sp  = (string)($x['sale_purchase'] ?? 'purchase'); if ($sp === 'buy_sell') $sp = 'purchase';
$currs = currency_list();
$allCust = db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code LIMIT 5000")->fetchAll(PDO::FETCH_ASSOC);
$pax = (string)$x['purchase_account']; $sax = (string)$x['sale_account'];
$comp = company_account_id();
// جهت درست فارمول (ضرب/تقسیم) — اگر ستون ذخیره‌شده با مبالغ هم‌خوان نباشد، همین مبنا است
$formula = function_exists('ex_row_formula') ? ex_row_formula($x) : (string)($x['formula'] ?? 'multiply');
$rateDefault = (float)($x['rate_field_default'] ?? 0) ?: (float)($x['daily_rate'] ?? 0);
if ($rateDefault <= 0 && function_exists('ex_market_rate')) $rateDefault = ex_market_rate((string)$x['purchase_currency'], (string)$x['sale_currency']);
$locked = ex_locked_side($t, $sp);   // '' | 'purchase' | 'sale'
// سمت قفل‌شده در خود HTML هم قفل می‌شود (حتی پیش از اجرای JS یا اگر کد قدیمی در کش باشد،
// صفحه هرگز هر دو حساب را قفل نشان نمی‌دهد و طرف مشتری همیشه قابل انتخاب است)
$lockBuy  = ($locked === 'purchase' || $locked === 'both');
$lockSale = ($locked === 'sale'     || $locked === 'both');

// ---- لیست/مقدار حساب‌های هر طرف، از همان ابتدا مطابق قواعد UI ----
//   نقد: همه حساب‌ها (شرکت اول لیست و پیش‌فرض) — دستی قابل انتخاب
//   ازحساب: سمت قفل = شرکت | طرف دیگر = فقط مشتریان
//   مشتری‌به‌مشتری: دو مشتری، بدون شرکت
$compRow = null; $custRows = [];
foreach ($allCust as $c) { if ((string)$c['id'] === (string)$comp) $compRow = $c; else $custRows[] = $c; }
$compOnly  = $compRow ? [$compRow] : [];
$compFirst = $compRow ? array_merge([$compRow], $custRows) : $custRows;
$idsOf = static function (array $rows): array { return array_map(static fn($r) => (string)$r['id'], $rows); };
if ($t === 'client_to_client')  { $buyList = $custRows; $saleList = $custRows; }
elseif ($locked === 'purchase') { $buyList = $compOnly; $saleList = $custRows; }
elseif ($locked === 'sale')     { $buyList = $custRows; $saleList = $compOnly; }
else                            { $buyList = $compOnly; $saleList = $compOnly; }   // نقد = صندوق شرکت
// ---- حساب‌های ذخیره‌شده را با قاعدهٔ همان حالت هم‌خوان می‌کنیم (یک منبع: ex_normalize_accounts) ----
//   ★ اگر ردیف قدیمی «وارونه» ذخیره شده باشد (مشتری روی سمت قفل)، مشتری به سمت آزاد
//     منتقل می‌شود — پس در فرم ویرایش هیچ‌وقت طرف مقابل معامله گم نمی‌شود.
$pax0 = (string)$pax; $sax0 = (string)$sax;
[$pax, $sax] = ex_normalize_accounts($t, $sp, (string)$pax, (string)$sax);
$accFixed = ($pax !== $pax0) || ($sax !== $sax0);
// اگر مقداری در فهرست همان سمت نباشد، در فرم خالی می‌ماند تا کاربر خودش انتخاب کند
if (!in_array((string)$pax, $idsOf($buyList),  true)) $pax = '';
if (!in_array((string)$sax, $idsOf($saleList), true)) $sax = '';
?>
<?php if (isset($_GET['updated'])) { ?><div data-toast="success" data-toast-params="updated" class="alert alert-success py-2"><?= t('تبادله با موفقیت به روز شد.') ?></div><?php } ?>
<?php if ($err !== '') { ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php } ?>
<div class="list-card">
  <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
    <h3 class="list-title"><?= t('ویرایش تبادله') ?> #<?= (int)$x['id'] ?></h3>
    <div class="d-flex gap-2">
      <button type="button" class="btn btn-sm fw-bold btn-new" data-bs-toggle="modal" data-bs-target="#customerModal">⊕ <?= t('درج معلومات مشتری') ?></button>
      <a class="btn-cols text-decoration-none" href="?page=exchange_print&id=<?= (int)$x['id'] ?>" target="_blank">🖨 <?= t('برگ رسید تبادله') ?></a>
      <a class="btn-cols text-decoration-none" href="?page=exchange">← <?= t('لیست تبادل') ?></a>
    </div>
  </div>

  <form id="exchangeEditForm" method="post" action="api/save_exchange.php" enctype="multipart/form-data">
    <input type="hidden" name="redirect" value="1">
    <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
    <input type="hidden" name="rate_field_default" id="exeRateDefault" value="<?= e($rateDefault) ?>">
    <input type="hidden" name="sale_amount_default" id="exeSaleDefault" value="<?= e((float)($x['sale_amount_default'] ?? 0)) ?>">
    <input type="hidden" name="profit_status" id="exeProfitStatus" value="<?= e((string)($x['profit_status'] ?? 'neutral')) ?>">
    <input type="hidden" name="calculation_input" id="exeCalcInput" value="<?= e((string)($x['calculation_input'] ?? 'sale_amount')) ?>">

    <!-- بیلانس زندهٔ حساب‌های انتخاب‌شده — همان ردیفِ پاپ‌آپ ثبت (یک منبع مشترک) -->
    <div class="row g-2 align-items-end mb-2" id="exBalanceRow">
      <div class="col-md-6"><span class="bal-label"><?= t('خرید ازحساب') ?></span> <span class="bal-value" id="exeBuyBal">—</span></div>
      <div class="col-md-6"><span class="bal-label"><?= t('فروش بحساب') ?></span> <span class="bal-value" id="exeSaleBal">—</span></div>
    </div>

    <div class="row g-2">
      <div class="col-md-4"><label><?= t('حساب/نقد؟') ?></label>
        <select name="ex_type" id="exeType" class="form-select custom-bg-input">
          <?php foreach (ex_types() as $k => $lab) { ?>
            <option value="<?= e($k) ?>" <?= $t === $k ? 'selected' : '' ?>><?= e($lab) ?></option>
          <?php } ?>
        </select><small class="text-muted d-block" id="exeTypeHint"></small></div>
      <div class="col-md-4"><label><?= t('نوعیت معامله') ?></label>
        <select name="sale_purchase" id="exeSp" class="form-select custom-bg-input">
          <option value="purchase" <?= $sp === 'purchase' ? 'selected' : '' ?>><?= t('خرید') ?></option>
          <option value="sale" <?= $sp === 'sale' ? 'selected' : '' ?>><?= t('فروش') ?></option>
        </select></div>
      <div class="col-md-4"><label><?= t('تاریخ') ?></label>
        <input type="date" name="date" value="<?= e($x['date']) ?>" class="form-control custom-bg-input"></div>

      <div class="col-md-12"><div class="text-danger fw-bold small" id="exeCurWarn" style="display:none">⚠ <?= t('هر دو ارز نباید یکسان باشد') ?></div></div>
      <div class="col-md-4"><label><?= t('خرید ارز') ?> <span class="text-danger">*</span></label>
        <select name="purchase_currency" id="exePCur" class="form-select custom-bg-input cur-select">
          <?php foreach ($currs as $c) { ?><option value="<?= e($c['code']) ?>" <?= (string)$x['purchase_currency'] === (string)$c['code'] ? 'selected' : '' ?>><?= e($c['name_fa']) ?></option><?php } ?>
        </select></div>
      <div class="col-md-4"><label><?= t('مبلغ خرید') ?></label>
        <input type="number" step="any" name="purchase_amount" id="exePAmt" value="<?= e($x['purchase_amount']) ?>" class="form-control custom-bg-input" placeholder="1000.00"></div>
      <div class="col-md-4"><label><?= t('ارز فروش') ?> <span class="text-danger">*</span></label>
        <select name="sale_currency" id="exeSCur" class="form-select custom-bg-input cur-select">
          <?php foreach ($currs as $c) { ?><option value="<?= e($c['code']) ?>" <?= (string)$x['sale_currency'] === (string)$c['code'] ? 'selected' : '' ?>><?= e($c['name_fa']) ?></option><?php } ?>
        </select></div>

      <div class="col-md-4"><label><?= t('مبلغ فروش') ?></label>
        <input type="number" step="any" name="sale_amount" id="exeSAmt" value="<?= e($x['sale_amount']) ?>" class="form-control custom-bg-input" placeholder="1000.00"></div>
      <input type="hidden" name="formula" id="exeFormula" value="<?= $formula === 'divide' ? 'divide' : 'multiply' ?>">
      <div class="col-md-4"><label><?= t('نرخ') ?></label>
        <input type="number" step="any" name="rate" id="exeRate" value="<?= e($x['rate']) ?>" class="form-control custom-bg-input" placeholder="1.00"></div>

      <div class="col-md-4"><label><?= t('نرخ بازار') ?> (D/Rate)</label>
        <input type="number" step="any" name="daily_rate" id="exeDailyRate" value="<?= e((float)($x['daily_rate'] ?? 0) ?: $rateDefault) ?>" class="form-control custom-bg-input" placeholder="0.00"></div>
      <div class="col-md-4"><label><?= t('مفاد/نقص') ?> <small class="text-muted">(<?= t('به ارز فروش') ?>)</small> <span class="badge" id="exeProfitBadge">—</span></label>
        <input type="text" id="exeProfitView" class="form-control custom-bg-input fw-bold" readonly value="0.00"></div>
      <div class="col-md-4"><label><?= t('مبلغ فروش در نرخ بازار') ?></label>
        <input type="text" id="exeSaleDefaultView" class="form-control custom-bg-input" readonly value="0.00"></div>

      <div class="col-md-4 exe-acc<?= $lockBuy ? ' pointer-none' : '' ?>" id="exeBuyAccCol"><label id="exeBuyAccLabel"><?= t('حساب خرید') ?></label>
        <select name="purchase_account" id="exeBuySel" class="form-select custom-bg-input acc-select" data-own="1"<?= $lockBuy ? ' disabled' : '' ?>>
          <?php if ((string)$pax === '') { ?><option value="" selected>— <?= t('انتخاب حساب مشتری') ?> —</option><?php } ?>
          <?php foreach ($buyList as $c) { ?><option value="<?= e($c['id']) ?>" <?= (string)$pax === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['code'].' ('.trim($c['firstname'].' '.$c['lastname']).')') ?></option><?php } ?>
        </select></div>
      <div class="col-md-4 exe-acc<?= $lockSale ? ' pointer-none' : '' ?>" id="exeSaleAccCol"><label id="exeSaleAccLabel"><?= t('حساب فروش') ?></label>
        <select name="sale_account" id="exeSaleSel" class="form-select custom-bg-input acc-select" data-own="1"<?= $lockSale ? ' disabled' : '' ?>>
          <?php if ((string)$sax === '') { ?><option value="" selected>— <?= t('انتخاب حساب مشتری') ?> —</option><?php } ?>
          <?php foreach ($saleList as $c) { ?><option value="<?= e($c['id']) ?>" <?= (string)$sax === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['code'].' ('.trim($c['firstname'].' '.$c['lastname']).')') ?></option><?php } ?>
        </select></div>
      <div class="col-md-4"><label><?= t('سند') ?></label>
        <input type="file" name="doc" class="form-control custom-bg-input">
        <?php if (!empty($x['doc'])) { ?><small><a href="<?= e($x['doc']) ?>" target="_blank"><?= t('سند فعلی') ?></a></small><?php } ?></div>
      <div class="col-md-12"><label><?= t('جزئیات') ?></label>
        <input type="text" name="description" value="<?= e($x['description']) ?>" class="form-control custom-bg-input" placeholder="<?= t('جزئیات') ?>"></div>
    </div>

    <div class="row alert alert-light-warning fade show p-3 m-0 mt-3" style="background:#ffb82222;border:1px solid #ffb82266;border-radius:8px">
      <div class="col-md-12 text-danger fw-bold">⚠ <?= t('لطفا معلومات مشتری را درج کنید! برای درج کردن معلومات مشتری تکمه بالا ( درج معلومات مشتری ) را فشار بدهید!') ?></div>
      <div class="col-md-12 small text-muted mt-1" id="exeLockHint"></div>
    </div>

    <div class="d-flex gap-2 mt-3">
      <?php if (can_write()) { ?><button type="submit" class="btn-submit-all" style="width:auto;padding-inline:30px">➤ <?= t('به روز رسانی') ?></button><?php } ?>
      <a class="btn-clear text-decoration-none" href="?page=exchange"><?= t('لغو') ?></a>
    </div>
  </form>
</div>
<script>
// ============================================================================
// ویرایش تبادله — همان منطق، همان قوانین و همان محاسبهٔ پاپ‌آپ ثبت تبادله.
// هیچ قاعده‌ای اینجا دوباره نوشته نشده: همه از موتور مشترک app.js می‌آید
//   SarafiEX.accRules(cfg, keep)   → نقد/ازحساب/مشتری‌به‌مشتری + قفل سمت شرکت
//   SarafiEX.calc(cfg, force, flg) → نرخ/فارمول/مبلغ سمت مقابل/مفاد‌ونقص
//   SarafiEX.balances(cfg)         → بیلانس زندهٔ دو حساب
//   SarafiEX.validateAccounts(...) → همان پیام‌های ثبت (سرور هم ex_validate دارد)
// ============================================================================
var EX_ACC_FIXED = <?= $accFixed ? 'true' : 'false' ?>;   // حساب‌های ردیف با قاعدهٔ حالت هم‌خوان شد؟
jQuery(function(){
  var X = window.SarafiEX;
  if(!X){                       // موتور مشترک نیامده: اگر app.js از کش قدیمی آمده، یک‌بار تازه بارگذاری کن
    var _h = document.getElementById('exeLockHint');
    var _tried = false; try { _tried = (sessionStorage.getItem('sarafiExRetry') === '1'); } catch(e){}
    if(!_tried){
      try { sessionStorage.setItem('sarafiExRetry','1'); } catch(e){}
      if(_h) _h.textContent = (window.T ? T('در حال بارگذاری دوبارهٔ موتور تبادله…') : 'reloading…');
      var _sc = document.createElement('script');
      _sc.src = 'assets/js/app.js?v=' + Date.now();
      _sc.onload = function(){ location.reload(); };
      document.body.appendChild(_sc);
      return;
    }
    if(_h) _h.textContent = (window.T ? T('موتور مشترک تبادله بارگذاری نشد — صفحه را با Ctrl+F5 دوباره باز کنید') : 'engine not loaded');
    return;
  }
  var el  = function(id){ return document.getElementById(id); };
  var TT  = window.T || function(s){ return s; };
  var CFG = {
    type:el('exeType'), sp:el('exeSp'), buy:el('exeBuySel'), sale:el('exeSaleSel'),
    colBuy:el('exeBuyAccCol'), colSale:el('exeSaleAccCol'),
    hint:el('exeLockHint'), typeHint:el('exeTypeHint'), hint2:el('exeFormulaHint'),
    pcur:el('exePCur'), scur:el('exeSCur'), buyBal:el('exeBuyBal'), saleBal:el('exeSaleBal'),
    pamt:el('exePAmt'), samt:el('exeSAmt'), rate:el('exeRate'), rateDefault:el('exeRateDefault'),
    dailyRate:el('exeDailyRate'), formula:el('exeFormula'), calcInput:el('exeCalcInput'),
    profitStatus:el('exeProfitStatus'), profitView:el('exeProfitView'), profitBadge:el('exeProfitBadge'),
    saleDefault:el('exeSaleDefault'), saleDefaultView:el('exeSaleDefaultView'),
    note: EX_ACC_FIXED ? TT('حساب‌های این ردیف با قاعدهٔ همین حالت هم‌خوان شد — طرف مقابل معامله حفظ شده است') : ''
  };
  // فلگ‌ها مثل پاپ‌آپ: نرخ/نرخ‌بازار/فارمول تا وقتی کاربر دستی عوض نکرده از نرخ اسعار می‌آید
  var flags = {
    rateRefresh:  (+((el('exeRate')||{}).value||0) <= 0),
    dailyRefresh: (+((el('exeDailyRate')||{}).value||0) <= 0),
    formulaRefresh:false
  };
  function apply(keep){ X.accRules(CFG, keep !== false); }          // قفل/لیست حساب‌ها (مقدار حفظ می‌شود)
  function calc(force){
    var f = flags; flags = {rateRefresh:false, dailyRefresh:false, formulaRefresh:false};
    return X.calc(CFG, force, f);
  }
  function bal(){ X.balances(CFG); }
  function pair(){ var a=el('exePCur').value, b=el('exeSCur').value; return !!(a&&b&&a!==b); }
  function curWarn(){ var w=el('exeCurWarn'); if(w) w.style.display = pair() ? 'none' : ''; }

  // ★ اتصال رویدادها با jQuery (مثل پاپ‌آپ ثبت) — نه addEventListener.
  //   دلیل: select2 مقدار را با jQuery trigger('change') عوض می‌کند و رویدادهای jQuery به
  //   addEventListener نمی‌رسند؛ با addEventListener تغییرات تا رفرش صفحه اعمال نمی‌شدند.
  //   jQuery delegation هم رویداد jQuery و هم رویداد بومی مرورگر را می‌گیرد.
  var $doc = jQuery(document);
  // ارز عوض شد → نرخ، نرخ بازار و جهت فارمول از نرخ اسعار + قواعد حساب‌ها
  $doc.on('change', '#exePCur,#exeSCur', function(){
    flags = {rateRefresh:true, dailyRefresh:true, formulaRefresh:true};
    curWarn(); apply(true); calc(); bal();
  });
  $doc.on('change', '#exeType,#exeSp', function(){ apply(true); calc(); bal(); });   // قوانین حساب‌ها همان لحظه
  $doc.on('change', '#exeFormula', function(){ flags.formulaRefresh=false; calc(); });
  $doc.on('input',  '#exePAmt', function(){ calc('sale_amount'); });      // تایپ مبلغ خرید → ضرب/تقسیم با نرخ
  $doc.on('input',  '#exeSAmt', function(){ calc('purchase_amount'); });  // تایپ مبلغ فروش → همان ضرب/تقسیم انتخاب‌شده
  $doc.on('input change', '#exeRate', function(){ flags.rateRefresh=false; calc(); });
  $doc.on('input change', '#exeDailyRate', function(){
    flags.dailyRefresh=false; flags.rateRefresh=false;
    el('exeRateDefault').value = +el('exeDailyRate').value || 0;
    calc();
  });
  $doc.on('change', '#exeBuySel,#exeSaleSel', function(){ apply(true); bal(); });

  // ثبت: همان اعتبارسنجی و همان پیام‌های پاپ‌آپ ثبت (سرور هم مستقل چک می‌کند)
  var form = el('exchangeEditForm');
  if(form){
    form.addEventListener('submit', function(ev){
      apply(true);                                     // حساب‌ها با قاعدهٔ همان حالت (طرف مقابل حفظ)
      var o = {
        ex_type: el('exeType').value, sale_purchase: el('exeSp').value,
        purchase_currency: el('exePCur').value, sale_currency: el('exeSCur').value,
        purchase_amount: el('exePAmt').value, sale_amount: el('exeSAmt').value,
        purchase_account: el('exeBuySel').value, sale_account: el('exeSaleSel').value
      };
      // ★ دقیقاً همان زنجیرهٔ اعتبارسنجی پاپ‌آپ ثبت: اول چک‌های فرم، بعد قواعد حساب‌ها
      var v = X.saveValidate(o);
      if(!v) v = X.normalizeAndValidate(o);
      if(v){
        ev.preventDefault();
        if(v.kind === 'warn'){ (window.warnPopup || function(m){ alert(m); })(v.msg); }
        else { (window.toast || function(m){ alert(m); })(v.msg, 'error'); }
        return;
      }
      // مقدارهای نرمال‌شده (و سمت قفل‌شده) صریح ارسال شوند — سلکت disabled در فرم ارسال نمی‌شود
      el('exeBuySel').value = o.purchase_account; el('exeSaleSel').value = o.sale_account;
      el('exeBuySel').disabled = false; el('exeSaleSel').disabled = false;
    });
  }

  // اجرای اولیه
  curWarn(); apply(true); X.profitPaint(CFG); bal(); // بدون محاسبه مجدد مبالغ ذخیره‌شده
  // بعد از آماده‌شدن کامل صفحه (ساخت select2 ها) یک بار دیگر — سبک و بی‌هزینه (بدون ساخت دوباره)
  window.addEventListener('load', function(){ apply(true); bal(); });
});
</script>
