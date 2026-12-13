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
if (strpos("$_SERVER[REQUEST_URI]", "zPageTools.php") !== false) {
    header("location: index.php");
}

class zPageTools {
    /*
        used on files     : {
            "_admin/_partials/pageHeader.tpl",
            "_admin/layouts/pages/edit/_template.tpl",
            "_scripts/smarty/libs/plugins/function.zPageName.php"
        }
        what does it do   : this function is called on a smarty plugin,
                            which helps on smarty template files to get the link of a zPage.
        returns           : STRING
    */
    public function zPageGetPageName($id_page = NULL, $id_lang = NULL) {
        $zPage = new zPage($id_page, $id_lang);

        return $zPage->name;
    }

    /*
        used on files     : {
            "_scripts/smarty/libs/plugins/function.zPageUrl.php"
        }
        what does it do   : this function is used to get the link of a zPage.
        returns           : STRING
    */
    public function zPageGetPageUrl($id_page = NULL, $id_lang = NULL) {
        $zPage = new zPage($id_page, $id_lang);

        return $zPage->url;
    }

    /*
        used on files     : {
            "_starters/back/layouts/pages/create/starter.php",
            "_starters/back/layouts/pages/edit/starter.php"
        }
        what does it do   : this function is called both when creating a zPage, or editing a zPage.
        returns           : PHP BOOLEAN
    */
    public function zPageUpdate(array $data) {
        $db = zDB::get();
        $zThis = zThis::get();
        $zFeatureTools = new zFeatureTools();

        $query = "";

        if (!empty($data)) {
            # a new page sends only part of the form: the rest is empty
            $data += array("remove_files" => "", "id_holder" => array(), "id_page_holder" => array(),
                "categories" => array(), "change_subpage" => 0, "content" => array(), "images" => array(), "feature" => array());

            # get zPage id from form (none for a new page).
            $id_page = isset($data["id_page"]) && $data["id_page"] !== "" ? $data["id_page"] : null;

            # fet zPage url from form.
            $page_url = $data["page_url"];

            # prepare contains all the data for all languages.
            $prepare = $data["id_lang"];

            # remove files that needs to be removed.
            $remove_files = explode(";", $data["remove_files"]);

            if (!empty($remove_files)) {
                foreach ($remove_files as $file) {
                    if ($file === "") {
                        continue;
                    }
                    $base_for_file = __DIR__ . "/../_media/uploads/" . $id_page . "/";
                    if (file_exists($base_for_file . $file)) {
                        $path_info = pathinfo($base_for_file . $file);
                        if (is_file($base_for_file . $file)) {
                            unlink($base_for_file . $file);
                        }
                        $thumb_1 = $base_for_file . $path_info["filename"] . "_600." . $path_info["extension"];
                        $thumb_2 = $base_for_file . $path_info["filename"] . "_200." . $path_info["extension"];
                        if (file_exists($thumb_1)) {
                            unlink($thumb_1);
                        }
                        if (file_exists($thumb_2)) {
                            unlink($thumb_2);
                        }
                    }
                }
            }

            # get all used holders ids and holders special ids for the current zPage
            # all holders have an id of their own, and other ids on different zPages.
            $holder_ids = $data["id_holder"] ? $data["id_holder"] : array();
            $unique_holders = $data["id_page_holder"] ? $data["id_page_holder"] : array();

            # getting the categories' data.
            $categories = $data["categories"] ? $data["categories"] : array();

            # what is our template's id, if we have? and start its block number.
            $id_template = $data["change_template"];
            $blocks = array();

            # is this a subpage? and maybe not?
            $subpage = $data["change_subpage"];
            if (isset($data["not_a_subpage"]) || !is_numeric($subpage)) {
                $subpage = 0;
            }

            # get zPage status value
            $page_status = isset($data["page_status"]) ? 1 : 0;

            # get zPage product status
            $is_product = isset($data["is_product"]) ? 1 : 0;

            # is this zPage contains a product-list content?
            $is_all = isset($data["is_all"]) ? 1 : 0;

            if (isset($data["all_options"])) {
                $options = $data["all_options"];
                $options["holders"] = [];

                if (isset($id_page) && isset($options["holdersTo"])) {
                    foreach ($options["holdersTo"] as $id_holder) {
                        $options["holders"][$id_holder] = ["1", "1"];
                    }
                }

                $all_options = json_encode($options);
            } else {
                $all_options = "{}";
            }

            # check if the entered page url already exists
            $page_url_exists = $db->select("SELECT * FROM zPages WHERE `url` = '$page_url'");

            # page_url cannot be equal to "/", because it is the homepage
            if (!empty($page_url_exists)) {
                foreach ($page_url_exists as $page) {
                    if ($page["id_page"] == $id_page) {
                    } else {
                        if ($page_url == $page["url"]) {
                            throw new Exception($zThis->value("A page with the same url already exists."));
                        }
                    }
                }
            }

            if (!preg_match('/^[a-zA-Z0-9\-._~:\/?#\[\]@!$&\'()*+,;=%]+$/', $page_url)) {
                throw new Exception($zThis->value("Please enter a valid page url."));
            }

            # check if we are on a "create page" or "edit page".
            if (!isset($id_page)) {
                # if we are creating a zPage, we need to set a new id to our zPage.
                # check he last biggest number on the database.
                $check_id_page = $db->select("SELECT MAX(id_page) AS id_page FROM `zPages`;");

                # plus one to that number and insert a new zPage row, as the last page.
                $id_page = $check_id_page[0]["id_page"] + 1;
                $last_sort = $db->select("SELECT MAX(sort) AS sort FROM zPages WHERE area = 'front' AND id_page > 1000");
                $sort = (int) $last_sort[0]["sort"] + 1;
                $query .= "INSERT INTO `zPages` (id_page, url, area, id_template, subpage, status, sort, creation_date, is_product, is_all, all_options) VALUES ('$id_page', '$page_url', 'front', '$id_template', '$subpage', 1, '$sort', CURRENT_TIMESTAMP, '$is_product', '$is_all', '$all_options');";
            } else {
                # if we are editing a zPage, we need to update some values.
                # url is always a single value, so we start with that.
                # also, we need to update subpage parameter as well.
                $query .= "UPDATE zPages SET
                    `url` = '$page_url',
                    `subpage` = '$subpage',
                    `status` = '$page_status',
                    `is_product` = '$is_product',
                    `is_all` = '$is_all',
                    `all_options` = '$all_options' WHERE id_page = '$id_page';";

                # now, time to find out which template is used on the zPage.
                $select1 = $db->select("SELECT * FROM zPages WHERE id_page = '$id_page'");

                # we got our zPage from the table?
                if (!empty($select1)) {
                    # get the template's id.
                    $id_template = $select1[0]["id_template"];
                    # now find the template's data from database.
                    $select2 = $db->select("SELECT * FROM zTemplates WHERE id_template = '$id_template'");
                    # is the template valid?
                    if (!empty($select2)) {
                        # all templates have their block numbers stored in the database.
                        $block_number = $select2[0]["blocks"];

                        # we are pushing the blocks' data gained from the original form,
                        # to the blocks array we created at the beginning.
                        for ($x = 0; $x < $block_number; $x++) {
                            array_push($blocks, $data["block" . $x]);
                        }
                    }
                }
            }

            # which block should we start adding the holders to?
            # the first block might be empty, so maybe we will skip it.
            # this specifies the first block id to be start the loop.
            foreach ($blocks as $key => $block) {
                if ($block > 0) {
                    $id_block = $key + 1;
                    break;
                }
            }

            # insert new categories.
            if (!empty($categories)) {
                foreach ($categories as $category) {
                    $check = $db->select("SELECT * FROM zPagesCategories WHERE id_page = '$id_page' AND id_category = '$category'");

                    if ($check[0] && $check[0]["id_category"]) {
                    } else {
                        $query .= "INSERT INTO `zPagesCategories` (id_page, id_category) VALUES ('$id_page', '$category');";
                    }
                }
            }

            # if some categories have been removed, delete those.
            $alreadyCats = array();
            $check_cat = $db->select("SELECT * FROM zPagesCategories WHERE id_page = '$id_page'");
            if (!empty($check_cat)) {
                foreach ($check_cat as $c) {
                    array_push($alreadyCats, $c["id_category"]);
                }
            }
            if (!empty($alreadyCats)) {
                foreach ($alreadyCats as $already) {
                    if (!in_array($already, $categories)) {
                        $query .= "DELETE FROM `zPagesCategories` WHERE id_page = '$id_page' AND id_category = '$already';";
                    }
                }
            }

            # find the last holder id for the current zPage, we may need to insert a new holder,
            # so we might assign a new holder id.
            $lastId = $this->zPageGetHolderLastId();

            # holder's order on the block always starts at 0.
            $orderOnBlock = 0;

            # start updating zPagesHolders.
            if (!empty($holder_ids)) {
                foreach ($holder_ids as $orderPre => $id_holder) {
                    $order = $orderPre + 1;
                    $id_page_holder = $unique_holders[$orderPre];

                    if ($orderOnBlock >= $blocks[$id_block - 1]) {
                        $id_block = $id_block + 1;
                        $orderOnBlock = 0;
                    }

                    if ($id_page_holder == "") {
                        $id_page_holder = $lastId + 1;
                        $unique_holders[$orderPre] = $id_page_holder;
                        $lastId = $lastId + 1;
                    }

                    $sHol = $db->select("SELECT * FROM zPagesHolders WHERE id_page_holder = '$id_page_holder'");

                    if (empty($sHol)) {
                        $query .= "INSERT INTO `zPagesHolders` (id_page_holder, id_holder, id_page, id_block, `order`) VALUES ('$id_page_holder', '$id_holder', '$id_page', '$id_block', '$order');";
                    } else {
                        $query .= "UPDATE `zPagesHolders` SET id_block = '$id_block', `order` = '$order' WHERE id_page_holder = '$id_page_holder';";
                    }
                    $orderOnBlock = $orderOnBlock + 1;
                }
            }

            // check if a holder has been removed
            $check_hold = $db->select("SELECT * FROM zPagesHolders WHERE id_page = '$id_page'");
            if (!empty($check_hold)) {
                foreach ($check_hold as $h) {
                    if (!in_array($h["id_page_holder"], $unique_holders)) {
                        $id_page_holder = $h["id_page_holder"];
                        $query .= "DELETE FROM `zPagesHolders` WHERE id_page_holder = '$id_page_holder';";
                        $query .= "DELETE FROM `zPagesHolders_tr` WHERE id_page_holder = '$id_page_holder';";
                    }
                }
            }

            // update zPagesHolders_tr
            // start seperating each value by language
            foreach ($prepare as $id_lang) {
                $page_name = $data["page_name"][$id_lang];
                $page_meta = $data["page_meta"][$id_lang];
                $page_name = str_replace("'", "\'", $page_name);

                $check_for_lang = $db->select("SELECT * FROM zPages_tr WHERE id_page = '$id_page' AND id_lang ='$id_lang'");

                if (empty($check_for_lang)) {
                    $query .= "INSERT INTO `zPages_tr` (id_page, id_lang, value, meta) VALUES ('$id_page', '$id_lang', '$page_name', '$page_meta');";
                } else {
                    $query .= "UPDATE zPages_tr SET `value` = '$page_name', `meta` = '$page_meta' WHERE `id_page` = '$id_page' AND `id_lang` = '$id_lang';";
                }

                # check if there is missing information
                if ((!$id_page) || (!$id_lang)) {
                    throw new Exception($zThis->value("The information is missing."));
                }

                if (!empty($data["content"][$id_lang])) {
                    $holder_content = array_map("trim", $data["content"][$id_lang]);
                }

                if (!empty($data["images"][$id_lang])) {
                    $images = array_map("trim", $data["images"][$id_lang]);
                }

                // now time for holders
                if (!empty($holder_ids)) {
                    foreach ($holder_ids as $orderPre => $id_holder) {
                        $order = $orderPre + 1;
                        $id_page_holder = $unique_holders[$orderPre];

                        $zHolder = new zHolder($id_holder);

                        foreach ($zHolder->partials as $k => $v) {
                            $id_partial = $k + 1;
                            $check_page_holder = $db->select("SELECT * FROM zPagesHolders_tr WHERE id_page_holder = '$id_page_holder' AND id_partial = '$id_partial' AND id_lang = '$id_lang'");
                            $content = ($v["type"] == "image" || $v["type"] == "images") ? ltrim(rtrim($images[0], ";"), ";") : $holder_content[0];
                            $content = str_replace("'", "\'", $content);
                            $now = $now . $v["name"] . "-" . $content . "\n";

                            if ($v["type"] == "link") {
                                $content = ltrim(rtrim($content, ";"), ";");
                            }

                            if (!empty($check_page_holder)) {
                                $query .= "UPDATE zPagesHolders_tr SET value = '$content' WHERE id_page_holder = '$id_page_holder' AND id_partial = '$id_partial' AND id_lang = '$id_lang';";
                            } else {
                                $query .= "INSERT INTO `zPagesHolders_tr` (id_page_holder, id_partial, id_lang, value) VALUES ('$id_page_holder', '$id_partial', '$id_lang', '$content');";
                            }

                            if ($v["type"] == "image" || $v["type"] == "images") {
                                array_shift($images);
                            } else {
                                array_shift($holder_content);
                            }
                        }
                    }
                }
            }

            // finally, it is time to deal with product features
            // but only if zCommerce is active and this is a product page
            if ($is_product) {
                # get the last product feature id.
                $id_feature_last = $this->zPageGetFeatureLastId();

                foreach ($zFeatureTools->zFeatureGetAll($id_lang) as $fet) {
                    $id_feature = $fet->id;
                    $fetAr = isset($data["feature"][$id_feature]) ? $data["feature"][$id_feature] : null;

                    # do we have this feature assigned on this page already?
                    $checkFet = $db->select("SELECT * FROM zProductFeatures WHERE id_feature = '$id_feature' AND id_page = '$id_page'");
                    if (empty($checkFet)) {
                        $id_feature_last = $id_feature_last + 1;

                        $query .= "INSERT INTO `zProductFeatures` (id_product_feature, id_feature, id_page) VALUES ('$id_feature_last', '$id_feature', '$id_page');";
                    } else {
                        $id_product_feature = $checkFet[0]["id_product_feature"];
                    }

                    foreach ($prepare as $id_lang) {
                        $value = isset($fetAr[$id_lang]) ? $fetAr[$id_lang] : "";

                        if (gettype($value) == "array") {
                            $value = implode(";", $value);
                        }

                        if ($fet->type == "daterange") {
                            $value = str_replace(" - ", ";", $value);
                        }

                        if (empty($checkFet)) {
                            $query .= "INSERT INTO `zProductFeatures_tr` (id_product_feature, id_lang, value) VALUES ('$id_feature_last', '$id_lang', '$value');";
                        } else {
                            $query .= "UPDATE `zProductFeatures_tr` SET value = '$value' WHERE id_product_feature = '$id_product_feature' AND id_lang = '$id_lang';";
                        }
                    }
                }
            } else {
                # if this is not a product page, remove product-related features,
                # only if there are some though.
                $checkFet = $db->select("SELECT * FROM zProductFeatures WHERE id_page = '$id_page'");

                if (!empty($checkFet)) {
                    foreach ($checkFet as $feature) {
                        $id_product_feature = $feature["id_product_feature"];
                        $query .= "DELETE FROM `zProductFeatures` WHERE id_product_feature = '$id_product_feature';";

                        $checkLang = $db->select("SELECT * FROM zProductFeatures_tr WHERE id_product_feature = '$id_product_feature'");
                        if (!empty($checkLang)) {
                            foreach ($checkLang as $feature_tr) {
                                $id_product_feature_tr = $feature_tr["id_product_feature_tr"];
                                $query .= "DELETE FROM `zProductFeatures_tr` WHERE id_product_feature_tr = '$id_product_feature_tr';";
                            }
                        }
                    }
                }
            }

            $result = $db->execute($query);

            if ($result) {
                // the page content may use new classes
                zStyle::rebuild();
                return true;
            } else {
                throw new Exception($zThis->value("Cannot connect to database."));
            }
        } else {
            throw new Exception($zThis->value("The information is missing."));
        }
    }

