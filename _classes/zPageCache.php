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

if (strpos("$_SERVER[REQUEST_URI]", "zPageCache.php") !== false) {
    header("location: index.php");
}

/*
    Page cache for visitors: the finished HTML of a front page is kept for a few minutes, so the next
    visitor gets it without Smarty and the database queries of the page (the view is still counted).

    Used only when nothing on the page can depend on the visitor: GET without a query string, nobody
    logged in, and e-commerce and membership are off. Pages with a starter (forms, login, payment) are
    never kept. Every POST (saving in the admin, uploads, updates) empties it.
*/
class zPageCache {
    const TTL = 600;

    private static function dir() {
        return dirname(__DIR__) . "/_templates/cache/pages/";
    }

    private static function key($z) {
        $lang = "";
        foreach ($_COOKIE as $name => $value) {
            if (strpos($name, "zLangcode-") === 0) {
                $lang = (string) $value;
            }
        }
        return sha1(($_SERVER["HTTP_HOST"] ?? "") . "|" . ($_SERVER["REQUEST_URI"] ?? "") . "|" . $lang . "|" . ((isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on") ? "s" : "p"));
    }

    # may this request be answered from, and stored in, the cache?
    public static function usable($z) {
        $uri = $_SERVER["REQUEST_URI"] ?? "";
        return PHP_SAPI !== "cli"
            && ($_SERVER["REQUEST_METHOD"] ?? "") === "GET"
            && strpos($uri, "?") === false
            && strpos($uri, "/_admin") === false && strpos($uri, "/_setup") === false
            && $z->eCommerce !== "enabled" && $z->members !== "enabled"
            && !isset($_SESSION["zUser-" . $z->key])
            && !isset($_GET["zNoCache"]);
    }

    # an up-to-date copy is sent and the request ends here
    public static function serve($z, $zTools) {
        if (!self::usable($z)) {
            return;
        }
        $file = self::dir() . self::key($z) . ".html";
        if (!is_file($file) || filemtime($file) < time() - self::TTL) {
            return;
        }
        $data = file_get_contents($file);
        $split = strpos($data, "\n");
        $meta = $split === false ? null : json_decode(substr($data, 0, $split), true);
        if (!is_array($meta) || !isset($meta["id"])) {
            return;
        }
        header("Content-Type: text/html; charset=UTF-8");
        header("X-Z-Cache: HIT");
        echo substr($data, $split + 1);
        $zTools->zToolsViewCounter($meta["id"], null);
        if (zDB::get()->conn) {
            mysqli_close(zDB::get()->conn);
        }
        ob_end_flush();
        exit;
    }

    public static function store($z, $page, $html) {
        if (!self::usable($z) || http_response_code() !== 200 || $html === "") {
            return;
        }
        $dir = self::dir();
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            return;
        }
        $file = $dir . self::key($z) . ".html";
        $tmp = $file . "." . getmypid() . ".tmp";
        $data = json_encode(array("id" => $page->id)) . "\n" . $html;
        if (@file_put_contents($tmp, $data) !== false && !@rename($tmp, $file)) {
            // some Windows/IIS hosts refuse rename(): write the file in place instead
            @unlink($tmp);
            @file_put_contents($file, $data, LOCK_EX);
        }
    }

    public static function purge() {
        foreach ((array) glob(self::dir() . "*.html") as $file) {
            @unlink($file);
        }
    }
}
