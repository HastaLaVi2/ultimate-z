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

class zFeature {
    # id of the zFeature.
    public $id;
    public $id_page;

    # name of the zFeature.
    public $name;

    # type of the zFeature.
    public $type;

    # can this zFeature have multiple values?
    public $multiple;

    # if the type of zFeature is option.
    public $options;

    # data for a product of the zFeature.
    public $data;
    public $dataWithCurrency;

    public $same;
    public $currency;
    public $number;
    public $url;

    # the sort order of the zFeature.
    public $sort;

    # construct the object.
    public function __construct($id_feature = NULL, $id_lang = NULL, $id_page = NULL, $data = NULL, $query_exists = NULL) {
        # get the database.
        $db = zDB::get();
        $z = new z(1);
        $zTools = new zTools();
        $cur_sep = $z->eCommerce_currency_thousands_separator;
        $cur_dec = $z->eCommerce_currency_decimals;
        $cur_dep = $z->eCommerce_currency_decimal_point;

        $this->id = $id_feature;

        if ($id_page) {
            $this->id_page = $id_page;
        }

        if (isset($query_exists)) {
            $query = array();
            $query[0] = $query_exists;
        } else {
            # let us get the data for the current zFeature from the database.
            $query = $db->select("SELECT * FROM zFeatures WHERE id_feature = $id_feature");
        }

        # assign all properties.
        if (!empty($query)) {
            $this->type = $query[0]["type"];
            $this->multiple = $query[0]["multiple"];
            $this->currency = $zTools->zToolsGetCurrencyByName($query[0]["currency"]);
            $this->number = explode(";", $query[0]["number"]);
            $this->sort = $query[0]["sort"];
            $this->url = $query[0]["url"];
        }

        if ($this->type == "date" || $this->type == "daterange" || $this->type == "option" || $this->type == "checklist") {
            $this->same = true;
        }
        
        if (isset($query_exists)) {
            $query_n = array();
            $query_n[0] = $query_exists;
        } else {
            # get the data of the zFeature for the given zLanguage from the database.
            $query_n = $db->select("SELECT * FROM zFeatures_tr WHERE id_feature = '$this->id' AND id_lang = '$id_lang'");

            if (empty($query_n)) {
                # if our query returned empty, this means we do not have a zLanguage id.
                # then use the default zLanguage: English.
                $query_n = $db->select("SELECT * FROM zFeatures_tr WHERE id_feature = '$this->id' AND id_lang = '1'");
            }
        }

        # assign the properies.
        $this->name = isset($query_exists) ? $query_n[0]["name"] : $query_n[0]["value"];

        # collect the options data
        $this->options = explode(";", $query_n[0]["options"]);

        if (isset($query_exists)) {
            $query_p1 = array();
            $query_p1[0] = $query_exists;
        } else {
            # get the data that only used on a spesific zPage from the database.
            $query_p1 = $db->select("SELECT * FROM zProductFeatures WHERE id_feature = '$this->id' AND id_page = '$id_page'");
        }

        if (!empty($query_p1)) {
            if (isset($query_exists)) {
                $query_p2 = array();
                $query_p2[0] = $query_exists;
            } else {
                $id_product_feature = $query_p1[0]["id_product_feature"];
                # now, get the zLanguage-related data that only used on a spesific zPage from the database.
                $query_p2 = $db->select("SELECT * FROM zProductFeatures_tr WHERE id_product_feature = '$id_product_feature' AND id_lang = '$id_lang'");
            }
            if (!empty($query_p2)) {
                if ($this->type == "daterange" || $this->type == "checklist" || $this->multiple) {
                    $this->data = explode(";", $query_p2[0]["value"]);
                } else {
                    $this->data = $query_p2[0]["value"];
                }
            }
        }

        if (isset($data)) {
            $this->data = $data;
        }

        if (isset($this->data)) {
            if (gettype($this->data) == "array") {
                if ($this->type == "currency") {
                    $this->dataWithCurrency = $this->data;
                    foreach ($this->data as $key => $value) {
                        $this->dataWithCurrency[$key] = $this->currency->icon . " " . number_format(intval($value), $cur_dec, $cur_dep, $cur_sep);
                    }
                }
                if ($this->type == "daterange") {
                    foreach ($this->data as $key => $value) {
                        $this->data[$key] = date($z->eCommerce_date_format_php, strtotime($value));
                    }
                }
            } else {
                if ($this->type == "currency") {
                    $this->dataWithCurrency = $this->currency->icon . " " . (is_numeric($this->data) ? number_format($this->data, $cur_dec, $cur_dep, $cur_sep) : $this->data);
                }
                if ($this->type == "date") {
                    $this->data = date($z->eCommerce_date_format_php, strtotime($this->data));
                }
            }
        }
    }

    public function zFeatureAvailableDates($id_lang = 1) {
        $db = zDB::get();
        $z = new z(1);
        $order_dates = array();
        $available_dates = array();
        $state = "odd";
        $orders = array();

        $total = $db->select("SELECT * FROM zOrders WHERE id_page = '$this->id_page'");
        if (!empty($total)) {
            foreach ($total as $o) {
                $id_order = $o["id_order"];
                $order = new zOrder($id_order, $id_lang);
                $orders[] = $order;
            }
        }

        if (!empty($orders)) {
            foreach ($orders as $order) {
                $date_range = $this->dateRange($order->dates[0], $order->dates[1], "+1 day", $z->eCommerce_date_format_php);
                $status = $order->zOrderGetStatus();

                foreach ($date_range as $item) {
                    if (!$status->available) {
                        array_push($order_dates, $item);
                    }
                }
            }
        }

        foreach ($this->data as $k => $data) {
            if ($state == "odd") {
                $date_range = $this->dateRange($data, $this->data[$k+1], "+1 day", $z->eCommerce_date_format_php);
                foreach ($date_range as $item) {
                    if (!in_array($item, $order_dates)) {
                        array_push($available_dates, $item);
                    }
                }
            }
            $state = ($state == "even" ? "odd" : "even");
        }

        return $available_dates;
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
