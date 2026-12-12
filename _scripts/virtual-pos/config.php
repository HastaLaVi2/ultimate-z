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

$zPosFunctions = new zPosFunctions();
$zPaymentMethod = new zPaymentMethod(2, $zContent->language->id);

if ($zPaymentMethod->is_active) {
    $prefs = $zPaymentMethod->prefs;

    $zPosRequest = \Symfony\Component\HttpFoundation\Request::createFromGlobals();
    
    $payment_model = array(
        "3d" => \Mews\Pos\Gateways\AbstractGateway::MODEL_3D_SECURE,
        "3d_pay" => \Mews\Pos\Gateways\AbstractGateway::MODEL_3D_PAY,
        "3d_pay_hosting" => \Mews\Pos\Gateways\AbstractGateway::MODEL_3D_PAY_HOSTING,
        "3d_host" => \Mews\Pos\Gateways\AbstractGateway::MODEL_3D_HOST,
        "regular" => \Mews\Pos\Gateways\AbstractGateway::MODEL_NON_SECURE
    );

    $pos_lang = $zContent->language->iso_code == "tr" ? \Mews\Pos\Gateways\AbstractGateway::LANG_TR : \Mews\Pos\Gateways\AbstractGateway::LANG_EN;

    if (isset($prefs["bank"])) {
        if ($prefs["bank"] == "akbank" || $prefs["bank"] == "akbankv3" || $prefs["bank"] == "finansbank" ||
            $prefs["bank"] == "halkbank" || $prefs["bank"] == "teb" || $prefs["bank"] == "isbank" || $prefs["bank"] == "sekerbank") {
            $zPosAccount = \Mews\Pos\Factory\AccountFactory::createEstPosAccount(
                $prefs["bank"],
                $prefs["store_number"],
                $prefs["api_user"],
                $prefs["api_password"],
                $payment_model[$prefs["payment_model"]],
                isset($prefs["store_key"]) && $prefs["store_key"] != "" ? $prefs["store_key"] : null,
                $pos_lang
            );
        }

        if ($prefs["bank"] == "qnbfinansbank-payfor") {
            $zPosAccount = \Mews\Pos\Factory\AccountFactory::createPayForAccount(
                $prefs["bank"],
                $prefs["store_number"],
                $prefs["api_user"],
                $prefs["api_password"],
                $payment_model[$prefs["payment_model"]],
                isset($prefs["store_key"]) && $prefs["store_key"] != "" ? $prefs["store_key"] : null,
                $pos_lang
            );
        }

        if ($prefs["bank"] == "garanti") {
            $zPosAccount = \Mews\Pos\Factory\AccountFactory::createGarantiPosAccount(
                $prefs["bank"],
                $prefs["store_number"],
                $prefs["api_user"],
                $prefs["api_password"],
                $prefs["terminal_id"],
                $payment_model[$prefs["payment_model"]],
                isset($prefs["store_key"]) && $prefs["store_key"] != "" ? $prefs["store_key"] : null,
                $prefs["refund_user"],
                $prefs["refund_password"],
                $pos_lang
            );
        }

        if ($prefs["bank"] == "denizbank") {
            $zPosAccount = \Mews\Pos\Factory\AccountFactory::createInterPosAccount(
                $prefs["bank"],
                $prefs["store_number"],
                $prefs["api_user"],
                $prefs["api_password"],
                $payment_model[$prefs["payment_model"]],
                isset($prefs["store_key"]) && $prefs["store_key"] != "" ? $prefs["store_key"] : null,
                $pos_lang
            );
        }

        if ($prefs["bank"] == "kuveytpos") {
            $zPosAccount = \Mews\Pos\Factory\AccountFactory::createKuveytPosAccount(
                $prefs["bank"],
                $prefs["store_number"],
                $prefs["api_user"],
                $prefs["api_password"],
                isset($prefs["store_key"]) && $prefs["store_key"] != "" ? $prefs["store_key"] : null,
                $payment_model[$prefs["payment_model"]],
                $pos_lang
            );
        }

        if ($prefs["bank"] == "vakifbank" || $prefs["bank"] == "ziraat-vpos" || $prefs["bank"] == "vakifbank-cp") {
            $zPosAccount = \Mews\Pos\Factory\AccountFactory::createPayFlexAccount(
                $prefs["bank"],
                $prefs["store_number"],
                $prefs["api_password"],
                $prefs["terminal_id"],
                $payment_model[$prefs["payment_model"]]
            );
        }

        if ($prefs["bank"] == "albaraka" || $prefs["bank"] == "yapikredi") {
            $zPosAccount = \Mews\Pos\Factory\AccountFactory::createPosNetAccount(
                $prefs["bank"],
                $prefs["store_number"],
                $prefs["api_user"],
                $prefs["api_password"],
                $prefs["terminal_id"],
                $prefs["posnet_id"],
                $payment_model[$prefs["payment_model"]],
                isset($prefs["store_key"]) && $prefs["store_key"] != "" ? $prefs["store_key"] : null,
                $pos_lang
            );
        }
    }
    
    // no bank is set up yet: no virtual pos
    if (!empty($zPosAccount)) {
        $zPos = $zPosFunctions->getGateway($zPosAccount);
    }
}
