<?php
/*
    sitemap.xml (served through the rewrite rule in .htaccess)

    lists every active front page (id >= 1000) once per enabled language,
    at the same address that __start.php uses as the canonical url ("/{lang}{page url}"),
    together with the hreflang alternates of the page.
*/
include "_config/z.php";

$db = new mysqli(HOST, USER, PASS, DABASE);
if ($db->connect_errno) {
    http_response_code(503);
    exit;
}
$db->set_charset("utf8mb4");

$host = preg_replace("/^www\./i", "", $_SERVER["SERVER_NAME"]);
$base = "https://" . $host . "/";

$langs = array();
$result = $db->query("SELECT iso_code FROM zLanguages WHERE disabled = 0 ORDER BY id_lang");
while ($row = $result->fetch_assoc()) {
    $langs[] = $row["iso_code"];
}
$default = in_array("en", $langs, true) ? "en" : $langs[0];

$pages = array();
$result = $db->query("SELECT url FROM zPages WHERE area = 'front' AND status = 1 AND id_page >= 1000 AND url NOT LIKE '%#%' ORDER BY id_page");
while ($row = $result->fetch_assoc()) {
    $pages[] = ($row["url"] == "/" || $row["url"] == "") ? "/" : "/" . ltrim($row["url"], "/");
}
$db->close();

function zSitemapEsc($s) {
    return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, "UTF-8");
}

header("Content-Type: application/xml; charset=UTF-8");
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach ($pages as $path) {
    foreach ($langs as $lang) {
        echo "  <url>\n";
        echo "    <loc>" . zSitemapEsc($base . $lang . $path) . "</loc>\n";
        foreach ($langs as $alt) {
            echo '    <xhtml:link rel="alternate" hreflang="' . $alt . '" href="' . zSitemapEsc($base . $alt . $path) . '"/>' . "\n";
        }
        echo '    <xhtml:link rel="alternate" hreflang="x-default" href="' . zSitemapEsc($base . $default . $path) . '"/>' . "\n";
        echo "  </url>\n";
    }
}
echo "</urlset>\n";
