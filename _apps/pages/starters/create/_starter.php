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
        $zPageTools = $zSmarty->tpl_vars["zPageTools"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        // the form is the one of the edit page: give it an empty page per language,
        // with the site theme as its template, so every field starts empty instead of showing errors
        $z = $zSmarty->tpl_vars["z"]->value;
        $editPage = array();
        foreach ((new zTools())->zToolsGetAllLangs() as $l) {
            $blank = new zPage(0, $l->id);
            $blank->id = "";
            $blank->name = "";
            $blank->meta = "";
            $blank->url = "";
            $blank->status = 1;
            // "New" on the products list: the page starts as a product page
            $blank->is_product = (isset($_GET["is_product"]) && $_GET["is_product"] === "1") ? 1 : 0;
            $blank->is_all = 0;
            $blank->isSubpage = false;
            $blank->all_options = null;
            $blank->id_template = $z->main_template;
            $blank->template = new zTemplate($z->main_template, $l->id);
            $editPage[$l->id] = $blank;
        }
        $zSmarty->assign("editPage", $editPage);

        if (!empty($data)) {
            $result = array();
            
            if (isset($data["page_name"]) && isset($data["id_lang"]) && isset($data["change_template"]) && isset($data["save_and_edit"])) {
                $get_id = zDB::get()->select("SELECT MAX(id_page) AS id_page FROM `zPages`;");
                try {
                    $data = $zPageTools->zPageUpdate($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Page created.");
                        $result["id_page"] = $get_id[0]["id_page"] + 1;
                    }
                } catch (Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }
            
            if (isset($data["page_name"]) && isset($data["id_lang"]) && isset($data["change_template"])) {
                try {
                    $data = $zPageTools->zPageUpdate($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Page created.") . " " . $zThis->value("Now go to the edit page.");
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
