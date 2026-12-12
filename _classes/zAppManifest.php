<?php
/** The portable app.json contract. Paths always stay inside one application folder. */
class zAppManifest {
    public static function path($value) {
        if (!is_string($value) || $value === '' || strpos($value, "\0") !== false || strpos($value, '\\') !== false || preg_match('/[\x00-\x1f:]/',$value) || strpos($value,'//')!==false ||
            preg_match('~(^/|^[A-Za-z]:|(^|/)\.{1,2}(/|$))~', $value)) {
            throw new InvalidArgumentException('Invalid application file path.');
        }
        return $value;
    }
    public static function read($file) {
        $app = json_decode(file_get_contents($file), true);
        return self::validate($app, basename(dirname($file)));
    }
    public static function validate($app, $id = null) {
        if (!is_array($app) || empty($app['id']) || !is_string($app['id']) || !preg_match('/^[a-z][a-z0-9-]{0,63}$/D', $app['id']) ||
            ($id !== null && $app['id'] !== $id) || empty($app['name']) || !is_string($app['name']) || empty($app['version']) || !is_string($app['version'])) {
            throw new InvalidArgumentException('Invalid application manifest.');
        }
        if (strlen($app['name'])>160 || preg_match('/[<>\x00-\x1f]/',$app['name']) || !preg_match('/^[0-9]+\.[0-9]+(?:\.[0-9]+)?(?:[-+][a-zA-Z0-9.-]+)?$/D',$app['version'])) { throw new InvalidArgumentException('Invalid application name or version.'); }
        $app += array('type'=>'application', 'icon'=>'fas fa-puzzle-piece', 'ranks'=>array(1), 'pages'=>array(), 'entry'=>null,
            'order'=>200, 'required'=>false, 'children'=>array(), 'routes'=>array(), 'dependencies'=>array(), 'scope'=>'admin', 'assets'=>array());
        if (!in_array($app['type'], array('application','library'), true) || !is_array($app['ranks']) || !is_array($app['pages']) ||
            !is_array($app['routes']) || !is_array($app['children']) || !is_array($app['dependencies']) || !is_array($app['assets']) ||
            !is_bool($app['required']) || !is_int($app['order']) || !is_string($app['icon']) ||
            !preg_match('/^[a-zA-Z0-9 -]+$/D',$app['icon']) || !in_array($app['scope'],array('admin','front','both'),true)) {
            throw new InvalidArgumentException('Invalid application options.');
        }
        foreach ($app['ranks'] as $rank) { if (!in_array($rank,array(1,2),true)) { throw new InvalidArgumentException('Invalid application rank.'); } }
        foreach (array_merge($app['pages'],$app['children']) as $page) { if (!is_int($page) || $page < 1) { throw new InvalidArgumentException('Invalid application page.'); } }
        foreach ($app['dependencies'] as $dependency) { if (!is_string($dependency) || !preg_match('/^[a-z][a-z0-9-]{0,63}$/D',$dependency)) { throw new InvalidArgumentException('Invalid application dependency.'); } }
        $app['menu'] = $app['menu'] ?? ($app['type'] === 'application' && $app['entry'] !== null);
        if (!is_bool($app['menu']) || ($app['entry'] !== null && (!is_string($app['entry']) || !preg_match('~^/_admin(?:/[a-z0-9_-]+)*$~D',$app['entry'])))) {
            throw new InvalidArgumentException('Invalid application entry.');
        }
        foreach ($app['routes'] as $route) {
            if (!is_array($route) || empty($route['url']) || !is_string($route['url']) || !preg_match('~^/_admin(?:/[a-z0-9_-]+)*$~D',$route['url']) || empty($route['template'])) {
                throw new InvalidArgumentException('Invalid application route.');
            }
            if (isset($route['name']) && (!is_string($route['name']) || strlen($route['name'])>160 || preg_match('/[<>\x00-\x1f]/',$route['name']))) { throw new InvalidArgumentException('Invalid application page name.'); }
            foreach (array('template'=>'tpl','starter'=>'php') as $key=>$extension) {
                if (isset($route[$key]) && pathinfo(self::path($route[$key]), PATHINFO_EXTENSION) !== $extension) { throw new InvalidArgumentException('Invalid application controller or template.'); }
            }
        }
        $app['assets'] += array('css'=>array(),'js'=>array());
        foreach (array('css','js') as $kind) {
            if (!is_array($app['assets'][$kind])) { throw new InvalidArgumentException('Invalid application assets.'); }
            foreach ($app['assets'][$kind] as $asset) {
                if (strpos(self::path($asset),'assets/') !== 0 || strtolower(pathinfo($asset,PATHINFO_EXTENSION)) !== $kind) { throw new InvalidArgumentException('Assets must be CSS/JS files under assets/.'); }
            }
        }
        if ($app['type']==='library' && ($app['routes'] || $app['pages'] || $app['menu'] || $app['entry']!==null)) { throw new InvalidArgumentException('Libraries cannot register admin pages.'); }
        if (isset($app['legacy'])) { self::path($app['legacy']); }
        return $app;
    }
    public static function file($root, $id, $relative) {
        self::path($relative);
        $base = realpath($root . '/_apps/' . $id);
        $file = realpath($root . '/_apps/' . $id . '/' . $relative);
        if (!$base || !$file || strpos($file,$base . DIRECTORY_SEPARATOR)!==0 || !is_file($file)) { throw new RuntimeException('Application file not found.'); }
        return $file;
    }
}
