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
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        // make a template the theme of the site
        if (!empty($data) && isset($data["siteTheme"])) {
            $zThis = $zSmarty->tpl_vars["zThis"]->value;
            if ($zUser->id_rank !== "1") {
                die(json_encode(array("type" => "error", "message" => $zThis->value("You do not have permission for this."))));
            }
            $done = zTemplate::makeSiteTheme((int) $data["siteTheme"]);
            if ($done === true) {
                zStyle::rebuild();
            }
            die(json_encode($done === true
                ? array("type" => "success", "message" => $zThis->value("Change has been made."))
                : array("type" => "error", "message" => $zThis->value($done))));
        }

        // give a template a folder name (administrators only: it moves files)
        if (!empty($data) && isset($data["renameTemplate"])) {
            $zThis = $zSmarty->tpl_vars["zThis"]->value;
            if ($zUser->id_rank !== "1") {
                die(json_encode(array("type" => "error", "message" => $zThis->value("You do not have permission for this."))));
            }
            $renamed = zTemplate::rename((int) $data["renameTemplate"], isset($data["folder"]) ? $data["folder"] : "");
            if ($renamed === true) {
                zStyle::rebuild();
                die(json_encode(array("type" => "success", "message" => $zThis->value("Change has been made."))));
            }
            die(json_encode(array("type" => "error", "message" => $zThis->value($renamed))));
        }
    }
}
