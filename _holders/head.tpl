{**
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
 *}

<meta charset="utf-8">
<meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1, shrink-to-fit=no">
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
{if $zPage->meta && $zPage->meta !== ""}
    <meta name="description" content="{$zPage->meta}" />
{/if}

<!-- canonical + language versions (set in __start.php for front pages only) -->
{if isset($zCanonical) && $zCanonical}
    <link rel="canonical" href="{$zCanonical}" />
    {foreach from=$zAlternates key=code item=href}
        <link rel="alternate" hreflang="{$code}" href="{$href}" />
    {/foreach}
{/if}
{* account/login/payment pages (ids below 1000) should not appear in search results *}
{if !$zAdmin && isset($zPage) && $zPage->id < 1000}
    <meta name="robots" content="noindex, follow" />
{/if}

<!-- font libraries -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
{if $zAdmin}
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;400;800&display=swap" rel="stylesheet">
{/if}

{* the JS/CSS libraries are applications of type "library" (_apps/<id>, App Store > Libraries) *}
<!-- jquery -->
{zLibrary id="jquery"}

{* font-awesome: its CSS is added after this comment when the page is ready, so it does not block the first paint *}
<!-- font-awesome -->
<script type="text/javascript">
(function() {
    var urls = [
        "{zLibrary id="fontawesome" file="assets/css/all.min.css"}",
        "{zLibrary id="fontawesome" file="assets/css/v5-font-face.min.css"}"
    ].filter(Boolean);
    $(function() {
        $("head").contents().filter(function() {
            return this.nodeType == 8;
        }).each(function(i, e) {
            if ($.trim(e.nodeValue) == "font-awesome") {
                urls.forEach(function(item) {
                    $("<link>", {
                        rel: "stylesheet",
                        href: item
                    }).insertAfter(e);
                });
                return false; // stop immediately - remove if f.ex. url is an array of css
            }
        });
    });
})();
</script>

<!-- datepicker -->
{zLibrary id="vanillajs-datepicker"}

<!-- the ultimate z -->
{* zStyle build: only the classes this area uses (_classes/zStyle.php). without a build, the full z.css *}
{assign var="zStyleFile" value="{$zContent->src["scripts"]}/ultimate-z/build/z.{if $zAdmin}admin{else}front{/if}"}
{if file_exists("{$zStyleFile}.css") && file_exists("{$zStyleFile}.js")}
    <link rel="stylesheet" type="text/css" href="{$zContent->srcFull.scripts}/ultimate-z/build/z.{if $zAdmin}admin{else}front{/if}.css?v={filemtime("{$zStyleFile}.css")}" />
    <script src="{$zContent->srcFull.scripts}/ultimate-z/build/z.{if $zAdmin}admin{else}front{/if}.js?v={filemtime("{$zStyleFile}.js")}"></script>
{else}
    <link rel="stylesheet" type="text/css" href="{$zContent->srcFull.scripts}/ultimate-z/z.min.css?v={$zTableFilterVersion}" />
{/if}
{* not deferred: zEarly() at the end of <body> runs zDetect/zMob before the first paint (prevents layout shift) *}
<script src="{$zContent->srcFull.scripts}/ultimate-z/z.min.js?v={filemtime("{$zContent->src["scripts"]}/ultimate-z/z.min.js")}"></script>

<!-- owl.carousel: a theme can bring its own copy of each file in its assets folder -->
{foreach ["owl.carousel.css", "owl.theme.default.css"] as $owlFile}
    {if file_exists("{$tempDirectory}assets/{$owlFile}")}
        <link rel="stylesheet" href="{$zContent->srcFull["_main"]}{$tempDirectory}assets/{$owlFile}" />
    {else}
        <link rel="stylesheet" href="{zLibrary id="owl-carousel" file="assets/`$owlFile`"}" />
    {/if}
{/foreach}
{if file_exists("{$tempDirectory}assets/owl.carousel.min.js")}
    <script defer src="{$zContent->srcFull["_main"]}{$tempDirectory}assets/owl.carousel.min.js"></script>
{else}
    <script defer src="{zLibrary id="owl-carousel" file="assets/owl.carousel.min.js"}"></script>
{/if}

{if isset($zAdmin) && $zAdmin && isset($zPage) && $zPage}
    {if $zPage->id == 2 || $zPage->id == 3}
        <meta name="theme-color" content="#ffffff">
    {else}
        <meta name="theme-color" content="#f2f7ff">
    {/if}
    {include file="../_holders/favicon.tpl"}
{else}
    {include file="_holders/favicon.tpl"}
{/if}

<!-- lazysizes -->
{zLibrary id="lazysizes" defer=true}

<!-- single-page application functions -->
{if $zAdmin}<link data-z-admin-nav rel="stylesheet" href="{$zContent->srcFull.scripts}/admin-navigation.css?v={$zNavVersion}"><script>
        window.zAdmin = true
</script>{/if}
<script defer src="{$zContent->srcFull.scripts}/spa_v1.js?v={$zSpaVersion}"></script>

