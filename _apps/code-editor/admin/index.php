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
    ultimate Z code editor  (/_admin/code/)

    a rescue tool: it does NOT load __start.php, the database, Smarty or any class of ultimate Z,
    so it still opens when the site itself is broken.

    - its own password: a bcrypt hash in _config/editor.php (EDITOR_PASSWORD_HASH).
      without a hash the editor stays closed; the login page can generate one.
    - brute force: 5 failed logins per IP and 30 in total per 15 minutes, then locked.
    - CSRF token on every request, SameSite=Strict session cookie, 30 minutes idle timeout.
    - only files inside the site root; every save/delete keeps the previous version
      (last 20 per file) in _config/editor-backups/, which can be restored.
    - PHP files are syntax-checked before saving.
    - factory originals: on the first login with a new ultimate Z version, every core file
      (everything except the theme: _templates, _holders, _favicon, uploaded media, caches and
      site secrets) is copied once to _config/editor-factory/<version>/. These copies are never
      changed or removed by the editor; single files or all changed files can be restored from them.
*/

// App activation applies to the standalone editor too, without loading the site bootstrap.
// If the database is unavailable this rescue tool retains its independent authentication.
try {
    require_once dirname(__DIR__, 3) . '/_apps/code-editor/classes/zAppEditorGuard.php';
    zAppEditorGuard::check(dirname(__DIR__, 3));
} catch (Throwable $e) {
    error_log('Code editor application guard unavailable: ' . $e->getMessage());
}

error_reporting(E_ALL);
ini_set("display_errors", "0");

define("ZE_ROOT", realpath(__DIR__ . "/../../.."));
define("ZE_CONFIG_DIR", ZE_ROOT . DIRECTORY_SEPARATOR . "_config");
define("ZE_CONFIG", ZE_CONFIG_DIR . DIRECTORY_SEPARATOR . "editor.php");
define("ZE_ATTEMPTS", ZE_CONFIG_DIR . DIRECTORY_SEPARATOR . "editor-attempts.php");
define("ZE_BACKUPS", ZE_CONFIG_DIR . DIRECTORY_SEPARATOR . "editor-backups");
define("ZE_FACTORY", ZE_CONFIG_DIR . DIRECTORY_SEPARATOR . "editor-factory");
define("ZE_VERSION_FILE", ZE_ROOT . DIRECTORY_SEPARATOR . "_starters" . DIRECTORY_SEPARATOR . "back" . DIRECTORY_SEPARATOR . "preferences" . DIRECTORY_SEPARATOR . "_starter.php");
define("ZE_MAX_SIZE", 2 * 1024 * 1024);
define("ZE_KEEP_BACKUPS", 20);
define("ZE_IDLE", 30 * 60);
define("ZE_WINDOW", 15 * 60);
define("ZE_MAX_PER_IP", 5);
define("ZE_MAX_TOTAL", 30);

if (is_file(ZE_CONFIG)) {
    try {
        include ZE_CONFIG;
    } catch (Throwable $e) {
        // a broken editor.php keeps the editor closed instead of showing a blank page
    }
}
$zeHash = defined("EDITOR_PASSWORD_HASH") ? (string) EDITOR_PASSWORD_HASH : "";

header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-Robots-Tag: noindex, nofollow");
header("Referrer-Policy: no-referrer");
header("Cache-Control: no-store");

$https = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") || (isset($_SERVER["SERVER_PORT"]) && $_SERVER["SERVER_PORT"] == 443);
// logged in to the admin panel as an administrator (rank 1)? Then no separate password is needed.
// The check is skipped quietly when the site itself is broken (missing or broken files, no database):
// then the editor password still works.
$panelAdmin = false;
$zeGate = ZE_ROOT . DIRECTORY_SEPARATOR . "_classes" . DIRECTORY_SEPARATOR . "zGate.php";
if (is_file($zeGate)) {
    try {
        include_once $zeGate;
        $panelAdmin = class_exists("zGate") && zGate::isAdmin(array("1"));
    } catch (Throwable $e) {
        $panelAdmin = false;
    }
}

$panelSessionWasOpened = session_id() !== "";
session_name("zEditor");
if ($panelSessionWasOpened) {
    // the panel session was opened (and closed) above: continue with the editor's own session id
    session_id(isset($_COOKIE["zEditor"]) && preg_match('/^[A-Za-z0-9,-]{20,256}$/', $_COOKIE["zEditor"]) ? $_COOKIE["zEditor"] : session_create_id());
}
session_set_cookie_params(array("lifetime" => 0, "path" => "/", "secure" => $https, "httponly" => true, "samesite" => "Strict"));
session_start();

/* ---------- helpers ---------- */

