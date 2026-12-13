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
        $zThis = $zSmarty->tpl_vars["zThis"]->value;
        $zUserTools = $zSmarty->tpl_vars["zUserTools"]->value;

        $zContent = $zSmarty->tpl_vars["zContent"]->value;

        $email = isset($_GET["email"]) ? $_GET["email"] : (isset($data["email"]) ? $data["email"] : null);
        $token = isset($_GET["token"]) ? $_GET["token"] : (isset($data["token"]) ? $data["token"] : null);
        
        if (!empty($data) && isset($email)) {
            $result = array();

            // email comes from the request: escape it (SQL injection)
            $checkForUser = zDB::get()->select("SELECT * FROM zUsers WHERE email = '" . zDB::get()->trim((string) $email) . "'");
            $zUser = new zUser(!empty($checkForUser) ? $checkForUser[0] : null);

            if (isset($token)) {
                // the link is valid only with the token of this user, before it expires, once
                $user_token = $checkForUser ? $zUser->zUserGetToken() : null;
                $validToken = is_string($token) && $token !== "" && is_string($user_token) && $user_token !== "" && hash_equals($user_token, $token);

                if ($validToken) {
                    $zSmarty->assign("changeToken", $user_token);
                }

                if (isset($data["password"]) && isset($data["confirm_password"]) && !$validToken) {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("This link is not valid or has expired.");
                } elseif (isset($data["password"]) && isset($data["confirm_password"])) {
                    $data["id_user"] = $zUser->id;
                    $data["password"] = $zUser->password;
                    $data["password_new"] = $data["confirm_password"];
                    try {
                        $send = $zUserTools->zUserChangePassword($data);
                        if ($send) {
                            $update_token = zDB::get()->execute("UPDATE zUsers SET token = '', token_expire = CURRENT_TIMESTAMP WHERE id_user = '" . (int) $zUser->id . "'");
                            $result["type"] = "success";
                            $result["message"] = $zThis->value("Password updated.");
                        }
                    } catch (Exception $e) {
                        $result["type"] = "error";
                        $result["message"] = $e->getMessage();
                    }
                }
            } else {
                if ($checkForUser) {
                    $zUser->zUserUpdateToken();

                    $link = $zContent->srcFull["_main"] . "_admin/forgot/index.php?email=" . rawurlencode($zUser->email) . "&token=" . rawurlencode($zUser->token);
                    $sent = zMailer::send($zUser->email, $zThis->value("Password Renew Link"), zMailer::layout(
                        $zThis->value("Password Renew Link"),
                        "<p>" . htmlspecialchars($zThis->value("Hello"), ENT_QUOTES, "UTF-8") . ",</p><p>"
                            . htmlspecialchars($zThis->value("You requested to change your password, if this is not your doing, you can dismiss this e-mail."), ENT_QUOTES, "UTF-8")
                            . "</p><p>" . zMailer::button($link, $zThis->value("Change my password")) . "</p>",
                        $z->name, null, $zContent->language->iso_code
                    ), null, $z->name);

                    if ($sent === true) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("A renew link has been sent to your e-mail.");
                    } else {
                        $result["type"] = "error";
                        $result["message"] = $zThis->value("Message could not be sent. Mailer Error: ") . $sent;
                    }
                } else {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("No account found for this e-mail.");
                }
            }

            die(json_encode($result));
        }
    }
}
