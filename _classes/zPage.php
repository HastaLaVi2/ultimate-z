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
if (strpos("$_SERVER[REQUEST_URI]", "zPage.php") !== false) {
    header("location: index.php");
}

class zPage {
    # id of the zPage.
    public $id;
    public $language;

    # name of the zPage in the given zLanguage.
    public $name;

    # id of the zTemplate that the zPage in question created by.
    public $id_template;

    # zTemplate object that the zPage in question created by.
    public $template;

    # area of the zPage, two values: front or back.
    public $area;

    # url of the zPage.
    public $url;

    # <meta> description for the zPage.
    public $meta;

    # is this zPage a subpage?
    # DEFAULT: false
    public $isSubpage;

    # if so, which zPage that this zPage belongs to.
    public $subpageOf;

    # is this zPage accessible?
    public $status;

    # the sort order of the zPage.
    public $sort;

    # creation date of the zPage.
    public $creation;

    # is this zPage a product?
    public $is_product;

    # is this zPage contains a product-list content?
    public $is_all;
    public $all_options;

    # construct the object.
    public function __construct($id_page = NULL, $id_lang = 1) {
        $db = zDB::get();
        $z = new z(1);

        $this->id = $id_page;

        $this->language = new zLanguage($id_lang);
        $id_lang = $this->language->id;

        # get the name.
        $query_tr = $db->select("SELECT * FROM zPages_tr WHERE id_page = '$this->id' AND id_lang = '$id_lang'");
        if (!empty($query_tr)) {
            $this->name = $query_tr[0]["value"];
            $this->meta = $query_tr[0]["meta"];
        }

        if ($this->id == 20 || $this->id == 24 || $this->id == 25 || $this->id == 30 || $this->id == 32) {
            $exploded = explode(";", $this->name);
            $this->name = $z->eCommerce_type == "reservation" ? $exploded[1] : $exploded[0];
        }

        # get template id.
        $query = $db->select("SELECT * FROM zPages WHERE id_page = '$this->id'");

        if (!empty($query) && $query[0]) {
            $this->id_template = $query[0]["id_template"];
            $this->url = $query[0]["url"];
            $this->area = $query[0]["area"];
            $this->subpageOf = $query[0]["subpage"];
            $this->status = $query[0]["status"];
            $this->sort = $query[0]["sort"];
            $this->creation = $query[0]["creation_date"];
            $this->is_product = $query[0]["is_product"];
            $this->is_all = $query[0]["is_all"];
            $this->all_options = $query[0]["all_options"] ? json_decode($query[0]["all_options"], true) : null;
        }

        if ($this->subpageOf > 0) {
            $this->isSubpage = true;
        }

        if (isset($id_lang) && isset($this->id_template)) {
            $this->template = new zTemplate($this->id_template, $id_lang);
        }
    }

    /*
        what does it do   : get the parent page of the current zPage.
        returns           : PHP OBJECT
    */
    public function zPageGetParent($id_lang = NULL) {
        $db = zDB::get();
        $subpageOf = $this->subpageOf;

        $value = NULL;
        $id_lang = $id_lang ? $id_lang : $this->language->id;
        
        if ($subpageOf) {
            $value = new zPage($subpageOf, $id_lang);
        }

        return $value;
    }

    /*
        used on files     : {
            "__start.php"
        }
        what does it do   : returns the directory for the zTemplate of the zPage in question.
        returns           : STRING
    */
    public function zPageGetTemplateDir($slash = NULL, $z = NULL) {
        $route = $this->area === 'back' ? zApps::pageFiles($this->id) : null;
        if ($route) { return ($slash ?: '') . '_apps/' . $route['app'] . '/' . dirname($route['template']) . '/'; }
        $tree = $this->zPageGetTree();
        $finalDir = "";

        if ($this->area == "back") {
            $finalDir .= ($slash ? $slash : "");
            foreach ($tree as $dir) {
                $finalDir .= $dir . "/";
            }
        } else {
            if ($this->id < 1000 && isset($z)) {
                $finalDir .= zTemplate::dir($z->main_template) . ltrim($this->url, "/") . "/";
            } else {
                $finalDir .= zTemplate::dir($this->id_template);
            }
        }

        return $finalDir;
    }