    /*
        used on files     : {
            "_starters/back/layouts/pages/_starter.php"
        }
        what does it do   : this function is used to update the sorting of a zPage.
        returns           : PHP BOOLEAN
    */
    public function zPageUpdateSort(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_page = $db->trim($trimmedData["id_page"]);
            $sort = $db->trim($trimmedData["sort"]);

            if (!$id_page || !$sort) {
                throw new Exception($zThis["The information is missing."]);
            }

            $query = "";

            $find = $db->select("SELECT * FROM `zPages` WHERE id_page = '$id_page'");
            $finalSort = $find[0]["sort"];
            $selectSorters = $db->select("SELECT * FROM `zPages` WHERE area = 'front' ORDER BY sort");
            if (!empty($selectSorters)) {
                foreach ($selectSorters as $sorter) {
                    $id = $sorter["id_page"];
                    if ($sorter["sort"] >= $sort AND $sorter["sort"] < $finalSort) {
                        $query .= "UPDATE zPages SET sort=sort+1 WHERE id_page = '$id';";
                    }
                    else
                        if ($sorter["sort"] <= $sort AND $sorter["sort"] > $finalSort) {
                            $query .= "UPDATE zPages SET sort=sort-1 WHERE id_page = '$id';";
                        }
                }
            }

            # run the query
            $query .= "UPDATE zPages SET sort = '$sort' WHERE id_page = '$id_page';";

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

    /*
        used on files     : {
            "_starters/back/layouts/pages/_starter.php"
        }
        what does it do   : this function is used to delete a zPage.
        returns           : PHP BOOLEAN
    */
    # numbers the site's own pages (id over 1000) 1, 2, 3… in their current order (closes gaps after
    # a delete); the built-in pages (login, payment…) keep their sort of 0
    const RENUMBER_SQL = "SET @zSort := 0; UPDATE zPages SET sort = (@zSort := @zSort + 1) WHERE area = 'front' AND id_page > 1000 ORDER BY sort, id_page;";

    public function zPageDelete(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_page = $db->trim($trimmedData["id_page"]);

            if ((!$id_page)) {
                throw new Exception($zThis["The information is missing."]);
            }

            $query = "";

            # run the query
            $query .= "DELETE FROM `zPages` WHERE id_page = '$id_page';";
            $query .= "DELETE FROM `zPages_tr` WHERE id_page = '$id_page';";

            $selectHolders = $db->select("SELECT * FROM `zPagesHolders` WHERE id_page = '$id_page'");
            if (!empty($selectHolders)) {
                foreach ($selectHolders as $holder) {
                    $id_page_holder = $holder["id_page_holder"];

                    $query .= "DELETE FROM `zPagesHolders_tr` WHERE id_page_holder = '$id_page_holder';";
                }
            }

            $query .= "DELETE FROM `zPagesHolders` WHERE id_page = '$id_page';";
            $query .= "DELETE FROM `zPagesCategories` WHERE id_page = '$id_page';";
            $query .= "DELETE FROM `zViewsPage` WHERE id_page = '$id_page';";
            $query .= "DELETE FROM `zViewsPageByUser` WHERE id_page = '$id_page';";

            # the remaining pages are numbered again: 1, 2, 3… without gaps
            $query .= self::RENUMBER_SQL;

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

    /*
        used on files     : {}
        what does it do   : this function is used to get list of zPages categorised by their templates.
        returns           : PHP ARRAY
    */
    public function zPageGetByTemplate($id_template = NULL, $id_lang = NULL) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zPages WHERE id_template = '$id_template'");

        $result = array();
        if (!empty($query)) {
            foreach ($query as $p) {
                $newPage = new zPage($p["id_page"], $id_lang);
                array_push($result, $newPage);
            }
        }

        return $result;
    }

    /*
        used on files     : {}
        what does it do   : this function is used to get list of zPages categorised by their categories.
        returns           : PHP ARRAY
    */
    public function zPageGetByCategory($id_category = NULL, $id_lang = NULL) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zPagesCategories WHERE id_category = '$id_category'");

        $result = array();
        if (!empty($query)) {
            foreach ($query as $p) {
                $newPage = new zPage($p["id_page"], $id_lang);
                array_push($result, $newPage);
            }
        }

        return $result;
    }

