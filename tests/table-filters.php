<?php
$_SERVER["REQUEST_URI"] = "/test";
require dirname(__DIR__).'/_apps/developer/classes/zDBAdmin.php';
$columns=array(array('name'=>'id','type'=>'int','binary'=>false),array('name'=>'name','type'=>'varchar(255)','binary'=>false),array('name'=>'created','type'=>'datetime','binary'=>false),array('name'=>'raw','type'=>'blob','binary'=>true));
list($sql,$params)=zDBAdmin::filterWhere(json_encode(array(array('field'=>'id','op'=>'gte','value'=>'10'),array('field'=>'name','op'=>'contains','value'=>"a%' OR 1=1 --"),array('field'=>'created','op'=>'eq','value'=>'2026-12-12'))),$columns);
if(strpos($sql,'OR 1=1')!==false || $params!==array('10',"%a!%' OR 1=1 --%",'2026-12-12') || strpos($sql,'DATE(`created`) = ?')===false){throw new Exception('Conditions were not safely bound');}
foreach(array(array('field'=>'name` OR 1=1','op'=>'eq','value'=>'x'),array('field'=>'raw','op'=>'eq','value'=>'x'),array('field'=>'id','op'=>'eq','value'=>'10 OR 1=1'),array('field'=>'created','op'=>'eq','value'=>'2026-02-31'),array('field'=>'name','op'=>'DELETE','value'=>'x')) as $bad){
 try{zDBAdmin::filterWhere(array($bad),$columns);throw new Exception('Invalid filter accepted');}catch(InvalidArgumentException $e){}
}
list($sql,$params)=zDBAdmin::filterWhere(array(array('field'=>'name','op'=>'empty')),$columns);
if(strpos($sql,'IS NULL')===false || $params){throw new Exception('Empty filter failed');}
echo "Server filter field/operator validation, typed values, null checks and parameter binding passed\n";