    /*
        used on files     : {
            "__start.php"
        }
        what does it do   : get the zStarters for the current zPage.
        returns           : PHP ARRAY
    */
    public function zPageGetStarters() {
        $route = $this->area === 'back' ? zApps::pageFiles($this->id) : null;
        if ($route) { return isset($route['starter']) ? array('_apps/' . $route['app'] . '/' . $route['starter']) : array(); }
        # get the directory tree for the current zPage.
        $tree = $this->zPageGetTree();
        # create an empty array.
        $result = array();

        if ($this->area == "front") {
            array_push($result, "_starters/front/_starter.php");
        } else {
            array_push($result, "_starters/back/_starter.php");
        }

        $finalDir = "_starters/" . ($this->area == "front" ? "front" : "back");
        foreach ($tree as $dir) {
            $finalDir .= ($dir == "_admin" ? "" : ($this->area == "front" ? "/" : "") . $dir) . ($dir !== "" ? "/" : "/home/");
        }
        array_push($result, $finalDir . "_starter.php");

        return $result;
    }

    /*
        used on files     : {
            "_admin/_partials/holderEdit.tpl",
            "_admin/layouts/pages/edit/_template.tpl",
            "_classes/zPageTools.php"
        }
        what does it do   : get a zHolder and all of its data that belongs to the current zPage.
        returns           : PHP OBJECT
    */
    public function zPageGetHolder($id_lang = NULL, $id_holder = NULL, $id_block = NULL, $order = NULL) {
        $db = zDB::get();

        $id_lang = $id_lang ? $id_lang : $this->language->id;
        $zHolder = "";

        if ($id_holder && $order && $id_block) {
            $zHolder = new zHolder($id_holder, $id_lang, $this->id, $id_block, $order);
        }
        else
            if ($id_holder) {
                $zHolder = new zHolder($id_holder, $id_lang, $this->id);
            }

        return $zHolder;
    }

    /*
        used on files     : {
            "_admin/layouts/pages/edit/_template.tpl",
        }
        what does it do   : get a list of all zHolders for the current zPage.
        returns           : PHP ARRAY
    */
    public function zPageGetHolders($id_lang = NULL, $id_block = NULL) {
        $db = zDB::get();

        $id_lang = $id_lang ? $id_lang : $this->language->id;

        if (isset($id_block)) {
            $query = $db->select("SELECT * FROM zPagesHolders WHERE id_page = '$this->id' AND id_block = '$id_block' ORDER BY `order`");
        } else {
            $query = $db->select("SELECT * FROM zPagesHolders WHERE id_page = '$this->id' ORDER BY `id_block` DESC, `order`");
        }

        $result = array();

        if (!empty($query)) {
            foreach ($query as $n => $holder) {
                $zHolder = new zHolder($holder["id_holder"], $id_lang, $this->id, $holder["id_block"], $holder["order"]);
                array_push($result, $zHolder);
            }
        }

        return $result;
    }

    /*
        used on files     : {
            "_admin/_template.tpl",
        }
        what does it do   : get the view count for the current zPage.
        returns           : INTEGER
    */
    /*
        the first image placed on the page with an "image" or "images" holder:
        "uploads/<page id>/<file>" (add $zContent->srcFull["media"] before it), or "" when there is none.
        product lists use it as the picture of the product.
    */
    public function zPageGetCoverImage($id_lang = NULL) {
        $rows = zDB::get()->select("SELECT DISTINCT id_block FROM zPagesHolders WHERE id_page = '" . (int) $this->id . "' ORDER BY id_block");
        foreach (is_array($rows) ? $rows : array() as $row) {
            foreach ($this->zPageGetHolders($id_lang, $row["id_block"]) as $holder) {
                foreach ($holder->partials as $partial) {
                    if (!isset($partial["type"], $partial["content"]) || !in_array($partial["type"], array("image", "images"), true)) {
                        continue;
                    }
                    $files = is_array($partial["content"]) ? $partial["content"] : array($partial["content"]);
                    foreach ($files as $file) {
                        $file = trim((string) $file);
                        if ($file !== "" && preg_match('/\.(jpe?g|png|webp|gif|avif)$/i', $file)) {
                            return "uploads/" . (int) $this->id . "/" . $file;
                        }
                    }
                }
            }
        }
        return "";
    }

