<?php
declare(strict_types=1);

// Files live in SQLite, never in a public upload directory. No biometric matching.
function rec_document_slots(): array {
  return ['photo'=>'عکس تحویل‌گیرنده','tazkira_front'=>'روی تذکره','tazkira_back'=>'پشت تذکره','fingerprint'=>'اثر انگشت','signature'=>'رسید امضا شده','other'=>'سند دیگر'];
}
function rec_document_data(string $kind, string $content): array {
  if (!isset(rec_document_slots()[$kind])) throw new InvalidArgumentException('نوع سند نامعتبر است.');
  $size=strlen($content);
  if ($size===0 || $size>2*1024*1024) throw new InvalidArgumentException('هر سند باید غیرخالی و حداکثر ۲ مگابایت باشد.');
  $mime='';
  $info=@getimagesizefromstring($content);
  if ($info && in_array($info['mime'],['image/jpeg','image/png','image/webp'],true)) {
    if ($info[0]*$info[1]>40000000) throw new InvalidArgumentException('ابعاد عکس بیش از حد مجاز است.');
    $mime=$info['mime'];
  } elseif ($kind!=='photo' && strncmp($content,'%PDF-',5)===0 && strpos(substr($content,-2048),'%%EOF')!==false) {
    $mime='application/pdf';
  }
  if ($mime==='') throw new InvalidArgumentException('فقط عکس JPG/PNG/WebP و سند PDF پذیرفته می‌شود؛ عکس شخص باید تصویر باشد.');
  return ['kind'=>$kind,'mime'=>$mime,'size'=>$size,'sha256'=>hash('sha256',$content),'content'=>$content];
}
function rec_read_uploads(array $uploads): array {
  $files=[];$total=0;
  foreach ($uploads as $kind=>$file) {
    if (!isset(rec_document_slots()[$kind]) || !is_array($file) || !isset($file['error']) || is_array($file['error'])) throw new InvalidArgumentException('ساختار فایل نامعتبر است.');
    if ($file['error']===UPLOAD_ERR_NO_FILE) continue;
    if ($file['error']!==UPLOAD_ERR_OK) throw new InvalidArgumentException('آپلود سند کامل نشد؛ حجم و تنظیمات سرور را بررسی کنید.');
    $tmp=$file['tmp_name']??null;
    if (!is_string($tmp) || !is_uploaded_file($tmp)) throw new InvalidArgumentException('فایل آپلود معتبر نیست.');
    if (filesize($tmp)>2*1024*1024) throw new InvalidArgumentException('هر فایل حداکثر ۲ مگابایت است.');
    $content=file_get_contents($tmp);
    if ($content===false) throw new RuntimeException('خواندن سند انجام نشد.');
    $total+=strlen($content);
    if ($total>10*1024*1024) throw new InvalidArgumentException('مجموع اسناد حداکثر ۱۰ مگابایت است.');
    $files[]=rec_document_data((string)$kind,$content);
  }
  return $files;
}
