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
function smarty_function_zBlock($params, Smarty_Internal_Template $template) {
    $zPage = $template->smarty->tpl_vars["zPage"]->value;
    $zContent = $template->smarty->tpl_vars["zContent"]->value;
    $holders = $zPage->zPageGetHolders($zContent->language->id, $params["ID"]);

    $result = "";

    foreach ($holders as $holder) {
        $template->smarty->assign("holder", $holder);
        $template->smarty->assign("zHolder", $holder);

        for ($x = 0; $x <= 2; $x++) {
            $val = isset($template->smarty->tpl_vars["_" . $x]) ? $template->smarty->tpl_vars["_" . $x]->value : null;

            if (isset($val) && $val !== "") {
                $template->smarty->assign("_" . $x, null);
            }
        }
        foreach ($holder->partials as $key => $partial) {
            $template->smarty->assign("_" . ($key + 1), $partial["content"]);
        }
        // a holder without its code file shows nothing instead of breaking the whole page
        if (is_file(__DIR__ . "/../../../../_holders/" . (int) $holder->id . "/_holder.tpl")) {
            $result = $result . $template->smarty->display("_holders/" . $holder->id . "/_holder.tpl");
        }
    }

    return $result;
}
