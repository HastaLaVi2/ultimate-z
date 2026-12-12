<?php
if (count(get_included_files()) === 1) { exit; }
return function ($db) {
    foreach (require __DIR__ . '/app-pages.php' as $id => $page) {
        $url=$db->trim($page[0]); $parent=(int)$page[2];
        $existing=$db->select("SELECT id_page,url FROM zPages WHERE id_page=$id OR url='$url'");
        if (!$existing) {
            $db->execute("INSERT INTO zPages (id_page,url,area,id_template,subpage,status,sort,is_product,is_all,all_options) VALUES ($id,'$url','back',0,$parent,1,0,0,0,'null')");
            $en=$db->trim($page[3]);$tr=$db->trim($page[4]);
            $db->execute("INSERT INTO zPages_tr (id_page,id_lang,value,meta) SELECT $id,id_lang,IF(iso_code='tr','$tr','$en'),'' FROM zLanguages");
        } elseif (count($existing)!==1 || (int)$existing[0]['id_page']!==$id || $existing[0]['url']!==$page[0]) {
            throw new RuntimeException('Application page conflicts with existing page: '.$id);
        }
    }
};
