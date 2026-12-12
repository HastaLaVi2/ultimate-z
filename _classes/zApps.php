<?php
/** Local application manifests, persisted activation and admin route permissions. */
class zApps {
    private $apps = array();
    private $db;

    public function __construct($db = null, $root = null) {
        $this->db = $db ?: zDB::get();
        $root = $root ?: dirname(__DIR__);
        foreach (glob($root . '/_apps/*/app.json') as $file) {
            $app = json_decode(file_get_contents($file), true);
            if (!is_array($app) || !isset($app['id'], $app['name'], $app['icon'], $app['version'],
                $app['ranks'], $app['pages'], $app['entry'], $app['order'], $app['required']) ||
                $app['id'] !== basename(dirname($file)) || !preg_match('/^[a-z][a-z0-9-]*$/D', $app['id']) ||
                !is_array($app['ranks']) || !is_array($app['pages']) ||
                !preg_match('~^/_admin(?:/[a-z0-9_-]+)*$~D', $app['entry'])) {
                throw new RuntimeException('Invalid application manifest: ' . basename(dirname($file)));
            }
            $app['enabled'] = true;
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
            return $app['enabled'] && $this->available($app, $user, $site);
        }));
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
                return $app['enabled'] && $this->available($app, $user, $site);
            }
        }
        return true; // login, profile and third-party build routes keep their own guards
    }

    public function setEnabled($id, $enabled, $user) {
        if (!$user || (int) $user->id_rank !== 1) { throw new RuntimeException('You do not have permission.'); }
        if (!isset($this->apps[$id])) { throw new InvalidArgumentException('Application not found.'); }
        if ($this->apps[$id]['required']) { throw new RuntimeException('This application is required.'); }
        $stmt = $this->db->conn->prepare('INSERT INTO zApps (app_id, enabled) VALUES (?, ?) ON DUPLICATE KEY UPDATE enabled = VALUES(enabled)');
        $value = $enabled ? 1 : 0;
        $stmt->bind_param('si', $id, $value);
        if (!$stmt->execute()) { throw new RuntimeException('Application could not be updated.'); }
        $stmt->close();
        $this->apps[$id]['enabled'] = (bool) $enabled;
    }
}
