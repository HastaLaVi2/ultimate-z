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

if (strpos("$_SERVER[REQUEST_URI]", "z.php") !== false) {
    header("location: index.php");
}

class z {
    # id of the Z.
    public $id;

    # name of the Z.
    public $name;

    # creation date in timestamp format.
    public $creation;

    # the cookie key.
    public $key;

    # if the website is accessible.
    # DEFAULT: enabled.
    public $status;

    # 404 zPage is enabled or not.
    # DEFAULT: enabled.
    public $error;

    # the hidden key to check the authorisation for the ultimate Z.
    public $hidden_key;

    # e-commerce?
    public $eCommerce;
    public $eCommerce_type;
    public $eCommerce_pagination;
    public $eCommerce_national_id;
    public $eCommerce_maximum_products;

    # time & currency
    public $date_js;
    public $date_php;
    public $eCommerce_date_format_js;
    public $eCommerce_date_format_php;
    public $cur_thousands_separator;
    public $cur_decimals;
    public $cur_decimal_point;
    public $eCommerce_currency_thousands_separator;
    public $eCommerce_currency_decimals;
    public $eCommerce_currency_decimal_point;

    # main template of the website?
    public $main_template;
    public $members;

    # login type for the whole ultimate Z.
    public $login_type;

    # construct the object.
    public function __construct($id_site = NULL) {
        # get the database.
        $db = zDB::get();

        # assign the id to the Z.
        $this->id = $id_site;

        # let us get the data for the current Z from the database.
        $query = $db->select("SELECT * FROM z WHERE id_z = '$this->id'");

        # assign all properties.
        if (!empty($query)) {
            $this->name = $query[0]["name"];
            $this->key = $query[0]["cookie_key"];
            $this->hidden_key = $query[0]["hidden_key"];
            $this->status = $query[0]["status"];
            $this->error = $query[0]["error"];
            $this->creation = $query[0]["create_date"];
            $this->main_template = $query[0]["main_template"];
            $this->login_type = $query[0]["login_type"];

            # membership on the site: log in, sign up, account ("enabled" or "")
            $this->members = isset($query[0]["members"]) ? $query[0]["members"] : $query[0]["e_commerce"];

            # eCommerce settings 
            $this->eCommerce = $query[0]["e_commerce"];

            # sites made by older versions may not have every setting: those get their usual value
            $settings = json_decode($query[0]["e_commerce_settings"], true);
            $settings = is_array($settings) ? $settings : array();
            $this->eCommerce_type = isset($settings["type"]) ? $settings["type"] : "product";
            $this->eCommerce_pagination = isset($settings["pagination_type"]) ? $settings["pagination_type"] : "scroll";
            $this->eCommerce_national_id = isset($settings["national_id"]) ? $settings["national_id"] : "0";
            $this->eCommerce_maximum_products = isset($settings["maximum_products"]) ? $settings["maximum_products"] : "12";

            $time_cur = json_decode($query[0]["time_currency"], true);
            $this->date_js = $time_cur["date_format_js"];
            $this->date_php = $time_cur["date_format_php"];
            $this->eCommerce_date_format_js = $time_cur["date_format_js"];
            $this->eCommerce_date_format_php = $time_cur["date_format_php"];
            $this->cur_thousands_separator = $time_cur["currency_thousands_separator"];
            $this->cur_decimals = $time_cur["currency_decimals"];
            $this->cur_decimal_point = $time_cur["currency_decimal_point"];
            $this->eCommerce_currency_thousands_separator = $time_cur["currency_thousands_separator"];
            $this->eCommerce_currency_decimals = $time_cur["currency_decimals"];
            $this->eCommerce_currency_decimal_point = $time_cur["currency_decimal_point"];
        }
    }
 }