    public function zPageGetViews() {
        $db = zDB::get();

        $total = $db->select("SELECT * FROM zViewsPage WHERE id_page = '$this->id'");

        $value = 0;

        if (!empty($total)) {
            foreach ($total as $i) {
                $value = $value + $i["value"];
            }
        }

        return $value;
    }

    /*
        used on files     : {}
        what does it do   : get the zCategories that the current zPage belongs to.
        returns           : PHP ARRAY
    */
    public function zPageGetCategories($id_lang = NULL) {
        $db = zDB::get();

        $id_lang = $id_lang ? $id_lang : $this->language->id;
        $total = $db->select("SELECT * FROM zPagesCategories WHERE id_page = '$this->id'");

        $value = array();

        if (!empty($total)) {
            foreach ($total as $i) {
                $zCategory = new zCategory($i["id_category"], $id_lang);
                array_push($value, $zCategory);
            }
        }

        return $value;
    }

    /*
        used on files     : {
            "_admin/layouts/pages/create/_template.tpl",
            "_admin/layouts/pages/edit/_template.tpl",
            "_classes/zPageTools.php"
        }
        what does it do   : get the subpages that belongs to the current zPage.
        returns           : PHP ARRAY
    */
    public function zPageGetSubpages($id_lang = NULL) {
        $db = zDB::get();

        $id_lang = $id_lang ? $id_lang : $this->language->id;
        $total = $db->select("SELECT * FROM zPages WHERE subpage = '$this->id' ORDER BY `sort`");

        $value = array();

        if (!empty($total)) {
            foreach ($total as $i) {
                $zPage = new zPage($i["id_page"], $id_lang);
                array_push($value, $zPage);
            }
        }

        return $value;
    }

    /*
        used on files     : {
        }
        what does it do   : get the features that belongs to the current zPage.
        returns           : PHP ARRAY
    */
    public function zPageGetFeatures($id_lang = NULL) {
        $db = zDB::get();

        $id_page = $this->id;
        $id_lang = $id_lang ? $id_lang : $this->language->id;
        $total = $db->select("SELECT * FROM zProductFeatures WHERE id_page = '$id_page'");

        $value = array();

        if (!empty($total)) {
            foreach ($total as $i) {
                $zFeature = new zFeature($i["id_feature"], $id_lang, $id_page);
                array_push($value, $zFeature);
            }            
            usort($value, function($a, $b) {
                return $a->sort <=> $b->sort;
            });
        }

        return $value;
    }

    /*
        used on files     : {
        }
        what does it do   : get a feature from its id that belongs to the current zPage.
        returns           : PHP OBJECT
    */
    public function zPageGetFeature($id_lang = NULL, $id_feature = NULL) {
        $db = zDB::get();

        $id_page = $this->id;
        $id_lang = $id_lang ? $id_lang : $this->language->id;
        $total = $db->select("SELECT * FROM zProductFeatures WHERE id_page = '$id_page' AND id_feature = '$id_feature'");

        $value = array();

        $zFeature = NULL;
        if (!empty($total)) {
            $zFeature = new zFeature($id_feature, $id_lang, $id_page);
        }

        return $zFeature;
    }

