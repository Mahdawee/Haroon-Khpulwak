<!-- JOURNAL (بنام/جمع) : MULTI-ENTRY -->
<div class="modal fade" id="journalModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content custom-popup">
<div class="modal-header"><h4 class="popup-title"><?= t('مطلب ثبت شده در روزنامه، قلم روزنامه، دفتر روزنامه') ?></h4><button class="popup-close" data-bs-dismiss="modal">✕</button></div>
<div class="modal-body">
<form id="journalForm" onsubmit="return false">
<div class="row g-2 align-items-end mb-2">
<div class="col-md-4"><span class="bal-label"><?= t('موجودی حساب جمع') ?></span> <span class="bal-value" id="jCreditBal">—</span></div>
<div class="col-md-4"><span class="bal-label"><?= t('موجودی حساب بنام') ?></span> <span class="bal-value" id="jDebitBal">—</span></div>
<div class="col-md-4 text-start"><button type="button" class="btn btn-outline-success btn-sm fw-bold" id="journalQuickCustToggle">⊕ <?= t('ثبت سریع مشتری') ?></button></div>
</div>
<div id="journalQuickCustPanel" class="sec-box" style="display:none">
<div class="sec-box-title"><?= t('مشتری جدید (سریع) — بدون بستن این پنجره') ?></div>
<div class="row g-2">
<div class="col-md-3"><label><?= t('نام') ?> *</label><input id="jqFirstname" class="form-control custom-bg-input" placeholder="<?= t('نام') ?>"></div>
<div class="col-md-3"><label><?= t('نام خانوادگی') ?></label><input id="jqLastname" class="form-control custom-bg-input" placeholder="<?= t('نام خانوادگی') ?>"></div>
<div class="col-md-3"><label><?= t('شماره تماس') ?></label><input id="jqPhone" class="form-control custom-bg-input" placeholder="<?= t('شماره تماس') ?>"></div>
<div class="col-md-3"><label><?= t('ادرس') ?></label><input id="jqAddress" class="form-control custom-bg-input" placeholder="<?= t('ادرس') ?>"></div>
</div>
<div class="row g-2 mt-1">
<div class="col-md-6"><label><?= t('نمبر حساب') ?> (<?= t('خالی = خودکار') ?>)</label><input id="jqAccountNo" class="form-control custom-bg-input fw-bold" placeholder="<?= e(next_customer_code()) ?>"></div>
<div class="col-md-6"><label><?= t('نوعیت مشتری') ?></label><select id="jqCtype" class="form-select custom-bg-input">
<?php foreach(customer_types() as $k=>$ct){ echo "<option value='".e($k)."'".($k==='general'?' selected':'').">".e($ct)."</option>"; } ?>
</select></div>
</div>
<div class="d-flex gap-2 mt-2">
<button type="button" class="btn btn-submit-all flex-grow-1" id="journalQuickCustSave"><?= t('ثبت مشتری و انتخاب در حساب') ?></button>
<button type="button" class="btn btn-clear" id="journalQuickCustCancel"><?= t('لغو') ?></button>
</div>
<small class="text-muted d-block mt-1"><?= t('کود حساب به‌صورت خودکار و مسلسل داده می‌شود؛ بعد از ثبت، همین مشتری در فیلد «حساب» انتخاب می‌گردد.') ?></small>
</div>
<div class="row g-2">
<div class="col-md-4"><label><?= t('تاریخ') ?></label><input name="date" type="date" class="form-control custom-bg-input" value="<?= today() ?>"></div>
<div class="col-md-4"><label><?= t('تایپ کردن') ?></label><select name="trans_type" class="form-select custom-bg-input"><option value="debit"><?= t('بنام') ?></option><option value="credit"><?= t('جمع') ?></option></select></div>
<div class="col-md-4"><label><?= t('حساب') ?></label><select name="account_id" class="form-select custom-bg-input acc-select"></select></div>
<div class="col-md-4 je-simple"><label><?= t('واحد پول') ?></label><select name="currency" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-md-4 je-simple"><label><?= t('مبلغ') ?></label><input name="amount" type="number" step="any" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div>
<div class="col-md-4"><label><?= t('شرح') ?></label><input name="description" class="form-control custom-bg-input" placeholder="<?= t('شرح') ?>"></div>
<div class="col-md-4"><label><?= t('نوع ورودی') ?></label><select name="journal_type" class="form-select custom-bg-input" id="jJournalType">
<option value="simple"><?= t('ساده') ?></option><option value="exchange"><?= t('تبادل') ?></option></select></div>
</div>
<div class="row g-2 mt-1 je-ex" style="display:none">
<div class="col-md-4"><label><?= t('نرخ') ?></label><input name="rate" id="jRate" type="number" step="any" class="form-control custom-bg-input" placeholder="<?= t('نرخ') ?>"></div>
<input type="hidden" name="formula" id="jFormula" value="multiply">
</div>
<?php /* نوع ورودی: جمع → مبلغ رسید در نخست | بنام → مبلغ برد در نخست (مطابق mastersoft)
         طرف دوم خودکار از نرخ محاسبه می‌شود و قابل نوشتن نیست */ ?>
