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
if (strpos("$_SERVER[REQUEST_URI]", "zUserTools.php") !== false) {
    header("location: index.php");
}

class zUserTools {
    # create a new user for the system
    public function zUserCreate(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;
        $zTools = new zTools();

        if (!empty($data)) {
            foreach ($data as $key => $value) {
                if (is_array($value)) {
                    unset($data[$key]);
                }
            }

            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            if (isset($data["username"])) {
                $username = $db->trim($trimmedData["username"]);
            }
            $name = $db->trim($trimmedData["name"]);
            $surname = $db->trim($trimmedData["surname"]);
            $id_rank = $db->trim($trimmedData["rank"]);
            $email = $db->trim($trimmedData["email"]);
            $passw = $db->trim($trimmedData["password"]);
            $passw_again = $db->trim($trimmedData["confirm_password"]);
            $id_lang = $db->trim($trimmedData["langcode"]);
            $national_id = $db->trim($trimmedData["national_id"]);
            $ip_user = $_SERVER["REMOTE_ADDR"];
            $id_picture = "1";

            if ((!$name) || (!$surname) || (!$id_rank) || (!$passw) || (!$passw_again)) {
                throw new Exception($zThis["The information is missing."]);
            }

            # check if the passwords are the same
            if ($passw !== $passw_again) {
                throw new Exception($zThis["Passwords do not match."]);
            }

            if ($passw == "1") {
                $passw = $zTools->generateRandomString(10);
                $passw_again = $zTools->generateRandomString(10);
            }

            if (isset($data["username"])) {
                if (!$username) {
                    throw new Exception($zThis["The information is missing."]);
                }
            } else {
                $username = $name . " " . $surname;
                $i = 0;

                do {
                    # check if the username already exists
                    $check = zDB::get()->select("SELECT id_user FROM zUsers WHERE username = '$username'");

                    $username = $username . ($i == 0 ? "" : " " . $i);
                    $i++;
                } while (!empty($check));
            }

            # check if the user already exists
            $check = zDB::get()->select("SELECT id_user FROM zUsers WHERE username = '$username'");

            if ($check[0]["id_user"]) {
                throw new Exception($zThis["A user with the exact name provided already exists."]);
            }

            # turn the password into md5
            $passw = md5($passw);

            # run the query
            $query = zDB::get()->execute("INSERT INTO `zUsers` (username, name, surname, national_id, email, password, id_rank, id_picture, id_lang, favorites, register_date, ip_user, token) VALUES ('$username', '$name', '$surname', '" . (int) $national_id . "', '$email', '$passw', '$id_rank', '$id_picture', '$id_lang', '', CURRENT_TIMESTAMP, '$ip_user', '')");

            if ($query) {
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    # sign in form
    public function zUserLogin(array $data, $key) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        $_SESSION["zLogged-" . $key] = false;
        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            if (isset($data["surname"])) {
                $name = $db->trim($trimmedData["name"]);
                $surname = $db->trim($trimmedData["surname"]);
            } else {
                $username = $db->trim($trimmedData["username"]);
            }
            $passw = $db->trim($trimmedData["password"]);
            $keep_loged_in = isset($trimmedData["keepLoggedIn"]) ? $trimmedData["keepLoggedIn"] : "";

            # turn the password into md5
            $passw = md5($passw);

            # detect which type is used for login
            if (isset($data["username"])) {
                # check if there is missing information
                if ((!$username) || (!$passw)) {
                    throw new Exception($zThis["The information is missing."]);
                }

                # check if the user and the password match
                $query = "SELECT * FROM zUsers WHERE username = '$username' AND password = '$passw' ";
                $result = $db->select($query);
                if (!empty($result))
                    $data = $result[0];

                # check if the user exist in the database
                $check_for_user = "SELECT * FROM zUsers WHERE BINARY username = '$username'";
                $check_for_user = $db->select($check_for_user);
            } else {
                # check if there is missing information
                if ((!$name) || (!$surname) || (!$passw)) {
                    throw new Exception($zThis["The information is missing."]);
                }

                # check if the user and the password match
                $query = "SELECT * FROM zUsers WHERE name = '$name' AND surname = '$surname' AND password = '$passw' ";
                $result = $db->select($query);
                if (!empty($result))
                    $data = $result[0];

                # check if the user exist in the database
                $check_for_user = "SELECT * FROM zUsers WHERE BINARY name = '$name' AND surname = '$surname'";
                $check_for_user = $db->select($check_for_user);
            }

            if (empty($check_for_user)) {
                throw new Exception($zThis["The user does not exists."]);
            }

            if (!empty($check_for_user) && empty($result)) {
                throw new Exception($zThis["Wrong password."]);
            }

            if (isset($keep_loged_in) && $keep_loged_in == "1") {
                // store user data in cookie
                setcookie("zUser-" . $key, json_encode($data), time() + 3600 * 24 * 30, "/");
            }
            if (!empty($result)) {
                $_SESSION["zUser-" . $key] = $data;
                $_SESSION["zLogged-" . $key] = true;
                return true;
            } else {
                throw new Exception($zThis["Operation failed while trying to login."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    # change name and surname
    public function zUserChangeName(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map('trim', $data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);
            $name_new = $db->trim($trimmedData["name_new"]);
            $surname_new = $db->trim($trimmedData["surname_new"]);

            # check if there is missing information
            if ((!$id_user) || (!$name_new) || (!$surname_new)) {
                throw new Exception($zThis["The information is missing."]);
            }

            $query = "SELECT * FROM zUsers WHERE id_user = '$id_user'";
            $result = $db->select($query);
            if (!empty($result))
                $data = $result[0];

            if (!empty($result)) {
                $update = $db->execute("UPDATE zUsers SET name = '$name_new', surname = '$surname_new' WHERE id_user = '$id_user'");
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    # change name and surname
    public function zUserChangeUsername(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map('trim', $data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);
            $username_new = $db->trim($trimmedData["username_new"]);

            # check if there is missing information
            if ((!$id_user) || (!$username_new)) {
                throw new Exception($zThis["The information is missing."]);
            }

            $query = "SELECT * FROM zUsers WHERE id_user = '$id_user'";
            $result = $db->select($query);
            if (!empty($result))
                $data = $result[0];

            if (!empty($result)) {
                $update = $db->execute("UPDATE zUsers SET username = '$username_new' WHERE id_user = '$id_user'");
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    # change password
    public function zUserChangePassword(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map('trim', $data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);
            $passw = $db->trim($trimmedData["password"]);
            $passw_new = $db->trim($trimmedData["password_new"]);

            # check if there is missing information
            if ((!$id_user) || (!$passw) || (!$passw_new)) {
                throw new Exception($zThis["The information is missing."]);
            }

            $query = "SELECT * FROM zUsers WHERE id_user = '$id_user'";
            $result = $db->select($query);
            if (!empty($result))
                $data = $result[0];

            if ($data["password"] !== $passw && $data["password"] !== md5($passw)) {
                throw new Exception($zThis["Wrong password."]);
            }

            $passw_new = md5($passw_new);

            if (!empty($result) && ($data["password"] == md5($passw) || $data["password"] == $passw)) {
                $update = $db->execute("UPDATE zUsers SET password = '$passw_new' WHERE id_user = '$id_user'");
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    # change password
    public function zUserChangePicture(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            $new_data = array();
            $new_data["id_user"] = $data["id_user"];
            $new_data["avatar"] = $data["avatar"][0];

            # getting the data first
            $trimmedData = array_map('trim', $new_data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);
            $id_picture = $db->trim($trimmedData["avatar"]);

            $query = "SELECT * FROM zUsers WHERE id_user = '$id_user'";
            $result = $db->select($query);
            if (!empty($result))
                $data = $result[0];

            if (!empty($result)) {
                $update = $db->execute("UPDATE zUsers SET id_picture = '$id_picture' WHERE id_user = '$id_user'");
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        }
    }

    # change language
    public function zUserChangeLanguage(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map('trim', $data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);
            $id_lang = $db->trim($trimmedData["id_lang"]);

            $query = "SELECT * FROM zUsers WHERE id_user = '$id_user'";
            $result = $db->select($query);
            if (!empty($result))
                $data = $result[0];

            if (!empty($result)) {
                $update = $db->execute("UPDATE zUsers SET id_lang = '$id_lang' WHERE id_user = '$id_user'");
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        }
    }

    # change rank
    public function zUserChangeRank(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);
            $id_rank = $db->trim($trimmedData["id_rank"]);

            $query = "SELECT * FROM zUsers WHERE id_user = '$id_user'";
            $result = $db->select($query);
            if (!empty($result))
                $data = $result[0];

            if (!empty($result)) {
                $update = $db->execute("UPDATE zUsers SET id_rank = '$id_rank' WHERE id_user = '$id_user'");
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        }
    }

    # change email
    public function zUserChangeEmail(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);
            $email_new = $db->trim($trimmedData["email_new"]);

            $query = "SELECT * FROM zUsers WHERE id_user = '$id_user'";
            $result = $db->select($query);
            if (!empty($result))
                $data = $result[0];

            if (!empty($result)) {
                $update = $db->execute("UPDATE zUsers SET email = '$email_new' WHERE id_user = '$id_user'");
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        }
    }

    # change rank
    public function zUserUpdateFavorites(array $data, $key = NULL) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);
            $id_page = $db->trim($trimmedData["id_page"]);
            $operation = $db->trim($trimmedData["operation"]);

            $query = "SELECT * FROM zUsers WHERE id_user = '$id_user'";
            $result = $db->select($query);

            $favoritesNew = array();

            if (!empty($result)) {
                $data = $result[0];
                $favorites = explode(";", $data["favorites"]);
            } else {
                // page ids from the cookie: integers only (they go into queries)
                $favorites = isset($_COOKIE["zFavorites-" . $key]) ? array_filter(array_map("intval", explode(";", (string) $_COOKIE["zFavorites-" . $key]))) : array();
            }

            if (!empty($favorites)) {
                foreach ($favorites as $item) {
                    if ($id_page != $item && $item != "") {
                        array_push($favoritesNew, $item);
                    }
                }
            }

            if ($operation == "plus") {
                array_push($favoritesNew, $id_page);
            }
                
            $favoritesNew = implode(";", $favoritesNew);

            if (!empty($result)) {
                $update = $db->execute("UPDATE zUsers SET favorites = '$favoritesNew' WHERE id_user = '$id_user'");
            } else {
                setcookie("zFavorites-" . $key, $favoritesNew, time() + 3600 * 24 * 30, "/");
            }

            return true;
        }
    }

    public function zUserDelete(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_user = $db->trim($trimmedData["id_user"]);

            if ((!$id_user)) {
                throw new Exception($zThis["The information is missing."]);
            }

            $result = $db->execute("DELETE FROM `zUsers` WHERE id_user = '$id_user';");

            if ($result) {
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    # check if any user exists in the database
    public function zUserAnyoneThere($page) {
        $db = zDB::get();

        $query = $db->select("SELECT count(id_user) cnt FROM zUsers");
        if (!empty($query))
            $data = $query[0];

        if ($data["cnt"] == 0) {
            return ($page == "index") ? true : false;
        } else {
            return ($page == "index") ? false : true;
        }
    }

    # check if the user with the name and the surname already exists
    public function zUserAlreadyExists(array $data) {
        $db = zDB::get();

        if (isset($data[0]) && !empty($data[0]) && isset($data[1]) && !empty($data[1])) {
            $name = $data[0];
            $surname = $data[1];
            $query = "SELECT count(id_user) cnt FROM zUsers where name = '$name' and  surname = '$surname'";
            $result = $db->select($query);
            if (!empty($result))
                $data = $result[0];
            if ($data["cnt"] > 0) {
                echo "false";
            } else {
                echo "true";
            }
        }
    }

    public function zUserPermission($loginPage, $key, $redirect = NULL) {
        if (!isset($_SESSION["zLogged-" . $key])) {
            header("Location: " . $loginPage . ($redirect ? "index.php?redirect=" . $redirect : ""));
            exit ();
        }

        $this->zUserOnCookie($key);
    }

    public function zUserCheckUserLanguage($zAdmin, $key) {
        $this->zUserOnCookie($key);
        $zTools = new zTools();

        if (isset($zAdmin) && $zAdmin && isset($_SESSION["zUser-" . $key])) {
            $checkUser = new zUser($_SESSION["zUser-" . $key]);
            return $zTools->zToolsGetLangCode($checkUser->id_lang);
        }
    }

    public function zUserOnCookie($key = NULL) {
        # check if there is an already logged in user in the cookie and then set its data to the session
        if (isset($_COOKIE["zUser-" . $key])) {
            $user = json_decode($_COOKIE["zUser-" . $key], true);

            # the cookie is written by the browser, so it can be forged:
            # only accept it if its user id and password hash match the database.
            $row = $this->zUserVerifyCookie($user);
            if (!$row) {
                setcookie("zUser-" . $key, "", time() - 3600, "/");
                return;
            }

            $_SESSION["zLogged-" . $key] = true;
            if (!isset($_SESSION["zUser-" . $key])) {
                $_SESSION["zUser-" . $key] = $row;
            }
        }
    }

    # returns the database row of the user in the "keep me logged in" cookie, or null if it does not match.
    private function zUserVerifyCookie($user) {
        if (!is_array($user) || !isset($user["id_user"]) || !isset($user["password"])
            || !ctype_digit((string) $user["id_user"]) || !is_string($user["password"]) || $user["password"] === "") {
            return null;
        }

        $rows = zDB::get()->select("SELECT * FROM zUsers WHERE id_user = '" . (int) $user["id_user"] . "'");
        if (empty($rows) || !hash_equals((string) $rows[0]["password"], $user["password"])) {
            return null;
        }

        return $rows[0];
    }

    # get all users names and surnames from database
    public function zUserGetUsers() {
        $db = zDB::get();

        $users = array();
        $query = $db->select("SELECT * FROM zUsers");

        if (!empty($query)) {
            foreach ($query as $u) {
                array_push($users, $u["name"] . " " . $u["surname"]);
            }
        }

        return $users;
    }

    # get all usernames from database
    public function zUserGetUsernames() {
        $db = zDB::get();

        $users = array();
        $query = $db->select("SELECT * FROM zUsers");

        if (!empty($query)) {
            foreach ($query as $u) {
                array_push($users, $u["username"]);
            }
        }

        return $users;
    }

    # get all users from database
    public function zUserGetAll($id_lang = NULL) {
        $db = zDB::get();

        $users = array();
        $query = $db->select("SELECT * FROM zUsers");

        if (!empty($query)) {
            foreach ($query as $u) {
                $data = array();
                $data["id_user"] = $u["id_user"];
                $data["id_lang"] = $id_lang;
                $zUser = new zUser($data);
                array_push($users, $zUser);
            }
        }

        return $users;
    }

    # get all users from database
    public function zUserLogout($location = NULL) {
        session_unset();
        session_destroy();
        header("Location: " . (isset($location) ? $location : "../login/"));
    }

    public function zUserAddressUpdate(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            // every value comes from a form: escape it (SQL injection)
            $field = function ($key) use ($data, $db) {
                return isset($data[$key]) && !is_array($data[$key]) ? $db->trim(trim((string) $data[$key])) : "";
            };
            $id_address = $field("id_address");
            $id_user = (int) $field("id_user");
            $name = $field("name");
            $phone = $field("phone");
            $address_line_1 = $field("address_line_1");
            $address_line_2 = $field("address_line_2");
            $country = $field("country");
            $city = $field("city");
            $zip_code = $field("zip_code");
            $query = "";

            if ((!$id_user) || (!$name) || (!$phone) || (!$address_line_1) || (!$country) || (!$city) || (!$zip_code)) {
                throw new Exception($zThis["The information is missing."]);
            }

            if (isset($id_address) && $id_address != "") {
                $query .= "UPDATE `zAddresses` SET
                    `name` = '$name',
                    `phone` = '$phone',
                    `address_line_1` = '$address_line_1',
                    `address_line_2` = '$address_line_2',
                    `country` = '$country',
                    `city` = '$city',
                    `zip_code` = '$zip_code'
                    WHERE id_address = '" . (int) $id_address . "' AND id_user = '$id_user';";
            } else {
                $check_ids = $db->select("SELECT * FROM `zAddresses` ORDER BY id_address");
                $id_address = 0;
                if (!empty($check_ids)) {
                    foreach ($check_ids as $ch) {
                        $id_address = $ch["id_address"];
                    }
                }
                $id_address = $id_address + 1;

                $query = "INSERT INTO `zAddresses` (`id_address`, `id_user`, `name`, `phone`, `address_line_1`, `address_line_2`, `country`, `city`, `zip_code`) VALUES
                    ('$id_address', '$id_user', '$name', '$phone', '$address_line_1', '$address_line_2', '$country', '$city', '$zip_code');";
            }

            $result = $db->execute($query);

            if ($result) {
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    public function zUserAddressDelete(array $data) {
        $db = zDB::get();
        $zThis = zThis::get()->table;

        if (!empty($data)) {
            # getting the data first
            $trimmedData = array_map("trim", $data);

            # seperate each data
            $id_address = $db->trim($trimmedData["id_address"]);

            $query = "";

            # run the query
            $query .= "DELETE FROM `zAddresses` WHERE id_address = '$id_address';";

            $result = $db->execute($query);

            if ($result) {
                return true;
            } else {
                throw new Exception($zThis["Cannot connect to database."]);
            }
        } else {
            throw new Exception($zThis["The information is missing."]);
        }
    }

    public function zUserGetCookieFavorites($id_lang = 1, $key = NULL) {
        // page ids from the cookie: integers only (they go into queries)
        $page_ids = isset($_COOKIE["zFavorites-" . $key]) ? array_filter(array_map("intval", explode(";", (string) $_COOKIE["zFavorites-" . $key]))) : array();
        $result = array();

        if (!empty($page_ids)) {
            foreach ($page_ids as $id_page) {
                array_push($result, new zPage($id_page, $id_lang));
            }
        }

        return $result;
    }
}
