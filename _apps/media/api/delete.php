<?php
$zAppRoot = dirname(__DIR__, 3);
$zMediaRoot = $zAppRoot . "/_media";
chdir($zMediaRoot);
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

// only logged-in admins may delete, and only uploaded media files
require_once $zAppRoot . "/_classes/zGate.php";
zGate::admin();

$file = isset($_POST["file_name"]) ? zGate::path($zMediaRoot, $_POST["file_name"]) : null;
$allowed = array("jpg", "bmp", "xbm", "wbmp", "webp", "png", "jpeg", "gif", "mp4", "m4v");

if ($file === null || !in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $allowed, true) || !is_file($file)) {
    header("Content-Type: application/json; charset=UTF-8");
    die();
}

unlink($file);
