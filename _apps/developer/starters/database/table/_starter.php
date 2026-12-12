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


class zPageStarter extends zPage {
    public function __construct($id_page = NULL, $id_lang = NULL) {
        parent::__construct($id_page, $id_lang);
    }

    # values of the row before the change; "originalNull[column]" marks NULL values.
    private static function original(array $data) {
        $original = isset($data["original"]) && is_array($data["original"]) ? $data["original"] : array();
        if (isset($data["originalNull"]) && is_array($data["originalNull"])) {
            foreach ($data["originalNull"] as $name => $flag) {
                $original[$name] = null;
            }
        }
        return $original;
    }

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $zUser = isset($zSmarty->tpl_vars["zUser"]) ? $zSmarty->tpl_vars["zUser"]->value : null;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $isAjax = !empty($data) && isset($data["do"]);
        $zThis = zThis::get();

        zDBAdmin::requireAdmin($zUser, $zContent, $isAjax);

        $table = isset($_GET["table"]) ? (string) $_GET["table"] : "";
        if (!zDBAdmin::isTable($table)) {
            if ($isAjax) {
                zDBAdmin::json(array("ok" => false, "error" => $zThis->value("Table not found.")));
            }
            $zSmarty->assign("dbTable", null);
            return;
        }

        $columns = zDBAdmin::columns($table);
        $names = zDBAdmin::columnNames($columns);
        $quoted = zDBAdmin::quote($table);

        if ($isAjax) {
            if ($data["do"] !== "rows") {
                zDBAdmin::checkXsrf($data);
            }

            switch ($data["do"]) {
                // one page of rows, optionally sorted and searched
                case "rows":
                    $per = isset($data["per"]) ? max(1, min(500, (int) $data["per"])) : 50;
                    $page = isset($data["page"]) ? max(1, (int) $data["page"]) : 1;
                    $sort = isset($data["sort"]) && in_array($data["sort"], $names, true) ? $data["sort"] : null;
                    $dir = isset($data["dir"]) && strtolower($data["dir"]) === "desc" ? "DESC" : "ASC";
                    $search = isset($data["q"]) ? trim((string) $data["q"]) : "";

                    $where = "";
                    $params = array();
                    if ($search !== "") {
                        $where = " WHERE CONCAT_WS(' ', " . implode(", ", array_map(array("zDBAdmin", "quote"), $names)) . ") LIKE ?";
                        $params[] = "%" . $search . "%";
                    }

                    try {
                        list($filterSql,$filterParams)=zDBAdmin::filterWhere($data['filters'] ?? null,$columns);
                        if ($filterSql!=='') { $where.=($where===''?' WHERE ':' AND ').$filterSql; $params=array_merge($params,$filterParams); }
                    } catch (InvalidArgumentException $e) { zDBAdmin::json(array('ok'=>false,'error'=>$e->getMessage()),400); }

                    list($ok, $error, $count) = zDBAdmin::prepared("SELECT COUNT(*) AS n FROM " . $quoted . $where, $params);
                    if (!$ok) {
                        zDBAdmin::json(array("ok" => false, "error" => $error));
                    }
                    $total = (int) $count[0]["n"];

                    $sql = "SELECT * FROM " . $quoted . $where
                        . ($sort ? " ORDER BY " . zDBAdmin::quote($sort) . " " . $dir : "")
                        . " LIMIT " . (($page - 1) * $per) . ", " . $per;
                    list($ok, $error, $rows) = zDBAdmin::prepared($sql, $params);
                    if (!$ok) {
                        zDBAdmin::json(array("ok" => false, "error" => $error));
                    }

                    foreach ($rows as $i => $row) {
                        $rows[$i] = zDBAdmin::displayRow($row, $columns);
                    }
                    zDBAdmin::json(array("ok" => true, "total" => $total, "page" => $page, "per" => $per, "rows" => $rows));

                // values: { column: { "v": value, "null": "1" } }  ("null" sends NULL)
                case "update":
                case "insert":
                    $values = isset($data["values"]) && is_array($data["values"]) ? $data["values"] : array();
                    $set = array();
                    $params = array();
                    foreach ($columns as $c) {
                        if ($c["binary"] || !array_key_exists($c["name"], $values)) {
                            continue;
                        }
                        $v = $values[$c["name"]];
                        if ($data["do"] === "insert" && $c["auto"] && (!isset($v["v"]) || $v["v"] === "") && empty($v["null"])) {
                            continue; // let auto_increment pick the id
                        }
                        $set[] = $c["name"];
                        $params[] = !empty($v["null"]) ? null : (isset($v["v"]) ? (string) $v["v"] : "");
                    }

                    if ($data["do"] === "insert") {
                        $sql = "INSERT INTO " . $quoted
                            . (empty($set) ? " () VALUES ()" : " (" . implode(", ", array_map(array("zDBAdmin", "quote"), $set)) . ") VALUES (" . implode(", ", array_fill(0, count($set), "?")) . ")");
                        list($ok, $error, $affected) = zDBAdmin::prepared($sql, $params);
                        zDBAdmin::json($ok
                            ? array("ok" => true, "message" => $zThis->value("Row added."), "insert_id" => mysqli_insert_id(zDBAdmin::conn()))
                            : array("ok" => false, "error" => $error));
                    }

                    $original = self::original($data);
                    list($where, $whereParams) = zDBAdmin::rowWhere($columns, $original);
                    if ($where === null || empty($set)) {
                        zDBAdmin::json(array("ok" => false, "error" => $zThis->value("The information is missing.")));
                    }
                    $sql = "UPDATE " . $quoted . " SET "
                        . implode(", ", array_map(function ($n) { return zDBAdmin::quote($n) . " = ?"; }, $set))
                        . $where;
                    list($ok, $error, $affected) = zDBAdmin::prepared($sql, array_merge($params, $whereParams));
                    zDBAdmin::json($ok
                        ? array("ok" => true, "message" => $zThis->value("Change has been made."), "affected" => $affected)
                        : array("ok" => false, "error" => $error));

                case "delete":
                    $original = self::original($data);
                    list($where, $whereParams) = zDBAdmin::rowWhere($columns, $original);
                    if ($where === null) {
                        zDBAdmin::json(array("ok" => false, "error" => $zThis->value("The information is missing.")));
                    }
                    list($ok, $error, $affected) = zDBAdmin::prepared("DELETE FROM " . $quoted . $where . (strpos($where, "LIMIT") === false ? " LIMIT 1" : ""), $whereParams);
                    zDBAdmin::json($ok
                        ? array("ok" => true, "message" => $zThis->value("Row deleted."), "affected" => $affected)
                        : array("ok" => false, "error" => $error));
            }

            zDBAdmin::json(array("ok" => false, "error" => "unknown action"));
        }

        $zSmarty->assign("dbTable", $table);
        $zSmarty->assign("dbColumns", $columns);
        $zSmarty->assign("dbColumnsJson", json_encode($columns, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE));
        $zSmarty->assign("dbPrimaryKey", zDBAdmin::primaryKey($columns));
    }
}
