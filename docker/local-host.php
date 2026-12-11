<?php
// local Docker only: ultimate Z builds its URLs from SERVER_NAME, which has no port.
// Use the Host header (localhost:8080) so links and redirects keep the port.
if (!empty($_SERVER["HTTP_HOST"])) {
    $_SERVER["SERVER_NAME"] = $_SERVER["HTTP_HOST"];
}
