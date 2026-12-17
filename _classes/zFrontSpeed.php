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

if (strpos("$_SERVER[REQUEST_URI]", "zFrontSpeed.php") !== false) {
    header("location: index.php");
}

/*
    Small speed-ups for the HTML of front pages.
    Images below the first screen load when they come near it: the first two <img> of a page (the logo and
    the picture at the top) load at once, the others get loading="lazy" and decoding="async".
    An <img> that already has loading, fetchpriority or the lazysizes class is left as it is.
*/
class zFrontSpeed {
    const EAGER = 2;

    public static function images($html) {
        $seen = 0;
        return preg_replace_callback('~<img\b[^>]*>~i', function ($match) use (&$seen) {
            $tag = $match[0];
            $seen++;
            if ($seen <= self::EAGER || preg_match('~\s(loading|fetchpriority)\s*=|lazyload~i', $tag)) {
                return $tag;
            }
            $add = ' loading="lazy"' . (preg_match('~\sdecoding\s*=~i', $tag) ? '' : ' decoding="async"');
            return preg_replace('~\s*/?>$~', $add . (substr($tag, -2) === '/>' ? ' />' : '>'), $tag);
        }, $html);
    }
}
