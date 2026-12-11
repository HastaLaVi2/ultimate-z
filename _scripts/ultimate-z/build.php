<?php
/*
    builds _scripts/ultimate-z/build/z.admin.css and z.front.css (see _classes/zStyle.php)
    usage:  php _scripts/ultimate-z/build.php
*/

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__, 2);
chdir($root);

spl_autoload_register(function ($class) use ($root) {
    $file = $root . "/_classes/" . str_replace("\\", "/", $class) . ".php";
    if (is_file($file)) {
        include $file;
    }
});

# use the database for page content when the site is installed
if (is_file($root . "/_config/z.php")) {
    $_SERVER["REQUEST_URI"] = "";
    include $root . "/_config/z.php";
    if (defined("CONNECTION") && CONNECTION) {
        include $root . "/_config/zDB.php";
    }
}

require $root . "/_classes/zStyle.php";

$result = zStyle::rebuild($root);
echo json_encode($result, JSON_PRETTY_PRINT) . "\n";
exit(isset($result["error"]) ? 1 : 0);
