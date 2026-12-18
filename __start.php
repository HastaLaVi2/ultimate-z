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
    START SESSION
*/

if (!isset($_SERVER["HTTP_ACCEPT_ENCODING"])) {
    ob_start();            
} elseif (strpos(" " . $_SERVER["HTTP_ACCEPT_ENCODING"], "x-gzip") == false) {
    if (strpos(" " . $_SERVER["HTTP_ACCEPT_ENCODING"], "gzip") == false) {
        ob_start();
    } elseif (!ob_start("ob_gzhandler")) {
        ob_start();
    }   
} elseif (!ob_start("ob_gzhandler")) {
    ob_start();
}
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL ^ E_NOTICE);

/*
    CONNECTION
*/
// not installed yet (no _config/z.php, or "SETUP" is false): open the setup wizard (_setup/index.php)
if (is_file(__DIR__ . "/_config/z.php")) {
    include __DIR__ . "/_config/z.php";
}
if (!defined("SETUP") || !SETUP) {
    // address of the site root: the running script (e.g. "/_admin/index.php") relative to this folder
    $zScript = str_replace("\\", "/", (string) realpath($_SERVER["SCRIPT_FILENAME"]));
    $zRoot = str_replace("\\", "/", __DIR__);
    $zRelative = substr($zScript, 0, strlen($zRoot)) === $zRoot ? substr($zScript, strlen($zRoot)) : "/index.php";
    $zBase = substr($_SERVER["SCRIPT_NAME"], -strlen($zRelative)) === $zRelative
        ? substr($_SERVER["SCRIPT_NAME"], 0, -strlen($zRelative)) : "";
    header("Location: " . $zBase . "/_setup/");
    exit;
}

if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on") {
    $http = "https";
} else {
    $http = "http";
}

// check if the .htaccess file is written or not?
// this is only false before ultimate z is set up
$checkWritten = true;

if ($checkWritten == false) {
    $url = $http . "://";

    // append the host(domain name, ip) to the URL
    $url .= $_SERVER["HTTP_HOST"];

    // append the requested resource location to the URL
    $url .= $_SERVER["REQUEST_URI"];

    $subfolder = substr($url, strpos($url, $_SERVER["SERVER_NAME"]));
    $subfolder = str_replace($_SERVER["SERVER_NAME"], "", $subfolder);
    if (strpos($subfolder, "index.php") !== false) {
        $subfolder = substr($subfolder, 0, strpos($subfolder, "index.php"));
    }

    // rewrite ".htaccess" file
    $contents = file_get_contents(".htaccess");
    $contents = preg_replace("/\}\/index.php\s\[NC\,L\]/s", "}" . $subfolder . "index.php [NC,L]", $contents);
    $contents = preg_replace("/\}\/(.+?)\/index.php\s\[NC\,L\]/s", "}" . $subfolder . "index.php [NC,L]", $contents);
    $contents = preg_replace("/([034])\s\/index.php/s", "$1 " . $subfolder . "index.php", $contents);
    $contents = preg_replace("/([034])\s\/(.+?)\/index.php/s", "$1 " . $subfolder . "index.php", $contents);
    file_put_contents(".htaccess", $contents);

    // rewrite subfolder parameter
    $contents1 = file_get_contents("__start.php");
    $contents2 = preg_replace("/define\('SUBFOLDER', '(.+?)'\)/s", "define('SUBFOLDER', '" . $subfolder . "')", $contents1);
    // rewrite checkWritten parameter
    $contents2 = preg_replace("/\$checkWritten\s=\s(.+?)\;/s", "$checkWritten = true;", $contents2);

    if ($contents1 !== $contents2) {
        header("Refresh:0");
    }

    file_put_contents("__start.php", $contents2);
}

/*
    PARAMETERS
*/
define("HTTP_HTTPS", $http);
define("SUBFOLDER", "/");

/*
    CLASSES
*/
include "_config/zDB.php";

