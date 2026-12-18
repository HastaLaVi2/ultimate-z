<?php
// Application-owned files and independently managed legacy extensions.
if (count(get_included_files()) == 1) { exit; }
return function ($db) {
    $root=dirname(__DIR__,2);
    $register = require dirname(__DIR__) . '/register-app-pages.php'; $register($db);
    foreach (array('notifications','translations') as $app) {
        foreach (require $root.'/_apps/'.$app.'/schema.php' as $table=>$columns) {
            $db->execute('CREATE TABLE IF NOT EXISTS `'.$table.'` ('.$columns.') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        }
        $db->execute("INSERT IGNORE INTO zApps (app_id,enabled) VALUES ('$app',1)");
    }
    // rename() between folders fails on some hosts (Windows/IIS permissions): copy and delete instead
    $move=function($from,$to){
        if(@rename($from,$to)){return true;}
        if(!@mkdir($to,0755,true)){return false;}
        $length=strlen(rtrim($from,'/\\'))+1;
        foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($from,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::SELF_FIRST) as $item){
            $target=$to.'/'.str_replace('\\','/',substr($item->getPathname(),$length));
            if($item->isDir()){if(!is_dir($target)&&!@mkdir($target,0755,true)){return false;}}
            elseif(!@copy($item->getPathname(),$target)){return false;}
        }
        foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($from,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST) as $item){
            $item->isDir()?@rmdir($item->getPathname()):@unlink($item->getPathname());
        }
        @rmdir($from);
        return true;
    };
    foreach(glob($root . '/_builds/*/_build.php') as $entry) {
        $folder=dirname($entry);$old=basename($folder);
        $id='legacy-' . substr(trim(preg_replace('/[^a-z0-9-]+/','-',strtolower($old)),'-'),0,42) . '-' . substr(hash('sha256',$old),0,8);
        $destination=$root . '/_apps/' . $id;
        if(file_exists($destination)){throw new RuntimeException('Legacy application destination already exists: ' . $id);}
        $code=file_get_contents($entry);$pages=array();
        if(preg_match('/\$this->createdPages\s*=\s*(?:array\s*\((.*?)\)|\[(.*?)\])/s',$code,$match)) {
            preg_match_all('/\b[0-9]+\b/',implode(' ',$match),$ids);$pages=array_values(array_filter(array_unique(array_map('intval',$ids[0])),function($id){return $id>=100 && $id<=999;}));
        }
        // createdPages may list page addresses ("/_admin/antrepo") instead of ids
        if(isset($match[0]) && preg_match_all('/[\'"](\/[^\'"]+)[\'"]/',$match[0],$urls)) {
            foreach($urls[1] as $url){$rows=$db->select("SELECT id_page FROM zPages WHERE url='" . $db->trim($url) . "'");if($rows && !in_array((int)$rows[0]['id_page'],$pages,true)){$pages[]=(int)$rows[0]['id_page'];}}
        }
        // an old add-on was open to every admin rank (members never use the admin panel)
        $ranks=array_values(array_filter(array_map(function($r){return (int)$r['id_rank'];},$db->select('SELECT id_rank FROM zRanks') ?: array()),function($r){return $r>0 && $r!==3;}));
        if(!$ranks){$ranks=array(1);}
        $name=$old;
        if(preg_match('/\$this->(?:nameStarter|name)\s*=\s*[\'"]([^\'"]+)[\'"]/',$code,$match)){$name=$match[1];}
        $app=array('id'=>$id,'name'=>$name,'version'=>'1.0.0','type'=>'application','icon'=>'fas fa-puzzle-piece','ranks'=>$ranks,'pages'=>$pages,'entry'=>null,'order'=>200,'required'=>false,'menu'=>false,'children'=>array(),'routes'=>array(),'legacy'=>'_build.php','assets'=>array('css'=>array(),'js'=>array()));
        foreach($pages as $page) {
            $rows=$db->select('SELECT id_page,url,area FROM zPages WHERE id_page=' . $page);
            if(!$rows || $rows[0]['area']!=='back'){continue;}
            $app['entry']=$app['entry'] ?: $rows[0]['url'];$app['menu']=true;
        }
        $enabled=preg_match('/\$this->active\s*=\s*false\b/',$code)?0:1;
        if(!$move($folder,$destination)){throw new RuntimeException('Cannot move legacy application: ' . $old);}
        if(file_put_contents($destination.'/app.json',json_encode($app,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)."\n")===false){rename($destination,$folder);throw new RuntimeException('Cannot write legacy application manifest.');}
        $safe=$db->trim($id);$db->execute("INSERT IGNORE INTO zApps (app_id,enabled) VALUES ('$safe',$enabled)");
    }
    $db->execute("DELETE FROM zApps WHERE app_id='builds'");
    $old=$db->select("SELECT id_page FROM zPages WHERE id_page=19 AND url='/_admin/builds'");
    if($old){$db->execute('DELETE FROM zPages_tr WHERE id_page=19');$db->execute('DELETE FROM zPages WHERE id_page=19');}
};
