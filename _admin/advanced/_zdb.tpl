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

{* shared styles + helpers for advanced/database, advanced/database/table and advanced/run-queries *}
<style>
.zdb-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
.zdb-sql { width: 100%; min-height: 180px; font-size: 14px; line-height: 1.5; padding: 12px; box-sizing: border-box; resize: vertical; outline: none; }
.zdb-scroll { overflow-x: auto; }
.zdb-cells td { max-width: 420px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; vertical-align: top; }
.zdb-cells th { white-space: nowrap; }
.zdb-cells th.zdb-sortable { cursor: pointer; }
.zdb-grid { border-collapse: collapse; width: 100%; font-size: 13px; }
.zdb-grid th, .zdb-grid td { border-bottom: 1px solid #eef0f4; padding: 6px 10px; text-align: left; vertical-align: top; white-space: nowrap; max-width: 420px; overflow: hidden; text-overflow: ellipsis; }
.zdb-grid th { position: sticky; top: 0; background: #f6f8fb; z-index: 1; font-weight: 700; }
.zdb-grid th.zdb-sortable { cursor: pointer; }
.zdb-grid tbody tr:hover { background: #f9fbff; }
.zdb-null { color: #9aa3b2; font-style: italic; }
.zdb-actions { white-space: nowrap; width: 1%; }
.zdb-actions button { margin-right: 4px; }
.zdb-btn { border: 1px solid #d7dce5; background: #fff; border-radius: 6px; padding: 5px 10px; cursor: pointer; font-size: 13px; }
.zdb-btn:hover { background: #f2f5fa; }
.zdb-btn.primary { background: #435ebe; border-color: #435ebe; color: #fff; }
.zdb-btn.danger { color: #c0392b; border-color: #f0c4be; }
.zdb-btn:disabled { opacity: .5; cursor: default; }
.zdb-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
.zdb-inline { width: auto !important; min-width: 220px; display: inline-block; }
.zdb-bar .zButton, .zdb-actions .zButton { margin: 0; }
.zdb-danger { color: #c0392b !important; }
.zdb-meta { color: #6b7385; font-size: 13px; }
.zdb-error { background: #fdecea; color: #8a1f11; border-radius: 6px; padding: 10px 12px; white-space: pre-wrap; }
.zdb-dialog { position: fixed; inset: 0; background: rgba(20, 24, 33, .45); display: flex; align-items: flex-start; justify-content: center; z-index: 9999; overflow: auto; padding: 40px 12px; }
.zdb-dialog-box { background: #fff; border-radius: 10px; width: 100%; max-width: 720px; padding: 20px; box-shadow: 0 10px 40px rgba(0,0,0,.2); }
.zdb-field { margin-bottom: 14px; }
.zdb-field label { display: flex; justify-content: space-between; gap: 8px; font-weight: 700; font-size: 13px; margin-bottom: 4px; }
.zdb-field label small { font-weight: 400; color: #6b7385; }
.zdb-field input[type=text], .zdb-field textarea { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid var(--zdb-border, #dce7f1); border-radius: 8px; font-size: 15px; background: #fff; }
.zdb-field textarea { min-height: 120px; }
</style>
<script>
window.zDB = {
    xsrf: function() {
        var m = document.cookie.match("(^|; )_z_xsrf=([^;]*)");
        return m ? decodeURIComponent(m[2]) : "";
    },
    esc: function(value) {
        return String(value).replace(/[&<>"']/g, function(c) {
            return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
        });
    },
    cell: function(value, max) {
        if (value === null || value === undefined) {
            return '<span class="zdb-null">NULL</span>';
        }
        var text = String(value);
        if (max && text.length > max) {
            text = text.substr(0, max) + "…";
        }
        return zDB.esc(text);
    },
    // POST to the current page (its starter answers with JSON)
    post: function(data) {
        data.xsrf = zDB.xsrf();
        return $.ajax({ type: "POST", url: window.location.href, data: data, dataType: "json" })
            .then(null, function(xhr) {
                var message = (xhr.responseJSON && xhr.responseJSON.error) || (xhr.status + " " + xhr.statusText);
                return $.Deferred().reject(message);
            });
    },
    // the same table component as the other list pages (simple-datatables, see _holders/footer.tpl)
    dataTable: function(table, options) {
        if (!table || !window.simpleDatatables) {
            return null;
        }
        var dt = new simpleDatatables.DataTable(table, $.extend({ perPage: 25 }, options || {}));
        var $t = $(table);
        if ($t.width() > $("#zContent").width()) {
            $t.css({ display: "block", "overflow-x": "auto" });
        }
        return dt;
    },
    toast: function(text, isError) {
        if (typeof Toastify === "function") {
            Toastify({ text: text, duration: 3500, backgroundColor: isError ? "#f3616d" : undefined }).showToast();
        } else {
            alert(text);
        }
    },
    // rows: array of arrays (run queries) or array of objects (table page)
    grid: function(columns, rows, max) {
        var html = '<table class="zTable zdb-cells"><thead><tr>';
        columns.forEach(function(c) { html += "<th>" + zDB.esc(c) + "</th>"; });
        html += "</tr></thead><tbody>";
        rows.forEach(function(row) {
            html += "<tr>";
            columns.forEach(function(c, i) {
                var value = Array.isArray(row) ? row[i] : row[c];
                html += '<td title="' + (value === null ? "NULL" : zDB.esc(String(value).substr(0, 500))) + '">' + zDB.cell(value, max) + "</td>";
            });
            html += "</tr>";
        });
        return html + "</tbody></table>";
    }
};
</script>
