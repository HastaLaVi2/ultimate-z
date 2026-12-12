<?php
// 0.4.7: templates can have folder names (_templates/<name>/ instead of _templates/<id>/), contact form holder,
// membership on its own switch (it was part of e-commerce), default order statuses
if (count(get_included_files()) == 1) { exit; }
return function ($db) {
    if (!$db->select("SHOW COLUMNS FROM `zTemplates` LIKE 'folder'")) {
        $db->execute("ALTER TABLE `zTemplates` ADD COLUMN `folder` varchar(40) NOT NULL DEFAULT '' AFTER `blocks`");
    }
    if (!$db->select("SHOW COLUMNS FROM `z` LIKE 'members'")) {
        $db->execute("ALTER TABLE `z` ADD COLUMN `members` varchar(20) NOT NULL DEFAULT '' AFTER `main_template`");
        // sites that sold online had membership on
        $db->execute("UPDATE `z` SET `members` = 'enabled' WHERE `e_commerce` = 'enabled'");
    }
    // default order statuses, only for sites that have none yet
    if (!$db->select("SELECT id_status FROM `zStatuses` LIMIT 1")) {
        $db->execute("INSERT INTO `zStatuses` (`id_status`, `available`) VALUES (1, 1), (2, 1), (3, 0), (4, 0), (5, 0), (6, 0), (7, 1), (8, 1)");
        $db->execute("INSERT INTO `zStatuses_tr` (`id_status`, `id_lang`, `value`) VALUES (1, 1, 'Pending'), (1, 2, 'Beklemede'), (2, 1, 'Awaiting payment'), (2, 2, 'Ödeme bekleniyor'), (3, 1, 'Paid'), (3, 2, 'Ödendi'), (4, 1, 'Preparing'), (4, 2, 'Hazırlanıyor'), (5, 1, 'Shipped'), (5, 2, 'Kargoya verildi'), (6, 1, 'Completed'), (6, 2, 'Tamamlandı'), (7, 1, 'Cancelled'), (7, 2, 'İptal edildi'), (8, 1, 'Refunded'), (8, 2, 'İade edildi')");
    }
    // the contact form holder (_holders/6), unless the site already uses id 6 for its own holder
    if (!$db->select("SELECT id_holder FROM `zHolders` WHERE id_holder = 6")) {
        $db->execute("INSERT INTO `zHolders` (`id_holder`, `partials`, `multiple`) VALUES (6, 'input', '')");
        $db->execute("INSERT INTO `zHolders_tr` (`id_holder`, `id_lang`, `value`, `names`, `options`) VALUES (6, 1, 'Contact Form', 'Title', ''), (6, 2, 'İletişim Formu', 'Başlık', '')");
    }
};
