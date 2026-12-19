<?php
// PHP built-in server router. Keep database/backups (including private KYC BLOBs)
// off the public static-file surface. Use: php -S 127.0.0.1:8899 router.php
// If someone opens router.php directly under Apache/FPM it would print a blank
// page — send them to the app instead of looking broken.
if(PHP_SAPI!=='cli-server' && PHP_SAPI!=='cli'){header('Location: index.php?page=dashboard');exit;}
$path=rawurldecode((string)parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH));
$parts=[];
foreach(explode('/',str_replace('\\','/',$path)) as $part){
  if($part===''||$part==='.')continue;
  if($part==='..'){array_pop($parts);continue;}
  $parts[]=$part;
}
$normalized=strtolower(implode('/',$parts));
$blocked=str_contains($path,"\0") || preg_match('~^(?:\.git|tests|node_modules)(?:/|$)~',$normalized)
  || ($normalized==='data' || (str_starts_with($normalized,'data/')&&!str_starts_with($normalized,'data/uploads/')));
if($blocked){http_response_code(403);header('Content-Type: text/plain; charset=utf-8');echo 'Forbidden';return true;}
return false;
