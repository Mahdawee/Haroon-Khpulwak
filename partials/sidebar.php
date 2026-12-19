<?php
$pg = $_GET['page'] ?? 'dashboard';
function nav_active($names): string {
  global $pg;
  return in_array($pg, (array)$names) ? 'active' : '';
}
?>
<aside class="sidebar" id="sidebar">
  <div class="p-2">
    <div class="dropdown" id="custSearchWrap">
      <button type="button" class="cust-search-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
        <span><?= t('جستجو مشتری...') ?></span><span>﹀</span>
      </button>
      <div class="dropdown-menu w-100 p-2" style="background:#26263a">
        <input id="custSearchInput" class="form-control" placeholder="<?= t('نام / کود...') ?>" autocomplete="off">
        <div id="custSearchResults" class="list-group mt-1" style="max-height:300px;overflow:auto"></div>
      </div>
    </div>
  </div>
  <ul class="menu">
    <li><a class="<?= nav_active('dashboard') ?>" href="?page=dashboard"><i class="fa fa-tachometer-alt"></i> <?= t('مدیریت') ?></a></li>
    <li><a class="<?= nav_active('journal') ?>" href="?page=journal"><i class="fa fa-expand-alt"></i> <?= t('جمع / بنام') ?></a></li>
    <li class="sub <?= nav_active(['roznamcha','roznamcha_single']) ? 'open':'' ?>">
      <a href="#"><i class="fa fa-book"></i> <?= t('روزنامچه') ?> <i class="fa fa-angle-down ms-auto"></i></a>
      <ul>
        <li><a class="<?= nav_active('roznamcha') ?>" href="?page=roznamcha"><?= t('روز نامچه اول') ?></a></li>
        <li><a class="<?= nav_active('roznamcha_single') ?>" href="?page=roznamcha_single"><?= t('روزنامچه دوم') ?></a></li>
      </ul>
    </li>
    <li class="sub <?= nav_active(['sent_hawala','recieved_hawala','cancelled_hawala']) ? 'open':'' ?>">
      <a href="#"><i class="fa fa-share-alt"></i> <?= t('مدیریت حواله') ?> <i class="fa fa-angle-down ms-auto"></i></a>
      <ul>
        <li><a class="<?= nav_active('sent_hawala') ?>" href="?page=sent_hawala"><?= t('حواله های ارسالی') ?></a></li>
        <li><a class="<?= nav_active('recieved_hawala') ?>" href="?page=recieved_hawala"><?= t('حواله های دریافتی') ?></a></li>
        <li><a class="<?= nav_active('cancelled_hawala') ?>" href="?page=cancelled_hawala"><?= t('حواله های لغو شده') ?></a></li>
      </ul>
    </li>
    <li><a class="<?= nav_active('exchange') ?>" href="?page=exchange"><i class="fa fa-exchange-alt"></i> <?= t('تبادله اسعار') ?></a></li>
    <li class="sub <?= nav_active(['customers','customers_add']) ? 'open':'' ?>">
      <a href="#"><i class="fa fa-address-book"></i> <?= t('مدیریت مشتریان') ?> <i class="fa fa-angle-down ms-auto"></i></a>
      <ul>
        <li><a href="?page=customers_add"><?= t('ثبت مشتری جدید') ?></a></li>
        <li><a class="<?= nav_active('customers') ?>" href="?page=customers"><?= t('لیست مشتریان') ?></a></li>
        <li><a href="?page=customers&type=general"><?= t('مشتری عادی') ?></a></li>
        <li><a href="?page=customers&type=shop"><?= t('صرافی/دوکان') ?></a></li>
        <li><a href="?page=customers&type=rep"><?= t('نمایندگی حواله‌جات') ?></a></li>
        <li><a href="?page=customers&type=bank"><?= t('لیست حساب های بانکی') ?></a></li>
        <li><a href="?page=customers&type=project"><?= t('پروژه‌ها') ?></a></li>
      </ul>
    </li>
    <li><a class="<?= nav_active('cheques') ?>" href="?page=cheques"><i class="fa fa-credit-card"></i> <?= t('چک ها') ?></a></li>
    <li><a class="<?= nav_active('fax') ?>" href="?page=fax"><i class="fa fa-fax"></i> <?= t('فکس') ?></a></li>
    <li><a class="<?= nav_active('transactions') ?>" href="?page=transactions"><i class="fa fa-random"></i> <?= t('انتقالات') ?></a></li>
    <li class="sub <?= nav_active(['balance','balance_dollar','balance_jama','balance_branch','profit_loss','micro_balance']) ? 'open':'' ?>">
      <a href="#"><i class="fa fa-balance-scale"></i> <?= t('تراز نامه') ?> <i class="fa fa-angle-down ms-auto"></i></a>
      <ul>
        <li><a class="<?= nav_active('balance') ?>" href="?page=balance"><?= t('ترازنامه عمومی') ?></a></li>
        <li><a class="<?= nav_active('balance_dollar') ?>" href="?page=balance_dollar"><?= t('موجودی بر اساس دالر') ?></a></li>
        <li><a class="<?= nav_active('balance_jama') ?>" href="?page=balance_jama"><?= t('ترازنامه جمع/بنام') ?></a></li>
        <li><a class="<?= nav_active('balance_branch') ?>" href="?page=balance_branch"><?= t('ترازنامه نمایندگی ها') ?></a></li>
        <li><a class="<?= nav_active('profit_loss') ?>" href="?page=profit_loss"><?= t('صورتحساب سود و زیان') ?></a></li>
        <li><a class="<?= nav_active('micro_balance') ?>" href="?page=micro_balance"><?= t('ترازنامه خورد') ?></a></li>
      </ul>
    </li>
    <li class="sub <?= nav_active(['expenses','expense_categories']) ? 'open':'' ?>">
      <a href="#"><i class="fa fa-comment-alt"></i> <?= t('مصارف') ?> <i class="fa fa-angle-down ms-auto"></i></a>
      <ul>
        <li><a class="<?= nav_active('expenses') ?>" href="?page=expenses"><?= t('مصارف') ?></a></li>
        <li><a class="<?= nav_active('expense_categories') ?>" href="?page=expense_categories"><?= t('شاخه های مصارف') ?></a></li>
      </ul>
    </li>
    <li class="sub <?= $pg==='reports' ? 'open':'' ?>">
      <a href="#"><i class="fa fa-chart-bar"></i> <?= t('گزارشات') ?> <i class="fa fa-angle-down ms-auto"></i></a>
      <ul>
        <li><a class="<?= nav_active('reports') && ($_GET['sub']??'')==='customers' ? 'active':'' ?>" href="?page=reports&sub=customers"><?= t('گزارش مشتریان') ?></a></li>
        <li><a class="<?= nav_active('reports') && ($_GET['sub']??'')==='commissions' ? 'active':'' ?>" href="?page=reports&sub=commissions"><?= t('گزارش کمیشن ها') ?></a></li>
        <li><a class="<?= nav_active('reports') && ($_GET['sub']??'')==='activities' ? 'active':'' ?>" href="?page=reports&sub=activities"><?= t('گزارش فعالیت های کلی') ?></a></li>
        <li><a class="<?= nav_active('reports') && ($_GET['sub']??'')==='mashkok' ? 'active':'' ?>" href="?page=reports&sub=mashkok"><?= t('گزارش معاملات مشکوک') ?></a></li>
        <li><a class="<?= nav_active('reports') && ($_GET['sub']??'')==='statement_all' ? 'active':'' ?>" href="?page=reports&sub=statement_all"><?= t('استیتمنت رسید/برد') ?></a></li>
        <li><a class="<?= nav_active('reports') && ($_GET['sub']??'')==='commission_all' ? 'active':'' ?>" href="?page=reports&sub=commission_all"><?= t('استیتمنت کمیشن') ?></a></li>
        <li><a class="<?= nav_active('reports') && ($_GET['sub']??'')==='daily_profit_loss' ? 'active':'' ?>" href="?page=reports&sub=daily_profit_loss"><?= t('گزارش مفاد و نقص روزمره') ?></a></li>
        <li><a class="<?= nav_active('reports') && ($_GET['sub']??'')==='income_statement' ? 'active':'' ?>" href="?page=reports&sub=income_statement"><?= t('گزارش مفاد و ضرر (انکم استیتمنت)') ?></a></li>
      </ul>
    </li>
    <li class="sub <?= nav_active(['import','backup','language','fontstyle','channels','expense_account','branches','sync','currencies','morning_rates','settings','calendar','partners','agents','letterhead']) ? 'open':'' ?>">
      <a href="#"><i class="fa fa-cog"></i> <?= t('تنظیمات سیستم') ?> <i class="fa fa-angle-down ms-auto"></i></a>
      <ul>
        <li><a class="<?= nav_active('import') ?>" href="?page=import"><?= t('انتقالات دیتا حواله ها') ?></a></li>
        <li><a class="<?= nav_active('backup') ?>" href="?page=backup"><?= t('ایمپورت/ایکسپورت بکپ') ?></a></li>
        <li><a class="<?= nav_active('language') ?>" href="?page=language"><?= t('زبان') ?></a></li>
        <li><a class="<?= nav_active('fontstyle') ?>" href="?page=fontstyle"><?= t('تنظیم سایز فونت و رنگ') ?></a></li>
        <li><a class="<?= nav_active('channels') ?>" href="?page=channels"><?= t('چینل های حوالجات') ?></a></li>
        <li><a class="<?= nav_active('expense_account') ?>" href="?page=expense_account"><?= t('حساب خرج') ?></a></li>
        <li><a class="<?= nav_active('branches') ?>" href="?page=branches"><?= t('مدیریت شعبات') ?></a></li>
        <li><a class="<?= nav_active('sync') ?>" href="?page=sync"><?= t('معلومات سینک کردن') ?></a></li>
        <li><a class="<?= nav_active('currencies') ?>" href="?page=currencies"><?= t('اسعار') ?></a></li>
        <li><a class="<?= nav_active('morning_rates') ?>" href="?page=morning_rates"><?= t('تعین نرخ گل صبح') ?></a></li>
        <?php if(is_admin()){ ?><li><a class="<?= nav_active('users') ?>" href="?page=users"><?= t('یوزرها') ?></a></li><?php } ?>
        <li><a class="<?= nav_active('letterhead') ?>" href="?page=letterhead"><?= t('سربرگ چاپ') ?></a></li>
        <li><a class="<?= nav_active('calendar') ?>" href="?page=calendar"><?= t('تقویم') ?></a></li>
        <li><a class="<?= nav_active('partners') ?>" href="?page=partners"><?= t('شرکا') ?></a></li>
        <li><a class="<?= nav_active('agents') ?>" href="?page=agents"><?= t('نماینده گان') ?></a></li>
        <li><a class="<?= nav_active('settings') ?>" href="?page=settings"><?= t('پشتیبان/Backup') ?></a></li>
      </ul>
    </li>
  </ul>
</aside>