    /*
        used on files     : {
        }
        what does it do   : get the orders that belongs to the current zPage.
        returns           : PHP ARRAY
    */
    public function zPageGetOrders($onlyAvailable = NULL, $id_lang = NULL) {
        $db = zDB::get();

        $id_page = $this->id;
        $id_lang = $id_lang ? $id_lang : $this->language->id;
        $total = $db->select("SELECT * FROM zOrders WHERE id_page = '$id_page'");

        $orders = array();

        if (!empty($total)) {
            foreach ($total as $o) {
                $id_order = $o["id_order"];
                $order = new zOrder($id_order, $id_lang);

                if (isset($onlyAvailable)) {
                    if ($onlyAvailable == true && $order->zOrderGetStatus()->available) {
                        array_push($orders, $order);
                    } else if ($onlyAvailable == false && !$order->zOrderGetStatus()->available) {
                        array_push($orders, $order);
                    }
                } else {
                    array_push($orders, $order);
                }
            }
        }

        return $orders;
    }

    public function zPageGetVaritionFromData($data = NULL, $id_feature = NULL) {
        $variations = $this->zPageGetVariations();
        $z = new z(1);

        $variation = null;
        if (!empty($variations)) {
            foreach ($variations as $var) {
                $features = $var->zPageGetVariationFeatures();
    
                foreach ($features as $f) {
                    if ($f->type == "daterange") {
                        $date_range = $this->dateRange($f->data[0], $f->data[1], "+1 day", $z->eCommerce_date_format_php);

                        if (in_array($data, $date_range)) {
                            $variation = $var;
                        }
                    } else {
                        if ($data == $f->data) {
                            $variation = $var;
                        }
                    }
                }
            }
        }

        return $variation;
    }

    public function zPageGetVariations() {
        $db = zDB::get();

        $features = $this->zPageGetFeatures();
        $store_data = array();
        $store_id = array();

        //$variation = new zVariation($key, $f->id);
        foreach ($features as $f) {
            if ($f->multiple) {
                $newData = array();

                if ($f->type == "daterange") {
                    $dates = array();
                    $state = "odd";

                    foreach ($f->data as $k => $v) {
                        if ($state == "odd") {
                            array_push($dates, array($v, $f->data[$k+1]));
                        }
                        $state = ($state == "even" ? "odd" : "even");
                    }
                }
                array_push($store_id, $f->id);
                array_push($store_data, $f->type == "daterange" ? $dates : $f->data);
            }
        }
        
        $multiple = [];
        if (!empty($store_data)) {
            for ($i = 0; $i < count($store_data[0]); $i++) {
                $now = [];
                $now["id_variation"] = $i+1;

                foreach ($store_data as $k => $v) {
                    $fet = [];
                    $fet["id_feature"] = $store_id[$k];
                    $fet["data"] = $store_data[$k][$i];
                    $now[] = $fet;
                }

                $multiple[] = $now;
            }
        }

        $variants = [];
        foreach ($multiple as $var) {
            $variant = new zPageVariation($this->id, $this->language->id, $var);
            array_push($variants, $variant);
        }

        return $variants;
    }

    public function zPageGetFeatureByDaterange($id_lang = 1, $id_feature_date = NULL, $id_feature = NULL, $currency = NULL) {
        $z = new z(1);
        $result = array();

        $variations = $this->zPageGetVariations();

        if (!empty($variations)) {
            foreach ($variations as $var) {
                $date = $var->zPageGetVariationFeature($id_feature_date);
                $date_range = $this->dateRange($date->data[0], $date->data[1], "+1 day", $z->eCommerce_date_format_php);
                $feature = $var->zPageGetVariationFeature($id_feature);
                
                foreach ($date_range as $item) {
                    $result[$item] = $currency ? $feature->dataWithCurrency : $feature->data;
                }
            }
        }

        return $result;
    }

    #
    # internal functions
    #

    /*
        what does it do   : returns the directory for the zTemplate of the zPage in question.
        returns           : STRING
    */
    public function zPageGetTree() {
        $result = array();
        $url = $this->url;

        while (substr_count($url, "/") > 0) {
            $url = ltrim($url, "/");
            if (strpos($url, "/") > 0) {
                array_push($result, substr($url, 0, strpos($url, "/")));
            } else {
                array_push($result, $url);
            }
            $url = substr($url, strpos($url, "/"));
        }

        return $result;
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
