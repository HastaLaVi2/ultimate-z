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

if (strpos("$_SERVER[REQUEST_URI]", "zTemplate.php") !== false) {
    header("location: index.php");
}

class zTemplate {
    public $id;
    public $name;
    public $blocks;
    public $folder;

    # folder names of the templates: id => folder ("" = the old numeric folder)
    private static $folders = null;

    # names a folder of _templates cannot have
    const RESERVED = array("_main", "_lang", "cache", "error", "index");

    /*
        the folder of a template, relative to the site root, with a slash at the end:
        _templates/<folder>/ when the template has a folder name, otherwise _templates/<id>/.
        template 0 (the account pages) lives in _templates/system/.
    */
    public static function dir($id_template) {
        $id = (int) $id_template;
        $root = dirname(__DIR__) . "/";

        if (self::$folders === null) {
            self::$folders = array();
            $rows = zDB::get()->select("SELECT * FROM zTemplates");
            foreach (is_array($rows) ? $rows : array() as $row) {
                self::$folders[(int) $row["id_template"]] = isset($row["folder"]) ? (string) $row["folder"] : "";
            }
        }

        $folder = isset(self::$folders[$id]) ? self::$folders[$id] : "";
        if ($folder === "" && $id === 0) {
            $folder = "system";
        }
        if ($folder !== "" && is_dir($root . "_templates/" . $folder)) {
            return "_templates/" . $folder . "/";
        }
        return "_templates/" . $id . "/";
    }

    /*
        makes a template the theme of the site: the account pages (login, signup, account, payment …)
        use it, and the pages that used the old site theme move to it.
        returns true or an error message.
    */
    public static function makeSiteTheme($id_template) {
        $id = (int) $id_template;
        $db = zDB::get();
        if (!$db->select("SELECT id_template FROM zTemplates WHERE id_template = '" . $id . "' AND area = 'front'")) {
            return "Template not found.";
        }
        $old = $db->select("SELECT main_template FROM z WHERE id_z = '1'");
        $old = !empty($old) ? (int) $old[0]["main_template"] : 0;
        if (!$db->execute("UPDATE z SET main_template = '" . $id . "' WHERE id_z = '1'")) {
            return "Change has failed.";
        }
        if ($old && $old !== $id) {
            $db->execute("UPDATE zPages SET id_template = '" . $id . "' WHERE area = 'front' AND id_page > 1000 AND id_template = '" . $old . "'");
        }
        return true;
    }

    # is this a name a template folder can have?
    public static function validFolder($folder) {
        return is_string($folder) && preg_match('/^[a-z][a-z0-9_-]{1,39}$/', $folder) && !in_array($folder, self::RESERVED, true);
    }

    /*
        gives a template a folder name: moves _templates/<old>/ to _templates/<new>/ and saves the name.
        returns true or an error message.
    */
    public static function rename($id_template, $folder) {
        $id = (int) $id_template;
        $folder = strtolower(trim((string) $folder));
        $root = dirname(__DIR__) . "/";

        if (!self::validFolder($folder)) {
            return "Use 2-40 small letters, numbers, \"-\" or \"_\", starting with a letter.";
        }
        $from = rtrim(self::dir($id), "/");
        $to = "_templates/" . $folder;
        if ($from === $to) {
            return true;
        }
        if (file_exists($root . $to)) {
            return "A folder with this name already exists.";
        }
        if (is_dir($root . $from) && !@rename($root . $from, $root . $to)) {
            return "The folder cannot be renamed. Give the web server write permission to _templates.";
        }
        if (!is_dir($root . $to) && !@mkdir($root . $to, 0755)) {
            return "The folder cannot be created.";
        }

        $db = zDB::get();
        if (!$db->execute("UPDATE zTemplates SET folder = '" . $db->trim($folder) . "' WHERE id_template = '" . $id . "'")) {
            @rename($root . $to, $root . $from);
            return "The folder name cannot be saved.";
        }
        self::$folders = null;
        return true;
    }

    # connect to database
    public function __construct($id_template = NULL, $id_lang = NULL) {
        $db = zDB::get();

        $this->id = $id_template;

        # get the name
        $query = $db->select("SELECT * FROM zTemplates_tr WHERE id_template = '$this->id' AND id_lang = '$id_lang'");

        if (!empty($query)) {
            $this->name = $query[0]["value"];
        } else {
            $query = $db->select("SELECT * FROM zTemplates_tr WHERE id_template = '$this->id' AND id_lang = '1'");
            if (!empty($query)) {
                $this->name = $query[0]["value"];
            }
        }

        # get the block number
        $query2 = $db->select("SELECT * FROM zTemplates WHERE id_template = '$this->id'");
        if (!empty($query2)) {
            $this->blocks = $query2[0]["blocks"];
            $this->folder = isset($query2[0]["folder"]) ? $query2[0]["folder"] : "";
        }
    }

    public function zPageGetHooks() {
        $db = zDB::get();

        $result = array();

        $query = $db->select("SELECT * FROM zTemplatesHooks WHERE id_template = '$this->id'");

        if (!empty($query)) {
            foreach ($query as $hook) {
                array_push($result, $hook);
            }
        }

        return $result;
    }
 }