<div class="je-ex ex-sides mt-1" style="display:none" id="jExSides">
<div class="ex-side" id="jPaidBlock">
  <div class="ex-side-head"><span class="ex-side-num" id="jPaidNum">۱</span><b><?= t('طرف برد') ?></b> <small class="text-muted" id="jPaidTag"></small></div>
  <div class="row g-2">
    <div class="col-6"><label><?= t('ارز برد') ?></label><select name="paid_currency" class="form-select custom-bg-input cur-select allow-empty"></select></div>
    <div class="col-6"><label><?= t('مبلغ برد') ?></label><input name="paid_amount" id="jPaidAmt" type="number" step="any" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div>
  </div>
</div>
<div class="ex-side" id="jRecBlock">
  <div class="ex-side-head"><span class="ex-side-num" id="jRecNum">۲</span><b><?= t('طرف رسید') ?></b> <small class="text-muted" id="jRecTag"></small></div>
  <div class="row g-2">
    <div class="col-6"><label><?= t('ارز رسید') ?></label><select name="recieved_currency" class="form-select custom-bg-input cur-select allow-empty"></select></div>
    <div class="col-6"><label><?= t('مبلغ رسید') ?></label><input name="recieved_amount" id="jRecAmt" type="number" step="any" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div>
  </div>
</div>
</div>
<div class="je-ex" style="display:none"><small class="text-muted d-block" id="jSideHint"></small></div>
<div class="warn-row mt-2"><div class="row">
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="mashkok" class="form-check-input" id="jMash"><label for="jMash" class="form-check-label"><?= t('همین معامله مشکوک است؟') ?></label></div></div>
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="comm" class="form-check-input" id="jComm"><label for="jComm" class="form-check-label"><?= t('همین معامله مربوط کمیشن است؟') ?></label></div></div>
</div></div>
<button id="journalAdd" class="btn btn-add-list w-100 mt-3"><?= t('افزودن به لیست') ?></button>
</form>
<div class="table-responsive mt-2"><table class="table table-bordered staging-table" id="journalStagingTable">
<thead><tr><th><?= t('تایپ کردن') ?></th><th><?= t('حساب') ?></th><th><?= t('واحد پول') ?></th><th><?= t('مبلغ') ?></th><th><?= t('نرخ') ?></th><th><?= t('ارز برد') ?></th><th><?= t('مبلغ برد') ?></th><th><?= t('ارز رسید') ?></th><th><?= t('مبلغ رسید') ?></th><th><?= t('شرح') ?></th><th><?= t('انجام') ?></th></tr></thead>
<tbody id="journalStaging"></tbody></table></div>
<button id="journalSave" class="btn btn-submit-all w-100"><?= t('ثبت') ?></button>
</div></div></div></div>

