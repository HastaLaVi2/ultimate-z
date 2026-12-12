<?php
/** Local application manifests, persisted activation and admin route permissions. */
class zApps {
    const BUNDLED = array('app-store','categories','code-editor','dashboard','design','developer','ecommerce','media','pages','preferences','products','users','notifications','translations');
    private $apps = array();
    private $db;
    private $root;
    private static $routeFiles;

    public function __construct($db = null, $root = null) {
        $this->db = $db ?: zDB::get();
        $root = $root ?: dirname(__DIR__);
        $this->root = $root;
        foreach (glob($root . '/_apps/*/app.json') as $file) {
            $app = zAppManifest::read($file);
            $app['enabled'] = in_array($app['id'],self::BUNDLED,true);
            $this->apps[$app['id']] = $app;
        }
        foreach ($this->db->select('SELECT app_id, enabled FROM zApps') as $row) {
            if (isset($this->apps[$row['app_id']]) && !$this->apps[$row['app_id']]['required']) {
                $this->apps[$row['app_id']]['enabled'] = (bool) $row['enabled'];
            }
        }
        uasort($this->apps, function ($a, $b) { return $a['order'] <=> $b['order']; });
    }

    public function all() { return array_values($this->apps); }

    public function available($app, $user, $site) {
        return $user && in_array((int) $user->id_rank, $app['ranks'], true) &&
            (empty($app['requires_ecommerce']) || $site->eCommerce === 'enabled');
    }

    public function menu($user, $site) {
        return array_values(array_filter($this->apps, function ($app) use ($user, $site) {
            return $app['enabled'] && $app['menu'] && $this->available($app, $user, $site);
        }));
    }

    public function frontEnabled($page) {
        foreach ($this->apps as $app) { if (in_array((int)$page->id,$app['pages'],true)) { return $app['enabled']; } }
        return true;
    }

    public function allows($page, $user, $site, $query = array(), $data = array()) {
        // Pages and products share the existing create/edit endpoints.
        if (in_array((int) $page->id, array(4, 5), true)) {
            $ids = array();
            foreach (array($query, $data) as $source) {
                if (isset($source['id_page']) && is_scalar($source['id_page'])) { $ids[] = (int) $source['id_page']; }
            }
            $owners = array();
            foreach (array_unique($ids) as $id) {
                foreach ($this->db->select('SELECT is_product FROM zPages WHERE id_page = ' . $id) as $row) {
                    $owners[] = $row['is_product'] ? 'products' : 'pages';
                }
            }
            if ($data) { $owners[] = isset($data['is_product']) ? 'products' : 'pages'; }
            if (!$owners) { $owners[] = 'pages'; }
            foreach (array_unique($owners) as $id) {
                if (!$this->apps[$id]['enabled'] || !$this->available($this->apps[$id], $user, $site)) { return false; }
            }
            return true;
        }
        foreach ($this->apps as $app) {
            if (in_array((int) $page->id, $app['pages'], true)) {
                return $app['enabled'] && $app['menu'] && $this->available($app, $user, $site);
            }
        }
        return true; // login, profile and third-party build routes keep their own guards
    }

    public function setEnabled($id, $enabled, $user) {
        if (!$user || (int) $user->id_rank !== 1) { throw new RuntimeException('You do not have permission.'); }
        if (!isset($this->apps[$id])) { throw new InvalidArgumentException('Application not found.'); }
        if ($this->apps[$id]['required']) { throw new RuntimeException('This application is required.'); }
        if ($enabled) {
            foreach ($this->apps[$id]['dependencies'] as $dependency) {
                if (empty($this->apps[$dependency]['enabled'])) { throw new RuntimeException('Enable the required application first: ' . $dependency); }
            }
        } else {
            foreach ($this->apps as $other) {
                if ($other['enabled'] && in_array($id,$other['dependencies'],true)) { throw new RuntimeException('Application is required by: ' . $other['name']); }
            }
        }
        $conn=$this->db->conn;
        $conn->begin_transaction();
        try {
            $stmt=$conn->prepare('INSERT INTO zApps (app_id, enabled) VALUES (?, ?) ON DUPLICATE KEY UPDATE enabled = VALUES(enabled)');
            $value=$enabled ? 1 : 0;
            $stmt->bind_param('si',$id,$value);
            if (!$stmt->execute()) { throw new RuntimeException('Application could not be updated.'); }
            $stmt->close();
            if (!empty($this->apps[$id]['legacy']) && $this->apps[$id]['pages']) {
                $pages=implode(',',array_map('intval',$this->apps[$id]['pages']));
                if (!$conn->query('UPDATE zPages SET status=' . $value . ' WHERE id_page IN (' . $pages . ')')) { throw new RuntimeException('Application pages could not be updated.'); }
            }
            $conn->commit();
        } catch (Throwable $e) { $conn->rollback(); throw $e; }
        $this->apps[$id]['enabled'] = (bool) $enabled;
    }

    public function get($id) { return $this->apps[$id] ?? null; }

    public static function pageFiles($id) {
        if (self::$routeFiles === null) {
            self::$routeFiles = array();
            foreach (glob(dirname(__DIR__) . '/_apps/*/app.json') as $manifest) {
                $app = zAppManifest::read($manifest);
                foreach ($app['routes'] as $route) {
                    if (!isset($route['id'])) { continue; }
                    $route['app'] = $app['id'];
                    self::$routeFiles[(int)$route['id']] = $route;
                }
            }
        }
        return self::$routeFiles[(int)$id] ?? null;
    }

    public function assets($admin) {
        $result = array('css'=>array(), 'js'=>array()); $visited=array(); $visiting=array();
        $append = function($id) use (&$append, &$visited, &$visiting, &$result, $admin) {
            if (isset($visited[$id])) { return; }
            if (isset($visiting[$id])) { throw new RuntimeException('Circular application dependencies.'); }
            $app=$this->apps[$id] ?? null;
            if (!$app || !$app['enabled']) { return; }
            $visiting[$id]=true;
            foreach($app['dependencies'] as $dep) { $append($dep); }
            unset($visiting[$id]); $visited[$id]=true;
            if ($app['scope'] !== 'both' && $app['scope'] !== ($admin?'admin':'front')) { return; }
            foreach(array('css','js') as $kind) {
                foreach($app['assets'][$kind] as $asset) {
                    $file=zAppManifest::file($this->root,$id,$asset);
                    $result[$kind][] = '_scripts/app-assets.php/' . rawurlencode($id) . '/' . implode('/',array_map('rawurlencode',explode('/',$asset))) . '?v=' . substr(hash_file('sha256',$file),0,12);
                }
            }
        };
        foreach(array_keys($this->apps) as $id) { $append($id); }
        return $result;
    }

    public function legacyBuilds($language) {
        $builds=array();
        foreach($this->apps as $app) {
            if (!$app['enabled'] || empty($app['legacy'])) { continue; }
            $file=zAppManifest::file($this->root,$app['id'],$app['legacy']);
            $before=get_declared_classes(); require_once $file;
            foreach(array_diff(get_declared_classes(),$before) as $class) {
                if (is_subclass_of($class,'zBuild')) {
                    $object=new $class($language); $object->active=true;
                    $object->appRoot=dirname($file) . '/';
                    $builds[]=$object;
                }
            }
        }
        return $builds;
    }
}
