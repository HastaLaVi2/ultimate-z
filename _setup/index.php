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
    ULTIMATE Z SETUP WIZARD

    Stand-alone page (no Smarty, no zDB): it has to work before there is a database.
    __start.php sends every request here while "SETUP" in _config/z.php is false.

    1. database   : connection details (the database can be created), written to _config/z.php
    2. site       : site name, administrator, optional code editor password
                    -> every table and default row (_setup/schema.php), the "z" row, the administrator,
                       runtime folders, and "SETUP" true in _config/z.php
    3. done       : link to the admin panel

    Once "SETUP" is true this page does nothing anymore.
*/

define("ZSETUP", true);
define("ZS_ROOT", dirname(__DIR__));
define("ZS_CONFIG", ZS_ROOT . "/_config/z.php");

header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-Robots-Tag: noindex, nofollow");
header("Referrer-Policy: no-referrer");
header("Cache-Control: no-store");

// the configuration file comes from the sample on a new installation
if (!is_file(ZS_CONFIG) && is_file(ZS_ROOT . "/_config/z.sample.php")) {
    @copy(ZS_ROOT . "/_config/z.sample.php", ZS_CONFIG);
}
if (is_file(ZS_CONFIG)) {
    include_once ZS_CONFIG;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------- texts ---------- */

$zsTexts = array(
    "tr" => array(
        "Setup" => "Kurulum",
        "Choose the language of the setup and of your admin panel." => "Kurulumun ve yönetim panelinin dilini seçin.",
        "Database" => "Veritabanı",
        "Site" => "Site",
        "Done" => "Bitti",
        "Enter the details of your MySQL / MariaDB database." => "MySQL / MariaDB veritabanı bilgilerinizi girin.",
        "Host" => "Sunucu",
        "Database user" => "Veritabanı kullanıcısı",
        "Password" => "Şifre",
        "Database name" => "Veritabanı adı",
        "Create the database if it does not exist" => "Veritabanı yoksa oluştur",
        "Connect" => "Bağlan",
        "Connected to the database:" => "Veritabanına bağlanıldı:",
        "Change" => "Değiştir",
        "Create your site and your administrator account." => "Sitenizi ve yönetici hesabınızı oluşturun.",
        "Site name" => "Site adı",
        "Administrator" => "Yönetici",
        "Name" => "Ad",
        "Surname" => "Soyad",
        "Email" => "E-posta",
        "Confirm password" => "Şifre tekrar",
        "You log in to the admin panel with your name, surname and password." => "Yönetim paneline adınız, soyadınız ve şifrenizle giriş yaparsınız.",
        "Code editor password (optional)" => "Kod editörü şifresi (isteğe bağlı)",
        "Administrators logged in to the admin panel open the code editor without a password. This password is for when the site is broken." => "Yönetim paneline giriş yapmış yöneticiler kod editörünü şifresiz açar. Bu şifre site bozulduğunda içindir.",
        "These tables already exist in the database and will be deleted:" => "Bu tablolar veritabanında zaten var ve silinecek:",
        "Delete the existing tables and install" => "Mevcut tabloları sil ve kur",
        "Install" => "Kur",
        "ultimate Z is installed." => "ultimate Z kuruldu.",
        "Every page of the admin panel, the default holders, languages, ranks, currencies and payment methods are ready." => "Yönetim panelinin tüm sayfaları, varsayılan tutucular, diller, yetkiler, para birimleri ve ödeme yöntemleri hazır.",
        "Go to the admin panel" => "Yönetim paneline git",
        "ultimate Z is already installed." => "ultimate Z zaten kurulu.",
        "Thanks for choosing" => "Tercih ettiğiniz için teşekkürler",
        "The form has expired, please try again." => "Formun süresi doldu, lütfen tekrar deneyin.",
        "Fill in every field." => "Tüm alanları doldurun.",
        "The database name may only contain letters, numbers, \"_\", \"-\" and \"\$\"." => "Veritabanı adı yalnızca harf, rakam, \"_\", \"-\" ve \"\$\" içerebilir.",
        "Line breaks are not allowed." => "Satır sonu kullanılamaz.",
        "Cannot connect to the database server:" => "Veritabanı sunucusuna bağlanılamadı:",
        "The database could not be created:" => "Veritabanı oluşturulamadı:",
        "The database does not exist:" => "Veritabanı yok:",
        "_config/z.php cannot be written. Give the web server write permission to the _config folder, or create the file with this content:" => "_config/z.php yazılamıyor. Web sunucusuna _config klasörü için yazma izni verin ya da dosyayı bu içerikle oluşturun:",
        "Enter a valid email address." => "Geçerli bir e-posta adresi girin.",
        "The password must be at least 8 characters." => "Şifre en az 8 karakter olmalı.",
        "Passwords do not match." => "Şifreler eşleşmiyor.",
        "The code editor password must be at least 12 characters." => "Kod editörü şifresi en az 12 karakter olmalı.",
        "Confirm that the existing tables will be deleted." => "Mevcut tabloların silineceğini onaylayın.",
        "Installation failed:" => "Kurulum başarısız:",
        "Generate" => "Oluştur"
    )
);

$zsLang = "en";
if (isset($_GET["lang"]) && in_array($_GET["lang"], array("en", "tr"), true)) {
    $zsLang = $_SESSION["zs_lang"] = $_GET["lang"];
} elseif (isset($_SESSION["zs_lang"]) && in_array($_SESSION["zs_lang"], array("en", "tr"), true)) {
    $zsLang = $_SESSION["zs_lang"];
} elseif (isset($_SERVER["HTTP_ACCEPT_LANGUAGE"]) && strtolower(substr($_SERVER["HTTP_ACCEPT_LANGUAGE"], 0, 2)) === "tr") {
    $zsLang = "tr";
}

function t($text) {
    global $zsTexts, $zsLang;
    return isset($zsTexts[$zsLang][$text]) ? $zsTexts[$zsLang][$text] : $text;
}

function h($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

/* ---------- helpers ---------- */

function zs_token() {
    if (empty($_SESSION["zs_token"])) {
        $_SESSION["zs_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["zs_token"];
}

function zs_random($length) {
    $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $result = "";
    for ($i = 0; $i < $length; $i++) {
        $result .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $result;
}

function zs_post($name) {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? $_POST[$name] : "";
}

function zs_connect($host, $user, $pass, $db = null) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @mysqli_init();
    if (!$conn || !@mysqli_real_connect($conn, $host, $user, $pass, $db)) {
        return array(null, mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");
    // the queries of ultimate Z expect a non-strict SQL mode
    mysqli_query($conn, "SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
    return array($conn, "");
}

// new contents of _config/z.php: only the given constants change, everything else in the file stays
function zs_config(array $values) {
    $contents = is_file(ZS_CONFIG) ? file_get_contents(ZS_CONFIG) : "";
    if (strpos($contents, "<?php") === false) {
        $contents = "<?php\n";
    }
    foreach ($values as $name => $value) {
        $line = "define(\"" . $name . "\", " . var_export($value, true) . ");";
        $pattern = "/^define\(\s*[\"']" . $name . "[\"']\s*,.*\);/m";
        if (preg_match($pattern, $contents)) {
            $contents = preg_replace_callback($pattern, function () use ($line) { return $line; }, $contents, 1);
        } else {
            $contents = rtrim($contents) . "\n" . $line . "\n";
        }
    }
    return $contents;
}

function zs_write_config(array $values) {
    $contents = zs_config($values);
    $tmp = ZS_CONFIG . ".tmp";
    if (@file_put_contents($tmp, $contents) !== false && @rename($tmp, ZS_CONFIG)) {
        if (function_exists("opcache_invalidate")) {
            @opcache_invalidate(ZS_CONFIG, true);
        }
        return null;
    }
    @unlink($tmp);
    return $contents;
}

function zs_redirect() {
    header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
    exit;
}

/* ---------- state ---------- */

$installed = defined("SETUP") && SETUP;
$error = "";
$manualConfig = "";
$existing = array();

$dbReady = false;
if (!$installed && defined("CONNECTION") && CONNECTION && defined("HOST") && empty($_SESSION["zs_change_db"])) {
    list($conn, $connError) = zs_connect(HOST, USER, PASS, DABASE);
    if ($conn) {
        $dbReady = true;
        $schema = include __DIR__ . "/schema.php";
        // table names are lower case on Windows and macOS servers (lower_case_table_names)
        $ours = array_map("strtolower", $schema["tables"]);
        $result = mysqli_query($conn, "SHOW TABLES");
        while ($result && ($row = mysqli_fetch_row($result))) {
            if (in_array(strtolower($row[0]), $ours, true)) {
                $existing[] = $row[0];
            }
        }
    }
}

/* ---------- actions ---------- */

if (!$installed && $_SERVER["REQUEST_METHOD"] === "POST") {
    $action = zs_post("action");

    if (!hash_equals(zs_token(), zs_post("token"))) {
        $error = t("The form has expired, please try again.");
    } elseif ($action === "change_db") {
        $_SESSION["zs_change_db"] = true;
        zs_redirect();
    } elseif ($action === "db") {
        $host = trim(zs_post("host"));
        $user = trim(zs_post("user"));
        $pass = zs_post("pass");
        $name = trim(zs_post("name"));

        if ($host === "" || $user === "" || $name === "") {
            $error = t("Fill in every field.");
        } elseif (!preg_match('/^[A-Za-z0-9_$-]{1,64}$/', $name)) {
            $error = t("The database name may only contain letters, numbers, \"_\", \"-\" and \"\$\".");
        } elseif (preg_match('/[\r\n\0]/', $host . $user . $pass)) {
            $error = t("Line breaks are not allowed.");
        } else {
            list($conn, $connError) = zs_connect($host, $user, $pass);
            if (!$conn) {
                $error = t("Cannot connect to the database server:") . " " . $connError;
            } else {
                if (zs_post("create") === "1") {
                    if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `" . $name . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
                        $error = t("The database could not be created:") . " " . mysqli_error($conn);
                    }
                }
                if (!$error && !mysqli_select_db($conn, $name)) {
                    $error = t("The database does not exist:") . " " . $name;
                }
                if (!$error) {
                    $manualConfig = zs_write_config(array(
                        "HOST" => $host, "USER" => $user, "PASS" => $pass, "DABASE" => $name,
                        "CONNECTION" => true, "SETUP" => false
                    ));
                    if ($manualConfig === null) {
                        unset($_SESSION["zs_change_db"]);
                        zs_redirect();
                    }
                    $error = t("_config/z.php cannot be written. Give the web server write permission to the _config folder, or create the file with this content:");
                }
            }
        }
    } elseif ($action === "install" && $dbReady) {
        $site = trim(zs_post("site_name"));
        $first = trim(zs_post("first_name"));
        $last = trim(zs_post("last_name"));
        $email = trim(zs_post("email"));
        $password = zs_post("password");
        $editor = zs_post("editor_password");

        if ($site === "" || $first === "" || $last === "" || $email === "" || $password === "") {
            $error = t("Fill in every field.");
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = t("Enter a valid email address.");
        } elseif (strlen($password) < 8) {
            $error = t("The password must be at least 8 characters.");
        } elseif ($password !== zs_post("password_again")) {
            $error = t("Passwords do not match.");
        } elseif ($editor !== "" && strlen($editor) < 12) {
            $error = t("The code editor password must be at least 12 characters.");
        } elseif (!empty($existing) && zs_post("overwrite") !== "1") {
            $error = t("Confirm that the existing tables will be deleted.");
        } else {
            $failed = "";
            foreach ($schema["sql"] as $statement) {
                if (!mysqli_query($conn, $statement)) {
                    $failed = mysqli_error($conn) . " (" . substr(preg_replace('/\s+/', " ", $statement), 0, 80) . "…)";
                    break;
                }
            }

            if (!$failed) {
                $timeCurrency = json_encode(array(
                    "date_format_js" => "dd.mm.yyyy", "date_format_php" => "d.m.Y",
                    "currency_decimals" => "2", "currency_decimal_point" => ",", "currency_thousands_separator" => "."
                ));
                $eCommerce = json_encode(array(
                    "type" => "product", "national_id" => "0", "pagination_type" => "scroll", "maximum_products" => "12"
                ));
                $cookieKey = zs_random(20);
                $hiddenKey = zs_random(40);
                $stmt = mysqli_prepare($conn, "INSERT INTO `z` (`id_z`, `name`, `cookie_key`, `status`, `error`, `hidden_key`, `time_currency`, `e_commerce`, `e_commerce_settings`, `main_template`, `login_type`) VALUES (1, ?, ?, 'enabled', 'enabled', ?, ?, '', ?, 1, 'namesurname')");
                if (!$stmt || !mysqli_stmt_bind_param($stmt, "sssss", $site, $cookieKey, $hiddenKey, $timeCurrency, $eCommerce) || !mysqli_stmt_execute($stmt)) {
                    $failed = mysqli_error($conn);
                }
            }

            if (!$failed) {
                // the admin panel compares md5 hashes (zUserTools::zUserLogin)
                $username = $first . " " . $last;
                $hash = md5($password);
                $langId = $zsLang === "tr" ? 2 : 1;
                $ip = isset($_SERVER["REMOTE_ADDR"]) ? $_SERVER["REMOTE_ADDR"] : "";
                $stmt = mysqli_prepare($conn, "INSERT INTO `zUsers` (`username`, `name`, `surname`, `national_id`, `email`, `password`, `id_rank`, `id_picture`, `id_lang`, `favorites`, `register_date`, `ip_user`, `token`) VALUES (?, ?, ?, 0, ?, ?, 1, 1, ?, '', CURRENT_TIMESTAMP, ?, '')");
                if (!$stmt || !mysqli_stmt_bind_param($stmt, "sssssis", $username, $first, $last, $email, $hash, $langId, $ip) || !mysqli_stmt_execute($stmt)) {
                    $failed = mysqli_error($conn);
                }
            }

            if ($failed) {
                $error = t("Installation failed:") . " " . $failed;
            } else {
                // folders that are not in the repository (empty or cache folders)
                foreach (array("_media/cache", "_media/hidden_drive", "_media/uploads", "_media/user", "_templates/cache", "_scripts/smarty/cache") as $folder) {
                    if (!is_dir(ZS_ROOT . "/" . $folder)) {
                        @mkdir(ZS_ROOT . "/" . $folder, 0755, true);
                    }
                }

                if ($editor !== "") {
                    @file_put_contents(ZS_ROOT . "/_config/editor.php", "<?php\ndefine(\"EDITOR_PASSWORD_HASH\", " . var_export(password_hash($editor, PASSWORD_DEFAULT), true) . ");\n");
                }

                $manualConfig = zs_write_config(array("SETUP" => true));
                if ($manualConfig === null) {
                    $_SESSION["zs_done"] = true;
                    unset($_SESSION["zs_token"]);
                    zs_redirect();
                }
                $error = t("_config/z.php cannot be written. Give the web server write permission to the _config folder, or create the file with this content:");
            }
        }
    }
}

if ($installed) {
    $step = !empty($_SESSION["zs_done"]) ? "done" : "installed";
    unset($_SESSION["zs_done"]);
} else {
    $step = $dbReady ? "site" : "db";
}
if ($step === "installed") {
    http_response_code(404);
}

$admin = "../_admin/";
$steps = array("db" => t("Database"), "site" => t("Site"), "done" => t("Done"));
?>
<!DOCTYPE html>
<html lang="<?= h($zsLang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= h(t("Setup")) ?> · ultimate Z</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../_scripts/ultimate-z/z.min.css">
<style>
/* colors, radii and form styles come from the admin panel (z.css variables, zButton / zInput) */
* { box-sizing: border-box; }
html, body { margin: 0; min-height: 100%; font-family: var(--textFamily, "Nunito", system-ui, sans-serif); font-size: 15px; line-height: 1.45; color: var(--gray4, #555); background: var(--color7, #f2f7ff); }
h1, h2 { font-family: var(--headFamily, inherit); color: var(--color4, #25396f); font-weight: 800; }
a { color: var(--color5, #435ebe); }
.card { max-width: 520px; margin: 8vh auto; background: #fff; border-radius: var(--radiusBig, 20px); padding: 36px; }
.brand { font-weight: 800; color: var(--color5, #435ebe); letter-spacing: .5px; margin-bottom: 18px; }
h1 { font-size: 26px; margin: 0 0 6px; }
h2 { font-size: 17px; margin: 22px 0 10px; }
p { color: var(--color6, #7c8db5); margin: 0 0 16px; }
.steps { display: flex; gap: 6px; margin: 0 0 24px; }
.steps div { flex: 1; height: 6px; border-radius: var(--radiusSmall, 4px); background: var(--color7, #f2f7ff); }
.steps div.on { background: var(--color5, #435ebe); }
label.field { display: block; font-weight: 700; color: var(--color4, #25396f); margin: 0 0 4px; font-size: 14px; }
input.zInput { margin: 0 0 14px; border-width: 1px; border-radius: var(--radiusSmall, 4px); font: inherit; }
.row { display: flex; gap: 10px; }
.row > div { flex: 1; min-width: 0; }
.check { margin: 0 0 18px; color: var(--color4, #25396f); }
.tables { font-weight: 400; font-size: 13px; margin-top: 6px; }
.hint { font-size: 13px; margin: -8px 0 14px; }
.zButton { margin: 6px 0 0; font-family: inherit; font-size: 15px; font-weight: 700; line-height: 1.2; }
a.zButton { text-decoration: none; display: inline-block; }
.wide { width: 100%; }
.err { background: #fdecea; color: var(--alertColor, #f3616d); padding: 12px; border-radius: var(--radiusMiddle, 10px); margin-bottom: 16px; font-weight: 700; word-break: break-word; }
.box { background: var(--color7, #f2f7ff); padding: 12px 14px; border-radius: var(--radiusMiddle, 10px); margin-bottom: 16px; }
.box code, pre { font-family: ui-monospace, Consolas, monospace; font-size: 12px; }
pre { white-space: pre-wrap; word-break: break-all; background: var(--color7, #f2f7ff); padding: 12px; border-radius: var(--radiusMiddle, 10px); }
.inline { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
.inline .zButton { margin: 0; }
.langs { float: right; font-size: 13px; }
.langs a { text-decoration: none; margin-left: 8px; }
.langs a.on { font-weight: 800; }
.thanks { text-align: center; margin: 28px 0 0; font-size: 14px; }
</style>
</head>
<body>
<div class="card">
    <div class="langs">
        <a href="?lang=en" class="<?= $zsLang === "en" ? "on" : "" ?>">English</a>
        <a href="?lang=tr" class="<?= $zsLang === "tr" ? "on" : "" ?>">Türkçe</a>
    </div>
    <div class="brand">ultimate Z</div>

<?php if ($step === "installed"): ?>
    <h1><?= h(t("ultimate Z is already installed.")) ?></h1>
    <a class="zButton primary sweet" href="<?= h($admin) ?>"><?= h(t("Go to the admin panel")) ?></a>
<?php else: ?>
    <h1><?= h(t("Setup")) ?></h1>
    <div class="steps">
        <?php $reached = true; foreach ($steps as $key => $label): ?>
            <div class="<?= $reached ? "on" : "" ?>" title="<?= h($label) ?>"></div>
            <?php if ($key === $step) { $reached = false; } ?>
        <?php endforeach; ?>
    </div>

    <?php if ($error): ?><div class="err"><?= h($error) ?></div><?php endif; ?>
    <?php if ($manualConfig): ?><pre><?= h($manualConfig) ?></pre><?php endif; ?>

    <?php if ($step === "db"): ?>
        <p><?= h(t("Enter the details of your MySQL / MariaDB database.")) ?></p>
        <form method="post" autocomplete="off">
            <input type="hidden" name="action" value="db">
            <input type="hidden" name="token" value="<?= h(zs_token()) ?>">
            <label class="field" for="host"><?= h(t("Host")) ?></label>
            <input class="zInput" type="text" id="host" name="host" value="<?= h(zs_post("host") ?: "localhost") ?>" required>
            <label class="field" for="user"><?= h(t("Database user")) ?></label>
            <input class="zInput" type="text" id="user" name="user" value="<?= h(zs_post("user")) ?>" required>
            <label class="field" for="pass"><?= h(t("Password")) ?></label>
            <input class="zInput" id="pass" name="pass" type="password">
            <label class="field" for="name"><?= h(t("Database name")) ?></label>
            <input class="zInput" type="text" id="name" name="name" value="<?= h(zs_post("name")) ?>" required>
            <div class="check"><input type="checkbox" class="zCheckbox" id="create" name="create" value="1"<?= zs_post("create") === "1" ? " checked" : "" ?>><label for="create"><?= h(t("Create the database if it does not exist")) ?></label></div>
            <button class="zButton primary sweet wide" type="submit"><?= h(t("Connect")) ?></button>
        </form>

    <?php elseif ($step === "site"): ?>
        <div class="box inline">
            <span><?= h(t("Connected to the database:")) ?> <code><?= h(DABASE) ?></code></span>
            <form method="post">
                <input type="hidden" name="action" value="change_db">
                <input type="hidden" name="token" value="<?= h(zs_token()) ?>">
                <button class="zButton secondary sweet" type="submit"><?= h(t("Change")) ?></button>
            </form>
        </div>
        <p><?= h(t("Create your site and your administrator account.")) ?></p>
        <form method="post" autocomplete="off">
            <input type="hidden" name="action" value="install">
            <input type="hidden" name="token" value="<?= h(zs_token()) ?>">
            <label class="field" for="site_name"><?= h(t("Site name")) ?></label>
            <input class="zInput" type="text" id="site_name" name="site_name" value="<?= h(zs_post("site_name")) ?>" required>

            <h2><?= h(t("Administrator")) ?></h2>
            <div class="row">
                <div>
                    <label class="field" for="first_name"><?= h(t("Name")) ?></label>
                    <input class="zInput" type="text" id="first_name" name="first_name" value="<?= h(zs_post("first_name")) ?>" required>
                </div>
                <div>
                    <label class="field" for="last_name"><?= h(t("Surname")) ?></label>
                    <input class="zInput" type="text" id="last_name" name="last_name" value="<?= h(zs_post("last_name")) ?>" required>
                </div>
            </div>
            <label class="field" for="email"><?= h(t("Email")) ?></label>
            <input class="zInput" id="email" name="email" type="email" value="<?= h(zs_post("email")) ?>" required>
            <div class="row">
                <div>
                    <label class="field" for="password"><?= h(t("Password")) ?></label>
                    <input class="zInput" id="password" name="password" type="password" minlength="8" required>
                </div>
                <div>
                    <label class="field" for="password_again"><?= h(t("Confirm password")) ?></label>
                    <input class="zInput" id="password_again" name="password_again" type="password" minlength="8" required>
                </div>
            </div>
            <p class="hint"><?= h(t("You log in to the admin panel with your name, surname and password.")) ?></p>

            <label class="field" for="editor_password"><?= h(t("Code editor password (optional)")) ?></label>
            <div class="row">
                <div><input class="zInput" id="editor_password" name="editor_password" type="text" minlength="12" autocomplete="new-password"></div>
                <div style="flex: 0 0 auto"><button class="zButton secondary sweet" type="button" id="generate" style="margin: 0"><?= h(t("Generate")) ?></button></div>
            </div>
            <p class="hint"><?= h(t("Administrators logged in to the admin panel open the code editor without a password. This password is for when the site is broken.")) ?></p>

            <?php if ($existing): ?>
                <div class="err">
                    <?= h(t("These tables already exist in the database and will be deleted:")) ?>
                    <div class="tables"><?= h(implode(", ", $existing)) ?></div>
                </div>
                <div class="check"><input type="checkbox" class="zCheckbox" id="overwrite" name="overwrite" value="1"><label for="overwrite"><?= h(t("Delete the existing tables and install")) ?></label></div>
            <?php endif; ?>

            <button class="zButton primary sweet wide" type="submit"><?= h(t("Install")) ?></button>
        </form>
        <script>
        document.getElementById("generate").addEventListener("click", function () {
            var chars = "abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789-_=+!?";
            var values = new Uint32Array(20);
            window.crypto.getRandomValues(values);
            var result = "";
            for (var i = 0; i < values.length; i++) { result += chars.charAt(values[i] % chars.length); }
            document.getElementById("editor_password").value = result;
        });
        </script>

    <?php else: ?>
        <h2><?= h(t("ultimate Z is installed.")) ?></h2>
        <p><?= h(t("Every page of the admin panel, the default holders, languages, ranks, currencies and payment methods are ready.")) ?></p>
        <a class="zButton primary sweet" href="<?= h($admin) ?>"><?= h(t("Go to the admin panel")) ?></a>
    <?php endif; ?>
<?php endif; ?>

    <p class="thanks"><?= h(t("Thanks for choosing")) ?>, <b>ultimate Z</b>.</p>
</div>
</body>
</html>
