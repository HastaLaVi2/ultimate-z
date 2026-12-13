<?php
class zPageStarter extends zPage {
    public function _zStarter(array $data = null, $zSmarty = null) {
        $user = $zSmarty->getTemplateVars('zUser');
        $content = $zSmarty->getTemplateVars('zContent');
        zDBAdmin::requireAdmin($user, $content);
        $apps = $zSmarty->getTemplateVars('zApps');
        if (empty($_SESSION['zAppsToken'])) { $_SESSION['zAppsToken'] = bin2hex(random_bytes(32)); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($data['token']) || !is_string($data['token']) || !hash_equals($_SESSION['zAppsToken'], $data['token'])) {
                http_response_code(403);
                $zSmarty->assign('appError', 'XSRF Failure');
            } else {
                try {
                    if (($data['action'] ?? '') === 'upload') {
                        (new zAppInstaller())->upload($_FILES['app_package'] ?? null, $user, ($data['trust'] ?? '') === '1');
                        $_SESSION['zAppsFlash'] = 'Application installed. Enable it when ready.';
                    } else {
                        if (!isset($data['app'], $data['enabled']) || !is_string($data['app']) || !in_array($data['enabled'], array('0', '1'), true)) {
                            throw new InvalidArgumentException('Invalid application request.');
                        }
                        $apps->setEnabled($data['app'], $data['enabled'] === '1', $user);
                    }
                    header('Location: ' . $content->srcFull['_main'] . '_admin/apps/');
                    exit;
                } catch (RuntimeException $e) {
                    $zSmarty->assign('appError', $e->getMessage());
                } catch (InvalidArgumentException $e) {
                    $zSmarty->assign('appError', $e->getMessage());
                }
            }
        }
        $zSmarty->assign('appFlash', $_SESSION['zAppsFlash'] ?? null);
        unset($_SESSION['zAppsFlash']);
        $zSmarty->assign('appToken', $_SESSION['zAppsToken']);
        require_once dirname(__DIR__) . '/classes/zAppCatalog.php';
        $catalog=zAppCatalog::entries($apps);
        $zSmarty->assign('appCatalog', $catalog);
        $zSmarty->assign('appCounts', array('all'=>count($catalog), 'application'=>count(array_filter($catalog,function($app){return $app['type']==='application';})), 'library'=>count(array_filter($catalog,function($app){return $app['type']==='library';}))));
    }
}