function ze_json($data, $status = 200) {
    http_response_code($status);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function ze_ip() {
    return isset($_SERVER["REMOTE_ADDR"]) ? $_SERVER["REMOTE_ADDR"] : "?";
}

// failed login attempts, stored in a PHP file so the web server never shows it
function ze_attempts_load() {
    $list = array();
    if (is_file(ZE_ATTEMPTS)) {
        $raw = (string) @file_get_contents(ZE_ATTEMPTS);
        $json = substr($raw, strpos($raw, "\n") + 1);
        $list = json_decode($json, true);
        if (!is_array($list)) {
            $list = array();
        }
    }
    $since = time() - ZE_WINDOW;
    return array_values(array_filter($list, function ($a) use ($since) { return isset($a["t"]) && $a["t"] > $since; }));
}

function ze_attempts_save($list) {
    @file_put_contents(ZE_ATTEMPTS, "<?php exit; ?>\n" . json_encode(array_values($list)), LOCK_EX);
}

function ze_locked() {
    $list = ze_attempts_load();
    $ip = ze_ip();
    $mine = count(array_filter($list, function ($a) use ($ip) { return $a["ip"] === $ip; }));
    return $mine >= ZE_MAX_PER_IP || count($list) >= ZE_MAX_TOTAL;
}

function ze_logged_in() {
    if (empty($_SESSION["ze_ok"])) {
        return false;
    }
    if (time() - (int) $_SESSION["ze_seen"] > ZE_IDLE) {
        $_SESSION = array();
        return false;
    }
    $_SESSION["ze_seen"] = time();
    return true;
}

function ze_csrf() {
    if (empty($_SESSION["ze_csrf"])) {
        $_SESSION["ze_csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["ze_csrf"];
}

function ze_check_csrf() {
    $sent = isset($_SERVER["HTTP_X_ZE_TOKEN"]) ? (string) $_SERVER["HTTP_X_ZE_TOKEN"] : (isset($_POST["csrf"]) ? (string) $_POST["csrf"] : "");
    if (empty($_SESSION["ze_csrf"]) || !hash_equals($_SESSION["ze_csrf"], $sent)) {
        ze_json(array("ok" => false, "error" => "CSRF token mismatch. Reload the page."), 403);
    }
}

// relative path ("" = root) -> absolute path inside the site root, or null
function ze_path($rel, $mustExist = true) {
    $rel = str_replace("\\", "/", (string) $rel);
    if (strpos($rel, "\0") !== false) {
        return null;
    }
    $rel = trim($rel, "/");
    $abs = ZE_ROOT . ($rel === "" ? "" : DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $rel));

    if ($mustExist) {
        $real = realpath($abs);
    } else {
        $parent = realpath(dirname($abs));
        $real = $parent === false ? false : $parent . DIRECTORY_SEPARATOR . basename($abs);
        if (basename($abs) === "." || basename($abs) === "..") {
            return null;
        }
    }

    if ($real === false || ($real !== ZE_ROOT && strpos($real, ZE_ROOT . DIRECTORY_SEPARATOR) !== 0)) {
        return null;
    }
    return $real;
}

function ze_rel($abs) {
    return ltrim(str_replace(DIRECTORY_SEPARATOR, "/", substr($abs, strlen(ZE_ROOT))), "/");
}

// files the editor itself depends on: they are shown, but never changed from here
function ze_protected($abs) {
    return $abs === realpath(__FILE__) || $abs === ZE_ATTEMPTS || $abs === ZE_CONFIG
        || strpos($abs, ZE_BACKUPS . DIRECTORY_SEPARATOR) === 0 || $abs === ZE_BACKUPS
        || strpos($abs, ZE_FACTORY . DIRECTORY_SEPARATOR) === 0 || $abs === ZE_FACTORY;
}

// folders the web server must never serve
function ze_private_dir($dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    if (!is_file($dir . DIRECTORY_SEPARATOR . ".htaccess")) {
        @file_put_contents($dir . DIRECTORY_SEPARATOR . ".htaccess",
            "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n");
        @file_put_contents($dir . DIRECTORY_SEPARATOR . "index.php", "<?php http_response_code(404);\n");
    }
    return $dir;
}

/* ---------- factory originals ---------- */

function ze_version() {
    $src = is_file(ZE_VERSION_FILE) ? (string) @file_get_contents(ZE_VERSION_FILE) : "";
    return preg_match('/\$version\s*=\s*"([0-9A-Za-z._\-]+)"/', $src, $m) ? $m[1] : "unknown";
}

// core = the ultimate Z system; the theme, uploads, caches and site secrets are not core
function ze_is_core($rel, $isDir) {
    $parts = explode("/", $rel);
    $top = $parts[0];
    if (in_array("cache", $parts, true) || $top === ".git") {
        return false;
    }
    if (count($parts) === 1) {
        return $isDir ? in_array($top, array("_apps", "_admin", "_classes", "_starters", "_scripts", "_config", "_media"), true) : true;
    }
    if ($top === "_apps") {
        return in_array($parts[1], array("app-store", "categories", "code-editor", "dashboard", "design", "developer", "ecommerce", "media", "pages", "preferences", "products", "users"), true);
    }
    if ($top === "_config") {
        return !$isDir && count($parts) === 2
            && !in_array($parts[1], array("z.php", "editor.php", "editor-attempts.php"), true);
    }
    if ($top === "_media") {
        return !$isDir && count($parts) === 2;
    }
    return in_array($top, array("_admin", "_classes", "_starters", "_scripts", "_builds"), true);
}

function ze_core_files() {
    $files = array();
    $it = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator(ZE_ROOT, FilesystemIterator::SKIP_DOTS),
        function ($f) {
            return !$f->isLink() && ze_is_core(ze_rel($f->getPathname()), $f->isDir());
        }
    ));
    foreach ($it as $f) {
        if ($f->isFile()) {
            $files[] = ze_rel($f->getPathname());
        }
    }
    sort($files);
    return $files;
}

function ze_factory_dir($version) {
    return ZE_FACTORY . DIRECTORY_SEPARATOR . $version;
}

function ze_factory_manifest($version) {
    $file = ze_factory_dir($version) . DIRECTORY_SEPARATOR . "manifest.php";
    if (!is_file($file)) {
        return null;
    }
    $raw = (string) file_get_contents($file);
    $m = json_decode(substr($raw, strpos($raw, "\n") + 1), true);
    return is_array($m) ? $m : null;
}

// copies stored as "<path>.orig", so even a failing deny rule could never run them as PHP
function ze_factory_copy_path($version, $rel) {
    return ze_factory_dir($version) . DIRECTORY_SEPARATOR . "files" . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $rel) . ".orig";
}

// made once per version; an existing snapshot is never overwritten
function ze_factory_ensure() {
    $version = ze_version();
    if ($version === "unknown" || ze_factory_manifest($version)) {
        return;
    }
    @set_time_limit(300);
    ze_private_dir(ZE_FACTORY);
    $tmp = ZE_FACTORY . DIRECTORY_SEPARATOR . ".tmp-" . bin2hex(random_bytes(4));
    $hashes = array();
    foreach (ze_core_files() as $rel) {
        $abs = ZE_ROOT . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $rel);
        $copy = $tmp . DIRECTORY_SEPARATOR . "files" . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $rel) . ".orig";
        if (!is_dir(dirname($copy)) && !@mkdir(dirname($copy), 0750, true)) {
            return;
        }
        if (!@copy($abs, $copy)) {
            return;
        }
        $hashes[$rel] = sha1_file($abs);
    }
    $meta = array("version" => $version, "created" => time(), "files" => $hashes);
    @file_put_contents($tmp . DIRECTORY_SEPARATOR . "manifest.php", "<?php exit; ?>\n" . json_encode($meta, JSON_UNESCAPED_SLASHES), LOCK_EX);
    @rename($tmp, ze_factory_dir($version));
}

