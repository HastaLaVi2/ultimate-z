<?php
/** Database overrides are merged after trusted PHP defaults; PHP source files are never rewritten. */
class zTranslationOverrides {
    private $conn;
    private $available;
    public function __construct($conn) { $this->conn=$conn; }
    public function all($locale) {
        if ($this->available === null) { $this->available=(bool)$this->conn->query("SHOW TABLES LIKE 'zTranslationOverrides'")->num_rows; }
        if (!$this->available) { return array(); }
        $stmt=$this->conn->prepare('SELECT translation_key,value FROM zTranslationOverrides WHERE locale=?');
        $stmt->bind_param('s',$locale);$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
        return array_column($rows,'value','translation_key');
    }
    public function merge($locale, array $defaults) {
        $overrides=$this->all($locale);
        // Language metadata drives routing and must not be editable translations.
        unset($overrides['iso_code'],$overrides['id'],$overrides['name']);
        return array_replace($defaults,$overrides);
    }
    public function save($locale,$key,$value) {
        self::validate($locale,$key);
        if (!is_string($value) || strlen($value)>16000 || !mb_check_encoding($value,'UTF-8')) { throw new InvalidArgumentException('Invalid translation value.'); }
        $stmt=$this->conn->prepare('INSERT INTO zTranslationOverrides (locale,translation_key,value) VALUES (?,?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)');
        $stmt->bind_param('sss',$locale,$key,$value);$stmt->execute();$stmt->close();
    }
    public function reset($locale,$key=null) {
        self::validate($locale,$key === null ? 'valid-key' : $key);
        $stmt=$this->conn->prepare('DELETE FROM zTranslationOverrides WHERE locale=?'.($key===null?'':' AND translation_key=?'));
        if($key===null){$stmt->bind_param('s',$locale);}else{$stmt->bind_param('ss',$locale,$key);}
        $stmt->execute();$stmt->close();
    }
    private static function validate($locale,$key) {
        if (!is_string($locale) || !preg_match('/^[a-z]{2,3}(?:[-_][A-Za-z0-9]{2,8})?$/D',$locale) || !is_string($key) || $key==='' || mb_strlen($key)>190 || !mb_check_encoding($key,'UTF-8') || preg_match('/[\x00-\x1f]/',$key) || in_array($key,array('id','iso_code','name'),true)) { throw new InvalidArgumentException('Invalid translation key or language.'); }
    }
    /** Read literal $lang assignments without executing PHP from themes. */
    public static function literals($file) {
        $tokens=token_get_all(file_get_contents($file));$parts=array();
        foreach($tokens as $t){if(is_array($t) && in_array($t[0],array(T_WHITESPACE,T_COMMENT,T_DOC_COMMENT),true)){continue;}$parts[]=$t;}
        $decode=function($token) { $v=substr($token,1,-1);return $token[0]==="'" ? str_replace(array("\\'","\\\\"),array("'","\\"),$v) : stripcslashes($v); };
        $out=array();
        for($i=0;$i<count($parts)-6;$i++){
            if(is_array($parts[$i]) && $parts[$i][0]===T_VARIABLE && $parts[$i][1]==='$lang' && $parts[$i+1]==='[' && is_array($parts[$i+2]) && $parts[$i+2][0]===T_CONSTANT_ENCAPSED_STRING && $parts[$i+3]===']' && $parts[$i+4]==='=' && is_array($parts[$i+5]) && $parts[$i+5][0]===T_CONSTANT_ENCAPSED_STRING && $parts[$i+6]===';'){$out[$decode($parts[$i+2][1])]=$decode($parts[$i+5][1]);}
        }
        return $out;
    }
    public static function defaults($root,$locale) {
        self::validate($locale,'valid-key');
        $core=$root.'/_config/_'.$locale.'.php';
        if(!is_file($core)){$core=$root.'/_config/_en.php';}
        $defaults=is_file($core)?self::literals($core):array();
        // Page/theme-specific literal keys are discoverable too; global defaults keep precedence.
        foreach (array('_templates','_apps') as $folder) {
            $directory=$root.'/'.$folder;if(!is_dir($directory)){continue;}
            $iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory,FilesystemIterator::SKIP_DOTS));
            foreach($iterator as $file){
                if($file->getFilename()==='_'.$locale.'.php' && strpos($file->getPathname(),'/cache/')===false){$defaults+=self::literals($file->getPathname());}
            }
        }
        $theme=$root.'/_templates/_lang/_'.$locale.'.php';
        if(is_file($theme)){$defaults=array_replace($defaults,self::literals($theme));}
        unset($defaults['id'],$defaults['name'],$defaults['iso_code']);return $defaults;
    }
}
