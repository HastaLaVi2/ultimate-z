<?php
/*
    robots.txt (served through the rewrite rule in .htaccess;
    a real robots.txt file would be blocked by the "Files ~ .txt" rule there)
*/
$host = preg_replace("/^www\./i", "", $_SERVER["SERVER_NAME"]);

header("Content-Type: text/plain; charset=UTF-8");
echo "User-agent: *\n";
echo "Disallow: /_admin/\n";
echo "\n";
echo "Sitemap: https://" . $host . "/sitemap.xml\n";
