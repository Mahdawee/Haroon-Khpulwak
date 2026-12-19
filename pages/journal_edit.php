<div class="crumbs"><a href="?page=journal" class="text-decoration-none"><?= t('روزنامچه') ?></a> | <b><?= t('ویرایش') ?></b></div>
<?php
// =====================================================================
// ویرایش ورودی روزنامچه — عیناً مثل mastersoft (rs/views/journal/edit.php)
//   تاریخ | نوع ورودی (بنام/جمع) | حساب | نوع (ساده/تبادل) | جزئیات
//   ساده:   واحد پول + مبلغ
//   تبادل:  نرخ + ارز برد/مبلغ برد + ارز رسید/مبلغ رسید
//   + بکس صورتی «مشکوک / کمیشن» با متن هشدار و «به روز رسانی»
// =====================================================================
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT j.*, c.code, c.firstname, c.lastname FROM journal_entries j LEFT JOIN customers c ON c.id=j.account_id WHERE j.id=?");
$st->execute([$id]);
$r = $st->fetch(PDO::FETCH_ASSOC);
if (!$r) { echo '<div class="filter-card text-center">'.t('ورودی یافت نشد').'</div>'; return; }
$jt = (string)($r['journal_type'] ?? 'simple'); if ($jt === '') $jt = 'simple';
$cur = (string)$r['currency'];
$paidCur = (string)($r['paid_currency'] ?? '');  $paidAmt = (float)($r['paid_amount'] ?? 0);
$recCur  = (string)($r['recieved_currency'] ?? ''); $recAmt = (float)($r['recieved_amount'] ?? 0);
if ($jt === 'simple') { // تایپ ساده: دو طرف از نوع ورودی
  if ((string)$r['trans_type'] === 'credit') { $recCur = $cur; $recAmt = (float)$r['amount']; }
  else { $paidCur = $cur; $paidAmt = (float)$r['amount']; }
}
$updated = isset($_GET['updated']);
$ro = !can_write(); // viewer = فقط خواندن (مثل user_access mastersoft)
?>
<?php if ($updated) { ?><div data-toast="success" data-toast-params="updated" class="alert alert-success py-2"><?= t('اطلاعات ورودی با موفقیت به روز شد.') ?></div><?php } ?>
<div class="list-card">
  <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
    <h3 class="list-title"><?= t('ویرایش ورودی') ?></h3>
    <div class="d-flex gap-2">
      <a class="btn-cols text-decoration-none" target="_blank" href="?page=journal_voucher&id=<?= (int)$r['id'] ?>">🖨 <?= t('فاکتور بنام / جمع') ?></a>
      <a class="btn-cols text-decoration-none" href="?page=journal">← <?= t('لیست روزنامه') ?></a>
    </div>
  </div>

  <form id="journalEditForm" method="post" action="api/journal_entry.php">
    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
    <input type="hidden" name="redirect" value="1">
    <input type="hidden" name="mashkok" value="<?= jflag($r['mashkok'] ?? 0) ? '1' : '' ?>" id="jeMashkokHidden">
    <input type="hidden" name="comm" value="<?= jflag($r['comm'] ?? 0) ? '1' : '' ?>" id="jeCommHidden">

    <div class="row g-2">
      <div class="col-md-4"><label><?= t('تاریخ') ?></label>
        <input type="date" name="date" value="<?= e($r['date']) ?>" class="form-control custom-bg-input" required></div>
      <div class="col-md-4"><label><?= t('نوع ورودی') ?></label>
        <select name="trans_type" class="form-select custom-bg-input">
          <option value="debit"  <?= $r['trans_type'] === 'debit'  ? 'selected' : '' ?>><?= t('بنام') ?></option>
          <option value="credit" <?= $r['trans_type'] === 'credit' ? 'selected' : '' ?>><?= t('جمع') ?></option>
        </select></div>
      <div class="col-md-4"><label><?= t('حساب') ?></label>
        <select name="account_id" class="form-select custom-bg-input acc-select" required>
          <option value="">--<?= t('انتخاب') ?>--</option>
          <?php foreach (db()->query("SELECT id,code,firstname,lastname FROM customers ORDER BY CAST(code AS INTEGER), code LIMIT 5000")->fetchAll(PDO::FETCH_ASSOC) as $c) { ?>
            <option value="<?= e($c['id']) ?>" <?= $c['id'] === $r['account_id'] ? 'selected' : '' ?>><?= e($c['code'].' ('.trim($c['firstname'].' '.$c['lastname']).')') ?></option>
          <?php } ?>
        </select></div>

      <div class="col-md-4"><label><?= t('نوع ورودی') ?></label>
        <select name="journal_type" id="jeType" class="form-select custom-bg-input">
          <option value="simple"   <?= $jt === 'simple'   ? 'selected' : '' ?>><?= t('ساده') ?></option>
          <option value="exchange" <?= $jt === 'exchange' ? 'selected' : '' ?>><?= t('تبادل') ?></option>
        </select></div>
      <div class="col-md-8"><label><?= t('جزئیات') ?></label>
        <input type="text" name="description" value="<?= e($r['description']) ?>" class="form-control custom-bg-input" placeholder="<?= t('جزئیات') ?>"></div>
    </div>

    <!-- ساده -->
    <div class="row g-2 mt-1" id="jeSimpleRow" style="<?= $jt === 'exchange' ? 'display:none' : '' ?>">
      <div class="col-md-6"><label><?= t('واحد پول') ?></label>
        <select name="currency" class="form-select custom-bg-input cur-select">
          <option value="">--<?= t('انتخاب') ?>--</option>
          <?php foreach (currency_list() as $c) { ?>
            <option value="<?= e($c['code']) ?>" <?= $cur === $c['code'] ? 'selected' : '' ?>><?= e($c['name_fa']) ?></option>
          <?php } ?>
        </select></div>
      <div class="col-md-6"><label><?= t('مبلغ') ?></label>
        <input type="number" step="any" name="amount" value="<?= $jt === 'simple' ? e($r['amount']) : '' ?>" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div>
    </div>

    <!-- تبادل -->
    <div id="jeExchangeRow" style="<?= $jt === 'simple' ? 'display:none' : '' ?>">
      <div class="row g-2 mt-1">
        <div class="col-md-4"><label><?= t('نرخ') ?></label>
          <input type="number" step="any" name="rate" id="jeRate" value="<?= (float)($r['rate'] ?? 0) ?: '' ?>" class="form-control custom-bg-input" placeholder="<?= t('نرخ') ?>"></div>
        <div class="col-md-4"><label><?= t('فارمول') ?></label><input type="hidden" name="formula" id="jeFormula" value="<?= $jeFv ?>">
      </div>
      <?php /* مثل پاپ‌آپ: جمع → مبلغ رسید در نخست | بنام → مبلغ برد در نخست */ ?>
      <div class="ex-sides mt-1" id="jeSides">
        <div class="ex-side" id="jePaidBlock">
          <div class="ex-side-head"><span class="ex-side-num" id="jePaidNum">۱</span><b><?= t('طرف برد') ?></b> <small class="text-muted" id="jePaidTag"></small></div>
          <div class="row g-2">
          <div class="col-6"><label><?= t('ارز برد') ?></label>
            <select name="paid_currency" class="form-select custom-bg-input cur-select">
              <option value="">--<?= t('انتخاب') ?>--</option>
              <?php foreach (currency_list() as $c) { ?>
                <option value="<?= e($c['code']) ?>" <?= $paidCur === $c['code'] ? 'selected' : '' ?>><?= e($c['name_fa']) ?></option>
              <?php } ?>
            </select></div>
          <div class="col-6"><label><?= t('مبلغ برد') ?></label>
            <input type="number" step="any" name="paid_amount" id="jePaidAmt" value="<?= $paidAmt ?: '' ?>" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div>
          </div>
        </div>
        <div class="ex-side" id="jeRecBlock">
          <div class="ex-side-head"><span class="ex-side-num" id="jeRecNum">۲</span><b><?= t('طرف رسید') ?></b> <small class="text-muted" id="jeRecTag"></small></div>
          <div class="row g-2">
          <div class="col-6"><label><?= t('ارز رسید') ?></label>
            <select name="recieved_currency" class="form-select custom-bg-input cur-select">
              <option value="">--<?= t('انتخاب') ?>--</option>
              <?php foreach (currency_list() as $c) { ?>
                <option value="<?= e($c['code']) ?>" <?= $recCur === $c['code'] ? 'selected' : '' ?>><?= e($c['name_fa']) ?></option>
              <?php } ?>
            </select></div>
          <div class="col-6"><label><?= t('مبلغ رسید') ?></label>
            <input type="number" step="any" name="recieved_amount" id="jeRecAmt" value="<?= $recAmt ?: '' ?>" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- بکس مشکوک / کمیشن (صورتی مثل mastersoft) -->
    <div class="row alert alert-light-danger fade show p-3 m-0 mt-3" style="background:#f64e6026;border:1px solid #f64e6055;border-radius:8px">
      <div class="col-md-12">
        <div class="row">
          <div class="col-md-4"><label class="form-check">
            <input type="checkbox" class="form-check-input" id="jeMashkok" <?= jflag($r['mashkok'] ?? 0) ? 'checked' : '' ?>>
            <span class="form-check-label text-danger fw-bold"><?= t('همین معامله مشکوک است؟') ?></span></label></div>
          <div class="col-md-4"><label class="form-check">
            <input type="checkbox" class="form-check-input" id="jeComm" <?= jflag($r['comm'] ?? 0) ? 'checked' : '' ?>>
            <span class="form-check-label text-danger fw-bold"><?= t('همین معامله مربوط کمیشن است؟') ?></span></label></div>
          <div class="col-md-4"><span class="text-danger small"><?= t('اگر همین معامله مشکوک است لطفا چیک مارک کنید و اگر همین برد/رسید مربوط کمیشن شرکت است لطفا کمیشن را چیک مارک کنین') ?></span></div>
        </div>
      </div>
    </div>

    <div class="d-flex gap-2 mt-3">
