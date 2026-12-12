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

if (strpos("$_SERVER[REQUEST_URI]", "zBuild.php") !== false) {
    header("location: index.php");
}

class zBuild {
    # name of the zBuild.
    public $name;
    public $appRoot;

    # class name of the zBuild.
    public $active;

    # folder name of the zBuild.
    public $folder;

    # class name of the zBuild.
    public $className;

    # does this zBuild has a seperate login screen other than the zAdmin Login?
    public $secondLogin;
    # if so, which pages are bound to that login screen?
    public $pagesToBeSkipped;

    # construct the object.
    public function __construct($id_lang = NULL) {
        # get the database instance.
        $db = zDB::get();
    }

    /*
        what does it do   : this function is used to create a new build page in the database.
        returns           : PHP BOOLEAN
    */
    public function zBuildCreatePage($alldata) {
        $db = zDB::get();
        $zThis = zThis::get()->table;
        $zTools = new zTools();

        $query = "";
        $new_id = $this->zBuildGetNewId();

        if (!empty($alldata)) {
            foreach ($alldata as $data) {
                $page_names = $data["page_names"];
                $page_url = $data["page_url"];

                $query .= "INSERT INTO `zPages` (id_page, url, area, id_template, subpage, status, sort, creation_date)
                  VALUES ('$new_id', '$page_url', 'front', '0', '0', 1, '0', CURRENT_TIMESTAMP);";
        
                foreach ($page_names as $iso_code => $page_name) {
                    $lang = $zTools->zToolsGetLangByCode($iso_code);
                    $id_lang = $lang->id;
                    $query .= "INSERT INTO `zPages_tr` (id_page, id_lang, value, meta) VALUES ('$new_id', '$id_lang', '$page_name', '');";
                }

                $new_id = $new_id - 1;
            }
        }
        
        $result = $db->execute($query);

        if ($result) {
            return true;
        } else {
            throw new Exception(mysqli_error($db->conn));
        }
    }

    /*
        used on files     : {
            "__start.php"
        }
        what does it do   : get the zStarters for the current zPage.
        returns           : STRING
    */
    public function zBuildGetStarter($buildbase, $tree, $area) {
        $finalDir = $buildbase . "_starters/" . ($area == "front" ? "front" : "back");

        foreach ($tree as $dir) {
            $finalDir .= ($dir == "_admin" ? "" : ($area == "front" ? "/" : "") . $dir) . ($dir !== "" ? "/" : "/home/");
        }

        return $finalDir . "_starter.php";
    }

    #
    # internal functions
    #

    /*
        what does it do   : this function is used to get the id of the last saved build page to the database.
        returns           : INTEGER
    */
    private function zBuildGetNewId() {
        $db = zDB::get();

        $num = 999;
        $check_id_page = $db->select("SELECT * FROM zPages WHERE id_page = 999");

        while (!empty($check_id_page)) {
            $num--;
            $check_id_page = $db->select("SELECT * FROM zPages WHERE id_page = $num");
        }

        return $num;
    }
 }