// the snapshot of the running version, or the newest one there is
function ze_factory_current() {
    $m = ze_factory_manifest(ze_version());
    if ($m) {
        return $m;
    }
    $best = null;
    foreach (is_dir(ZE_FACTORY) ? scandir(ZE_FACTORY) : array() as $v) {
        if ($v[0] === "." || !is_dir(ze_factory_dir($v))) {
            continue;
        }
        $m = ze_factory_manifest($v);
        if ($m && (!$best || $m["created"] > $best["created"])) {
            $best = $m;
        }
    }
    return $best;
}

function ze_factory_status($manifest) {
    $changed = array();
    $missing = array();
    foreach ($manifest["files"] as $rel => $hash) {
        $abs = ZE_ROOT . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $rel);
        if (!is_file($abs)) {
            $missing[] = $rel;
        } elseif (sha1_file($abs) !== $hash) {
            $changed[] = $rel;
        }
    }
    return array("changed" => $changed, "missing" => $missing);
}

function ze_is_text($abs) {
    $ext = strtolower(pathinfo($abs, PATHINFO_EXTENSION));
    $binary = array("png", "jpg", "jpeg", "gif", "webp", "ico", "bmp", "tif", "tiff", "avif", "pdf", "zip", "gz", "rar", "7z",
        "tar", "mp4", "mp3", "wav", "ogg", "webm", "mov", "woff", "woff2", "ttf", "otf", "eot", "glb", "psd", "exe", "so", "dll");
    if (in_array($ext, $binary, true)) {
        return false;
    }
    $head = (string) @file_get_contents($abs, false, null, 0, 8000);
    return strpos($head, "\0") === false;
}

function ze_backup_dir() {
    if (!is_dir(ZE_BACKUPS)) {
        @mkdir(ZE_BACKUPS, 0750, true);
        @file_put_contents(ZE_BACKUPS . DIRECTORY_SEPARATOR . ".htaccess",
            "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n");
        @file_put_contents(ZE_BACKUPS . DIRECTORY_SEPARATOR . "index.php", "<?php http_response_code(404);\n");
    }
    return ZE_BACKUPS;
}

// backup files are stored as "<path with / as __>.<timestamp>.bak.php" behind an exit line
function ze_backup_prefix($abs) {
    return str_replace(array("/", "."), array("__", "_"), ze_rel($abs)) . ".";
}

function ze_backup($abs, $reason) {
    if (!is_file($abs)) {
        return;
    }
    $dir = ze_backup_dir();
    $name = ze_backup_prefix($abs) . date("Ymd-His") . "-" . substr(bin2hex(random_bytes(3)), 0, 6) . ".bak.php";
    $meta = json_encode(array("path" => ze_rel($abs), "time" => time(), "reason" => $reason, "ip" => ze_ip()));
    @file_put_contents($dir . DIRECTORY_SEPARATOR . $name, "<?php exit; ?>" . $meta . "\n" . file_get_contents($abs), LOCK_EX);

    $all = ze_backups($abs);
    foreach (array_slice($all, ZE_KEEP_BACKUPS) as $old) {
        @unlink($dir . DIRECTORY_SEPARATOR . $old["id"]);
    }
}

function ze_backups($abs) {
    $result = array();
    if (!is_dir(ZE_BACKUPS)) {
        return $result;
    }
    $prefix = ze_backup_prefix($abs);
    foreach (scandir(ZE_BACKUPS) as $f) {
        if (strpos($f, $prefix) !== 0 || substr($f, -8) !== ".bak.php") {
            continue;
        }
        $fh = @fopen(ZE_BACKUPS . DIRECTORY_SEPARATOR . $f, "r");
        $line = $fh ? fgets($fh) : "";
        if ($fh) {
            fclose($fh);
        }
        $meta = json_decode(substr($line, strlen("<?php exit; ?>")), true);
        if (is_array($meta) && $meta["path"] === ze_rel($abs)) {
            $result[] = array("id" => $f, "time" => $meta["time"], "reason" => $meta["reason"]);
        }
    }
    usort($result, function ($a, $b) { return $b["time"] - $a["time"]; });
    return $result;
}

function ze_backup_content($id) {
    if (!preg_match('/^[A-Za-z0-9_.\-]+\.bak\.php$/', $id)) {
        return null;
    }
    $file = ZE_BACKUPS . DIRECTORY_SEPARATOR . $id;
    if (!is_file($file)) {
        return null;
    }
    $raw = file_get_contents($file);
    return substr($raw, strpos($raw, "\n") + 1);
}

function ze_php_error($content) {
    if (!function_exists("token_get_all") || !defined("TOKEN_PARSE")) {
        return null;
    }
    try {
        token_get_all($content, TOKEN_PARSE);
    } catch (ParseError $e) {
        return "PHP syntax error on line " . $e->getLine() . ": " . $e->getMessage();
    }
    return null;
}

function ze_write($abs, $content) {
    $perms = is_file($abs) ? (fileperms($abs) & 0777) : 0644;
    $tmp = dirname($abs) . DIRECTORY_SEPARATOR . ".ze-" . bin2hex(random_bytes(4)) . ".tmp";
    if (@file_put_contents($tmp, $content, LOCK_EX) === false) {
        return false;
    }
    @chmod($tmp, $perms);
    if (!@rename($tmp, $abs)) {
        @unlink($tmp);
        return false;
    }
    if (function_exists("opcache_invalidate")) {
        @opcache_invalidate($abs, true);
    }
    // rebuild the site css (_classes/zStyle.php); the editor has no database, so the page content of the last build is reused
    if (preg_match('/\.(tpl|php|js|css|html)$/', $abs) && strpos($abs, DIRECTORY_SEPARATOR . "_config" . DIRECTORY_SEPARATOR) === false
        && strpos($abs, DIRECTORY_SEPARATOR . "build" . DIRECTORY_SEPARATOR) === false && is_file(ZE_ROOT . "/_classes/zStyle.php")) {
        require_once ZE_ROOT . "/_classes/zStyle.php";
        zStyle::rebuild(ZE_ROOT, false);
    }
    return true;
}

