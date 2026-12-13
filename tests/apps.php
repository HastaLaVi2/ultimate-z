<?php
require dirname(__DIR__) . '/_classes/zAppManifest.php';
require dirname(__DIR__) . '/_classes/zApps.php';
class AppTestDB {
    public function select($sql) {
        if (strpos($sql, 'SELECT is_product') === 0) { return array(array('is_product' => 1)); }
        return array(array('app_id' => 'media', 'enabled' => 0), array('app_id' => 'dashboard', 'enabled' => 0), array('app_id' => 'pages', 'enabled' => 0));
    }
}
function check($condition, $message) { if (!$condition) { throw new RuntimeException($message); } }
$apps = new zApps(new AppTestDB());
$admin = (object) array('id_rank' => '1');
$editor = (object) array('id_rank' => '2');
$member = (object) array('id_rank' => '3');
$site = (object) array('eCommerce' => 'enabled');
check(count($apps->all()) === 31, 'All manifests are loaded (14 applications, 17 libraries)');
check($apps->allows((object) array('id' => 1), $admin, $site), 'Required dashboard cannot be disabled');
check(!$apps->allows((object) array('id' => 16), $admin, $site), 'Disabled application route denied');
check(!$apps->allows((object) array('id' => 15), $editor, $site), 'Editor cannot access users');
check(!$apps->allows((object) array('id' => 36), $editor, $site), 'Editor cannot access app store');
check(!$apps->menu($member, $site), 'Member gets no admin menu');
check(!$apps->allows((object) array('id' => 5), $admin, $site), 'Pages editor denied when pages app disabled');
check($apps->allows((object) array('id' => 5), $admin, $site, array('id_page' => 1002)), 'Existing products remain editable when pages app disabled');
$site->eCommerce = '';
check(!$apps->allows((object) array('id' => 32), $admin, $site), 'Commerce requirement enforced');
foreach (array(array('media', $editor), array('dashboard', $admin), array('../unknown', $admin)) as $case) {
    try { $apps->setEnabled($case[0], false, $case[1]); throw new Exception('Unexpected write allowed'); }
    catch (RuntimeException $e) {} catch (InvalidArgumentException $e) {}
}
echo "Application access and activation tests passed\n";
