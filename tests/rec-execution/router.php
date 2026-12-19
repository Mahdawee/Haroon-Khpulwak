<?php
$n=0;
foreach(['/data/sarafi.db','/data/sarafi.db-wal','/data/backups/test.db','/data','/data/','/%64ata/sarafi.db','/data/uploads/../sarafi.db','/.git/config','/tests/rec-execution/render.php','/data\\sarafi.db'] as $path){
$_SERVER['REQUEST_URI']=$path;ob_start();$result=include dirname(__DIR__,2).'/router.php';$body=ob_get_clean();if($result!==true||$body!=='Forbidden')throw new RuntimeException('unprotected '.$path);$n++;
}
foreach(['/index.php?page=rec_execute&id=1','/api/rec_document.php?id=1','/assets/js/app.js','/data/uploads/letterhead.png'] as $path){$_SERVER['REQUEST_URI']=$path;ob_start();$result=include dirname(__DIR__,2).'/router.php';$body=ob_get_clean();if($result!==false||$body!=='')throw new RuntimeException('blocked valid path '.$path);$n++;}
echo "$n private static-route checks passed\n";
