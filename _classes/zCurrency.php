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
if (strpos("$_SERVER[REQUEST_URI]", "zCurrency.php") !== false) {
    header("location: index.php");
}

class zCurrency {
    public $id;
    public $name;
    public $icon;
    public $fontawesome;

    # construct the object.
    public function __construct($id_currency = NULL) {
        # get the database.
        $db = zDB::get();

        $this->id = $id_currency;

        # let us get the data for the current zCurrency from the database.
        $query = $db->select("SELECT * FROM zCurrencies WHERE id_currency = $id_currency");

        # assign all properties.
        if (!empty($query)) {
            $this->name = $query[0]["name"];
            $this->icon = $query[0]["icon"];
            $this->fontawesome = $query[0]["fontawesome"];
        }
    }
}
