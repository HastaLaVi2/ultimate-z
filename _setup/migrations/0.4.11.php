<?php
// Indexes for the dashboard: the date ranges of the statistics read the view and order tables by
// date, which only had the key of the page. Safe to run twice.
if (count(get_included_files()) == 1) { exit; }
return function ($db) {
    $has = function ($table, $key) use ($db) {
        return (bool) $db->select("SHOW INDEX FROM `$table` WHERE Key_name = '$key'");
    };
    $exists = function ($table) use ($db) {
        return (bool) $db->select("SHOW TABLES LIKE '$table'");
    };

    if ($exists("zViewsPageByUser") && !$has("zViewsPageByUser", "date_ip")) {
        // the address is short: a varchar makes the key usable for COUNT(DISTINCT ip_user)
        if (!$db->execute("ALTER TABLE `zViewsPageByUser` MODIFY `ip_user` varchar(191) NOT NULL, ADD KEY `date_ip` (`date`, `ip_user`)")) {
            $db->execute("ALTER TABLE `zViewsPageByUser` ADD KEY `date_ip` (`date`, `ip_user`(64))");
        }
    }
    foreach (array(
        array("zViewsTotal", "date_key", "`date`"),
        array("zViewsPage", "date_page", "`date`, `id_page`"),
        array("zOrders", "order_date", "`order_date`"),
    ) as $index) {
        if ($exists($index[0]) && !$has($index[0], $index[1])) {
            $db->execute("ALTER TABLE `{$index[0]}` ADD KEY `{$index[1]}` ({$index[2]})");
        }
    }
};