<!-- TRANSACTION (انتقالات) : MULTI-ENTRY -->
<div class="modal fade" id="transactionModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content custom-popup">
<div class="modal-header"><h4 class="popup-title"><?= t('ورود معامله') ?></h4><button class="popup-close" data-bs-dismiss="modal">✕</button></div>
<div class="modal-body">
<form id="transForm" onsubmit="return false">
<div class="row g-2 align-items-end mb-2">
<div class="col-md-6"><span class="bal-label"><?= t('موجودی حساب بنام') ?></span> <span class="bal-value" id="tFromBal">—</span></div>
<div class="col-md-6"><span class="bal-label"><?= t('موجودی حساب جمع') ?></span> <span class="bal-value" id="tToBal">—</span></div>
</div>
<div class="row g-2">
<div class="col-md-3"><label><?= t('تاریخ') ?></label><input name="date" type="date" value="<?= today() ?>" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('معامله #') ?> <span class="text-danger">*</span></label><input name="trans_num" class="form-control custom-bg-input" value="<?= rand(26970,26999) ?>" required></div>
<div class="col-md-3"><label><?= t('کمیشن حساب برد') ?></label><input name="from_comm" type="number" step="any" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('کمیشن حساب رسید') ?></label><input name="to_comm" type="number" step="any" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('واحد پول') ?></label><select name="currency" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-md-3"><label><?= t('مبلغ') ?></label><input name="amount" type="number" step="any" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div>
<div class="col-md-3"><label><?= t('بنام از حساب مشتری') ?></label><select name="from_account" class="form-select custom-bg-input acc-select"></select></div>
<div class="col-md-3"><label><?= t('جمع به حساب مشتری') ?></label><select name="to_account" class="form-select custom-bg-input acc-select"></select></div>
<div class="col-md-9"><label><?= t('تفصیلات') ?></label><input name="description" class="form-control custom-bg-input" placeholder="<?= t('تفصیلات') ?>"></div>
<div class="col-md-3"><div class="form-check mt-4"><input type="checkbox" name="mashkok" class="form-check-input" id="tMash"><label class="form-check-label text-danger fw-bold" for="tMash"><?= t('مشکوک؟') ?></label></div></div>
</div>
<button id="transAdd" class="btn btn-add-list w-100 mt-3"><?= t('اضافه نمودن به لیست') ?></button>
</form>
<div class="d-flex align-items-center gap-2 mt-2 mb-1">
  <label for="transGroupBy" class="mb-0 fw-bold"><?= t('گروه به اساس') ?>:</label>
  <select id="transGroupBy" class="form-select pill-input" style="max-width:190px">
    <option value=""><?= t('بدون گروه (ترتیب ثبت)') ?></option>
    <option value="from_account"><?= t('بنام‌حساب') ?></option>
    <option value="to_account"><?= t('جمع‌حساب') ?></option>
    <option value="currency"><?= t('ارز') ?></option>
  </select>
</div>
<div class="table-responsive"><table class="table table-bordered staging-table"><thead><tr><th><?= t('ترانس#') ?></th><th><?= t('واحد پول') ?></th><th><?= t('بنام حساب') ?></th><th><?= t('مبلغ بنام') ?></th><th><?= t('کمیشن برد') ?></th><th><?= t('جمع حساب') ?></th><th><?= t('مبلغ جمع') ?></th><th><?= t('کمیشن رسید') ?></th><th><?= t('انجام دادن') ?></th></tr></thead><tbody id="transStaging"></tbody></table></div>
<div class="d-flex justify-content-around totals-row rounded p-2"><span><?= t('توتل بنام مشتری:') ?> <b id="transDebitTotal">0</b></span><span><?= t('توتل جمع مشتری:') ?> <b id="transCreditTotal">0</b></span></div>
<button id="transSave" class="btn btn-submit-all w-100 mt-2"><?= t('ثبت') ?></button>
</div></div></div></div>

