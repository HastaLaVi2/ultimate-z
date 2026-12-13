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
        $zThis = $zSmarty->tpl_vars["zThis"]->value;
        $zPageTools = $zSmarty->tpl_vars["zPageTools"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        $allPagesCount = zDB::get()->select("SELECT * FROM zPages WHERE area = 'front' AND id_page > 1000");

        $id_lang = $zUser->id_lang_closest;
        $sql = "SELECT p.id_page, p.url, p.id_template, p.sort, p.status, p.creation_date, t.value as page_name, f.value as template_name,
            (SELECT GROUP_CONCAT(pc.id_category) FROM zPagesCategories pc WHERE pc.id_page=p.id_page) AS category_ids
            FROM zPages p
            INNER JOIN zPages_tr t ON t.id_page=p.id_page AND t.id_lang='$id_lang'
            INNER JOIN zTemplates_tr f ON p.id_template=f.id_template AND f.id_lang='$id_lang'
            WHERE p.area='front' AND p.id_page>1000 AND p.is_product=0 ORDER BY p.sort";
        $allPages = zDB::get()->select($sql);
        $categoryOptions=array();
        foreach ((new zCategoryTools())->zCategoryGetAll($id_lang) as $category) { $categoryOptions[]=array('value'=>(string)$category->id,'label'=>$category->name); }
        $zSmarty->assign('pageFilterFields', array(
            array('key'=>'category','label'=>$zThis->value('Category'),'column'=>0,'type'=>'select','attribute'=>'data-z-categories','multiple'=>true,'options'=>$categoryOptions),
            array('key'=>'status','label'=>$zThis->value('Status'),'column'=>0,'type'=>'select','attribute'=>'data-z-status','options'=>array(array('value'=>'1','label'=>$zThis->value('Enabled')),array('value'=>'0','label'=>$zThis->value('Disabled')))),
            array('key'=>'created','label'=>$zThis->value('Date'),'column'=>0,'type'=>'date','attribute'=>'data-z-created')
        ));

        $zSmarty->assign("allPages", $allPages);
        $zSmarty->assign("allPagesCount", count($allPagesCount));

        if(!empty($data)) {
            $result = array();
            
            if (isset($data["id_page"]) && isset($data["sort"])) {
                try {
                    $data = $zPageTools->zPageUpdateSort($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Page sort updated.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            if (isset($data["id_page"])) {
                try {
                    $data = $zPageTools->zPageDelete($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Page deleted.");
                    }
                } catch(Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            die(json_encode($result));
        }
    }
}
