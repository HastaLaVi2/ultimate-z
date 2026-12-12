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
    admin check for the stand-alone scripts (_media/upload.php, _favicon/*.php, ...).
    they are called directly by the admin pages, without __start.php, so they must check
    the logged-in user themselves:

        include __DIR__ . "/../_classes/zGate.php";
        zGate::admin();            // ranks 1 and 2
        zGate::admin(array("1"));  // only rank 1
        zGate::isAdmin(array("1"));  // true / false, does not stop the script

    zGate::path($base, $relative) keeps file names inside a folder.
*/

class zGate {
    public static function deny($status = 403) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code($status);
        header("Content-Type: text/plain; charset=UTF-8");
        exit("Forbidden");
    }

    // stops the script unless an admin with one of these ranks is logged in to the panel
    public static function admin(array $ranks = array("1", "2")) {
        $status = self::check($ranks);
        if ($status !== 200) {
            self::deny($status);
        }
    }

    // true if an admin with one of these ranks is logged in to the panel; never stops the script
    public static function isAdmin(array $ranks = array("1", "2")) {
        return self::check($ranks) === 200;
    }

    // 200 = allowed, 403 = not logged in / wrong rank, 503 = no database
    private static function check(array $ranks) {
        $started = false;
        if (session_status() == PHP_SESSION_NONE) {
            // the panel's session (default session name), opened only to read it
            if (!isset($_COOKIE[session_name()])) {
                return 403;
            }
            session_start();
            $started = true;
        }
        $session = $_SESSION;
        if ($started || session_status() == PHP_SESSION_ACTIVE) {
            // the callers do not need the session any more: release its lock
            session_write_close();
        }

        $root = dirname(__DIR__);
        if (!defined("HOST")) {
            if (!is_file($root . "/_config/z.php")) {
                return 503;
            }
            include $root . "/_config/z.php";
        }
        if (!defined("CONNECTION") || !CONNECTION || (defined("SETUP") && !SETUP)) {
            return 403;
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        $db = @mysqli_connect(HOST, USER, PASS, DABASE);
        if (!$db) {
            return 503;
        }

        $key = "";
        $res = mysqli_query($db, "SELECT cookie_key FROM z WHERE id_z = 1");
        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $key = (string) $row["cookie_key"];
        }

        $user = isset($session["zUser-" . $key]) ? $session["zUser-" . $key] : null;
        if ($key === "" || empty($session["zLogged-" . $key]) || !is_array($user) || !isset($user["id_user"])) {
            mysqli_close($db);
            return 403;
        }

        $rank = null;
        $found = false;
        $stmt = mysqli_prepare($db, "SELECT id_rank FROM zUsers WHERE id_user = ?");
        if ($stmt) {
            $id = (int) $user["id_user"];
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $rank);
            $found = mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);
        }
        $script = str_replace('\\', '/', isset($_SERVER['SCRIPT_FILENAME']) ? $_SERVER['SCRIPT_FILENAME'] : '');
        $appId = strpos($script, '/_media/') !== false ? 'media' : (strpos($script, '/_favicon/') !== false ? 'design' : null);
        if ($appId) {
            $activation = mysqli_query($db, "SELECT enabled FROM zApps WHERE app_id = '" . $appId . "'");
            $app = $activation ? mysqli_fetch_assoc($activation) : null;
            if ($app && !(int) $app['enabled']) { $found = false; }
        }
        mysqli_close($db);

        return $found && in_array((string) $rank, $ranks, true) ? 200 : 403;
    }

    // "$base/$relative" if it stays inside $base (no "..", no absolute paths), else null
    public static function path($base, $relative) {
        $relative = str_replace("\\", "/", (string) $relative);
        if ($relative === "" || strpos($relative, "\0") !== false || $relative[0] === "/"
            || preg_match('#(^|/)\.\.(/|$)#', $relative) || preg_match('#^[A-Za-z]:#', $relative)) {
            return null;
        }
        return rtrim($base, "/\\") . "/" . $relative;
    }

    // language file for the stand-alone scripts: only real language codes
    public static function langFile($root, $langcode) {
        $langcode = (string) $langcode;
        $file = rtrim($root, "/\\") . "/_config/_" . $langcode . ".php";
        return preg_match('/^[a-z]{2,3}(-[a-zA-Z]{2,4})?$/', $langcode) && is_file($file)
            ? $file : rtrim($root, "/\\") . "/_config/_en.php";
    }
}
