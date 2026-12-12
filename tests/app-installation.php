<?php
/** Run against an isolated, disposable database; never modifies the installed site's database. */
foreach(array('UZ_TEST_HOST','UZ_TEST_USER','UZ_TEST_PASSWORD') as $key) { if(getenv($key)===false){fwrite(STDERR,"Set UZ_TEST_HOST, UZ_TEST_USER and UZ_TEST_PASSWORD for a disposable database test.\n");exit(2);} }
require dirname(__DIR__) . '/_classes/zAppManifest.php';require dirname(__DIR__) . '/_classes/zAppInstaller.php';
define('ZSETUP',true);$schema=require dirname(__DIR__) . '/_setup/schema.php';
$conn=new mysqli(getenv('UZ_TEST_HOST'),getenv('UZ_TEST_USER'),getenv('UZ_TEST_PASSWORD'));
$name='uz_app_test_'.bin2hex(random_bytes(5));$root=sys_get_temp_dir().'/'.$name;mkdir($root);mkdir($root.'/_apps');
try {
 $conn->query('CREATE DATABASE `'.$name.'`');$conn->select_db($name);$conn->query("SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");
 foreach($schema['sql'] as $sql){$conn->query($sql);}
 $db=new class($conn){public $conn;public function __construct($conn){$this->conn=$conn;}public function select($sql){return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);}};
 $app=array('id'=>'isolated-tool','name'=>'Isolated Tool','version'=>'1.0.0','entry'=>'/_admin/apps/isolated-tool','routes'=>array(array('url'=>'/_admin/apps/isolated-tool','name'=>'Tool','template'=>'admin/_template.tpl','starter'=>'starters/_starter.php')));
 $archive=$root.'/test.zip';$zip=new ZipArchive();$zip->open($archive,ZipArchive::CREATE);$zip->addFromString('app.json',json_encode($app));$zip->addFromString('admin/_template.tpl','{extends file="_main.tpl"}');$zip->addFromString('starters/_starter.php','<?php file_put_contents(__DIR__."/EXECUTED", "bad");');$zip->close();
 $installer=new zAppInstaller($root,$db);$admin=(object)array('id_rank'=>1);$installer->install($archive,$admin);
 $installed=json_decode(file_get_contents($root.'/_apps/isolated-tool/app.json'),true);
 if(!$installed['pages'] || !is_file($root.'/_apps/isolated-tool/starters/_starter.php') || file_exists($root.'/_apps/isolated-tool/starters/EXECUTED')){throw new Exception('Installation executed package code or missed files');}
 if((int)$conn->query("SELECT enabled FROM zApps WHERE app_id='isolated-tool'")->fetch_assoc()['enabled']!==0){throw new Exception('New application is not disabled');}
 $count=$conn->query('SELECT COUNT(*) AS n FROM zPages')->fetch_assoc()['n'];
 try{$installer->install($archive,$admin);throw new Exception('Duplicate package accepted');}catch(RuntimeException $e){}
 if($conn->query('SELECT COUNT(*) AS n FROM zPages')->fetch_assoc()['n']!==$count){throw new Exception('Duplicate package modified pages');}
 try{$installer->install($archive,(object)array('id_rank'=>2));throw new Exception('Editor installation allowed');}catch(RuntimeException $e){}
 // A route conflict must roll back the entire new package.
 $app['id']='conflicting-tool';$app['entry']='/_admin/apps/conflicting-tool';$app['routes'][0]['url']=$app['entry'];
 $conn->query("INSERT INTO zPages (id_page,url,area,all_options) VALUES (998,'/_admin/apps/conflicting-tool','back','null')");
 $zip=new ZipArchive();$zip->open($archive,ZipArchive::OVERWRITE);$zip->addFromString('app.json',json_encode($app));$zip->addFromString('admin/_template.tpl','test');$zip->addFromString('starters/_starter.php','<?php');$zip->close();
 try{$installer->install($archive,$admin);throw new Exception('Conflicting route accepted');}catch(RuntimeException $e){}
 if(file_exists($root.'/_apps/conflicting-tool') || glob($root.'/_apps/.install-*')){throw new Exception('Failed installation left files');}
 echo "Isolated app installation, page registration, default-disabled state, permissions and rollback checks passed\n";
} finally {
 $conn->query('DROP DATABASE IF EXISTS `'.$name.'`');
 foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST) as $item){$item->isDir()?rmdir($item->getPathname()):unlink($item->getPathname());}rmdir($root);
}
