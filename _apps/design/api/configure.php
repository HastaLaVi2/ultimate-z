<?php
$zAppRoot = dirname(__DIR__, 3);
$zFaviconRoot = $zAppRoot . "/_favicon";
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
    kept for older admin pages: the favicon starter now saves the settings and writes
    browserconfig.xml, site.webmanifest and the colors itself, after the icons are generated.
*/
require_once $zAppRoot . "/_classes/zGate.php";
zGate::admin();
require_once $zAppRoot . "/_apps/design/classes/zFavicon.php";
if (!defined("HOST")) {
    require_once $zAppRoot . "/_config/z.php";
}

zFavicon::saveSettings($_GET);
zFavicon::writeExtras($_GET, isset($_GET["z"]) ? (string) $_GET["z"] : "");
