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
.zdb-sql { min-height: 180px; line-height: 1.5; }
.zdb-scroll { overflow-x: auto; }
/* the database table: only the cells scroll sideways; search, page size, info and pagination stay in place */
#zdbGrid .datatable-wrapper .datatable-container { margin-left: 0; width: 100%; overflow-x: auto; }
.zdb-plain .dataTable-top, .zdb-plain .dataTable-bottom { display: none; }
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
.zdb-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
.zdb-inline { width: auto !important; min-width: 220px; display: inline-block; }
.zdb-meta { color: #6b7385; font-size: 13px; }
.zdb-dialog { position: fixed; inset: 0; background: rgba(20, 24, 33, .45); display: flex; align-items: flex-start; justify-content: center; z-index: 9999; overflow: auto; padding: 40px 12px; }
.zdb-dialog-box { background: #fff; border-radius: 10px; width: 100%; max-width: 720px; padding: 20px; box-shadow: 0 10px 40px rgba(0,0,0,.2); }
.zdb-field { margin-bottom: 14px; }
.zdb-field label { display: flex; justify-content: space-between; gap: 8px; font-weight: 700; font-size: 13px; margin-bottom: 4px; }
.zdb-field label small { font-weight: 400; color: #6b7385; }
.zdb-field textarea { min-height: 120px; }
</style>
<script>{literal}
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
    // zTable look (simple-datatables markup and labels from _holders/footer.tpl), but every page,
    // search and sort comes from the server: only the rows of the current page are loaded.
    //   headers: [{ label, key (null = not sortable), title }]
    //   load({ page, per, q, sort, dir }) -> promise of { rows: [ "<tr>…</tr>", … ], total }
    serverTable: function(container, headers, load, perPage) {
        var st = { page: 1, per: perPage || 10, q: "", sort: "", dir: "asc", total: 0 };
        var labels = {
            perPage: window.entriesPerPage || "entries per page",
            search: window.searchOn || "Search...",
            info: window.showingOf || "Showing {start} to {end} of {rows} entries",
            none: window.noRowFound || "No entries found"
        };
        var $c = $(container);
        var options = [5, 10, 15, 20, 25, 50, 100].map(function(n) {
            return "<option value='" + n + "'" + (n === st.per ? " selected" : "") + ">" + n + "</option>";
        }).join("");
        var head = headers.map(function(h, i) {
            var title = h.title ? " title='" + zDB.esc(h.title) + "'" : "";
            return h.key
                ? "<th data-sortable='true' data-i='" + i + "'" + title + "><a href='#' class='datatable-sorter'>" + zDB.esc(h.label) + "</a></th>"
                : "<th" + title + ">" + zDB.esc(h.label) + "</th>";
        }).join("");

        $c.html("<div class='datatable-wrapper no-footer sortable searchable fixed-columns'>"
            + "<div class='datatable-top'><div class='datatable-dropdown'><label><select class='datatable-selector'>" + options + "</select> " + zDB.esc(labels.perPage) + "</label></div>"
            + "<div class='datatable-search'><input class='datatable-input' placeholder='" + zDB.esc(labels.search) + "' type='search'></div></div>"
            + "<div class='datatable-container'><table class='datatable-table zdb-cells'><thead><tr>" + head + "</tr></thead><tbody></tbody></table></div>"
            + "<div class='datatable-bottom'><div class='datatable-info'></div><nav class='datatable-pagination'><ul class='datatable-pagination-list'></ul></nav></div>"
            + "</div>");

        function pager(pages) {
            if (pages <= 1) { return ""; }
            var item = function(page, text, cls) {
                return "<li class='datatable-pagination-list-item" + (cls ? " " + cls : "") + "'><a data-page='" + page + "' class='datatable-pagination-list-item-link'>" + text + "</a></li>";
            };
            var html = st.page > 1 ? item(st.page - 1, "‹") : "";
            var last = 0;
            for (var p = 1; p <= pages; p++) {
                // first, last and two pages around the current one, like zTable
                if (p === 1 || p === pages || Math.abs(p - st.page) <= 2) {
                    if (last && p - last > 1) { html += "<li class='datatable-pagination-list-item datatable-ellipsis datatable-disabled'><a>…</a></li>"; }
                    html += item(p, p, p === st.page ? "datatable-active" : "");
                    last = p;
                }
            }
            return html + (st.page < pages ? item(st.page + 1, "›") : "");
        }

        function refresh() {
            $c.find(".datatable-wrapper").addClass("datatable-loading");
            return load({ page: st.page, per: st.per, q: st.q, sort: st.sort, dir: st.dir, filters: st.filters || [] }).then(function(r) {
                st.total = r.total;
                var pages = Math.max(1, Math.ceil(r.total / st.per));
                if (st.page > pages) { st.page = pages; return refresh(); }
                $c.find("tbody").html(r.rows.length ? r.rows.join("")
                    : "<tr><td class='datatable-empty' colspan='" + headers.length + "'>" + zDB.esc(labels.none) + "</td></tr>");
                var start = r.total ? (st.page - 1) * st.per + 1 : 0;
                $c.find(".datatable-info").text(r.total ? labels.info.replace("{start}", start).replace("{end}", start + r.rows.length - 1)
                    .replace("{rows}", r.total).replace("{page}", st.page).replace("{pages}", pages) : "");
                $c.find(".datatable-pagination-list").html(pager(pages));
            }).always(function() {
                $c.find(".datatable-wrapper").removeClass("datatable-loading");
            });
        }

        var timer;
        $c.off(".zdbst")
            .on("change.zdbst", ".datatable-selector", function() { st.per = parseInt(this.value, 10); st.page = 1; refresh(); })
            .on("input.zdbst", ".datatable-input", function() {
                var value = this.value;
                clearTimeout(timer);
                timer = setTimeout(function() { st.q = value; st.page = 1; refresh(); }, 300);
            })
            .on("click.zdbst", "a[data-page]", function(e) { e.preventDefault(); st.page = parseInt($(this).attr("data-page"), 10); refresh(); })
            .on("click.zdbst", ".datatable-sorter", function(e) {
                e.preventDefault();
                var $th = $(this).closest("th"), key = headers[$th.attr("data-i")].key;
                st.dir = st.sort === key && st.dir === "asc" ? "desc" : "asc";
                st.sort = key;
                st.page = 1;
                $c.find("th").removeClass("datatable-ascending datatable-descending").removeAttr("aria-sort");
                $th.addClass(st.dir === "asc" ? "datatable-ascending" : "datatable-descending").attr("aria-sort", st.dir === "asc" ? "ascending" : "descending");
                refresh();
            });

        if (window.ZTableFilters) {
            var filterBar=ZTableFilters.server($c.find('.datatable-wrapper')[0],headers,container,function(clauses) { st.filters=clauses; st.page=1; refresh(); });
            st.filters=filterBar.state.clauses;
        }
        refresh();
        return { refresh: refresh, state: st };
    },
    // the same table component as the other list pages (simple-datatables, see _holders/footer.tpl)
    dataTable: function(table, options) {
        if (!table || !window.simpleDatatables) {
            return null;
        }
        var filterSchema=window.ZTableFilters ? ZTableFilters.describe(table,Array.from(document.querySelectorAll("table.zTable")).indexOf(table)) : null;
        var dt = new simpleDatatables.DataTable(table, $.extend({ perPage: 25 }, options || {}));
        if (filterSchema) { ZTableFilters.attach(dt,filterSchema); }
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
        columns.forEach(function(c, i) {
            var values=rows.map(function(row) { return Array.isArray(row) ? row[i] : row[c]; }).filter(function(v) { return v!==null && v!==""; });
            var type=values.length && values.every(function(v) { return /^-?\d+(?:\.\d+)?$/.test(String(v)); }) ? "number" : values.length && values.every(function(v) { return /^\d{4}-\d{2}-\d{2}(?:$|[ T])/.test(String(v)); }) ? "date" : "text";
            html += '<th data-z-filter-type="'+type+'">' + zDB.esc(c) + "</th>";
        });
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
{/literal}</script>