    public function zPageGetOne($id_lang = 1, $id_page = NULL) {
        return new zPage($id_page, $id_lang);
    }

    /*
        used on files     : {
            "__start.php",
            "_admin/_template.tpl",
            "_starters/front/_starter.php"
        }
        what does it do   : this function is used to get list of all zPages.
        returns           : PHP ARRAY
    */
    public function zPageGetAll(
        $id_lang = 1,
        $area = "front",
        $is_product = false,
        $onlyActive = true,
        $filters = NULL,
        $sort = NULL,
        $number_of_items = NULL,
        $lightweight = NULL,
        $return_count = NULL,
        $return_ids = NULL,
        $insert_sql = NULL
    ) {
        $db = zDB::get();
        $z = new z(1);

        $query_start = "SELECT id_page FROM zPages";

        if ($is_product || $onlyActive || $area) {
            $query_start = $query_start . " WHERE ";
        }

        # if we want the list of all product page objects.
        if ($is_product) {
            $query_start = $query_start . "is_product = '1'" . (($onlyActive || $area || (isset($filters) && isset($filters["id_page"]))) ? " AND " : "");
        }

        if ($onlyActive) {
            $query_start = $query_start . "`status` = '1'" . (($area || (isset($filters) && isset($filters["id_page"]))) ? " AND " : "");
        }

        # if we want the list of all front page objects.
        if ($area) {
            $query_start = $query_start . "area = '$area'" . ((isset($filters) && isset($filters["id_page"])) ? " AND " : "");
        }

        if (isset($filters) && isset($filters["id_page"])) {
            $id_page = $filters["id_page"];
            $query_start = $query_start . "id_page = '$id_page'";
        }

        $query_start = $query_start . " ORDER BY `sort`";

        $result = array();
        $temp_features = array();

        if (isset($filters) && !empty($filters)) {
            foreach ($filters as $id_feature => $f) {
                if ($f[0] && $f[0] != "") {
                    array_push($temp_features, $id_feature);
                }
            }
        }

        if ($sort) {
            array_push($temp_features, $sort[0]);
        }

        # for the product pages
        if ($is_product) {
            # do we have any filters for the products?
            if (isset($filters) && !empty($filters) && !empty($temp_features)) {
                $features_select = $db->select("SELECT * FROM zFeatures ORDER BY sort");
                $features = array();

                foreach ($features_select as $item) {
                    $features[$item["id_feature"]] = $item;
                }

                $sql_end = "";
                $sql_extra = "";
                $order_by = "ORDER BY p.sort ASC";

                if (isset($insert_sql)) {
                    $sql_extra = $sql_extra . (isset($insert_sql["column_names"]) ? ", " . $insert_sql["column_names"] : "");
                    $sql_end = $sql_end . (isset($insert_sql["inner_join"]) ? " " . $insert_sql["inner_join"] . " " : "");
                }

                foreach ($temp_features as $key) {
                    $item = $features[$key];
                    $item_filter = isset($filters[$key]) ? $filters[$key] : $sort[0];
                    $sql_end = $sql_end . "INNER JOIN zProductFeatures f$key ON p.id_page = f$key.id_page
                        INNER JOIN zProductFeatures_tr e$key ON f$key.id_product_feature = e$key.id_product_feature
                            AND e$key.id_lang = $id_lang AND f$key.id_feature = '$key' ";

                    if ($item["multiple"] == 1) {
                        $sql_extra = $sql_extra . ", e$key.value AS 'multiple$key' ";
                    }

                    if ($item["type"] == "number") {
                        if (!empty($item_filter)) {
                            if ($item["multiple"] == 1) {
                                $sql_end = $sql_end . "AND (";

                                for ($i = $item_filter[0]; $i < ($item_filter[1] + 1) ; $i++) { 
                                    $sql_end = $sql_end . ($i > $item_filter[0] ? " OR " : "") . "FIND_IN_SET('$i', REPLACE(e$key.value, ';', ',')) > 0 ";
                                }
                                
                                $sql_end = $sql_end . ") ";
                            } else {
                                $sql_end = $sql_end . "AND e$key.value >= " . $item_filter[0] . " AND e$key.value <= " . $item_filter[1] . " ";
                                $order_by = "ORDER BY cast(e$key.value as unsigned) ASC, p.sort";
                            }
                        }
                    } elseif ($item["type"] == "option") {
                        if (!empty($item_filter)) {
                            $sql_end = $sql_end . "AND (";

                            foreach ($item_filter as $if_key => $if_value) {
                                $sql_end = $sql_end . ($if_key > 0 ? " OR " : "") . "e$key.value = " . $if_value . " ";
                            }
                            $sql_end = $sql_end . ") ";
                        }
                    } elseif ($item["type"] == "checklist") {
                        if (!empty($item_filter)) {
                            $sql_end = $sql_end . "AND (";

                            foreach ($item_filter as $if_key => $if_value) {
                                $sql_end = $sql_end . ($if_key > 0 ? " AND " : "") . "FIND_IN_SET('$if_value', REPLACE(e$key.value, ';', ',')) > 0 ";
                            }
                            $sql_end = $sql_end . ") ";
                        }
                    } elseif ($item["type"] == "daterange" && $item["multiple"] == 0) {
                        $sql_extra = $sql_extra . ", e$key.value as 'dates' ";
                    }
                }

                $sql = "SELECT p.id_page, t.value as 'page_name' " . (isset($sql_extra) ? $sql_extra : "")
                    . " FROM zPages p INNER JOIN zPages_tr t ON p.id_page = t.id_page AND t.id_lang = $id_lang " . $sql_end;
                $sql = $sql . "WHERE p.is_product = '1'" . ($onlyActive ? " AND p.status = '1'" : "") . (isset($order_by) ? $order_by : "");
                $query = $db->select($sql);
                $new_query = array();

                if (!empty($query)) {
                    foreach ($query as $k => $item) {
                        $id = $item["id_page"];
                        
                        $item["date_ranges"] = array();
                        $item["date_ranges_merged"] = array();
                        $state = "odd";

                        if (isset($item["dates"])) {
                            foreach (explode(";", $item["dates"]) as $k => $data) {
                                if ($state == "odd") {
                                    array_push($item["date_ranges"], array($data, $item["dates"][$k + 1]));
                                }
                                $state = ($state == "even" ? "odd" : "even");
                            }
                        }

                        $variations = array_filter(
                            $item,
                            function ($key) {
                                return strpos($key, "multiple") === 0;
                            },
                            ARRAY_FILTER_USE_KEY
                        );

                        if (!empty($variations)) {
                            foreach ($variations as $var_key => $var_value) {
                                $exploded = explode(";", $var_value);
                                $id_feature = str_replace("multiple", "", $var_key);
    
                                $filter = $filters[$id_feature];
                                $feature = $features[$id_feature];
    
                                if (isset($filter) && isset($feature)) {
                                    
                                    if ($feature["type"] == "daterange") {
                                        unset($variation);
                                        if (empty($item["date_ranges"])) {
                                            $state = "odd";
                                            foreach ($exploded as $k => $data) {
                                                if ($state == "odd") {
                                                    array_push($item["date_ranges"], array($data, $exploded[$k + 1]));
                                                }
                                                $state = ($state == "even" ? "odd" : "even");
                                            }
                                        }
    
                                        $filter1 = strtotime($filter[0]);
                                        $filter2 = ($z->eCommerce_type == "reservation" &&
                                            strtotime($filter[1]) > strtotime($filter[0]))
                                            ? strtotime($filter[1] . " -1 day") : strtotime($filter[1]);
    
                                        $start_merging = 0;
                                        
                                        if (!empty($item["date_ranges"])) {
                                            foreach ($item["date_ranges"] as $order => $range) {
                                                $start = strtotime($range[0]);
                                                $end = strtotime($range[1]);
        
                                                if (isset($item["date_ranges"][$order+1])) {
                                                    $start_m = $item["date_ranges"][$order+1][0];
                                                    $end_m = $item["date_ranges"][$order+1][1];
        
                                                    if (strtotime($range[1] . " +1 day") == strtotime($start_m)) {
                                                        if (!isset($item["date_ranges_merged"][$start_merging])) {
                                                            $item["date_ranges_merged"][$start_merging] = array($range[0], $end_m);
                                                        } else {
                                                            $item["date_ranges_merged"][$start_merging] = array($item["date_ranges_merged"][$start_merging][0], $end_m);
                                                        }
                                                    } else {
                                                        $start_merging++;
                                                    }
                                                }
                                                
                                                if ($filter1 >= $start && $filter1 <= $end) {
                                                    $variation = $order;
                                                }
                                            }
                                        }
                                        
                                        if (!empty($item["date_ranges_merged"])) {
                                            foreach ($item["date_ranges_merged"] as $order => $range) {
                                                $start = strtotime($range[0]);
                                                $end = strtotime($range[1]);
                                                
                                                if ($filter1 >= $start && $filter1 <= $end) {
                                                    if (!isset($variation)) {
                                                        $variation = $order;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                } else {
                                    if (!isset($variation)) {
                                        $variation = 0;
                                    }
                                }
                            }
                        
                            if (isset($variation) && !isset($new_query[$id])) {
                                $new_query[$id] = $item;
                                $new_query[$id]["variation"] = $variation;
                            }
    
                            if (isset($insert_sql) && isset($insert_sql["callback"])) {
                                $callback = $insert_sql["callback"];
                                $new_query = $callback->callback($item, $filters, $new_query);
                            }
                        } else {
                            $new_query[$id] = $item;
                        }
                    }
                }

                if ($sort) {
                    uasort($new_query, function($a, $b) use($sort){
                        $featureA = $this->findFeatureValue($a, $sort[0]);
                        $featureB = $this->findFeatureValue($b, $sort[0]);
                    
                        if ($sort[1] == ">") {
                            return $featureA > $featureB;
                        } else {
                            return $featureA < $featureB;
                        }
                    });
                }

                if (!empty($new_query) && $z->eCommerce_type == "reservation") {
                    foreach ($new_query as $id_page => $item) {
                        # get orders related to that page object.
                        $orders = $db->select("SELECT * FROM zOrders o
                            INNER JOIN zStatuses s ON s.id_status = o.id_status
                            WHERE o.id_page = '$id_page' AND s.available = 0 ORDER BY o.id_order");

                        $filterCheck = true;
                        $variations = array_filter(
                            $item,
                            function ($key) {
                                return strpos($key, "multiple") === 0;
                            },
                            ARRAY_FILTER_USE_KEY
                        );

                        foreach ($variations as $var_key => $var_value) {
                            $id_feature = str_replace("multiple", "", $var_key);

                            $filter = $filters[$id_feature];
                            $feature = $features[$id_feature];

                            if (isset($filter) && isset($feature)) {
                                if ($feature["type"] == "daterange") {
                                    $correctDateFilter = array();
                                    $filter_dates = $this->dateRange($filter[0], (
                                        ($z->eCommerce_type == "reservation" && strtotime($filter[1]) > strtotime($filter[0]))
                                            ? $filter[1] . " -1 day" : $filter[1]));

                                    if (!empty($orders)) {
                                        foreach ($orders as $order) {
                                            $dates = explode(";", $order["dates"]);
                                            $start = strtotime($dates[0]);
                                            $end = strtotime($dates[1]);

                                            foreach ($filter_dates as $day) {
                                                if ((strtotime($day) >= $start) && (strtotime($day) <= $end)) {
                                                    $correctDateFilter = array("1");
                                                }
                                            }
                                        }
                                    }

                                    if (in_array("1", $correctDateFilter)) {
                                        $filterCheck = false;
                                    }
                                }
                            }
                        }

                        if ($filterCheck) {
                            array_push($result, $item);
                        }
                    }
                }
            } else {
                $temp_result = array();
                $query = $db->select($query_start);

                if (!empty($query)) {
                    foreach ($query as $page) {
                        array_push($temp_result, $page["id_page"]);
                    }
                    $result = $temp_result;
                }
            }
        } else {
            $temp_result = array();
            $query = $db->select($query_start);

            if (!empty($query)) {
                foreach ($query as $page) {
                    array_push($temp_result, $page["id_page"]);
                }
                $result = $temp_result;
            }
        }
        
        if ($return_ids) {
            return $result;
        } else {
            $count = count($result);
            $all_page_ids = array_column($result, "id_page");
    
            if (!empty($result)) {
                $result = $this->zPageGetAllByIds($id_lang, $result, $number_of_items, $lightweight);
            }
    
            return $return_count ? [$result, $count, $all_page_ids] : $result;
        }
    }

    /*
        used on files     : {
        }
        what does it do   : this function is used to get list of all zPages entered in an array of page ids.
        returns           : PHP ARRAY
    */
    public function zPageGetAllByIds($id_lang = 1, $page_ids = NULL, $page_range = NULL, $lightweight = NULL) {
        $result = [];
        $db = zDB::get();

        if (!empty($page_ids)) {
    
            if ($page_range) {
                $page_ids = array_slice($page_ids, $page_range[0], $page_range[1]);
            }

            foreach ($page_ids as $inside) {
                $id_page = gettype($inside) == "array" ? $inside["id_page"] : $inside;

                if (isset($lightweight)) {
                    $page_obj = [];
                    $page_obj["id"] = $id_page;

                    if (gettype($inside) == "array") {
                        $page_obj["name"] = $inside["page_name"];

                        if (isset($inside["variation"])) {
                            $page_obj["variation"] = $inside["variation"];
                        }
                    } else {
                        $query = $db->select("SELECT * FROM zPages_tr WHERE id_page = '$id_page' AND id_lang = '$id_lang'");
                        $page_obj["name"] = $query[0]["value"];
                    }

                    if (isset($lightweight["features"])) {
                        $page_obj["features"] = [];
                        foreach ($lightweight["features"] as $id_feature) {
                            $feature = new zFeature($id_feature, $id_lang, $id_page);
                            $page_obj["features"][$id_feature] = $feature;
                        }
                    }

                    if (isset($lightweight["holders"])) {
                        $page_obj["holders"] = [];
                        foreach ($lightweight["holders"] as $id_holder => $data) {
                            $holder = new zHolder($id_holder, $id_lang, $id_page, $data[0], $data[1]);
                            $page_obj["holders"][$id_holder] = $holder;
                        }
                    }

                    $result[] = $page_obj;
                } else {
                    # create a page object from the row found in the database.
                    $page_obj = new zPage($id_page, $id_lang);
                    $result[] = $page_obj;
                }
            }
        }

        return $result;
    }

    /*
        used on files     : {
            "_starters/back/layouts/pages/create/starter.php",
            "_starters/back/layouts/pages/edit/starter.php"
        }
        what does it do   : this function is called both when creating a new zPage, or editing a zPage.
        returns           : HTML OUTPUT
    */
    public function zPageGetSubpageSelector($id_page = NULL, $id_lang = NULL) {
        $db = zDB::get();

        $result = "";
        $allPages = $this->zPageGetAll($id_lang, "front");
        $mainPage = new zPage($id_page, $id_lang);
        if (!empty($allPages)) {
            foreach ($allPages as $zPage) {
                $sub = ($mainPage->isSubpage && $mainPage->subpageOf == $zPage->id) ? true : null;
                if ($zPage->id !== $id_page) {
                    $result .= "<option value='" . $zPage->id . "'" . ($sub ? "selected" : "") . ">" . htmlspecialchars((string) $zPage->name) . "</option>";
                }
            }
        }

        return $result;
    }

    public function zPageSearchByName(
        $id_lang = 1,
        $onlyProduct = false,
        $onlyActive = true,
        $area = "front",
        $search = NULL,
        $number_of_items = NULL,
        $return_count = NULL
    ) {
        $db = zDB::get();

        $page_ids = [];
        $result = [];
        $search = str_replace("ş", "s", $search);
        $search = str_replace("ı", "i", $search);
        $search = str_replace("ğ", "g", $search);
        $search = str_replace("Ş", "s", $search);
        $search = str_replace("İ", "i", $search);
        $search = str_replace("Ğ", "g", $search);
        $sql = "SELECT *
        FROM   `zPages` p
               INNER JOIN `zPages_tr` t
                       ON p.id_page = t.id_page
        WHERE  p.area = '$area' AND t.id_lang = '$id_lang'
               AND t.value LIKE '%$search%'
               ".($area == "front" ? " AND p.id_page > 1000" : "")."
               ".($onlyProduct == true ? " AND p.is_product = 1" : "")."
               ".($onlyActive == true ? " AND p.status = 1" : "")."; ";
        $query = $db->select($sql);

        if (!empty($query)) {
            foreach ($query as $p) {
                $id_page = $p["id_page"];
                $page_ids[] = $id_page;
            }

            $count = count($page_ids);

            if ($number_of_items) {
                $page_ids = array_slice($page_ids, $number_of_items[0], $number_of_items[1]);
            }

            foreach ($page_ids as $id_page) {
                $result[] = new zPage($id_page, $id_lang);
            }
        }

        return $return_count ? [$result, $count] : $result;
    }

    /*
        used on files     : {
        }
        what does it do   : this function is used to get the list of product zPages.
        returns           : DIFFERS
    */
    public function zPageHandleAllProducts(
        $id_lang = 1,
        $return_type = "object",
        $get = [],
        $data = NULL,
        $zSmarty = NULL,
        $zPage = NULL
    ) {
        $z = new z(1);
        $db = zDB::get();
        $rowperpage = $z->eCommerce_maximum_products;
        $check_feature_urls = $db->select("SELECT * FROM `zFeatures` WHERE `url` != ''");

        if (isset($get["page_number"])) {
            $data["page_number"] = $get["page_number"];
        }

        if (isset($data["page_number"])) {
            $start = ($data["page_number"] * $rowperpage) - $rowperpage;
            $page_range = [$start, $rowperpage];
        } else {
            $page_range = [0, $rowperpage];
        }

        if ($zPage->is_all && $zPage->all_options && isset($zPage->all_options["filters"])) {
            $data["filters"] = $zPage->all_options["filters"];
        }

        if (isset($get["filters"])) {
            $data["filters"] = $get["filters"];
        }
        
        foreach ($check_feature_urls as $value) {
            if (isset($get[$value["url"]])) {
                if (!isset($data["filters"])) {
                    $data["filters"] = array();
                }
                
                $data["filters"][$value["id_feature"]] = explode(";", $get[$value["url"]]);
            }
        }

        function hasEmptyValue($array) {
            return !empty(array_filter($array, function($value) {
                return $value !== "";
            }));
        }

        if (isset($get["sort"]) && strpos((string) $get["sort"], ";") !== false) {
            $get["sort"] = explode(";", $get["sort"]);
        }

        $filters = isset($data["filters"]) ? array_filter($data["filters"], "hasEmptyValue") : null;
        $sort = isset($get["sort"]) ? $get["sort"] : null;
        $lightweight = $zPage->is_all ? $zPage->all_options : null;
        $lightweight = isset($data["lightweight"]) ? $data["lightweight"] : $lightweight;

        $return_ids = isset($get["return_ids"]) ? true : null;
        $return_ids = isset($data["return_ids"]) ? true : $return_ids;

        $insert_sql = isset($zSmarty->tpl_vars["insert_sql"]) ? $zSmarty->tpl_vars["insert_sql"]->value : null;

        if (isset($get["search"])) {
            $getAll = $this->zPageSearchByName($id_lang, true, true, "front", $get["search"], $page_range, true);
            $products = $getAll[0];
            $zSmarty->assign("totalProductCount", $getAll[1]);
        } else {
            $getAll = $this->zPageGetAll($id_lang, "front", true, true, $filters, $sort, $page_range, $lightweight, true, $return_ids, $insert_sql);
            if ($return_ids) {
                $products = $getAll;
            } else {
                $products = $getAll[0];
                $zSmarty->assign("totalProductCount", $getAll[1]);
                $zSmarty->assign("totalProductIds", $getAll[2]);
            }
        }

        if ($return_type == "text" && !$return_ids) {
            foreach ($products as $product) {
                $zSmarty->assign("product", $product);
                $id = $lightweight ? $product["id"] : $product->id;
                echo $zSmarty->fetch($zPage->zPageGetTemplateDir("/", $z) . "product/product_small.tpl", $id, $id);
            }
            die ();
        } else {
            return $products;
        }
    }

    #
    # internal functions
    #

    /*
        what does it do   : this function is used to get the id of the last saved holder to the database.
        returns           : INTEGER
    */
    private function zPageGetHolderLastId() {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zPagesHolders ORDER BY id_page_holder");

        $result = 0;
        if (!empty($query)) {
            foreach ($query as $p) {
                $result = $p["id_page_holder"];
            }
        }

        return $result;
    }

    /*
        what does it do   : this function is used to get the id of the last saved feature to the database.
        returns           : INTEGER
    */
    private function zPageGetFeatureLastId() {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zProductFeatures ORDER BY id_product_feature");

        $result = 0;
        if (!empty($query)) {
            foreach ($query as $p) {
                $result = $p["id_product_feature"];
            }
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

    private function findFeatureValue($array, $id_feature) {
        $variation = $array["variation"];
        $data = explode(";", $array["multiple" . $id_feature]);
        if (isset($data) && !empty($data)) {
            if (isset($data[$variation])) {
                return $data[$variation];
            } else {
                return $data[0];
            }
        } else {
            return 0;
        }
    }
}
