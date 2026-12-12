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
    public function __construct($id_page = NULL, $id_lang = NULL) {
        parent::__construct($id_page, $id_lang);
    }

    # tables of ultimate Z itself: they can be edited, but never dropped from here.
    public static $defaultTables = array(
        "zApps", "z", "zAddresses", "zCategories", "zCategories_tr", "zCurrencies", "zFeatures", "zFeatures_tr",
        "zHiddenKeys", "zHolders", "zHolders_tr", "zLanguages", "zOrders", "zOrdersFeatures", "zPages",
        "zPages_tr", "zPagesCategories", "zPagesHolders", "zPagesHolders_tr", "zPaymentMethods",
        "zPaymentMethods_tr", "zProductFeatures", "zProductFeatures_tr", "zRanks", "zRanks_tr",
        "zStatuses", "zStatuses_tr", "zTemplates", "zTemplates_tr", "zUsers", "zViewsPage",
        "zViewsPageByUser", "zViewsTotal"
    );

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $zUser = isset($zSmarty->tpl_vars["zUser"]) ? $zSmarty->tpl_vars["zUser"]->value : null;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $isAjax = !empty($data) && isset($data["do"]);

        zDBAdmin::requireAdmin($zUser, $zContent, $isAjax);

        if ($isAjax && $data["do"] === "drop") {
            zDBAdmin::checkXsrf($data);

            $table = isset($data["table"]) ? (string) $data["table"] : "";
            if (!zDBAdmin::isTable($table)) {
                zDBAdmin::json(array("ok" => false, "error" => zThis::get()->value("Table not found.")));
            }
            if (in_array($table, self::$defaultTables, true)) {
                zDBAdmin::json(array("ok" => false, "error" => zThis::get()->value("Tables of ultimate Z cannot be deleted.")));
            }

            $ok = mysqli_query(zDBAdmin::conn(), "DROP TABLE " . zDBAdmin::quote($table));
            zDBAdmin::json($ok
                ? array("ok" => true, "message" => zThis::get()->value("Table dropped."))
                : array("ok" => false, "error" => mysqli_error(zDBAdmin::conn())));
        }

        $zSmarty->assign("dbStatus", zDBAdmin::tableStatus());
        $zSmarty->assign("defaultTables", self::$defaultTables);
    }
}
