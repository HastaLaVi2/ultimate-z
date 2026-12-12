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
if (strpos("$_SERVER[REQUEST_URI]", "zOrderTools.php") !== false) {
    header("location: index.php");
}

class zOrderTools {

    public function zOrderUpdate(array $data) {
        $db = zDB::get();
        $zThis = zThis::get();
        $zTools = new zTools();

        $query = "";

        if (!empty($data)) {
            // every value is cast or escaped before it reaches a query (SQL injection)
            $first = function ($value) { return is_array($value) ? reset($value) : $value; };
            $text = function ($key) use ($data, $db) {
                return isset($data[$key]) && !is_array($data[$key]) && $data[$key] !== "" ? $db->trim((string) $data[$key]) : null;
            };

            $id_order = isset($data["id_order"]) ? (int) $data["id_order"] : 0;
            $id_page = isset($data["id_page"]) ? (int) $data["id_page"] : 0;
            $id_user = isset($data["id_user"]) ? (int) $data["id_user"] : 0;
            $id_address = isset($data["id_address"]) ? (int) $first($data["id_address"]) : 0;
            $id_payment_method = isset($data["id_payment_method"]) ? (int) $first($data["id_payment_method"]) : 0;
            $id_status = !empty($data["id_status"]) ? (int) $data["id_status"] : 1;

            $features = array();
            foreach (isset($data["features"]) && is_array($data["features"]) ? $data["features"] : array() as $id_feature => $value) {
                $features[(int) $id_feature] = $db->trim(is_array($value) ? implode(";", $value) : (string) $value);
            }

            $dates = isset($data["dates"]) ? $data["dates"] : null;
            $dates_for = is_array($dates) ? $db->trim(implode(";", $dates)) : ($dates !== null ? $db->trim((string) $dates) : "");
            $dates = $dates !== null ? $dates_for : null;
            $payment_date = $text("payment_date");

            $price1 = isset($data["price1"]) && is_numeric($data["price1"]) ? (float) $data["price1"] : null;
            $price2 = isset($data["price2"]) && is_numeric($data["price2"]) ? (float) $data["price2"] : null;
            $currency = (string) $text("currency");

            $key = $zTools->generateRandomString(8);

            $query = "";
            if ($id_order) {
                $order_date = isset($data["order_date"]) && $data["order_date"] !== "" ? date("Y-m-d H:i:s", strtotime((string) $data["order_date"])) : null;

                $query .= "UPDATE `zOrders` SET " .
                    (isset($payment_date) ? "`payment_date` = '$payment_date'," : "") .
                    (isset($order_date) ? "`order_date` = '$order_date'," : "") .
                    (isset($dates) ? "`dates` = '$dates'," : "") .
                    (isset($price1) ? "`price1` = '$price1'," : "") .
                    (isset($price2) ? "`price2` = '$price2'," : "") .
                    "`id_status` = '$id_status' WHERE id_order = $id_order;";
                
                foreach ($features as $id_feature => $value) {
                    $query .= "UPDATE `zOrdersFeatures` SET
                        `data` = '$value' WHERE id_order = $id_order AND id_feature = '$id_feature';";
                }
            } else {
                if ((!$id_user) || (!$id_address) || (!$id_payment_method) || (!$id_page)) {
                    throw new Exception($zThis->value("The information is missing."));
                }

                # if we are creating a zOrder, we need to set a new id to our zOrder.
                # check he last biggest number on the database.
                $check_id = $db->select("SELECT MAX(id_order) AS id_order FROM `zOrders`;");

                # plus one to that number and insert a new zOrder row.
                $id_order = $check_id[0]["id_order"] + 1;
                $query .= "INSERT INTO `zOrders` "
                    . "(`id_order`, `id_page`, `id_user`, `id_address`, `id_payment_method`, `id_status`, `payment_date`, `order_date`, `price1`, `price2`, `currency`, `dates`, `reference_key`) "
                    . "VALUES ('$id_order', '$id_page', '$id_user', '$id_address', '$id_payment_method', '$id_status', '', CURRENT_TIMESTAMP, '" . (float) $price1 . "', '" . (float) $price2 . "', '$currency', '$dates_for', '$key');";
                
                foreach ($features as $id_feature => $value) {
                    $query .= "INSERT INTO `zOrdersFeatures` (`id_order`, `id_feature`, `data`) VALUES ('$id_order', '$id_feature', '$value');";
                }
            }
            
            $result = $db->execute($query);

            if ($result) {
                return true;
            } else {
                throw new Exception($zThis->value("Cannot connect to database."));
            }
        } else {
            throw new Exception($zThis->value("The information is missing."));
        }
    }