/* ---------- panel login ---------- */

if ($panelAdmin && empty($_SESSION["ze_ok"])) {
    session_regenerate_id(true);
    $_SESSION = array("ze_ok" => true, "ze_seen" => time(), "ze_panel" => true);
    ze_csrf();
    ze_factory_ensure();
} elseif ($panelAdmin) {
    // the panel session is still alive: the editor does not time out on its own
    $_SESSION["ze_seen"] = time();
} elseif (!$panelAdmin && !empty($_SESSION["ze_panel"])) {
    // logged out of the panel: the editor session that came from it ends too
    $_SESSION = array();
}

/* ---------- requests ---------- */

$action = isset($_POST["action"]) ? (string) $_POST["action"] : "";
$loginError = "";
$generatedHash = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "hash") {
    // only shows a hash for the typed password; it changes nothing
    $pw = isset($_POST["password"]) ? (string) $_POST["password"] : "";
    if (strlen($pw) < 12) {
        $loginError = "Use at least 12 characters.";
    } else {
        $generatedHash = password_hash($pw, PASSWORD_DEFAULT);
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "login") {
    if ($zeHash === "") {
        $loginError = "The editor has no password yet.";
    } elseif (ze_locked()) {
        $loginError = "Too many failed attempts. Try again in 15 minutes.";
    } elseif (!password_verify(isset($_POST["password"]) ? (string) $_POST["password"] : "", $zeHash)) {
        $list = ze_attempts_load();
        $list[] = array("ip" => ze_ip(), "t" => time());
        ze_attempts_save($list);
        usleep(400000);
        $loginError = "Wrong password.";
    } else {
        session_regenerate_id(true);
        $_SESSION = array("ze_ok" => true, "ze_seen" => time());
        ze_csrf();
        ze_factory_ensure();
        // keep ?open=... so links from the admin panel still open their file after login
        header("Location: " . $_SERVER["REQUEST_URI"]);
        exit;
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "logout") {
    ze_check_csrf();
    $_SESSION = array();
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
    exit;
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $action !== "") {
    // editor API
    if (!ze_logged_in()) {
        ze_json(array("ok" => false, "error" => "Session expired. Log in again.", "login" => true), 401);
    }
    ze_check_csrf();
    $path = isset($_POST["path"]) ? (string) $_POST["path"] : "";

    switch ($action) {
        case "list":
            $dir = ze_path($path);
            if (!$dir || !is_dir($dir)) {
                ze_json(array("ok" => false, "error" => "Folder not found."));
            }
            $items = array();
            foreach (scandir($dir) as $name) {
                if ($name === "." || $name === "..") {
                    continue;
                }
                $abs = $dir . DIRECTORY_SEPARATOR . $name;
                if ($abs === ZE_BACKUPS || $abs === ZE_ATTEMPTS || $abs === ZE_FACTORY) {
                    continue;
                }
                $items[] = array("name" => $name, "path" => ze_rel($abs), "dir" => is_dir($abs), "size" => is_file($abs) ? filesize($abs) : null);
            }
            usort($items, function ($a, $b) {
                return $a["dir"] === $b["dir"] ? strnatcasecmp($a["name"], $b["name"]) : ($a["dir"] ? -1 : 1);
            });
            ze_json(array("ok" => true, "items" => $items));

        case "read":
            $file = ze_path($path);
            if (!$file || !is_file($file)) {
                ze_json(array("ok" => false, "error" => "File not found."));
            }
            if (filesize($file) > ZE_MAX_SIZE) {
                ze_json(array("ok" => false, "error" => "File is larger than 2 MB."));
            }
            if (!ze_is_text($file)) {
                ze_json(array("ok" => false, "error" => "Binary file: it cannot be edited here."));
            }
            $factory = ze_factory_current();
            ze_json(array("ok" => true, "content" => file_get_contents($file), "mtime" => filemtime($file),
                "readonly" => ze_protected($file) || !is_writable($file), "backups" => ze_backups($file),
                "factory" => $factory && isset($factory["files"][ze_rel($file)]) ? $factory["version"] : null));

        case "factory_file":
            $factory = ze_factory_current();
            $rel = ze_rel((string) ze_path($path, false));
            if (!$factory || !isset($factory["files"][$rel])) {
                ze_json(array("ok" => false, "error" => "No factory original for this file."));
            }
            ze_json(array("ok" => true, "content" => (string) @file_get_contents(ze_factory_copy_path($factory["version"], $rel))));

        case "factory_status":
            $factory = ze_factory_current();
            if (!$factory) {
                ze_json(array("ok" => false, "error" => "No factory originals yet. They are made at login (version " . ze_version() . ")."));
            }
            ze_json(array("ok" => true, "version" => $factory["version"], "created" => $factory["created"],
                "running" => ze_version(), "total" => count($factory["files"])) + ze_factory_status($factory));

        case "factory_restore":
            $factory = ze_factory_current();
            $paths = json_decode(isset($_POST["paths"]) ? (string) $_POST["paths"] : "[]", true);
            if (!$factory || !is_array($paths)) {
                ze_json(array("ok" => false, "error" => "Nothing to restore."));
            }
            @set_time_limit(300);
            $done = 0;
            $failed = array();
            foreach ($paths as $rel) {
                // only paths listed in the snapshot manifest; a missing folder is created again
                $rel = (string) $rel;
                $copy = ze_factory_copy_path($factory["version"], $rel);
                if (!isset($factory["files"][$rel]) || strpos("/" . $rel . "/", "/../") !== false || !is_file($copy)) {
                    $failed[] = $rel;
                    continue;
                }
                $target = ZE_ROOT . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $rel);
                if (!is_dir(dirname($target))) {
                    @mkdir(dirname($target), 0755, true);
                }
                if (ze_path($rel, false) !== $target) {
                    $failed[] = $rel;
                    continue;
                }
                ze_backup($target, "factory restore");
                if (ze_write($target, file_get_contents($copy))) {
                    $done++;
                } else {
                    $failed[] = $rel;
                }
            }
            ze_json(array("ok" => !$failed, "restored" => $done, "failed" => $failed,
                "error" => $failed ? "Could not restore: " . implode(", ", array_slice($failed, 0, 10)) : null));

        case "save":
            $file = ze_path($path, false);
            $content = isset($_POST["content"]) ? (string) $_POST["content"] : "";
            if (!$file || is_dir($file)) {
                ze_json(array("ok" => false, "error" => "Invalid path."));
            }
            if (ze_protected($file)) {
                ze_json(array("ok" => false, "error" => "This file cannot be changed from the editor."));
            }
            if (is_file($file) && isset($_POST["mtime"]) && (int) $_POST["mtime"] !== filemtime($file) && empty($_POST["force"])) {
                ze_json(array("ok" => false, "conflict" => true, "error" => "The file was changed on the server after you opened it."));
            }
            if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === "php" && empty($_POST["force"])) {
                $err = ze_php_error($content);
                if ($err) {
                    ze_json(array("ok" => false, "syntax" => true, "error" => $err));
                }
            }
            ze_backup($file, "save");
            clearstatcache(true, $file);
            if (!ze_write($file, $content)) {
                ze_json(array("ok" => false, "error" => "Could not write the file (permissions?)."));
            }
            clearstatcache(true, $file);
            ze_json(array("ok" => true, "mtime" => filemtime($file), "backups" => ze_backups($file)));

        case "backup":
            $file = ze_path($path, false);
            $content = ze_backup_content(isset($_POST["id"]) ? (string) $_POST["id"] : "");
            if (!$file || $content === null) {
                ze_json(array("ok" => false, "error" => "Backup not found."));
            }
            ze_json(array("ok" => true, "content" => $content));

        case "create":
            $target = ze_path($path, false);
            if (!$target || file_exists($target)) {
                ze_json(array("ok" => false, "error" => $target ? "It already exists." : "Invalid path."));
            }
            $ok = !empty($_POST["dir"]) ? @mkdir($target, 0755) : (@file_put_contents($target, "") !== false);
            ze_json($ok ? array("ok" => true, "path" => ze_rel($target)) : array("ok" => false, "error" => "Could not create it (permissions?)."));

        case "delete":
            $target = ze_path($path);
            if (!$target || $target === ZE_ROOT || ze_protected($target)) {
                ze_json(array("ok" => false, "error" => "This cannot be deleted."));
            }
            if (is_dir($target)) {
                $ok = count(scandir($target)) === 2 && @rmdir($target);
                ze_json($ok ? array("ok" => true) : array("ok" => false, "error" => "Only empty folders can be deleted."));
            }
            ze_backup($target, "delete");
            ze_json(@unlink($target) ? array("ok" => true) : array("ok" => false, "error" => "Could not delete it (permissions?)."));
    }

    ze_json(array("ok" => false, "error" => "Unknown action."), 400);
}

