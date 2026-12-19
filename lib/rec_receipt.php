<?php
function rec_receipt_fields(array $r, ?array $entry): array {
  return ['نمبر حواله'=>$r['hawala_num'],'تاریخ دریافت / ثبت'=>fdate($r['date']),
    'تاریخ اجرا'=>!empty($r['execution_date'])?fdate($r['execution_date']):'ثبت نشده',
    'مبلغ'=>fa_num($r['send_amount']).' '.$r['send_currency'],'فرستنده'=>$r['sender'],'گیرندهٔ حواله'=>$r['receiver'],
    'نمایندگی'=>account_label($r['from_account']),'نوع اجرا'=>$r['rec_type']==='rec_hawala_without_account'?'نقد':'ازحساب',
    'حساب مقصد'=>account_label($r['to_account']),'تحویل‌گیرنده'=>$entry['recipient_name']??'ثبت نشده',
    'تلفون'=>$entry['phone']??'ثبت نشده','نمبر تذکره'=>$entry['tazkira']??'ثبت نشده',
    'نام پدر'=>$entry['father_name']??'','آدرس'=>$entry['address']??''];
}
