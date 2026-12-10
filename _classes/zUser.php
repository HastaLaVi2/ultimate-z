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
if (strpos("$_SERVER[REQUEST_URI]", "zUser.php") !== false) {
    header("location: index.php");
}

class zUser {
    public $id;
    public $username;
    public $name;
    public $surname;
    public $nameSurname;
    public $email;
    public $password;
    public $id_rank;
    public $id_picture;
    public $id_lang;
    public $id_lang_closest;
    public $rank_name;
    public $favorites;
    public $token;
    public $token_expire;
    public $national_id;

    # connect to database
    public function __construct(array $data = NULL) {
        $db = zDB::get();
        $zTools = zTools::get();

        $this->id = isset($data["id_user"]) ? $data["id_user"] : NULL;

        $query = $db->select("SELECT * FROM zUsers WHERE id_user = '$this->id'");

        if (!empty($query)) {
            $this->username = $query[0]["username"];
            $this->name = $query[0]["name"];
            $this->surname = $query[0]["surname"];
            $this->email = $query[0]["email"];
            $this->password = $query[0]["password"];
            $this->id_rank = $query[0]["id_rank"];
            $this->id_picture = $query[0]["id_picture"];
            $this->id_lang = $query[0]["id_lang"];
            $this->national_id = $query[0]["national_id"];
            $this->favorites = explode(";", $query[0]["favorites"]);

            if (isset($query[0]["token"])) {
                $this->token = $query[0]["token"];
            }

            if (isset($query[0]["token_expire"])) {
                $this->token_expire = $query[0]["token_expire"];
            }

            $zLanguage = new zLanguage($this->id_lang);

            if ($zLanguage->disabled) {
                foreach ($zTools->zToolsGetAllLangs() as $l) {
                    if (!$l->disabled) {
                        $this->id_lang_closest = $l->id;
                    }
                }
            } else {
                $this->id_lang_closest = $this->id_lang;
            }
        }

        # get the rank name
        $rank_query = $db->select("SELECT * FROM zRanks_tr WHERE id_rank = '$this->id_rank' AND id_lang = '$this->id_lang'");
        if (!empty($rank_query)) {
            $this->rank_name = $rank_query[0]["value"];
        } else {
            $rank_query = $db->select("SELECT * FROM zRanks_tr WHERE id_rank = '$this->id_rank' AND id_lang = '1'");
            if (!empty($rank_query)) {
                $this->rank_name = $rank_query[0]["value"];
            }
        }

        $this->nameSurname = $this->name . " " . $this->surname;
    }

    public function zUserGetFavorites() {
        $page_ids = $this->favorites;
        $result = array();

        if (!empty($page_ids)) {
            foreach ($page_ids as $id_page) {
                array_push($result, new zPage($id_page, $this->id_lang));
            }
        }

        return $result;
    }

    public function zUserGetOrders($id_lang = 1, $onlyAvailable = NULL, $number_of_items = NULL) {
        $db = zDB::get();

        $id_user = $this->id;
        $total = $db->select("SELECT * FROM zOrders WHERE id_user = '$id_user'");

        if ($number_of_items) {
            $total = array_slice($total, $number_of_items[0], $number_of_items[1]);
        }

        $orders = array();

        if (!empty($total)) {
            foreach ($total as $o) {
                $id_order = $o["id_order"];
                $order = new zOrder($id_order, $id_lang);
                
                if (isset($onlyAvailable)) {
                    if ($onlyAvailable == true && $order->zOrderGetStatus()->available) {
                        array_push($orders, $order);
                    } else if ($onlyAvailable == false && !$order->zOrderGetStatus()->available) {
                        array_push($orders, $order);
                    }
                } else {
                    array_push($orders, $order);
                }
            }
        }

        return $orders;
    }

    public function zUserGetAddresses() {
        $db = zDB::get();

        $id_user = $this->id;
        $total = $db->select("SELECT * FROM zAddresses WHERE id_user = '$id_user'");

        $addresses = array();

        if (!empty($total)) {
            foreach ($total as $o) {
                $id_address = $o["id_address"];
                $address = new zAddress($id_address);
                array_push($addresses, $address);
            }
        }

        return $addresses;
    }

    public function zUserGetToken() {
        $token_expire = new DateTime($this->token_expire);
        $now = new DateTime("now");

        if ($now < $token_expire) {
            return $this->token;
        }
    }

    public function zUserUpdateToken() {
        $characters = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $charactersLength = strlen($characters);
        $randomString = "";
        for ($i = 0; $i < 12; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        $dt = date("Y-m-d H:i:s", strtotime("+6 hours"));

        $this->token = $randomString;
        $this->token_expire = $dt;
        $update_token = zDB::get()->execute("UPDATE zUsers SET token = '$randomString', token_expire = '$dt' WHERE id_user = '$this->id'");
    }
}
