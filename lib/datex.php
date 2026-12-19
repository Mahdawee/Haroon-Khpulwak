<?php
// تقویم سه‌گانه سیستم: هجری شمسی / هجری قمری / میلادی
// تنظیم در: ?page=calendar (کلید settings.calendar)
declare(strict_types=1);

function sys_calendar(): string {
  try {
    $c = setting('calendar', 'shamsi');
    return in_array($c, ['shamsi','qamari','miladi'], true) ? $c : 'shamsi';
  } catch (Throwable $t) { return 'shamsi'; }
}
function cal_name(string $c = ''): string {
  $c = $c ?: sys_calendar();
  return match($c) {
    'qamari' => t('هجری قمری'),
    'miladi' => t('میلادی'),
    default => t('هجری شمسی'),
  };
}
// --- میلادی به شماره روز ژولینی ---
function g2jd(int $y, int $m, int $d): int {
  if ($m <= 2) { $y--; $m += 12; }
  $a = (int)($y / 100);
  $b = 2 - $a + (int)($a / 4);
  return (int)(365.25 * ($y + 4716)) + (int)(30.6001 * ($m + 1)) + $d + $b - 1524;
}
// --- ژولینی به هجری قمری (حسابی/جدولی، دقت ±۱ روز) ---
function jd2h(int $jd): array {
  $l = $jd - 1948440 + 10632;
  $n = (int)(($l - 1) / 10631);
  $l = $l - 10631 * $n + 354;
  $j = (int)(((10985 - $l) / 5316)) * (int)((50 * $l) / 17719)
     + (int)($l / 5670) * (int)((43 * $l) / 15238);
  $l = $l - (int)((30 - $j) / 15) * (int)((17719 * $j) / 50)
         - (int)($j / 16) * (int)((15238 * $j) / 43) + 29;
  $hm = (int)((24 * $l) / 709);
  $hd = $l - (int)((709 * $hm) / 24);
  $hy = 30 * $n + $j - 30;
  return [$hy, $hm, $hd];
}
function g2h(int $y, int $m, int $d): array { return jd2h(g2jd($y, $m, $d)); }
function hijri_months(): array {
  $l = app_lang();
  if ($l === 'en') return [1=>'Muharram',2=>'Safar',3=>"Rabi' I",4=>"Rabi' II",5=>'Jumada I',6=>'Jumada II',7=>'Rajab',8=>"Sha'ban",9=>'Ramadan',10=>'Shawwal',11=>"Dhu al-Qa'dah",12=>'Dhu al-Hijjah'];
  if ($l === 'ps') return [1=>'محرم',2=>'صفر',3=>'ربیع الاول',4=>'ربیع الثاني',5=>'جمادی الاول',6=>'جمادی الثاني',7=>'رجب',8=>'شعبان',9=>'رمضان',10=>'شوال',11=>'ذوالقعده',12=>'ذوالحجه'];
  return [1=>'محرم',2=>'صفر',3=>'ربیع‌الاول',4=>'ربیع‌الثانی',5=>'جمادی‌الاول',6=>'جمادی‌الثانی',7=>'رجب',8=>'شعبان',9=>'رمضان',10=>'شوال',11=>'ذی‌القعده',12=>'ذی‌الحجه'];
}
function shamsi_months(): array {
  $l = app_lang();
  if ($l === 'en') return [1=>'Hamal',2=>'Saur',3=>'Jauza',4=>'Saratan',5=>'Asad',6=>'Sunbula',7=>'Mizan',8=>'Aqrab',9=>'Qaus',10=>'Jadi',11=>'Dalwa',12=>'Hut'];
  if ($l === 'ps') return [1=>'وری',2=>'غویی',3=>'غبرګولی',4=>'چنګاښ',5=>'زمری',6=>'وږی',7=>'تله',8=>'لړم',9=>'لیندۍ',10=>'مرغومی',11=>'سلواغه',12=>'کب'];
  return [1=>'حمل',2=>'ثور',3=>'جوزا',4=>'سرطان',5=>'اسد',6=>'سنبله',7=>'میزان',8=>'عقرب',9=>'قوس',10=>'جدی',11=>'دلو',12=>'حوت'];
}
// --- تبدیل تاریخ Y-m-d به تقویم سیستم (عددی) ---
function sys_date(string $ymd): string {
  $ts = strtotime($ymd);
  if (!$ts) return str_replace('-', '/', $ymd);
  $y=(int)date('Y',$ts); $m=(int)date('n',$ts); $d=(int)date('j',$ts);
  $c = sys_calendar();
  if ($c === 'miladi') return sprintf('%02d-%02d-%04d', $d, $m, $y);
  if ($c === 'qamari') { [$hy,$hm,$hd]=g2h($y,$m,$d); return sprintf('%02d-%02d-%04d', $hd, $hm, $hy); }
  [$jy,$jm,$jd]=g2j($y,$m,$d); return sprintf('%02d-%02d-%04d', $jd, $jm, $jy);
}
function sys_today(): string { return sys_date(date('Y-m-d')); }
// تاریخ کامل با نام ماه برای صفحه تقویم
function sys_long(string $ymd): string {
  $ts = strtotime($ymd); if (!$ts) return $ymd;
  $y=(int)date('Y',$ts); $m=(int)date('n',$ts); $d=(int)date('j',$ts);
  $c = sys_calendar();
  if ($c === 'miladi') return date('d F Y', $ts);
  if ($c === 'qamari') { [$hy,$hm,$hd]=g2h($y,$m,$d); $mn=hijri_months(); return "$hd {$mn[$hm]} $hy"; }
  [$jy,$jm,$jd]=g2j($y,$m,$d); $mn=shamsi_months(); return "$jd {$mn[$jm]} $jy";
}
