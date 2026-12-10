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
        $zOrderTools = $zSmarty->tpl_vars["zOrderTools"]->value;
        $zPage = $zSmarty->tpl_vars["zPage"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;
        $zPos = $zSmarty->tpl_vars["zPos"]->value;
        $zPosRequest = $zSmarty->tpl_vars["zPosRequest"]->value;
        $zPosFunctions = $zSmarty->tpl_vars["zPosFunctions"]->value;

        if ($z->eCommerce !== "enabled") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=404");
            // stop here: without exit the rest of the payment code kept running
            exit;
        }

        // ids come from the request: only integers may reach the queries (SQL injection)
        if (isset($_GET["id_order"])) {
            $_GET["id_order"] = (int) $_GET["id_order"];
        }
        if (isset($_GET["id_page"])) {
            $_GET["id_page"] = (int) $_GET["id_page"];
        }

        if (isset($_GET) && isset($_GET["id_order"])) {
            $zOrder = new zOrder($_GET["id_order"], $zContent->language->id);
            $zSmarty->assign("zOrder", $zOrder);
        }

        if (isset($_GET) && isset($_GET["id_page"])) {
            $zProduct = new zPage($_GET["id_page"], $zContent->language->id);
            $zSmarty->assign("zProduct", $zProduct);
        }

        if (isset($_GET) && $_GET["form_type"] == "payment_response") {
            $order = $_SESSION["order"];
            $card = $_SESSION["card"];

            $zPos->prepare($order, \Mews\Pos\Gateways\AbstractGateway::TX_PAY);
            $transaction = $zPosRequest->get("tx", \Mews\Pos\Gateways\AbstractGateway::TX_PAY);

            // Ödeme tamamlanıyor,
            // Ödeme modeli (3D Secure, 3D Pay, 3D Host, Non Secure) $account tarafında belirlenir.
            // $card değeri Non Secure modelde ve Vakıfbank için 3DPay ve 3DSecure ödemede zorunlu.
            try {
                if ($zPos->getAccount()->getModel() === \Mews\Pos\Gateways\AbstractGateway::MODEL_NON_SECURE
                    && \Mews\Pos\Gateways\AbstractGateway::TX_POST_PAY !== $transaction
                ) {
                    //bu asamada $card regular/non secure odemede lazim.
                    $zPos->payment($card);
                } else {
                    $zPos->payment();
                }

                // Ödeme başarılı mı?
                $zPos->isSuccess();
                $response = $zPos->getResponse();
                if (isset($response["md_error_message"])) {
                    $response["error_message"] = $response["md_error_message"];
                } else {
                    $zOrderTools->zOrderAfterPayment($zPos->getResponse(), 3);
                }

                //
                $id_order = new zOrder($_GET["id_order"], $zContent->language->id);
                $id_page = $id_order->id_page;
                $dates = $this->dateRange($id_order->dates[0], $id_order->dates[1]);

                $check = zDB::get()->select("SELECT * FROM zAvailability WHERE id_page = '$id_page'");

                if (!empty($check)) {
                    $available = explode(";", $check[0]["available"]);
                    $not_available = explode(";", $check[0]["not_available"]);

                    foreach ($dates as $date) {
                        if (!in_array($date, $not_available)) {
                            array_push($not_available, $date);
                        }
    
                        foreach ($available as $key => $value) {
                            if ($value == $date) {
                                unset($available[$key]);
                            }
                        }
                    }

                    $available = ltrim(implode(";", $available), ";");
                    $not_available = ltrim(implode(";", $not_available), ";");
                    $result = zDB::get()->execute("UPDATE `zAvailability` SET `available` = '$available', `not_available` = '$not_available' WHERE id_page = '$id_page';");
                } else {
                    $not_available = array();
                    foreach ($dates as $date) {
                        array_push($not_available, $date);
                    }                    
                    $not_available = ltrim(implode(";", $not_available), ";");
                    $result = zDB::get()->execute("INSERT INTO `zAvailability` (`id_page`, `available`, `not_available`) VALUES ('$id_page', '', '$not_available');");
                }
                //

                // response içeriği için /examples/template/_payment_response.php dosyaya bakınız.
                $zSmarty->assign("payment_response", $response);
            } catch (Mews\Pos\Exceptions\HashMismatchException $e) {
                // todo
            }
        } else {
            if (!empty($data)) {
                $zUsers = $zUserTools->zUserGetUsers();
                $zUsernames = $zUserTools->zUserGetUsernames();
    
                if (isset($data["form_type"]) && $data["form_type"] == "payment") {
                    try {
                        $formData = $zPosFunctions->getNewOrder(
                            $data,
                            $zPos,
                            $zPosRequest, 
                            rtrim($zContent->srcFull["_main"], "/") . $zPage->url . "/?form_type=payment_response&id_order=" . $data["id_order"],
                            rtrim($zContent->srcFull["_main"], "/") . $zPage->url . "/?form_type=payment_response&id_order=" . $data["id_order"]
                        );
                        die (json_encode($formData));
                    } catch (\Throwable $e) {
                        die ("ERROR" . $e->getMessage());
                    }
                }
    
                if (isset($data["form_type"]) && $data["form_type"] == "alreadyexist" && $data["user"]) {
                    die (in_array($data["user"], $zUsernames) ? "false" : "true");
                } else if (isset($data["form_type"]) && $data["form_type"] == "alreadyexist" && $data["name"] && $data["surname"]) {
                    die (in_array($data["name"] . " " . $data["surname"], $zUsers) ? "false" : "true");
                }

                if (isset($data["form_type"]) && $data["form_type"] == "user-create") {
                    try {
                        $result = $zUserTools->zUserCreate($data);
                        $username = $data["username"];
                        $check = zDB::get()->select("SELECT * FROM zUsers WHERE username = '$username'");
                        $data["id_user"] = $check[0]["id_user"];
                        $result = $zUserTools->zUserAddressUpdate($data);
                        $id_user = $data["id_user"];
                        $check = zDB::get()->select("SELECT * FROM zAddresses WHERE id_user = '$id_user'");
                        $data["id_address"] = array($check[0]["id_address"]);
                        $result = $zOrderTools->zOrderUpdate($data);
                        if ($result) {
                            die ($zThis->value("Change has been made."));
                        }
                    } catch (Exception $e) {
                        die ("ERROR" . $e->getMessage());
                    }
                } else {
                    try {
                        $data = $zOrderTools->zOrderUpdate($data);
                        if ($data) {
                            die ($zThis->value("Change has been made."));
                        }
                    } catch (Exception $e) {
                        die ("ERROR" . $e->getMessage());
                    }
                }
            }
        }
    }

    private function dateRange($first, $last, $step = "+1 day", $format = "m/d/Y") {
        $dates = [];
        $current = strtotime($first);
        $last = strtotime($last);

        while ($current <= $last) {
            $dates[] = date($format, $current);
            $current = strtotime($step, $current);
        }

        return $dates;
    }
}
