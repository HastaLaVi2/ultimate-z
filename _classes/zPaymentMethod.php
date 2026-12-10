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
if (strpos("$_SERVER[REQUEST_URI]", "zPaymentMethod.php") !== false) {
    header("location: index.php");
}

class zPaymentMethod {
    # id of the zPaymentMethod.
    public $id;

    # name of the zPaymentMethod.
    public $name;

    public $is_active;

    public $has_link;

    public $prefs;

    # construct the object.
    public function __construct($id_payment_method = NULL, $id_lang = 1) {
        # get the database.
        $db = zDB::get();

        $this->id = $id_payment_method;

        # let us get the data for the current zFeature from the database.
        $query = $db->select("SELECT * FROM zPaymentMethods WHERE id_payment_method = $id_payment_method");

        # assign all properties.
        if (!empty($query)) {
            $this->is_active = $query[0]["is_active"];
            $this->has_link = $query[0]["has_link"];
            $this->prefs = json_decode($query[0]["prefs"], true);
        }

        # get the data of the zFeature for the given zLanguage from the database.
        $query_n = $db->select("SELECT * FROM zPaymentMethods_tr WHERE id_payment_method = '$this->id' AND id_lang = '$id_lang'");

        # assign the properies.
        $this->name = $query_n[0]["value"];
    }
}
