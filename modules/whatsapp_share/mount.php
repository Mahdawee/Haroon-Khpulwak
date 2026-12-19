<?php
// Included optionally by sent_hawala.php; safe to delete this entire directory.
if (!defined('BASE_DIR') || !can_write()) return;
$waOptions = require __DIR__.'/config.php';
if (!$waOptions['enabled']) return;
if (empty($_SESSION['wa_share_csrf'])) $_SESSION['wa_share_csrf'] = bin2hex(random_bytes(32));
?>
<link rel="stylesheet" href="modules/whatsapp_share/share.css?v=<?= filemtime(__DIR__.'/share.css') ?>">
<div id="waShareBar" class="wa-share-bar no-print" data-token="<?= e($_SESSION['wa_share_csrf']) ?>" data-limit="<?= (int)$waOptions['max_batch'] ?>">
  <div><strong>اشتراک در واتسپ</strong><small>انتخاب گروه و ارسال نهایی با شماست؛ وضعیت حواله تغییر نمی‌کند.</small></div>
  <div class="wa-bar-actions">
    <button type="button" data-wa-page>انتخاب صفحهٔ فعلی</button>
    <button type="button" data-wa-clear>پاک‌کردن انتخاب‌ها</button>
    <button type="button" class="wa-primary" data-wa-preview>پیش‌نمایش <span data-wa-count>۰</span> حواله</button>
  </div>
  <span class="wa-selection-hint" data-wa-selection></span>
</div>
<dialog id="waShareDialog" class="wa-share-dialog" aria-labelledby="waShareTitle">
  <div class="wa-dialog-head"><div><h3 id="waShareTitle">آماده‌سازی برای واتسپ</h3><p>هر حواله یک پیام جداست؛ ارسال نهایی در واتسپ با شماست.</p></div><button type="button" data-wa-close aria-label="بستن">×</button></div>
  <div class="wa-dialog-body">
    <p class="wa-privacy">پیش از ارسال، متن و اعضای گروه مقصد را بررسی کنید. شمارهٔ حساب‌ها و کمیشن داخلی در پیام قرار نمی‌گیرند.</p>
    <label class="wa-note-option"><input type="checkbox" data-wa-notes> توضیح ثبت‌شدهٔ حواله نیز در متن باشد</label>
    <div class="wa-format-options"><label for="waShareMode">متن پیام</label><select id="waShareMode" data-own="1"></select></div>
    <div class="wa-queue-nav"><button type="button" data-wa-prev disabled>حوالهٔ قبلی</button><span data-wa-progress aria-live="polite"></span><button type="button" data-wa-next disabled>حوالهٔ بعدی</button></div>
    <label for="waShareText">پیش‌نمایش قابل ویرایش</label>
    <textarea id="waShareText" rows="12" dir="auto" spellcheck="false"></textarea>
    <p class="wa-share-status" role="status" data-wa-status></p>
    <label class="wa-approval"><input type="checkbox" data-wa-approve> متن و مقصد را قبل از ارسال بررسی می‌کنم.</label>
  </div>
  <div class="wa-dialog-foot"><button type="button" data-wa-copy>کاپی همین حواله</button><a class="wa-primary" data-wa-open target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" aria-disabled="true">همین حواله در واتسپ</a></div>
</dialog>
<script defer src="modules/whatsapp_share/share.js?v=<?= filemtime(__DIR__.'/share.js') ?>"></script>
