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

{block name="zTop" append}
    <link rel="stylesheet" href="{zLibrary id="simple-datatables" file="assets/style.css"}">
{/block}

{block name="zContent" append}
    <div class="whiteBack rad-big pad-20 zFont-md">
        <div class="zdb-bar bottom-10">
            <select class="zSelect zdb-inline" id="zdbTablePick" title="{zThis z="Table"}">
                <option value="">{zThis z="Insert table…"}</option>
                {foreach from=$dbTables item=t}
                    <option value="{$t|escape:'html'}">{$t|escape:'html'}</option>
                {/foreach}
            </select>
            <select class="zSelect zdb-inline" id="zdbHistory" title="{zThis z="History"}">
                <option value="">{zThis z="History"}</option>
            </select>
            <span class="zdb-meta">{zThis z="Ctrl + Enter runs the query. Separate several statements with ;"}</span>
        </div>
        <textarea id="zdbSql" class="zTextarea zdb-sql zdb-mono" spellcheck="false" placeholder="SELECT * FROM zPages LIMIT 50;">{$presetSql|escape:'html'}</textarea>
        <div class="zdb-bar top-10">
            <button type="button" id="zdbRun" class="zButton primary">{zThis z="Run"}</button>
            <button type="button" id="zdbClear" class="zButton secondary">{zThis z="Clear"}</button>
            <span id="zdbStatus" class="zdb-meta"></span>
        </div>
    </div>
    <div id="zdbResults"></div>
{/block}

{block name="zBottom" append}
    {include file="developer/admin/_zdb.tpl"}
    <script>
    function zPageJS_runQueries() {
        var $sql = $("#zdbSql"), $out = $("#zdbResults"), $status = $("#zdbStatus"), $run = $("#zdbRun");
        var HISTORY_KEY = "zdbHistory";
        var t = {
            rows: "{zThis z="rows"}",
            shown: "{zThis z="first rows shown"}",
            affected: "{zThis z="rows affected"}",
            insertId: "{zThis z="last insert id"}",
            statement: "{zThis z="Statement"}",
            confirm: "{zThis z="This query changes or deletes data. Run it?"}",
            noRows: "{zThis z="No rows."}"
        };

        function history() {
            try { return JSON.parse(localStorage.getItem(HISTORY_KEY) || "[]"); } catch (e) { return []; }
        }
        function fillHistory() {
            var $h = $("#zdbHistory");
            $h.find("option:not(:first)").remove();
            history().forEach(function(q, i) {
                $h.append($("<option>").val(i).text(q.replace(/\s+/g, " ").substr(0, 90)));
            });
        }
        function remember(q) {
            var list = history().filter(function(x) { return x !== q; });
            list.unshift(q);
            localStorage.setItem(HISTORY_KEY, JSON.stringify(list.slice(0, 30)));
            fillHistory();
        }

        function render(response) {
            var html = "";
            (response.results || []).forEach(function(r) {
                html += '<div class="whiteBack rad-big pad-20 zFont-md top-20">';
                html += '<div class="zdb-meta bottom-10">' + t.statement + " " + r.statement + " · ";
                if (r.type === "rows") {
                    html += r.total + " " + t.rows + (r.truncated ? " (" + r.rows.length + " " + t.shown + ")" : "") + "</div>";
                    html += r.rows.length ? '<div class="zdb-scroll">' + zDB.grid(r.columns, r.rows, 300) + "</div>" : '<div class="zdb-meta">' + t.noRows + "</div>";
                } else {
                    html += r.affected + " " + t.affected + (r.insert_id ? " · " + t.insertId + ": " + r.insert_id : "") + "</div>";
                }
                html += "</div>";
            });
            if (response.error) {
                html += '<div class="whiteBack rad-big pad-20 zFont-md top-20"><div class="zAlert">' + t.statement + " " + response.error.statement + " · #" + response.error.code + "\n" + zDB.esc(response.error.message) + "</div></div>";
            }
            $out.html(html);
            $out.find("table.zTable").each(function() { zDB.dataTable(this, { perPage: 25 }); });
        }

        function run() {
            var q = $sql.val().trim();
            if (!q) { return; }
            if (/\b(drop|delete|truncate|update|alter|rename|replace|insert)\b/i.test(q)) {
                zModal.confirm(t.confirm, { title: "{zThis z="Run"}" }).then(function(yes) { if (yes) { execute(q); } });
                return;
            }
            execute(q);
        }

        function execute(q) {
            $run.prop("disabled", true);
            $status.text("…");
            zDB.post({ "do": "run", sql: q }).then(function(response) {
                remember(q);
                render(response);
                $status.text(response.time + " ms");
            }, function(message) {
                $status.text("");
                $out.html('<div class="whiteBack rad-big pad-20 zFont-md top-20"><div class="zAlert">' + zDB.esc(message) + "</div></div>");
            }).always(function() {
                $run.prop("disabled", false);
            });
        }

        $run.off("click").on("click", run);
        $("#zdbClear").off("click").on("click", function() { $sql.val("").focus(); $out.empty(); $status.text(""); });
        $sql.off("keydown").on("keydown", function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === "Enter") { e.preventDefault(); run(); }
            if (e.key === "Tab") {
                e.preventDefault();
                var s = this.selectionStart;
                this.value = this.value.substring(0, s) + "    " + this.value.substring(this.selectionEnd);
                this.selectionStart = this.selectionEnd = s + 4;
            }
        });
        $("#zdbTablePick").off("change").on("change", function() {
            if (this.value) {
                $sql.val("SELECT * FROM `" + this.value + "` LIMIT 100;").focus();
                this.value = "";
            }
        });
        $("#zdbHistory").off("change").on("change", function() {
            var list = history();
            if (this.value !== "" && list[this.value]) { $sql.val(list[this.value]).focus(); }
            this.value = "";
        });
        fillHistory();
        // a preset query (?sql=) is only filled in, never run automatically
    }
    </script>
{/block}
