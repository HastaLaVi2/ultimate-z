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
class zPageStarter extends zPage {
    // admin pages added after 0.4.5: created here the first time "Design" is opened
    const PAGES = array(
        35 => array("url" => "/_admin/layouts/design/templates", "subpage" => 17, "names" => array("en" => "Templates", "tr" => "Şablonlar")),
    );

    public function __construct($id_page = NULL, $id_lang = NULL) {
        parent::__construct($id_page, $id_lang);
    }

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        self::registerPages();
    }

    private static function registerPages() {
        $conn = zDB::get()->conn;
        if (!$conn) {
            return;
        }
        foreach (self::PAGES as $id => $page) {
            $exists = mysqli_query($conn, "SELECT 1 FROM zPages WHERE id_page = " . (int) $id);
            if (!$exists || mysqli_num_rows($exists)) {
                continue;
            }
            $stmt = mysqli_prepare($conn, "INSERT INTO zPages (id_page, url, area, id_template, subpage, status, sort, creation_date, is_product, is_all, all_options)
                VALUES (?, ?, 'back', 0, ?, 1, 0, CURRENT_TIMESTAMP, 0, 0, 'null')");
            // never break the page: if the page cannot be added now, it is tried again next time
            if (!$stmt) {
                continue;
            }
            mysqli_stmt_bind_param($stmt, "isi", $id, $page["url"], $page["subpage"]);
            if (!mysqli_stmt_execute($stmt)) {
                continue;
            }
            // one name per installed language: Turkish for "tr", English for the rest
            $langs = mysqli_query($conn, "SELECT id_lang, iso_code FROM zLanguages");
            while ($langs && ($lang = mysqli_fetch_assoc($langs))) {
                $name = isset($page["names"][$lang["iso_code"]]) ? $page["names"][$lang["iso_code"]] : $page["names"]["en"];
                $tr = mysqli_prepare($conn, "INSERT INTO zPages_tr (id_page, id_lang, value, meta) VALUES (?, ?, ?, '')");
                if (!$tr) {
                    continue;
                }
                $idLang = (int) $lang["id_lang"];
                mysqli_stmt_bind_param($tr, "iis", $id, $idLang, $name);
                mysqli_stmt_execute($tr);
            }
        }
    }
}
