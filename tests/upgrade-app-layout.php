<?php
/** Usage: isolated test DB credentials + old release ZIP and staged package ZIP paths. */
foreach(array('UZ_TEST_HOST','UZ_TEST_USER','UZ_TEST_PASSWORD') as $key){if(getenv($key)===false){exit(2);}}
if($argc!==3){fwrite(STDERR,"Provide a 0.4.8 ZIP and a staged 0.4.9 ZIP\n");exit(2);}
$root=sys_get_temp_dir().'/uz-upgrade-test-'.bin2hex(random_bytes(5));mkdir($root);
$old=new ZipArchive();$old->open($argv[1]);$old->extractTo($root);$old->close();
$conn=new mysqli(getenv('UZ_TEST_HOST'),getenv('UZ_TEST_USER'),getenv('UZ_TEST_PASSWORD'));
$name='uz_upgrade_'.bin2hex(random_bytes(5));$conn->query('CREATE DATABASE `'.$name.'`');$conn->select_db($name);$conn->query("SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");
class zDB { public static $test; public static function get(){return self::$test;} }
zDB::$test=new class($conn){public $conn;public function __construct($conn){$this->conn=$conn;}public function select($sql){return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);}public function execute($sql){return $this->conn->query($sql);}public function trim($value){return $this->conn->real_escape_string($value);}};
try {
 define('ZSETUP',true);$schema=require $root.'/_setup/schema.php';foreach($schema['sql'] as $sql){$conn->query($sql);}
 file_put_contents($root.'/_config/z.php','<?php // configuration to preserve');
 file_put_contents($root.'/_templates/default/_template.tpl','custom theme to preserve');
 file_put_contents($root.'/_media/uploaded-test.txt','uploaded file to preserve');
 mkdir($root.'/_apps/existing-custom');file_put_contents($root.'/_apps/existing-custom/app.json','{"id":"existing-custom","name":"Custom","version":"1.0.0","type":"library"}');
 $pair=sodium_crypto_sign_keypair();$public=base64_encode(sodium_crypto_sign_publickey($pair));
 $signature=base64_encode(sodium_crypto_sign_detached(file_get_contents($argv[2]),sodium_crypto_sign_secretkey($pair)));
 $source=file_get_contents($root.'/_classes/zUpdate.php');
 $source=str_replace('class zUpdate {','class zUpdateLegacy {',$source);
 $source=preg_replace('/const PUBLIC_KEY = "[^"]+";/', 'const PUBLIC_KEY = "'.$public.'";',$source);
 eval('?>'.$source);
 class UpgradeFixture extends zUpdateLegacy {
  public $package;public $signature;
  protected function http($url,array $headers=array()) {
   if(substr($url,-4)==='.sig'){return $this->signature;}
   return json_encode(array('tag_name'=>'v0.4.9','body'=>'fixture','assets'=>array(array('name'=>'ultimate-z-0.4.9.zip','browser_download_url'=>'https://fixture/package.zip'),array('name'=>'ultimate-z-0.4.9.zip.sig','browser_download_url'=>'https://fixture/package.zip.sig'))));
  }
  protected function download($url,$file){if(!copy($this->package,$file)){throw new Exception('Fixture copy failed');}}
 }
 $updater=new UpgradeFixture($root);$updater->package=$argv[2];$updater->signature=$signature;$result=$updater->install();
 if($result['from']!=='0.4.8'||$result['to']!=='0.4.9'){throw new Exception('Wrong upgrade versions');}
 if(!is_file($root.'/_apps/users/admin/_template.tpl')||is_file($root.'/_admin/users/_template.tpl')||is_file($root.'/_apps/builds/app.json')){throw new Exception('App-owned file transition failed');}
 if(file_get_contents($root.'/_templates/default/_template.tpl')!=='custom theme to preserve'||!is_file($root.'/_apps/existing-custom/app.json')||!is_file($root.'/_media/uploaded-test.txt')||file_get_contents($root.'/_config/z.php')!=='<?php // configuration to preserve'){throw new Exception('Site files were not preserved');}
 if(!is_file($root.'/_apps/notifications/classes/zNotifications.php') || !is_file($root.'/_apps/translations/classes/zTranslationOverrides.php') || !is_file($root.'/_scripts/tr_virtual-pos/autoload.php') || is_file($root.'/_scripts/virtual-pos/info.php')){throw new Exception('New applications or renamed Turkish POS package missing');}
 foreach(array('zNotifications','zTranslationOverrides') as $table){if(!$conn->query("SHOW TABLES LIKE '$table'")->num_rows){throw new Exception('New application table missing: '.$table);}}
 if($conn->query("SELECT id_page FROM zPages WHERE id_page IN (42,43) AND subpage=0")->num_rows!==2){throw new Exception('New application routes missing');}
 if($conn->query("SELECT app_id FROM zApps WHERE app_id='builds'")->num_rows){throw new Exception('Grouped Builds app remained');}
 echo "0.4.8 updater installs 0.4.9 app layout and database migration; theme, configuration, media and custom applications preserved\n";
 echo "Fixture uses a temporary signing key; the production release key is unchanged\n";
} finally {
 $conn->query('DROP DATABASE IF EXISTS `'.$name.'`');
 foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST) as $item){$item->isDir()?rmdir($item->getPathname()):unlink($item->getPathname());}rmdir($root);
}
