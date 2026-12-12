<?php
$zAppRoot = dirname(__DIR__, 3);
$zFaviconRoot = $zAppRoot . "/_favicon";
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
    site icon upload (admin > design > favicon). admins only.
    the image is always stored as _favicon/favicon.png: other names and file types are not accepted,
    so nothing but an image can be written here.
*/
require_once $zAppRoot . "/_classes/zGate.php";
zGate::admin();

$lang = array();
include zGate::langFile($zAppRoot, isset($_POST["langcode"]) ? $_POST["langcode"] : "en");

function zFaviconUploadFail($message) {
    header("Content-Type: application/json; charset=UTF-8");
    http_response_code(400);
    die($message);
}

$upload = isset($_FILES["fileToUpload"]) ? $_FILES["fileToUpload"] : null;
if (!$upload || $upload["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($upload["tmp_name"])) {
    zFaviconUploadFail(isset($lang["There was an error uploading your file."]) ? $lang["There was an error uploading your file."] : "Upload failed.");
}
if ($upload["size"] > 20000000) {
    zFaviconUploadFail(isset($lang["Sorry, your file is too large."]) ? $lang["Sorry, your file is too large."] : "File is too large.");
}

$info = @getimagesize($upload["tmp_name"]);
$types = array(IMAGETYPE_PNG => "png", IMAGETYPE_JPEG => "jpeg", IMAGETYPE_GIF => "gif", IMAGETYPE_WEBP => "webp");
if ($info === false || !isset($types[$info[2]])) {
    zFaviconUploadFail(isset($lang["File is not an image nor a video."]) ? $lang["File is not an image nor a video."] : "Not an image.");
}

$target = $zFaviconRoot . "/favicon.png";
if ($info[2] === IMAGETYPE_PNG) {
    $ok = move_uploaded_file($upload["tmp_name"], $target);
} else {
    // jpg / gif / webp are turned into png: realfavicongenerator reads favicon.png
    $create = "imagecreatefrom" . $types[$info[2]];
    $image = function_exists($create) ? @$create($upload["tmp_name"]) : false;
    $ok = false;
    if ($image) {
        imagesavealpha($image, true);
        $ok = imagepng($image, $target);
        imagedestroy($image);
    }
}

if (!$ok) {
    zFaviconUploadFail(isset($lang["There was an error uploading your file."]) ? $lang["There was an error uploading your file."] : "Upload failed.");
}
echo "favicon.png";
