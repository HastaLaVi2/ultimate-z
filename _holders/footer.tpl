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

{if !$zAdmin}
    <script>
    $(window).on("load", function () {
        // do we have extra javascript function to be run on the new page?
        // let's run it if we do, but we need to check if we have a function on the page at all.
        var zPageJSS = [];

        for (var x in window) {
            if (typeof window[x] === "function" && x.indexOf("zPageJS") === 0) {
                zPageJSS.push(x);
            }
        }
        zPageJSS.forEach(function(item) {
            window[item]();
        });
    });
    </script>
{/if}

{if $zAdmin}
    <!-- toastify -->
    <script src="{zLibrary id="toastify" file="assets/toastify.js"}"></script>

    {if !empty($zNotificationsEnabled)}
    <script>
        window.zNotificationConfig = { url: '{$zContent->srcFull['_main']}_admin/notifications/', token: '{$zNotificationsToken}' };
        if (window.zNotifications) { zNotifications.install(); }
    </script>
    {/if}

    <!-- simple-datatables -->
    <script>
    var entriesPerPage = {$zThis->value("entries per page")|json_encode|raw};
    var searchOn = {$zThis->value("Search...")|json_encode|raw};
    var searchTable = {$zThis->value("Search...")|json_encode|raw};
    var showingOf = {$zThis->value("Showing [start] to [end] of [rows] entries")|json_encode|raw};
    showingOf = showingOf.replaceAll("[", "{literal}{{/literal}").replaceAll("]", "{literal}}{/literal}");
    var noRowFound = {$zThis->value("No entries found")|json_encode|raw};
    $("input[type=checkbox]").change(function() {
        var clas = $(this).attr("class");
        var clas = clas ? clas.split(" ")[1] : null;
        var checked = $(this).prop("checked");
        $("."+clas).prop("checked", checked);
    });
    </script>
    <script src="{zLibrary id="simple-datatables" file="assets/simple-datatables.js"}"></script>
    <script>
    function zTable() {
        // create simple datatables
        window.zTables = [];
        var tables = document.querySelectorAll(".zTable");

        tables.forEach((item, i) => {
            var jItem = $(item);
            var columns = jItem.attr("no_sort") ? { select: jItem.attr("no_sort").split("-"), sortable: false} : {};
            var filterSchema = window.ZTableFilters ? ZTableFilters.describe(item, i) : null;
            var columnSchema = window.ZTableColumns ? ZTableColumns.describe(item) : null;
            var dataTable = new simpleDatatables.DataTable(item, {
                perPage: jItem.attr("per_page") ? parseInt(jItem.attr("per_page")) : 10,
                columns: [columns]
            });

            dataTable.on("datatable.page", function(page) {
                jItem.find("a").click(magicLinks);
            });

            dataTable.on("datatable.sort", function(column, direction) {
                jItem.find("a").click(magicLinks);
            });
            
            jItem.find("a").click(magicLinks);
            window.zTables.push(dataTable);
            if (filterSchema) { ZTableFilters.attach(dataTable, filterSchema); }
            if (columnSchema) { ZTableColumns.attach(dataTable, columnSchema); }

            if (jItem.width() > $("#zContent").width()) {
                jItem.css({
                    display: "block",
                    "overflow-x": "auto",
                    "white-space": "nowrap"
                });
            }
        });
    }
    </script>
    <script>
    $(window).on("load", function () {
        zTable();
        zDetect();
        // do we have extra javascript function to be run on the new page?
        // let's run it if we do, but we need to check if we have a function on the page at all.
        var zPageJSS = [];

        for (var x in window) {
            if (typeof window[x] === "function" && x.indexOf("zPageJS") === 0) {
                zPageJSS.push(x);
            }
        }
        zPageJSS.forEach(function(item) {
            window[item]();
        });
        $(document).click(function(e) {
            if (!$(e.target).closest(".zTog-userMenu").length) {
                $(".zShow-userMenu").addClass("displayNone");
            }
        });
    });
    </script>
{/if}
