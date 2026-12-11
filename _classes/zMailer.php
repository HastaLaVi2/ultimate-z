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

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/*
    zMailer: every e-mail of the site goes out here, with the site's own settings.

    the settings are in _config/mail.php (Preferences > E-mail in the admin panel).
    that file holds the SMTP password: it is in .gitignore, never commit it.
    without an SMTP host, the server's own mail() is used.

    zMailer::send("someone@example.com", "Subject", zMailer::layout("Title", "<p>…</p>", $siteName));
*/

class zMailer {
    const DEFAULTS = array(
        "host" => "",
        "port" => 587,
        "secure" => "tls",      // tls (STARTTLS, port 587), ssl (port 465) or none
        "username" => "",
        "password" => "",
        "from_email" => "",
        "from_name" => "",
    );

    private static function file() {
        return dirname(__DIR__) . "/_config/mail.php";
    }

    public static function settings() {
        $settings = self::DEFAULTS;
        if (is_file(self::file())) {
            $saved = include self::file();
            if (is_array($saved)) {
                $settings = array_merge($settings, array_intersect_key($saved, self::DEFAULTS));
            }
        }
        return $settings;
    }

    /*
        saves the settings sent from the admin panel.
        an empty password keeps the saved one, so the form never has to show it.
    */
    public static function save(array $data) {
        $current = self::settings();
        $settings = array();
        foreach (self::DEFAULTS as $key => $default) {
            $value = isset($data[$key]) ? trim((string) $data[$key]) : $current[$key];
            $settings[$key] = $value;
        }
        if ($settings["password"] === "") {
            $settings["password"] = $current["password"];
        }
        $settings["port"] = (int) $settings["port"] ?: 587;
        if (!in_array($settings["secure"], array("tls", "ssl", "none"), true)) {
            $settings["secure"] = "tls";
        }
        if ($settings["from_email"] !== "" && !filter_var($settings["from_email"], FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $content = "<?php\n// e-mail settings, written by Preferences > E-mail. holds the SMTP password: never commit this file.\n"
            . "if (count(get_included_files()) == 1) { exit; }\n"
            . "return " . var_export($settings, true) . ";\n";
        $tmp = self::file() . "." . getmypid() . ".tmp";
        if (@file_put_contents($tmp, $content, LOCK_EX) === false || !@rename($tmp, self::file())) {
            @unlink($tmp);
            return false;
        }
        @chmod(self::file(), 0640);
        if (function_exists("opcache_invalidate")) {
            @opcache_invalidate(self::file(), true);
        }
        return true;
    }

    /*
        sends one e-mail. returns true, or the error message.
    */
    public static function send($to, $subject, $html, $text = null, $siteName = null) {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return "Invalid e-mail address.";
        }
        $root = dirname(__DIR__);
        if (!class_exists("PHPMailer\\PHPMailer\\PHPMailer")) {
            require_once $root . "/_scripts/phpmailer/src/Exception.php";
            require_once $root . "/_scripts/phpmailer/src/PHPMailer.php";
            require_once $root . "/_scripts/phpmailer/src/SMTP.php";
        }

        $settings = self::settings();
        $host = isset($_SERVER["HTTP_HOST"]) ? preg_replace('/:\d+$/', "", $_SERVER["HTTP_HOST"]) : "localhost";
        $fromEmail = $settings["from_email"] !== "" ? $settings["from_email"] : "no-reply@" . preg_replace('/^www\./', "", $host);
        if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            // "localhost" or an ip address is not a valid sender domain
            $fromEmail = "no-reply@" . preg_replace('/[^a-z0-9-]/i', "-", $host) . ".test";
        }
        $fromName = $settings["from_name"] !== "" ? $settings["from_name"] : ($siteName ? $siteName : "ultimate Z");

        $mail = new PHPMailer(true);
        try {
            $mail->CharSet = "UTF-8";
            if ($settings["host"] !== "") {
                $mail->isSMTP();
                $mail->Host = $settings["host"];
                $mail->Port = (int) $settings["port"];
                $mail->SMTPAuth = $settings["username"] !== "";
                $mail->Username = $settings["username"];
                $mail->Password = $settings["password"];
                if ($settings["secure"] === "ssl") {
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                } elseif ($settings["secure"] === "tls") {
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                } else {
                    $mail->SMTPSecure = "";
                    $mail->SMTPAutoTLS = false;
                }
                $mail->Timeout = 15;
            } else {
                $mail->isMail();
            }
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $html;
            $mail->AltBody = $text !== null ? $text : self::text($html);
            $mail->send();
            return true;
        } catch (PHPMailerException $e) {
            return $mail->ErrorInfo ? $mail->ErrorInfo : $e->getMessage();
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }

    # plain text version of the html: links stay readable as "label: url"
    public static function text($html) {
        $html = preg_replace('#<head.*?</head>#is', "", $html);
        $html = preg_replace_callback('#<a\s[^>]*href="([^"]+)"[^>]*>(.*?)</a>#is', function ($m) {
            return strip_tags($m[2]) . ": " . html_entity_decode($m[1], ENT_QUOTES, "UTF-8");
        }, $html);
        $html = preg_replace('#<br\s*/?>|</p>|</div>#i', "\n", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES, "UTF-8");
        return trim(preg_replace("/\n\s*\n+/", "\n\n", $text));
    }

    /*
        the html of every e-mail: inline styles only, because mail programs do not load css files.
        $body is html; escape what comes from users before passing it.
    */
    public static function layout($title, $body, $siteName, $logoUrl = null, $lang = "en") {
        $e = function ($text) { return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8"); };
        $brand = $logoUrl
            ? '<img src="' . $e($logoUrl) . '" alt="' . $e($siteName) . '" style="height:50px">'
            : '<div style="font-size:26px;font-weight:800;color:#25396f">' . $e($siteName) . '</div>';
        return '<!DOCTYPE html><html lang="' . $e($lang) . '"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="color-scheme" content="only light">'
            . '<title>' . $e($title) . '</title></head>'
            . '<body style="margin:0;padding:0;background:#f2f7ff;font-family:Nunito,Segoe UI,Helvetica,Arial,sans-serif;color:#555;font-size:16px;line-height:1.5">'
            . '<div style="max-width:560px;margin:0 auto;padding:30px 20px">'
            . '<div style="margin-bottom:24px">' . $brand . '</div>'
            . '<div style="background:#ffffff;border-radius:16px;padding:24px">'
            . '<div style="font-weight:800;font-size:18px;color:#25396f;margin-bottom:14px">' . $e($title) . '</div>'
            . $body
            . '</div>'
            . '<div style="font-size:12px;color:#7c8db5;padding-top:20px;text-align:center">&copy; ' . date("Y") . ' ' . $e($siteName) . '</div>'
            . '</div></body></html>';
    }

    # a button link for layout()
    public static function button($url, $label) {
        return '<a href="' . htmlspecialchars($url, ENT_QUOTES, "UTF-8") . '" target="_blank" '
            . 'style="display:inline-block;background:#435ebe;color:#ffffff;text-decoration:none;font-weight:700;padding:10px 18px;border-radius:6px">'
            . htmlspecialchars($label, ENT_QUOTES, "UTF-8") . '</a>';
    }
}
