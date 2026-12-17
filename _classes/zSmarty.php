<?php
/** Shared Smarty 5 configuration for web requests and template validation. */
class zSmarty {
    public static function create() {
        require_once dirname(__DIR__) . '/_scripts/smarty/libs/Smarty.class.php';
        $smarty = new \Smarty\Smarty();
        foreach (array('zThis', 'zBlock', 'zPageUrl', 'zPageName', 'zLibrary') as $name) {
            require_once dirname(__DIR__) . '/_scripts/smarty/plugins/function.' . $name . '.php';
            $smarty->registerPlugin('function', $name, 'smarty_function_' . $name, false);
        }
        // Only explicitly supported PHP callbacks are exposed to templates.
        foreach (array('array_key_exists', 'array_reverse', 'array_slice', 'date', 'file_exists', 'filemtime',
            'gettype', 'intval', 'is_object', 'ltrim', 'min', 'str_replace', 'strlen', 'strpos', 'strtolower', 'strtoupper', 'ucfirst') as $name) {
            $smarty->registerPlugin('modifier', $name, $name);
        }
        // Smarty 5 passes plugin arguments by value; array_shift requires a reference.
        $smarty->registerPlugin('modifier', 'array_shift', function ($value) { return array_shift($value); });
        // {$value} is HTML-escaped; {$value|raw} prints HTML that is meant to be HTML
        $smarty->setEscapeHtml(true);
        $smarty->muteUndefinedOrNullWarnings();
        $smarty->caching = false;
        return $smarty;
    }
}
