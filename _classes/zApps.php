<?php
/**
 * Copyright since 2021 the ultimate z and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@theultimatez.com so we can send you a copy immediately.
 *
 */

/*
    zApps: the applications of the admin panel (_apps/<id>/app.json).

    - reads every manifest once and keeps the result in _templates/cache/apps.php until a
      manifest changes,
    - knows which applications are enabled (bundled ones by default, then the zApps table),
    - decides who may open an admin page: a page belongs to an application, and nothing that
      belongs to no application opens, except the pages in CORE_PAGES,
    - lists the sidebar, the assets, the classes and the converted zBuilds of the applications.
*/

class zApps {
    # admin pages that belong to no application and every signed-in user may open
    const CORE_PAGES = array(
        2,  // /_admin/login
        3,  // /_admin/forgot
        11, // /_admin/profile
    );

    private $apps = array();
    private $db;
    private $root;
    private static $registry = array();

    # the instance of this request, for {zLibrary}
    private static $current = null;
    # libraries whose tags are already on the page
    private $printed = array();

    public static function current() {
        return self::$current;
    }

    public function __construct($db = null, $root = null) {
        $this->db = $db ?: zDB::get();
        $this->root = $root ?: dirname(__DIR__);
        self::$current = $this;

        foreach (self::registry($this->root)['apps'] as $id => $app) {
            $app['enabled'] = $app['bundled'];
            $this->apps[$id] = $app;
        }
        foreach ($this->db->select('SELECT app_id, enabled FROM zApps') as $row) {
            $id = $row['app_id'];
            if (isset($this->apps[$id]) && !$this->apps[$id]['required']) {
                $this->apps[$id]['enabled'] = (bool) $row['enabled'];
            }
        }
    }

    /* ---------- the manifests, read once ---------- */

    /*
        every valid manifest, ordered for the sidebar, with the routes by page id and the classes.
        cached in _templates/cache/apps.php; the cache is rebuilt when a manifest is added,
        removed or changed (its file time or size).
    */
    public static function registry($root = null) {
        $root = $root ?: dirname(__DIR__);
        if (isset(self::$registry[$root])) {
            return self::$registry[$root];
        }

        $files = glob($root . '/_apps/*/app.json') ?: array();
        $signature = array();
        foreach ($files as $file) {
            $signature[] = $file . ':' . filemtime($file) . ':' . filesize($file);
        }
        $signature = hash('sha256', implode('|', $signature));

        $cache = $root . '/_templates/cache/apps.php';
        if (is_file($cache)) {
            $cached = @include $cache;
            if (is_array($cached) && isset($cached['signature']) && $cached['signature'] === $signature) {
                return self::$registry[$root] = $cached;
            }
        }

        $registry = array('signature' => $signature, 'apps' => array(), 'routes' => array(), 'classes' => array());
        foreach ($files as $file) {
            try {
                $app = zAppManifest::read($file);
            } catch (Throwable $e) {
                error_log('Application manifest skipped: ' . $file . ': ' . $e->getMessage());
                continue;
            }
            $registry['apps'][$app['id']] = $app;
            foreach ($app['routes'] as $route) {
                if (isset($route['id'])) {
                    $route['app'] = $app['id'];
                    $registry['routes'][(int) $route['id']] = $route;
                }
            }
            foreach ($app['classes'] as $class) {
                // a core class always wins: an application cannot replace one
                if (!is_file($root . '/_classes/' . $class . '.php') && !isset($registry['classes'][$class])) {
                    $registry['classes'][$class] = '_apps/' . $app['id'] . '/classes/' . $class . '.php';
                }
            }
        }
        uasort($registry['apps'], function ($a, $b) { return $a['order'] <=> $b['order']; });

        if (is_dir(dirname($cache)) && is_writable(dirname($cache))) {
            $tmp = $cache . '.' . getmypid() . '.tmp';
            $data = "<?php\nreturn " . var_export($registry, true) . ";\n";
            if (@file_put_contents($tmp, $data, LOCK_EX) !== false) {
                if (!@rename($tmp, $cache)) {
                    // some Windows/IIS hosts refuse rename(): write the file in place instead
                    @unlink($tmp);
                    @file_put_contents($cache, $data, LOCK_EX);
                }
                if (function_exists('opcache_invalidate')) {
                    @opcache_invalidate($cache, true);
                }
            }
        }
        return self::$registry[$root] = $registry;
    }

