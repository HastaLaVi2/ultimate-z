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
function smarty_function_zPageUrl($params, Smarty_Internal_Template $template)
{
    $zContent = $template->smarty->tpl_vars["zContent"]->value;

    $page = new zPage($params["ID"], $zContent->language->id);
    $url = ltrim((string) $page->url, "/");

    // front pages: link to the address of the current language ("/tr/about"),
    // not to the prefix-less address that picks a language by browser/cookie
    if ($page->area == "front" && strpos($url, "#") === false) {
        return $zContent->srcFull["_main"] . $zContent->language->iso_code . "/" . $url;
    }

    // admin pages have no language prefix
    return $zContent->srcFull["_main"] . $url;
}
