<?php
// Preserve existing content, URLs and activation choices on repeated migrations.
if (count(get_included_files()) == 1) { exit; }
return function ($db) {
    $db->execute("CREATE TABLE IF NOT EXISTS zApps (app_id varchar(64) NOT NULL PRIMARY KEY, enabled tinyint(1) NOT NULL DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    foreach (glob(dirname(__DIR__, 2) . '/_apps/*/app.json') as $file) {
        $app = json_decode(file_get_contents($file), true);
        $id = $db->trim($app['id']);
        $db->execute("INSERT IGNORE INTO zApps (app_id, enabled) VALUES ('$id', 1)");
    }
    // Do not silently overwrite a site-specific page using the reserved id or URL.
    $existing = $db->select("SELECT id_page, url FROM zPages WHERE id_page = 36 OR url = '/_admin/apps'");
    if (!$existing) {
        $db->execute("INSERT INTO zPages (id_page, url, area, id_template, subpage, status, sort, is_product, is_all, all_options) VALUES (36, '/_admin/apps', 'back', 0, 0, 1, 0, 0, 0, 'null')");
        $db->execute("INSERT INTO zPages_tr (id_page, id_lang, value, meta) SELECT 36, id_lang, IF(iso_code = 'tr', 'Uygulama Mağazası', 'App Store'), '' FROM zLanguages");
    } elseif (count($existing) !== 1 || (int) $existing[0]['id_page'] !== 36 || $existing[0]['url'] !== '/_admin/apps') {
        throw new RuntimeException('App Store page conflicts with an existing page (36 / /_admin/apps).');
    }
    foreach (require dirname(__DIR__) . '/app-pages.php' as $id => $page) {
        $url = $db->trim($page[0]);
        $existing = $db->select("SELECT id_page, url FROM zPages WHERE id_page = $id OR url = '$url'");
        if (!$existing) {
            $db->execute("INSERT INTO zPages (id_page, url, area, id_template, subpage, status, sort, is_product, is_all, all_options) VALUES ($id, '$url', 'back', 0, 10, 1, 0, 0, 0, 'null')");
            $en = $db->trim($page[3]); $tr = $db->trim($page[4]);
            $db->execute("INSERT INTO zPages_tr (id_page, id_lang, value, meta) SELECT $id, id_lang, IF(iso_code = 'tr', '$tr', '$en'), '' FROM zLanguages");
        } elseif (count($existing) !== 1 || (int) $existing[0]['id_page'] !== $id || $existing[0]['url'] !== $page[0]) {
            throw new RuntimeException('Preferences page conflicts with existing page: ' . $id);
        }
    }
};
