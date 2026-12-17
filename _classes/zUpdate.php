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
    zUpdate: updates ultimate Z from the GitHub releases of the project.

      1. asks GitHub for the latest release (nothing about the site is sent),
      2. downloads ultimate-z-<version>.zip and its signature (.sig),
      3. checks the signature with the public key below: a package that was not signed
         with the project's private key is never installed,
      4. copies the core files over the old ones. the theme (every folder in _templates and _holders),
         uploads, _config/z.php, _config/mail.php and .htaccess are never touched,
      5. keeps every replaced file in _config/update/backup-<old version>-<time>/ and puts
         them back if a step fails,
      6. runs the database changes in _setup/migrations/<version>.php, from the old version
         to the new one,
      7. rebuilds the css and clears the caches.

    releases are made by .github/workflows/release.yml when a tag like v0.4.6 is pushed.
*/

class zUpdate {
    const REPOSITORY = "HastaLaVi2/ultimate-z";

    # Ed25519 public key of the release signatures (the private key is a GitHub secret)
    const PUBLIC_KEY = "HjkR9RVRVvedQFQeYYgajS8UabgmcLP5iYx9ZSC+fjo=";

    const VERSION_FILE = "_starters/back/preferences/_starter.php";

    private $root;
    private $work;
    private $log = array();

    public function __construct($root = null) {
        $this->root = rtrim($root ? $root : dirname(__DIR__), "/\\") . "/";
        $this->work = $this->root . "_config/update/";
    }

    public static function currentVersion($root = null) {
        $root = rtrim($root ? $root : dirname(__DIR__), "/\\") . "/";
        $src = (string) @file_get_contents($root . self::VERSION_FILE);
        return preg_match('/\$version\s*=\s*"([0-9A-Za-z._\-]+)"/', $src, $m) ? $m[1] : "0";
    }

    /*
        the latest release on GitHub.
        returns array(version, notes, zip, sig, url) or throws.
    */
    public function latest() {
        try {
            $json = $this->http("https://api.github.com/repos/" . self::REPOSITORY . "/releases/latest", array("Accept: application/vnd.github+json"));
        } catch (Exception $e) {
            if ($e->getCode() === 404) {
                throw new Exception("No release of ultimate Z is published on GitHub yet.");
            }
            throw $e;
        }
        $release = json_decode($json, true);
        if (!is_array($release) || empty($release["tag_name"])) {
            throw new Exception("No release found on GitHub.");
        }
        $version = ltrim($release["tag_name"], "vV");
        $zip = $sig = null;
        foreach (isset($release["assets"]) ? $release["assets"] : array() as $asset) {
            if ($asset["name"] === "ultimate-z-" . $version . ".zip") {
                $zip = $asset["browser_download_url"];
            }
            if ($asset["name"] === "ultimate-z-" . $version . ".zip.sig") {
                $sig = $asset["browser_download_url"];
            }
        }
        return array(
            "version" => $version,
            "notes" => isset($release["body"]) ? (string) $release["body"] : "",
            "zip" => $zip,
            "sig" => $sig,
            "url" => isset($release["html_url"]) ? $release["html_url"] : "",
        );
    }

    /*
        array("current" => "0.4.5", "latest" => "0.4.6", "available" => true, "url" => …)
    */
    public function check() {
        $current = self::currentVersion($this->root);
        $latest = $this->latest();
        return array(
            "current" => $current,
            "latest" => $latest["version"],
            "available" => version_compare($latest["version"], $current, ">"),
            "url" => $latest["url"],
            "notes" => $latest["notes"],
        );
    }