    /*
        the ids of the applications that come with ultimate Z, in $root or in an update package.
        reads only "bundled" from each app.json (no full check): a newer package may use fields
        this version does not know, and its own applications must still be recognised.
    */
    public static function bundledIds($root = null) {
        $root = $root ?: dirname(__DIR__);
        $ids = array();
        foreach (glob($root . '/_apps/*/app.json') ?: array() as $file) {
            $id = basename(dirname($file));
            $app = json_decode((string) @file_get_contents($file), true);
            if (preg_match(zAppManifest::ID, $id) && is_array($app) && isset($app['id'], $app['bundled'])
                && $app['id'] === $id && $app['bundled'] === true) {
                $ids[] = $id;
            }
        }
        return $ids;
    }

    # the file of a class an application declares in its manifest (for the autoloader)
    public static function classFile($class, $root = null) {
        $root = $root ?: dirname(__DIR__);
        $classes = self::registry($root)['classes'];
        return isset($classes[$class]) ? $root . '/' . $classes[$class] : null;
    }

    # the route (template, starter) of an admin page that an application owns
    public static function pageFiles($id) {
        $routes = self::registry()['routes'];
        return isset($routes[(int) $id]) ? $routes[(int) $id] : null;
    }

    /* ---------- state ---------- */

    public function all() {
        return array_values($this->apps);
    }

    public function get($id) {
        return isset($this->apps[$id]) ? $this->apps[$id] : null;
    }

    /*
        applications that belong to a site setting are off while the setting is off (e-commerce):
        they are not in the menu, their pages, assets and libraries are not loaded and nothing of
        them runs. The choice in the zApps table is kept, so turning the setting on brings them back.
    */
    public function applySite($site) {
        foreach ($this->apps as $id => $app) {
            if (!empty($app['requires_ecommerce']) && $site->eCommerce !== 'enabled') {
                $this->apps[$id]['enabled'] = false;
                $this->apps[$id]['off_by_setting'] = 'e-commerce';
            }
        }
    }

    # may this user use this application on this site?
    public function available($app, $user, $site) {
        return $user
            && in_array((int) $user->id_rank, $app['ranks'], true)
            && (empty($app['requires_ecommerce']) || $site->eCommerce === 'enabled');
    }

    public function menu($user, $site) {
        return array_values(array_filter($this->apps, function ($app) use ($user, $site) {
            return $app['enabled'] && $app['menu'] && $this->available($app, $user, $site);
        }));
    }

    # a front page that an application owns shows only while that application is enabled
    public function frontEnabled($page) {
        foreach ($this->apps as $app) {
            if (in_array((int) $page->id, $app['pages'], true)) {
                return $app['enabled'];
            }
        }
        return true;
    }

    /* ---------- access ---------- */

    /*
        may this user open this admin page?
        the page must belong to an enabled application the user may use, or be a CORE_PAGES page.
        $query and $data are the request: pages shared by applications (the page and product
        editors) belong to the application of the page being edited.
    */
    public function allows($page, $user, $site, $query = array(), $data = array()) {
        $id = (int) $page->id;
        $owners = $this->owners($id, $query, $data);

        if (!$owners) {
            return in_array($id, self::CORE_PAGES, true);
        }
        foreach ($owners as $owner) {
            $app = $this->apps[$owner];
            $shared = $this->isShared($id);
            if (!$app['enabled'] || (!$shared && !$app['menu']) || !$this->available($app, $user, $site)) {
                return false;
            }
        }
        return true;
    }

    # the application to highlight in the admin menu (e.g. "products" while a product is edited)
    public function activeApp($page, $query = array(), $data = array()) {
        $owners = $this->owners((int) $page->id, $query, $data);
        return $owners ? $owners[0] : null;
    }

