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

if (strpos("$_SERVER[REQUEST_URI]", "zTools.php") !== false) {
    header("location: index.php");
}

class zTools {
    public static $instance;

    public function __construct() {
        self::$instance = $this;
    }

    public static function get() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    # get languages by id
    public function zToolsGetLangById($id_lang) {
        $db = zDB::get();

        // languages table
        $language_result = $db->select("SELECT * FROM zLanguages WHERE id_lang = '$id_lang'");

        if (!empty($language_result)) {
            return new zLanguage($language_result[0]["id_lang"]);
        }
    }

    # get languages by language code
    public function zToolsGetLangByCode($iso_code) {
        $db = zDB::get();

        // languages table
        $language_result = $db->select("SELECT * FROM zLanguages WHERE iso_code = '$iso_code'");

        if (!empty($language_result)) {
            return new zLanguage($language_result[0]["id_lang"]);
        }
    }

    # get languages by language name
    public function zToolsGetLangByName($name) {
        $db = zDB::get();

        // languages table
        $language_result = $db->select("SELECT * FROM zLanguages WHERE name = '$name'");

        if (!empty($language_result)) {
            return new zLanguage($language_result[0]["id_lang"]);
        }
    }

    # get all language objects
    public function zToolsGetAllLangs($onlyActive = NULL) {
        $db = zDB::get();

        $languages = array();

        // languages table
        $language_result = $db->select("SELECT * FROM zLanguages ORDER BY id_lang");

        if (!empty($language_result)) {
            foreach ($language_result as $l){
                $lang = new zLanguage($l["id_lang"]);
                if (isset($onlyActive) && $onlyActive == true && $lang->disabled) {} else {
                    array_push($languages, $lang);
                }
            }
        }

        return $languages;
    }

    # get the languages name
    public function zToolsGetLangName($id_lang) {
        $db = zDB::get();

        $result = $db->select("SELECT * FROM zLanguages WHERE id_lang = '$id_lang'");
        if($result[0])$l=$result[0];

        return $l["name"];
	}

    # get the languages name
    public function zToolsGetLangCode($id_lang) {
        $db = zDB::get();

        $result = $db->select("SELECT * FROM zLanguages WHERE id_lang = '$id_lang'");
        if($result[0])$l=$result[0];

        return $l["iso_code"];
	}

    # get languages and their names from database
    public function zToolsGetLanguages($id_lang = NULL, $onlyActive = NULL) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zLanguages");