<!-- SENT HAWALA : MULTI-ENTRY -->
<div class="modal fade" id="sentHawalaModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content custom-popup">
<div class="modal-header"><h4 class="popup-title"><?= t('ورودی حواله های ارسال شده') ?></h4><button class="popup-close" data-bs-dismiss="modal">✕</button></div>
<div class="modal-body">
<form id="sentForm" onsubmit="return false">
<input type="hidden" name="id" id="sentEditId" value="">
<div class="row g-2">
<div class="col-md-3"><label><?= t('تبادله/ساده؟') ?></label><select name="hawala_is_rate" class="form-select custom-bg-input"><option value="simple"><?= t('ساده') ?></option><option value="exchange"><?= t('تبادله') ?></option></select></div>
<div class="col-md-3"><label><?= t('حسابی/نقده؟') ?></label><select name="sent_type" id="sentTypeSel" class="form-select custom-bg-input"><option value="sent_hawala_cash"><?= t('نقده') ?></option><option value="sent_hawala_account"><?= t('حساب') ?></option></select><small class="text-muted d-block" id="sentTypeHint">نقد: فقط شرکت + کیش ✓ | حساب: همه مشتریان، بدون کیش</small></div>
<div class="col-md-3"><label><?= t('تاریخ') ?></label><input name="date" type="date" value="<?= today() ?>" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('نمبرحواله') ?> <span class="text-danger">*</span></label><input name="hawala_num" class="form-control custom-bg-input" value="1" required><small class="text-muted d-block"><?= t('آخرین نمبرحواله همان نمایندگی + ۱') ?></small></div>
<div class="col-md-6 hawala-simple-col"><div class="sec-box"><div class="sec-box-title"><?= t('مبلغ گرفته شده از مشتری برای حواله کردن') ?></div>
<div class="row g-2"><div class="col-6"><label><?= t('ارز ارسال شده') ?></label><select name="send_currency" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-6"><label><?= t('مبلغ ارسالی') ?></label><input name="send_amount" type="number" step="any" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div></div></div></div>
<div class="col-md-6 hawala-ex-col d-none"><div class="sec-box"><div class="sec-box-title"><?= t('مبلغ تبادله شده برای اجرا نمودن') ?></div>
<div class="row g-2"><div class="col-6"><label><?= t('ارز تبادله') ?> <span class="text-danger">*</span></label><select name="rec_currency" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-6"><label><?= t('مبلغ تبادله شده') ?></label><input name="rec_amount" type="number" step="any" class="form-control custom-bg-input" placeholder="<?= t('مبلغ') ?>"></div>
<div class="col-6 ex-only d-none"><label><?= t('نرخ') ?> <span class="text-danger">*</span></label><input name="rate" type="number" step="any" class="form-control custom-bg-input" placeholder="0.00"></div>
<input type="hidden" name="formula" id="sentFormula" value="multiply"></div></div></div>
<div class="col-md-6"><label><?= t('از کجا') ?></label><select name="from_account" id="sentFromSel" class="form-select custom-bg-input acc-select"></select></div>
<div class="col-md-6"><label><?= t('به کجا') ?></label><select name="to_account" id="sentToSel" class="form-select custom-bg-input acc-select"></select><small class="text-muted d-block" id="sentToHint"><?= t('فقط نمایندگی حواله‌جات — نمبرحواله هر نمایندگی جداگانه') ?></small></div>
<div class="col-md-3"><label><?= t('ارز کمیشن رسید') ?></label><select name="cr_comm_cur" class="form-select custom-bg-input cur-select allow-empty"></select></div>
<div class="col-md-3"><label><?= t('مبلغ کمیشن رسید') ?></label><input name="cr_comm" type="number" step="any" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('ارز کمیشن برد') ?></label><select name="dr_comm_cur" class="form-select custom-bg-input cur-select allow-empty"></select></div>
<div class="col-md-3"><label><?= t('مبلغ کمیشن برد') ?></label><input name="dr_comm" type="number" step="any" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('نام فرستنده') ?></label><input name="sender" class="form-control custom-bg-input" list="custNames" required></div>
<div class="col-md-3"><label><?= t('نام گیرنده') ?></label><input name="receiver" class="form-control custom-bg-input" list="custNames" required></div>
<div class="col-md-3"><label><?= t('ولایت') ?></label><input name="province" class="form-control custom-bg-input" placeholder="<?= t('ولایت') ?>"></div>
<div class="col-md-3"><label><?= t('جزئیات') ?></label><input name="description" class="form-control custom-bg-input" placeholder="<?= t('جزئیات') ?>"></div>
</div>
<button id="sentAdd" class="btn btn-add-list w-100 mt-3"><?= t('اضافه نمودن به لیست') ?></button>
</form>
<div class="table-responsive mt-2" id="sentStagingWrap"><table class="table table-bordered staging-table"><thead><tr><th><?= t('تاریخ') ?></th><th><?= t('نمبرحواله') ?></th><th><?= t('نوعیت') ?></th><th><?= t('فرستنده') ?></th><th><?= t('گیرنده') ?></th><th><?= t('مبلغ ارسال') ?></th><th><?= t('نرخ') ?></th><th><?= t('مبلغ تبادله') ?></th><th><?= t('از حساب') ?></th><th><?= t('به حساب') ?></th><th class="no-print"><?= t('انجام دادن') ?></th></tr></thead><tbody id="sentStaging"></tbody></table></div>
<div class="d-flex justify-content-around totals-row rounded p-2 mt-2">
<span><?= t('جمع مبلغ ارسال:') ?> <b id="sentTotals">—</b></span>
<span><?= t('تعداد موارد:') ?> <b id="sentCount">0</b></span>
</div>
<button id="sentSave" class="btn btn-submit-all w-100 mt-2"><?= t('ثبت') ?></button>
</div></div></div></div>

