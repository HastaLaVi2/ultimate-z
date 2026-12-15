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

    # a helper of the site: zSite_<name>($this, ...) from _config/site.php
    public function __call($name, $arguments) {
        $function = "zSite_" . $name;
        if (!function_exists($function)) {
            throw new BadMethodCallException("Call to undefined method zPageStarter::" . $name . "(); define " . $function . "() in _config/site.php");
        }
        return $function($this, ...$arguments);
    }

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $zContent = $zSmarty->tpl_vars["zContent"]->value;

        // the category of the main menu: 1, or SITE_MAIN_MENU_CATEGORY from _config/site.php
        $mainMenu = new zCategory(defined("SITE_MAIN_MENU_CATEGORY") ? (int) SITE_MAIN_MENU_CATEGORY : 1, $zContent->language->id);
        $mainMenuPages = $mainMenu->zCategoryGetPages($zContent->language->id);
        $zSmarty->assign("mainMenu", $mainMenuPages);

        // themes can call their own helpers on it: {$zPageStarter->name(...)} runs zSite_name($starter, ...)
        // of _config/site.php
        $zSmarty->assign("zPageStarter", $this);

        $contact_page = new zPage(1002, $zContent->language->id);
        $zSmarty->assign("contact", $contact_page);

        $z = $zSmarty->tpl_vars["z"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;
        $zUser = isset($zSmarty->tpl_vars["zUser"]) ? $zSmarty->tpl_vars["zUser"]->value : null;

        // favorite products: of the member, or in a cookie for visitors
        $favorites = $zUser ? $zUser->favorites
            : (isset($_COOKIE["zFavorites-" . $z->key]) ? explode(";", (string) $_COOKIE["zFavorites-" . $z->key]) : array());
        $zSmarty->assign("zFavorites", array_values(array_filter(array_map("intval", (array) $favorites))));

        if (empty($data) || !isset($data["form_type"])) {
            return;
        }

        // the heart on a product
        if ($data["form_type"] == "change-favorite") {
            (new zUserTools())->zUserUpdateFavorites(array(
                "id_user" => $zUser ? $zUser->id : "",
                "id_page" => (int) (isset($data["id_page"]) ? $data["id_page"] : 0),
                "operation" => isset($data["operation"]) && $data["operation"] == "plus" ? "plus" : "minus",
            ), $z->key);
            die("1");
        }

        // the search box in the header: up to 6 products or pages, as JSON
        if ($data["form_type"] == "search-suggest") {
            $result = array();
            $text = trim((string) (isset($data["value"]) ? $data["value"] : ""));
            if (mb_strlen($text) >= 2) {
                $pages = (new zPageTools())->zPageSearchByName($zContent->language->id, false, true, "front", $text, array(0, 6));
                foreach (is_array($pages) ? $pages : array() as $page) {
                    if (is_object($page) && $page->id > 1000) {
                        $image = $page->zPageGetCoverImage($zContent->language->id);
                        $result[] = array(
                            "name" => $page->name,
                            "url" => $zContent->srcFull["main"] . ltrim($page->url, "/"),
                            "image" => $image ? $zContent->srcFull["media"] . "/" . $image : "",
                        );
                    }
                }
            }
            header("Content-Type: application/json; charset=UTF-8");
            die(json_encode($result));
        }

        // the contact form holder: the message goes to the administrators by e-mail
        if ($data["form_type"] == "contact-message") {
            $name = trim((string) (isset($data["name"]) ? $data["name"] : ""));
            $email = trim((string) (isset($data["email"]) ? $data["email"] : ""));
            $message = trim((string) (isset($data["message"]) ? $data["message"] : ""));
            header("Content-Type: application/json; charset=UTF-8");
            // "website" is a hidden field: only robots fill it
            if (!empty($data["website"])) {
                die(json_encode(array("type" => "success", "message" => $zThis->value("Your message has been sent."))));
            }
            if ($name === "" || $message === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($message) > 5000) {
                die(json_encode(array("type" => "error", "message" => $zThis->value("The information is missing."))));
            }
            $admins = zDB::get()->select("SELECT email FROM zUsers WHERE id_rank = '1' AND email <> '' ORDER BY id_user LIMIT 1");
            $to = !empty($admins) ? $admins[0]["email"] : "";
            $e = function ($text) { return htmlspecialchars($text, ENT_QUOTES, "UTF-8"); };
            $sent = $to ? zMailer::send($to, $zThis->value("New message from the website"), zMailer::layout(
                $zThis->value("New message from the website"),
                "<p><b>" . $e($name) . "</b> &lt;" . $e($email) . "&gt;</p><p>" . nl2br($e($message)) . "</p>",
                $z->name, null, $zContent->language->iso_code
            ), null, $z->name) : "no administrator e-mail";
            die(json_encode($sent === true
                ? array("type" => "success", "message" => $zThis->value("Your message has been sent."))
                : array("type" => "error", "message" => $zThis->value("Message could not be sent. Mailer Error: ") . $sent)));
        }
    }
}
