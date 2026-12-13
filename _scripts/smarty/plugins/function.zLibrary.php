<?php
/*
    {zLibrary id="jquery"}                              the tags of a library app (and of what it needs)
    {zLibrary id="calentim" defer=true}                 the same, with deferred scripts
    {zLibrary id="filepond" file="assets/locale/x.js"}  the address of one of its files
*/
function smarty_function_zLibrary($params, \Smarty\Template $template)
{
    $apps = class_exists('zApps') ? zApps::current() : null;
    if (!$apps || empty($params['id'])) {
        return '';
    }
    $zContent = $template->getSmarty()->tpl_vars['zContent']->value;
    $base = $zContent->srcFull['_main'];
    if (isset($params['file'])) {
        return $apps->libraryUrl($params['id'], $params['file'], $base);
    }
    return $apps->libraryTags($params['id'], $base, !empty($params['defer']));
}