{if $zAdmin}
    <!-- calentim: date and date range pickers (orders, product dates); needs jquery and moment, loaded before the page scripts -->
    {zLibrary id="calentim"}

    <!-- dragula -->
    {zLibrary id="dragula" defer=true}

    <!-- toastify (its script is in footer.tpl) -->
    <link rel="stylesheet" href="{zLibrary id="toastify" file="assets/toastify.css"}">

    <!-- common ajax requests -->
    <script>
        function ajax_request(type, url, send_data, callback) {
            $.ajax({
                type: type,
                url: url,
                data: send_data,
                success: function(response) {
                    console.log(response);
                    var data = JSON.parse(response);

                    if (data["type"] == "error") {
                        var errorColor = "#f3616d";
                    }

                    if (callback && typeof callback === "function") {
                        callback(data);
                    }

                    Toastify({
                        text: data["message"],
                        duration: 3000,
                        notificationType: data["type"],
                        backgroundColor: errorColor
                    }).showToast();
                }
            });
        }
    </script>
{/if}

<!-- number_format -->
<script>
    function number_format(number) {
        var decimals = {$z->eCommerce_currency_decimals};
        var dec_point = "{$z->eCommerce_currency_decimal_point}";
        var thousands_sep = "{$z->eCommerce_currency_thousands_separator}";
        number = number * 1; //makes sure `number` is numeric value
        var str = number.toFixed(decimals ? decimals : 0).toString().split('.');
        var parts = [];
        for (var i = str[0].length; i > 0; i -= 3) {
            parts.unshift(str[0].substring(Math.max(0, i - 3), i));
        }
        str[0] = parts.join(thousands_sep ? thousands_sep : ',');
        return str.join(dec_point ? dec_point : '.');
    }

    function update_url_param(url, param, paramVal) {
        var TheAnchor = null;
        var newAdditionalURL = "";
        var tempArray = url.split("?");
        var baseURL = tempArray[0];
        var additionalURL = tempArray[1];
        var temp = "";

        if (additionalURL) {
            var tmpAnchor = additionalURL.split("#");
            var TheParams = tmpAnchor[0];
            TheAnchor = tmpAnchor[1];
            if (TheAnchor)
                additionalURL = TheParams;

            tempArray = additionalURL.split("&");

            for (var i = 0; i < tempArray.length; i++) {
                if (tempArray[i].split('=')[0] != param) {
                    newAdditionalURL += temp + tempArray[i];
                    temp = "&";
                }
            }
        } else {
            var tmpAnchor = baseURL.split("#");
            var TheParams = tmpAnchor[0];
            TheAnchor = tmpAnchor[1];

            if (TheParams)
                baseURL = TheParams;
        }

        if (TheAnchor)
            paramVal += "#" + TheAnchor;

        var rows_txt = temp + "" + param + "=" + paramVal;
        return (baseURL.endsWith("/") ? baseURL.slice(0, -1) : baseURL) + "/?" + newAdditionalURL + rows_txt;
    }
</script>
{foreach $zAppAssets.css as $asset}<link data-z-app-asset rel="stylesheet" href="{$zContent->srcFull['_main']}{$asset|escape}">{/foreach}
{foreach $zAppAssets.js as $asset}<script data-z-app-asset defer src="{$zContent->srcFull['_main']}{$asset|escape}"></script>{/foreach}

{if $zAdmin}
<link rel="stylesheet" href="{$zContent->srcFull.scripts}/z-table-filters.css?v={$zTableFilterVersion}">
<script src="{$zContent->srcFull.scripts}/z-modal.js?v={$zTableFilterVersion}"></script>
<script src="{$zContent->srcFull.scripts}/z-table-filters.js?v={$zTableFilterVersion}"></script>
<script src="{$zContent->srcFull.scripts}/z-table-columns.js?v={$zTableFilterVersion}"></script>
<script>
window.zTableUser = {$zUser->id|default:0|json_encode|raw};
window.zDateFormat = {$z->date_js|upper|json_encode|raw};
window.zTableColumnText = { 'Columns': {$zThis->value("Columns")|json_encode|raw}, 'Default columns': {$zThis->value("Default columns")|json_encode|raw} };
</script>
<script>
window.zTableFilterText = {
    'Filters': {$zThis->value("Filters")|json_encode|raw}, 'Field': {$zThis->value("Field")|json_encode|raw}, 'Condition': {$zThis->value("Condition")|json_encode|raw},
    'Value': {$zThis->value("Value")|json_encode|raw}, 'Add filter': {$zThis->value("Add filter")|json_encode|raw}, 'Clear filters': {$zThis->value("Clear filters")|json_encode|raw},
    'Apply filter': {$zThis->value("Apply filter")|json_encode|raw}, 'Close': {$zThis->value("Close")|json_encode|raw},
    'Remove filter': {$zThis->value("Remove filter")|json_encode|raw}, 'Choose a value': {$zThis->value("Choose a value")|json_encode|raw},
    'Yes': {$zThis->value("Yes")|json_encode|raw}, 'No': {$zThis->value("No")|json_encode|raw},
    'eq': {$zThis->value("equals")|json_encode|raw}, 'ne': {$zThis->value("does not equal")|json_encode|raw}, 'contains': {$zThis->value("contains")|json_encode|raw},
    'starts': {$zThis->value("starts with")|json_encode|raw}, 'gt': {$zThis->value("greater than / after")|json_encode|raw}, 'gte': {$zThis->value("at least / on or after")|json_encode|raw},
    'lt': {$zThis->value("less than / before")|json_encode|raw}, 'lte': {$zThis->value("at most / on or before")|json_encode|raw},
    'empty': {$zThis->value("is empty")|json_encode|raw}, 'notempty': {$zThis->value("is not empty")|json_encode|raw}
};
</script>
{/if}
