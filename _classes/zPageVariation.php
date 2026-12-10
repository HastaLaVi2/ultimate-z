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
if (strpos("$_SERVER[REQUEST_URI]", "zPageVariation.php") !== false) {
    header("location: index.php");
}

class zPageVariation extends zPage {
    # id of the zVariation
    public $id_variation;
    public $id_features;
    public $data_features;

    # construct the object.
    public function __construct($id_page = NULL, $id_lang = 1, $data = NULL) {
        # get the database.
        $db = zDB::get();

        $this->id_variation = $data["id_variation"];
        $this->id_features = [];
        $this->data_features = [];

        foreach ($data as $value) {
            if (isset($value["id_feature"])) {
                $this->id_features[] = $value["id_feature"];
            }
            if (isset($value["data"])) {
                $this->data_features[] = $value["data"];
            }
        }

        parent::__construct($id_page, $id_lang);
    }

    public function zPageGetVariationFeatures() {
        $zFeatures = [];

        foreach ($this->id_features as $key => $id_feature) {
            $feature = new zFeature($id_feature, $this->language->id, $this->id, $this->data_features[$key]);
            $zFeatures[] = $feature;
        }

        foreach ($this->zPageGetFeatures() as $f) {
            if (!$f->multiple) {
                $zFeatures[] = $f;
            }
        }
        
        return $zFeatures;
    }

    public function zPageGetVariationFeature($id_feature = NULL) {
        $zFeature = NULL;

        foreach ($this->id_features as $key => $id) {
            if ($id_feature == $id) {
                $zFeature =  new zFeature($id_feature, $this->language->id, $this->id, $this->data_features[$key]);
            }
        }
        
        return $zFeature;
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
