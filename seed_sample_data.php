<?php
// =============================================================
// SARAFI — Seed 50+ sample records (مشتری، حواله ارسالی/دریافتی، جمع/بنام، تبادله، انتقالات)
// اجرا:  php seed_sample_data.php   (فقط یک بار؛ با seeded flag جلو تکرار می‌شود)
// =============================================================
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { exit('CLI only'); }
require_once __DIR__ . '/config.php';

$db = db();
$flag = DATA_DIR . '/sample_seeded.flag';
if (file_exists($flag)) { echo "already seeded\n"; exit; }

$today = date('Y-m-d');
$ts = date('Y-m-d H:i:s');
function d(int $back = 0): string { return date('Y-m-d', strtotime("-$back days")); }

// ---------------- 1) مشتریان: 18 ریکورد (5+13) ----------------
$customers = [
  // [code, first, last, phone, ctype, address, type_h_k, danger, kyc_expiry]
  ['101','احمد','وارثی','0700123401','general','کابل، کارته نو','hakiki','low','2027-03-15'],
  ['102','محمود','کریمی','0700123402','general','کابل، شهرنو','hakiki','low','2026-11-20'],
  ['103','عبدالله','نوری','0700123403','general','هرات، مرکز','hakiki','medium','2027-01-10'],
  ['104','رحیم','شاه','0700123404','general','قندهار، دند','hakiki','low','2026-09-30'],
  ['105','کریم','بخشی','0700123405','general','مزار، بلخ','hakiki','high','2026-12-05'],
  ['106','صرافی','عزیزی بانک','0700123406','bank','کابل، شارنو','hokmy','low','2027-05-01'],
  ['107','نمایندگی','میمند صرافی','0700123407','rep','غزنی، مرکز','hokmy','medium','2027-02-18'],
  ['108','نمایندگی','غنی خیل','0700123408','rep','پکتیا، گردیز','hokmy','low','2026-10-25'],
  ['109','دوکان','صرافی نو','0700123409','shop','کابل، کندکاری','hakiki','medium','2027-04-12'],
  ['110','دوکان','صرافی وحدت','0700123410','shop','مزار، نور','hakiki','low','2027-06-30'],
  ['111','پروژه','راهسازی کابل','0700123411','project','کابل، پغمان','hokmy','medium','2027-08-15'],
  ['112','سیمیارکم','شرکت مخابرات','0700123412','project','کابل، وزیر اکبرخان','hokmy','high','2026-11-11'],
  ['113','صبور','یعقوبی','0700123413','general','کابل، دهمزنگ','hakiki','low','2027-03-03'],
  ['114','نجیب','حسینی','0700123414','general','کابل، خیرخانه','hakiki','medium','2026-10-10'],
  ['115','بشیر','احمدی','0700123415','general','جلال‌آباد، مرکز','hakiki','low','2027-01-25'],
  ['116','ظاهر','قادری','0700123416','general','بلخ، مزار','hakiki','high','2026-12-20'],
  ['117','یوسف','سامی','0700123417','bank','قندهار، بانک عزیزی','hokmy','low','2027-07-07'],
  ['118','فرید','منصوری','0700123418','rep','کندز، مرکز','hokmy','medium','2027-03-28'],
];
$insC = $db->prepare("INSERT INTO customers(id,code,firstname,lastname,phone,email,account_no,address,ctype,type_h_k,danger_grade,kyc_expiry,card_type,card_number,source_of_income,monthly_income,goal_of_account,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
$custIds = [];
foreach ($customers as $i => $c) {
  $id = 'CUS-S' . ($i + 1);
  // اگر قبلاً با همین id ثبت شده، اول پاک شود تا seed قابل تکرار باشد
  $db->prepare("DELETE FROM customers WHERE id=?")->execute([$id]);
  $cardType = ($i % 3 === 0) ? 'tazkira' : (($i % 3 === 1) ? 'passport' : 'license');
  $insC->execute([$id,$c[0],$c[1],$c[2],$c[3],'','1000+',$c[5],$c[4],$c[6],$c[7],$c[8],$cardType,'TK-'.(900000+$i*137),'کسب و کار/تجارت',(string)(3000+$i*250),'اداره سرمایه و سود',$ts]);
  $custIds[] = $id;
}
$company = company_account_id(); // حساب شرکت (کود ۱)
// نماینده‌ها = مشتریان ctype=rep
$reps = array_values(array_filter($custIds, fn($k) => in_array($k, ['CUS-S7','CUS-S8','CUS-S18'])));

// ---------------- 2) حواله ارسالی: 12 ریکورد ----------------
$insS = $db->prepare("INSERT INTO sent_hawala(date,hawala_num,sent_type,send_currency,send_amount,rec_currency,rec_amount,rate,formula,from_account,to_account,sender,receiver,province,description,dr_comm_cur,dr_comm,cr_comm_cur,cr_comm,status,created_at) VALUES(" . implode(',', array_fill(0, 21, '?')) . ")");
$sentData = [
  // [dateBack, cash?, sendCur, sendAmt, recCur, recAmt, rate, fromIdx(null=شرکت), toIdx, sender, receiver, province]
  [0,'cash','USD',2500,'USD',2500,1,null,$custIds[0],'عبدالبصیر','احمدوارثی','کابل'],
  [0,'cash','AFN',180000,'AFN',180000,1,null,$custIds[1],'محمودکریمی','زبیر','کابل'],
  [1,'account','PKR',350000,'PKR',350000,1,$custIds[2],null,'عبدالله نوری','حبیب الرحمان','هرات'],
  [1,'cash','USD',1000,'PKR',281500,281.5,null,$custIds[3],'رحیم شاه','خالد','قندهار'],
  [2,'account','AFN',95000,'USD',1400,67.8,$custIds[4],null,'کریم بخشی','جاوید','بلخ'],
  [2,'cash','USD',3200,'USD',3200,1,null,$custIds[5],'عزیزی بانک','غلام سخی','کابل'],
  [3,'cash','PKR',210000,'PKR',210000,1,null,$custIds[6],'میمند صرافی','سامع','غزنی'],
  [3,'account','USD',800,'AFN',58400,73,$custIds[7],null,'غنی خیل','نصرت الله','پکتیا'],
  [4,'cash','AFN',240000,'AFN',240000,1,null,$custIds[8],'صرافی نو','اسدالله','کابل'],
  [5,'cash','USD',1500,'USD',1500,1,null,$custIds[9],'صرافی وحدت','وارس','بلخ'],
  [6,'account','USD',4500,'USD',4500,1,$custIds[10],null,'پروژه راهسازی','انجنیر ضاهر','کابل'],
  [7,'cash','PKR',500000,'PKR',500000,1,null,$custIds[11],'شرکت مخابرات','غوث الدین','کابل'],
];
foreach ($sentData as $i => $s) {
  [$back,$type,$sc,$sa,$rc,$ra,$rate,$fromI,$toI,$sender,$receiver,$prov] = $s;
  $comm = round($sa * 0.001, 2);
  $cur = $sc;
  $insS->execute([
    d($back),'S-2026-'.str_pad((string)($i+1),4,'0',STR_PAD_LEFT),
    $type==='cash'?'sent_hawala_cash':'sent_hawala_account',
    $sc,$sa,$rc,$ra,$rate, $rc==='USD'?'multiply':($rc==='AFN'?'divide':'divide'),
    $fromI!==null?$fromI:$company, $toI!==null?$toI:$company,
    $sender,$receiver,$prov,'حواله نمونه #'.($i+1),
    $cur,$comm,$cur,$comm,'done',$ts
  ]);
}

// ---------------- 3) حواله دریافتی: 10 ریکورد ----------------
$insR = $db->prepare("INSERT INTO rec_hawala(date,hawala_num,rec_type,send_currency,send_amount,rec_currency,rec_amount,rate,formula,from_account,to_account,sender,receiver,province,description,dr_comm_cur,dr_comm,cr_comm_cur,cr_comm,status,created_at) VALUES(" . implode(',', array_fill(0, 21, '?')) . ")");
$recData = [
  // [dateBack, withoutAccount?, sendCur, amt, fromIdx(نماینده), toIdx(null=شرکت), status, sender, receiver, province]
  [0,true,'USD',1800,1,$reps[0],'pending','عزیز احمد','میرزا خان','دوبی'],
  [0,false,'AFN',150000,2,$custIds[2],'done','شمس الرحمان','عبدالولی','اسلام آباد'],
  [1,true,'PKR',320000,1,null,'done','محمد نظیر','فاروق','کراچی'],
  [1,false,'USD',2200,2,$custIds[3],'done','حاجی لعل','ولی خان','تهران'],
  [2,true,'USD',900,0,null,'pending','محمد یعقوب','سلیم','استانبول'],
  [3,false,'AFN',210000,1,$custIds[4],'done','انور بیک','شمس الدین','دوشنبه'],
  [4,true,'PKR',175000,2,null,'done','نورالحق','ظریف','لاهور'],
  [5,false,'USD',3000,0,$custIds[5],'done','عبدالهادی','حمدالله','دوبی'],
  [6,true,'AFN',88000,1,null,'pending','منیر احمد','عثمان','مشهد'],
  [7,false,'USD',1200,2,$custIds[6],'done','سید کرام','نعمت الله','بیجینگ'],
];
foreach ($recData as $i => $r) {
  [$back,$withoutAcc,$sc,$amt,$fromI,$toI,$status,$sender,$receiver,$prov] = $r;
  $comm = round($amt * 0.002, 2);
  // rec_type: نقد (بدون حساب) / ازحساب؛ از=نماینده (بنام)؛ به=شرکت یا حساب (جمع وقتی done)
  $insR->execute([
    d($back),'R-2026-'.str_pad((string)($i+1),4,'0',STR_PAD_LEFT),
    $withoutAcc?'rec_hawala_without_account':'rec_hawala_with_account',
    $sc,$amt,$sc,$amt,1,'divide',
    $reps[$fromI]??$reps[0], $toI!==null?$toI:$company,
    $sender,$receiver,$prov,'حواله دریافتی نمونه #'.($i+1),
    $sc,$comm,$sc,$comm,$status,$ts
  ]);
}

// ---------------- 4) جمع/بنام (ژورنال): 12 ریکورد ----------------
$insJ = $db->prepare("INSERT INTO journal_entries(date,trans_type,account_id,currency,amount,description,mashkok,created_by,created_at) VALUES(" . implode(',', array_fill(0, 9, '?')) . ")");
$journalData = [
  // [dateBack, type, custIdx(null=شرکت), currency, amount, desc, mashkok]
  [0,'debit',0,'USD',3500,'آورده نقدی مشتری واریز صندوق',0],
  [0,'credit',0,'AFN',260000,'برداشت نقدی مشتری از صندوق',0],
  [1,'debit',1,'USD',1200,'واریز به حساب',0],
  [1,'credit',2,'PKR',145000,'برداشت از حساب',0],
  [2,'debit',3,'AFN',175000,'واریز افغانی',0],
  [2,'credit',4,'USD',2600,'برداشت دالر',1],
  [3,'debit',5,'USD',4100,'واریز بزرگ نقدی',0],
  [4,'credit',6,'USD',1750,'برداشت شرکت',0],
  [4,'debit',7,'PKR',410000,'واریز کلداری',0],
  [5,'credit',8,'AFN',132000,'برداشت افغانی',0],
  [6,'debit',9,'USD',2050,'واریز دالر نقد',1],
  [7,'credit',10,'USD',1600,'برداشت پروژه',0],
];
foreach ($journalData as $i => $j) {
  [$back,$type,$cIdx,$cur,$amt,$desc,$mash] = $j;
  $acc = $cIdx===0 ? $company : $custIds[$cIdx-1];
  $insJ->execute([d($back),$type,$acc,$cur,$amt,$desc,$mash,'admin',$ts]);
}

// ---------------- 5) تبادله: 6 ریکورد ----------------
$insE = $db->prepare("INSERT INTO exchanges(date,ex_type,sale_purchase,purchase_currency,purchase_amount,sale_currency,sale_amount,rate,formula,purchase_account,sale_account,description,profit_loss,created_by,created_at) VALUES(" . implode(',', array_fill(0, 15, '?')) . ")");
$exData = [
  // [back, type, pCur, pAmt, sCur, sAmt, rate, buyIdx(null=شرکت), sellIdx(null=شرکت), profit]
  [0,'cash_exchange','USD',2000,'AFN',146000,73,null,null,1200],
  [1,'cash_exchange','AFN',219000,'USD',3000,73,null,null,1500],
  // ازحساب + خرید → حساب خرید = شرکت (قفل) و طرف مقابل (مشتری) روی حساب فروش
  [2,'account_exchange','USD',1500,'PKR',422250,281.5,null,$custIds[0],800],
  [3,'account_exchange','PKR',281500,'USD',1000,281.5,null,$custIds[1],600],
  [4,'client_to_client','AFN',73000,'USD',1000,73,$custIds[2],$custIds[3],450],
  [5,'cash_exchange','USD',2600,'AFN',189800,73,null,null,1350],
];
foreach ($exData as $i => $x) {
  [$back,$type,$pc,$pa,$sc,$sa,$rate,$buyI,$sellI,$pl] = $x;
  // جهت فارمول = جهت درست جفت ارز (خرید قوی‌تر → ضرب ، خرید ضعیف‌تر → تقسیم)
  // قبلاً بر اساس «آیا ارز فروش دالر است» تعیین می‌شد که برای همه ردیف‌ها برعکس درمی‌آمد.
  $formula = ex_auto_formula($pc, $sc);
  $rd = $rate;                                     // نرخ بازار = نرخ معامله (معامله در نرخ بازار)
  $sad = ex_market_sale_amount((float)$pa, (float)$rd, $formula);   // مبلغ فروش در نرخ بازار
  [$plCalc, $plStatus] = ex_profit((float)$sa, (float)$sad, (float)$rate, (float)$rd, 'sale_amount');
  $insE2 = $db->prepare("INSERT INTO exchanges(date,ex_type,sale_purchase,purchase_currency,purchase_amount,sale_currency,sale_amount,rate,formula,purchase_account,sale_account,description,profit_loss,daily_rate,rate_field_default,sale_amount_default,profit_status,calculation_input,created_by,created_at) VALUES(" . implode(',', array_fill(0, 20, '?')) . ")");
  $insE2->execute([d($back),$type,'purchase',$pc,$pa,$sc,$sa,$rate,$formula,
    $buyI!==null?$buyI:$company,$sellI!==null?$sellI:$company,'تبادله نمونه #'.($i+1),$plCalc,$rd,$rd,$sad,$plStatus,'sale_amount','admin',$ts]);
}

// ---------------- 6) انتقالات حساب‌به‌حساب: 6 ریکورد ----------------
$insT = $db->prepare("INSERT INTO transactions(date,trans_num,currency,amount,from_account,to_account,description,status,created_by,created_at) VALUES(" . implode(',', array_fill(0, 10, '?')) . ")");
$txData = [
  [0,'USD',500,1,2,'انتقال بین حساب مشتریان','done'],
  [1,'AFN',45000,2,3,'انتقال افغانی','done'],
  [2,'USD',750,3,4,'انتقال دالر','pending'],
  [3,'PKR',120000,4,5,'انتقال کلداری','done'],
  [4,'USD',300,5,6,'انتقال نقدی','pending'],
  [5,'AFN',68000,6,7,'تسویه حساب','done'],
];
foreach ($txData as $i => $t) {
  [$back,$cur,$amt,$fI,$tI,$desc,$st] = $t;
  $insT->execute([d($back),'T-'.str_pad((string)($i+1),4,'0',STR_PAD_LEFT),$cur,$amt,$custIds[$fI],$custIds[$tI],$desc,$st,'admin',$ts]);
}

// ---------------- 7) مصارف: 4 ریکورد ----------------
$insX = $db->prepare("INSERT INTO expenses(date,ex_type,title,category,currency1,amount1,currency2,amount2,description,created_by,created_at) VALUES(" . implode(',', array_fill(0, 11, '?')) . ")");
$expData = [
  [0,'برق','برق','AFN',3500,'کریدیت برق ماهانه'],
  [1,'انترنت','انترنت','USD',30,'انترنت ماهانه'],
  [3,'معاشات','معاشات','AFN',45000,'معاش نگهبان'],
  [5,'مصارف متفرقه','مصارف متفرقه','USD',55,'خرید اقلام اداری'],
];
foreach ($expData as $i => $x) {
  [$back,$cat,$title,$cur,$amt,$desc] = $x;
  $insX->execute([d($back),'expense',$title,$cat,$cur,$amt,'','', $desc,'admin',$ts]);
}

// ---------------- 8) فعالیت‌ها ----------------
log_activity('دیتای نمونه ۵۰+ ریکورد ذخیره شد (مشتریان/حواله‌ها/ژورنال/تبادله/انتقالات/مصارف)', 'All');

file_put_contents($flag, date('c'));
echo "Seeded OK:\n";
echo '  customers: ' . count($customers) . "\n";
echo '  sent_hawala: ' . count($sentData) . "\n";
echo '  rec_hawala: ' . count($recData) . "\n";
echo '  journal_entries: ' . count($journalData) . "\n";
echo '  exchanges: ' . count($exData) . "\n";
echo '  transactions: ' . count($txData) . "\n";
echo '  expenses: ' . count($expData) . "\n";
echo '  TOTAL: ' . (count($customers)+count($sentData)+count($recData)+count($journalData)+count($exData)+count($txData)+count($expData)) . "\n";
