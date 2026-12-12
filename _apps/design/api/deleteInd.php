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

// only logged-in admins; only generated icon files inside _favicon/
require_once $zAppRoot . "/_classes/zGate.php";
zGate::admin();

$name = isset($_POST["file_name"]) ? basename(str_replace("\\", "/", (string) $_POST["file_name"])) : "";

if (preg_match('/^[A-Za-z0-9._-]+\.(png|ico|svg|xml|webmanifest)$/', $name) && is_file($zFaviconRoot . "/" . $name)) {
    unlink($zFaviconRoot . "/" . $name);
}
