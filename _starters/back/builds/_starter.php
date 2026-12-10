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

class zPageStarter extends zPage {
    public function __construct($id_page = NULL, $id_lang = NULL) {
        parent::__construct($id_page, $id_lang);
    }

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $zUser = $zSmarty->tpl_vars["zUser"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zBuilds = $zSmarty->tpl_vars["zBuilds"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;

        if ($zUser->id_rank !== "1") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        $scripts = array();

        foreach (array_filter(glob($zContent->src["main"]."/_scripts/*"), "is_dir") as $folder) {
            if (file_exists($folder . "/info.php")) {
                $script = array();
                include_once($folder . "/info.php");
                array_push($scripts, $script);
            }
        }
        $zSmarty->assign("scripts", $scripts);

        if (!empty($data)) {
            $result = array();

            if (isset($data["form_type"]) && $data["form_type"] == "switchBuild") {
                $folder = $zContent->src["main"] . "_builds/" . $data["folder"] . "/_build.php";
                $pages = explode(",", $data["createdPages"]);

                if (file_exists($folder)) {
                    $contents = file_get_contents($folder);
                    // if the build is active then deactivate it
                    if (preg_match('/\$this->active\s=\strue\;/s', $contents) || preg_match('/\$this->active\s=\strue\s\;/s', $contents)) {
                        $contents = preg_replace('/\$this->active\s=\s(.+?)\;/s', "\$this->active = false;", $contents);
                        file_put_contents($folder, $contents);
                        // also deactivate pages
                        $query = "";
                        foreach ($pages as $p) {
                            $query .= "UPDATE zPages SET status = '0' WHERE id_page = '$p';";
                        }
                    // the other way around
                    } else {
                        $contents = preg_replace('/\$this->active\s=\s(.+?)\;/s', "\$this->active = true;", $contents);
                        file_put_contents($folder, $contents);
                        // also activate pages
                        $query = "";
                        foreach ($pages as $p) {
                            $query .= "UPDATE zPages SET status = '1' WHERE id_page = '$p';";
                        }
                    }
                }

                if (zDB::get()->execute($query)) {
                    $result["type"] = "success";
                    $result["message"] = $zThis->value("Change has been made.");
                } else {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("Change has failed.");
                }
            }
            
            if (isset($data["form_type"]) && $data["form_type"] == "upload_build") {
                $buildsDir = $zContent->src["main"] . "_builds/";
                $filename = $_FILES["fileToUpload"]["name"];

                move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $buildsDir . $filename);
                $zip = new ZipArchive;
                $res = $zip->open($buildsDir . $filename);
                if ($res === TRUE) {
                    $zip->extractTo($buildsDir);
                    $newest_file = trim($zip->getNameIndex(0), "/");
                    $zip->close();
                } else {
                    //
                }
                unlink($buildsDir . $filename);

                if (file_exists($buildsDir . $newest_file . "/_build.php")) {
                    // if the build class exists, let's load it
                    include_once($buildsDir . $newest_file . "/_build.php");
    
                    // get the zBuild's necessary parameters
                    $fp = fopen($buildsDir . $newest_file . "/_build.php", "r");
                    $class = $buffer = '';
                    $i = 0;
                    while (!$class) {
                        if (feof($fp)) break;
    
                        $buffer .= fread($fp, 512);
                        $tokens = token_get_all($buffer);
    
                        if (strpos($buffer, '{') === false) continue;
    
                        for (;$i<count($tokens);$i++) {
                            if ($tokens[$i][0] === T_CLASS) {
                                for ($j=$i+1;$j<count($tokens);$j++) {
                                    if ($tokens[$j] === '{') {
                                        $class = $tokens[$i+2][1];
                                        $$class = $class;
                                    }
                                }
                            }
                        }
                    }
                    $object = new $class($zContent->language->id);
                    $object->__install();
                }

                $result["type"] = "success";
                $result["message"] = $zThis->value("Your build is now installed.");
            }

            die(json_encode($result));
        }
    }
}
