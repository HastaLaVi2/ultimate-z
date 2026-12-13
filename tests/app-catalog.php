<?php
require dirname(__DIR__) . '/_apps/app-store/classes/zAppCatalog.php';
$apps=new class {public function all(){return array(array('id'=>'custom-library','name'=>'Custom Library','version'=>'1.0.0','type'=>'library','required'=>false));}};
$entries=zAppCatalog::entries($apps);
$byId=array_column($entries,null,'id');
foreach(array('smarty','phpmailer','tr_virtual-pos') as $folder){ // PHP libraries; the JS/CSS ones are library apps in _apps
 $item=$byId['core-script-'.$folder] ?? null;
 if(!$item || !$item['required'] || !$item['enabled'] || $item['type']!=='library'){throw new Exception('Missing bundled package: '.$folder);}
}
if($byId['core-script-smarty']['version']!=='5.9.1' || $byId['custom-library']['required']){throw new Exception('Package metadata or uploaded-library controls changed');}
if($byId['core-script-tr_virtual-pos']['name']!=='Türkiye Sanal POS' || $byId['core-script-tr_virtual-pos']['platform']!=='PHP' || isset($byId['core-script-virtual-pos'])){throw new Exception('Turkish POS package naming changed');}
$root=sys_get_temp_dir().'/uz-catalog-test-'.bin2hex(random_bytes(5));mkdir($root.'/_scripts/test',0755,true);
file_put_contents($root.'/_scripts/test/info.php','<?php file_put_contents(__DIR__."/executed", "bad"); $script["name"] = "Test"; $script["version"] = "1.0.0";');
try {
 $result=zAppCatalog::entries($apps,$root);
 if(count($result)!==2 || is_file($root.'/_scripts/test/executed')){throw new Exception('Catalog executed PHP metadata');}
 echo "Bundled script inventory, accurate Smarty metadata and non-executing catalog checks passed\n";
} finally {unlink($root.'/_scripts/test/info.php');rmdir($root.'/_scripts/test');rmdir($root.'/_scripts');rmdir($root);}
