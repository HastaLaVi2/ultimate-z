<?php
/*
 * Smarty plugin
 * -------------------------------------------------------------
 * File:     function.eightball.php
 * Type:     function
 * Name:     eightball
 * Purpose:  outputs a random magic answer
 * -------------------------------------------------------------
 */
function smarty_function_zBlock($params, \Smarty\Template $template) {
    $zPage = $template->getSmarty()->tpl_vars["zPage"]->value;
    $zContent = $template->getSmarty()->tpl_vars["zContent"]->value;
    $holders = $zPage->zPageGetHolders($zContent->language->id, $params["ID"]);

    $result = "";

    foreach ($holders as $holder) {
        $template->getSmarty()->assign("holder", $holder);
        $template->getSmarty()->assign("zHolder", $holder);

        for ($x = 0; $x <= 2; $x++) {
            $val = isset($template->getSmarty()->tpl_vars["_" . $x]) ? $template->getSmarty()->tpl_vars["_" . $x]->value : null;

            if (isset($val) && $val !== "") {
                $template->getSmarty()->assign("_" . $x, null);
            }
        }
        foreach ($holder->partials as $key => $partial) {
            $template->getSmarty()->assign("_" . ($key + 1), $partial["content"]);
        }
        // a holder without its code file shows nothing instead of breaking the whole page
        if (is_file(__DIR__ . "/../../../_holders/" . (int) $holder->id . "/_holder.tpl")) {
            $result = $result . $template->getSmarty()->fetch(dirname(__DIR__, 3) . "/_holders/" . $holder->id . "/_holder.tpl");
        }
    }

    return $result;
}
