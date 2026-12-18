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
    zAppManifest: the app.json contract of an application in _apps/<id>/.

    every path in a manifest stays inside its own application folder. the fields:

      id, name, version        required
      type                     "application" (has admin pages) or "library" (only assets)
      bundled                  true for the applications that come with ultimate Z
      icon, order, menu        how it shows in the sidebar
      ranks                    who may open it: 1 (administrator), 2 (editor)
      required                 cannot be disabled (dashboard, preferences, app store)
      entry                    the page the sidebar opens, "/_admin/…"
      pages, children          ids of the admin pages it owns
      routes                   admin pages: url, template (.tpl), starter (.php), name
      shared_pages             {"<page id>": "is_product"}: also owns that page when the edited page has the field set
      classes                  PHP classes it ships in classes/<Class>.php (autoloaded)
      dependencies             ids of applications it needs
      scope, assets            css/js under assets/, for "admin", "front" or "both"
      autoload                 false: the assets load only where a template asks for them with
                               {zLibrary id="<id>"} (the bundled JS/CSS libraries)
      requires_ecommerce       only while e-commerce is on: while it is off the application is not loaded at all
      legacy                   the _build.php of a converted zBuild
*/

class zAppManifest {
    const ID = '/^[a-z][a-z0-9-]{0,63}$/D';
    const CLASS_NAME = '/^z[A-Za-z0-9_]{1,63}$/D';
    const ADMIN_URL = '~^/_admin(?:/[a-z0-9_-]+)*$~D';
    const SHARED_FIELDS = array('is_product');

    # a relative path inside an application folder; anything that could leave it is refused
    public static function path($value) {
        $unsafe = !is_string($value) || $value === ''
            || strpos($value, "\0") !== false
            || strpos($value, '\\') !== false
            || strpos($value, '//') !== false
            || preg_match('/[\x00-\x1f:]/', $value)
            || preg_match('~(^/|^[A-Za-z]:|(^|/)\.{1,2}(/|$))~', $value);
        if ($unsafe) {
            throw new InvalidArgumentException('Invalid application file path.');
        }
        return $value;
    }

    public static function read($file) {
        $app = json_decode(file_get_contents($file), true);
        return self::validate($app, basename(dirname($file)));
    }