    # the applications that own an admin page for this request
    private function owners($id, $query, $data) {
        $base = array();
        foreach ($this->apps as $appId => $app) {
            if (in_array($id, $app['pages'], true) || in_array($id, $app['children'], true)) {
                $base[] = $appId;
            }
        }

        // a shared page (e.g. the page editor) belongs to another application when the edited
        // page has its field set (a product belongs to "products")
        foreach ($this->apps as $appId => $app) {
            if (!isset($app['shared_pages'][$id])) {
                continue;
            }
            $field = $app['shared_pages'][$id];
            $owners = array();
            foreach ($this->editedRecords($query, $data, $field) as $flag) {
                $owners = array_merge($owners, $flag ? array($appId) : $base);
            }
            if (!$this->editedIds($query, $data) && ($data || !empty($query[$field]))) {
                // a new page: the form says what it is ("?is_product=1" opens the form of a product)
                $claimed = $data ? isset($data[$field]) : true;
                $owners = array_merge($owners, $claimed ? array($appId) : $base);
            }
            return $owners ? array_values(array_unique($owners)) : $base;
        }
        return $base;
    }

    private function isShared($id) {
        foreach ($this->apps as $app) {
            if (isset($app['shared_pages'][$id])) {
                return true;
            }
        }
        return false;
    }

    private function editedIds($query, $data) {
        $ids = array();
        foreach (array($query, $data) as $source) {
            if (isset($source['id_page']) && is_scalar($source['id_page'])) {
                $ids[] = (int) $source['id_page'];
            }
        }
        return array_values(array_unique($ids));
    }

    # the value of $field (is_product) of every page the request edits
    private function editedRecords($query, $data, $field) {
        $flags = array();
        foreach ($this->editedIds($query, $data) as $pageId) {
            foreach ($this->db->select('SELECT ' . $field . ' FROM zPages WHERE id_page = ' . (int) $pageId) as $row) {
                $flags[] = (bool) $row[$field];
            }
        }
        return $flags;
    }

    /* ---------- enabling ---------- */

