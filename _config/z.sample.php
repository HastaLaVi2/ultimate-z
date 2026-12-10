<?php
/**
 * Copyright since 2021 the ultimate z and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@theultimatez.com so we can send you a copy immediately.
 *
 */

/*
    copy this file as "_config/z.php" and fill in your own values.
    "_config/z.php" holds passwords: it is in .gitignore, never commit it.
*/

if (strpos("$_SERVER[REQUEST_URI]", "z.php") !== false) {
    header("location: index.php");
}

define("HOST", "localhost");
define("USER", "database_user");
define("PASS", "database_password");
define("DABASE", "database_name");
define("CONNECTION", false); // the setup wizard fills in the four values above and sets this to true
define("SETUP", false); // the setup wizard sets this to true when it is done

// realfavicongenerator.net API key (admin > design > favicon)
define("FAVICON_API_KEY", "");
