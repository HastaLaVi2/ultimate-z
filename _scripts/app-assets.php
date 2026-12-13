<?php
/** Public, activation-aware asset gateway. Application PHP/templates remain inaccessible. */
$root=dirname(__DIR__);
$path=isset($_SERVER['PATH_INFO']) ? ltrim($_SERVER['PATH_INFO'],'/') : '';
$parts=explode('/',$path,2);
if(count($parts)!==2 || !preg_match('/^[a-z][a-z0-9-]{0,63}$/D',$parts[0])){http_response_code(404);exit;}
try {
    require_once $root . '/_config/z.php';
    $_SERVER['REQUEST_URI']=$_SERVER['REQUEST_URI'] ?? '';
    require_once $root . '/_classes/zThis.php';
    require_once $root . '/_config/zDB.php';
    require_once $root . '/_classes/zAppManifest.php';
    require_once $root . '/_classes/zApps.php';
    $apps=new zApps();$app=$apps->get($parts[0]);
    if(!$app || !$app['enabled'] || strpos($parts[1],'assets/')!==0){http_response_code(404);exit;}
    $types=array('css'=>'text/css','js'=>'application/javascript','map'=>'application/json','json'=>'application/json','svg'=>'image/svg+xml','eot'=>'application/vnd.ms-fontobject','woff'=>'font/woff','woff2'=>'font/woff2','ttf'=>'font/ttf','otf'=>'font/otf','png'=>'image/png','jpg'=>'image/jpeg','jpeg'=>'image/jpeg','gif'=>'image/gif','webp'=>'image/webp','ico'=>'image/x-icon');
    $extension=strtolower(pathinfo($parts[1],PATHINFO_EXTENSION));
    if(!isset($types[$extension])){http_response_code(404);exit;}
    $file=zAppManifest::file($root,$app['id'],$parts[1]);
    if($extension==='svg'){header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; sandbox");}
    header('Content-Type: '.$types[$extension]);header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=3600');
    header('ETag: "' . filemtime($file) . '-' . filesize($file) . '"');
    readfile($file);
} catch(Throwable $e) { http_response_code(404); }
