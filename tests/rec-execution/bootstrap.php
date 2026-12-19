<?php
declare(strict_types=1);
define('BASE_DIR',dirname(__DIR__,2));define('DB_FILE',':memory:');define('APP_NAME','TEST');define('DATA_DIR',sys_get_temp_dir());
require BASE_DIR.'/db.php';
$config=file_get_contents(BASE_DIR.'/config.php');eval(substr($config,strpos($config,'function e(')));
require BASE_DIR.'/lib/balance.php';require BASE_DIR.'/lib/rec_execution.php';
require BASE_DIR.'/lib/customer_statement.php';require BASE_DIR.'/lib/reports.php';require BASE_DIR.'/lib/i18n.php';require BASE_DIR.'/lib/jalali.php';require BASE_DIR.'/lib/datex.php';require BASE_DIR.'/lib/listui.php';
$db=db();$db->exec(file_get_contents(BASE_DIR.'/schema.sql'));db_migrate($db);
$_SESSION=['user'=>['id'=>1,'name'=>'Tester','role'=>'admin']];
$db->exec("INSERT INTO customers(id,code,firstname,ctype) VALUES('company','1','Company','general'),('rep','2','Agent','rep'),('client','3','Client','general')");
$db->exec("INSERT INTO currencies(code,name_fa) VALUES('USD','Dollar'),('AFN','Afghani')");
function row(int $id):array{$s=db()->prepare('SELECT * FROM rec_hawala WHERE id=?');$s->execute([$id]);return $s->fetch(PDO::FETCH_ASSOC)?:[];}
function input(int $id,string $to='company',array $overrides=[]):array{return array_replace(['to_account'=>$to,'mode'=>$to==='company'?'cash':'account','execution_date'=>'2024-01-03','recipient_name'=>'احمد احمدی','phone'=>'+93 700 123 456','tazkira'=>'1403-123-456','confirmed'=>'1','version'=>rec_execution_version(row($id))],$overrides);}
function execute_test(int $id,string $to='company',array $overrides=[],array $files=[]):int{return execute_pending_rec(db(),$id,input($id,$to,$overrides),$files,'Tester');}
function seed(int $id,string $to='',string $type='rec_hawala_without_account',string $status='pending'):void{
$s=db()->prepare('INSERT INTO rec_hawala(id,date,hawala_num,sender,receiver,from_account,to_account,rec_type,status,send_amount,send_currency,rec_amount,rec_currency,description) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
$s->execute([$id,'2024-01-01','R'.$id,'فرستنده تست','گیرنده تست','rep',$to,$type,$status,100,'USD',6800,'AFN','user note']);}
function render_page(string $page,array $get=[]):string{$_GET=$get;ob_start();try{include BASE_DIR.'/pages/'.$page.'.php';return ob_get_contents();}finally{ob_end_clean();}}