<!-- RECEIVED HAWALA : MULTI-ENTRY -->
<div class="modal fade" id="recHawalaModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content custom-popup">
<div class="modal-header"><h4 class="popup-title"><?= t('ورودی حواله های دریافتی') ?></h4><button class="popup-close" data-bs-dismiss="modal">✕</button></div>
<div class="modal-body">
<form id="recForm" onsubmit="return false">
<input type="hidden" name="id" id="recEditId" value="">
<div class="row g-2">
<div class="col-md-3"><label><?= t('نوعیت') ?></label><select name="hawala_is_rate" class="form-select custom-bg-input"><option value="simple"><?= t('ساده') ?></option><option value="exchange"><?= t('تبادله') ?></option></select></div>
<div class="col-md-3"><label><?= t('نوعیت') ?></label><select name="rec_type" id="recTypeSel" class="form-select custom-bg-input"><option value="rec_hawala_without_account"><?= t('نقده') ?></option><option value="rec_hawala_with_account"><?= t('ازحساب') ?></option></select><small class="text-muted d-block">پیش‌فرض: نقده | اجرا نقد به شرکت=خروج از دخل (کیش −)</small></div>
<div class="col-md-3"><label><?= t('نمبرحواله') ?> <span class="text-danger">*</span></label><input name="hawala_num" value="1" class="form-control custom-bg-input" required><small class="text-muted d-block"><?= t('آخرین نمبرحواله همان نمایندگی + ۱') ?></small></div>
<div class="col-md-3"><label><?= t('تاریخ') ?></label><input name="date" type="date" value="<?= today() ?>" class="form-control custom-bg-input"></div>
<div class="col-md-6 hawala-simple-col"><div class="sec-box"><div class="sec-box-title"><?= t('مبلغ دریافتی برای اجرا نمودن') ?></div>
<div class="row g-2"><div class="col-6"><label><?= t('ارز دریافتی') ?></label><select name="send_currency" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-6"><label><?= t('مبلغ دریافتی') ?></label><input name="send_amount" type="number" step="any" placeholder="1000.00" class="form-control custom-bg-input"></div></div></div></div>
<div class="col-md-6 hawala-ex-col d-none"><div class="sec-box"><div class="sec-box-title"><?= t('مبلغ تبادله شده برای اجرا نمودن') ?></div>
<div class="row g-2"><div class="col-6"><label><?= t('ارز تبادله') ?></label><select name="rec_currency" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-6"><label><?= t('مبلغ تبادله') ?></label><input name="rec_amount" type="number" step="any" placeholder="1000.00" class="form-control custom-bg-input"></div>
<input type="hidden" name="formula" id="recFormula" value="divide">
<div class="col-6 ex-only d-none"><label><?= t('نرخ') ?></label><input name="rate" type="number" step="any" class="form-control custom-bg-input" placeholder="10"></div></div></div></div>
<div class="col-md-6"><label><?= t('از نمایندگی') ?></label><select name="from_account" id="recFromSel" class="form-select custom-bg-input acc-select"></select><small class="text-muted d-block">فقط نمایندگی حواله‌جات (ثبت=pending+قرضدار)</small></div>
<div class="col-md-6"><label><?= t('به حساب') ?></label><select name="to_account" class="form-select custom-bg-input acc-select"></select></div>
<div class="col-md-3"><label><?= t('ارز کمیشن رسید') ?></label><select name="cr_comm_cur" class="form-select custom-bg-input cur-select allow-empty"></select></div>
<div class="col-md-3"><label><?= t('مبلغ') ?></label><input name="cr_comm" type="number" step="any" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('ارز کمیشن برد') ?></label><select name="dr_comm_cur" class="form-select custom-bg-input cur-select allow-empty"></select></div>
<div class="col-md-3"><label><?= t('مبلغ') ?></label><input name="dr_comm" type="number" step="any" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('فرستنده') ?></label><input name="sender" class="form-control custom-bg-input" placeholder="<?= t('فرستنده') ?>" list="custNames" required></div>
<div class="col-md-3"><label><?= t('گیرنده') ?></label><input name="receiver" class="form-control custom-bg-input" placeholder="<?= t('گیرنده') ?>" list="custNames" required></div>
<div class="col-md-3"><label><?= t('ولایت') ?></label><input name="province" class="form-control custom-bg-input" placeholder="<?= t('ولایت') ?>"></div>
<div class="col-md-3"><label><?= t('جزئیات') ?></label><input name="description" class="form-control custom-bg-input" placeholder="<?= t('جزئیات') ?>"></div>
</div>
<button id="recAdd" class="btn btn-add-list w-100 mt-3"><?= t('اضافه نمودن به لیست') ?></button>
</form>
<div class="table-responsive mt-2" id="recStagingWrap"><table class="table table-bordered staging-table"><thead><tr><th><?= t('تاریخ') ?></th><th><?= t('نمبرحواله') ?></th><th><?= t('نوعیت') ?></th><th><?= t('فرستنده') ?></th><th><?= t('گیرنده') ?></th><th><?= t('مبلغ دریافتی') ?></th><th><?= t('نرخ') ?></th><th><?= t('مبلغ تبادله') ?></th><th><?= t('از نمایندگی') ?></th><th><?= t('به حساب') ?></th><th><?= t('کمیشن برد') ?></th><th class="no-print"><?= t('انجام دادن') ?></th></tr></thead><tbody id="recStaging"></tbody></table></div>
<div class="d-flex justify-content-around totals-row rounded p-2 mt-2">
<span><?= t('جمع مبلغ دریافتی:') ?> <b id="recTotals">—</b></span>
<span><?= t('تعداد موارد:') ?> <b id="recCount">0</b></span>
</div>
<button id="recSave" class="btn btn-submit-all w-100 mt-2"><?= t('ثبت') ?></button>
</div></div></div></div>

