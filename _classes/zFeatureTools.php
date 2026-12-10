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
if (strpos("$_SERVER[REQUEST_URI]", "zFeatureTools.php") !== false) {
    header("location: index.php");
}

class zFeatureTools {
    public function zFeatureGet($id_lang = NULL, $id_feature = NULL) {
        $result = new zFeature($id_feature, $id_lang);

        return $result;
    }

    /*
        used on files     : {
            "_admin/_partials/holderEdit.tpl",
            "_admin/e-commerce/features/_template.tpl",
            "_admin/layouts/pages/edit/_template.tpl",
        }
        what does it do   : this function is used to list all zFeature objects.
        returns           : PHP ARRAY
    */
    public function zFeatureGetAll($id_lang = NULL) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zFeatures ORDER BY sort");

        $result = array();

        if (!empty($query)) {
            foreach ($query as $holder) {
                array_push($result, new zFeature($holder["id_feature"], $id_lang));
            }
        }

        return $result;
    }

    public function zFeatureUpdate(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $id_feature = $data["id_feature"];
            $feature_type = $data["featureType"];
            $feature_url = $data["featureURL"];
            $multiple = isset($data["multiple"]) ? 1 : 0;
            $currency = $feature_type == "currency" ? $data["change_currency"] : "";
            $number = $feature_type == "number" ? $data["numberValue"][0] . ";" . $data["numberValue"][1] : "";
            $options = $data["options"];

            if ($id_feature) {
                $query = "UPDATE `zFeatures` SET `type` =  '$feature_type', `multiple` =  '$multiple', `currency` =  '$currency', `number` =  '$number', `url` =  '$feature_url' WHERE id_feature = $id_feature;";

                $prepare = $data["id_lang"];
                foreach ($prepare as $lang) {
                    $value = $data["value"][$lang];
                    $value = str_replace("'", "\'", $value);
                    $options_lang = ($feature_type == "option" || $feature_type == "checklist") ? implode(";", $options[$lang]) : "";
                    $query .= "UPDATE `zFeatures_tr` SET `value` = '$value', `options` = '$options_lang' WHERE id_feature = $id_feature AND id_lang = $lang;";
                }
            } else {
                $check_ids = $db->select("SELECT * FROM `zFeatures` ORDER BY id_feature");
                $id_feature = 0;
                if (!empty($check_ids)) {
                    foreach ($check_ids as $ch) {
                        $id_feature = $ch["id_feature"];
                        $sort = $ch["sort"];
                    }
                }
                $id_feature = $id_feature + 1;
                $sort = $sort + 1;

                $query = "INSERT INTO `zFeatures` (`id_feature`, `type`, `multiple`, `currency`, `number`, `sort`, `url`) VALUES ($id_feature, '$feature_type', $multiple, '$currency', '$number', '$sort', '$feature_url');";

                $prepare = $data["id_lang"];
                foreach ($prepare as $lang) {
                    $value = $data["value"][$lang];
                    $value = str_replace("'", "\'", $value);
                    $options_lang = ($feature_type == "option" || $feature_type == "checklist") ? implode(";", $options[$lang]) : "";
                    $query .= "INSERT INTO `zFeatures_tr` (`id_feature`, `id_lang`, `value`, `options`) VALUES ($id_feature, $lang, '$value', '$options_lang');";
                }
            }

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

    public function zFeatureUpdateSort(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_feature = $db->trim($trimmedData["id_feature"]);
            $sort = $db->trim($trimmedData["sort"]);

            if (!$id_feature || !$sort) {
                throw new Exception($zThis["The information is missing."]);
            }

            $query = "";

            $find = $db->select("SELECT * FROM `zFeatures` WHERE id_feature = '$id_feature'");
            $finalSort = $find[0]["sort"];
            $selectSorters = $db->select("SELECT * FROM `zFeatures` ORDER BY sort");
            if (!empty($selectSorters)) {
                foreach ($selectSorters as $sorter) {
                    $id = $sorter["id_feature"];
                    if ($sorter["sort"] >= $sort AND $sorter["sort"] < $finalSort) {
                        $query .= "UPDATE zFeatures SET sort=sort+1 WHERE id_feature = '$id';";
                    }
                    else
                        if ($sorter["sort"] <= $sort AND $sorter["sort"] > $finalSort) {
                            $query .= "UPDATE zFeatures SET sort=sort-1 WHERE id_feature = '$id';";
                        }
                }
            }

            # run the query
            $query .= "UPDATE zFeatures SET sort = '$sort' WHERE id_feature = '$id_feature';";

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

    public function zFeatureDelete(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_feature = $db->trim($trimmedData["id_feature"]);

            $query = "";

            # run the query
            $query .= "DELETE FROM `zFeatures` WHERE id_feature = '$id_feature';";
            $query .= "DELETE FROM `zFeatures_tr` WHERE id_feature = '$id_feature';";
            $query .= "DELETE FROM `zProductFeatures` WHERE id_feature = '$id_feature';";

            $selectFeatures = $db->select("SELECT * FROM `zProductFeatures` WHERE id_feature = '$id_feature'");
            if (!empty($selectFeatures)) {
                foreach ($selectFeatures as $fet) {
                    $id_product_feature = $fet["id_product_feature"];

                    $query .= "DELETE FROM `zProductFeatures_tr` WHERE id_product_feature = '$id_product_feature';";
                }
            }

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

    public function zFeatureGetLast() {
        $db = zDB::get();
        $check_ids = $db->select("SELECT * FROM `zFeatures` ORDER BY id_feature");
        $id = 0;

        if (!empty($check_ids)) {
            foreach ($check_ids as $ch) {
                $id = $ch["id_feature"];
            }
        }

        return $id;
    }
}
