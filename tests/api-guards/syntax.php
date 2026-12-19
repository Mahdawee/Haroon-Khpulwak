<?php
// Gate سینتکس: بالانس آکولاد/پرانتز/براکت در تمام فایل‌های PHP اپ (بدون اجرای کد).
// خطاهایی مثل «Unmatched '}'» (که دو بار به گزارش‌ها رسید) همین‌جا گرفته می‌شوند.
$root = dirname(__DIR__, 2);
$fails = 0; $count = 0;
$skipDirs = ['.git','node_modules','vendor','.arena','data','__pycache__'];
$it = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
  new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
  function ($f) use ($skipDirs) { return $f->isDir() ? !in_array($f->getFilename(), $skipDirs, true) : true; }
));
foreach ($it as $f) {
  if (!str_ends_with($f->getFilename(), '.php')) continue;
  $count++;
  $src = file_get_contents($f->getPathname());
  $stack = [];
  $pairs = ['}' => '{', ')' => '(', ']' => '['];
  foreach (token_get_all($src) as $tok) {
    if (is_string($tok)) {
      if ($tok === '{' || $tok === '(' || $tok === '[') $stack[] = $tok;
      elseif (isset($pairs[$tok])) { if (array_pop($stack) !== $pairs[$tok]) { echo "FAIL {$f->getPathname()}: unmatched $tok\n"; $fails++; break; } }
      continue;
    }
    if ($tok[0] === T_CURLY_OPEN || (defined('T_DOLLAR_OPEN_CURLY_BRACES') && $tok[0] === T_DOLLAR_OPEN_CURLY_BRACES)) $stack[] = '{';
  }
  if ($stack) { echo "FAIL {$f->getPathname()}: unopened-closed structure remains (".count($stack).")\n"; $fails++; }
}
echo $fails ? "FAILS: $fails\n" : "OK syntax-guard: $count files balanced\n";
exit($fails ? 1 : 0);
