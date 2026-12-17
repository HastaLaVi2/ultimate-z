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

/**
 * The dashboard's numbers for one date range (from ?range=… or ?from=…&to=…), each compared with
 * the period of the same length just before it. All dates are checked as Y-m-d before they reach SQL.
 */
class zDashboardStats {
    # preset => English label (translated with zThis)
    const PRESETS = array(
        "today" => "Today",
        "yesterday" => "Yesterday",
        "7d" => "Last 7 days",
        "30d" => "Last 30 days",
        "90d" => "Last 90 days",
        "month" => "This month",
        "last-month" => "Last month",
        "year" => "This year",
        "all" => "All time",
    );

    const DEFAULT_RANGE = "30d";

    public $range;
    public $from;
    public $to;
    public $days;
    public $prevFrom;
    public $prevTo;
    public $monthly;
    public $id_lang;

    private $db;
    private $z;
    private $cache = array();

    public function __construct(array $query, $id_lang = 1) {
        $this->db = zDB::get();
        $this->z = new z(1);
        $this->id_lang = (int) $id_lang;

        $today = date("Y-m-d");
        $from = isset($query["from"]) ? self::date($query["from"]) : null;
        $to = isset($query["to"]) ? self::date($query["to"]) : null;

        if ($from && $to) {
            if ($from > $to) {
                list($from, $to) = array($to, $from);
            }
            $this->range = "custom";
        } else {
            $this->range = isset($query["range"], self::PRESETS[$query["range"]]) ? $query["range"] : self::DEFAULT_RANGE;
            list($from, $to) = $this->presetDates($this->range, $today);
        }

        $this->from = $from;
        $this->to = $to;
        $this->days = (int) ((strtotime($to) - strtotime($from)) / 86400) + 1;
        $this->prevTo = date("Y-m-d", strtotime($from . " -1 day"));
        $this->prevFrom = date("Y-m-d", strtotime($from . " -" . $this->days . " days"));
        # long ranges are drawn month by month
        $this->monthly = $this->days > 92;
    }

