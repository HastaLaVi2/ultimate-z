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
        $zThis = $zSmarty->tpl_vars["zThis"]->value;
        $z = $zSmarty->tpl_vars["z"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;

        if ($zUser->id_rank !== "1") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        $version = "0.4.7";

        // for the template: version and e-mail settings (never the password)
        $mailSettings = zMailer::settings();
        $mailSettings["has_password"] = $mailSettings["password"] !== "";
        unset($mailSettings["password"]);
        $zSmarty->assign("zVersion", $version);
        $zSmarty->assign("zMail", $mailSettings);

        if(!empty($data)) {
            $result = array();

            // Software Update: is there a newer release on GitHub?
            if (isset($data["checkUpdate"])) {
                try {
                    $check = (new zUpdate())->check();
                    $result["type"] = "success";
                    $result["message"] = $check["available"]
                        ? sprintf($zThis->value("ultimate Z %s is available. You have %s."), $check["latest"], $check["current"])
                        : $zThis->value("ultimate Z is up to date.");
                } catch (\Throwable $e) {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value($e->getMessage());
                }
            }

            // Software Update: download, check the signature and install the latest release
            if (isset($data["updateSite"])) {
                try {
                    $update = (new zUpdate())->install();
                    $result["type"] = "success";
                    $result["message"] = !empty($update["uptodate"])
                        ? $zThis->value("ultimate Z is up to date.")
                        : sprintf($zThis->value("ultimate Z is updated from %s to %s."), $update["from"], $update["to"]);
                } catch (\Throwable $e) {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value($e->getMessage());
                }
            }

            // E-mail: SMTP settings
            if (isset($data["mailSettings"])) {
                if (zMailer::save($data)) {
                    $result["type"] = "success";
                    $result["message"] = $zThis->value("Change has been made.");
                } else {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("Change has failed.");
                }
            }

            // E-mail: send a test message to the logged in administrator
            if (isset($data["mailTest"])) {
                $sent = zMailer::send($zUser->email, $zThis->value("Test e-mail"), zMailer::layout(
                    $zThis->value("Test e-mail"),
                    "<p>" . htmlspecialchars($zThis->value("The e-mail settings of your site work."), ENT_QUOTES, "UTF-8") . "</p>",
                    $z->name, null, $zContent->language->iso_code
                ), null, $z->name);
                $result["type"] = $sent === true ? "success" : "error";
                $result["message"] = $sent === true
                    ? sprintf($zThis->value("A test e-mail has been sent to %s."), $zUser->email)
                    : $zThis->value("Message could not be sent. Mailer Error: ") . $sent;
            }

            if (isset($data["clearCache"])) {
                zStyle::rebuild();
                $directoryPath = $zContent->src["main"] . "_templates/cache";
                $fileToKeep = $zContent->src["main"] . "_templates/cache/index.php";

                if (is_dir($directoryPath)) {
                    foreach (array_filter(glob($directoryPath . "/*"), "file_exists") as $file) {
                        if ($file != $fileToKeep) {
                            unlink($file);
                        }
                    }
                }

                $directoryPath = $zContent->src["main"] . "_scripts/smarty/cache";
                $fileToKeep = $zContent->src["main"] . "_scripts/smarty/cache/index.php";

                if (is_dir($directoryPath)) {
                    foreach (array_filter(glob($directoryPath . "/*"), "file_exists") as $file) {
                        if ($file != $fileToKeep) {
                            unlink($file);
                        }
                    }
                }

                $result["type"] = "success";
                $result["message"] = $zThis->value("Caches have been cleared.");
            }

            // membership on the site (log in, sign up, account)
            if (isset($data["membership"])) {
                $members = isset($data["members"]) && $data["members"] == "enabled" ? "enabled" : "";
                if (zDB::get()->execute("UPDATE z SET members = '$members' WHERE id_z = '1'")) {
                    $result["type"] = "success";
                    $result["message"] = $zThis->value("Change has been made.");
                } else {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("Change has failed.");
                }
            }

            if (isset($data["e_commerce"])) {
                $eCommerce = $data["eCommerce"];
                $settings = array(
                    "type" => $data["type"],
                    "national_id" => isset($data["national_id"]) ? "1" : "0",
                    "maximum_products" => $data["maximum_products"],
                    "pagination_type" => $data["pagination_type"]
                );
                $eCommerce_settings = json_encode($settings);

                $query = "UPDATE z SET e_commerce = '$eCommerce', e_commerce_settings = '$eCommerce_settings' WHERE id_z = '1';";
                if (zDB::get()->execute($query)) {
                    $result["type"] = "success";
                    $result["message"] = $zThis->value("Change has been made.");
                } else {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("Change has failed.");
                }
            }

            if (isset($data["time_currency"])) {
                $settings = array(
                    "date_format_php" => explode(";", $data["date_format"])[0],
                    "date_format_js" => explode(";", $data["date_format"])[1],
                    "currency_thousands_separator" => $data["currency_thousands_separator"],
                    "currency_decimals" => $data["currency_decimals"],
                    "currency_decimal_point" => $data["currency_decimal_point"]
                );
                $time_currency = json_encode($settings);

                $query = "UPDATE z SET time_currency = '$time_currency' WHERE id_z = '1';";
                if (zDB::get()->execute($query)) {
                    $result["type"] = "success";
                    $result["message"] = $zThis->value("Change has been made.");
                } else {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("Change has failed.");
                }
            }

            if (isset($data["preferences"])) {
                $error_page = $data["error_page"];
    			$site_name = $data["site_name"];
    			$status = $data["enabledSite"];
    			$disabledLangs = $data["languages"];
    			$login_type = $data["login_type"];
                if (!isset($error_page))$error_page = "disabled";
                if (!isset($status))$status = "disabled";

                $query = "UPDATE zLanguages SET disabled = '1';";
                if (!empty($disabledLangs)) {
                    foreach ($disabledLangs as $id_lang) {
                        $query .= "UPDATE zLanguages SET disabled = '0' WHERE id_lang = '$id_lang';";
                    }
                }
    			$query .= "UPDATE z SET
                    name = '$site_name',
                    status = '$status',
                    error = '$error_page',
                    login_type = '$login_type' WHERE id_z = '1';";
                if (zDB::get()->execute($query)) {
                    $result["type"] = "success";
                    $result["message"] = $zThis->value("Change has been made.");
                } else {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("Change has failed.");
                }
            }

            die(json_encode($result));
		}
    }
}