<!-- EXCHANGE (تبادله) — بازسازی دقیق ماژول mastersoft:
     نقد = صندوق شرکت (دخل ✓) | ازحساب = یک‌طرف شرکت، یک‌طرف مشتری | مشتری‌به‌مشتری = دو مشتری -->
<div class="modal fade" id="exchangeModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content custom-popup">
<div class="modal-header"><h4 class="popup-title"><?= t('ورودی تبادل') ?></h4>
<div class="d-flex gap-2 align-items-center">
<button type="button" class="btn btn-outline-success btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#customerModal">⊕ <?= t('درج معلومات مشتری') ?></button>
<button class="popup-close" data-bs-dismiss="modal">✕</button></div></div>
<div class="modal-body"><form id="exchangeForm" onsubmit="return false">
<input type="hidden" name="id" id="exEditId" value="">
<input type="hidden" name="rate_field_default" id="exRateDefault" value="">
<input type="hidden" name="sale_amount_default" id="exSaleDefault" value="">
<input type="hidden" name="profit_status" id="exProfitStatus" value="neutral">
<input type="hidden" name="calculation_input" id="exCalcInput" value="sale_amount">
<!-- بیلانس حساب‌های انتخاب‌شده (mastersoft: exchange_customer_balane_row) -->
<div class="row g-2 align-items-end mb-2" id="exBalanceRow">
<div class="col-md-6"><span class="bal-label"><?= t('خرید ازحساب') ?></span> <span class="bal-value" id="exBuyBal">—</span></div>
<div class="col-md-6"><span class="bal-label"><?= t('فروش بحساب') ?></span> <span class="bal-value" id="exSaleBal">—</span></div>
</div>
<div class="row g-2">
<div class="col-md-4"><label><?= t('نوعیت تبادله') ?></label>
<select name="ex_type" id="exTypeSel" class="form-select custom-bg-input">
<option value="cash_exchange"><?= t('نقده') ?></option>
<option value="account_exchange"><?= t('تبادله ازحساب') ?></option>
<option value="client_to_client"><?= t('مشتری‌به‌مشتری') ?></option>
</select>
<small class="text-muted d-block" id="exTypeHint">نقد: صندوق شرکت + دخل ✓ | ازحساب: یک‌طرف شرکت | مشتری‌به‌مشتری: دو مشتری</small></div>
<div class="col-md-4"><label><?= t('نوعیت معامله') ?></label>
<select name="sale_purchase" id="exSpSel" class="form-select custom-bg-input">
<option value="purchase"><?= t('خرید') ?></option>
<option value="sale"><?= t('فروش') ?></option>
</select></div>
<div class="col-md-4"><label><?= t('تاریخ') ?></label><input name="date" type="date" value="<?= today() ?>" class="form-control custom-bg-input"></div>

<div class="col-md-4"><label><?= t('خرید ارز') ?> <span class="text-danger">*</span></label><select name="purchase_currency" id="exPurchaseCur" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-md-4"><label><?= t('مبلغ خرید') ?></label><input name="purchase_amount" id="exPurchaseAmount" type="number" step="any" class="form-control custom-bg-input" placeholder="1000.00"></div>
<div class="col-md-4"><label><?= t('ارز فروش') ?> <span class="text-danger">*</span></label><select name="sale_currency" id="exSaleCur" class="form-select custom-bg-input cur-select"></select></div>

<div class="col-md-4"><label><?= t('نرخ') ?></label><input name="rate" id="exRate" type="number" step="any" class="form-control custom-bg-input" placeholder="1.00"></div>
<input type="hidden" name="formula" id="exFormula" value="multiply">
<div class="col-md-4"><label><?= t('مبلغ فروش') ?></label><input name="sale_amount" id="exSaleAmount" type="number" step="any" class="form-control custom-bg-input" placeholder="1000.00"></div>

