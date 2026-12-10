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

class zPageStarterSpecial extends zPage {
    public function __construct($id_page = NULL, $id_lang = NULL) {
        parent::__construct($id_page, $id_lang);
    }

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $z = $zSmarty->tpl_vars["z"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zUserTools = $zSmarty->tpl_vars["zUserTools"]->value;
        $zPageTools = $zSmarty->tpl_vars["zPageTools"]->value;

        if ($z->eCommerce !== "enabled") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=404");
        }

        # call the zUser class for login form
        if (!empty($data)) {
            try {
                $data = $zUserTools->zUserLogin($data, $z->key);
            } catch (Exception $e) {
                $error = $e->getMessage();
                $zSmarty->assign("error", $error);
            }
        }

        if ((isset($_SESSION["zLogged-" . $z->key]) && $_SESSION["zLogged-" . $z->key])) {
            header("Location: " . $zContent->srcFull["_main"] . ltrim($zPageTools->zPageGetPageUrl("27", $zContent->language->id), "/"));
        }
    }
}