    /*
        downloads, checks and installs the latest release.
        returns array("from" => …, "to" => …, "files" => n) or throws; on failure the old files are back.
    */
    public function install() {
        @set_time_limit(600);
        foreach (array("sodium_crypto_sign_verify_detached" => "sodium", "curl_init" => "curl") as $function => $extension) {
            if (!function_exists($function)) {
                throw new Exception("The PHP extension \"" . $extension . "\" is needed for updates.");
            }
        }
        if (!class_exists("ZipArchive")) {
            throw new Exception("The PHP extension \"zip\" is needed for updates.");
        }

        $from = self::currentVersion($this->root);
        $latest = $this->latest();
        $to = $latest["version"];
        if (!version_compare($to, $from, ">")) {
            return array("from" => $from, "to" => $from, "files" => 0, "uptodate" => true);
        }
        if (!$latest["zip"] || !$latest["sig"]) {
            throw new Exception("The release " . $to . " has no signed package.");
        }

        $this->prepareWork();
        $zipFile = $this->work . "ultimate-z-" . $to . ".zip";
        $this->download($latest["zip"], $zipFile);
        $signature = trim($this->http($latest["sig"]));

        # 1. signature: the package must be signed with the project's key
        $package = file_get_contents($zipFile);
        $sig = base64_decode($signature, true);
        $key = base64_decode(self::PUBLIC_KEY, true);
        if ($sig === false || strlen($sig) !== SODIUM_CRYPTO_SIGN_BYTES || !sodium_crypto_sign_verify_detached($sig, $package, $key)) {
            @unlink($zipFile);
            throw new Exception("The signature of the package is not valid. Nothing was installed.");
        }
        unset($package);

        # 2. unpack
        $dir = $this->work . "new-" . $to . "/";
        $this->remove($dir);
        $zip = new ZipArchive();
        if ($zip->open($zipFile) !== true || !$zip->extractTo($dir)) {
            throw new Exception("The package cannot be unpacked.");
        }
        $zip->close();
        if (!is_file($dir . "__start.php")) {
            $inner = glob($dir . "*/__start.php");
            if (count($inner) !== 1) {
                throw new Exception("The package does not look like ultimate Z.");
            }
            $dir = dirname($inner[0]) . "/";
        }
        if (self::currentVersion($dir) !== $to) {
            throw new Exception("The package says it is version " . self::currentVersion($dir) . ", not " . $to . ".");
        }

        # 3. copy the core files, keeping the old ones
        $backup = $this->work . "backup-" . $from . "-" . date("Ymd-His") . "/";
        $created = array();
        $replaced = array();
        $emptied = array();
        try {
            // the applications that come with the new version, from its own manifests
            $bundled = zApps::bundledIds(rtrim($dir, "/"));
            foreach ($this->files($dir) as $relative) {
                if (!self::isCore($relative, $bundled)) {
                    continue;
                }
                $target = $this->root . $relative;
                $new = file_get_contents($dir . $relative);
                if (is_file($target)) {
                    if (file_get_contents($target) === $new) {
                        continue;
                    }
                    $this->copy($target, $backup . $relative);
                    $replaced[] = $relative;
                } else {
                    $created[] = $relative;
                }
                $this->write($target, $new);
            }

            # files the new version does not have anymore (listed in _setup/obsolete.txt)
            foreach ($this->obsolete($dir) as $relative) {
                $target = $this->root . $relative;
                if (is_file($target) && self::isCore($relative, $bundled)) {
                    // an old file that cannot be backed up or deleted (permissions) stays where it is:
                    // it does not matter to the new version and must not stop the update
                    try {
                        $this->copy($target, $backup . $relative);
                    } catch (\Throwable $skip) {
                        continue;
                    }
                    if (!@unlink($target)) {
                        continue;
                    }
                    $replaced[] = $relative;
                    $emptied[dirname($relative)] = true;
                }
            }
        } catch (\Throwable $e) {
            $this->rollback($backup, $replaced, $created);
            throw new Exception("Update stopped, the old files are back: " . $e->getMessage());
        }

        # folders the deleted files leave empty go too (rmdir only removes an empty folder)
        foreach (array_keys($emptied) as $folder) {
            while ($folder !== "." && $folder !== "" && @rmdir($this->root . $folder)) {
                $folder = dirname($folder);
            }
        }

        if (function_exists("opcache_reset")) {
            @opcache_reset();
        }

        # 4. database changes between the two versions
        $this->migrate($from, $to);

        # 5. css and caches
        if (class_exists("zStyle")) {
            zStyle::rebuild($this->root);
        }
        $this->clearCaches();
        $this->remove($this->work . "new-" . $to . "/");
        @unlink($zipFile);

        return array("from" => $from, "to" => $to, "files" => count($replaced) + count($created), "backup" => basename($backup));
    }

    /*
        which files an update may write. everything else belongs to the site.
    */
    public static function isCore($path, array $bundledApps = null) {
        $path = str_replace("\\", "/", $path);
        // applications: only the bundled ones (their app.json says "bundled": true) and the
        // guard files of _apps are updated; applications installed on the site are never touched
        if (strpos($path, "_apps/") === 0) {
            if (preg_match('#^_apps/(index\.php|\.htaccess|web\.config)$#', $path)) {
                return true;
            }
            $bundledApps = $bundledApps !== null ? $bundledApps : zApps::bundledIds(dirname(__DIR__));
            if (!preg_match('#^_apps/([a-z][a-z0-9-]{0,63})/#', $path, $m) || !in_array($m[1], $bundledApps, true)) {
                return false;
            }
        }
        if ($path === "" || strpos($path, "..") !== false || $path[0] === "/") {
            return false;
        }
        $never = array(
            '#^\.#',                                  // .htaccess, .gitignore, .github …
            '#^web\.config$#',
            '#^docker#',
            '#(^|/)cache/#',
            '#^_config/(?!(_en|_tr|zDB|z\.sample|editor\.sample|index)\.php$)#',
            '#^_templates/(?!(_main\.tpl|index\.php)$|error/)#',    // themes: every template folder (default, system, numbered …)
            '#^_holders/(?!(head|footer|favicon|validate)\.tpl$|index\.php$)#',  // holder folders
            '#^_builds/(?!index\.php$)#',             // add-ons
            '#^_scripts/ultimate-z/build/#',
            '#^_media/(?!([A-Za-z_]+\.php|error/|user/))#',
            '#^_favicon/(?![A-Za-z_]+\.php$)#',
        );
        foreach ($never as $pattern) {
            if (preg_match($pattern, $path)) {
                return false;
            }
        }
        return true;
    }