// site-specific code that updates never touch (see "Site customizations" in the README)
if (is_file(__DIR__ . "/_config/site.php")) {
    include_once __DIR__ . "/_config/site.php";
}

spl_autoload_register(function ($class_name) {
    // the core classes in "_classes" first
    $classFile = str_replace("\\", "/", $class_name) . ".php";
    $classPath = realpath(__DIR__ . "/_classes/" . $classFile);
    if ($classPath !== false) {
        include $classPath;
        return;
    }
    // then the classes the applications declare in their app.json ("classes")
    if (preg_match('/^z[A-Za-z0-9_]+$/', $class_name)) {
        $appClass = zApps::classFile($class_name, __DIR__);
        if ($appClass && is_file($appClass)) {
            require_once $appClass;
        }
    }
});

// load tools
$zTools = new zTools();
$zUserTools = new zUserTools();
$zPageTools = new zPageTools();
$zCategoryTools = new zCategoryTools();
$zFeatureTools = new zFeatureTools();
$zOrderTools = new zOrderTools();
$zLanguages = $zTools->zToolsGetAllLangs();

// load PHPMailer
require "_scripts/phpmailer/src/Exception.php";
require "_scripts/phpmailer/src/PHPMailer.php";
require "_scripts/phpmailer/src/SMTP.php";

// load Smarty
require "_scripts/smarty/libs/Smarty.class.php";
$zSmarty = zSmarty::create();
// the templates were written for Smarty 3, where an undefined variable, key or property is just empty:
// keep that (no warnings printed into the pages); errors in PHP code are still shown
$zSmarty->muteUndefinedOrNullWarnings();
// compile a template only when its file changed (Smarty checks the file times), not on every request
$zSmarty->force_compile = false;
$zSmarty->setCompileCheck(\Smarty\Smarty::COMPILECHECK_ON);
$zSmarty->debugging = false;
$zSmarty->caching = false;
$zSmarty->cache_lifetime = 120;

# DEVELOP THIS "Z"
$z = new z(1);
$zApps = new zApps();
// applications of a module that is switched off in Preferences (e-commerce) do not load
$zApps->applySite($z);

// page cache for visitors: any write empties it, a fresh copy of a front page is sent as it is
if (($_SERVER["REQUEST_METHOD"] ?? "GET") === "POST") {
    zPageCache::purge();
}
zPageCache::serve($z, $zTools);

$subfolder = SUBFOLDER;
$zAdmin = false;

// set character set
zDB::get()->execute("SET NAMES 'utf8mb4'");
zDB::get()->execute("SET CHARACTER SET 'utf8mb4'");

