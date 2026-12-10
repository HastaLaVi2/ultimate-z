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

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class zPageStarter extends zPage {
    public function __construct($id_page = NULL, $id_lang = NULL) {
        parent::__construct($id_page, $id_lang);
    }

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $z = $zSmarty->tpl_vars["z"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;
        $zOrderTools = $zSmarty->tpl_vars["zOrderTools"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403"); exit;
        }

        if ($z->eCommerce !== "enabled") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=404");
        }

        if (isset($_GET["id_order"])) {
            $zOrder = new zOrder($_GET["id_order"], $zContent->language->id);
            $zSmarty->assign("zOrder", $zOrder);
        }

        if (!empty($data)) {
            $result = array();

            if (isset($data["form_type"]) && ($data["form_type"] == "send-payment-link")) {
                $type = substr($data["link"], 0, 4) === "http" ? "link" : "text";

                $mail = new PHPMailer(true);
                try {
                    //Server settings
                    $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
                    $mail->CharSet = "UTF-8";
                    $mail->isSMTP();                                            //Send using SMTP
                    $mail->Host       = 'mail.vilbox.com';                     //Set the SMTP server to send through
                    $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
                    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
        
                    //Recipients
                    $mail->setFrom("noreply@vilbox.com", "Vilbox");
                    $mail->addAddress($data["email"]);
        
                    $mail->setLanguage($zContent->language->id, "_scripts/phpmailer/language/");
        
                    //Content
                    $mail->isHTML(true);                                  //Set email format to HTML
                    $mail->Subject = $zThis->value("Your Payment Information");
                    $mail->Body    = '
            <!DOCTYPE html>
            <html lang="'.$zContent->language->iso_code.'">
            <head>
            <meta charset="utf-8">
            <meta name="color-scheme" content="only">
            <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1, shrink-to-fit=no">
            <meta http-equiv="content-type" content="text/html; charset=UTF-8">
            <!-- font libraries -->
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
            <!-- the ultimate z -->
            <link rel="stylesheet" type="text/css" href="https://onucyirmibir.com/_scripts/ultimate-z/z.min.css"/>
            <script src="https://onucyirmibir.com/_scripts/ultimate-z/z.min.js"></script>
            </head>
            <body class="back7">
            <div style="width:100%;color:#666;padding:30px">
                <div style="margin-bottom:50px">'
                    . (file_exists($zContent->src["media"] . "/logo_mail.png") ?
                        '<img src="' . $zContent->srcFull["media"] . "/logo_mail.png" . '" style="height:50px">' :
                        '<div style="font-size:30px;font-weight:900;color:#99154e">ultimate Z</div>
                        <div style="margin-top:-5px;font-size:13px;font-weight:bolder;color:#a8aebb">powered by <a href="https://onucyirmibir.com" target="_blank">13/21</a></div>'
                    ) .
                '</div>
                <div style="background:white;border-radius:20px;padding:20px">
                    <div style="position:absolute;top:-25px;left:20px;font-weight:bold;color:#2d499d">'.$zThis->value("Your Payment Information").'</div>
                    '.$zThis->value("Hello").',
                    <br><br>'.$zThis->value("Thank you for your interest in us. Here's your down-payment information. If this is not your doing, you can dismiss this e-mail.").'
                    <br><br>'
                    .($type == 'link' ?
                    '<a target="_blank" href="'.$data["link"].'" style="background:#2d499d;color:white;padding:5px;border-radius:5px;">'.$zThis->value("Click here").'</a> '.$zThis->value("to make your payment").'.'
                    : trim($data["link"]))
                    .'
                </div>
                <div style="font-size:12px;padding-top:20px;text-align:center">
                    Copyright &copy; 2021 ultimate Z
                </div>
            </div></body></html>';
                    $mail->AltBody = $zThis->value("Thank you for your interest in us. Here's your down-payment information. If this is not your doing, you can dismiss this e-mail.")
                        .'\n'.$zThis->value("Click here")
                        .' ('.$data["link"].') '
                        .$zThis->value("to change your password").'\nCopyright &copy; '.date("Y").' ultimate Z';
        
                    $mail->send();
                    $result["type"] = "success";
                    $result["message"] = $zThis->value("Mail has been sent.");
                } catch (Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $zThis->value("Message could not be sent. Mailer Error: ") . $mail->ErrorInfo;
                }
            }

            if (isset($data["form_type"]) && ($data["form_type"] == "update-order")) {
                try {
                    $data = $zOrderTools->zOrderUpdate($data);
                    if ($data) {
                        $result["type"] = "success";
                        $result["message"] = $zThis->value("Change has been made.");
                    }
                } catch (Exception $e) {
                    $result["type"] = "error";
                    $result["message"] = $e->getMessage();
                }
            }

            die(json_encode($result));
        }
    }
}
