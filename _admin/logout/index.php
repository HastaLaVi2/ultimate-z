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
    log out of the admin panel.
    it does not start the whole site (that rendered a 404 page with warnings before the redirect):
    it ends the session, removes the "keep me logged in" cookie and goes to the login page.
*/

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$_SERVER["REQUEST_URI"] = isset($_SERVER["REQUEST_URI"]) ? $_SERVER["REQUEST_URI"] : "";

$root = dirname(__DIR__, 2);
spl_autoload_register(function ($class) use ($root) {
    $file = $root . "/_classes/" . str_replace("\\", "/", $class) . ".php";
    if (is_file($file)) {
        include $file;
    }
});
require $root . "/_config/z.php";
require_once $root . "/_config/zDB.php";

// the cookie of "keep me logged in" is named after the key of the site
$site = zDB::get()->select("SELECT cookie_key FROM z WHERE id_z = '1'");
if (!empty($site)) {
    setcookie("zUser-" . $site[0]["cookie_key"], "", time() - 3600, "/");
}

$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), "", time() - 3600, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}
session_destroy();

// go back only to an address of this site ("/…", never "//other.site" or "https://…")
$location = isset($_GET["location"]) ? (string) $_GET["location"] : "";
if (!preg_match('~^/(?![/\\\\])[^\s]*$~', $location)) {
    $location = "../login/";
}
header("Location: " . $location, true, 302);
exit;
