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

if (strpos("$_SERVER[REQUEST_URI]", "zDBAdmin.php") !== false) {
    header("location: index.php");
}

/*
    helpers for the admin pages "advanced/database", "advanced/database/table"
    and "advanced/run-queries".

    - table and column names are only accepted if they really exist (checked against
      SHOW TABLES / SHOW COLUMNS) and are always quoted with backticks.
    - values are always bound through prepared statements.
*/
class zDBAdmin {
    # the most rows a single result set returns to the browser on "run queries".
    const MAX_RESULT_ROWS = 1000;

    public static function conn() {
        return zDB::get()->conn;
    }

    # `identifier` with backticks escaped.
    public static function quote($identifier) {
        return "`" . str_replace("`", "``", $identifier) . "`";
    }

    # only the admin (rank 1) may use these pages; stops the request otherwise.
    public static function requireAdmin($zUser, $zContent, $isAjax = false) {
        if (!isset($zUser) || !$zUser || (string) $zUser->id_rank !== "1") {
            if ($isAjax) {
                self::json(array("ok" => false, "error" => zThis::get()->value("You do not have permission.")), 403);
            }
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403");
            exit;
        }
    }

    # double-submit check: the "xsrf" field must match the "_z_xsrf" cookie.
    public static function checkXsrf(array $data) {
        $cookie = isset($_COOKIE["_z_xsrf"]) ? (string) $_COOKIE["_z_xsrf"] : "";
        $sent = isset($data["xsrf"]) ? (string) $data["xsrf"] : "";

        if ($cookie === "" || $sent === "" || !hash_equals($cookie, $sent)) {
            self::json(array("ok" => false, "error" => zThis::get()->value("XSRF Failure")), 403);
        }
    }