    /* ---------- database ---------- */

    /*
        runs _setup/migrations/<version>.php for every version after $from up to $to.
        a migration file returns an array of SQL statements, or a function($db).
    */
    private function migrate($from, $to) {
        $files = glob($this->root . "_setup/migrations/*.php");
        $versions = array();
        foreach ($files ? $files : array() as $file) {
            $version = basename($file, ".php");
            if (preg_match('/^[0-9]+(\.[0-9]+)*$/', $version) && version_compare($version, $from, ">") && version_compare($version, $to, "<=")) {
                $versions[$version] = $file;
            }
        }
        uksort($versions, "version_compare");
        foreach ($versions as $version => $file) {
            $migration = include $file;
            $db = zDB::get();
            if (is_callable($migration)) {
                $migration($db);
            } elseif (is_array($migration)) {
                foreach ($migration as $sql) {
                    if (!$db->execute($sql)) {
                        throw new Exception("The database change of " . $version . " failed. The files are updated; restore the database backup before trying again.");
                    }
                }
            }
        }
    }

    /* ---------- files ---------- */

    private function files($dir) {
        $list = array();
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file->isFile()) {
                $list[] = str_replace("\\", "/", substr($file->getPathname(), strlen($dir)));
            }
        }
        sort($list);
        return $list;
    }

    private function obsolete($dir) {
        $file = $dir . "_setup/obsolete.txt";
        if (!is_file($file)) {
            return array();
        }
        $list = array();
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line !== "" && $line[0] !== "#") {
                $list[] = $line;
            }
        }
        return $list;
    }

    private function rollback($backup, array $replaced, array $created) {
        foreach ($replaced as $relative) {
            if (is_file($backup . $relative)) {
                @copy($backup . $relative, $this->root . $relative);
            }
        }
        foreach ($created as $relative) {
            @unlink($this->root . $relative);
        }
    }

    private function prepareWork() {
        if (!is_dir($this->work) && !@mkdir($this->work, 0755, true)) {
            throw new Exception("Cannot create _config/update. Give the web server write permission to _config.");
        }
        @file_put_contents($this->work . ".htaccess", "Require all denied\nDeny from all\n");
        @file_put_contents($this->work . "index.php", "<?php http_response_code(404);\n");
    }

    private function copy($from, $to) {
        if (!is_dir(dirname($to)) && !@mkdir(dirname($to), 0755, true)) {
            throw new Exception("Cannot create " . dirname($to) . ".");
        }
        if (!@copy($from, $to)) {
            throw new Exception("Cannot back up " . $from . ".");
        }
    }

    private function write($target, $content) {
        if (!is_dir(dirname($target)) && !@mkdir(dirname($target), 0755, true)) {
            throw new Exception("Cannot create " . dirname($target) . ".");
        }
        $tmp = $target . ".zu-" . bin2hex(random_bytes(4));
        if (@file_put_contents($tmp, $content, LOCK_EX) === false || !@rename($tmp, $target)) {
            @unlink($tmp);
            throw new Exception("Cannot write " . $target . ".");
        }
    }

    private function remove($dir) {
        if (!is_dir($dir)) {
            return;
        }
        $items = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($items as $item) {
            $item->isDir() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }
        @rmdir($dir);
    }

    private function clearCaches() {
        foreach (array("_templates/cache", "_scripts/smarty/cache") as $folder) {
            foreach (glob($this->root . $folder . "/*") ?: array() as $file) {
                if (basename($file) === "index.php") { continue; }
                if (is_dir($file) && !is_link($file)) {
                    $this->remove($file);
                } else {
                    @unlink($file);
                }
            }
        }
    }

    /* ---------- network ---------- */

    protected function http($url, array $headers = array()) {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_USERAGENT => "ultimate-z-updater",
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        ));
        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($body === false || $status !== 200) {
            throw new Exception("GitHub cannot be reached (" . ($error ? $error : "HTTP " . $status) . ").", (int) $status);
        }
        return $body;
    }

    protected function download($url, $file) {
        $handle = @fopen($file, "wb");
        if (!$handle) {
            throw new Exception("Cannot write " . $file . ".");
        }
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_FILE => $handle,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 300,
            CURLOPT_USERAGENT => "ultimate-z-updater",
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        ));
        $ok = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        fclose($handle);
        if (!$ok || $status !== 200 || filesize($file) < 1000) {
            @unlink($file);
            throw new Exception("The package cannot be downloaded.");
        }
    }
}
