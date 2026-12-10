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
    site icon (admin > design > favicon) with realfavicongenerator.net.

    the settings come from the browser, so every value is checked before it is written
    into a template or sent to the API.
*/

class zFavicon {
    const API = "https://realfavicongenerator.net/api/favicon";

    public static $defaults = array(
        "desktopType" => "same", "desktopDiffer_bg" => "#ffffff", "desktopDiffer_rad" => "0", "desktopDiffer_size" => "100",
        "iosType" => "same", "iosDiffer_bg" => "#ffffff", "iosDiffer_size" => "100",
        "androidType" => "same", "androidDiffer_bg" => "#ffffff", "androidDiffer_size" => "100",
        "winType" => "same", "winDiffer_bg" => "#2d89ef", "macDiffer_bg" => "#2d89ef",
    );

    private static $types = array(
        "desktopType" => array("same", "differ"),
        "iosType" => array("same", "differ"),
        "androidType" => array("same", "differ", "shadow"),
        "winType" => array("same", "white"),
    );

    public static function root() {
        return dirname(__DIR__);
    }

    public static function dir() {
        return self::root() . "/_favicon";
    }

    // the admin page template that keeps the settings in {assign var=... value="..."} lines
    public static function settingsTemplate() {
        return self::root() . "/_admin/layouts/design/favicon/_template.tpl";
    }

