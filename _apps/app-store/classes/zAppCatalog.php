<?php
/** Store inventory includes both installable apps and bundled runtime packages. */
class zAppCatalog {
    public static function entries($apps, $root = null) {
        $root=$root ?: dirname(__DIR__,3);
        $catalog=$apps->all();
        foreach(glob($root . '/_scripts/*/info.php') as $file) {
            // Metadata is read as text; listing packages must never execute an info.php file.
            $source=file_get_contents($file);$metadata=array();
            preg_match_all('/\$script\["(name|version|license|signature)"\]\s*=\s*"((?:[^"\\\\]|\\\\.)*)"\s*;/', $source, $matches, PREG_SET_ORDER);
            foreach($matches as $match){$metadata[$match[1]]=stripcslashes($match[2]);}
            $folder=basename(dirname($file));
            if(empty($metadata['name'])){continue;}
            $catalog[]=array(
                'id'=>'core-script-'.str_replace('.','-',$folder),
                'name'=>$metadata['name'], 'version'=>$metadata['version'] ?? 'Bundled',
                'license'=>$metadata['license'] ?? '', 'type'=>'library',
                'platform'=>in_array($folder,array('smarty','phpmailer','tr_virtual-pos'),true)?'PHP':'JS / CSS',
                'icon'=>'fas fa-code', 'enabled'=>true, 'required'=>true, 'core_library'=>true,
            );
        }
        return $catalog;
    }
}
