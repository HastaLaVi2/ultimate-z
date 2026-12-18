<?php
/* Default-deny access, manifest-driven ownership and updater protection, upload privileges and trust. */
require dirname(__DIR__) . '/_classes/zAppManifest.php';
require dirname(__DIR__) . '/_classes/zApps.php';
require dirname(__DIR__) . '/_classes/zAppInstaller.php';
require dirname(__DIR__) . '/_classes/zUpdate.php';

class RulesTestDB {
    public $products = array(1004 => 1, 1001 => 0);
    public function select($sql) {
        if (preg_match('/FROM zPages WHERE id_page = (\d+)/', $sql, $m)) {
            return isset($this->products[(int) $m[1]]) ? array(array('is_product' => $this->products[(int) $m[1]])) : array();
        }
        return array(); // zApps table: nothing changed, bundled defaults apply
    }
}
function check($condition, $message) { if (!$condition) { throw new RuntimeException($message); } }

$apps = new zApps(new RulesTestDB());
$admin = (object) array('id_rank' => '1');
$editor = (object) array('id_rank' => '2');
$site = (object) array('eCommerce' => 'enabled');

// default deny
check(!$apps->allows((object) array('id' => 777), $admin, $site), 'A page that belongs to no application is denied');
foreach (array(2, 3, 11) as $core) {
    check($apps->allows((object) array('id' => $core), $editor, $site), 'Core page ' . $core . ' stays open');
}

// shared pages come from the products manifest
check($apps->allows((object) array('id' => 5), $admin, $site, array('id_page' => 1004)), 'Product editor allowed');
check($apps->allows((object) array('id' => 5), $admin, $site, array('id_page' => 1001)), 'Page editor allowed');
check($apps->allows((object) array('id' => 4), $admin, $site, array(), array('is_product' => 'enabled', 'page_name' => 'x')), 'New product allowed');
$noCommerce = (object) array('eCommerce' => '');
check(!$apps->allows((object) array('id' => 5), $admin, $noCommerce, array('id_page' => 1004)), 'Products need e-commerce, also in the shared editor');
check($apps->allows((object) array('id' => 5), $admin, $noCommerce, array('id_page' => 1001)), 'Pages do not need e-commerce');

// bundled applications are read from the manifests
$bundled = zApps::bundledIds(dirname(__DIR__));
check(count($bundled) === 31 && in_array('pages', $bundled, true) && in_array('jquery', $bundled, true), 'Bundled applications come from app.json');
check(zUpdate::isCore('_apps/pages/app.json', $bundled), 'Bundled application is updated');
check(!zUpdate::isCore('_apps/site-tool/app.json', $bundled), 'Installed application is kept');
check(!zUpdate::isCore('_apps/legacy-old-1234abcd/_build.php', $bundled), 'Converted build is kept');
check(zUpdate::isCore('_apps/.htaccess', $bundled), 'The guard of _apps is updated');

// classes come from the manifests, a core class always wins
check(str_ends_with((string) zApps::classFile('zDBAdmin', dirname(__DIR__)), '/_apps/developer/classes/zDBAdmin.php'), 'Application class found');
check(zApps::classFile('zFavicon', dirname(__DIR__)) === null, 'A class in _classes (here the zFavicon bridge) wins over an application class');
check(zApps::classFile('zNotThere', dirname(__DIR__)) === null, 'Unknown class not mapped');

