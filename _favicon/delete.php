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

// removes the site icon and resets its settings (admins only)
include __DIR__ . "/../_classes/zGate.php";
zGate::admin();
include __DIR__ . "/../_classes/zFavicon.php";

foreach (glob(__DIR__ . "/*.png") ?: array() as $image) {
    unlink($image);
}
foreach (array("favicon.ico", "safari-pinned-tab.svg", "white.svg", "browserconfig.xml", "site.webmanifest", "manifest.webapp", "yandex-browser-manifest.json") as $file) {
    if (is_file(__DIR__ . "/" . $file)) {
        unlink(__DIR__ . "/" . $file);
    }
}

// the settings template is fixed: "pathToHere" from the browser is no longer used
zFavicon::saveSettings(zFavicon::$defaults);