<div class="col-md-4"><label><?= t('نرخ بازار') ?> (D/Rate)</label><input name="daily_rate" id="exDailyRate" type="number" step="any" class="form-control custom-bg-input" placeholder="0.00"></div>
<div class="col-md-4"><label><?= t('مفاد/نقص') ?> <span class="badge" id="exProfitBadge">—</span></label><input id="exProfitView" type="text" class="form-control custom-bg-input fw-bold" readonly placeholder="0.00"></div>
<div class="col-md-4"><label><?= t('مبلغ فروش در نرخ بازار') ?></label><input id="exSaleDefaultView" type="text" class="form-control custom-bg-input" readonly placeholder="0.00"></div>

<div class="col-md-4" id="exBuyAccCol"><label id="exBuyAccLabel"><?= t('حساب خرید') ?></label><select name="purchase_account" id="exBuySel" class="form-select custom-bg-input acc-select"></select></div>
<div class="col-md-4" id="exSaleAccCol"><label id="exSaleAccLabel"><?= t('حساب فروش') ?></label><select name="sale_account" id="exSaleSel" class="form-select custom-bg-input acc-select"></select></div>
<div class="col-md-4"><label><?= t('سند') ?></label><input name="doc" type="file" class="form-control custom-bg-input"></div>
<div class="col-md-12"><label><?= t('جزئیات') ?></label><input name="description" class="form-control custom-bg-input" placeholder="<?= t('جزئیات') ?>"></div>
</div>
<div class="warn-row mt-2"><?= t('لطفا معلومات مشتری را درج کنین! ارزها نباید یکسان باشند.') ?> — <span id="exLockHint"></span><br><span class="text-muted small" id="exLockHint2"></span></div>
<div class="d-flex gap-2 mt-3"><button class="btn btn-submit-all flex-grow-1" id="exchangeSave"><?= t('ثبت') ?> ⊕</button><button type="button" class="btn btn-clear" id="exResetBtn"><?= t('پاک کردن') ?></button><button type="button" class="btn btn-cols" data-bs-dismiss="modal"><?= t('بسته کنید') ?></button></div>
</form></div></div></div></div>

<!-- CHEQUE : single -->
<div class="modal fade" id="chequeModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content custom-popup">
<div class="modal-header"><h4 class="popup-title"><?= t('بررسی (چک)') ?></h4><button class="popup-close" data-bs-dismiss="modal">✕</button></div>
<div class="modal-body"><form id="chequeForm" onsubmit="return false">
<div class="row g-2">
<div class="col-md-4"><label><?= t('تاریخ') ?></label><input name="date" type="date" value="<?= today() ?>" class="form-control custom-bg-input"></div>
<div class="col-md-4"><label><?= t('بررسی #') ?></label><input name="cheque_num" class="form-control custom-bg-input" placeholder="xxx-xxxx"></div>
<div class="col-md-4"><label><?= t('حساب') ?></label><select name="account_id" class="form-select custom-bg-input acc-select"></select></div>
<div class="col-md-4"><label><?= t('واحد پول') ?></label><select name="currency" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-md-4"><label><?= t('مبلغ') ?></label><input name="amount" type="number" step="any" class="form-control custom-bg-input" placeholder="1000.00"></div>
<div class="col-md-4"><label><?= t('جزئیات') ?></label><input name="description" class="form-control custom-bg-input" placeholder="<?= t('جزئیات') ?>"></div>
</div>
<button class="btn btn-submit-all w-100 mt-3" id="chequeSave"><?= t('ثبت') ?></button>
</form></div></div></div></div>

<!-- EXPENSE : single -->
<div class="modal fade" id="expenseModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content custom-popup">
<div class="modal-header"><h4 class="popup-title"><?= t('ثبت مصارف شرکت') ?></h4><button class="popup-close" data-bs-dismiss="modal">✕</button></div>
<div class="modal-body"><form id="expenseForm" onsubmit="return false">
<div class="row g-2">
<div class="col-md-4"><label><?= t('ساده/تبادله؟') ?></label><select name="ex_type" class="form-select custom-bg-input"><option value="simple_expense"><?= t('ساده') ?></option><option value="exchange_expense"><?= t('تبادل') ?></option></select></div>
<div class="col-md-4"><label><?= t('تاریخ') ?></label><input name="date" type="date" value="<?= today() ?>" class="form-control custom-bg-input"></div>
<div class="col-md-4"><label><?= t('نام مصرف') ?></label><input name="title" class="form-control custom-bg-input" placeholder="..."></div>
<div class="col-md-4"><label><?= t('شاخه مصرف') ?></label><select name="category" class="form-select custom-bg-input"><?php foreach($exp_cats as $c){ echo '<option>'.e($c['name']).'</option>'; } ?></select></div>
<div class="col-md-4"><label><?= t('واحد پول') ?></label><select name="currency1" class="form-select custom-bg-input cur-select"></select></div>
<div class="col-md-4"><label><?= t('مبلغ') ?></label><input name="amount1" type="number" step="any" class="form-control custom-bg-input"></div>
<div class="col-md-4"><label><?= t('جزئیات') ?></label><input name="description" class="form-control custom-bg-input" placeholder="<?= t('جزئیات') ?>"></div>
</div>
<div class="warn-row mt-2"><?= t('شما میتوانین در هنگام ثبت مصارف تبادله اسعار را اجرا کنین') ?></div>
<button class="btn btn-submit-all w-100 mt-3" id="expenseSave"><?= t('ثبت') ?></button>
</form></div></div></div></div>

