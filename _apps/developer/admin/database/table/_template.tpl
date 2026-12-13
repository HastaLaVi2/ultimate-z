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
    <link rel="stylesheet" href="{zLibrary id="simple-datatables" file="assets/style.css"}">
{/block}

{block name="zContent" append}
    <nav>
        <ol class="cleanList">
            <li><a href="{zPageUrl ID="13"}" class="inLine zFont-md">
                <i class="fas fa-caret-left"></i>
                {zPageName ID="13"}
            </a></li>
        </ol>
    </nav>

    {if !$dbTable}
        <div class="whiteBack rad-big pad-20 zFont-md"><div class="zAlert">{zThis z="Table not found."}</div></div>
    {else}
        <div class="whiteBack rad-big pad-20 zFont-md">
            {* same layout as the other list pages: title, add button, then a zTable *}
            <div class="z-list-head">
                <a href="#" id="zdbAdd" class="zButton index-3 primary"><i class="fas fa-plus" aria-hidden="true"></i>{zThis z="New"}</a>
                <h4 class="zFont-lg text4 boldText index-3">{$dbTable|escape:'html'} · <span id="zdbInfo"></span></h4>
            </div>
            <div class="top-20"></div>
            {if !$dbPrimaryKey}
                <div class="zdb-meta bottom-10">{zThis z="This table has no primary key: a row is matched by all of its values, and only the first match is changed."}</div>
            {/if}
            <div class="zdb-scroll" id="zdbGrid"></div>
        </div>
        <script type="application/json" id="zdbColumns">{$dbColumnsJson nofilter}</script>
    {/if}
{/block}

{block name="zBottom" append}
    {include file="developer/admin/_zdb.tpl"}
    <script>
    function zPageJS_dbTable() {
        var colsEl = document.getElementById("zdbColumns");
        if (!colsEl) { return; }
        var columns = JSON.parse(colsEl.textContent);
        var state = { rows: [] };
        var t = {
            edit: "{zThis z="Edit"}", del: "{zThis z="Delete"}", save: "{zThis z="Save"}", close: "{zThis z="Close"}",
            editRow: "{zThis z="Edit Row"}", addRow: "{zThis z="Add Row"}", rows: "{zThis z="rows"}",
            confirmDelete: "{zThis z="Delete this row?"}", auto: "{zThis z="empty = automatic"}",
            readonly: "{zThis z="binary, not editable"}", noRows: "{zThis z="No rows."}"
        };

        // zTable look; each page, search and sort is asked from the server (only that page is loaded)
        var headers = columns.map(function(c) {
            return { label: c.name + (c.key === "PRI" ? " 🔑" : ""), key: c.binary ? null : c.name, title: c.type, filterType: /int|decimal|float|double|real|numeric/i.test(c.type) ? "number" : /date|timestamp/i.test(c.type) ? "date" : "text" };
        }).concat([{ label: t.edit, key: null }, { label: t.del, key: null }]);

        var grid = zDB.serverTable("#zdbGrid", headers, function(p) {
            return zDB.post({ "do": "rows", page: p.page, per: p.per, sort: p.sort, dir: p.dir, q: p.q, filters: JSON.stringify(p.filters || []) }).then(function(r) {
                if (!r.ok) { zDB.toast(r.error, true); return { rows: [], total: 0 }; }
                state.rows = r.rows;
                $("#zdbInfo").text(r.total + " " + t.rows);
                return {
                    total: r.total,
                    rows: r.rows.map(function(row, i) {
                        var html = "<tr>";
                        columns.forEach(function(c) {
                            var v = row[c.name];
                            html += '<td title="' + (v === null ? "NULL" : zDB.esc(String(v).substr(0, 500))) + '">' + zDB.cell(v, 120) + "</td>";
                        });
                        html += '<td class="zdb-actions"><button type="button" class="zButton small secondary zdbEdit" data-i="' + i + '">' + t.edit + "</button></td>";
                        html += '<td class="zdb-actions"><button type="button" class="zButton small danger zdbDel" data-i="' + i + '">' + t.del + "</button></td>";
                        return html + "</tr>";
                    })
                };
            }, function(message) { zDB.toast(message, true); return { rows: [], total: 0 }; });
        }, 10);
        function load() { return grid.refresh(); }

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
                    html += '<input type="text" class="zInput" id="' + id + '" value="' + zDB.esc(v === null ? "NULL" : v) + '" disabled>';
                } else if (c.long) {
                    html += '<textarea id="' + id + '" name="' + i + '" class="zTextarea zdb-mono">' + zDB.esc(v === null ? "" : v) + "</textarea>";
                } else {
                    html += '<input type="text" class="zInput" id="' + id + '" name="' + i + '" value="' + zDB.esc(v === null ? "" : v) + '">';
                }
                if (c.nullable && !c.binary) {
                    html += '<label class="zdb-meta" style="font-weight:400;justify-content:flex-start"><input type="checkbox" data-null="' + i + '"' + (isNull ? " checked" : "") + "> NULL</label>";
                }
                html += "</div>";
            });
            html += '<div class="zdb-bar" style="justify-content:flex-end"><button type="button" class="zButton secondary zdbClose">' + t.close + '</button><button type="submit" class="zButton primary">' + t.save + "</button></div></form></div></div>";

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

        $("#zdbGrid").off("click.zdbRow").on("click.zdbRow", ".zdbEdit", function() {
            dialog(state.rows[$(this).attr("data-i")]);
        }).on("click.zdbRow", ".zdbDel", function() {
            var row = state.rows[$(this).attr("data-i")];
            if (!confirm(t.confirmDelete)) { return; }
            var payload = { "do": "delete" };
            addOriginal(payload, row);
            zDB.post(payload).then(function(r) {
                if (r.ok) { zDB.toast(r.message); load(); } else { zDB.toast(r.error, true); }
            }, function(message) { zDB.toast(message, true); });
        });
        $("#zdbAdd").off("click").on("click", function(e) { e.preventDefault(); dialog(null); });
    }
    </script>
{/block}
