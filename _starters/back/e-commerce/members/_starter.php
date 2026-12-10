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

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $z = $zSmarty->tpl_vars["z"]->value;
        $zThis = zThis::get();
        $zUserTools = $zSmarty->tpl_vars["zUserTools"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        if ($z->eCommerce !== "enabled") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=404");
        }

        if (!empty($data)) {
            $result = array();
            // check for user
            $zUsers = $zUserTools->zUserGetUsers();
            $zUsernames = $zUserTools->zUserGetUsernames();

            if (isset($data["form_type"]) && $data["form_type"] == "alreadyexist" && $data["user"]) {
                die (in_array($data["user"], $zUsernames) ? "false" : "true");
            }
            else
                if (isset($data["form_type"]) && $data["form_type"] == "alreadyexist" && $data["name"] && $data["surname"]) {
                    die (in_array($data["name"] . " " . $data["surname"], $zUsers) ? "false" : "true");
                }

            if (isset($data["user_delete"]) && isset($data["id_user"])) {
                try {
                    $result_query = $zUserTools->zUserDelete($data);
                    if ($result_query) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch (Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            } elseif (!empty($data)) {
                try {
                    $result_query = $zUserTools->zUserCreate($data);
                    if ($result_query) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch (Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            die(json_encode($result));
        }
    }
}