    // only known keys; colors "#rgb"/"#rrggbb", sizes 0-100, types from their list
    public static function clean(array $data) {
        $clean = self::$defaults;
        foreach (self::$defaults as $key => $default) {
            if (!isset($data[$key])) {
                continue;
            }
            $value = trim((string) $data[$key]);
            if (isset(self::$types[$key])) {
                $clean[$key] = in_array($value, self::$types[$key], true) ? $value : $default;
            } elseif (substr($key, -3) === "_bg") {
                $clean[$key] = preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value) ? strtolower($value) : $default;
            } else {
                $clean[$key] = (string) max(0, min(100, (int) $value));
            }
        }
        return $clean;
    }

    public static function saveSettings(array $settings) {
        $file = self::settingsTemplate();
        $contents = (string) file_get_contents($file);
        foreach (self::clean($settings) as $key => $value) {
            $contents = preg_replace('/\{assign var=' . preg_quote($key, "/") . ' value="[^"]*"\}/',
                '{assign var=' . $key . ' value="' . $value . '"}', $contents);
        }
        return file_put_contents($file, $contents) !== false;
    }

    // asks realfavicongenerator.net for the icons and unpacks them into _favicon/
    public static function generate(array $settings, $siteName, $siteUrl) {
        $s = self::clean($settings);
        $key = defined("FAVICON_API_KEY") ? (string) FAVICON_API_KEY : "";
        if ($key === "") {
            throw new Exception("FAVICON_API_KEY is not set in _config/z.php.");
        }
        $master = self::dir() . "/favicon.png";
        if (!is_file($master)) {
            throw new Exception("Upload an image first.");
        }

        // the image is sent inside the request: it works even when the site is not reachable from outside
        $picture = array("type" => "inline", "content" => base64_encode(file_get_contents($master)));
        $margin = function ($size) { return ((100 - (int) $size) / 2) . "%"; };
        $name = (string) $siteName;

        $request = array("favicon_generation" => array(
            "api_key" => $key,
            "master_picture" => $picture,
            "files_location" => array("type" => "path", "path" => "/_favicon"),
            "favicon_design" => array(
                "desktop_browser" => (object) array(),
                "ios" => array(
                    "picture_aspect" => $s["iosType"] === "differ" ? "background_and_margin" : "no_change",
                    "margin" => $margin($s["iosDiffer_size"]),
                    "background_color" => $s["iosDiffer_bg"],
                    "app_name" => $name,
                    "assets" => array("ios6_and_prior_icons" => true, "ios7_and_later_icons" => true,
                        "precomposed_icons" => true, "declare_only_default_icon" => true),
                ),
                "windows" => array(
                    "picture_aspect" => $s["winType"] === "white" ? "white_silhouette" : "no_change",
                    "background_color" => $s["winDiffer_bg"],
                    "assets" => array("windows_80_ie_10_tile" => true, "windows_10_ie_11_edge_tiles" =>
                        array("small" => true, "medium" => true, "big" => true, "rectangle" => true)),
                    "app_name" => $name,
                ),
                "android_chrome" => array(
                    "picture_aspect" => $s["androidType"] === "differ" ? "background_and_margin" : ($s["androidType"] === "shadow" ? "shadow" : "no_change"),
                    "margin" => $margin($s["androidDiffer_size"]),
                    "background_color" => $s["androidDiffer_bg"],
                    "manifest" => array("name" => $name, "display" => "standalone", "orientation" => "portrait",
                        "start_url" => "/", "theme_color" => $s["androidDiffer_bg"]),
                    "assets" => array("legacy_icon" => true, "low_resolution_icons" => false),
                    "theme_color" => $s["androidDiffer_bg"],
                ),
                "safari_pinned_tab" => array("picture_aspect" => "black_and_white", "threshold" => 60, "theme_color" => $s["macDiffer_bg"]),
            ),
            "settings" => array("compression" => "3", "scaling_algorithm" => "Mitchell", "error_on_image_too_small" => false,
                "readme_file" => false, "html_code_file" => false, "use_path_as_is" => false),
            "versioning" => false,
        ));

        $json = json_encode($request, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $curl = curl_init(self::API);
        curl_setopt_array($curl, array(
            CURLOPT_POST => true, CURLOPT_POSTFIELDS => $json, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 90, CURLOPT_HTTPHEADER => array("Content-Type: application/json"),
        ));
        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($response === false) {
            throw new Exception("realfavicongenerator.net could not be reached: " . $curlError);
        }
        $result = json_decode($response, true);
        $package = isset($result["favicon_generation_result"]["favicon"]["package_url"]) ? $result["favicon_generation_result"]["favicon"]["package_url"] : "";
        if ($status !== 200 || !$package || stripos($package, "https://realfavicongenerator.net/") !== 0) {
            $message = isset($result["favicon_generation_result"]["result"]["error_message"])
                ? $result["favicon_generation_result"]["result"]["error_message"] : trim(strip_tags((string) $response));
            throw new Exception("realfavicongenerator.net: " . ($message !== "" ? mb_substr($message, 0, 300) : "HTTP " . $status));
        }

        // download and unpack: only icon files, never scripts
        $zipFile = tempnam(sys_get_temp_dir(), "zfav");
        $curl = curl_init($package);
        curl_setopt_array($curl, array(CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 90, CURLOPT_FOLLOWLOCATION => true));
        $zipData = curl_exec($curl);
        curl_close($curl);
        if ($zipData === false || file_put_contents($zipFile, $zipData) === false) {
            throw new Exception("The icon package could not be downloaded.");
        }

        $zip = new ZipArchive();
        if ($zip->open($zipFile) !== true) {
            @unlink($zipFile);
            throw new Exception("The icon package could not be opened.");
        }
        $count = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = basename((string) $zip->getNameIndex($i));
            if (preg_match('/^[A-Za-z0-9._-]+\.(png|ico|svg|xml|webmanifest|json)$/', $entry)) {
                file_put_contents(self::dir() . "/" . $entry, $zip->getFromIndex($i));
                $count++;
            }
        }
        $zip->close();
        @unlink($zipFile);
        if (!$count) {
            throw new Exception("The icon package was empty.");
        }

        self::writeExtras($s, $name);
        return $count;
    }

    // browserconfig.xml, site.webmanifest and the colors in _holders/favicon.tpl
    public static function writeExtras(array $settings, $siteName) {
        $s = self::clean($settings);
        $dir = self::dir();
        $themeColor = $s["androidType"] === "differ" ? $s["androidDiffer_bg"] : $s["macDiffer_bg"];

        $tiles = "";
        foreach (glob($dir . "/mstile-*.png") ?: array() as $file) {
            $file = basename($file);
            $size = str_replace(array("mstile-", ".png"), "", $file);
            if ($size === "144x144") {
                continue;
            }
            $tag = ($size === "310x150" ? "wide" : "square") . $size . "logo";
            $tiles .= "            <" . $tag . " src=\"/_favicon/" . $file . "\"/>\n";
        }
        file_put_contents($dir . "/browserconfig.xml", "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n<browserconfig>\n    <msapplication>\n        <tile>\n"
            . $tiles . "            <TileColor>" . $s["winDiffer_bg"] . "</TileColor>\n        </tile>\n    </msapplication>\n</browserconfig>\n");

        $icons = array();
        foreach (glob($dir . "/android-chrome-*.png") ?: array() as $file) {
            $file = basename($file);
            $icons[] = array("src" => "/_favicon/" . $file, "sizes" => str_replace(array("android-chrome-", ".png"), "", $file), "type" => "image/png");
        }
        file_put_contents($dir . "/site.webmanifest", json_encode(array(
            "name" => (string) $siteName, "short_name" => (string) $siteName, "icons" => $icons,
            "theme_color" => $themeColor, "background_color" => $themeColor, "display" => "standalone",
        ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        $holder = self::root() . "/_holders/favicon.tpl";
        $head = (string) file_get_contents($holder);
        $head = preg_replace('/safari-pinned-tab\.svg" color="[^"]*">/', 'safari-pinned-tab.svg" color="' . $s["macDiffer_bg"] . '">', $head);
        $head = preg_replace('/<meta name="msapplication-TileColor" content="[^"]*">/', '<meta name="msapplication-TileColor" content="' . $s["winDiffer_bg"] . '">', $head);
        $head = preg_replace('/<meta name="theme-color" content="[^"]*">/', '<meta name="theme-color" content="' . $themeColor . '">', $head);
        file_put_contents($holder, $head);
    }
}
