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
if (strpos("$_SERVER[REQUEST_URI]", "zFeature.php") !== false) {
    header("location: index.php");
}

class zOrder {
    # id of the zOrder.
    public $id;
    public $language;

    public $date;
    public $dates;
    public $payment_date;

    public $id_status;
    public $id_page;
    public $id_user;
    public $id_address;
    public $id_payment_method;

    public $price1;
    public $price2;
    public $price1_raw;
    public $price2_raw;
    public $currency;

    public $key;

    # construct the object.
    public function __construct($id_order = NULL, $id_lang = 1) {
        # get the database.
        $db = zDB::get();
        $z = new z(1);
        $zTools = new zTools();
        $cur_sep = $z->eCommerce_currency_thousands_separator;
        $cur_dec = $z->eCommerce_currency_decimals;
        $cur_dep = $z->eCommerce_currency_decimal_point;

        $this->id = $id_order;
        $this->language = new zLanguage($id_lang);
        $id_lang = $this->language->id;

        # let us get the data for the current zOrder from the database.
        $query = $db->select("SELECT * FROM zOrders WHERE id_order = $id_order");

        # assign all properties.
        if (!empty($query)) {
            $this->date = date($z->eCommerce_date_format_php, strtotime($query[0]["order_date"]));
            $this->payment_date = date($z->eCommerce_date_format_php, strtotime($query[0]["payment_date"]));
            
            $dates = explode(";", $query[0]["dates"]);
            foreach ($dates as $key => $value) {
                $dates[$key] = date($z->eCommerce_date_format_php, strtotime($value));
            }
            $this->dates = $dates;

            $this->id_status = $query[0]["id_status"];
            $this->id_page = $query[0]["id_page"];
            $this->id_user = $query[0]["id_user"];
            $this->id_address = $query[0]["id_address"];
            $this->id_payment_method = $query[0]["id_payment_method"];

            $this->price1 = number_format(intval($query[0]["price1"]), $cur_dec, $cur_dep, $cur_sep);
            $this->price1_raw = $query[0]["price1"];
            $this->price2 = number_format(intval($query[0]["price2"]), $cur_dec, $cur_dep, $cur_sep);
            $this->price2_raw = $query[0]["price2"];
            $this->currency = $zTools->zToolsGetCurrencyByName($query[0]["currency"]);
            $this->key = $query[0]["reference_key"];
        }
    }

    public function zOrderGetFeatures() {
        $db = zDB::get();
        $result = array();

        $total = $db->select("SELECT * FROM zOrdersFeatures WHERE id_order = '$this->id' ORDER BY id_feature");

        if (!empty($total)) {
            foreach ($total as $value) {
                array_push($result, new zFeature($value["id_feature"], $this->language->id, $this->id_page, $value["data"]));
            }
        }

        return $result;
    }

    public function zOrderGetUser() {
        $db = zDB::get();
        $data = array("id_user" => $this->id_user);

        $page = new zUser($data);

        return $page;
    }

    public function zOrderGetPage() {
        $db = zDB::get();

        $page = new zPage($this->id_page, $this->language->id);

        return $page;
    }

    public function zOrderGetAddress() {
        $db = zDB::get();

        $page = new zAddress($this->id_address, $this->language->id);

        return $page;
    }

    public function zOrderGetStatus() {
        $db = zDB::get();

        $page = new zStatus($this->id_status, $this->language->id);

        return $page;
    }

    public function zOrderGetPaymentMethod() {
        $db = zDB::get();

        $page = new zPaymentMethod($this->id_payment_method, $this->language->id);

        return $page;
    }
}
