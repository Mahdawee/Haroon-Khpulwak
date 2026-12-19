<?php
// ابزارهای جدول‌کشی (DataTables) فقط در صفحاتی که جدول DataTable دارند لود می‌شود
$dt_pages = ['agents','balance','balance_branch','balance_dollar','branches','cancelled_hawala','channels','cheques','customers','exchange','expense_categories','expenses','fax','journal','morning_rates','partners','recieved_hawala','reports','sent_hawala','transactions','users'];
$page_needs_dt = in_array(($page ?? ''), $dt_pages, true);
?>
<!DOCTYPE html>
<html lang="<?= app_lang() ?>" dir="<?= app_dir() ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="Logo.png">
<link rel="shortcut icon" href="favicon.ico">
<title>SarafMaster - <?= e($page_title ?? 'Dashboard') ?></title>
<?php if(app_dir()==='rtl'){ ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.rtl.min.css">
<?php } else { ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.min.css">
<?php } ?>
<link rel="stylesheet" href="assets/vendor/css/all.min.css">
<?php if($page_needs_dt){ ?><link rel="stylesheet" href="assets/vendor/css/dataTables.bootstrap5.min.css">
<?php } ?>
<link rel="stylesheet" href="assets/vendor/css/select2.min.css">
<?php if(app_dir()==='rtl'){ ?>
<link rel="stylesheet" href="assets/vendor/css/select2-bootstrap-5-theme.rtl.min.css">
<?php } else { ?>
<link rel="stylesheet" href="assets/vendor/css/select2-bootstrap-5-theme.min.css">
<?php } ?>
<link rel="stylesheet" href="assets/vendor/css/fonts.css?v=<?= @filemtime(BASE_DIR.'/assets/vendor/css/fonts.css') ?: 20260919 ?>">
<link rel="stylesheet" href="assets/css/style.css?v=<?= @filemtime(BASE_DIR.'/assets/css/style.css') ?: 20260915 ?>">
<link rel="stylesheet" href="assets/css/responsive.css?v=<?= @filemtime(BASE_DIR.'/assets/css/responsive.css') ?: 20260915 ?>">
<link rel="stylesheet" href="assets/css/datepicker.css?v=<?= @filemtime(BASE_DIR.'/assets/css/datepicker.css') ?: 20260919 ?>">
<?php $fs=(int)setting('font_size','14'); $tc=setting('theme_color','#29b6f6'); ?>
<style>body{font-size:<?= $fs?:14 ?>px;font-family:<?= app_font() ?>}.btn-search,.btn-new,.btn-submit-all{background:<?= e($tc) ?>!important}.kpi-title{color:<?= e($tc) ?>!important}</style>
<script src="assets/vendor/js/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/js/bootstrap.bundle.min.js"></script>
<?php if($page_needs_dt){ ?>
<script src="assets/vendor/js/jquery.dataTables.min.js"></script>
<script src="assets/vendor/js/dataTables.bootstrap5.min.js"></script>
<?php } ?>
<script src="assets/vendor/js/select2.min.js"></script>
<script src="assets/vendor/js/sweetalert2.all.min.js"></script>
<!-- moment.min.js حذف شد: در هیچ‌کجای کد استفاده نمی‌شود (صرفه‌جویی در بارگذاری) -->
<script>
window.SARAFI_CAL = {
  type: '<?= sys_calendar() ?>',
  shamsi: <?= json_encode(array_values(shamsi_months()), JSON_UNESCAPED_UNICODE) ?>,
  hijri: <?= json_encode(array_values(hijri_months()), JSON_UNESCAPED_UNICODE) ?>
};
</script>
<link rel="stylesheet" href="assets/css/notifications.css?v=<?= @filemtime(BASE_DIR.'/assets/css/notifications.css') ?>">
<script defer src="assets/js/notifications.js?v=<?= @filemtime(BASE_DIR.'/assets/js/notifications.js') ?>"></script>
<script src="assets/js/datepicker.js?v=<?= @filemtime(BASE_DIR.'/assets/js/datepicker.js') ?: 20260919 ?>"></script>
</head>
<body class="lang-<?= app_lang() ?>">
<div class="topbar d-flex align-items-center justify-content-between px-3">
  <div class="d-flex align-items-center gap-2">
    <button class="btn btn-sm btn-light d-lg-none" id="sidebarToggle"><i class="fa fa-bars"></i></button>
    <img src="Logo.png" class="rounded" alt="logo" style="width:40px;height:40px;object-fit:contain">
    <h1 class="top-title mb-0"><?= t('خوش آمدید به') ?> <?= e(APP_NAME) ?></h1>
  </div>
  <div class="d-flex align-items-center gap-2">
    <?php $pending = (int)db()->query("SELECT COUNT(*) FROM rec_hawala WHERE status='pending'")->fetchColumn(); ?>
    <a href="?page=recieved_hawala&status=pending" class="btn btn-dark position-relative" title="<?= t('حواله های نااجرا') ?>">
      <i class="fa fa-code-branch"></i>
      <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger"><?= $pending ?></span>
    </a>
    <?php if(can_write()){ ?>
    <a href="?page=customers_add" class="btn btn-dark" title="<?= t('ثبت مشتری جدید') ?>" aria-label="<?= t('ثبت مشتری جدید') ?>">
      <i class="fa fa-user-plus"></i>
    </a>
    <?php } ?>
    <div class="top-shortcuts d-none d-xl-flex align-items-center">
      <button class="top-shortcut ts-journal" data-bs-toggle="modal" data-bs-target="#journalModal" title="<?= t('جمع / بنام') ?>" aria-label="<?= t('جمع / بنام') ?>"><i class="fa fa-book-open"></i></button>
      <button class="top-shortcut ts-exchange" data-bs-toggle="modal" data-bs-target="#exchangeModal" title="<?= t('تبادله') ?>" aria-label="<?= t('تبادله') ?>"><i class="fa fa-exchange-alt"></i></button>
      <button class="top-shortcut ts-trans" data-bs-toggle="modal" data-bs-target="#transactionModal" title="<?= t('انتقالات') ?>" aria-label="<?= t('انتقالات') ?>"><i class="fa fa-random"></i></button>
      <button class="top-shortcut ts-sent" data-bs-toggle="modal" data-bs-target="#sentHawalaModal" title="<?= t('حواله های ارسالی') ?>" aria-label="<?= t('حواله های ارسالی') ?>"><i class="fa fa-paper-plane"></i></button>
      <button class="top-shortcut ts-rec" data-bs-toggle="modal" data-bs-target="#recHawalaModal" title="<?= t('حواله های دریافتی') ?>" aria-label="<?= t('حواله های دریافتی') ?>"><i class="fa fa-inbox"></i></button>
    </div>
    <button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#quickPanel"><i class="fa fa-th-large"></i> <?= t('ثبت معاملات') ?></button>
    <a href="?page=settings" class="btn btn-light"><i class="fa fa-download"></i></a>
    <?php $me = current_user(); if($me){ ?>
    <span class="badge bg-dark"><?= e($me['name']) ?> (<?= e($me['role']) ?>)</span>
    <a href="api/logout.php" class="btn btn-outline-danger btn-sm" title="<?= t('خروج') ?>"><i class="fa fa-sign-out-alt"></i> <?= t('خروج') ?></a>
    <?php } ?>
  </div>
</div>
<div class="d-flex">
  <?php include BASE_DIR.'/partials/sidebar.php'; ?>
  <main class="content flex-grow-1 p-3">
