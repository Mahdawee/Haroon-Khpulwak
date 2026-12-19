<!DOCTYPE html>
<html lang="<?= app_lang() ?>" dir="<?= app_dir() ?>">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= t('ورود') ?> — SarafMaster</title>
<?php if(app_dir()==='rtl'){ ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.rtl.min.css">
<?php } else { ?>
<link rel="stylesheet" href="assets/vendor/css/bootstrap.min.css">
<?php } ?>
<link rel="stylesheet" href="assets/vendor/css/fonts.css?v=<?= @filemtime(BASE_DIR.'/assets/vendor/css/fonts.css') ?: 20260919 ?>">
<link rel="stylesheet" href="assets/css/responsive.css?v=<?= @filemtime(BASE_DIR.'/assets/css/responsive.css') ?: 20260915 ?>">
<style>*{font-family:<?= app_font() ?>}body{background:#1e1e2d;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:16px}.card{width:min(380px,100%);border-radius:16px}<?php if(app_lang()==='en'){ ?>*{font-family:'Inter',system-ui,Tahoma,sans-serif}<?php } ?></style>
</head>
<body>
<div class="card shadow p-4">
<h4 class="text-center fw-bold mb-1"><?= t('صرافی وحیدالله خوستوال') ?></h4>
<p class="text-center text-muted mb-3"><?= t('ورود به سیستم') ?></p>
<?php if(isset($_GET['err'])){ echo '<div class="alert alert-danger">'.t('نام کاربری یا رمز اشتباه است').'</div>'; } ?>
<form method="post" action="api/login.php">
<div class="mb-2"><label><?= t('نام کاربری') ?></label><input name="username" class="form-control" required autofocus></div>
<div class="mb-3"><label><?= t('رمز') ?></label><input name="password" type="password" class="form-control" required></div>
<button class="btn btn-primary w-100"><?= t('ورود') ?></button>
</form>
</div>
</body>
</html>
