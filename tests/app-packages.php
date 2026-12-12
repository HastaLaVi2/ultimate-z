<?php
require dirname(__DIR__) . '/_classes/zAppManifest.php';
require dirname(__DIR__) . '/_classes/zAppInstaller.php';
$folder=sys_get_temp_dir().'/uz-package-tests-'.bin2hex(random_bytes(5));mkdir($folder);
function manifest() { return array('id'=>'test-library','name'=>'Test Library','version'=>'1.0.0','type'=>'library','scope'=>'both','assets'=>array('css'=>array('assets/test.css'),'js'=>array('assets/test.js'))); }
function archive($folder,$app,$extra=array()) {
    $path=$folder.'/'.bin2hex(random_bytes(4)).'.zip';$zip=new ZipArchive();$zip->open($path,ZipArchive::CREATE);
    $zip->addFromString('app.json',json_encode($app));$zip->addFromString('assets/test.css','body { --test: 1; }');$zip->addFromString('assets/test.js','window.uzPackageTest = true;');
    foreach($extra as $name=>$content){$zip->addFromString($name,$content);} $zip->close();return $path;
}
function rejected($zip) { try { zAppInstaller::inspect($zip); throw new Exception('Unsafe package accepted'); } catch (RuntimeException $e) {} catch (InvalidArgumentException $e) {} }
try {
    $valid=archive($folder,manifest());$result=zAppInstaller::inspect($valid);
    if($result['app']['type']!=='library' || count($result['files'])!==3){throw new Exception('Library inspection failed');}
    foreach(array('../escape.php','/absolute.php','assets/../../escape.php','assets\\escape.php','.htaccess','assets/.user.ini','assets/test.PHP') as $bad){rejected(archive($folder,manifest(),array($bad=>'bad')));}
    $app=manifest();$app['required']=true;rejected(archive($folder,$app));
    $app=manifest();$app['assets']['js']=array('missing.js');rejected(archive($folder,$app));
    $app=array('id'=>'test-tool','name'=>'Test Tool','version'=>'1.0.0','type'=>'application','entry'=>'/_admin/apps/test-tool','routes'=>array(array('url'=>'/_admin/apps/test-tool','template'=>'admin/_template.tpl','starter'=>'starters/_starter.php')));
    $valid=archive($folder,$app,array('admin/_template.tpl'=>'{extends file="_main.tpl"}','starters/_starter.php'=>'<?php class zPageStarter extends zPage {}'));
    zAppInstaller::inspect($valid);
    $app['routes'][0]['url']='/_admin/preferences';rejected(archive($folder,$app,array('admin/_template.tpl'=>'test','starters/_starter.php'=>'test')));
    $path=archive($folder,manifest());$zip=new ZipArchive();$zip->open($path);$zip->addFromString('assets/link','/etc/passwd');$zip->setExternalAttributesName('assets/link',ZipArchive::OPSYS_UNIX,0120777<<16);$zip->close();rejected($path);
    echo "Application/library manifests, route ownership, traversal, configuration files and symlink ZIP checks passed\n";
} finally { foreach(glob($folder.'/*') as $file){unlink($file);}rmdir($folder); }
