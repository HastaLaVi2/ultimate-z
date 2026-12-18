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

/*
    zStyle: builds the CSS of the site ahead of time, like Tailwind does.

    z.js used to read every element on every page and write a <style> for each
    utility class it found (pad-10, font-16, rad-20 ...). zStyle does the same work
    once, on the server:

      1. it reads the files and the page content of the site and collects every class name,
      2. it writes the CSS of the utility classes it found (same rules as z.js),
      3. it keeps only the rules of z.css whose classes are used,
      4. it writes one file for the admin panel and one for the site:
         _scripts/ultimate-z/build/z.admin.css   z.admin.js
         _scripts/ultimate-z/build/z.front.css   z.front.js
         (the .js file lists the classes that are already in the .css file, so that
         z.js only creates styles for classes it does not know, for example in HTML
         typed into the admin panel after the last build.)

    when it runs:
      - automatically when a build file is missing or z.css is newer than it,
      - after a file is saved in the code editor,
      - after a page is saved in the admin panel,
      - "Clear caches" in Preferences,
      - from the command line:  php _scripts/ultimate-z/build.php
*/

class zStyle {
    # utility prefixes, in the order z.js applies them (later ones win).
    # prefix => [css properties, kind]
    const UTILITIES = array(
        "font" => array(array("font-size"), "size"),
        "color" => array(array("color"), "color"),
        "mortalTextW" => array(array("color"), "mortalW"),
        "mortalTextB" => array(array("color"), "mortalB"),
        "mortalW" => array(array("background-color"), "mortalW"),
        "mortalB" => array(array("background-color"), "mortalB"),
        "back" => array(array("background"), "color"),
        "pad" => array(array("padding"), "size"),
        "padT" => array(array("padding-top"), "size"),
        "padB" => array(array("padding-bottom"), "size"),
        "padL" => array(array("padding-left"), "size"),
        "padR" => array(array("padding-right"), "size"),
        "padTB" => array(array("padding-top", "padding-bottom"), "size"),
        "padLR" => array(array("padding-left", "padding-right"), "size"),
        "top" => array(array("margin-top"), "size"),
        "bottom" => array(array("margin-bottom"), "size"),
        "left" => array(array("margin-left"), "size"),
        "right" => array(array("margin-right"), "size"),
        "zTop" => array(array("top"), "size"),
        "zBottom" => array(array("bottom"), "size"),
        "zLeft" => array(array("left"), "size"),
        "zRight" => array(array("right"), "size"),
        "height" => array(array("height"), "size"),
        "minH" => array(array("min-height"), "size"),
        "maxH" => array(array("max-height"), "size"),
        "width" => array(array("width"), "size"),
        "minW" => array(array("min-width"), "size"),
        "maxW" => array(array("max-width"), "size"),
        "square" => array(array("height", "width"), "size"),
        "boldMin" => array(array("border-width"), "size"),
        "rad" => array(array("border-radius"), "size"),
        "rad-l" => array(array("border-top-left-radius", "border-bottom-left-radius"), "size"),
        "rad-r" => array(array("border-top-right-radius", "border-bottom-right-radius"), "size"),
        "rad-t" => array(array("border-top-right-radius", "border-top-left-radius"), "size"),
        "rad-b" => array(array("border-bottom-right-radius", "border-bottom-left-radius"), "size"),
        "rad-c1" => array(array("border-top-left-radius"), "size"),
        "rad-c2" => array(array("border-top-right-radius"), "size"),
        "rad-c3" => array(array("border-bottom-left-radius"), "size"),
        "rad-c4" => array(array("border-bottom-right-radius"), "size"),
        "index" => array(array("z-index"), "number"),
        "weight" => array(array("font-weight"), "number"),
        "Tshaw" => array(array("text-shadow"), "tshaw"),
        "superow" => array(array("box-shadow"), "shadow"),
        "shadow" => array(array("box-shadow"), "shadow"),
        "blur" => array(array("-o-filter", "filter"), "blur"),
        "rotate" => array(array("transform"), "rotate"),
        "flex" => array(array("flex"), "number"),
        "gridA" => array(array("grid-area"), "word"),
        "gap" => array(array("gap"), "size"),
    );

