<?php
/** Minimal standalone-editor activation check; no sessions or template dependencies. */
class zAppEditorGuard {
    public static function check($root) {
        if (!is_file($root . '/_config/z.php')) { return; }
        require_once $root . '/_config/z.php';
        if (!defined('CONNECTION') || !CONNECTION) { return; }
        $conn = @new mysqli(HOST, USER, PASS, DABASE);
        if ($conn->connect_errno) { return; }
        $result = $conn->query("SELECT enabled FROM zApps WHERE app_id = 'code-editor'");
        $row = $result ? $result->fetch_assoc() : null;
        $conn->close();
        if ($row && !(int) $row['enabled']) {
            http_response_code(403);
            exit('Code Editor application is disabled.');
        }
    }
}
