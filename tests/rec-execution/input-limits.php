<?php
require __DIR__.'/bootstrap.php';
$n=0;
function ck($condition,string $message):void{global $n;if(!$condition)throw new RuntimeException('FAIL '.$message);$n++;}
function rejects_input(array $overrides):void{
  $rejected=false;
  try{rec_execution_input(db(),input(1,'company',$overrides),row(1));}catch(InvalidArgumentException $e){$rejected=true;}
  ck($rejected,'invalid or overlong identity must be rejected');
}
seed(1);
foreach(['recipient_name'=>150,'father_name'=>150,'tazkira'=>100,'address'=>500,'notes'=>1500] as $field=>$limit){
  foreach(['A','م','😀'] as $character){
    $text=str_repeat($character,$limit);
    $accepted=rec_execution_input($db,input(1,'company',[$field=>$text]),row(1));
    ck($accepted[$field]===$text,"$field accepts $limit Unicode characters");
    rejects_input([$field=>$text.$character]);
  }
}
foreach(['recipient_name','phone','tazkira','father_name','address','notes'] as $field){
  foreach(["\xC3(","\xED\xA0\x80"] as $bad)rejects_input([$field=>$bad]);
}
$multiline="خط اول\nخط دوم\tملاحظه";
$v=rec_execution_input($db,input(1,'company',['notes'=>$multiline]),row(1));
ck($v['notes']===$multiline,'valid Persian multiline notes retained');
// Multipart serializes a textarea's single newline as CRLF on the wire.
$wireText=str_repeat("م\r\n",750);
$v=rec_execution_input($db,input(1,'company',['notes'=>$wireText]),row(1));
ck($v['notes']===rtrim($wireText),'1500 textarea characters remain valid after multipart CRLF conversion');
rejects_input(['notes'=>$wireText.'A']);
// Invalid inputs must fail before any payment, document revision or audit write.
foreach([false,true] as $editing){
  if($editing)execute_test(1);
  $before=row(1);$count=(int)$db->query('SELECT COUNT(*) FROM rec_executions')->fetchColumn();$cash=cash_sums();
  $rejected=false;
  try{
    $data=input(1,'company',['recipient_name'=>"\xC3("]);
    if($editing)update_rec_execution($db,1,$data,[],'Invalid request');
    else execute_pending_rec($db,1,$data,[],'Invalid request');
  }catch(InvalidArgumentException $e){$rejected=true;}
  ck($rejected&&row(1)===$before&&cash_sums()===$cash&&(int)$db->query('SELECT COUNT(*) FROM rec_executions')->fetchColumn()===$count,'bad UTF-8 rolls back execution/revision');
}
echo "$n identity encoding/length checks passed\n";