    const KEYWORDS = array("auto", "inherit", "initial", "unset", "none", "fit-content", "max-content", "min-content");

    const CSS_COLORS = "aliceblue antiquewhite aqua aquamarine azure beige bisque black blanchedalmond blue blueviolet brown burlywood cadetblue chartreuse chocolate coral cornflowerblue cornsilk crimson cyan darkblue darkcyan darkgoldenrod darkgray darkgrey darkgreen darkkhaki darkmagenta darkolivegreen darkorange darkorchid darkred darksalmon darkseagreen darkslateblue darkslategray darkslategrey darkturquoise darkviolet deeppink deepskyblue dimgray dimgrey dodgerblue firebrick floralwhite forestgreen fuchsia gainsboro ghostwhite gold goldenrod gray grey green greenyellow honeydew hotpink indianred indigo ivory khaki lavender lavenderblush lawngreen lemonchiffon lightblue lightcoral lightcyan lightgoldenrodyellow lightgray lightgrey lightgreen lightpink lightsalmon lightseagreen lightskyblue lightslategray lightslategrey lightsteelblue lightyellow lime limegreen linen magenta maroon mediumaquamarine mediumblue mediumorchid mediumpurple mediumseagreen mediumslateblue mediumspringgreen mediumturquoise mediumvioletred midnightblue mintcream mistyrose moccasin navajowhite navy oldlace olive olivedrab orange orangered orchid palegoldenrod palegreen paleturquoise palevioletred papayawhip peachpuff peru pink plum powderblue purple rebeccapurple red rosybrown royalblue saddlebrown salmon sandybrown seagreen seashell sienna silver skyblue slateblue slategray slategrey snow springgreen steelblue tan teal thistle tomato turquoise violet wheat white whitesmoke yellow yellowgreen transparent";

    # what each build reads (folders and files, relative to the site root)
    const SOURCES = array(
        "admin" => array("_apps", "_admin", "_starters/back", "_classes", "_holders", "__start.php"),
        "front" => array("_apps", "_templates", "_holders", "_starters/front", "_classes", "_admin/_partials", "__start.php"),
    );

    # scripts that add classes to the page while it runs
    const SCRIPTS = array("_scripts/ultimate-z/z.js", "_scripts/spa_v1.js");

    private $root;

    # class names of the z.css rules that stay in the build
    private $kept = array();

    public function __construct($root = null) {
        $this->root = rtrim($root ? $root : dirname(__DIR__), "/\\") . "/";
    }

    public static function dir($root = null) {
        $root = rtrim($root ? $root : dirname(__DIR__), "/\\") . "/";
        return $root . "_scripts/ultimate-z/build/";
    }

    /*
        build the files when one is missing or z.css changed after the last build.
        cheap: two file checks per request.
    */
    public static function ensure($root = null) {
        $dir = self::dir($root);
        $css = dirname($dir) . "/z.css";
        foreach (array("admin", "front") as $area) {
            $file = $dir . "z." . $area . ".css";
            if (!is_file($file) || (is_file($css) && filemtime($css) > filemtime($file))) {
                return self::rebuild($root);
            }
        }
        return null;
    }

    /*
        build both files. never throws: a failed build only means z.js keeps doing the work.
    */
    public static function rebuild($root = null, $withDatabase = true) {
        try {
            $style = new zStyle($root);
            return $style->build($withDatabase);
        } catch (\Throwable $e) {
            return array("error" => $e->getMessage());
        }
    }

    public function build($withDatabase = true) {
        $dir = self::dir($this->root);
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            return array("error" => "cannot create " . $dir);
        }

        $base = @file_get_contents($this->root . "_scripts/ultimate-z/z.css");
        if ($base === false) {
            return array("error" => "z.css not found");
        }

        # classes in the page content (holders), kept in a file for builds without the database
        $contentText = $withDatabase ? $this->databaseText() : null;
        $contentFile = $dir . "content.txt";
        if ($contentText === null) {
            $contentText = is_file($contentFile) ? (string) @file_get_contents($contentFile) : "";
        } else {
            $this->write($contentFile, $contentText);
        }

        $scripts = "";
        foreach (self::SCRIPTS as $script) {
            $scripts .= (string) @file_get_contents($this->root . $script) . "\n";
        }