    public function zOrderDelete(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_order = $db->trim($trimmedData["id_order"]);

            # run the query
            $query = "DELETE FROM `zOrders` WHERE id_order = '$id_order';";
            $query .= "DELETE FROM `zOrdersFeatures` WHERE id_order = '$id_order';";

            $result = $db->execute($query);

            if ($result) {
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    public function zOrderBeforePayment(array $filters, $zPage = NULL, $entered = NULL, $features = NULL, $variant_data = NULL) {
        $db = zDB::get();
        $zThis = zThis::get();
        $zPageTools = new zPageTools();

        $returnData = array();
        $id_lang = $zPage->language->id;

        $returnData["condition"] = "SUCCESS";
        $returnData["message"] = "";
        $returnData["entered"] = $filters;

        # if there are fields that needs to be filled.
        if (isset($entered) && !empty($entered)) {
            # get the id of the features that has to be filled.
            foreach ($entered as $id) {
                foreach ($filters as $id_feature => $value) {
                    # if we have a date range value entered, we might need its number of days in between.
                    $feature = $zPage->zPageGetFeature($id_lang, $id_feature);
                    if ($feature->type == "daterange") {
                        $date1 = date_create($returnData["entered"][$id_feature][0]);
                        $date2 = date_create($returnData["entered"][$id_feature][1]);
                        $returnData["entered"][$id_feature][] = date_diff($date1, $date2)->format("%a");
                    }

                    # compare the necessary feature ids with the filters.
                    if ($id_feature == $id) {
                        $filters[$id_feature] = array_filter($value);
                        if (empty($filters[$id_feature])) {
                            $returnData["condition"] = "ERROR";
                            $returnData["message"] = $zThis->value("Please fill in the fields.");
                        }
                    }
                }
            }
        }

        $data = $zPageTools->zPageGetAll($id_lang, "front", true, true, $filters);
        if (!empty($data) && $returnData["condition"] == "SUCCESS") {
            foreach ($data as $value) {
                if (intval($zPage->id) == intval($value->id)) {
                    $returnData["message"] = $zThis->value("This product is available.");
                }
            }
        }
        
        if ($returnData["message"] == "") {
            $returnData["condition"] = "ERROR";
            $returnData["message"] = $zThis->value("This product is not available.");
        }

        # if some features from the zPage are to be used for the order payment page,
        # add them to the result.
        $returnData["data"] = [];

        if (!empty($features) && isset($zPage) && $returnData["condition"] == "SUCCESS") {
            $finalFeatures = [];

            foreach ($features as $id_feature) {
                $feature = $zPage->zPageGetFeature($id_lang, $id_feature);

                if ($feature && $feature->multiple && isset($variant_data)) {
                    $feature = $zPage->zPageGetVaritionFromData($filters[$variant_data][0])->zPageGetVariationFeature($id_feature);
                }
                $finalFeatures[] = $feature;
            }

            foreach ($finalFeatures as $f) {
                $returnData["data"][$f->id] = $f->type == "currency" ? $f->dataWithCurrency : $f->data;
            }
        }

        return $returnData;
    }

    public function zOrderGetAll($id_lang = 1, $onlyAvailable = NULL, $number_of_items = NULL, $latest = NULL) {
        $db = zDB::get();

        $total = $db->select("SELECT * FROM zOrders ORDER BY id_order");

        if ($latest) {
            $total = array_reverse($total);
        }

        if ($number_of_items) {
            $total = array_slice($total, $number_of_items[0], $number_of_items[1]);
        }

        $orders = array();

        if (!empty($total)) {
            foreach ($total as $o) {
                $order = new zOrder($o["id_order"], $id_lang);

                if (isset($onlyAvailable)) {
                    if ($onlyAvailable == true && $order->zOrderGetStatus()->available) {
                        array_push($orders, $order);
                    } else if ($onlyAvailable == false && !$order->zOrderGetStatus()->available) {
                        array_push($orders, $order);
                    }
                } else {
                    array_push($orders, $order);
                }
            }
        }

        return $orders;
    }

    public function zOrderGetAllNumber() {
        $db = zDB::get();

        $total = $db->select("SELECT * FROM zOrders");

        return count($total);
    }

    public function zOrderTotalForPeriod($period = NULL, $specDate = NULL, $start = NULL) {
        $db = zDb::get();

        $result = array();
        $date = date("Y-m-d");

        if ($start) {
            $specDate = date("Y-m-d", strtotime(($specDate ? $specDate . " " : "")."-".$start." days"));
        }

        if ($specDate) {
            $date = date("Y-m-d", strtotime($specDate));
        }

        if (!$period) {
            $period = 7;
        }
        
        for ($i = 1; $i <= $period; $i++) {
            $query = $db->select("SELECT * FROM zOrders WHERE DATE_FORMAT(order_date, '%Y-%m-%d') = '$date'");
            array_push($result, count($query));
            $date = date("Y-m-d", strtotime(($specDate ? $specDate . " " : "")."-".$i." days"));
        }

        return $result;
    }

    public function zOrderGetAllPrices() {
        $db = zDB::get();
        $z = new z(1);
        $zTools = new zTools();
        $cur_sep = $z->eCommerce_currency_thousands_separator;
        $cur_dec = $z->eCommerce_currency_decimals;
        $cur_dep = $z->eCommerce_currency_decimal_point;
        $number = 0;
        
        $total = $db->select("SELECT * FROM zOrders");

        if (!empty($total)) {
            foreach ($total as $o) {
                $number = intval($number) + intval($o["price1"]);
                $currency = $o["currency"];
            }
        }

        $currency = $zTools->zToolsGetCurrencyByName($currency)->icon;

        return $currency . " " . number_format($number, $cur_dec, $cur_dep, $cur_sep);
    }

    public function zOrderGetPricesForPeriod($period = NULL, $specDate = NULL) {
        $db = zDB::get();
        $z = new z(1);
        $zTools = new zTools();
        $cur_sep = $z->eCommerce_currency_thousands_separator;
        $cur_dec = $z->eCommerce_currency_decimals;
        $cur_dep = $z->eCommerce_currency_decimal_point;
        $result = array();

        if (!$period) {
            $period = 7;
        }

        $date = date("Y-m-d");

        if ($specDate) {
            $date = date("Y-m-d", strtotime($specDate));
        }

        for ($i = 1; $i <= $period; $i++) {
            $number = 0;
            $query = $db->select("SELECT * FROM zOrders WHERE DATE_FORMAT(order_date, '%Y-%m-%d') = '$date'");
            if (!empty($query)) {
                foreach ($query as $o) {
                    $number = $number + $o["price1"];
                    $currency = $o["currency"];
                }
            }
            if (isset($currency)) {
                $currencyObject = $zTools->zToolsGetCurrencyByName($currency);
                $currency = $currencyObject ? $currencyObject->icon : $currency;
                array_push($result, $currency . " " . number_format($number, $cur_dec, $cur_dep, $cur_sep));
            }
            $date = date("Y-m-d", strtotime(($specDate ? $specDate . " " : "")."-".$i." days"));
        }

        return $result;
    }

    public function zOrderAfterPayment($data = NULL, $id_status = NULL) {
        $db = zDB::get();
        $zThis = zThis::get();

        $query = "";

        if (!empty($data)) {
            # get zOrder id from form.
            $id_order = $data["order_id"];
            $status = $data["status"];

            if ($status == "approved") {
                $query .= "UPDATE `zOrders` SET `id_status` = '$id_status' WHERE id_order = $id_order;";
            
                $result = $db->execute($query);
    
                if ($result) {
                    return true;
                } else {
                    throw new Exception($zThis->value("Cannot connect to database."));
                }
            }
        } else {
            throw new Exception($zThis->value("The information is missing."));
        }
    }
}