<?php if($ro){ ?>
      <span class="text-danger fw-bold"><?= t('فقط خواندن') ?></span>
<?php } else { ?>
      <button type="submit" class="btn-submit-all" style="width:auto;padding-inline:28px"><?= t('به روز رسانی') ?></button>
<?php } ?>
      <a class="btn-clear text-decoration-none" href="?page=journal"><?= t('پاک') ?></a>
    </div>
  </form>
</div>
<script>
(function(){
  if(<?= $ro?'true':'false' ?>) { document.querySelectorAll('#journalEditForm input,#journalEditForm select').forEach(function(el){ el.disabled=true; }); }
  // ★ مبنا = «آخرین طرفی که تایپ شد» (عین پاپ‌آپ ثبت): هر دو طرف قابل تایپ است و طرف مقابل
  //   با نرخ ×/÷ می‌شود. پیش‌فرض (قبل از تایپ): جمع → رسید مبناست | بنام → برد مبناست.
  var jeLastSide = '';   // 'paid' | 'rec' | ''
  function jeType(){ var n=document.querySelector('#journalEditForm [name=trans_type]'); return (n&&n.value==='credit')?'credit':'debit'; }
  function jeBase(){
    if(jeLastSide==='paid'||jeLastSide==='rec') return jeLastSide;
    return jeType()==='credit' ? 'rec' : 'paid';
  }
  function jePaint(){
    var b=jeBase();
    document.getElementById('jePaidAmt').readOnly = false;
    document.getElementById('jeRecAmt').readOnly = false;
    document.getElementById('jePaidTag').textContent = (b==='paid') ? '(<?= t('ورودی') ?>)' : '(<?= t('محاسبه خودکار') ?>)';
    document.getElementById('jeRecTag').textContent  = (b==='rec')  ? '(<?= t('ورودی') ?>)' : '(<?= t('محاسبه خودکار') ?>)';
  }
  function jeToggle(){
    var ex = document.getElementById('jeType').value==='exchange';
    document.getElementById('jeSimpleRow').style.display   = ex?'none':'';
    document.getElementById('jeExchangeRow').style.display = ex?'':'none';
    if(ex){ jeLastSide=''; jeSideOrder(); }   // مثل پاپ‌آپ: فقط نمایش — بدون محاسبه (مقادیر ذخیره‌شده مقدس است)
  }
  function jeSideOrder(){
    var credit = jeType()==='credit';
    var row=document.getElementById('jeSides');
    if(!row) return;
    var paid=document.getElementById('jePaidBlock'), rec=document.getElementById('jeRecBlock');
    if(credit){ row.appendChild(rec); row.appendChild(paid); } else { row.appendChild(paid); row.appendChild(rec); }
    var first = credit ? rec : paid, second = credit ? paid : rec;
    first.classList.add('ex-first'); second.classList.remove('ex-first');
    document.getElementById('jePaidNum').textContent = credit ? '۲' : '۱';
    document.getElementById('jeRecNum').textContent  = credit ? '۱' : '۲';
    jePaint();
  }
  function jeCalc(){
    jePaint();
    var rate = parseFloat(document.getElementById('jeRate').value)||0; if(!rate) return;
    var mult = document.getElementById('jeFormula').value!=='divide';
    if(jeBase()==='rec'){   // ورودی: رسید → برد = رسید ×|÷ نرخ
      var a=parseFloat(document.getElementById('jeRecAmt').value)||0; if(!a) return;
      // مبنای عدد ورودی: تایپ رسید → برد با جهت معکوس formula
      document.getElementById('jePaidAmt').value = Math.round((mult? a/rate : a*rate)*100)/100;
    } else {                // ورودی: برد → رسید = برد ×|÷ نرخ
      var b=parseFloat(document.getElementById('jePaidAmt').value)||0; if(!b) return;
      document.getElementById('jeRecAmt').value = Math.round((mult? b*rate : b/rate)*100)/100;
    }
  }
  // جفت ارز عوض شد → نرخ+فارمول از نرخ بازار تازه می‌شود (مثل صفحه ویرایش تبادله)؛
  // در غیر این صورت نرخ ذخیره‌شده دست‌نخورده می‌ماند — حتی خالی.
  function jePairRefresh(){
    var X = window.SarafiEX;
    if(!X || typeof X.marketRate!=='function' || typeof X.autoFormula!=='function') return;
    var f = document.getElementById('journalEditForm');
    var pc = f.querySelector('[name=paid_currency]').value||'', rc = f.querySelector('[name=recieved_currency]').value||'';
    if(!(pc&&rc&&pc!==rc)) return;
    var m = X.marketRate(pc,rc);
    if(m>0){ document.getElementById('jeRate').value = m; document.getElementById('jeFormula').value = X.autoFormula(pc,rc); }
    else   { document.getElementById('jeRate').value = ''; }
  }
  // ★ با jQuery (مثل پاپ‌آپ/ویرایش تبادله): select2 تغییرات را با jQuery trigger می‌کند و به addEventListener نمی‌رسد
  var $doc = jQuery(document);
  $doc.on('change', '#jeType', jeToggle);
  $doc.on('change', '#journalEditForm [name=trans_type]', function(){ jeLastSide=''; jeSideOrder(); jeCalc(); });
  $doc.on('change', '#journalEditForm [name=paid_currency],#journalEditForm [name=recieved_currency]', function(){ jePairRefresh(); jeCalc(); });
  $doc.on('input', '#jePaidAmt', function(){ jeLastSide='paid'; jeCalc(); });
  $doc.on('input', '#jeRecAmt',  function(){ jeLastSide='rec';  jeCalc(); });
  $doc.on('input change', '#jeRate,#jeFormula', jeCalc);
  // اول‌بار: فقط نمایش — بدون محاسبه و بدون دست‌کاری نرخ (مقادیر ذخیره‌شده مقدس است)
  jeToggle(); jeSideOrder();
  var mk=document.getElementById('jeMashkok'); if(mk) mk.addEventListener('change',function(){ document.getElementById('jeMashkokHidden').value=this.checked?'1':''; });
  var cm=document.getElementById('jeComm'); if(cm) cm.addEventListener('change',function(){ document.getElementById('jeCommHidden').value=this.checked?'1':''; });
})();
</script>