        $stats = array();
        foreach (self::SOURCES as $area => $sources) {
            $text = $scripts . $this->readSources($sources) . ($area == "front" ? $contentText : "");
            $tokens = $this->tokens($text);
            $prefixes = $this->dynamicPrefixes($text);

            $utilities = $this->utilities($tokens);
            $this->kept = array();
            $purged = $this->purge($base, $tokens, $prefixes);
            $built = array_values(array_unique(array_merge(array_values($utilities["classes"]), array_keys($this->kept))));
            $css = "/* ultimate Z, built by zStyle for the " . $area . " area. do not edit: change z.css or the templates */\n"
                . self::minify($purged) . "\n" . $utilities["css"];

            $this->write($dir . "z." . $area . ".css", $css);
            $this->write($dir . "z." . $area . ".js", "window.zBuilt=new Set(" . json_encode($built) . ");\n");

            $stats[$area] = array("bytes" => strlen($css), "utilities" => count($utilities["classes"]));
        }

        return $stats;
    }

    /* ---------- reading ---------- */

    private $libraries = array();

    private function isLibraryAsset($path) {
        if (!preg_match('#/_apps/([a-z0-9-]+)/assets/#', str_replace("\\", "/", $path), $m)) {
            return false;
        }
        if (!isset($this->libraries[$m[1]])) {
            $manifest = json_decode((string) @file_get_contents($this->root . "_apps/" . $m[1] . "/app.json"), true);
            $this->libraries[$m[1]] = is_array($manifest) && isset($manifest["type"]) && $manifest["type"] === "library";
        }
        return $this->libraries[$m[1]];
    }

    private function readSources(array $sources) {
        $text = "";
        foreach ($sources as $source) {
            $path = $this->root . $source;
            if (is_file($path)) {
                $text .= file_get_contents($path) . "\n";
                continue;
            }
            if (!is_dir($path)) {
                continue;
            }
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                $name = $file->getPathname();
                if (strpos($name, "/cache/") !== false || !preg_match('/\.(tpl|php|js|html)$/', $name) || preg_match('/\.min\.js$/', $name)) {
                    continue;
                }
                # third-party libraries (library applications) bring no classes of ours, and their files
                # are big: scanning them used up the memory of small hosts
                if ($this->isLibraryAsset($name)) {
                    continue;
                }
                $text .= file_get_contents($name) . "\n";
            }
        }
        return $text;
    }

    private function databaseText() {
        if (!class_exists("zDB") || !defined("CONNECTION") || !CONNECTION) {
            return null;
        }
        $db = zDB::get();
        $rows = $db->select("SELECT value FROM zPagesHolders_tr");
        if (!is_array($rows)) {
            return null;
        }
        $text = "";
        foreach ($rows as $row) {
            $text .= $row["value"] . "\n";
        }
        return $text;
    }

    # every word that could be a class name: letters, digits, "_", "-" and "%"
    private function tokens($text) {
        preg_match_all('/[A-Za-z_][A-Za-z0-9_%-]*/', $text, $m);
        return array_fill_keys($m[0], true);
    }

    # class names written in pieces, e.g. back{$color} or "zShow-" + name: keep every class with that start
    private function dynamicPrefixes($text) {
        $prefixes = array();
        preg_match_all('/([A-Za-z][A-Za-z0-9_-]{2,})(?:\{\$|\{\w+->|<\?)/', $text, $m1);
        preg_match_all('/["\']([A-Za-z][A-Za-z0-9_-]{2,})["\']\s*\+/', $text, $m2);
        foreach (array_merge($m1[1], $m2[1]) as $p) {
            $prefixes[$p] = true;
        }
        return array_keys($prefixes);
    }

    /* ---------- utility classes (same rules as detecting() in z.js) ---------- */

    private function utilities(array $tokens) {
        $prefixes = array_keys(self::UTILITIES);
        usort($prefixes, function ($a, $b) { return strlen($b) - strlen($a); });
        $pattern = '/^(zHov-)?(_)?(' . implode("|", array_map("preg_quote", $prefixes)) . ')-(-)?(.+)$/';
        $colors = array_fill_keys(explode(" ", self::CSS_COLORS), true);

        $rules = array_fill_keys(array_keys(self::UTILITIES), array());
        $classes = array();

        foreach (array_keys($tokens) as $token) {
            if (!preg_match($pattern, $token, $m)) {
                continue;
            }
            list(, $hover, $plain, $prefix, $minus, $raw) = $m;
            $value = $this->value(self::UTILITIES[$prefix][1], $raw, $minus === "-", $colors);
            if ($value === null) {
                continue;
            }

            $declarations = "";
            foreach (self::UTILITIES[$prefix][0] as $property) {
                $declarations .= $property . ":" . $value . ($plain ? "" : "!important") . ";";
            }
            $selector = "." . self::escape($token) . ($hover ? ":hover" : "");
            $rules[$prefix][] = $selector . "{" . rtrim($declarations, ";") . "}";
            $classes[$token] = $token;
        }

        # zShadow1 … zShadow8: the shadow in the color of --color1 … --color8
        for ($i = 1; $i < 9; $i++) {
            foreach (array("zShadow" . $i => "", "zHov-zShadow" . $i => ":hover") as $name => $pseudo) {
                if (isset($tokens[$name])) {
                    $rules["shadow"][] = "." . $name . $pseudo . "{box-shadow:0 1rem 3rem color-mix(in srgb,var(--color" . $i . ") 40%,transparent)!important}";
                    $classes[$name] = $name;
                }
            }
        }

        $css = "";
        foreach ($rules as $list) {
            $css .= implode("", $list);
        }

        return array("css" => $css, "classes" => $classes);
    }

    private function value($kind, $raw, $minus, array $colors) {
        $number = preg_match('/^([0-9]+)(?:_([0-9]+))?(em|ex|ch|px|cm|mm|in|pt|pc|vh|vw|rem|vmax|vmin|%)?$/', $raw, $n);

        if ($number) {
            $value = ($minus ? "-" : "") . $n[1] . (isset($n[2]) && $n[2] !== "" ? "." . $n[2] : "");
            $unit = isset($n[3]) ? $n[3] : "";
            switch ($kind) {
                case "number":
                    return $unit === "" ? $value : null;
                case "mortalW":
                    return "rgba(255,255,255,0." . $n[1] . ")";
                case "mortalB":
                    return "rgba(0,0,0,0." . $n[1] . ")";
                case "rotate":
                    return "rotate(" . $value . "deg)";
                case "color":
                case "word":
                    return null;
            }
            $value .= $unit === "" ? "px" : $unit;
            switch ($kind) {
                case "tshaw":
                    return "0 0 " . $value . " rgba(0,0,0,0.35)";
                case "shadow":
                    return "0 0 " . $value . " rgba(0,0,0,1)";
                case "blur":
                    return "blur(" . $value . ")";
            }
            return $value;
        }

        if (!$minus && preg_match('/^[a-z]+(-[a-z]+)?$/', $raw)) {
            if ($kind == "color") {
                return isset($colors[$raw]) || in_array($raw, self::KEYWORDS) ? $raw : null;
            }
            if ($kind == "word") {
                return $raw;
            }
            if (in_array($raw, self::KEYWORDS) && in_array($kind, array("size", "number"))) {
                return $raw;
            }
        }
        return null;
    }

    private static function escape($class) {
        return preg_replace('/([^A-Za-z0-9_-])/', '\\\\$1', $class);
    }

    /* ---------- keep only the used rules of z.css ---------- */

    private function purge($css, array $tokens, array $prefixes) {
        $css = preg_replace('#/\*.*?\*/#s', "", $css);
        return $this->purgeBlock($css, $tokens, $prefixes);
    }

    private function purgeBlock($css, array $tokens, array $prefixes) {
        $out = "";
        $length = strlen($css);
        $i = 0;
        while ($i < $length) {
            $open = $this->find($css, "{", $i);
            if ($open === false) {
                break;
            }
            $head = trim(substr($css, $i, $open - $i));
            $close = $this->matching($css, $open);
            $body = substr($css, $open + 1, $close - $open - 1);
            $i = $close + 1;

            # a stray ";" or a closing piece before the selector belongs to nothing
            $head = trim(preg_replace('/^[;}\s]+/', "", $head));

            if ($head === "") {
                continue;
            }
            if ($head[0] == "@") {
                if (preg_match('/^@(media|supports|layer)/i', $head)) {
                    $inner = $this->purgeBlock($body, $tokens, $prefixes);
                    if (trim($inner) !== "") {
                        $out .= $head . "{" . $inner . "}\n";
                    }
                } else {
                    # @keyframes, @font-face, @page …: keep as written
                    $out .= $head . "{" . $body . "}\n";
                }
                continue;
            }

            $kept = array();
            foreach ($this->splitSelectors($head) as $selector) {
                if ($this->used($selector, $tokens, $prefixes)) {
                    $kept[] = $selector;
                }
            }
            if ($kept) {
                $out .= implode(",", $kept) . "{" . $body . "}\n";
            }
        }
        return $out;
    }

    private function used($selector, array $tokens, array $prefixes) {
        # :root, html, body, [class*="col-"] … have no class names and always stay
        if (!preg_match_all('/\.(-?[A-Za-z_][A-Za-z0-9_-]*)/', preg_replace('/\[[^\]]*\]|"[^"]*"|\'[^\']*\'/', "", $selector), $m)) {
            return true;
        }
        foreach ($m[1] as $class) {
            if (isset($tokens[$class])) {
                $this->kept[$class] = true;
                continue;
            }
            $dynamic = false;
            foreach ($prefixes as $prefix) {
                if (strpos($class, $prefix) === 0) {
                    $dynamic = true;
                    break;
                }
            }
            if (!$dynamic) {
                return false;
            }
        }
        return true;
    }

    private function splitSelectors($head) {
        $parts = array();
        $depth = 0;
        $current = "";
        for ($i = 0; $i < strlen($head); $i++) {
            $c = $head[$i];
            if ($c == "(" || $c == "[") $depth++;
            if ($c == ")" || $c == "]") $depth--;
            if ($c == "," && $depth == 0) {
                $parts[] = trim($current);
                $current = "";
                continue;
            }
            $current .= $c;
        }
        if (trim($current) !== "") {
            $parts[] = trim($current);
        }
        return $parts;
    }

    # position of $char outside of strings
    private function find($css, $char, $from) {
        $length = strlen($css);
        for ($i = $from; $i < $length; $i++) {
            $c = $css[$i];
            if ($c == '"' || $c == "'") {
                $i = $this->skipString($css, $i);
                continue;
            }
            if ($c == $char) {
                return $i;
            }
        }
        return false;
    }

    private function matching($css, $open) {
        $depth = 0;
        $length = strlen($css);
        for ($i = $open; $i < $length; $i++) {
            $c = $css[$i];
            if ($c == '"' || $c == "'") {
                $i = $this->skipString($css, $i);
                continue;
            }
            if ($c == "{") $depth++;
            if ($c == "}") {
                $depth--;
                if ($depth == 0) {
                    return $i;
                }
            }
        }
        return $length - 1;
    }

    private function skipString($css, $i) {
        $quote = $css[$i];
        $length = strlen($css);
        for ($j = $i + 1; $j < $length; $j++) {
            if ($css[$j] == "\\") { $j++; continue; }
            if ($css[$j] == $quote) return $j;
        }
        return $length - 1;
    }

    /* ---------- output ---------- */

    # removes comments and spaces, leaves strings (data: urls) as they are
    public static function minify($css) {
        $parts = preg_split('/("(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\')/', $css, -1, PREG_SPLIT_DELIM_CAPTURE);
        $out = "";
        foreach ($parts as $k => $part) {
            if ($k % 2 == 1) {
                $out .= $part;
                continue;
            }
            $part = preg_replace('#/\*.*?\*/#s', "", $part);
            $part = preg_replace('/\s+/', " ", $part);
            $part = preg_replace('/\s*([{};,>])\s*/', '$1', $part);
            $part = preg_replace('/;}/', "}", $part);
            $out .= $part;
        }
        return trim($out);
    }

    private function write($file, $content) {
        $tmp = $file . "." . getmypid() . ".tmp";
        if (@file_put_contents($tmp, $content, LOCK_EX) !== false) {
            if (@rename($tmp, $file)) { return true; }
            // some Windows/IIS hosts refuse rename(): write the file in place instead
            @unlink($tmp);
        }
        return @file_put_contents($file, $content, LOCK_EX) !== false;
    }
}