    private static function date($value) {
        $value = is_string($value) ? trim($value) : "";
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }
        list($y, $m, $d) = array_map("intval", explode("-", $value));
        return checkdate($m, $d, $y) ? $value : null;
    }

    private function presetDates($range, $today) {
        switch ($range) {
            case "today":
                return array($today, $today);
            case "yesterday":
                $d = date("Y-m-d", strtotime("-1 day"));
                return array($d, $d);
            case "7d":
                return array(date("Y-m-d", strtotime("-6 days")), $today);
            case "90d":
                return array(date("Y-m-d", strtotime("-89 days")), $today);
            case "month":
                return array(date("Y-m-01"), $today);
            case "last-month":
                return array(date("Y-m-01", strtotime("first day of last month")), date("Y-m-t", strtotime("last day of last month")));
            case "year":
                return array(date("Y-01-01"), $today);
            case "all":
                $first = $this->db->select("SELECT LEAST(
                    COALESCE((SELECT MIN(date) FROM zViewsTotal), NOW()),
                    COALESCE((SELECT MIN(register_date) FROM zUsers), NOW()),
                    COALESCE((SELECT MIN(order_date) FROM zOrders WHERE order_date > '1000-01-01'), NOW())
                ) AS first");
                $start = !empty($first[0]["first"]) ? substr($first[0]["first"], 0, 10) : $today;
                return array(min($start, $today), $today);
            case "30d":
            default:
                return array(date("Y-m-d", strtotime("-29 days")), $today);
        }
    }

    private function t($key) {
        return zThis::get()->value($key);
    }

    # SQL condition: the column falls in the current (or the previous) period
    private function between($column, $previous = false) {
        $from = $previous ? $this->prevFrom : $this->from;
        $to = $previous ? $this->prevTo : $this->to;
        return "$column >= '$from 00:00:00' AND $column <= '$to 23:59:59'";
    }

    private function one($sql) {
        $row = $this->db->select($sql);
        if (empty($row)) {
            return 0;
        }
        $value = reset($row[0]);
        return $value === null ? 0 : $value + 0;
    }

    public function number($value, $decimals = 0) {
        return number_format((float) $value, $decimals, $this->z->cur_decimal_point ?: ",", $this->z->cur_thousands_separator ?: ".");
    }

    public function money($value) {
        return trim($this->currency() . " " . number_format((float) $value, (int) $this->z->eCommerce_currency_decimals,
            $this->z->eCommerce_currency_decimal_point ?: ",", $this->z->eCommerce_currency_thousands_separator ?: "."));
    }

    # the symbol of the currency most orders use
    public function currency() {
        if (!isset($this->cache["currency"])) {
            $row = $this->db->select("SELECT currency, COUNT(*) AS c FROM zOrders GROUP BY currency ORDER BY c DESC LIMIT 1");
            $icon = "";
            if (!empty($row)) {
                $name = $this->db->trim($row[0]["currency"]);
                $cur = $this->db->select("SELECT icon FROM zCurrencies WHERE name = '$name'");
                $icon = !empty($cur) ? $cur[0]["icon"] : $row[0]["currency"];
            }
            $this->cache["currency"] = $icon;
        }
        return $this->cache["currency"];
    }

    public function eCommerce() {
        return $this->z->eCommerce == "enabled";
    }

    public function members() {
        return $this->z->members == "enabled";
    }

    # one query for the current and the previous period of several figures of a table:
    # $figures = name => [aggregate with %s, expression]; returns name => [current, previous]
    private function pairs($table, $dateColumn, array $figures, $where = "") {
        $current = $this->between($dateColumn, false);
        $previous = $this->between($dateColumn, true);
        $select = array();
        foreach ($figures as $name => $figure) {
            $select[] = sprintf($figure[0], "CASE WHEN $current THEN " . $figure[1] . " END") . " AS `{$name}_now`";
            $select[] = sprintf($figure[0], "CASE WHEN $previous THEN " . $figure[1] . " END") . " AS `{$name}_before`";
        }
        $rows = $this->db->select("SELECT " . implode(", ", $select) . " FROM $table WHERE " . ($where ? "$where AND " : "")
            . "$dateColumn >= '{$this->prevFrom} 00:00:00' AND $dateColumn <= '{$this->to} 23:59:59'");
        $result = array();
        foreach ($figures as $name => $figure) {
            $result[$name] = array(
                isset($rows[0][$name . "_now"]) ? $rows[0][$name . "_now"] + 0 : 0,
                isset($rows[0][$name . "_before"]) ? $rows[0][$name . "_before"] + 0 : 0,
            );
        }
        return $result;
    }

    # the figures of the current [0] and the previous [1] period; what a disabled module would
    # show (orders, members) is not even asked from the database
    private function figureSets() {
        if (isset($this->cache["figures"])) {
            return $this->cache["figures"];
        }
        $now = array();
        $before = array();
        $take = function(array $pairs) use (&$now, &$before) {
            foreach ($pairs as $name => $pair) {
                $now[$name] = $pair[0];
                $before[$name] = $pair[1];
            }
        };

        $take($this->pairs("zViewsTotal", "date", array("views" => array("SUM(%s)", "value"))));
        $take($this->pairs("zViewsPageByUser", "date", array("visitors" => array("COUNT(DISTINCT %s)", "ip_user"))));
        foreach (array(&$now, &$before) as &$set) {
            $set["perDay"] = $set["views"] / $this->days;
            $set["perVisitor"] = $set["visitors"] ? $set["views"] / $set["visitors"] : 0;
        }
        unset($set);
        $pageFigures = array("pages" => array("COUNT(%s)", "CASE WHEN is_product = 0 THEN 1 END"));
        if ($this->eCommerce()) {
            $pageFigures["products"] = array("COUNT(%s)", "CASE WHEN is_product = 1 THEN 1 END");
        }
        $take($this->pairs("zPages", "creation_date", $pageFigures, "id_page > 1000"));
        $take($this->pairs("zNotifications", "created_at", array("notifications" => array("COUNT(%s)", "1"))));
        if ($this->members()) {
            $take($this->pairs("zUsers", "register_date", array("users" => array("COUNT(%s)", "1"))));
        }
        if ($this->eCommerce()) {
            $take($this->pairs("zOrders", "order_date", array(
                "orders" => array("COUNT(%s)", "1"),
                "revenue" => array("SUM(%s)", "price1"),
                "customers" => array("COUNT(DISTINCT %s)", "id_user"),
            )));
            $take($this->pairs("zOrders", "payment_date", array("paid" => array("SUM(%s)", "price1"))));
            foreach (array(&$now, &$before) as &$set) {
                $set["average"] = $set["orders"] ? $set["revenue"] / $set["orders"] : 0;
            }
            unset($set);
            $now["conversion"] = $now["visitors"] ? $now["orders"] / $now["visitors"] * 100 : 0;
            $before["conversion"] = $before["visitors"] ? $before["orders"] / $before["visitors"] * 100 : 0;
        }
        return $this->cache["figures"] = array($now, $before);
    }

    private static function change($now, $before) {
        if ($before == 0) {
            return $now == 0 ? 0 : null;
        }
        return round(($now - $before) / $before * 100, 1);
    }

    /**
     * The stat boxes, in groups: [title, [box…]]; a box is
     * [label, icon, color, value, change in % (null: nothing to compare with, false: not compared), hint].
     */
    public function boxes() {
        list($now, $before) = $this->figureSets();
        $box = function($label, $icon, $color, $key, $value, $hint = "") use ($now, $before) {
            return array(
                "label" => $this->t($label),
                "icon" => $icon,
                "color" => $color,
                "value" => $value,
                "change" => $key ? self::change($now[$key], $before[$key]) : false,
                "hint" => $hint,
            );
        };

        $top = $this->topPages(1);
        $groups = array();
        $groups[] = array("title" => $this->t("Traffic"), "boxes" => array(
            $box("Page Views", "fas fa-eye", "#9694ff", "views", $this->number($now["views"])),
            $box("Unique Visitors", "fas fa-user-group", "#57caeb", "visitors", $this->number($now["visitors"])),
            $box("Daily Average Views", "fas fa-chart-line", "#5350e9", "perDay", $this->number($now["perDay"], 1)),
            $box("Views per Visitor", "fas fa-arrows-rotate", "#008b75", "perVisitor", $this->number($now["perVisitor"], 1)),
            $box("Most Viewed Page", "fas fa-crown", "#f0a500", null, !empty($top) ? $top[0]["name"] : "—",
                !empty($top) ? $this->number($top[0]["views"]) . " " . $this->t("views") : ""),
        ));
        $content = array();
        if ($this->members()) {
            $content[] = $box("New Users", "fas fa-user-plus", "#ff7976", "users", $this->number($now["users"]));
            $content[] = $box("Total Users", "fas fa-users", "#57caeb", null, $this->number($this->one("SELECT COUNT(*) FROM zUsers")));
        }
        $groups[] = array("title" => $this->t("Users and Content"), "boxes" => array_merge($content, array(
            $box("New Pages", "fas fa-file-circle-plus", "#9694ff", "pages", $this->number($now["pages"])),
            $box("Published Pages", "fas fa-bookmark", "#008b75", null,
                $this->number($this->one("SELECT COUNT(*) FROM zPages WHERE id_page > 1000 AND status = 1")),
                $this->number($this->one("SELECT COUNT(*) FROM zPages WHERE id_page > 1000")) . " " . $this->t("in total")),
            $box("Notifications", "fas fa-bell", "#f0a500", "notifications", $this->number($now["notifications"])),
        )));
        if ($this->eCommerce()) {
            $groups[] = array("title" => $this->t("Sales"), "boxes" => array(
                $box("Orders", "fas fa-bag-shopping", "#5350e9", "orders", $this->number($now["orders"])),
                $box("Revenue", "fas fa-sack-dollar", "#008b75", "revenue", $this->money($now["revenue"])),
                $box("Average Order Value", "fas fa-receipt", "#9694ff", "average", $this->money($now["average"])),
                $box("Payments Received", "fas fa-credit-card", "#57caeb", "paid", $this->money($now["paid"])),
                $box("Customers", "fas fa-user-tag", "#ff7976", "customers", $this->number($now["customers"])),
                $box("Conversion Rate", "fas fa-percent", "#f0a500", "conversion", "%" . $this->number($now["conversion"], 1),
                    $this->t("orders per unique visitor")),
                $box("New Products", "fas fa-box-open", "#dc3545", "products", $this->number($now["products"])),
                $box("Total Products", "fas fa-boxes-stacked", "#435ebe", null,
                    $this->number($this->one("SELECT COUNT(*) FROM zPages WHERE id_page > 1000 AND is_product = 1"))),
            ));
        }
        return $groups;
    }

    # the buckets of the range (days, or months for long ranges) => 0
    private function buckets($previous = false) {
        $from = strtotime($previous ? $this->prevFrom : $this->from);
        $to = strtotime($previous ? $this->prevTo : $this->to);
        $keys = array();
        if ($this->monthly) {
            for ($t = strtotime(date("Y-m-01", $from)); $t <= $to; $t = strtotime("+1 month", $t)) {
                $keys[date("Y-m", $t)] = 0;
            }
        } else {
            for ($t = $from; $t <= $to; $t = strtotime("+1 day", $t)) {
                $keys[date("Y-m-d", $t)] = 0;
            }
        }
        return $keys;
    }

    private function series($sql, $previous = false) {
        $values = $this->buckets($previous);
        foreach ($this->db->select($sql) ?: array() as $row) {
            if (isset($values[$row["k"]])) {
                $values[$row["k"]] = $row["v"] + 0;
            }
        }
        return array_values($values);
    }

    private function bucketSql($column) {
        return "DATE_FORMAT($column, '" . ($this->monthly ? "%Y-%m" : "%Y-%m-%d") . "')";
    }

    public function charts() {
        $labels = array_keys($this->buckets());
        $views = function($previous) {
            return $this->series("SELECT " . $this->bucketSql("date") . " AS k, SUM(value) AS v FROM zViewsTotal WHERE "
                . $this->between("date", $previous) . " GROUP BY k", $previous);
        };
        $charts = array(
            "monthly" => $this->monthly,
            "labels" => $labels,
            "views" => $views(false),
            "viewsPrevious" => $views(true),
            "visitors" => $this->series("SELECT " . $this->bucketSql("date") . " AS k, COUNT(DISTINCT ip_user) AS v FROM zViewsPageByUser WHERE "
                . $this->between("date") . " GROUP BY k"),
            "weekdays" => $this->weekdays(),
            "topPages" => $this->topPages(8),
        );
        if ($this->members()) {
            $charts["users"] = $this->series("SELECT " . $this->bucketSql("register_date") . " AS k, COUNT(*) AS v FROM zUsers WHERE "
                . $this->between("register_date") . " GROUP BY k");
        }
        if ($this->eCommerce()) {
            $charts["currency"] = $this->currency();
            $charts["orders"] = $this->series("SELECT " . $this->bucketSql("order_date") . " AS k, COUNT(*) AS v FROM zOrders WHERE "
                . $this->between("order_date") . " GROUP BY k");
            $charts["revenue"] = $this->series("SELECT " . $this->bucketSql("order_date") . " AS k, ROUND(SUM(price1), 2) AS v FROM zOrders WHERE "
                . $this->between("order_date") . " GROUP BY k");
            $charts["statuses"] = $this->grouped("zStatuses_tr", "id_status");
            $charts["payments"] = $this->grouped("zPaymentMethods_tr", "id_payment_method");
        }
        return $charts;
    }

    # views by weekday, Monday first
    private function weekdays() {
        $values = array_fill(0, 7, 0);
        $rows = $this->db->select("SELECT WEEKDAY(date) AS k, SUM(value) AS v FROM zViewsTotal WHERE " . $this->between("date") . " GROUP BY k");
        foreach ($rows ?: array() as $row) {
            $values[(int) $row["k"]] = $row["v"] + 0;
        }
        return $values;
    }

    # orders in the range counted by a translated column (status, payment method)
    private function grouped($table, $column) {
        $lang = $this->id_lang;
        $rows = $this->db->select("SELECT o.$column AS id, COUNT(*) AS c,
                COALESCE((SELECT value FROM $table t WHERE t.$column = o.$column AND t.id_lang = '$lang' LIMIT 1),
                         (SELECT value FROM $table t WHERE t.$column = o.$column LIMIT 1)) AS name
            FROM zOrders o WHERE " . $this->between("o.order_date") . " GROUP BY o.$column ORDER BY c DESC");
        $result = array("labels" => array(), "values" => array());
        foreach ($rows ?: array() as $row) {
            $result["labels"][] = $row["name"] !== null ? $row["name"] : "#" . $row["id"];
            $result["values"][] = (int) $row["c"];
        }
        return $result;
    }

    private function pageName($alias = "p") {
        $lang = $this->id_lang;
        return "COALESCE((SELECT value FROM zPages_tr t WHERE t.id_page = $alias.id_page AND t.id_lang = '$lang' LIMIT 1),
                         (SELECT value FROM zPages_tr t WHERE t.id_page = $alias.id_page LIMIT 1))";
    }

    public function topPages($limit = 8) {
        $limit = (int) $limit;
        if (!isset($this->cache["top"])) {
            $rows = $this->db->select("SELECT v.id_page, SUM(v.value) AS views, p.url, " . $this->pageName("v") . " AS name
                FROM zViewsPage v LEFT JOIN zPages p ON p.id_page = v.id_page
                WHERE " . $this->between("v.date") . " GROUP BY v.id_page, p.url ORDER BY views DESC LIMIT 8");
            $total = $this->one("SELECT SUM(value) FROM zViewsPage WHERE " . $this->between("date"));
            $result = array();
            foreach ($rows ?: array() as $row) {
                $result[] = array(
                    "id" => (int) $row["id_page"],
                    "name" => $row["name"] !== null ? $row["name"] : "#" . $row["id_page"],
                    "url" => (string) $row["url"],
                    "views" => (int) $row["views"],
                    "share" => $total ? round($row["views"] / $total * 100, 1) : 0,
                );
            }
            $this->cache["top"] = $result;
        }
        return array_slice($this->cache["top"], 0, $limit);
    }

    public function topProducts($limit = 5) {
        $limit = (int) $limit;
        $rows = $this->db->select("SELECT o.id_page, COUNT(*) AS orders, SUM(o.price1) AS revenue, " . $this->pageName("o") . " AS name
            FROM zOrders o WHERE " . $this->between("o.order_date") . " GROUP BY o.id_page ORDER BY orders DESC, revenue DESC LIMIT $limit");
        $result = array();
        foreach ($rows ?: array() as $row) {
            $result[] = array("id" => (int) $row["id_page"], "name" => $row["name"] !== null ? $row["name"] : "#" . $row["id_page"],
                "orders" => $this->number($row["orders"]), "revenue" => $this->money($row["revenue"]));
        }
        return $result;
    }

    public function topCustomers($limit = 5) {
        $limit = (int) $limit;
        $rows = $this->db->select("SELECT o.id_user, u.name, u.surname, u.email, COUNT(*) AS orders, SUM(o.price1) AS revenue
            FROM zOrders o LEFT JOIN zUsers u ON u.id_user = o.id_user
            WHERE " . $this->between("o.order_date") . " GROUP BY o.id_user, u.name, u.surname, u.email ORDER BY revenue DESC LIMIT $limit");
        $result = array();
        foreach ($rows ?: array() as $row) {
            $name = trim($row["name"] . " " . $row["surname"]);
            $result[] = array("name" => $name !== "" ? $name : "#" . $row["id_user"], "email" => (string) $row["email"],
                "orders" => $this->number($row["orders"]), "revenue" => $this->money($row["revenue"]));
        }
        return $result;
    }

    public function latestOrders($limit = 6) {
        $limit = (int) $limit;
        $lang = $this->id_lang;
        $rows = $this->db->select("SELECT o.id_order, o.order_date, o.price1, u.name, u.surname,
                COALESCE((SELECT value FROM zStatuses_tr t WHERE t.id_status = o.id_status AND t.id_lang = '$lang' LIMIT 1), '') AS status
            FROM zOrders o LEFT JOIN zUsers u ON u.id_user = o.id_user
            WHERE " . $this->between("o.order_date") . " ORDER BY o.order_date DESC, o.id_order DESC LIMIT $limit");
        $result = array();
        foreach ($rows ?: array() as $row) {
            $result[] = array("id" => (int) $row["id_order"], "name" => trim($row["name"] . " " . $row["surname"]),
                "date" => $row["order_date"], "status" => $row["status"], "price" => $this->money($row["price1"]));
        }
        return $result;
    }

    public function latestUsers($limit = 6) {
        $limit = (int) $limit;
        $rows = $this->db->select("SELECT id_user, name, surname, email, register_date FROM zUsers
            WHERE " . $this->between("register_date") . " ORDER BY register_date DESC LIMIT $limit");
        $result = array();
        foreach ($rows ?: array() as $row) {
            $result[] = array("id" => (int) $row["id_user"], "name" => trim($row["name"] . " " . $row["surname"]),
                "email" => (string) $row["email"], "date" => $row["register_date"]);
        }
        return $result;
    }

    # chart data for the page script; safe inside <script> (no "<", ">" or "&" left as is)
    public function json() {
        return json_encode($this->charts(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    }
}