    public function setEnabled($id, $enabled, $user) {
        if (!$user || (int) $user->id_rank !== 1) {
            throw new RuntimeException('You do not have permission.');
        }
        if (!isset($this->apps[$id])) {
            throw new InvalidArgumentException('Application not found.');
        }
        if ($this->apps[$id]['required']) {
            throw new RuntimeException('This application is required.');
        }
        if ($enabled) {
            foreach ($this->apps[$id]['dependencies'] as $dependency) {
                if (empty($this->apps[$dependency]['enabled'])) {
                    throw new RuntimeException('Enable the required application first: ' . $dependency);
                }
            }
        } else {
            foreach ($this->apps as $other) {
                if ($other['enabled'] && in_array($id, $other['dependencies'], true)) {
                    throw new RuntimeException('Application is required by: ' . $other['name']);
                }
            }
        }

        $conn = $this->db->conn;
        $value = $enabled ? 1 : 0;
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare('INSERT INTO zApps (app_id, enabled) VALUES (?, ?) ON DUPLICATE KEY UPDATE enabled = VALUES(enabled)');
            $stmt->bind_param('si', $id, $value);
            if (!$stmt->execute()) {
                throw new RuntimeException('Application could not be updated.');
            }
            $stmt->close();

            // a converted zBuild shows or hides its pages with it
            if (!empty($this->apps[$id]['legacy']) && $this->apps[$id]['pages']) {
                $pages = implode(',', array_map('intval', $this->apps[$id]['pages']));
                if (!$conn->query('UPDATE zPages SET status = ' . $value . ' WHERE id_page IN (' . $pages . ')')) {
                    throw new RuntimeException('Application pages could not be updated.');
                }
            }
            $conn->commit();
        } catch (Throwable $e) {
            $conn->rollback();
            throw $e;
        }
        $this->apps[$id]['enabled'] = (bool) $enabled;
    }

    /* ---------- assets and builds ---------- */

    # the css and js of the enabled applications for the admin panel or the site, dependencies first
    /*
        {zLibrary id="filepond"}: the <link>/<script> tags of a library and of the libraries it
        needs, each only once per page. Nothing (only a comment) when the library is disabled.
        $defer adds "defer" to the scripts.
    */
    public function libraryTags($id, $base, $defer = false) {
        $html = '';
        $visiting = array();
        $add = function ($id) use (&$add, &$html, &$visiting, $base, $defer) {
            if (isset($this->printed[$id]) || isset($visiting[$id])) {
                return;
            }
            $app = isset($this->apps[$id]) ? $this->apps[$id] : null;
            if (!$app || !$app['enabled']) {
                $html .= '<!-- library ' . htmlspecialchars($id) . " is not enabled -->\n";
                return;
            }
            $visiting[$id] = true;
            foreach ($app['dependencies'] as $dependency) {
                $add($dependency);
            }
            $this->printed[$id] = true;
            foreach ($app['assets']['css'] as $asset) {
                $html .= '<link rel="stylesheet" href="' . htmlspecialchars($base . $this->assetPath($id, $asset)) . "\">\n";
            }
            foreach ($app['assets']['js'] as $asset) {
                $html .= '<script' . ($defer ? ' defer' : '') . ' src="' . htmlspecialchars($base . $this->assetPath($id, $asset)) . "\"></script>\n";
            }
        };
        $add($id);
        return $html;
    }

    # {zLibrary id="filepond" file="assets/locale/tr-tr.js"}: the address of one file of a library
    public function libraryUrl($id, $file, $base) {
        if (empty($this->apps[$id]['enabled'])) {
            return '';
        }
        return $base . $this->assetPath($id, $file);
    }

    /*
        _apps/<id>/assets/... is served by the web server as a plain file (see _apps/.htaccess);
        the file time is enough to make browsers load a changed file.
    */
    private function assetPath($id, $asset) {
        $path = implode('/', array_map('rawurlencode', explode('/', zAppManifest::path($asset))));
        try {
            $version = '?v=' . filemtime(zAppManifest::file($this->root, $id, $asset));
        } catch (RuntimeException $e) {
            $version = ''; // e.g. a translation file of a library that has none for this language
        }
        return '_apps/' . rawurlencode($id) . '/' . $path . $version;
    }

    public function assets($admin) {
        $result = array('css' => array(), 'js' => array());
        $visited = array();
        $visiting = array();

        $append = function ($id) use (&$append, &$visited, &$visiting, &$result, $admin) {
            if (isset($visited[$id])) {
                return;
            }
            if (isset($visiting[$id])) {
                throw new RuntimeException('Circular application dependencies.');
            }
            $app = isset($this->apps[$id]) ? $this->apps[$id] : null;
            if (!$app || !$app['enabled']) {
                return;
            }
            $visiting[$id] = true;
            foreach ($app['dependencies'] as $dependency) {
                $append($dependency);
            }
            unset($visiting[$id]);
            $visited[$id] = true;

            if (!$app['autoload'] || ($app['scope'] !== 'both' && $app['scope'] !== ($admin ? 'admin' : 'front'))) {
                return;
            }
            foreach (array('css', 'js') as $kind) {
                foreach ($app['assets'][$kind] as $asset) {
                    $result[$kind][] = $this->assetPath($id, $asset);
                }
            }
        };

        foreach (array_keys($this->apps) as $id) {
            $append($id);
        }
        return $result;
    }

    # the zBuild objects of the enabled converted (legacy) applications
    public function legacyBuilds($language) {
        $builds = array();
        foreach ($this->apps as $app) {
            if (!$app['enabled'] || empty($app['legacy'])) {
                continue;
            }
            $file = zAppManifest::file($this->root, $app['id'], $app['legacy']);
            $before = get_declared_classes();
            require_once $file;
            foreach (array_diff(get_declared_classes(), $before) as $class) {
                if (is_subclass_of($class, 'zBuild')) {
                    $object = new $class($language);
                    $object->active = true;
                    $object->appRoot = dirname($file) . '/';
                    $builds[] = $object;
                }
            }
        }
        return $builds;
    }
}
