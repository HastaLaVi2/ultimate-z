<?php
require dirname(__DIR__) . '/_classes/zUpdate.php';
$root = sys_get_temp_dir() . '/uz-cache-test-' . bin2hex(random_bytes(5));
$updater = new zUpdate($root);
$remove = new ReflectionMethod(zUpdate::class, 'remove');
$remove->setAccessible(true);
try {
    foreach (array('_templates/cache', '_scripts/smarty/cache') as $folder) {
        mkdir($root . '/' . $folder . '/smarty5/nested', 0755, true);
        file_put_contents($root . '/' . $folder . '/index.php', '<?php exit;');
        file_put_contents($root . '/' . $folder . '/legacy.php', 'cache');
        file_put_contents($root . '/' . $folder . '/smarty5/nested/compiled.php', 'cache');
    }
    $clear = new ReflectionMethod(zUpdate::class, 'clearCaches');
    $clear->setAccessible(true);
    $clear->invoke($updater);
    foreach (array('_templates/cache', '_scripts/smarty/cache') as $folder) {
        if (!is_file($root . '/' . $folder . '/index.php') || count(glob($root . '/' . $folder . '/*')) !== 1) {
            throw new RuntimeException('Nested cache cleanup failed: ' . $folder);
        }
    }
    echo "Updater clears nested Smarty caches and preserves index guards\n";
} finally { $remove->invoke($updater, $root); }
