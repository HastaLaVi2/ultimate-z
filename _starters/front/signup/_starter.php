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
        $zThis = $zSmarty->tpl_vars["zThis"]->value;

        if ($z->eCommerce !== "enabled") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=404");
        }

        if (isset($zUser)) {
            header("Location: " . $zContent->srcFull["_main"]);
        }

        if(!empty($data)) {
            /*
                CHECK FOR USER
            */

            $zUsers = $zUserTools->zUserGetUsers();
            $zUsernames = $zUserTools->zUserGetUsernames();

            if (isset($data["form_type"]) && $data["form_type"] == "alreadyexist" && $data["user"]) {
                die(in_array($data["user"], $zUsernames) ? "false" : "true");
            } else if (isset($data["form_type"]) && $data["form_type"] == "alreadyexist" && $data["name"] && $data["surname"]) {
                die(in_array($data["name"] . " " . $data["surname"], $zUsers) ? "false" : "true");
            }
            
            if (isset($data["form_type"]) && $data["form_type"] == "user-create") {
                try {
                    $data = $zUserTools->zUserCreate($data);
                    if ($data) {
                        $zSmarty->assign("success", $zThis->value("User created."));
                    }
                } catch(Exception $e) {
                    $zSmarty->assign("error", $e->getMessage());
                }
            }
		}
    }
}
