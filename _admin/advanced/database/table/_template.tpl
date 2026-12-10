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

{extends file="_main.tpl"}

{block name="zPageTitle" append}{if $dbTable}: {$dbTable|escape:'html'}{/if}{/block}

{block name="zTop" append}
    <link rel="stylesheet" href="{$zContent->srcFull["scripts"]}/simple-datatables/style.css">
{/block}

{block name="zContent" append}
    <nav>
        <ol class="cleanList">
            <li><a href="{zPageUrl ID="13"}" class="inLine font-16">
                <i class="fas fa-caret-left"></i>
                {zPageName ID="13"}
            </a></li>
        </ol>
    </nav>

    {if !$dbTable}
        <div class="whiteBack rad-big pad-20 font-16"><div class="zdb-error">{zThis z="Table not found."}</div></div>
    {else}
        <div class="whiteBack rad-big pad-20 font-16">
            <div class="zdb-bar bottom-10">
                <input type="search" class="back-white pad-10 top-0 bottom-0 borderForm boldMin-1 rad-mid font-16 zdb-inline" id="zdbSearch" placeholder="{zThis z="Search..."}">
                <select class="zSelect pad-10 top-0 bottom-0 font-16 zdb-inline" id="zdbPer">
                    <option value="25">25</option>
                    <option value="50" selected>50</option>
                    <option value="100">100</option>
                    <option value="250">250</option>
                </select>
                <button type="button" id="zdbAdd" class="zButton primary">{zThis z="Add Row"}</button>
                <span id="zdbInfo" class="zdb-meta"></span>
                <span style="flex:1"></span>
                <button type="button" id="zdbPrev" class="zButton primary sweet">&lsaquo;</button>
                <span id="zdbPage" class="zdb-meta"></span>
                <button type="button" id="zdbNext" class="zButton primary sweet">&rsaquo;</button>
            </div>
            {if !$dbPrimaryKey}
                <div class="zdb-meta bottom-10">{zThis z="This table has no primary key: a row is matched by all of its values, and only the first match is changed."}</div>
            {/if}
            <div class="zdb-scroll" id="zdbGrid"></div>
        </div>
        <script type="application/json" id="zdbColumns">{$dbColumnsJson nofilter}</script>
    {/if}
{/block}

