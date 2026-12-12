<?php
/** Installs a validated, disabled package without executing its PHP files. */
class zAppInstaller {
    const MAX_ZIP = 33554432;
    const MAX_EXPANDED = 134217728;
    const MAX_FILES = 4000;
    private $root;
    private $db;
    public function __construct($root = null, $db = null) {
        $this->root=$root ?: dirname(__DIR__); $this->db=$db ?: zDB::get();
    }
    public function upload($upload, $user) {
        if (!$user || (int)$user->id_rank !== 1) { throw new RuntimeException('You do not have permission.'); }
        if (!is_array($upload) || !isset($upload['error'],$upload['tmp_name']) || $upload['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
            throw new RuntimeException('Application upload failed. Check the server upload limit.');
        }
        return $this->install($upload['tmp_name'],$user);
    }
    public function install($archive, $user) {
        if (!$user || (int)$user->id_rank !== 1) { throw new RuntimeException('You do not have permission.'); }
        $package=self::inspect($archive);
        $app=$package['app']; $id=$app['id'];
        $destination=$this->root . '/_apps/' . $id;
        $stage=$this->root . '/_apps/.install-' . bin2hex(random_bytes(16));
        $conn=$this->db->conn; $locked=false; $placed=false; $transaction=false;
        try {
            $lock=$conn->query("SELECT GET_LOCK(CONCAT(DATABASE(), ':app-install'), 10) AS locked")->fetch_assoc();
            if ((int)$lock['locked'] !== 1) { throw new RuntimeException('Another application installation is in progress.'); }
            $locked=true;
            if (file_exists($destination) || is_link($destination)) { throw new RuntimeException('An application with this ID is already installed.'); }
            foreach ($app['dependencies'] as $dependency) {
                if ($dependency===$id || !is_file($this->root . '/_apps/' . $dependency . '/app.json')) { throw new RuntimeException('Required application is missing: ' . $dependency); }
            }
            if (!@mkdir($stage,0700,true)) { throw new RuntimeException("Application staging folder could not be created."); }
            $zip=new ZipArchive(); if ($zip->open($archive)!==true) { throw new RuntimeException("Application ZIP could not be reopened."); }
            try {
                foreach($package['files'] as $entry) {
                    if ($entry['path']==='app.json') { continue; }
                    $target=$stage . '/' . $entry['path'];
                    if (!is_dir(dirname($target)) && !@mkdir(dirname($target),0755,true)) { throw new RuntimeException('Application subfolder could not be created.'); }
                    $in=$zip->getStream($entry['name']); $out=@fopen($target,'wb');
                    if (!$in || !$out || stream_copy_to_stream($in,$out)!==$entry['size']) { throw new RuntimeException('Application file extraction failed.'); }
                    fclose($in); fclose($out);
                }
            } finally { $zip->close(); }
            $app['required']=false; $app['pages']=array(); $app['children']=array();
            $conn->begin_transaction(); $transaction=true;
            foreach($app['routes'] as &$route) {
                $url=$route['url'];
                $find=$conn->prepare('SELECT id_page FROM zPages WHERE url = ?');$find->bind_param('s',$url);$find->execute();
                if ($find->get_result()->num_rows) { throw new RuntimeException('Application URL is already in use.'); }
                $find->close();
                $used=array_column($this->db->select('SELECT id_page FROM zPages WHERE id_page BETWEEN 100 AND 999'),'id_page');
                $page=100;while(in_array($page,$used)){$page++;}
                if ($page>999) { throw new RuntimeException('No free application page IDs.'); }
                $stmt=$conn->prepare("INSERT INTO zPages (id_page,url,area,id_template,subpage,status,sort,is_product,is_all,all_options) VALUES (?,?,'back',0,0,1,0,0,0,'null')");
                $stmt->bind_param('is',$page,$url);$stmt->execute();$stmt->close();
                $name=$route['name'] ?? $app['name'];
                $stmt=$conn->prepare("INSERT INTO zPages_tr (id_page,id_lang,value,meta) SELECT ?,id_lang,?,'' FROM zLanguages");
                $stmt->bind_param('is',$page,$name);$stmt->execute();$stmt->close();
                $route['id']=$page;$app['pages'][]=$page;
            }
            unset($route);
            if (count($app['pages'])>1) { $app['children']=$app['pages']; }
            $stmt=$conn->prepare('INSERT INTO zApps (app_id,enabled) VALUES (?,0) ON DUPLICATE KEY UPDATE enabled=0');
            $stmt->bind_param('s',$id);$stmt->execute();$stmt->close();
            if (file_put_contents($stage . '/app.json',json_encode($app,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) . "\n")===false) { throw new RuntimeException('Application manifest could not be written.'); }
            if (!rename($stage,$destination)) { throw new RuntimeException('Application folder could not be installed.'); }
            chmod($destination,0755);$placed=true;
            $conn->commit();$transaction=false;
            if (class_exists('zStyle')) { try { zStyle::rebuild($this->root); } catch (Throwable $e) { error_log('Application CSS rebuild: ' . $e->getMessage()); } }
            return $id;
        } catch (Throwable $e) {
            if ($transaction) { $conn->rollback(); }
            if ($placed && $transaction) { self::remove($destination); }
            throw $e;
        } finally {
            if (is_dir($stage)) { self::remove($stage); }
            if ($locked) { $conn->query("SELECT RELEASE_LOCK(CONCAT(DATABASE(), ':app-install'))"); }
        }
    }
    public static function inspect($archive) {
        if (!is_file($archive) || filesize($archive)>self::MAX_ZIP) { throw new RuntimeException('Application ZIP is too large.'); }
        $zip=new ZipArchive();
        if ($zip->open($archive)!==true) { throw new RuntimeException('Invalid application ZIP.'); }
        try {
            if ($zip->numFiles>self::MAX_FILES) { throw new RuntimeException('Too many files in application ZIP.'); }
            $names=array();$seen=array();$manifests=array();$total=0;
            for($i=0;$i<$zip->numFiles;$i++) {
                $stat=$zip->statIndex($i);$name=$stat['name'];
                zAppManifest::path(rtrim($name,'/'));
                if (preg_match('~(^|/)(\.htaccess|\.user\.ini|web\.config)(/|$)~i',$name)) { throw new RuntimeException('Server configuration files are not allowed.'); }
                $opsys=0;$attr=0;$zip->getExternalAttributesIndex($i,$opsys,$attr);
                if ((($attr>>16)&0170000)===0120000) { throw new RuntimeException('Application ZIP cannot contain symbolic links.'); }
                if (isset($seen[strtolower($name)])) { throw new RuntimeException('Duplicate ZIP entries are not allowed.'); }
                $seen[strtolower($name)]=true;$names[$name]=$stat;
                $total+=$stat['size'];if($total>self::MAX_EXPANDED){throw new RuntimeException('Expanded application ZIP is too large.');}
                if (preg_match('~(^|/)app\.json$~',$name)) { $manifests[]=$name; }
            }
            if(count($manifests)!==1){throw new RuntimeException('ZIP must contain exactly one app.json.');}
            $manifest=$manifests[0];$prefix=substr($manifest,0,-strlen('app.json'));
            if (substr_count(rtrim($prefix,'/'),'/')>0) { throw new RuntimeException('app.json must be at the ZIP root or inside one application folder.'); }
            $app=zAppManifest::validate(json_decode($zip->getFromName($manifest),true));
            if ($app['required'] || isset($app['legacy']) || !empty($app['standalone'])) { throw new RuntimeException('Uploaded applications cannot claim core or legacy privileges.'); }
            $app['pages']=array();$app['children']=array();
            $allowedPrefix='/_admin/apps/' . $app['id'];$urls=array();
            foreach($app['routes'] as $route) {
                if (($route['url']!==$allowedPrefix && strpos($route['url'],$allowedPrefix.'/')!==0) || isset($urls[$route['url']]) || basename($route['template'])!=='_template.tpl') { throw new RuntimeException('Application routes must use unique URLs under /_admin/apps/<id>.'); }
                $urls[$route['url']]=true;
                foreach(array('template','starter') as $key) { if(isset($route[$key]) && !isset($names[$prefix.$route[$key]])){throw new RuntimeException('A declared application file is missing.');} }
            }
            if ($app['type']==='application' && (!$app['routes'] || !isset($urls[$app['entry']]))) { throw new RuntimeException('Application entry must match one of its routes.'); }
            foreach(array('css','js') as $kind) { foreach($app['assets'][$kind] as $asset) { if(!isset($names[$prefix.$asset])){throw new RuntimeException('A declared asset is missing.');} } }
            $files=array();
            foreach($names as $name=>$stat) {
                if (substr($name,-1)==='/') { continue; }
                if (strpos($name,$prefix)!==0) { throw new RuntimeException('All package files must be inside the application folder.'); }
                $path=substr($name,strlen($prefix));
                if ($app['type']==='library' && preg_match('/\.(php\d*|phtml|phar|cgi|pl|htm[l]?)$/i',$path)) { throw new RuntimeException('Library packages cannot contain server-side or HTML files.'); }
                $files[]=array('name'=>$name,'path'=>$path,'size'=>$stat['size']);
            }
            return array('app'=>$app,'files'=>$files);
        } finally { $zip->close(); }
    }
    private static function remove($folder) {
        foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folder,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST) as $item) {
            $item->isDir()&&!$item->isLink()?rmdir($item->getPathname()):unlink($item->getPathname());
        }
        rmdir($folder);
    }
}
