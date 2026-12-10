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
if (strpos("$_SERVER[REQUEST_URI]", "zStatus.php") !== false) {
    header("location: index.php");
}

class zStatus {
    # id of the zStatus.
    public $id;

    # name of the zStatus.
    public $name;
    public $available;

    # construct the object.
    public function __construct($id_status = NULL, $id_lang = NULL) {
        # get the database.
        $db = zDB::get();

        $this->id = $id_status;

        # let us get the data for the current zStatus from the database.
        $query = $db->select("SELECT * FROM zStatuses WHERE id_status = $id_status");

        if (!empty($query)) {
            $this->available = $query[0]["available"];
        }

        # get the data of the zStatus for the given zLanguage from the database.
        $query_n = $db->select("SELECT * FROM zStatuses_tr WHERE id_status = '$this->id' AND id_lang = '$id_lang'");

        if (empty($query_n)) {
            # if our query returned empty, this means we do not have a zLanguage id.
            # then use the default zLanguage: English.
            $query_n = $db->select("SELECT * FROM zStatuses_tr WHERE id_status = '$this->id' AND id_lang = '1'");
        }

        # assign the properies.
        $this->name = $query_n[0]["value"];
    }
}