/*
    URL PARSING
*/
if (isset($_SERVER["REQUEST_URI"])) {
    /*
        DEAL WITH DIRECT URL
    */
    // get the redirect page
    $server = HTTP_HTTPS . "://" . $_SERVER["SERVER_NAME"] . $subfolder;
    $direct = $_SERVER["REQUEST_URI"];

    // if we have parameters, we should parse them
    if (strpos($direct, ".php?") !== false) {
        $params = substr($direct, strpos($direct, "?") + 1);
        $direct = str_replace("index.php?" . $params, "", $direct);
    }

    // the query string is not part of the page address
    // (e.g. "/about?fbclid=..." must open "/about", not the 404 page)
    if (strpos($direct, "?") !== false) {
        $direct = substr($direct, 0, strpos($direct, "?"));
    }

    // if direct includes a file name such as "index.php"
    if (strpos($direct, ".php") !== false) {
        preg_match_all("#/([^/]*).php#", $direct, $mat);
        $direct = str_replace($mat[0][0], "/", $direct);
    }

    // if direct does not have "/" at the end
    $direct = rtrim($direct, "/") . "/";

    $subfolderForContent = substr($subfolder, 0, -1);
    // if we have a subfolder on our base name
    // we need to remove it, because we need to set
    // our base folder to there
    if (strlen($subfolder) > 1) {
        while (substr_count($subfolder, "/") > 1) {
            $subfolder = substr($subfolder, strpos(substr($subfolder, 1), "/") + 1);
            $direct = substr($direct, strpos(substr($direct, 1), "/") + 1);
        }
    }

    /*
        CHECK WHICH LANGUAGE SHOULD BE SEEN
    */
    // detect the server language (browser language)
    $lang_server = isset($_SERVER["HTTP_ACCEPT_LANGUAGE"]) ? $_SERVER["HTTP_ACCEPT_LANGUAGE"] : "";

    // iso codes of the enabled languages
    $enabledLangCodes = array();
    foreach ($zLanguages as $l) {
        if (!$l->disabled) {
            $enabledLangCodes[] = $l->iso_code;
        }
    }

    foreach ($zLanguages as $l) {
        if (!$l->disabled) {
            // next, if we have a language code in the URL,
            // detect it
            if (substr($direct, 0, 4) == "/" . $l->iso_code . "/") {
                $direct = str_replace("/" . $l->iso_code . "/", "", $direct);
                $langcode = $l->iso_code;
                $found = true;
            }

            # DEVELOP THIS "Z"
            // this is for checking the language code stored in the cookie
            if (isset($_COOKIE["zLangcode-" . $z->key]) && !isset($langcode)
                && in_array($_COOKIE["zLangcode-" . $z->key], $enabledLangCodes, true)) {
                $langcode = $_COOKIE["zLangcode-" . $z->key];
            }
        }
    }

    // we still don't have a language code? use the browser's preferred languages in order
    if (!isset($langcode) && $lang_server) {
        foreach (explode(",", $lang_server) as $part) {
            $code = strtolower(substr(trim(explode(";", $part)[0]), 0, 2));
            if (in_array($code, $enabledLangCodes, true)) {
                $langcode = $code;
                break;
            }
        }
    }

    // maybe we have a GET language code?
    if (isset($_GET["lang"]) && in_array($_GET["lang"], $enabledLangCodes, true)) {
        $langcode = $_GET["lang"];
    }

    // yet still?..
    if (!isset($langcode)) {
        for ($x = 0; $x < count($zLanguages); $x++) {
            if (!$zLanguages[$x]->disabled) {
                $langcode = $zLanguages[$x]->iso_code;
                break;
            }
        }
    }

    # DEVELOP THIS "Z"
    if ($z->key) {
        setcookie("zLangcode-" . $z->key, $langcode, time() + 1728000, "/");
    }

    /*
        DO WE HAVE PERMISSION FOR THE PAGE?
    */
    if (strpos($direct, "_admin") !== false || strpos($direct, "_mail") !== false) {
        $zAdmin = true;
    }

    $userIP = $_SERVER["REMOTE_ADDR"];
    $all_ips = array();
    $checkIP = zDB::get()->select("SELECT * FROM zUsers WHERE ip_user = '$userIP'");
    foreach ($checkIP as $ip) {
        array_push($all_ips, $ip["ip_user"]);
    }

    // if site is disabled
    if ($z->status == "disabled" && !in_array($userIP, $all_ips) && (isset($zAdmin) && $zAdmin == false)) {
        $_GET["view"] = "500";
    }

    /*
        CREATE THE PAGE OBJECT
    */

    // language code for admin page
    $admin_langcode = $zUserTools->zUserCheckUserLanguage($zAdmin, $z->key);
    $prelangcode = $langcode;
    $langcode = $zAdmin == true && $admin_langcode ? $admin_langcode : $langcode;

    $search_url = "/" . ltrim(rtrim($direct, "/"), "/");
    // the url comes from the request: escape it before it goes into the query (SQL injection)
    $search_url_sql = mysqli_real_escape_string(zDB::get()->conn, $search_url);
    $searchForUrl = zDB::get()->select("SELECT * FROM zPages WHERE url = '$search_url_sql'");

    // if we do not have any error code stored, create the zPage object
    if (!isset($_GET["view"])) {
        if (!empty($searchForUrl)) {
            $zPage = new zPage($searchForUrl[0]["id_page"], $zTools->zToolsGetLangByCode($langcode)->id);
        }
    }

    // if this is the main page, detect it
    if ($direct == "/" && !isset($_GET["view"])) {
        $zPage = new zPage(1001, $zTools->zToolsGetLangByCode($langcode)->id);
    } elseif (!isset($zPage)) {
        // we still do not recognise the url, then this page does not exist
        $direct = "/";
        if (!isset($_GET["view"])) {
            $_GET["view"] = "404";
        }
    }

    // if the page is inactive, then we still have to show the 404 error page
    if (isset($zPage)) {
        if (!$zPage->status || ($zPage->area === "front" && !$zApps->frontEnabled($zPage))) {
            $direct = "/";
            $_GET["view"] = "404";
        }
    }

    /*
        SEO: ONE ADDRESS PER PAGE AND LANGUAGE
        every front page lives at "/{lang}{page url}", e.g. "/tr/about" and "/tr/" for the home page.
        addresses without a language prefix, with a trailing slash or with different letter case
        are redirected to that address.
    */
    $zCanonical = null;
    $zAlternates = array();

    if (isset($zPage) && !isset($_GET["view"]) && $zPage->area == "front" && $zAdmin == false) {
        $canonicalBase = HTTP_HTTPS . "://" . preg_replace("/^www\./i", "", $_SERVER["SERVER_NAME"]) . $subfolder;
        $pagePath = ($zPage->url == "/" || $zPage->url == "") ? "/" : "/" . ltrim($zPage->url, "/");

        foreach ($enabledLangCodes as $code) {
            $zAlternates[$code] = $canonicalBase . $code . $pagePath;
        }
        $zAlternates["x-default"] = isset($zAlternates["en"]) ? $zAlternates["en"] : reset($zAlternates);
        $zCanonical = isset($zAlternates[$langcode]) ? $zAlternates[$langcode] : null;

        $requestMethod = isset($_SERVER["REQUEST_METHOD"]) ? $_SERVER["REQUEST_METHOD"] : "GET";
        $requestPath = rawurldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
        $expectedPath = $subfolder . $langcode . $pagePath;

        if ($zCanonical && ($requestMethod == "GET" || $requestMethod == "HEAD") && $requestPath !== $expectedPath) {
            // keep the query string, but drop "lang" as it is now in the path
            $query = $_GET;
            unset($query["lang"]);
            $target = $zCanonical . (!empty($query) ? "?" . http_build_query($query) : "");

            // the language was in the URL: the address is only written differently -> permanent.
            // the language was picked from the cookie/browser: depends on the visitor -> temporary.
            $permanent = isset($found) && $found && !isset($_GET["lang"]);
            if (!$permanent) {
                header("Vary: Accept-Language, Cookie");
            }
            header("Location: " . $target, true, $permanent ? 301 : 302);
            exit;
        }
    }

    // error pages must send the matching HTTP status code (not 200)
    if (isset($_GET["view"]) && in_array($_GET["view"], array("403", "404", "500"), true)) {
        http_response_code((int) $_GET["view"]);
    }

    // if we are on an error page, we use zAdmin styles
    if (isset($_GET["view"])) {
        $zAdmin = true;
    }

    // update the langcode according to error pages or login page
    $langcode = (isset($_GET["view"]) || $zPage->id == 2 || $zPage->id == 3) ? $prelangcode : $langcode;

    /*
        FIND THE DIRECTORY
    */
    // start searching for "/" in url
    // we are removing the last "/", because the base uri has it at the end
    $slash = "";
    if (isset($zPage) && $zPage->area == "front") {
        $count = substr_count(preg_replace("/\/$/", "", ltrim($direct, "/")), "/");
    } else {
        $count = substr_count(preg_replace("/\/$/", "", $direct), "/");
    }

    // now lets start our directory wizard,
    // by adding the "../" at the begginning
    for ($x = 1; $x <= $count; $x++) {
        $slash .= "../";
    }

    // check if we have a language code right before "_admin"
    if (isset($found) && $found && preg_match("/_admin/", $direct)) {
        header("Location: " . $server . $direct . (isset($params) ? "index.php?" . $params : ""));
    }

    // if builds have admin template pages, they use default __start.php
    // but the main admin templates use _admin/index.php
    if ($zAdmin == true && file_exists("__start.php")) {
        $slash = "";
    }

    $root = $slash;

    /*
        CREATE THE SRC OBJECT WHICH HOLDS THE MAIN FOLDERS
    */

    // and now let"s check if we have the desired
    // directories in the root directory
    // and if they do, let"s create a table and add them inside
    global $src;

    foreach (array_filter(glob($root . "*"), "is_dir") as $folder) {
        // our called directories all starts with "/"
        $find = $root . "_";
        $newName = substr($folder, strlen($find));
        if (substr($folder, 0, strlen($find)) === $find) {
            $src[$newName] = $folder;
            $srcFull[$newName] = $server . "_" . $newName;
        }
    }

    // specify the main directory
    $src["main"] = $root;
    $srcFull["main"] = $server . $langcode . "/";
    $srcFull["_main"] = $server;

    // later changed directories
    $src["images"] = $src["media"];
    $srcFull["images"] = $srcFull["media"];

    // get the base url, after the language code
    // (page urls never contain the language code, so the url itself is the base;
    // the old str_replace("/" . $langcode) broke urls such as "/endustri" or "/trend")
    $src["base"] = isset($zPage) ? $zPage->url : null;

    // language change links
    foreach ($zLanguages as $l) {
        $srcFull["change_lang_" . $l->iso_code] = $server . $l->iso_code . $src["base"] . (isset($params) ? "index.php?" . $params : "");
    }

    $dataForContent = [
        "src" => $src,
        "srcFull" => $srcFull,
        "id_lang" => $zTools->zToolsGetLangByCode(($langcode))->id,
        "subfolder" => $subfolderForContent,
        "direct" => $direct,
        "params" => isset($params) ? $params : NULL
    ];

    $zContent = new zContent($dataForContent);

    // load POS
    if ($z->eCommerce == "enabled") {
        require "_scripts/tr_virtual-pos/autoload.php";
        require "_scripts/tr_virtual-pos/zPosFunctions.php";
        require "_scripts/tr_virtual-pos/config.php";
    }

    /*
        CREATE ADMIN PAGE
    */
    if ($zAdmin == true) {
        $zBuilds = $zApps->legacyBuilds($zTools->zToolsGetLangByCode($langcode)->id);
        foreach ($zBuilds as $object) {
            if ($object->secondLogin) {
                foreach ($object->pagesToBeSkipped as $url) {
                    $skippingBuildPages = (!isset($skippingBuildPages) || $skippingBuildPages) && (!isset($zPage) || $zPage->url !== $url);
                }
            }
        }

        // we check wheter we should redirect to admin login page or not
        // if we have a zBuild that has seperate login page,
        // we also check if we should redirect to that login page or
        // the main login page
        if (isset($skippingBuildPages) && gettype($skippingBuildPages) == "boolean") {
            $controlRed = isset($zPage) &&
                $skippingBuildPages &&
                $zPage->id !== "2" &&
                $zPage->id !== "3" &&
                !isset($_GET["view"]);
        } else {
            $controlRed = isset($zPage) &&
                $zPage->id !== "2" &&
                $zPage->id !== "3" &&
                !isset($_GET["view"]);
        }

        // redirect to login page
        if ($controlRed) {
            // if we have a different link let"s cache it
            $redirectURL = str_replace("/_admin/", "", $direct) . (isset($params) ? "index.php?" . $params : "");
            // an absolute URL: a relative "_admin/login/" broke on admin pages served through the root index.php (/_admin/antrepo/)
            $zUserTools->zUserPermission($srcFull["admin"] . "/login/", $z->key, $redirectURL);
        }

        if (isset($_SESSION["zUser-" . $z->key])) {
            $zUser = new zUser($_SESSION["zUser-" . $z->key]);
        }

        // when we are logged in, we should update the ip_user cookie
        if (isset($zUser) && isset($zUser->id)) {
            $userIP = $_SERVER["REMOTE_ADDR"];
            $updateIP = zDB::get()->execute("UPDATE zUsers SET ip_user = '$userIP' WHERE id_user = '$zUser->id'");
        }

        if (!isset($_COOKIE["_z_xsrf"])) {
            setcookie("_z_xsrf", bin2hex($z->hidden_key));
        }
    } else {
        if ($z->eCommerce == "enabled") {
            $zUserTools->zUserOnCookie($z->key);

            if (isset($_SESSION["zUser-" . $z->key])) {
                $zUser = new zUser($_SESSION["zUser-" . $z->key]);
            }
        }
    }

    function isUrl($link) {
        // Regular expression to check if the link ends with common file extensions
        $pattern = '/\.(png|jpg|jpeg|gif|bmp|ico|tif|tiff|svg|webp|pdf|doc|docx|xls|xlsx|ppt|pptx|zip|rar|7z|tar|gz|bz2|dmg|mp3|wav|ogg|mp4|avi|mov|wmv|flv|mkv|webm|swf|js|css|xml|json|php|html|htm|asp|aspx|jsp|cgi)$/i';
        return !preg_match($pattern, $link);
    }

    // if 404 error page is disabled in the settings, redirect to the main page
    if (isset($_GET["view"]) && $_GET["view"] == "404" && $z->error == "disabled") {
        if (isUrl($search_url)) {
            header("Location: " . $srcFull["_main"]);
        }
    }

    /*
        CREATE THE PAGE
    */
    if (isset($zPage) && !isset($_GET["view"])) {
        // get template file directory for the current page
        $tempDirectory = $zPage->zPageGetTemplateDir($root, $z);
    } else {
        // if we are on an error page
        $tempDirectory = "_templates/error/" . $_GET["view"] . "/";
    }

    // first, we need to define a language array to store data inside
    $lang = array();

    // first things first, we should store the lang-code and lang-name inside this array
    // it might come in handy
    $lang["iso_code"] = $langcode;
    $lang["name"] = $zTools->zToolsGetLangByCode($langcode)->name;
    $lang["id"] = $zTools->zToolsGetLangByCode($langcode)->id;

    // load the translations
    if (file_exists($root . "_config/_" . $langcode . ".php")) {
        include_once ($root . "_config/_" . $langcode . ".php");
    } else if (file_exists($root . "_config/_en.php")) {
        include_once ($root . "_config/_en.php");
    }

    // if there is a language file, load it, and the items in it
    if (file_exists($tempDirectory . "_" . $langcode . ".php")) {
        include_once ($tempDirectory . "_" . $langcode . ".php");
    } elseif (file_exists($tempDirectory . "_en.php")) {
        include_once ($tempDirectory . "_en.php");
    }

    // load the template-based translations
    if (file_exists($root . "_templates/_lang/" . "_" . $langcode . ".php")) {
        include_once ($root . "_templates/_lang/" . "_" . $langcode . ".php");
    }

    // DEVELOP THIS "Z"
    $lang = (new zTranslationOverrides(zDB::get()->conn))->merge($langcode, $lang);
    $zThis = new zThis($lang);

    // zArea
    $zArea = array(
        "Menu" => array(),
        "PageEditFeature" => array(),
        "PaymentMethods" => array(),
    );

    foreach ($zTools->zToolsGetAllPaymentMethods($zContent->language->id, true) as $method) {
        $zArea["PaymentMethods"][$method->id] = array();
    }

    // Application access is enforced before any page starter can process a write.
    if ($zAdmin && isset($zUser)) {
        if (isset($zPage) && !isset($_GET["view"]) && !$zApps->allows($zPage, $zUser, $z, $_GET, $_POST)) {
            http_response_code(403);
            $tempDirectory = "_templates/error/403/";
            unset($zPage); // denied starters must never run
            $_GET["view"] = "403";
        }
    }

    // assign smarty variables
    $zSmarty->setTemplateDir($root . ($zAdmin == true ? "_admin" : "_templates"));
    $zSmarty->addTemplateDir(__DIR__ . '/_apps');
    $zSmarty->setCompileDir($root . "_templates/cache/smarty5");
    $zSmarty->setCacheDir($root . "_scripts/smarty/cache/smarty5");
    $zSmarty->assign("zRoot", __DIR__);
    $zSmarty->assign("zAppAssets", $zApps->assets($zAdmin));
    $zSmarty->assign("zApps", $zApps);
    $notificationsApp = $zApps->get('notifications');
    $notificationsEnabled = $zAdmin && isset($zUser) && $notificationsApp && $notificationsApp['enabled'] && $zApps->available($notificationsApp, $zUser, $z);
    if ($notificationsEnabled && empty($_SESSION['zNotificationsToken'])) { $_SESSION['zNotificationsToken'] = bin2hex(random_bytes(32)); }
    $zSmarty->assign('zNotificationsEnabled', $notificationsEnabled);
    $zSmarty->assign('zNotificationsToken', $notificationsEnabled ? $_SESSION['zNotificationsToken'] : '');
    $zSmarty->assign("zAppMenu", isset($zUser) ? $zApps->menu($zUser, $z) : array());
    $zSmarty->assign("zActiveApp", isset($zPage) ? $zApps->activeApp($zPage, $_GET, $_POST) : null);
    $zSmarty->assign("z", $z);
    $zSmarty->assign("zThis", $zThis);
    $zSmarty->assign("zAdmin", $zAdmin);
    if (isset($zPage)) {
        $zSmarty->assign("zPage", $zPage);
    }
    if (isset($zUser)) {
        $zSmarty->assign("zUser", $zUser);
    }
    $zSmarty->assign("zContent", $zContent);
    $zSmarty->assign("zTools", $zTools);
    $zSmarty->assign("zUserTools", $zUserTools);
    $zSmarty->assign("zPageTools", $zPageTools);
    $zSmarty->assign("zCategoryTools", $zCategoryTools);
    $zSmarty->assign("zFeatureTools", $zFeatureTools);
    $zSmarty->assign("zOrderTools", $zOrderTools);
    $zSmarty->assign("zBuilds", isset($zBuilds) ? $zBuilds : null);
    $zSmarty->assign("zArea", $zArea);
    $zSmarty->assign("tempDirectory", $tempDirectory);
    // the version, from $version in _starters/back/preferences/_starter.php
    $zSmarty->assign("zVersion", zUpdate::currentVersion());
    // "?v=" of shared scripts: the file time is enough to make browsers load a changed file
    $zSmarty->assign("zTableFilterVersion", max(filemtime(__DIR__ . "/_scripts/z-table-filters.js"), filemtime(__DIR__ . "/_scripts/z-table-filters.css"), filemtime(__DIR__ . "/_scripts/z-table-columns.js"), filemtime(__DIR__ . "/_scripts/z-modal.js"), filemtime(__DIR__ . "/_scripts/ultimate-z/z.min.css")));
    $zSmarty->assign("zNavVersion", filemtime(__DIR__ . "/_scripts/admin-navigation.css"));
    $zSmarty->assign("zSpaVersion", filemtime(__DIR__ . "/_scripts/spa_v1.js"));
    $zSmarty->assign("zCanonical", $zCanonical);
    $zSmarty->assign("zAlternates", $zAlternates);
    if (isset($zPos)) {
        $zSmarty->assign("zPos", $zPos);
    }
    if (isset($zPosFunctions)) {
        $zSmarty->assign("zPosFunctions", $zPosFunctions);
    }
    if (isset($zPosRequest)) {
        $zSmarty->assign("zPosRequest", $zPosRequest);
    }

    // if we have a "starter" for the current page
    if (isset($zPage)) {
        foreach ($zPage->zPageGetStarters() as $starter) {
            if (file_exists($src["main"] . $starter)) {
                include_once ($src["main"] . $starter);
                if ($starter !== "_starters/front/_starter.php") { $zStarterRan = true; }   // the shared starter of the site only reads the request: a page with a starter of its own is not kept in the page cache

                $zStarter = new zPageStarter($zPage->id, $zContent->language->id);
                $zStarter->_zStarter($_POST, $zSmarty);

                if (class_exists("zPageStarterSpecial")) {
                    $zStarter = new zPageStarterSpecial($zPage->id, $zContent->language->id);
                    $zStarter->_zStarter($_POST, $zSmarty);
                }
            }
        }
    }

    // run zBuilds
    if (!empty($zBuilds)) {
        foreach ($zBuilds as $object) {
            if (isset($zPage) && isset($zPage->id)) {
                // check for if the build has template files
                // run through the tree
                $tree = $zPage->zPageGetTree();
                $buildbase = $object->appRoot;

                // do we have a zStarter of the build for the current page?
                $starterBuild = $object->zBuildGetStarter($buildbase, $tree, $zPage->area);

                if (method_exists($object->className, "zBuildStarter")) {
                    $object->zBuildStarter($_POST, $zSmarty);
                }

                if (file_exists($starterBuild)) {
                    include_once ($starterBuild);

                    $zStarter = new zPageStarter($zPage->id, $zContent->language->id);
                    $zStarter->_zStarter($_POST, $zSmarty);
                }

                foreach ($tree as $u) {
                    if (file_exists($buildbase . $u)) {
                        $buildbase = $buildbase . $u . "/";
                    }
                }

                // do we have a template file of the build for the current page?
                if (file_exists($buildbase . "_template.tpl")) {
                    $tempDirectory = $buildbase;
                }
            }
        }
    }

    // e-commerce functions for all-products pages
    if ($z->eCommerce == "enabled") {
        if (isset($zPage)) {
            if ($zPage->is_all) {
                $products = $zPageTools->zPageHandleAllProducts(
                    $zContent->language->id,
                    isset($_POST["return_type"]) ? $_POST["return_type"] : "object",
                    $_GET,
                    $_POST,
                    $zSmarty,
                    $zPage
                );

                $zSmarty->assign("products", $products);
            }
        }
    }

    // turn all zAreas into executed Smarty codes
    foreach ($zSmarty->tpl_vars["zArea"]->value as $aName => $area) {
        foreach ($area as $key => $child) {
            if (gettype($child) == "array") {
                foreach ($child as $k => $v) {
                    $now = $zSmarty->fetch("string:" . $v);
                    unset($zSmarty->tpl_vars["zArea"]->value[$aName][$key][$k]);
                    array_push($zSmarty->tpl_vars["zArea"]->value[$aName][$key], $now);
                }
            } else {
                $now = $zSmarty->fetch("string:" . $child);
                unset($zSmarty->tpl_vars["zArea"]->value[$aName][$key]);
                array_push($zSmarty->tpl_vars["zArea"]->value[$aName], $now);
            }
        }
    }

    // build the site css when it is missing or older than z.css (see _classes/zStyle.php)
    zStyle::ensure();

    // and if we have a template file to show on the page, include it
    if (file_exists($tempDirectory . "_template.tpl")) {
        if (!$zAdmin && isset($zPage) && $zPage->area === "front") {
            $zHtml = zFrontSpeed::images($zSmarty->fetch($tempDirectory . "_template.tpl"));
            echo $zHtml;
            if (empty($zStarterRan) && !isset($zUser)) {
                zPageCache::store($z, $zPage, $zHtml);
            }
        } else {
            $zSmarty->display($tempDirectory . "_template.tpl");
        }
    }

    if (isset($zPage) && isset($zPage->id)) {
        $zTools->zToolsViewCounter($zPage->id, (isset($zUser) ? $zUser : null));
    }
}

if (zDB::get()->conn) {
    mysqli_close(zDB::get()->conn);
}
ob_end_flush();
