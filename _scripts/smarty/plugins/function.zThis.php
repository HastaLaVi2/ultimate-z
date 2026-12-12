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
function smarty_function_zThis($params, \Smarty\Template $template)
{
    $allTranslations = $template->getSmarty()->tpl_vars["zThis"]->value->table;

    return isset($allTranslations[$params["z"]]) ? $allTranslations[$params["z"]] : $params["z"];
}
