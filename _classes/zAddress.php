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
if (strpos("$_SERVER[REQUEST_URI]", "zAddress.php") !== false) {
    header("location: index.php");
}

class zAddress {
    public $id;
    public $name;
    public $phone;
    public $address;
    public $line_1;
    public $line_2;
    public $country;
    public $city;
    public $zip_code;

    # construct the object.
    public function __construct($id_address = NULL) {
        # get the database.
        $db = zDB::get();

        $this->id = $id_address;

        # let us get the data for the current zAddress from the database.
        $query = $db->select("SELECT * FROM zAddresses WHERE id_address = $id_address");

        # assign all properties.
        if (!empty($query)) {
            $this->name = $query[0]["name"];
            # HTML: the two lines, escaped, one under the other
            $this->address = htmlspecialchars((string) $query[0]["address_line_1"]) . "<br>" . htmlspecialchars((string) $query[0]["address_line_2"]);
            $this->line_1 = $query[0]["address_line_1"];
            $this->line_2 = $query[0]["address_line_2"];
            $this->country = $query[0]["country"];
            $this->city = $query[0]["city"];
            $this->zip_code = $query[0]["zip_code"];
            $this->phone = $query[0]["phone"];
        }
    }
}