        if (!empty($query)) {
            foreach ($query as $l){
                $zLanguage = new zLanguage($l["id_lang"]);

                if (isset($onlyActive) && $onlyActive == true && $zLanguage->disabled) {} else {
                    echo "<option value='" . $l["id_lang"] . "'"
                        . ((isset($id_lang) && $id_lang == $l["id_lang"]) ? "selected" : "") . ">"
                        .$l["name"]."</option>";
                }
            }
        }
    }

    # get templates and their names from database
    public function zToolsGetTemplates($id_lang = NULL) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zTemplates_tr WHERE id_lang = '$id_lang'");

        if (!empty($query)) {
            foreach ($query as $h){
                echo "<option value='" . $h["id_template"] . "'>"
                    .$h["value"]."</option>";
            }
        } else {
            $query = $db->select("SELECT * FROM zTemplates_tr WHERE id_lang = '1'");
            foreach ($query as $h){
                echo "<option value='" . $h["id_template"] . "'>"
                    .$h["value"]."</option>";
            }
        }
    }

    # templates with their names and code files, for the design page
    public function zToolsGetTemplateList($id_lang = NULL) {
        $result = array();
        $query = zDB::get()->select("SELECT id_template FROM zTemplates ORDER BY id_template");

        foreach ($query ?: array() as $row) {
            $template = new zTemplate((int) $row["id_template"], (int) $id_lang);
            $file = "_templates/" . (int) $row["id_template"] . "/_template.tpl";
            $result[] = (object) array(
                "id" => (int) $row["id_template"],
                "name" => $template->name,
                "blocks" => $template->blocks,
                "file" => $file,
                "exists" => is_file(__DIR__ . "/../" . $file),
            );
        }

        return $result;
    }

    # get ranks and their names from database
    public function zToolsGetRanks($id_lang = NULL, $id_rank = NULL) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zRanks");

        if (!$id_lang) {
            $id_lang = "1";
        }

        $final = "";
        if (!empty($query)) {
            foreach ($query as $r){
                $rank = $r["id_rank"];
                $trans = $db->select("SELECT * FROM zRanks_tr WHERE id_rank = '$rank' AND id_lang = '$id_lang'");

                $final .= "<option value='" . $rank . "' "
                       . ((isset($id_rank) && $id_rank == $rank) ? "selected" : "")
                       . ">".$trans[0]["value"]."</option>";
            }
        }

        return $final;
    }

    # warning messages on top of every form
    public function zToolsFormWarning($success = NULL, $error = NULL) {
        if(!empty($error)) {
        	echo "<div class='zShow-alert alertBack whiteText animation zAlert bottom-20 font-16'>" . $error
                . "<div class='floatingTheRight'><i class='hollyMid far fa-times'></i></div>"
                . "<div class='zTog-alert pointThis floatingTheRight' style='z-index:5;height:100%;width:30px'></div></div>";
        }

        if(!empty($success)) {
        	echo "<div class='zShow-alert succBack whiteText animation zAlert bottom-20 font-16'>" . $success
                . "<div class='floatingTheRight'><i class='hollyMid far fa-times'></i></div>"
                . "<div class='zTog-alert pointThis floatingTheRight' style='z-index:5;height:100%;width:30px'></div></div>";
        }
    }

    # page view counter
    public function zToolsViewCounter($id_page, $zUser = NULL) {
        $db = zDB::get();
        $date = date("Y-m-d");

        if (isset($zUser) && isset($zUser->name)) {
            $user = $zUser->name . " " . $zUser->surname;
        } else {
            $user = $_SERVER["REMOTE_ADDR"];
        }

        $check_idp = $db->select("SELECT * FROM zPages WHERE id_page = '$id_page' AND area = 'front'");

        if (!empty($check_idp)) {
            $id_page = $check_idp[0]["id_page"];

            $check_page_by_user = $db->select("SELECT * FROM zViewsPageByUser WHERE id_page = '$id_page' AND ip_user = '$user' AND DATE_FORMAT(date, '%Y-%m-%d') = '$date'");
            if (!empty($check_page_by_user)) {
                $update_page_by_user = $db->execute("UPDATE `zViewsPageByUser` SET value = value+1 WHERE id_page = '$id_page' AND ip_user = '$user' AND DATE_FORMAT(date, '%Y-%m-%d') = '$date'");
            } else {
                $insert_page_by_user = $db->execute("INSERT INTO `zViewsPageByUser` (id_page, ip_user, value, date) VALUES ('$id_page', '$user', '1', '$date')");
            }

            $check_page = $db->select("SELECT * FROM zViewsPage WHERE id_page = '$id_page' AND DATE_FORMAT(date, '%Y-%m-%d') = '$date'");
            if (!empty($check_page)) {
                $update_page = $db->execute("UPDATE `zViewsPage` SET value = value+1 WHERE id_page = '$id_page' AND DATE_FORMAT(date, '%Y-%m-%d') = '$date'");
            } else {
                $insert_page = $db->execute("INSERT INTO `zViewsPage` (id_page, value, date) VALUES ('$id_page', '1', '$date')");
            }

            $check_total = $db->select("SELECT * FROM zViewsTotal WHERE DATE_FORMAT(date, '%Y-%m-%d') = '$date'");
            if (!empty($check_total)) {
                $id_views_total = $check_total[0]["id_views_total"];
                $update_total = $db->execute("UPDATE `zViewsTotal` SET value = value+1 WHERE id_views_total = '$id_views_total'");
            } else {
                $insert_total = $db->execute("INSERT INTO `zViewsTotal` (value, date) VALUES ('1', '$date')");
            }
        }
    }

    # get total page view number
    public function zToolsViewsTotal() {
        $db = zDB::get();

        $total = $db->select("SELECT * FROM zViewsTotal");

        $value = 0;

        if (!empty($total)) {
            foreach ($total as $i) {
                $value = $value + $i["value"];
            }
        }

        return $value;
    }

    public function zToolsViewsTotalForPeriod($period = NULL, $id_page = NULL, $specDate = NULL, $start = NULL) {
        $db = zDb::get();

        $result = array();
        $date = date("Y-m-d");

        if ($start) {
            $specDate = date("Y-m-d", strtotime(($specDate ? $specDate . " " : "")."-".$start." days"));
        }

        if ($specDate) {
            $date = date("Y-m-d", strtotime($specDate));
        }

        if (!$period) {
            $period = 7;
        }

        for ($i = 1; $i <= $period; $i++) {
            if (isset($id_page)) {
                $query = $db->select("SELECT * FROM zViewsPage WHERE id_page = '$id_page' AND DATE_FORMAT(date, '%Y-%m-%d') = '$date'");
            } else {
                $query = $db->select("SELECT * FROM zViewsTotal WHERE DATE_FORMAT(date, '%Y-%m-%d') = '$date'");
            }
            array_push($result, (!empty($query) ? $query[0]["value"] : "0"));
            $date = date("Y-m-d", strtotime(($specDate ? $specDate . " " : "")."-".$i." days"));
        }

        return $result;
    }

    public function zToolsViewsByPagesNumbers() {
        $db = zDB::get();

        $check_total = $db->select("SELECT * FROM zViewsPage WHERE id_page > '1000' ORDER BY id_page");

        $result = array();
        $ids = array();

        if (!empty($check_total)) {
            foreach ($check_total as $page) {
                if ($ids[$page["id_page"]]) {
                    $ids[$page["id_page"]] = $ids[$page["id_page"]] + $page["value"];
                } else {
                    $ids[$page["id_page"]] = $page["value"];
                }
            }
        }

        if (!empty($ids)) {
            foreach ($ids as $id) {
                array_push($result, $id);
            }
        }

        return $result;
    }

    public function zToolsViewsByPagesNames($id_lang = NULL) {
        $db = zDB::get();

        $check_total = $db->select("SELECT DISTINCT id_page FROM zViewsPage WHERE id_page > '1000' ORDER BY id_page");

        $result = array();
        if (!empty($check_total)) {
            foreach ($check_total as $page) {
                $id_page = $page["id_page"];
                $query = $db->select("SELECT * FROM zPages_tr WHERE id_page = '$id_page' AND id_lang = '$id_lang'");
                if (!empty($query)) {
                    array_push($result, $query[0]["value"]);
                } else {
                    $query = $db->select("SELECT * FROM zPages_tr WHERE id_page = '$id_page' AND id_lang = '1'");
                    array_push($result, $query[0]["value"]);
                }
            }
        }

        return $result;
    }

    # get total user number
    public function zToolsUsersTotal() {
        $db = zDB::get();

        $query = $db->select("SELECT count(id_user) cnt FROM zUsers");
        if(!empty($query))$data=$query[0];

        return $data["cnt"];
    }

    # get total user number
    public function zToolsPagesTotal() {
        $db = zDB::get();

        $query = $db->select("SELECT count(id_page) cnt FROM zPages WHERE area = 'front'");
        if(!empty($query))$data=$query[0];

        return $data["cnt"];
    }

    # get total user number
    public function zToolsIssetVariables($data = NULL) {
        foreach ($data as $in) {
            if (!isset($in)) {
                $in = "";
            }
        }
    }

    # copied from https://stackoverflow.com/questions/4356289/php-random-string-generator
    public function generateRandomString($length = 20) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function zToolsCreate($data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if(!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $name = $db->trim($trimmedData["site_name"]);
            $cookie_key = $this->generateRandomString();

            if((!$name)) {
				throw new Exception($zThis["The information is missing."]);
			}

            # check if the site already exists
            $check = $db->select("SELECT id_z FROM z WHERE name = '$name'");

            if($check[0]["id_z"]) {
                throw new Exception($zThis["A site with the exact name provided already exists."]);
            }
            $query = $db->execute("INSERT INTO `z` (name, cookie_key, status, error) VALUES ('$name', '$cookie_key', 'enabled', 'enabled')");
            if($query) {} else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    public function zToolsGetAllHolders($id_lang) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zHolders");

        $result = array();

        if (!empty($query)) {
            foreach ($query as $holder) {
                array_push($result, new zHolder($holder["id_holder"], $id_lang));
            }
        }

        return $result;
    }

    public function zToolsHolderUpdate(array $data) {
        $db = zDB::get();
        $zThis = zThis::get();

        $types = isset($data["partial_types"]) && is_array($data["partial_types"]) ? array_values($data["partial_types"]) : array();
        $langs = isset($data["id_lang"]) && is_array($data["id_lang"]) ? $data["id_lang"] : array();
        if (empty($types) || empty($langs)) {
            throw new Exception($zThis->value("The information is missing."));
        }

        $allowed = array("input", "text", "image", "images", "categorylist", "option", "link", "checklist", "feature", "featurelist", "no");
        $multiple = array();
        foreach ($types as $key => $type) {
            if (!in_array($type, $allowed, true)) {
                throw new Exception($zThis->value("The information is missing."));
            }
            if (isset($data["multiple-" . ($key + 1)])) {
                $multiple[] = $type;
            }
        }

        $conn = $db->conn;
        $esc = function ($value) use ($conn) { return mysqli_real_escape_string($conn, (string) $value); };
        $id_holder = isset($data["id_holder"]) ? trim((string) $data["id_holder"]) : "";
        $isNew = $id_holder === "";

        if (!$isNew && !ctype_digit($id_holder)) {
            throw new Exception($zThis->value("The information is missing."));
        }

        // one statement at a time, in a transaction: every failure is reported, nothing is half saved
        mysqli_query($conn, "SET NAMES utf8mb4");
        mysqli_begin_transaction($conn);
        try {
            if ($isNew) {
                $max = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(MAX(id_holder), 0) FROM zHolders FOR UPDATE"));
                $id_holder = (string) ((int) $max[0] + 1);
                $ok = mysqli_query($conn, "INSERT INTO `zHolders` (id_holder, partials, multiple) VALUES ("
                    . (int) $id_holder . ", '" . $esc(implode(";", $types)) . "', '" . $esc(implode(";", $multiple)) . "')");
            } else {
                $ok = mysqli_query($conn, "UPDATE `zHolders` SET partials = '" . $esc(implode(";", $types)) . "', multiple = '"
                    . $esc(implode(";", $multiple)) . "' WHERE id_holder = " . (int) $id_holder);
            }
            if (!$ok) {
                throw new Exception(mysqli_error($conn));
            }

            foreach ($langs as $id_lang) {
                $id_lang = (int) $id_lang;
                $holder_name = isset($data["holder_name"][$id_lang]) ? (string) $data["holder_name"][$id_lang] : "";
                $names = isset($data["partial_names"][$id_lang]) && is_array($data["partial_names"][$id_lang]) ? $data["partial_names"][$id_lang] : array();
                $options = "";

                foreach ($types as $key => $type) {
                    $opt = isset($data["options-" . ($key + 1) . "-"][$id_lang]) && is_array($data["options-" . ($key + 1) . "-"][$id_lang])
                        ? $data["options-" . ($key + 1) . "-"][$id_lang] : array();
                    if (!empty(array_filter($opt, "strlen"))) {
                        $options .= "[" . implode(";", $opt) . "]";
                    }
                }

                $values = "`value` = '" . $esc($holder_name) . "', `names` = '" . $esc(implode(";", $names)) . "', `options` = '" . $esc($options) . "'";
                $exists = mysqli_query($conn, "SELECT 1 FROM zHolders_tr WHERE id_holder = " . (int) $id_holder . " AND id_lang = " . $id_lang);
                // a language added after the holder was created gets its row here
                $ok = $exists && mysqli_num_rows($exists)
                    ? mysqli_query($conn, "UPDATE `zHolders_tr` SET " . $values . " WHERE id_holder = " . (int) $id_holder . " AND id_lang = " . $id_lang)
                    : mysqli_query($conn, "INSERT INTO `zHolders_tr` SET id_holder = " . (int) $id_holder . ", id_lang = " . $id_lang . ", " . $values);
                if (!$ok) {
                    throw new Exception(mysqli_error($conn));
                }
            }

            mysqli_commit($conn);
        } catch (Exception $e) {
            mysqli_rollback($conn);
            throw new Exception($zThis->value("Cannot connect to database.") . " " . $e->getMessage());
        }

        // a new holder needs its code file, or every page that shows it fails
        self::zToolsHolderFile((int) $id_holder);

        return true;
    }

    # creates "_holders/<id>/_holder.tpl" (and index.php) when it is missing
    public static function zToolsHolderFile($id_holder) {
        $dir = __DIR__ . "/../_holders/" . (int) $id_holder;
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        if (!is_file($dir . "/index.php")) {
            @file_put_contents($dir . "/index.php", "<?php\nheader(\"Location: ../../\");\nexit;\n");
        }
        if (!is_file($dir . "/_holder.tpl")) {
            @file_put_contents($dir . "/_holder.tpl", "{* holder " . (int) $id_holder . ": write its HTML here (admin > design > holders > edit code) *}\n"
                . "<div class=\"zHolder-" . (int) $id_holder . "\"></div>\n");
        }
    }

    public function zToolsHolderDelete(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_holder = $db->trim($trimmedData["id_holder"]);

            $query = "";

            # run the query
            $query .= "DELETE FROM `zHolders` WHERE id_holder = '$id_holder';";
            $query .= "DELETE FROM `zHolders_tr` WHERE id_holder = '$id_holder';";
            $query .= "DELETE FROM `zPagesHolders` WHERE id_holder = '$id_holder';";

            $selectHolders = $db->select("SELECT * FROM `zPagesHolders` WHERE id_holder = '$id_holder'");
            if (!empty($selectHolders)) {
                foreach ($selectHolders as $holder) {
                    $id_page_holder = $holder["id_page_holder"];

                    $query .= "DELETE FROM `zPagesHolders_tr` WHERE id_page_holder = '$id_page_holder';";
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

    public function zToolsGetAllStatuses($id_lang = NULL) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zStatuses ORDER BY id_status");

        $result = array();

        if (!empty($query)) {
            foreach ($query as $holder) {
                array_push($result, new zStatus($holder["id_status"], $id_lang));
            }
        }

        return $result;
    }

    public function zToolsGetLastStatus() {
        $db = zDB::get();
        $check_ids = $db->select("SELECT * FROM `zStatuses` ORDER BY id_status");
        $id = 0;

        if (!empty($check_ids)) {
            foreach ($check_ids as $ch) {
                $id = $ch["id_status"];
            }
        }

        return $id;
    }

    public function zToolsStatusUpdate(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $id_status = $data["id_status"];
            $available = isset($data["available"]) ? 1 : 0;

            if (isset($id_status) && $id_status != "") {
                $query .= "UPDATE `zStatuses` SET `available` = '$available' WHERE id_status = $id_status;";

                $prepare = $data["id_lang"];
                foreach ($prepare as $lang) {
                    $value = $data["value"][$lang];
                    $value = str_replace("'", "\'", $value);
                    $query .= "UPDATE `zStatuses_tr` SET `value` = '$value' WHERE id_status = $id_status AND id_lang = $lang;";
                }
            } else {
                $check_ids = $db->select("SELECT * FROM `zStatuses` ORDER BY id_status");
                $id_status = 0;
                if (!empty($check_ids)) {
                    foreach ($check_ids as $ch) {
                        $id_status = $ch["id_status"];
                    }
                }
                $id_status = $id_status + 1;

                $query = "INSERT INTO `zStatuses` (`id_status`, `available`) VALUES ($id_status, '$available');";

                $prepare = $data["id_lang"];
                foreach ($prepare as $lang) {
                    $value = $data["value"][$lang];
                    $value = str_replace("'", "\'", $value);
                    $query .= "INSERT INTO `zStatuses_tr` (`id_status`, `id_lang`, `value`) VALUES ($id_status, $lang, '$value');";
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

    public function zToolsStatusDelete(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_status = $db->trim($trimmedData["id_status"]);

            $query = "";

            # run the query
            $query .= "DELETE FROM `zStatuses` WHERE id_status = '$id_status';";
            $query .= "DELETE FROM `zStatuses_tr` WHERE id_status = '$id_status';";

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

    public function zToolsGetAllPaymentMethods($id_lang = 1, $onlyActive = true) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zPaymentMethods ORDER BY id_payment_method");

        $result = array();

        if (!empty($query)) {
            foreach ($query as $method) {
                $method = new zPaymentMethod($method["id_payment_method"], $id_lang);

                if ($onlyActive) {
                    if ($method->is_active) {
                        array_push($result, $method);
                    }
                } else {
                    array_push($result, $method);
                }
            }
        }

        return $result;
    }

    public function zToolsPaymentMethodUpdate(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $id_payment_method = $data["id_payment_method"];
            $active = isset($data["active"]) ? 1 : 0;
            $has_link = isset($data["has_link"]) ? 1 : 0;

            $prefs = isset($data["prefs"]) ? json_encode($data["prefs"], JSON_UNESCAPED_UNICODE) : "{}";

            if (isset($id_payment_method) && $id_payment_method != "") {
                $query .= "UPDATE `zPaymentMethods` SET 
                    `is_active` = '$active',
                    `has_link` = '$has_link',
                    `prefs` = '$prefs'
                    WHERE id_payment_method = $id_payment_method;";

                $prepare = $data["id_lang"];
                foreach ($prepare as $lang) {
                    $value = $data["value"][$lang];
                    $value = str_replace("'", "\'", $value);
                    $query .= "UPDATE `zPaymentMethods_tr` SET `value` = '$value' WHERE id_payment_method = $id_payment_method AND id_lang = $lang;";
                }
            } else {
                $check_ids = $db->select("SELECT * FROM `zPaymentMethods` ORDER BY id_payment_method");
                $id_payment_method = 0;
                if (!empty($check_ids)) {
                    foreach ($check_ids as $ch) {
                        $id_payment_method = $ch["id_payment_method"];
                    }
                }
                $id_payment_method = $id_payment_method + 1;

                $query = "INSERT INTO `zPaymentMethods` (`id_payment_method`, `is_active`, `has_link`, `link_features`) VALUES ($id_payment_method, '$active', '$has_link', '');";

                $prepare = $data["id_lang"];
                foreach ($prepare as $lang) {
                    $value = $data["value"][$lang];
                    $value = str_replace("'", "\'", $value);
                    $query .= "INSERT INTO `zPaymentMethods_tr` (`id_payment_method`, `id_lang`, `value`) VALUES ($id_payment_method, $lang, '$value');";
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

    public function zToolsPaymentMethodDelete(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_payment_method = $db->trim($trimmedData["id_payment_method"]);

            $query = "";

            # run the query
            $query .= "DELETE FROM `zPaymentMethods` WHERE id_payment_method = '$id_payment_method';";
            $query .= "DELETE FROM `zPaymentMethods_tr` WHERE id_payment_method = '$id_payment_method';";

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

    public function zToolsGetAllCurrencies() {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zCurrencies ORDER BY id_currency");

        $result = array();

        if (!empty($query)) {
            foreach ($query as $cur) {
                array_push($result, new zCurrency($cur["id_currency"]));
            }
        }

        return $result;
    }

    public function zToolsGetCurrencyByName($currency = NULL) {
        $db = zDB::get();

        $query = $db->select("SELECT * FROM zCurrencies WHERE name = '$currency'");

        if (!empty($query)) {
            return new zCurrency($query[0]["id_currency"]);
        }
    }

    private function zToolsSideAutomate($cond, $id, $classes1, $classes2) {
        $condition = "";

        foreach ($cond as $c) {
            $condition .= $id == $c;
        }

        if ($condition) {
            return $classes1;
        } else {
            return $classes2;
        }
    }

    public function zToolsSideColor($cond, $id) {
        return $this->zToolsSideAutomate($cond, $id, "back5 color-white", "zHov-grayBack1 animSlow text4");
    }

    public function zToolsSideIconColor($cond, $id) {
        return $this->zToolsSideAutomate($cond, $id, "whiteText", "text6");
    }

    public function zToolsSideLinkItem($cond, $id) {
        return $this->zToolsSideAutomate($cond, $id, "text5", "animSlow text4 zHov-text5 zHov-padL-5");
    }

    public function zToolsSideToggleOpt($cond, $id) {
        return $this->zToolsSideAutomate($cond, $id, "toggled", "displayNone");
    }
}