    # send a JSON response and stop.
    public static function json(array $response, $status = 200) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code($status);
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        exit;
    }

    # names of all tables in the database.
    public static function tables() {
        $result = array();
        $run = mysqli_query(self::conn(), "SHOW TABLES");

        if ($run) {
            while ($row = mysqli_fetch_row($run)) {
                $result[] = $row[0];
            }
        }

        return $result;
    }

    public static function isTable($table) {
        return is_string($table) && $table !== "" && in_array($table, self::tables(), true);
    }

    # tables with their exact row counts, size, engine and collation.
    public static function tableStatus() {
        $result = array();
        $run = mysqli_query(self::conn(), "SHOW TABLE STATUS");

        if ($run) {
            while ($row = mysqli_fetch_assoc($run)) {
                $count = mysqli_query(self::conn(), "SELECT COUNT(*) FROM " . self::quote($row["Name"]));
                $result[] = array(
                    "name" => $row["Name"],
                    "rows" => $count ? (int) mysqli_fetch_row($count)[0] : null,
                    "size" => (int) $row["Data_length"] + (int) $row["Index_length"],
                    "engine" => $row["Engine"],
                    "collation" => $row["Collation"],
                );
            }
        }

        return $result;
    }

    # columns of a table: name, type, nullable, key, default, extra, plus what the editor needs.
    public static function columns($table) {
        $result = array();
        $run = mysqli_query(self::conn(), "SHOW COLUMNS FROM " . self::quote($table));

        if ($run) {
            while ($row = mysqli_fetch_assoc($run)) {
                $type = strtolower($row["Type"]);
                $result[] = array(
                    "name" => $row["Field"],
                    "type" => $row["Type"],
                    "nullable" => $row["Null"] === "YES",
                    "key" => $row["Key"],
                    "default" => $row["Default"],
                    "extra" => $row["Extra"],
                    "auto" => strpos($row["Extra"], "auto_increment") !== false,
                    "binary" => (bool) preg_match("/blob|binary/", $type),
                    "long" => (bool) preg_match("/text|json/", $type),
                );
            }
        }

        return $result;
    }

    public static function columnNames($columns) {
        return array_map(function ($c) { return $c["name"]; }, $columns);
    }

    public static function primaryKey($columns) {
        $keys = array();
        foreach ($columns as $c) {
            if ($c["key"] === "PRI") {
                $keys[] = $c["name"];
            }
        }
        return $keys;
    }

    /** Validate property conditions and return a parameterized SQL fragment. */
    public static function filterWhere($input, array $columns) {
        if ($input === null || $input === '') { return array('',array()); }
        if (is_string($input)) {
            if (strlen($input)>20000) { throw new InvalidArgumentException('Too many filters.'); }
            $input=json_decode($input,true);
        }
        if (!is_array($input) || count($input)>20) { throw new InvalidArgumentException('Invalid table filters.'); }
        $known=array_column($columns,null,'name');$conditions=array();$params=array();
        foreach ($input as $filter) {
            if (!is_array($filter) || !isset($filter['field'],$filter['op']) || !is_string($filter['field']) || !is_string($filter['op']) || !isset($known[$filter['field']]) || $known[$filter['field']]['binary']) { throw new InvalidArgumentException('Invalid filter field.'); }
            $field=self::quote($filter['field']);$op=$filter['op'];
            if ($op==='empty' || $op==='notempty') {
                $conditions[]=$op==='empty' ? "($field IS NULL OR CAST($field AS CHAR)='')" : "($field IS NOT NULL AND CAST($field AS CHAR)<>'')";
                continue;
            }
            if (!isset($filter['value']) || !is_scalar($filter['value']) || strlen((string)$filter['value'])>500) { throw new InvalidArgumentException('Invalid filter value.'); }
            $value=(string)$filter['value'];
            if (in_array($op,array('contains','starts'),true)) {
                $value=str_replace(array('!','%','_'),array('!!','!%','!_'),$value);
                $conditions[]="CAST($field AS CHAR) LIKE ? ESCAPE '!'";
                $params[]=($op==='contains'?'%':'').$value.'%';
                continue;
            }
            $operators=array('eq'=>'=','ne'=>'<>','gt'=>'>','gte'=>'>=','lt'=>'<','lte'=>'<=');
            if (!isset($operators[$op])) { throw new InvalidArgumentException('Invalid filter condition.'); }
            $type=$known[$filter['field']]['type'];
            if (preg_match('/int|decimal|float|double|real|numeric/i',$type) && !preg_match('/^-?[0-9]+(?:\.[0-9]+)?$/D',$value)) { throw new InvalidArgumentException('Invalid numeric filter.'); }
            if (preg_match('/date|timestamp/i',$type)) {
                $date=DateTime::createFromFormat('!Y-m-d',$value);
                if (!$date || $date->format('Y-m-d')!==$value) { throw new InvalidArgumentException('Invalid date filter.'); }
                $field="DATE($field)";
            }
            $conditions[]=$op==='ne' ? '(' . $field . ' <> ? OR ' . $field . ' IS NULL)' : $field.' '.$operators[$op].' ?';$params[]=$value;
        }
        return array(implode(' AND ',$conditions),$params);
    }

    # run a prepared statement; every value is bound as a string (NULL stays NULL).
    public static function prepared($sql, array $params) {
        $stmt = mysqli_prepare(self::conn(), $sql);
        if (!$stmt) {
            return array(false, mysqli_error(self::conn()), null);
        }

        if (!empty($params)) {
            $types = str_repeat("s", count($params));
            $refs = array();
            foreach ($params as $i => $value) {
                $refs[$i] = $value === null ? null : (string) $value;
            }
            $bind = array($stmt, $types);
            foreach ($refs as $i => $value) {
                $bind[] = &$refs[$i];
            }
            call_user_func_array("mysqli_stmt_bind_param", $bind);
        }

        $ok = mysqli_stmt_execute($stmt);
        $error = $ok ? null : mysqli_stmt_error($stmt);
        $result = $ok ? mysqli_stmt_get_result($stmt) : false;
        $affected = mysqli_stmt_affected_rows($stmt);
        $rows = array();

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        mysqli_stmt_close($stmt);

        return array($ok, $error, $result ? $rows : $affected);
    }

    /*
        WHERE part that identifies one row:
        by the primary key when the table has one, otherwise by every column of the original row.
        "<=>" also matches NULL values.
    */
    public static function rowWhere(array $columns, array $original) {
        $names = self::columnNames($columns);
        $keys = self::primaryKey($columns);
        $use = !empty($keys) ? $keys : array_values(array_filter($names, function ($n) use ($columns) {
            foreach ($columns as $c) {
                if ($c["name"] === $n) {
                    return !$c["binary"];
                }
            }
            return false;
        }));

        $parts = array();
        $params = array();
        foreach ($use as $name) {
            if (!array_key_exists($name, $original)) {
                return array(null, null);
            }
            $parts[] = self::quote($name) . " <=> ?";
            $params[] = $original[$name];
        }

        return array(" WHERE " . implode(" AND ", $parts) . (empty($keys) ? " LIMIT 1" : ""), $params);
    }

    # make binary values JSON-safe for the browser.
    public static function displayRow(array $row, array $columns) {
        foreach ($columns as $c) {
            if ($c["binary"] && isset($row[$c["name"]])) {
                $row[$c["name"]] = "[BINARY " . strlen($row[$c["name"]]) . " bytes]";
            }
        }
        return $row;
    }

    /*
        run one or more SQL statements (separated by ";").
        returns one entry per statement: either a result set (columns + rows)
        or the number of affected rows. stops at the first error.
    */
    public static function run($sql) {
        $conn = self::conn();
        $results = array();
        $started = microtime(true);
        $index = 0;

        mysqli_report(MYSQLI_REPORT_OFF);

        if (!mysqli_multi_query($conn, $sql)) {
            return array(
                "results" => array(),
                "error" => array("statement" => 1, "message" => mysqli_error($conn), "code" => mysqli_errno($conn)),
                "time" => round((microtime(true) - $started) * 1000, 1),
            );
        }

        $error = null;
        do {
            $index++;
            $result = mysqli_store_result($conn);

            if ($result) {
                $fields = array_map(function ($f) { return $f->name; }, mysqli_fetch_fields($result));
                $total = mysqli_num_rows($result);
                $rows = array();
                while (count($rows) < self::MAX_RESULT_ROWS && ($row = mysqli_fetch_row($result))) {
                    $rows[] = $row;
                }
                mysqli_free_result($result);

                $results[] = array(
                    "statement" => $index,
                    "type" => "rows",
                    "columns" => $fields,
                    "rows" => $rows,
                    "total" => $total,
                    "truncated" => $total > count($rows),
                );
            } elseif (mysqli_errno($conn)) {
                $error = array("statement" => $index, "message" => mysqli_error($conn), "code" => mysqli_errno($conn));
                break;
            } else {
                $results[] = array(
                    "statement" => $index,
                    "type" => "affected",
                    "affected" => mysqli_affected_rows($conn),
                    "insert_id" => mysqli_insert_id($conn),
                );
            }

            if (!mysqli_more_results($conn)) {
                break;
            }
            if (!mysqli_next_result($conn)) {
                $error = array("statement" => $index + 1, "message" => mysqli_error($conn), "code" => mysqli_errno($conn));
                break;
            }
        } while (true);

        // drain anything left so the connection stays usable
        while (mysqli_more_results($conn) && mysqli_next_result($conn)) {
            $extra = mysqli_store_result($conn);
            if ($extra) {
                mysqli_free_result($extra);
            }
        }

        return array(
            "results" => $results,
            "error" => $error,
            "time" => round((microtime(true) - $started) * 1000, 1),
        );
    }
}
