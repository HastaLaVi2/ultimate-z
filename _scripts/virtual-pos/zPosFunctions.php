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
if (strpos("$_SERVER[REQUEST_URI]", "zPosFunctions.php") !== false) {
    header("location: index.php");
}

class zPosFunctions {
    # construct the object.
    public function getGateway(\Mews\Pos\Entity\Account\AbstractPosAccount $account): ?\Mews\Pos\PosInterface {
        try {
            /*        $client = new HttpClient(
                new \Http\Client\Curl\Client(),
                new \Slim\Psr7\Factory\RequestFactory(),
                new \Slim\Psr7\Factory\StreamFactory()
            );*/
    
            $pos = \Mews\Pos\Factory\PosFactory::createPosGateway($account, null, null);
    
            return $pos;
        } catch (Exception $e) {
            dd($e);
        }
    }

    public function getNewOrder(
        $data = NULL,
        $zPos = NULL,
        $zPosRequest = NULL,
        $success_url = NULL,
        $fail_url = NULL
    ) {
        $transaction = $zPosRequest->get("tx", \Mews\Pos\Gateways\AbstractGateway::TX_PAY);

        // Sipariş bilgileri
        $order = [
            'id' => $data["id_order"],
            'amount' => $data["amount"],
            'currency' => $data["currency"],  //TRY|USD|EUR, optional. default: TRY
            'installment' => isset($data["installment"]) ? $data["installment"] : 0,  //0 ya da 1'den büyük değer, optional. default: 0
            //MODEL_3D_SECURE, MODEL_3D_PAY, MODEL_3D_HOST odemeler icin zorunlu
            //Success ve Fail URL'ler farklı olabilir ama kütüphane success ve fail için aynı kod çalıştırır.
            'success_url' => $success_url,
            'fail_url' => $fail_url,

            //gateway'e gore zorunlu olan degerler
            'ip' => $zPosRequest->getClientIp(),  //EstPos, Garanti, KuveytPos, VakifBank
            'email' => $data["e-mail"],  // EstPos, Garanti, KuveytPos, VakifBank
            'name' => $data["card_name"],  // EstPos, Garanti
            'user_id' => $data["id_customer"],  // EstPos
            'rand' => md5(uniqid(time())),  // EstPos, Garanti, PayFor, InterPos, VakifBank. Rastegele değer.
            //lang degeri verilmezse account (EstPosAccount) dili kullanılacak
        ];

        if (isset($data["recurring"])) {
            $order["installment"] = 0; //Tekrarlayan ödemeler taksitli olamaz.
            //tekrarlanan odemeler icin (optional):
            $order["recurringFrequency"] = $data["recurring"];
            $order["recurringFrequencyType"] = $data["recurring_type"]; //DAY|WEEK|MONTH|YEAR
            //recurring işlemin toplamda kaç kere tekrar edeceği bilgisini içerir
            $order["recurringInstallmentCount"] = $data["installment"];
        }
    
        if ($lang) {
            //lang degeri verilmezse account (EstPosAccount) dili kullanilacak
            $order["lang"] = $data["lang"] == "tr" ? \Mews\Pos\Gateways\AbstractGateway::LANG_TR : \Mews\Pos\Gateways\AbstractGateway::LANG_EN;
        }

        $_SESSION["order"] = $order;
    
        $card_exp = explode("/", $data["card_exp"]);

        // Kredi kartı bilgieri
        $card = \Mews\Pos\Factory\CreditCardFactory::create(
            $zPos,
            preg_replace("/\s+/", "", $data["card_number"]),
            $card_exp[1],
            $card_exp[0],
            $data["card_pass"],
            $data["card_name"],
            \Mews\Pos\Entity\Card\AbstractCreditCard::CARD_TYPE_MASTERCARD,  //bankaya göre zorunlu
        );

        $_SESSION["card"] = $card;
        $_SESSION["tx"] = $transaction;
        
        // API kullanıcısı ile oluşturulan $pos değişkenine prepare metoduyla sipariş bilgileri tanımlanıyor.
        $zPos->prepare($order, \Mews\Pos\Gateways\AbstractGateway::TX_PAY, $card);

        $zPaymentMethod = new zPaymentMethod(2);
        if ($zPaymentMethod->prefs["payment_model"] != "regular") {
            $formData = $zPos->get3DFormData();
    
            return $formData;
        }
    }
}