$loggedIn = ze_logged_in();
$csrf = $loggedIn ? ze_csrf() : "";
$self = htmlspecialchars(strtok($_SERVER["REQUEST_URI"], "?"), ENT_QUOTES);
$cm = "https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16";
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Code editor · ultimate Z</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
<?php /* the admin panel's own stylesheet: a static file, so it loads even when PHP of the site is broken */ ?>
<link rel="stylesheet" href="../../_scripts/ultimate-z/z.min.css">
<style>
/* colors, radii and form styles come from the admin panel (z.css variables, zButton / zInput / zSelect) */
* { box-sizing: border-box; }
html, body { margin: 0; height: 100%; font-family: var(--textFamily, "Nunito", system-ui, sans-serif); font-size: 15px; line-height: 1.45; color: var(--gray4, #555); background: var(--color7, #f2f7ff); }
h1, h2 { font-family: var(--headFamily, inherit); color: var(--color4, #25396f); font-weight: 800; }
select.zSelect.ze-select { width: auto; padding: 9px 12px; border-width: 1px; border-radius: var(--radiusSmall, 4px); font: inherit; }
.login { max-width: 460px; margin: 12vh auto; background: #fff; border-radius: var(--radiusBig, 20px); padding: 32px; }
.login h1 { font-size: 22px; margin: 0 0 8px; }
.login p { color: var(--color6, #7c8db5); margin: 0 0 16px; }
.login form .zButton { margin: 0 6px 8px 0; }
.login input.zInput { margin: 0 0 12px; }
.hash { word-break: break-all; background: var(--color7, #f2f7ff); padding: 12px; border-radius: var(--radiusMiddle, 10px); font-family: ui-monospace, Consolas, monospace; font-size: 12px; }
code { background: var(--color7, #f2f7ff); padding: 1px 5px; border-radius: var(--radiusSmall, 4px); }
.app { display: grid; grid-template-columns: 300px 1fr; grid-template-rows: 60px 1fr; height: 100vh; }
.top { grid-column: 1 / 3; display: flex; align-items: center; gap: 8px; padding: 0 12px; background: #fff; border-bottom: 1px solid var(--zFormBorderColor, #dce7f1); }
.top .path { font-family: ui-monospace, Consolas, monospace; font-size: 13px; color: var(--color5, #435ebe); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.top .grow { flex: 1; }
.status { font-size: 13px; color: var(--color6, #7c8db5); white-space: nowrap; }
.tree { overflow: auto; background: #fff; border-right: 1px solid var(--zFormBorderColor, #dce7f1); padding: 6px; font-size: 14px; }
.tree ul { list-style: none; margin: 0; padding-left: 14px; }
.tree > ul { padding-left: 0; }
.tree li > div { padding: 4px 8px; border-radius: var(--radiusSmall, 4px); cursor: pointer; white-space: nowrap; display: flex; gap: 6px; align-items: center; color: var(--color4, #25396f); }
.tree li > div:hover { background: var(--color7, #f2f7ff); }
.tree li > div.active { background: var(--color5, #435ebe); color: #fff; }
.tree .ico { width: 14px; text-align: center; opacity: .7; }
.main { display: flex; flex-direction: column; min-width: 0; min-height: 0; }
.main .CodeMirror, .main textarea.plain { flex: 1; height: auto; min-height: 0; font-size: 13px; }
textarea.plain { width: 100%; border: 0; padding: 10px; font-family: ui-monospace, Consolas, monospace; resize: none; }
.empty { margin: auto; color: var(--color6, #7c8db5); }
.CodeMirror { border-top: 0; }
.overlay { position: fixed; inset: 0; background: var(--modalBack, rgba(50, 65, 97, .5)); display: flex; align-items: center; justify-content: center; z-index: 50; }
.panel { background: #fff; border-radius: var(--radiusBig, 20px); width: min(760px, 94vw); max-height: 86vh; display: flex; flex-direction: column; padding: 24px; gap: 12px; }
.panel h2 { margin: 0; font-size: 19px; }
.panel p { margin: 0; color: var(--color6, #7c8db5); }
.panel .list { overflow: auto; border: 1px solid var(--zFormBorderColor, #dce7f1); border-radius: var(--radiusMiddle, 10px); padding: 8px 12px; font-family: ui-monospace, Consolas, monospace; font-size: 12px; min-height: 60px; }
.panel .list label { display: block; padding: 2px 0; cursor: pointer; }
.panel .tag { font-family: inherit; font-size: 11px; color: var(--alertColor, #f3616d); margin-left: 6px; }
.panel .row { display: flex; gap: 8px; justify-content: flex-end; }
</style>
<?php if ($loggedIn): ?>
<link rel="stylesheet" href="<?= $cm ?>/codemirror.min.css">
<link rel="stylesheet" href="<?= $cm ?>/addon/dialog/dialog.min.css">
<?php endif; ?>
</head>
<body>
<?php if (!$loggedIn && $zeHash === ""): ?>
    <div class="login">
        <h1>Code editor is not set up</h1>
        <p>Create a password hash below, then put it in <code>_config/editor.php</code>
           (copy <code>_config/editor.sample.php</code>) through FTP or the hosting file manager.</p>
        <?php if ($loginError): ?><div class="zAlert"><?= htmlspecialchars($loginError) ?></div><?php endif; ?>
        <?php if ($generatedHash): ?>
            <p>Your hash:</p>
            <div class="hash"><?= htmlspecialchars($generatedHash) ?></div>
            <p style="margin-top:12px"><code>define("EDITOR_PASSWORD_HASH", '<?= htmlspecialchars($generatedHash) ?>');</code></p>
        <?php else: ?>
            <form method="post" autocomplete="off">
                <input type="hidden" name="action" value="hash">
                <input type="password" class="zInput" id="newPassword" name="password" placeholder="New password (at least 12 characters)" required minlength="12" autofocus>
                <p id="pwNote" style="display:none;font-size:13px">Save this password now (password manager): it is not shown again.</p>
                <button class="zButton primary" type="submit">Create hash</button>
                <button class="zButton secondary" type="button" id="randomPw">Generate random password</button>
                <button class="zButton secondary" type="button" id="copyPw" style="display:none">Copy</button>
            </form>
            <script>
            (function() {
                var field = document.getElementById("newPassword");
                document.getElementById("randomPw").addEventListener("click", function() {
                    // 20 characters from the browser's secure random generator, no look-alike characters
                    var chars = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%*-_+=?";
                    var bytes = new Uint32Array(20), pw = "";
                    crypto.getRandomValues(bytes);
                    for (var i = 0; i < bytes.length; i++) { pw += chars[bytes[i] % chars.length]; }
                    field.type = "text";
                    field.value = pw;
                    field.select();
                    document.getElementById("pwNote").style.display = "";
                    document.getElementById("copyPw").style.display = "";
                });
                document.getElementById("copyPw").addEventListener("click", function() {
                    var btn = this;
                    navigator.clipboard.writeText(field.value).then(function() { btn.textContent = "Copied"; });
                });
            })();
            </script>
        <?php endif; ?>
    </div>
<?php elseif (!$loggedIn): ?>
    <div class="login">
        <h1>Code editor</h1>
        <p>Administrators logged in to the admin panel are let in automatically. When the site is broken, log in with the editor password. Every save keeps the previous version.</p>
        <?php if ($loginError): ?><div class="zAlert"><?= htmlspecialchars($loginError) ?></div><?php endif; ?>
        <form method="post" autocomplete="off">
            <input type="hidden" name="action" value="login">
            <input type="password" class="zInput" name="password" placeholder="Editor password" required autofocus>
            <button class="zButton primary" type="submit">Log in</button>
        </form>
    </div>
<?php else: ?>
    <div class="app">
        <div class="top">
            <a class="zButton secondary" href="../" title="Admin panel">&larr; Panel</a>
            <span class="path" id="path">—</span>
            <span class="grow"></span>
            <span class="status" id="status"></span>
            <select id="backups" class="zSelect ze-select" disabled><option value="">Versions</option></select>
            <button class="zButton primary" id="save" disabled title="Ctrl + S">Save</button>
            <button class="zButton secondary" id="newFile" title="New file in the selected folder">+ File</button>
            <button class="zButton secondary" id="newDir" title="New folder in the selected folder">+ Folder</button>
            <button class="zButton secondary danger" id="del" disabled>Delete</button>
            <button class="zButton secondary" id="factory" title="Compare the core with the factory originals and restore">Factory</button>
            <form method="post" style="margin:0">
                <input type="hidden" name="action" value="logout">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                <button class="zButton secondary" type="submit">Log out</button>
            </form>
        </div>
        <div class="tree" id="tree"></div>
        <div class="main" id="main"><div class="empty">Select a file on the left.</div></div>
    </div>

    <script src="<?= $cm ?>/codemirror.min.js"></script>
    <script src="<?= $cm ?>/mode/xml/xml.min.js"></script>
    <script src="<?= $cm ?>/mode/javascript/javascript.min.js"></script>
    <script src="<?= $cm ?>/mode/css/css.min.js"></script>
    <script src="<?= $cm ?>/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="<?= $cm ?>/mode/clike/clike.min.js"></script>
    <script src="<?= $cm ?>/mode/php/php.min.js"></script>
    <script src="<?= $cm ?>/mode/smarty/smarty.min.js"></script>
    <script src="<?= $cm ?>/mode/sql/sql.min.js"></script>
    <script src="<?= $cm ?>/addon/dialog/dialog.min.js"></script>
    <script src="<?= $cm ?>/addon/search/searchcursor.min.js"></script>
    <script src="<?= $cm ?>/addon/search/search.min.js"></script>
    <script src="<?= $cm ?>/addon/edit/matchbrackets.min.js"></script>
    <script>
    (function() {
        var TOKEN = <?= json_encode($csrf) ?>;
        var state = { path: null, dir: "", mtime: null, dirty: false, editor: null, readonly: false };
        var $ = function(id) { return document.getElementById(id); };

        function api(action, data) {
            var body = new URLSearchParams();
            body.append("action", action);
            Object.keys(data || {}).forEach(function(k) { body.append(k, data[k]); });
            return fetch(window.location.pathname, {
                method: "POST", body: body, credentials: "same-origin",
                headers: { "X-ZE-Token": TOKEN }
            }).then(function(r) { return r.json(); }).then(function(r) {
                if (r.login) { window.location.reload(); }
                return r;
            });
        }
        function status(text, isError) {
            $("status").textContent = text || "";
            $("status").style.color = isError ? "#b3261e" : "";
        }
        function mode(path) {
            var ext = (path.split(".").pop() || "").toLowerCase();
            return { php: "application/x-httpd-php", tpl: { name: "smarty", baseMode: "text/html", version: 3 },
                js: "javascript", json: { name: "javascript", json: true }, css: "css", scss: "text/x-scss",
                html: "htmlmixed", htm: "htmlmixed", xml: "xml", svg: "xml", sql: "text/x-mysql" }[ext] || "text/plain";
        }
        function setDirty(dirty) {
            state.dirty = dirty;
            $("save").disabled = !dirty || state.readonly;
            document.title = (dirty ? "● " : "") + (state.path || "Code editor") + " · ultimate Z";
        }
        function content() {
            return state.editor ? state.editor.getValue() : $("plain").value;
        }

        // folder tree, loaded folder by folder
        function listInto(ul, path) {
            api("list", { path: path }).then(function(r) {
                if (!r.ok) { status(r.error, true); return; }
                ul.innerHTML = "";
                r.items.forEach(function(item) {
                    var li = document.createElement("li");
                    var row = document.createElement("div");
                    row.innerHTML = '<span class="ico">' + (item.dir ? "▸" : "·") + "</span>";
                    row.appendChild(document.createTextNode(item.name));
                    row.dataset.path = item.path;
                    li.appendChild(row);
                    if (item.dir) {
                        var sub = document.createElement("ul");
                        sub.hidden = true;
                        li.appendChild(sub);
                        row.addEventListener("click", function() {
                            selectRow(row);
                            state.dir = item.path;
                            sub.hidden = !sub.hidden;
                            row.firstChild.textContent = sub.hidden ? "▸" : "▾";
                            if (!sub.hidden && !sub.dataset.loaded) { sub.dataset.loaded = "1"; listInto(sub, item.path); }
                        });
                    } else {
                        row.addEventListener("click", function() { selectRow(row); open(item.path); });
                    }
                    ul.appendChild(li);
                });
            });
        }
        function selectRow(row) {
            document.querySelectorAll(".tree .active").forEach(function(e) { e.classList.remove("active"); });
            row.classList.add("active");
        }
        function reloadTree() {
            var ul = document.createElement("ul");
            $("tree").innerHTML = "";
            $("tree").appendChild(ul);
            listInto(ul, "");
        }

        function fillBackups(list, factory) {
            var sel = $("backups");
            sel.innerHTML = '<option value="">Versions (' + list.length + ")</option>";
            if (factory) {
                var f = document.createElement("option");
                f.value = "factory";
                f.textContent = "Factory original (" + factory + ")";
                sel.appendChild(f);
            }
            list.forEach(function(b) {
                var o = document.createElement("option");
                o.value = b.id;
                o.textContent = new Date(b.time * 1000).toLocaleString() + " · before " + b.reason;
                sel.appendChild(o);
            });
            sel.disabled = !list.length && !factory;
            state.factory = factory || null;
        }

        function open(path) {
            if (state.dirty && !confirm("Discard unsaved changes in " + state.path + "?")) { return; }
            status("Opening…");
            api("read", { path: path }).then(function(r) {
                if (!r.ok) { status(r.error, true); return; }
                state.path = path;
                state.dir = path.indexOf("/") > -1 ? path.substr(0, path.lastIndexOf("/")) : "";
                state.mtime = r.mtime;
                state.readonly = r.readonly;
                $("path").textContent = "/" + path + (r.readonly ? "  (read-only)" : "");
                $("main").innerHTML = "";
                if (window.CodeMirror) {
                    state.editor = CodeMirror($("main"), {
                        value: r.content, mode: mode(path), lineNumbers: true, indentUnit: 4,
                        matchBrackets: true, lineWrapping: false, readOnly: r.readonly,
                        extraKeys: { "Ctrl-S": save, "Cmd-S": save }
                    });
                    state.editor.on("change", function() { setDirty(true); });
                    state.editor.focus();
                } else {
                    // CDN not reachable: plain textarea still works
                    state.editor = null;
                    var ta = document.createElement("textarea");
                    ta.id = "plain"; ta.className = "plain"; ta.value = r.content; ta.readOnly = r.readonly; ta.spellcheck = false;
                    ta.addEventListener("input", function() { setDirty(true); });
                    $("main").appendChild(ta);
                }
                fillBackups(r.backups || [], r.factory);
                $("del").disabled = r.readonly;
                setDirty(false);
                status("");
            });
        }

        function save(force) {
            if (!state.path || state.readonly) { return; }
            status("Saving…");
            api("save", { path: state.path, content: content(), mtime: state.mtime, force: force === true ? "1" : "" }).then(function(r) {
                if (r.ok) {
                    state.mtime = r.mtime;
                    fillBackups(r.backups || [], state.factory);
                    setDirty(false);
                    status("Saved " + new Date().toLocaleTimeString());
                } else if ((r.syntax || r.conflict) && confirm(r.error + "\n\nSave anyway?")) {
                    save(true);
                } else {
                    status(r.error, true);
                }
            });
        }

        $("save").addEventListener("click", function() { save(); });
        document.addEventListener("keydown", function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "s") { e.preventDefault(); save(); }
            // Esc closes the window in front (factory files, messages)
            if (e.key === "Escape") { var ov = document.querySelectorAll(".overlay"); if (ov.length) { e.preventDefault(); ov[ov.length - 1].remove(); } }
        });
        window.addEventListener("beforeunload", function(e) { if (state.dirty) { e.preventDefault(); e.returnValue = ""; } });

        $("backups").addEventListener("change", function() {
            var id = this.value;
            this.value = "";
            if (!id) { return; }
            var req = id === "factory" ? api("factory_file", { path: state.path }) : api("backup", { path: state.path, id: id });
            req.then(function(r) {
                if (!r.ok) { status(r.error, true); return; }
                if (!confirm("Load this " + (id === "factory" ? "factory original" : "version") + " into the editor? It is saved only when you press Save.")) { return; }
                if (state.editor) { state.editor.setValue(r.content); } else { $("plain").value = r.content; }
                setDirty(true);
                status("Old version loaded, not saved yet.");
            });
        });

        function create(isDir) {
            var name = prompt((isDir ? "New folder" : "New file") + " in /" + state.dir);
            if (!name) { return; }
            var path = (state.dir ? state.dir + "/" : "") + name;
            api("create", { path: path, dir: isDir ? "1" : "" }).then(function(r) {
                if (!r.ok) { status(r.error, true); return; }
                reloadTree();
                if (!isDir) { open(r.path); }
            });
        }
        $("newFile").addEventListener("click", function() { create(false); });
        $("newDir").addEventListener("click", function() { create(true); });
        $("del").addEventListener("click", function() {
            if (!state.path || !confirm("Delete /" + state.path + "?\nA copy is kept in the versions.")) { return; }
            api("delete", { path: state.path }).then(function(r) {
                if (!r.ok) { status(r.error, true); return; }
                state.path = null;
                setDirty(false);
                $("main").innerHTML = '<div class="empty">Deleted.</div>';
                $("path").textContent = "—";
                fillBackups([]);
                reloadTree();
            });
        });

        // factory originals: list the core files that differ, restore the selected ones
        $("factory").addEventListener("click", function() {
            status("Comparing with the factory originals…");
            api("factory_status", {}).then(function(r) {
                status("");
                if (!r.ok) { alert(r.error); return; }
                var all = r.changed.map(function(p) { return [p, "changed"]; }).concat(r.missing.map(function(p) { return [p, "missing"]; }));
                var ov = document.createElement("div");
                ov.className = "overlay";
                var panel = document.createElement("div");
                panel.className = "panel";
                var h = document.createElement("h2");
                h.textContent = "Factory originals · ultimate Z " + r.version;
                var p = document.createElement("p");
                p.textContent = "Saved " + new Date(r.created * 1000).toLocaleString() + ", " + r.total + " core files (theme, holders and uploads are not included). "
                    + (all.length ? all.length + " differ from the original. Restoring keeps the current file in Versions." : "Every core file matches the original.")
                    + (r.running !== r.version ? " Note: the site now runs " + r.running + "." : "");
                var list = document.createElement("div");
                list.className = "list";
                all.forEach(function(item) {
                    var l = document.createElement("label");
                    var cb = document.createElement("input");
                    cb.type = "checkbox"; cb.checked = true; cb.value = item[0];
                    l.appendChild(cb);
                    l.appendChild(document.createTextNode(" " + item[0]));
                    var t = document.createElement("span");
                    t.className = "tag"; t.textContent = item[1];
                    l.appendChild(t);
                    list.appendChild(l);
                });
                var row = document.createElement("div");
                row.className = "row";
                var close = document.createElement("button");
                close.className = "zButton secondary"; close.textContent = "Close";
                close.onclick = function() { ov.remove(); };
                var go = document.createElement("button");
                go.className = "zButton primary"; go.textContent = "Restore selected"; go.disabled = !all.length;
                go.onclick = function() {
                    var paths = Array.prototype.map.call(list.querySelectorAll("input:checked"), function(c) { return c.value; });
                    if (!paths.length || !confirm("Restore " + paths.length + " file(s) to the factory original?")) { return; }
                    go.disabled = true;
                    api("factory_restore", { paths: JSON.stringify(paths) }).then(function(x) {
                        ov.remove();
                        if (x.error) { alert(x.error); }
                        status(x.restored + " file(s) restored.", !x.ok);
                        reloadTree();
                        if (state.path && paths.indexOf(state.path) > -1) { state.dirty = false; open(state.path); }
                    });
                };
                row.appendChild(close);
                row.appendChild(go);
                [h, p, list, row].forEach(function(e) { panel.appendChild(e); });
                if (!all.length) { list.remove(); }
                ov.appendChild(panel);
                ov.addEventListener("click", function(e) { if (e.target === ov) { ov.remove(); } });
                document.body.appendChild(ov);
            });
        });

        reloadTree();

        // /_admin/code/?open=_holders/3/_holder.tpl opens that file (used by the "Edit Code" buttons)
        var wanted = new URLSearchParams(window.location.search).get("open");
        if (wanted) { open(wanted.replace(/^\/+/, "")); }
    })();
    </script>
<?php endif; ?>
</body>
</html>