{block name="zBottom" append}
    {include file="{$zContent->src["admin"]}/advanced/_zdb.tpl"}
    <script>
    function zPageJS_dbTable() {
        var colsEl = document.getElementById("zdbColumns");
        if (!colsEl) { return; }
        var columns = JSON.parse(colsEl.textContent);
        var state = { page: 1, per: 50, sort: "", dir: "asc", q: "", rows: [], total: 0 };
        var t = {
            edit: "{zThis z="Edit"}", del: "{zThis z="Delete"}", save: "{zThis z="Save"}", close: "{zThis z="Close"}",
            editRow: "{zThis z="Edit Row"}", addRow: "{zThis z="Add Row"}", rows: "{zThis z="rows"}",
            confirmDelete: "{zThis z="Delete this row?"}", auto: "{zThis z="empty = automatic"}",
            readonly: "{zThis z="binary, not editable"}", noRows: "{zThis z="No rows."}"
        };

        function load() {
            $("#zdbInfo").text("…");
            zDB.post({ "do": "rows", page: state.page, per: state.per, sort: state.sort, dir: state.dir, q: state.q }).then(function(r) {
                if (!r.ok) { zDB.toast(r.error, true); return; }
                state.rows = r.rows;
                state.total = r.total;
                draw();
            }, function(message) { zDB.toast(message, true); });
        }

        function draw() {
            var pages = Math.max(1, Math.ceil(state.total / state.per));
            var html = '<table class="zTable zdb-cells"><thead><tr><th></th>';
            columns.forEach(function(c) {
                var arrow = state.sort === c.name ? (state.dir === "asc" ? " ▲" : " ▼") : "";
                html += '<th class="zdb-sortable" data-col="' + zDB.esc(c.name) + '" title="' + zDB.esc(c.type) + '">' + zDB.esc(c.name) + (c.key === "PRI" ? " 🔑" : "") + arrow + "</th>";
            });
            html += "</tr></thead><tbody>";
            state.rows.forEach(function(row, i) {
                html += '<tr><td class="zdb-actions"><button type="button" class="zButton primary sweet zdbEdit" data-i="' + i + '">' + t.edit + '</button><button type="button" class="zButton primary sweet zdb-danger zdbDel" data-i="' + i + '">' + t.del + "</button></td>";
                columns.forEach(function(c) {
                    var v = row[c.name];
                    html += '<td title="' + (v === null ? "NULL" : zDB.esc(String(v).substr(0, 500))) + '">' + zDB.cell(v, 120) + "</td>";
                });
                html += "</tr>";
            });
            $("#zdbGrid").html(html + "</tbody></table>");
            if (state.rows.length) {
                // the framework table look; paging, search and sorting stay on the server (bar above)
                zDB.dataTable($("#zdbGrid table")[0], { paging: false, searchable: false, sortable: false, perPage: state.per });
            } else {
                $("#zdbGrid").append('<div class="zdb-meta top-10">' + t.noRows + "</div>");
            }
            $("#zdbInfo").text(state.total + " " + t.rows);
            $("#zdbPage").text(state.page + " / " + pages);
            $("#zdbPrev").prop("disabled", state.page <= 1);
            $("#zdbNext").prop("disabled", state.page >= pages);
        }

        // edit / add dialog; row = null means a new row
        function dialog(row) {
            var html = '<div class="zdb-dialog"><div class="zdb-dialog-box"><h3 class="top-0">' + (row ? t.editRow : t.addRow) + "</h3><form>";
            columns.forEach(function(c, i) {
                var v = row ? row[c.name] : (c["default"] !== null ? c["default"] : "");
                var isNull = row ? v === null : false;
                var id = "zdbF" + i;
                html += '<div class="zdb-field"><label for="' + id + '">' + zDB.esc(c.name) + " <small>" + zDB.esc(c.type)
                    + (c.auto && !row ? " · " + t.auto : "") + (c.binary ? " · " + t.readonly : "") + "</small></label>";
                if (c.binary) {
                    html += '<input type="text" id="' + id + '" value="' + zDB.esc(v === null ? "NULL" : v) + '" disabled>';
                } else if (c.long) {
                    html += '<textarea id="' + id + '" name="' + i + '" class="zdb-mono">' + zDB.esc(v === null ? "" : v) + "</textarea>";
                } else {
                    html += '<input type="text" id="' + id + '" name="' + i + '" value="' + zDB.esc(v === null ? "" : v) + '">';
                }
                if (c.nullable && !c.binary) {
                    html += '<label class="zdb-meta" style="font-weight:400;justify-content:flex-start"><input type="checkbox" data-null="' + i + '"' + (isNull ? " checked" : "") + "> NULL</label>";
                }
                html += "</div>";
            });
            html += '<div class="zdb-bar" style="justify-content:flex-end"><button type="button" class="zButton primary sweet zdbClose">' + t.close + '</button><button type="submit" class="zButton primary">' + t.save + "</button></div></form></div></div>";

            var $d = $(html).appendTo("body");
            $d.find("[data-null]").each(function() {
                var $f = $d.find('[name="' + $(this).attr("data-null") + '"]');
                $f.prop("disabled", this.checked);
                $(this).on("change", function() { $f.prop("disabled", this.checked); });
            });
            $d.on("click", function(e) { if (e.target === this) { $d.remove(); } });
            $d.find(".zdbClose").on("click", function() { $d.remove(); });
            $d.find("form").on("submit", function(e) {
                e.preventDefault();
                var payload = { "do": row ? "update" : "insert" };
                columns.forEach(function(c, i) {
                    if (c.binary) { return; }
                    var isNull = $d.find('[data-null="' + i + '"]').prop("checked");
                    payload["values[" + c.name + "][v]"] = isNull ? "" : $d.find('[name="' + i + '"]').val();
                    if (isNull) { payload["values[" + c.name + "][null]"] = "1"; }
                });
                if (row) { addOriginal(payload, row); }
                zDB.post(payload).then(function(r) {
                    if (r.ok) { zDB.toast(r.message); $d.remove(); load(); } else { zDB.toast(r.error, true); }
                }, function(message) { zDB.toast(message, true); });
            });
            $d.find("input:not([disabled]),textarea").first().focus();
        }

        // the original values identify the row (primary key, or every column)
        function addOriginal(payload, row) {
            columns.forEach(function(c) {
                var v = row[c.name];
                if (v === null) { payload["originalNull[" + c.name + "]"] = "1"; } else { payload["original[" + c.name + "]"] = v; }
            });
        }

        $("#zdbGrid").off("click").on("click", ".zdb-sortable", function() {
            var col = $(this).attr("data-col");
            state.dir = state.sort === col && state.dir === "asc" ? "desc" : "asc";
            state.sort = col;
            state.page = 1;
            load();
        }).on("click", ".zdbEdit", function() {
            dialog(state.rows[$(this).attr("data-i")]);
        }).on("click", ".zdbDel", function() {
            var row = state.rows[$(this).attr("data-i")];
            if (!confirm(t.confirmDelete)) { return; }
            var payload = { "do": "delete" };
            addOriginal(payload, row);
            zDB.post(payload).then(function(r) {
                if (r.ok) { zDB.toast(r.message); load(); } else { zDB.toast(r.error, true); }
            }, function(message) { zDB.toast(message, true); });
        });
        $("#zdbAdd").off("click").on("click", function() { dialog(null); });
        $("#zdbPrev").off("click").on("click", function() { if (state.page > 1) { state.page--; load(); } });
        $("#zdbNext").off("click").on("click", function() { state.page++; load(); });
        $("#zdbPer").off("change").on("change", function() { state.per = parseInt(this.value, 10); state.page = 1; load(); });
        var timer;
        $("#zdbSearch").off("input").on("input", function() {
            var value = this.value;
            clearTimeout(timer);
            timer = setTimeout(function() { state.q = value; state.page = 1; load(); }, 300);
        });
        load();
    }
    </script>
{/block}