// uploads: no bundled/shared/required claims, and only after the trust confirmation
$dir = sys_get_temp_dir() . '/uz_rules_' . bin2hex(random_bytes(4));
mkdir($dir);
try {
    $base = array('id' => 'rule-tool', 'name' => 'Rule Tool', 'version' => '1.0.0', 'entry' => '/_admin/apps/rule-tool',
        'routes' => array(array('url' => '/_admin/apps/rule-tool', 'template' => 'admin/_template.tpl')));
    foreach (array('bundled' => true, 'shared_pages' => array('5' => 'is_product'), 'required' => true) as $key => $value) {
        $zip = new ZipArchive();
        $file = $dir . '/' . $key . '.zip';
        $zip->open($file, ZipArchive::CREATE);
        $zip->addFromString('app.json', json_encode($base + array($key => $value)));
        $zip->addFromString('admin/_template.tpl', 'x');
        $zip->close();
        try { zAppInstaller::inspect($file); throw new Exception('Package claiming ' . $key . ' accepted'); } catch (RuntimeException $e) {}
    }
    $installer = new zAppInstaller($dir, new RulesTestDB());
    try {
        $installer->upload(array('error' => UPLOAD_ERR_OK, 'tmp_name' => $dir . '/bundled.zip'), $admin, false);
        throw new Exception('Upload without trust confirmation accepted');
    } catch (RuntimeException $e) {
        check(strpos($e->getMessage(), 'trust') !== false, 'Trust confirmation is asked first');
    }
} finally {
    array_map('unlink', glob($dir . '/*'));
    rmdir($dir);
}

// JS/CSS libraries are library apps: loaded only on request, with their dependencies, once
$libs = new zApps(new RulesTestDB());
$tags = $libs->libraryTags('owl-carousel', '/');
check(strpos($tags, '/_apps/jquery/assets/jquery-3.6.4.min.js?v=') !== false && strpos($tags, 'owl.carousel.min.js') > strpos($tags, 'jquery-3.6.4'), 'Dependencies come first');
check($libs->libraryTags('jquery', '/') === '', 'A library is printed once per page');
$auto = $libs->assets(true);
check(!preg_grep('~/(jquery|summernote|filepond)/~', $auto['js']), 'Libraries are not loaded on every page');
check(strpos($libs->libraryUrl('filepond', 'assets/locale/xx-yy.js', '/'), '/_apps/filepond/assets/locale/xx-yy.js') === 0, 'Address of a file without a version when it is missing');

// applications of a module that is off in Preferences (e-commerce) are not loaded at all
$off = new zApps(new RulesTestDB());
$off->applySite((object) array('eCommerce' => 'disabled'));
check(empty($off->get('ecommerce')['enabled']) && empty($off->get('products')['enabled']), 'E-commerce applications are off while e-commerce is off');
check(!empty($off->get('dashboard')['enabled']), 'Other applications stay on');
$on = new zApps(new RulesTestDB());
$on->applySite((object) array('eCommerce' => 'enabled'));
check(!empty($on->get('ecommerce')['enabled']), 'E-commerce applications are on while e-commerce is on');

// ranks: administrator, editor and ranks a site added (an old add-on for its customers); never members
$rankApp = json_decode(file_get_contents(dirname(__DIR__) . '/_apps/dashboard/app.json'), true);
foreach (array(array(array(1, 2, 100), true), array(array(3), false), array(array(0), false), array(array('1'), false)) as $case) {
    $rankApp['ranks'] = $case[0];
    try { zAppManifest::validate($rankApp, 'dashboard'); $ok = true; } catch (InvalidArgumentException $e) { $ok = false; }
    check($ok === $case[1], 'Application ranks ' . json_encode($case[0]) . ($case[1] ? ' are accepted' : ' are refused'));
}

// every application shipped in this repository must be tracked by git: .gitignore ignores _apps/*/
// except the listed ones, and an ignored manifest is missing from the release package
if (is_dir(dirname(__DIR__) . '/.git') && function_exists('exec')) {
    $root = escapeshellarg(dirname(__DIR__));
    foreach (glob(dirname(__DIR__) . '/_apps/*/app.json') as $manifest) {
        $relative = 'app.json' === basename($manifest) ? substr($manifest, strlen(dirname(__DIR__)) + 1) : '';
        exec('git -C ' . $root . ' check-ignore -q ' . escapeshellarg($relative), $out, $code);
        if ($code === 0 || $code === 1) { check($code === 1, 'The manifest is not ignored by git: ' . $relative); } // other codes: git is not installed here
    }
}

echo "Default deny, manifest ownership, updater app protection, upload privileges, trust confirmation and library loading passed\n";
