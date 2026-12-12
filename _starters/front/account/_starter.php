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
        $zUser = isset($zSmarty->tpl_vars["zUser"]) ? $zSmarty->tpl_vars["zUser"]->value : null;
        $zUserTools = $zSmarty->tpl_vars["zUserTools"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;

        if ($z->members !== "enabled") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=404");
        }

        if (!isset($zUser)) {
            header("Location: " . $zContent->srcFull["_main"]);
            exit;
        }

        if (!empty($data)) {
            // the member changes only their own account, whatever id the form sends
            $data["id_user"] = $zUser->id;
            if (isset($data["form_type"]) && $data["form_type"] == "delete-address") {
                $own = false;
                foreach ($zUser->zUserGetAddresses() as $address) {
                    if ((string) $address->id === (string) (isset($data["id_address"]) ? $data["id_address"] : "")) {
                        $own = true;
                    }
                }
                if (!$own) {
                    die("ERROR" . $zThis->value("The information is missing."));
                }
            }
            if (isset($data["form_type"]) && $data["form_type"] == "new-address") {
                try {
                    $data = $zUserTools->zUserAddressUpdate($data);
                    if ($data) {
                        die ($zThis->value("Change has been made."));
                    }
                } catch (Exception $e) {
                    die ("ERROR" . $e->getMessage());
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "delete-address") {
                try {
                    $data = $zUserTools->zUserAddressDelete($data);
                    if ($data) {
                        die ($zThis->value("Change has been made."));
                    }
                } catch (Exception $e) {
                    die ("ERROR" . $e->getMessage());
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-name") {
                try {
                    $data = $zUserTools->zUserChangeName($data);
                    if ($data) {
                        die($zThis->value("Change has been made."));
                    }
                } catch(Exception $e) {
                    $error = $e->getMessage();
                    header("Content-Type: application/json; charset=UTF-8");
                    die($error);
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-password") {
                try {
                    $data = $zUserTools->zUserChangePassword($data);
                    if ($data) {
                        die($zThis->value("Change has been made."));
                    }
                } catch(Exception $e) {
                    $error = $e->getMessage();
                    header("Content-Type: application/json; charset=UTF-8");
                    die($error);
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-email") {
                try {
                    $data = $zUserTools->zUserChangeEmail($data);
                    if ($data) {
                        die($zThis->value("Change has been made."));
                    }
                } catch(Exception $e) {
                    $error = $e->getMessage();
                    header("Content-Type: application/json; charset=UTF-8");
                    die($error);
                }
            }
        }
    }
}
