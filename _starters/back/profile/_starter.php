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
        $zUserTools = $zSmarty->tpl_vars["zUserTools"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        if (!empty($_GET["id_user"])) {
            $editUser = new zUser($_GET);
            $zSmarty->assign("editUser", $editUser);
        }

        if (!empty($data)) {
            $result = array();

            if (isset($data["form_type"]) && $data["form_type"] == "change-name") {
                try {
                    $data = $zUserTools->zUserChangeName($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-username") {
                try {
                    $data = $zUserTools->zUserChangeUsername($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-password") {
                try {
                    $data = $zUserTools->zUserChangePassword($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-avatar") {
                try {
                    $data = $zUserTools->zUserChangePicture($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-language") {
                try {
                    $data = $zUserTools->zUserChangeLanguage($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.") . " " . $zThis->value("Please refresh the page.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-rank") {
                try {
                    $data = $zUserTools->zUserChangeRank($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            if (isset($data["form_type"]) && $data["form_type"] == "change-email") {
                try {
                    $data = $zUserTools->zUserChangeEmail($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            die(json_encode($result));
        }
    }
}
