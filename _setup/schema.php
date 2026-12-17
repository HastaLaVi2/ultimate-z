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
    Database of a new ultimate Z installation: every table with its default rows
    (admin pages, member pages, holders, languages, ranks, currencies, payment methods).
    Used by the setup wizard (_setup/index.php). Returns a list of SQL statements.

    When a new admin page is added to ultimate Z, add it to $pages below as well.
*/

if (!defined("ZSETUP")) {
    http_response_code(403);
    exit;
}

$engine = " ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

$tables = array(
    "zApps" => "
        `app_id` varchar(64) NOT NULL,
        `enabled` tinyint(1) NOT NULL DEFAULT 1,
        PRIMARY KEY (`app_id`)",
    "z" => "
        `id_z` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `create_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `cookie_key` varchar(255) NOT NULL,
        `status` varchar(75) NOT NULL,
        `error` varchar(75) NOT NULL,
        `hidden_key` varchar(200) NOT NULL,
        `time_currency` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`time_currency`)),
        `e_commerce` varchar(255) NOT NULL,
        `e_commerce_settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`e_commerce_settings`)),
        `main_template` int(11) NOT NULL,
        `members` varchar(20) NOT NULL DEFAULT '',
        `login_type` varchar(255) NOT NULL,
        PRIMARY KEY (`id_z`)",
    "zAddresses" => "
        `id_address` int(11) NOT NULL AUTO_INCREMENT,
        `id_user` int(11) NOT NULL,
        `name` varchar(255) NOT NULL,
        `phone` text NOT NULL,
        `address_line_1` text NOT NULL,
        `address_line_2` text NOT NULL,
        `city` varchar(255) NOT NULL,
        `country` varchar(255) NOT NULL,
        `zip_code` int(11) NOT NULL,
        PRIMARY KEY (`id_address`)",
    "zCategories" => "
        `id_category` int(11) NOT NULL AUTO_INCREMENT,
        PRIMARY KEY (`id_category`)",
    "zCategories_tr" => "
        `id_category_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_category` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` text NOT NULL,
        PRIMARY KEY (`id_category_tr`),
        KEY `id_category_id_lang` (`id_category`, `id_lang`)",
    "zCurrencies" => "
        `id_currency` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `icon` varchar(255) NOT NULL,
        `fontawesome` varchar(255) NOT NULL,
        PRIMARY KEY (`id_currency`)",
    "zFeatures" => "
        `id_feature` int(11) NOT NULL AUTO_INCREMENT,
        `type` varchar(255) NOT NULL,
        `multiple` int(11) NOT NULL,
        `currency` varchar(255) NOT NULL,
        `number` varchar(255) NOT NULL,
        `sort` int(11) NOT NULL,
        `url` text NOT NULL,
        PRIMARY KEY (`id_feature`)",
    "zFeatures_tr" => "
        `id_feature_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_feature` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` varchar(255) NOT NULL,
        `options` text NOT NULL,
        PRIMARY KEY (`id_feature_tr`)",
    "zHolders" => "
        `id_holder` int(11) NOT NULL AUTO_INCREMENT,
        `partials` text DEFAULT NULL,
        `multiple` text NOT NULL,
        PRIMARY KEY (`id_holder`)",
    "zHolders_tr" => "
        `id_holder_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_holder` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` text NOT NULL,
        `names` text NOT NULL,
        `options` text NOT NULL,
        PRIMARY KEY (`id_holder_tr`)",
    "zLanguages" => "
        `id_lang` int(11) NOT NULL AUTO_INCREMENT,
        `iso_code` varchar(100) NOT NULL,
        `four_code` varchar(255) NOT NULL,
        `name` varchar(100) NOT NULL,
        `disabled` int(11) NOT NULL,
        PRIMARY KEY (`id_lang`)",
    "zOrders" => "
        `id_order` int(11) NOT NULL AUTO_INCREMENT,
        `id_page` int(11) NOT NULL,
        `id_user` int(11) NOT NULL,
        `id_address` int(11) NOT NULL,
        `id_payment_method` int(11) NOT NULL,
        `id_status` int(11) NOT NULL,
        `payment_date` datetime NOT NULL,
        `order_date` datetime NOT NULL,
        `price1` float NOT NULL,
        `price2` float NOT NULL,
        `currency` varchar(255) NOT NULL,
        `dates` text NOT NULL,
        `reference_key` varchar(255) NOT NULL,
        PRIMARY KEY (`id_order`),
        KEY `order_date` (`order_date`)",
    "zOrdersFeatures" => "
        `id_order_feature` int(11) NOT NULL AUTO_INCREMENT,
        `id_order` int(11) NOT NULL,
        `id_feature` int(11) NOT NULL,
        `data` text NOT NULL,
        PRIMARY KEY (`id_order_feature`)",
    "zPages" => "
        `id_page` int(11) NOT NULL AUTO_INCREMENT,
        `url` text NOT NULL,
        `area` text NOT NULL,
        `id_template` int(11) NOT NULL,
        `subpage` int(11) NOT NULL,
        `status` int(11) NOT NULL DEFAULT 1,
        `sort` int(11) NOT NULL,
        `creation_date` datetime DEFAULT CURRENT_TIMESTAMP,
        `is_product` int(11) NOT NULL,
        `is_all` int(11) NOT NULL,
        `all_options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`all_options`)),
        PRIMARY KEY (`id_page`)",
    "zPagesCategories" => "
        `id_page_category` int(11) NOT NULL AUTO_INCREMENT,
        `id_page` int(11) NOT NULL,
        `id_category` int(11) NOT NULL,
        PRIMARY KEY (`id_page_category`),
        KEY `id_page` (`id_page`)",
    "zPagesHolders" => "
        `id_page_holder` int(11) NOT NULL AUTO_INCREMENT,
        `id_holder` int(11) NOT NULL,
        `id_page` int(11) NOT NULL,
        `id_block` int(11) NOT NULL,
        `order` int(11) NOT NULL,
        PRIMARY KEY (`id_page_holder`),
        KEY `id_holder_id_page_order` (`id_holder`, `id_page`, `order`)",
    "zPagesHolders_tr" => "
        `id_page_holder_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_page_holder` int(11) NOT NULL,
        `id_partial` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` text NOT NULL,
        PRIMARY KEY (`id_page_holder_tr`),
        KEY `id_page_holder` (`id_page_holder`)",
    "zPages_tr" => "
        `id_page_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_page` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` text NOT NULL,
        `meta` text NOT NULL,
        PRIMARY KEY (`id_page_tr`),
        KEY `id_page_id_lang` (`id_page`, `id_lang`)",
    "zPaymentMethods" => "
        `id_payment_method` int(11) NOT NULL AUTO_INCREMENT,
        `is_active` int(11) NOT NULL,
        `has_link` int(11) NOT NULL,
        `prefs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`prefs`)),
        PRIMARY KEY (`id_payment_method`)",
    "zPaymentMethods_tr" => "
        `id_payment_method_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_payment_method` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` varchar(255) NOT NULL,
        PRIMARY KEY (`id_payment_method_tr`)",
    "zProductFeatures" => "
        `id_product_feature` int(11) NOT NULL AUTO_INCREMENT,
        `id_feature` int(11) NOT NULL,
        `id_page` int(11) NOT NULL,
        PRIMARY KEY (`id_product_feature`)",
    "zProductFeatures_tr" => "
        `id_product_feature_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_product_feature` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` varchar(255) NOT NULL,
        PRIMARY KEY (`id_product_feature_tr`)",
    "zRanks" => "
        `id_rank` int(11) NOT NULL AUTO_INCREMENT,
        PRIMARY KEY (`id_rank`)",
    "zRanks_tr" => "
        `id_rank_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_rank` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` text NOT NULL,
        PRIMARY KEY (`id_rank_tr`)",
    "zStatuses" => "
        `id_status` int(11) NOT NULL AUTO_INCREMENT,
        `available` int(11) NOT NULL,
        PRIMARY KEY (`id_status`)",
    "zStatuses_tr" => "
        `id_status_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_status` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` varchar(255) NOT NULL,
        PRIMARY KEY (`id_status_tr`)",
    "zTemplates" => "
        `id_template` int(11) NOT NULL AUTO_INCREMENT,
        `area` text NOT NULL,
        `blocks` int(11) NOT NULL,
        `folder` varchar(40) NOT NULL DEFAULT '',
        PRIMARY KEY (`id_template`)",
    "zTemplates_tr" => "
        `id_template_tr` int(11) NOT NULL AUTO_INCREMENT,
        `id_template` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `value` text NOT NULL,
        PRIMARY KEY (`id_template_tr`)",
    "zUsers" => "
        `id_user` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(255) NOT NULL,
        `name` varchar(100) NOT NULL,
        `surname` varchar(100) NOT NULL,
        `national_id` decimal(20,0) NOT NULL DEFAULT 0,
        `email` varchar(250) NOT NULL,
        `password` varchar(100) NOT NULL,
        `id_rank` int(11) NOT NULL,
        `id_picture` int(11) NOT NULL,
        `id_lang` int(11) NOT NULL,
        `favorites` text NOT NULL,
        `register_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `ip_user` varchar(200) NOT NULL,
        `token` varchar(200) NOT NULL DEFAULT '',
        `token_expire` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id_user`)",
    "zViewsPage" => "
        `id_views_page` int(11) NOT NULL AUTO_INCREMENT,
        `id_page` int(11) NOT NULL,
        `value` text NOT NULL,
        `date` datetime NOT NULL,
        PRIMARY KEY (`id_views_page`),
        KEY `id_page_date` (`id_page`, `date`),
        KEY `date_page` (`date`, `id_page`)",
    "zViewsPageByUser" => "
        `id_views_page_by_user` int(11) NOT NULL AUTO_INCREMENT,
        `id_page` int(11) NOT NULL,
        `ip_user` varchar(191) NOT NULL,
        `value` text NOT NULL,
        `date` datetime NOT NULL,
        PRIMARY KEY (`id_views_page_by_user`),
        KEY `id_page_ip_user` (`id_page`, `ip_user`(32)),
        KEY `date_ip` (`date`, `ip_user`)",
    "zViewsTotal" => "
        `id_views_total` int(11) NOT NULL AUTO_INCREMENT,
        `value` text NOT NULL,
        `date` datetime NOT NULL,
        PRIMARY KEY (`id_views_total`),
        KEY `date_key` (`date`)"
);

/*
    pages: id => array(url, area, subpage, English name, Turkish name)
    1–99 are the pages of ultimate Z itself: keep these ids, the admin panel refers to them.
    Names with ";" have a second name, used when the e-commerce type is "reservation".
*/
$pages = array(
    1 => array("/_admin", "back", 0, "Dashboard", "Gösterge Paneli"),
    2 => array("/_admin/login", "back", 0, "Log in", "Giriş Yap"),
    3 => array("/_admin/forgot", "back", 0, "Forgot Password", "Şifremi Unuttum"),
    4 => array("/_admin/layouts/pages/create", "back", 0, "Create Page", "Sayfa Oluştur"),
    5 => array("/_admin/layouts/pages/edit", "back", 0, "Edit Page", "Sayfayı Düzenle"),
    6 => array("/_admin/layouts/pages", "back", 0, "Pages", "Sayfalar"),
    7 => array("/_admin/layouts/categories/create", "back", 0, "Create Category", "Kategori Oluştur"),
    8 => array("/_admin/layouts/categories/edit", "back", 0, "Edit Category", "Kategoriyi Düzenle"),
    9 => array("/_admin/layouts/categories", "back", 0, "Categories", "Kategoriler"),
    10 => array("/_admin/preferences", "back", 0, "Preferences", "Seçenekler"),
    11 => array("/_admin/profile", "back", 0, "Profile", "Profil"),
    12 => array("/_admin/advanced/run-queries", "back", 0, "Run Queries", "Sorgu Çalıştır"),
    13 => array("/_admin/advanced/database", "back", 0, "Database", "Veritabanı"),
    14 => array("/_admin/advanced/database/table", "back", 0, "Table", "Tablo"),
    15 => array("/_admin/users", "back", 0, "Users", "Kullanıcılar"),
    16 => array("/_admin/media", "back", 0, "Media", "Medya"),
    17 => array("/_admin/layouts/design", "back", 0, "Design", "Tasarım"),
    18 => array("/_admin/layouts/design/favicon", "back", 17, "Favicon", "Site Simgesi"),
    20 => array("/_admin/e-commerce/features", "back", 0, "Product Features;Reservation Features", "Ürün Özellikleri;Rezervasyon Özellikleri"),
    21 => array("/signup", "front", 0, "Sign Up", "Üye Ol"),
    22 => array("/login", "front", 0, "Log in", "Giriş Yap"),
    23 => array("/_admin/e-commerce/members", "back", 0, "Members", "Üyeler"),
    24 => array("/_admin/e-commerce/statuses", "back", 0, "Order Statuses;Reservation Statuses", "Sipariş Durumları;Rezervasyon Durumları"),
    25 => array("/_admin/e-commerce/orders", "back", 0, "Orders;Reservations", "Siparişler;Rezervasyonlar"),
    26 => array("/payment", "front", 0, "Payment", "Ödeme"),
    27 => array("/account", "front", 0, "Your Account", "Hesabın"),
    28 => array("/logout", "front", 0, "Log out", "Çıkış Yap"),
    29 => array("/forgot", "front", 0, "Forgot Password", "Şifremi Unuttum"),
    30 => array("/_admin/e-commerce/orders/view_order", "back", 0, "View Order;View Reservation", "Siparişi Gör;Rezervasyonu Gör"),
    31 => array("/_admin/layouts/design/holders", "back", 17, "Holders", "Tutucular"),
    32 => array("/_admin/layouts/products", "back", 0, "Products;Reservation Pages", "Ürünler;Rezervasyon Sayfaları"),
    33 => array("/_admin/e-commerce/payment_methods", "back", 0, "Payment Methods", "Ödeme Yöntemleri"),
    34 => array("/preview", "front", 0, "Order Summary;Reservation Summary", "Sipariş Özeti;Rezervasyon Özeti"),
    35 => array("/_admin/layouts/design/templates", "back", 17, "Templates", "Şablonlar"),
    36 => array("/_admin/apps", "back", 0, "App Store", "Uygulama Mağazası"),
    1001 => array("/", "front", 0, "Home", "Anasayfa")
);

$pages += require __DIR__ . '/app-pages.php';

foreach (array('notifications','translations') as $app) { $tables += require dirname(__DIR__).'/_apps/'.$app.'/schema.php'; }

$sql = array();

foreach ($tables as $name => $columns) {
    $sql[] = "DROP TABLE IF EXISTS `" . $name . "`";
    $sql[] = "CREATE TABLE `" . $name . "` (" . $columns . "\n)" . $engine;
}

foreach (glob(dirname(__DIR__) . '/_apps/*/app.json') as $manifest) {
    $app = json_decode(file_get_contents($manifest), true);
    $sql[] = "INSERT INTO zApps (app_id, enabled) VALUES ('" . $app['id'] . "', 1)";
}

$rows = array();
$names = array();
foreach ($pages as $id => $page) {
    $rows[] = "(" . $id . ", '" . $page[0] . "', '" . $page[1] . "', " . ($id == 1001 ? 1 : 0) . ", " . $page[2] . ", 1, 0, CURRENT_TIMESTAMP, 0, 0, 'null')";
    $meta = $id == 1001 ? "ultimate Z" : "";
    $names[] = "(" . $id . ", 1, '" . $page[3] . "', '" . $meta . "')";
    $names[] = "(" . $id . ", 2, '" . $page[4] . "', '" . $meta . "')";
}
$sql[] = "INSERT INTO `zPages` (`id_page`, `url`, `area`, `id_template`, `subpage`, `status`, `sort`, `creation_date`, `is_product`, `is_all`, `all_options`) VALUES\n" . implode(",\n", $rows);
$sql[] = "INSERT INTO `zPages_tr` (`id_page`, `id_lang`, `value`, `meta`) VALUES\n" . implode(",\n", $names);

$sql[] = "INSERT INTO `zLanguages` (`id_lang`, `iso_code`, `four_code`, `name`, `disabled`) VALUES
(1, 'en', 'en-EN', 'English', 0),
(2, 'tr', 'tr-TR', 'Türkçe', 0)";

$sql[] = "INSERT INTO `zRanks` (`id_rank`) VALUES (1), (2), (3)";
$sql[] = "INSERT INTO `zRanks_tr` (`id_rank`, `id_lang`, `value`) VALUES
(1, 1, 'Administrator'), (1, 2, 'Yönetici'),
(2, 1, 'Editor'), (2, 2, 'Editör'),
(3, 1, 'Member'), (3, 2, 'Üye')";

// holders shipped in _holders/1 … _holders/6
$sql[] = "INSERT INTO `zHolders` (`id_holder`, `partials`, `multiple`) VALUES
(1, 'text', ''),
(2, 'image', ''),
(3, 'categorylist;option', ''),
(4, 'input', ''),
(5, 'images;option', ''),
(6, 'input', '')";
$sql[] = "INSERT INTO `zHolders_tr` (`id_holder`, `id_lang`, `value`, `names`, `options`) VALUES
(1, 1, 'Text', '', ''), (1, 2, 'Metin', '', ''),
(2, 1, 'Image', '', ''), (2, 2, 'Görsel', '', ''),
(3, 1, 'Category List', '', '[Dark;Light]'), (3, 2, 'Kategori Listesi', '', '[Koyu;Açık]'),
(4, 1, 'Tag', '', ''), (4, 2, 'Etiket', '', ''),
(5, 1, 'Slider', 'Images;Columns', '[Small;Big]'), (5, 2, 'Slayt', 'Görseller;Sütunlar', '[Küçük;Büyük]'),
(6, 1, 'Contact Form', 'Title', ''), (6, 2, 'İletişim Formu', 'Başlık', '')";

// order statuses. the code uses 1 (a new order) and 3 (paid by the bank: _starters/front/payment).
// "available" 1: an order in this status leaves the product (or the reserved dates) free.
$sql[] = "INSERT INTO `zStatuses` (`id_status`, `available`) VALUES (1, 1), (2, 1), (3, 0), (4, 0), (5, 0), (6, 0), (7, 1), (8, 1)";
$sql[] = "INSERT INTO `zStatuses_tr` (`id_status`, `id_lang`, `value`) VALUES
(1, 1, 'Pending'), (1, 2, 'Beklemede'),
(2, 1, 'Awaiting payment'), (2, 2, 'Ödeme bekleniyor'),
(3, 1, 'Paid'), (3, 2, 'Ödendi'),
(4, 1, 'Preparing'), (4, 2, 'Hazırlanıyor'),
(5, 1, 'Shipped'), (5, 2, 'Kargoya verildi'),
(6, 1, 'Completed'), (6, 2, 'Tamamlandı'),
(7, 1, 'Cancelled'), (7, 2, 'İptal edildi'),
(8, 1, 'Refunded'), (8, 2, 'İade edildi')";

// template shipped in _templates/default (the account pages use _templates/system)
$sql[] = "INSERT INTO `zTemplates` (`id_template`, `area`, `blocks`, `folder`) VALUES (1, 'front', 1, 'default')";
$sql[] = "INSERT INTO `zTemplates_tr` (`id_template`, `id_lang`, `value`) VALUES (1, 1, 'Main'), (1, 2, 'Ana')";

$sql[] = "INSERT INTO `zCurrencies` (`id_currency`, `name`, `icon`, `fontawesome`) VALUES
(1, 'USD', '$', 'fa-dollar-sign'),
(2, 'EUR', '€', 'fa-euro-sign'),
(3, 'JPY', '¥', 'fa-yen-sign'),
(4, 'GBP', '£', 'fa-sterling-sign'),
(5, 'TRY', '₺', 'fa-turkish-lira-sign')";

$sql[] = "INSERT INTO `zPaymentMethods` (`id_payment_method`, `is_active`, `has_link`, `prefs`) VALUES
(1, 1, 0, 'null'),
(2, 1, 1, 'null')";
$sql[] = "INSERT INTO `zPaymentMethods_tr` (`id_payment_method`, `id_lang`, `value`) VALUES
(1, 1, 'Money Transfer'), (1, 2, 'Havale ile Ödeme'),
(2, 1, 'Pay with Credit/Debit Card'), (2, 2, 'Kredi/Banka Kartı ile Ödeme')";

return array("tables" => array_keys($tables), "sql" => $sql);
