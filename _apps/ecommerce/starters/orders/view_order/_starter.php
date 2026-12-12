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
        $zUser = $zSmarty->tpl_vars["zUser"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;
        $zOrderTools = $zSmarty->tpl_vars["zOrderTools"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        if ($z->eCommerce !== "enabled") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=404");
        }

        if (isset($_GET["id_order"])) {
            $zOrder = new zOrder($_GET["id_order"], $zContent->language->id);
            $zSmarty->assign("zOrder", $zOrder);
        }

        if (!empty($data)) {
            $result = array();

            if (isset($data["form_type"]) && ($data["form_type"] == "send-payment-link")) {
                $type = substr($data["link"], 0, 4) === "http" ? "link" : "text";

                $text = htmlspecialchars($zThis->value("Thank you for your interest in us. Here's your down-payment information. If this is not your doing, you can dismiss this e-mail."), ENT_QUOTES, "UTF-8");
                $payment = $type == "link"
                    ? zMailer::button(trim($data["link"]), $zThis->value("Click here")) . " " . htmlspecialchars($zThis->value("to make your payment"), ENT_QUOTES, "UTF-8") . "."
                    : nl2br(htmlspecialchars(trim($data["link"]), ENT_QUOTES, "UTF-8"));
                $logo = file_exists($zContent->src["media"] . "/logo_mail.png") ? $zContent->srcFull["media"] . "/logo_mail.png" : null;

                $sent = zMailer::send($data["email"], $zThis->value("Your Payment Information"), zMailer::layout(
                    $zThis->value("Your Payment Information"),
                    "<p>" . htmlspecialchars($zThis->value("Hello"), ENT_QUOTES, "UTF-8") . ",</p><p>" . $text . "</p><p>" . $payment . "</p>",
                    $z->name, $logo, $zContent->language->iso_code
                ), null, $z->name);

                if ($sent === true) {
                    $result["type"] = "success";
                    $result["message"] = $zThis->value("Mail has been sent.");
                } else {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("Message could not be sent. Mailer Error: ") . $sent;
                }
            }

            if (isset($data["form_type"]) && ($data["form_type"] == "update-order")) {
                try {
                    $data = $zOrderTools->zOrderUpdate($data);
                    if ($data) {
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
