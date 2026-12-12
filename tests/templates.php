<?php
// Compile every shipped template with the same engine and plugin configuration as web requests.
chdir(dirname(__DIR__));
define('DABASE', 'template_test');
require '_classes/zSmarty.php';
$s = zSmarty::create();
$s->setTemplateDir(array(getcwd() . '/_admin', getcwd() . '/_templates', getcwd() . '/_apps', getcwd()));
$s->setCompileDir(sys_get_temp_dir() . '/ultimate-z-smarty5-tests');
$s->force_compile = true;
$count = 0; $errors = 0;
foreach (array('_apps', '_admin', '_templates', '_holders') as $dir) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir)) as $file) {
        if ($file->getExtension() !== 'tpl' || strpos($file->getPathname(), '/cache/') !== false) { continue; }
        try {
            $s->createTemplate($file->getRealPath())->compileTemplateSource();
            $count++;
        } catch (Throwable $e) {
            $errors++;
            echo $file . ': ' . $e->getMessage() . "\n";
        }
    }
}
echo "Templates compiled: $count; failures: $errors\n";
exit($errors ? 1 : 0);