    public static function validate($app, $id = null) {
        // identity
        $validIdentity = is_array($app)
            && !empty($app['id']) && is_string($app['id']) && preg_match(self::ID, $app['id'])
            && ($id === null || $app['id'] === $id)
            && !empty($app['name']) && is_string($app['name'])
            && !empty($app['version']) && is_string($app['version']);
        if (!$validIdentity) {
            throw new InvalidArgumentException('Invalid application manifest.');
        }
        if (strlen($app['name']) > 160 || preg_match('/[<>\x00-\x1f]/', $app['name'])
            || !preg_match('/^[0-9]+\.[0-9]+(?:\.[0-9]+)?(?:[-+][a-zA-Z0-9.-]+)?$/D', $app['version'])) {
            throw new InvalidArgumentException('Invalid application name or version.');
        }

        $app += array(
            'type' => 'application',
            'bundled' => false,
            'icon' => 'fas fa-puzzle-piece',
            'ranks' => array(1),
            'pages' => array(),
            'entry' => null,
            'order' => 200,
            'required' => false,
            'children' => array(),
            'routes' => array(),
            'dependencies' => array(),
            'scope' => 'admin',
            'assets' => array(),
            'autoload' => true,
            'classes' => array(),
            'shared_pages' => array(),
        );

        // options
        $validOptions = in_array($app['type'], array('application', 'library'), true)
            && is_array($app['ranks']) && is_array($app['pages']) && is_array($app['routes'])
            && is_array($app['children']) && is_array($app['dependencies']) && is_array($app['assets'])
            && is_array($app['classes']) && is_array($app['shared_pages'])
            && is_bool($app['required']) && is_bool($app['bundled']) && is_bool($app['autoload']) && is_int($app['order'])
            && is_string($app['icon']) && preg_match('/^[a-zA-Z0-9 -]+$/D', $app['icon'])
            && in_array($app['scope'], array('admin', 'front', 'both'), true);
        if (!$validOptions) {
            throw new InvalidArgumentException('Invalid application options.');
        }
        foreach ($app['ranks'] as $rank) {
            // administrator, editor or a rank the site added itself (e.g. 100 for warehouse customers);
            // never the member rank (3) or anything that is not a positive whole number
            if (!is_int($rank) || $rank < 1 || $rank === 3) {
                throw new InvalidArgumentException('Invalid application rank.');
            }
        }
        foreach (array_merge($app['pages'], $app['children']) as $page) {
            if (!is_int($page) || $page < 1) {
                throw new InvalidArgumentException('Invalid application page.');
            }
        }
        foreach ($app['dependencies'] as $dependency) {
            if (!is_string($dependency) || !preg_match(self::ID, $dependency)) {
                throw new InvalidArgumentException('Invalid application dependency.');
            }
        }
        foreach ($app['classes'] as $class) {
            if (!is_string($class) || !preg_match(self::CLASS_NAME, $class)) {
                throw new InvalidArgumentException('Invalid application class name.');
            }
        }
        $shared = array();
        foreach ($app['shared_pages'] as $page => $field) {
            if (!ctype_digit((string) $page) || (int) $page < 1 || !in_array($field, self::SHARED_FIELDS, true)) {
                throw new InvalidArgumentException('Invalid application shared page.');
            }
            $shared[(int) $page] = $field;
        }
        $app['shared_pages'] = $shared;

        // sidebar entry and routes
        $app['menu'] = isset($app['menu']) ? $app['menu'] : ($app['type'] === 'application' && $app['entry'] !== null);
        if (!is_bool($app['menu']) || ($app['entry'] !== null && (!is_string($app['entry']) || !preg_match(self::ADMIN_URL, $app['entry'])))) {
            throw new InvalidArgumentException('Invalid application entry.');
        }
        foreach ($app['routes'] as $route) {
            if (!is_array($route) || empty($route['url']) || !is_string($route['url']) || !preg_match(self::ADMIN_URL, $route['url']) || empty($route['template'])) {
                throw new InvalidArgumentException('Invalid application route.');
            }
            if (isset($route['name']) && (!is_string($route['name']) || strlen($route['name']) > 160 || preg_match('/[<>\x00-\x1f]/', $route['name']))) {
                throw new InvalidArgumentException('Invalid application page name.');
            }
            foreach (array('template' => 'tpl', 'starter' => 'php') as $key => $extension) {
                if (isset($route[$key]) && pathinfo(self::path($route[$key]), PATHINFO_EXTENSION) !== $extension) {
                    throw new InvalidArgumentException('Invalid application controller or template.');
                }
            }
        }

        // assets
        $app['assets'] += array('css' => array(), 'js' => array());
        foreach (array('css', 'js') as $kind) {
            if (!is_array($app['assets'][$kind])) {
                throw new InvalidArgumentException('Invalid application assets.');
            }
            foreach ($app['assets'][$kind] as $asset) {
                if (strpos(self::path($asset), 'assets/') !== 0 || strtolower(pathinfo($asset, PATHINFO_EXTENSION)) !== $kind) {
                    throw new InvalidArgumentException('Assets must be CSS/JS files under assets/.');
                }
            }
        }

        if ($app['type'] === 'library' && ($app['routes'] || $app['pages'] || $app['menu'] || $app['entry'] !== null || $app['classes'])) {
            throw new InvalidArgumentException('Libraries cannot register admin pages or classes.');
        }
        if (isset($app['legacy'])) {
            self::path($app['legacy']);
        }
        return $app;
    }

    # the real path of a file of an application; refuses links or paths that leave the folder
    public static function file($root, $id, $relative) {
        self::path($relative);
        $base = realpath($root . '/_apps/' . $id);
        $file = realpath($root . '/_apps/' . $id . '/' . $relative);
        if (!$base || !$file || strpos($file, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($file)) {
            throw new RuntimeException('Application file not found.');
        }
        return $file;
    }
}
