<?php
require dirname(__DIR__) . '/_classes/zAppManifest.php';
$root=sys_get_temp_dir().'/uz-legacy-test-'.bin2hex(random_bytes(5));
mkdir($root.'/_setup/migrations',0755,true);mkdir($root.'/_apps');mkdir($root.'/_builds/old-widget',0755,true);
copy(dirname(__DIR__).'/_setup/migrations/0.4.9.php',$root.'/_setup/migrations/0.4.9.php');
foreach(array('register-app-pages.php','app-pages.php') as $file){copy(dirname(__DIR__).'/_setup/'.$file,$root.'/_setup/'.$file);}
foreach(array('notifications','translations') as $app){mkdir($root.'/_apps/'.$app);copy(dirname(__DIR__).'/_apps/'.$app.'/schema.php',$root.'/_apps/'.$app.'/schema.php');}
file_put_contents($root.'/_builds/old-widget/_build.php','<?php file_put_contents(__DIR__."/EXECUTED","bad"); class OldWidget { public function __construct() { $this->nameStarter = "Old Widget"; $this->active = false; $this->createdPages = array(900); } }');
$db=new class {public $sql=array();public function trim($v){return addslashes($v);}public function select($sql){if(strpos($sql,'id_page=900')!==false){return array(array('id_page'=>900,'url'=>'/_admin/old-widget','area'=>'back'));}return array();}public function execute($sql){$this->sql[]=$sql;return true;}};
try {
 $migrate=require $root.'/_setup/migrations/0.4.9.php';$migrate($db);$migrate($db);
 $files=glob($root.'/_apps/*/app.json');if(count($files)!==1 || is_dir($root.'/_builds/old-widget')){throw new Exception('Legacy import did not move the folder once');}
 $app=zAppManifest::read($files[0]);
 if($app['name']!=='Old Widget' || $app['pages']!==array(900) || $app['entry']!=='/_admin/old-widget' || file_exists(dirname($files[0]).'/EXECUTED')){throw new Exception('Legacy import metadata or execution check failed');}
 $sql=implode("\n",$db->sql);if(strpos($sql,",0)")===false){throw new Exception('Disabled state was not preserved');}
 echo "Legacy builds become independent applications without executing import code; repeated migration preserves one folder\n";
} finally {
 foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST) as $item){$item->isDir()?rmdir($item->getPathname()):unlink($item->getPathname());}rmdir($root);
}
