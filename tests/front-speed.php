<?php
// lazy images of front pages
if (PHP_SAPI !== "cli") { exit; }
$_SERVER["REQUEST_URI"] = "";
require dirname(__DIR__) . "/_classes/zFrontSpeed.php";
function check($ok, $what) { if (!$ok) { fwrite(STDERR, "FAILED: $what\n"); exit(1); } }

$html = '<img src="a.jpg" /><img src="b.jpg"><img src="c.jpg" alt="c"><img class="lazyload" src="d.jpg"><img loading="eager" src="e.jpg"><img src="f.jpg" decoding="sync" />';
$out = zFrontSpeed::images($html);
check(strpos($out, '<img src="a.jpg" />') !== false, "the first image is untouched");
check(strpos($out, '<img src="b.jpg">') !== false, "the second image is untouched");
check(strpos($out, '<img src="c.jpg" alt="c" loading="lazy" decoding="async">') !== false, "later images are lazy");
check(strpos($out, '<img class="lazyload" src="d.jpg">') !== false, "lazysizes images are left alone");
check(strpos($out, '<img loading="eager" src="e.jpg">') !== false, "an explicit loading is respected");
check(strpos($out, '<img src="f.jpg" decoding="sync" loading="lazy" />') !== false, "existing decoding is kept: " . $out);
echo "Front page images: first two eager, others lazy\n";
