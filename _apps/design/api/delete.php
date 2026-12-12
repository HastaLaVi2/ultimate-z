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

// removes the site icon and resets its settings (admins only)
require_once $zAppRoot . "/_classes/zGate.php";
zGate::admin();
require_once $zAppRoot . "/_apps/design/classes/zFavicon.php";

foreach (glob($zFaviconRoot . "/*.png") ?: array() as $image) {
    unlink($image);
}
foreach (array("favicon.ico", "safari-pinned-tab.svg", "white.svg", "browserconfig.xml", "site.webmanifest", "manifest.webapp", "yandex-browser-manifest.json") as $file) {
    if (is_file($zFaviconRoot . "/" . $file)) {
        unlink($zFaviconRoot . "/" . $file);
    }
}

// the settings template is fixed: "pathToHere" from the browser is no longer used
zFavicon::saveSettings(zFavicon::$defaults);
