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
function smarty_function_zPageName($params, \Smarty\Template $template)
{
    $zContent = $template->getSmarty()->tpl_vars["zContent"]->value;
    $zPageTools = $template->getSmarty()->tpl_vars["zPageTools"]->value;

    return $zPageTools->zPageGetPageName($params["ID"], $zContent->language->id);
}