<!-- CUSTOMER QUICK -->
<div class="modal fade" id="customerModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content custom-popup">
<div class="modal-header"><h4 class="popup-title"><?= t('ورود مشتری (متفرقه)') ?></h4><button class="popup-close" data-bs-dismiss="modal">✕</button></div>
<div class="modal-body"><form id="customerQuickForm" onsubmit="return false">
<div class="row g-2">
<div class="col-md-3"><label><?= t('نام') ?></label><input name="firstname" class="form-control custom-bg-input" required></div>
<div class="col-md-3"><label><?= t('نام خانوادگی') ?></label><input name="lastname" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('شماره تماس') ?></label><input name="phone" class="form-control custom-bg-input"></div>
<div class="col-md-3"><label><?= t('ادرس') ?></label><input name="address" class="form-control custom-bg-input"></div>
</div>
<button class="btn btn-submit-all w-100 mt-3" id="customerQuickSave"><?= t('ثبت') ?></button>
</form></div></div></div></div>

<!-- BALANCE POPUP : overlay مستقل (بدون Bootstrap — همیشه بالای همه) -->
<style>
#balanceModal{position:fixed!important;top:0!important;left:0!important;width:100%!important;height:100%!important;background:rgba(15,23,42,.62)!important;z-index:99999!important;display:none;align-items:center;justify-content:center;padding:16px;box-sizing:border-box}
#balanceModal.open{display:flex!important}
#balanceModal .bal-dialog{width:100%;max-width:560px;max-height:88vh;overflow:auto}
#balanceModal .bal-card{background:#fff;border-radius:18px;box-shadow:0 20px 60px rgba(0,0,0,.4);overflow:hidden}
#balanceModal .bal-head{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:14px 18px;border-bottom:1px solid #e8ebf1;background:#fff}
#balanceModal .bal-body{padding:16px 18px}
#balanceModal .bal-foot{display:flex;align-items:center;justify-content:flex-end;gap:8px;padding:12px 18px;border-top:1px solid #eef1f6;background:#fff}
#balanceModal .bal-stmt{width:28px;height:28px;border-radius:50%;background:#fff;border:1px solid #e3e6ee;display:inline-flex;align-items:center;justify-content:center;font-size:13px;cursor:pointer;color:#14b8a6}
#balanceModal .bal-stmt:hover{background:#f1f5f9}
#balanceModal .cur-pill{background:#14b8a6;color:#fff;border:0;border-radius:14px;padding:3px 14px;font-size:12px;font-weight:700}
#balanceModal .bal-row td{vertical-align:middle}
#balanceModal .red{color:red!important}#balanceModal .green{color:green!important}
</style>
<div id="balanceModal" class="bal-overlay" style="display:none" role="dialog" aria-modal="true">
<div class="bal-dialog"><div class="bal-card">
<div class="bal-head"><h4 class="popup-title"><?= t('بلانس حساب انتخاب شده') ?></h4><button class="popup-close" onclick="closeBalanceModal()">X</button></div>
<div class="bal-body">
<h5 id="balCustName" class="fw-bold mb-2"></h5>
<div class="table-responsive"><table class="table table-bordered">
<thead><tr><th><?= t('کرنسی') ?></th><th><?= t('بلانس') ?></th><th><?= t('نرخ') ?></th><th><?= t('تبادله بلانس') ?></th><th><?= t('استیتمنت') ?></th></tr></thead>
<tbody id="balRows"></tbody>
</table></div>
</div>
<div class="bal-foot">
<button class="btn btn-warning" onclick="printBalance()"><?= t('چاپ') ?></button>
<button class="btn btn-primary" onclick="closeBalanceModal()"><?= t('بسته کردن') ?></button>
</div>
</div></div></div>
<datalist id="custNames"></datalist>
